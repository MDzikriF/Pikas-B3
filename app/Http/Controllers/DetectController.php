<?php

namespace App\Http\Controllers;

use App\Models\Detection;
use App\Services\PythonDetectionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DetectController extends Controller
{
    public function index()
    {
        return view('detect');
    }

    /**
     * Terima gambar dari frontend JS, teruskan ke Python Smart Hybrid AI service,
     * simpan ke riwayat DB, lalu kembalikan JSON.
     */
    public function detect(Request $request)
    {
        $request->validate([
            'image'        => 'required|image|mimes:jpeg,png,webp|max:10240',
            'mode'         => 'nullable|in:fast,hybrid',
            'save_history' => 'nullable|boolean',
        ]);

        $mode        = $request->input('mode', 'hybrid');
        $saveHistory = $request->boolean('save_history', true);
        $tmpPath     = null;

        try {
            // 1. Simpan frame sementara di disk lokal (otomatis di /tmp saat di Vercel)
            $image   = $request->file('image');
            $tmpPath = $image->store('tmp_frames', 'local');
            $absPath = Storage::disk('local')->path($tmpPath);

            // 2. Panggil Python Smart Hybrid AI service
            $result     = app(PythonDetectionService::class)->detectWithMeta($absPath, $mode);
            $detections = $result['detections'];

            // 3. Simpan gambar & catatan ke DB hanya bila diminta (non-live capture / upload)
            if ($saveHistory) {
                $isVercel = ($_ENV['VERCEL'] ?? $_SERVER['VERCEL'] ?? getenv('VERCEL') ?: '') === '1';
                $savedPath = $isVercel
                    ? $this->createInlineThumbnail($absPath, (string) $image->getMimeType())
                    : $image->store('detections', 'public');

                foreach ($detections as $det) {
                    Detection::create([
                        'label'      => $det['label'],
                        'category'   => $det['category'],   // 'B3' or 'Non-B3'
                        'confidence' => $det['confidence'],
                        'bbox'       => json_encode($det['bbox']),
                        'image_path' => $savedPath,
                    ]);
                }
            }

            return response()->json([
                'success'      => true,
                'saved'        => $saveHistory,
                'mode_used'    => $result['mode_used'],
                'inference_ms' => $result['inference_ms'],
                'detections'   => $detections,
            ]);
        } catch (\RuntimeException $e) {
            Log::warning('Detection service warning: ' . $e->getMessage());
            $status = $e->getCode() === 503 ? 503 : 502;

            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Sistem AI sedang bersiap, silakan coba lagi dalam beberapa detik.',
            ], $status);
        } catch (\Exception $e) {
            Log::error('Detection error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Sistem sedang bersiap atau gagal memproses foto. Silakan coba lagi beberapa detik.',
            ], 500);
        } finally {
            if ($tmpPath && Storage::disk('local')->exists($tmpPath)) {
                Storage::disk('local')->delete($tmpPath);
            }
        }
    }

    /**
     * Buat thumbnail JPEG ringkas (data URI) agar foto riwayat tetap tersimpan permanen
     * di database saat berjalan pada lingkungan serverless (Vercel) tanpa storage lokal persisten.
     */
    private function createInlineThumbnail(string $absPath, string $mimeType = 'image/jpeg'): ?string
    {
        $raw = @file_get_contents($absPath);
        if ($raw === false || $raw === '') {
            return null;
        }

        if (function_exists('imagecreatefromstring')) {
            $src = @imagecreatefromstring($raw);
            if ($src !== false) {
                $origW = imagesx($src);
                $origH = imagesy($src);
                $maxDim = 360;

                if ($origW > 0 && $origH > 0) {
                    $scale = min(1.0, $maxDim / max($origW, $origH));
                    $newW  = max(1, (int) round($origW * $scale));
                    $newH  = max(1, (int) round($origH * $scale));

                    $dst = imagecreatetruecolor($newW, $newH);
                    $white = imagecolorallocate($dst, 255, 255, 255);
                    imagefill($dst, 0, 0, $white);
                    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

                    ob_start();
                    imagejpeg($dst, null, 72);
                    $jpegBytes = ob_get_clean();

                    imagedestroy($dst);
                    imagedestroy($src);

                    if (is_string($jpegBytes) && $jpegBytes !== '') {
                        return 'data:image/jpeg;base64,' . base64_encode($jpegBytes);
                    }
                } else {
                    imagedestroy($src);
                }
            }
        }

        if (strlen($raw) <= 220000) {
            $safeMime = in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true) ? $mimeType : 'image/jpeg';
            return "data:{$safeMime};base64," . base64_encode($raw);
        }

        return null;
    }
}
