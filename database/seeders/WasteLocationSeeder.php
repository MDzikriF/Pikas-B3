<?php

namespace Database\Seeders;

use App\Models\WasteLocation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class WasteLocationSeeder extends Seeder
{
    /**
     * Muat data resmi titik Drop Box B3 / e-Waste & Bank Sampah Induk/Unit DKI Jakarta
     * (sumber: ewaste.dinaslhdki.id & dev.banksampah.dinaslhdki.id).
     */
    public function run(): void
    {
        $jsonPath = database_path('data/jakarta_waste_locations.json');
        if (!is_file($jsonPath)) {
            throw new RuntimeException("Dataset lokasi resmi tidak ditemukan di: {$jsonPath}");
        }

        $items = json_decode((string) file_get_contents($jsonPath), true);
        if (!is_array($items) || count($items) === 0) {
            throw new RuntimeException("Dataset lokasi resmi kosong atau tidak valid.");
        }

        $hasExtendedCols = Schema::hasColumn('waste_locations', 'external_id');
        $now = now();
        $rows = [];

        foreach ($items as $item) {
            $base = [
                'name'           => (string) ($item['name'] ?? ''),
                'type'           => (string) ($item['type'] ?? 'bank_sampah_unit'),
                'type_label'     => (string) ($item['type_label'] ?? 'Bank Sampah Unit'),
                'region'         => (string) ($item['region'] ?? 'DKI Jakarta'),
                'address'        => (string) ($item['address'] ?? '-'),
                'accepted_waste' => (string) ($item['accepted_waste'] ?? '-'),
                'accepts_b3'     => (bool) ($item['accepts_b3'] ?? false),
                'open_hours'     => (string) ($item['open_hours'] ?? '-'),
                'phone'          => $item['phone'] ?? null,
                'latitude'       => (float) ($item['latitude'] ?? 0),
                'longitude'      => (float) ($item['longitude'] ?? 0),
                'notes'          => $item['notes'] ?? null,
                'created_at'     => $now,
                'updated_at'     => $now,
            ];

            if ($hasExtendedCols) {
                $base['external_id'] = $item['external_id'] ?? null;
                $base['source']      = $item['source'] ?? 'dlh_dki';
                $base['kecamatan']   = ($item['kecamatan'] ?? '') !== '' ? (string) $item['kecamatan'] : null;
                $base['kelurahan']   = ($item['kelurahan'] ?? '') !== '' ? (string) $item['kelurahan'] : null;
                $base['rw']          = ($item['rw'] ?? '') !== '' ? (string) $item['rw'] : null;
                $base['rt']          = ($item['rt'] ?? '') !== '' ? (string) $item['rt'] : null;
                $base['maps_url']    = $item['maps_url'] ?? null;
            }

            $rows[] = $base;
        }

        DB::transaction(function () use ($rows) {
            WasteLocation::query()->delete();
            // Chunk <= 45 baris agar tetap aman di bawah batas bind parameter SQLite (999) maupun PostgreSQL
            foreach (array_chunk($rows, 45) as $chunk) {
                DB::table('waste_locations')->insert($chunk);
            }
        });
    }
}
