<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PythonDetectionService
{
    private string $baseUrl;
    private int $timeoutSeconds;

    public function __construct()
    {
        $configured = config('services.python_ai.url')
            ?: config('services.python_yolo.url')
            ?: 'http://127.0.0.1:8001';

        $this->baseUrl = rtrim((string) $configured, '/');
        $this->timeoutSeconds = max(15, (int) config('services.python_ai.timeout', 55));
    }

    public function detect(string $imagePath, string $mode = 'hybrid'): array
    {
        return $this->detectWithMeta($imagePath, $mode)['detections'];
    }

    public function detectWithMeta(string $imagePath, string $mode = 'hybrid'): array
    {
        $resolvedMode = in_array($mode, ['fast', 'hybrid'], true) ? $mode : 'hybrid';

        try {
            $response = Http::connectTimeout(15)
                ->timeout($this->timeoutSeconds)
                ->withHeaders([
                    'X-Pinggy-No-Screen'          => '1',
                    'ngrok-skip-browser-warning'  => 'true',
                ])
                ->attach('image', file_get_contents($imagePath), basename($imagePath))
                ->post("{$this->baseUrl}/detect", [
                    'mode' => $resolvedMode,
                ]);
        } catch (ConnectionException $e) {
            Log::warning('Python AI connection/cold-start timeout: ' . $e->getMessage());
            throw new \RuntimeException(
                'Sistem AI sedang bersiap, silakan coba lagi dalam beberapa detik.',
                503,
                $e
            );
        }

        if (in_array($response->status(), [429, 502, 503, 504], true)) {
            Log::warning("Python AI service warming up ({$response->status()}): " . $response->body());
            throw new \RuntimeException(
                'Sistem AI sedang bersiap, silakan coba lagi dalam beberapa detik.',
                503
            );
        }

        if ($response->failed()) {
            Log::error('Python AI service error: ' . $response->body());
            throw new \RuntimeException(
                'Gagal memproses gambar pada layanan AI (' . $response->status() . ').',
                502
            );
        }

        $data = $response->json();

        if (!isset($data['detections']) || !is_array($data['detections'])) {
            throw new \RuntimeException('Format respons layanan AI tidak sesuai.');
        }

        return [
            'detections'   => $data['detections'],
            'mode_used'    => $data['mode_used'] ?? $resolvedMode,
            'inference_ms' => $data['inference_ms'] ?? null,
        ];
    }
}
