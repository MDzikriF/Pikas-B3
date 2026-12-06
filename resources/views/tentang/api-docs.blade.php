@extends('layouts.app')

@section('title', 'Panduan API — Pikas B3')

@push('styles')
<style>
    .api-page {
        background: #ffffff;
        padding: 3rem 2rem 4.5rem;
        min-height: calc(100vh - 72px);
    }
    .api-inner {
        max-width: 960px;
        margin: 0 auto;
    }
    .api-pill {
        display: inline-block;
        background: var(--brand-mint);
        color: var(--brand-darker);
        font-family: var(--font-display);
        font-weight: 800;
        font-size: .8rem;
        padding: .35rem 1.05rem;
        border-radius: var(--radius-full);
        text-transform: uppercase;
        margin-bottom: .75rem;
    }
    .api-title {
        font-family: var(--font-display);
        font-size: clamp(1.7rem, 3.2vw, 2.3rem);
        font-weight: 800;
        color: #0f172a;
        margin-bottom: .5rem;
    }
    .api-sub {
        color: var(--slate-600);
        margin-bottom: 2rem;
    }
    .api-card {
        background: #ffffff;
        border: 1.5px solid var(--slate-200);
        border-radius: 22px;
        padding: 1.65rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-sm);
    }
    .endpoint-bar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .65rem;
        margin-bottom: 1rem;
    }
    .method-badge {
        background: var(--brand-primary);
        color: #ffffff;
        font-family: monospace;
        font-weight: 800;
        font-size: .85rem;
        padding: .28rem .7rem;
        border-radius: 8px;
    }
    .endpoint-path {
        font-family: monospace;
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
    }
    .param-table {
        width: 100%;
        border-collapse: collapse;
        margin: 1rem 0 1.25rem;
        font-size: .88rem;
    }
    .param-table th,
    .param-table td {
        text-align: left;
        padding: .65rem .75rem;
        border-bottom: 1px solid var(--slate-200);
    }
    .param-table th {
        background: var(--slate-50);
        font-family: var(--font-display);
        color: #0f172a;
    }
    pre.code-block {
        background: #0f172a;
        color: #e2e8f0;
        border-radius: 14px;
        padding: 1rem 1.2rem;
        overflow-x: auto;
        font-size: .84rem;
        line-height: 1.6;
    }
    @media (max-width: 540px) {
        .api-page { padding: 2rem 1rem 3.5rem; }
        .api-card { padding: 1.2rem; }
    }
</style>
@endpush

@section('content')
<div class="api-page">
    <div class="api-inner">
        <div class="api-pill">Panduan Pengembang</div>
        <h1 class="api-title">Dokumentasi Ringkas API Pikas B3</h1>
        <p class="api-sub">
            Referensi teknis endpoint deteksi sampah B3 &amp; Non-B3 untuk pengujian integrasi atau pengembangan lanjutan.
        </p>

        <div class="api-card">
            <div class="endpoint-bar">
                <span class="method-badge">POST</span>
                <span class="endpoint-path">/api/detect</span>
            </div>
            <p style="font-size:.92rem;color:var(--slate-600)">
                Menerima unggahan gambar (`multipart/form-data`), meneruskannya ke layanan AI Hybrid (`YOLO11n + SSD-MobileNetV4 + Hybrid Stacking`), menyimpan hasil ke database riwayat, dan mengembalikan JSON.
            </p>

            <table class="param-table">
                <thead>
                    <tr>
                        <th>Field</th>
                        <th>Tipe</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>image</code></td>
                        <td>File (Wajib)</td>
                        <td>JPG, JPEG, PNG, atau WEBP (maksimal 10 MB).</td>
                    </tr>
                    <tr>
                        <td><code>mode</code></td>
                        <td>String (Opsional)</td>
                        <td><code>fast</code> (YOLO11n cepat untuk kamera) atau <code>hybrid</code> (default, 3 pemeriksaan AI).</td>
                    </tr>
                </tbody>
            </table>

            <p style="font-weight:700;font-size:.86rem;margin-bottom:.45rem;color:#0f172a">Contoh Respons JSON:</p>
            <pre class="code-block">{
  "success": true,
  "mode_used": "hybrid",
  "inference_ms": 412.5,
  "detections": [
    {
      "label": "Sampah B3",
      "category": "B3",
      "confidence": 0.8924,
      "bbox": [120, 48, 410, 390],
      "sources": ["hybrid_rf", "yolo11", "ssd_mobilenetv4"]
    }
  ]
}</pre>
        </div>

        <div class="api-card">
            <div class="endpoint-bar">
                <span class="method-badge" style="background:#0f6a34">GET</span>
                <span class="endpoint-path">/lokasi</span>
            </div>
            <p style="font-size:.92rem;color:var(--slate-600)">
                Menampilkan peta lokasi pembuangan resmi, atau mengembalikan daftar titik JSON jika dipanggil dengan header <code>Accept: application/json</code>.
            </p>
        </div>
    </div>
</div>
@endsection
