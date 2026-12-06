<?php

namespace App\Http\Controllers;

use App\Models\WasteLocation;
use Database\Seeders\WasteLocationSeeder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        if (
            Schema::hasTable('waste_locations')
            && WasteLocation::count() < 50
            && is_file(database_path('data/jakarta_waste_locations.json'))
        ) {
            (new WasteLocationSeeder())->run();
        }

        $columns = [
            'id',
            'name',
            'type',
            'type_label',
            'region',
            'address',
            'accepted_waste',
            'accepts_b3',
            'open_hours',
            'phone',
            'latitude',
            'longitude',
            'notes',
        ];

        if (Schema::hasColumn('waste_locations', 'external_id')) {
            $columns = array_merge($columns, [
                'external_id',
                'source',
                'kecamatan',
                'kelurahan',
                'rw',
                'rt',
                'maps_url',
            ]);
        }

        $locations = WasteLocation::select($columns)
            ->orderBy('name')
            ->get();

        $regions = $locations->pluck('region')->filter()->unique()->sort()->values();

        if ($request->wantsJson()) {
            return response()->json([
                'success'   => true,
                'total'     => $locations->count(),
                'locations' => $locations,
            ]);
        }

        return view('lokasi', compact('locations', 'regions'));
    }

    /**
     * Ambil detail alamat, telepon, & Kurs Sampah resmi dari e-Bank Sampah DLH DKI Jakarta.
     */
    public function detailDlh(string $externalId): JsonResponse
    {
        if (!preg_match('/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/', $externalId)) {
            return response()->json([
                'success' => false,
                'message' => 'ID lokasi tidak valid.',
            ], 422);
        }

        $local = WasteLocation::where('external_id', $externalId)->first();
        if (!$local) {
            return response()->json([
                'success' => false,
                'message' => 'Lokasi tidak ditemukan.',
            ], 404);
        }

        $cacheKey = "dlh_bank_detail_{$externalId}";
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && ($cached['live_fetched'] ?? false) === true) {
            return response()->json($cached);
        }

        $addressDetail = $local->address;
        $areaDetail    = trim(implode(', ', array_filter([$local->kelurahan, $local->kecamatan, $local->region])));
        $phone         = $local->phone;
        $kurs          = [];
        $liveFetched   = false;

        try {
            $response = Http::connectTimeout(3)
                ->timeout(6)
                ->withHeaders([
                    'User-Agent' => 'PikasB3/1.0',
                    'Accept'     => 'text/html',
                ])
                ->get("https://dev.banksampah.dinaslhdki.id/detail_lokasiNew/", [
                    'id' => $externalId,
                ]);

            if ($response->successful()) {
                $html = $response->body();
                $liveFetched = true;

                if (preg_match('/📍<\/span>.*?<p[^>]*>(.*?)<\/p>\s*<p[^>]*>(.*?)<\/p>/is', $html, $addrMatch)) {
                    $street = trim(preg_replace('/\s+/', ' ', strip_tags($addrMatch[1])));
                    $area   = trim(preg_replace('/\s+/', ' ', strip_tags($addrMatch[2])));
                    if ($street !== '') {
                        $addressDetail = $street;
                    }
                    if ($area !== '') {
                        $areaDetail = $area;
                    }
                }

                if (preg_match('/📞<\/span>.*?<p[^>]*>(.*?)<\/p>/is', $html, $phoneMatch)) {
                    $parsedPhone = trim(preg_replace('/\s+/', ' ', strip_tags($phoneMatch[1])));
                    if ($parsedPhone !== '' && $parsedPhone !== '-') {
                        $phone = $parsedPhone;
                    }
                }

                if (preg_match_all(
                    '/<div class="flex justify-between items-center py-3 group">\s*<span[^>]*>(.*?)<\/span>\s*<div[^>]*>\s*<span[^>]*>(.*?)<\/span>\s*<span[^>]*>(.*?)<\/span>/is',
                    $html,
                    $kursMatches,
                    PREG_SET_ORDER
                )) {
                    foreach ($kursMatches as $m) {
                        $item  = html_entity_decode(trim(strip_tags($m[1])), ENT_QUOTES, 'UTF-8');
                        $price = html_entity_decode(trim(preg_replace('/\s+/', ' ', strip_tags($m[2]))), ENT_QUOTES, 'UTF-8');
                        $unit  = html_entity_decode(trim(preg_replace('/\s+/', ' ', strip_tags($m[3]))), ENT_QUOTES, 'UTF-8');
                        if ($item !== '') {
                            $kurs[] = [
                                'item'  => $item,
                                'price' => $price,
                                'unit'  => $unit,
                            ];
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            $liveFetched = false;
        }

        $payload = [
            'success'        => true,
            'live_fetched'   => $liveFetched,
            'name'           => $local->name,
            'type_label'     => $local->type_label,
            'address_detail' => $addressDetail,
            'area_detail'    => $areaDetail,
            'phone'          => $phone,
            'latitude'       => $local->latitude,
            'longitude'      => $local->longitude,
            'kurs'           => $kurs,
        ];

        if ($liveFetched) {
            Cache::put($cacheKey, $payload, 3600);
        }

        return response()->json($payload);
    }
}
