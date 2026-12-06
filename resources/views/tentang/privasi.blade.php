@extends('layouts.app')

@section('title', 'Kebijakan Privasi — Pikas B3')

@push('styles')
<style>
    .privacy-page {
        background: #ffffff;
        padding: 3rem 2rem 4.5rem;
        min-height: calc(100vh - 72px);
    }
    .privacy-inner {
        max-width: 860px;
        margin: 0 auto;
    }
    .privacy-pill {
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
    .privacy-title {
        font-family: var(--font-display);
        font-size: clamp(1.7rem, 3.2vw, 2.3rem);
        font-weight: 800;
        color: #0f172a;
        margin-bottom: .65rem;
    }
    .privacy-lead {
        color: var(--slate-600);
        font-size: 1rem;
        margin-bottom: 2rem;
    }
    .privacy-card {
        background: #f8fafc;
        border: 1.5px solid var(--slate-200);
        border-radius: 20px;
        padding: 1.45rem 1.6rem;
        margin-bottom: 1.15rem;
    }
    .privacy-card h2 {
        font-family: var(--font-display);
        font-size: 1.1rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: .45rem;
        display: flex;
        align-items: center;
        gap: .55rem;
    }
    .privacy-card h2 i { color: var(--brand-primary); }
    .privacy-card p {
        font-size: .92rem;
        color: var(--slate-600);
        line-height: 1.68;
    }
    @media (max-width: 540px) {
        .privacy-page { padding: 2rem 1rem 3.5rem; }
        .privacy-card { padding: 1.2rem; }
    }
</style>
@endpush

@section('content')
<div class="privacy-page">
    <div class="privacy-inner">
        <div class="privacy-pill">Kebijakan Privasi</div>
        <h1 class="privacy-title">Privasi &amp; Keamanan Datamu di Pikas B3</h1>
        <p class="privacy-lead">
            Kami berkomitmen menjaga privasi pengguna dengan transparansi penuh. Halaman ini menjelaskan bagaimana foto kamera, gambar unggahan, dan data lokasi digunakan.
        </p>

        <div class="privacy-card">
            <h2><i class="fas fa-camera"></i> 1. Penggunaan Kamera &amp; Foto Sampah</h2>
            <p>
                Foto yang kamu ambil lewat fitur <strong>Kamera Langsung</strong> atau <strong>Unggah Foto</strong> hanya digunakan untuk mengenali apakah objek tersebut termasuk Sampah Berbahaya (B3) atau Sampah Biasa (Non-B3). Kami tidak menyebarluaskan fotomu ke pihak ketiga atau menggunakannya untuk tujuan iklan.
            </p>
        </div>

        <div class="privacy-card">
            <h2><i class="fas fa-history"></i> 2. Penyimpanan Riwayat Pengecekan</h2>
            <p>
                Hasil pengecekan (kategori, tingkat keyakinan, waktu, dan pratinjau foto) dicatat pada daftar <a href="{{ url('/riwayat') }}" style="color:var(--brand-dark);font-weight:700">Riwayat</a> agar kamu dapat meninjau atau mengunduh laporannya. Kamu bisa menghapus satu per satu atau menghapus seluruh riwayat kapan saja.
            </p>
        </div>

        <div class="privacy-card">
            <h2><i class="fas fa-map-marker-alt"></i> 3. Akses Lokasi GPS</h2>
            <p>
                Saat kamu menekan tombol <strong>Cari Terdekat dari Saya</strong> di halaman <a href="{{ url('/lokasi') }}" style="color:var(--brand-dark);font-weight:700">Lokasi Buang</a>, koordinat GPS hanya diproses langsung di browser perangkatmu untuk menghitung jarak menuju Bank Sampah atau Drop Box B3 terdekat dan tidak disimpan di server.
            </p>
        </div>

        <div class="privacy-card">
            <h2><i class="fas fa-shield-alt"></i> 4. Hubungi Tim Kami</h2>
            <p>
                Jika ada pertanyaan atau permintaan terkait privasi data, silakan hubungi kami melalui halaman <a href="{{ route('tentang.kontak') }}" style="color:var(--brand-dark);font-weight:700">Hubungi Kami</a>.
            </p>
        </div>
    </div>
</div>
@endsection
