@extends('layouts.app')

@section('title', 'Tim Kami — Pikas B3')

@push('styles')
<style>
    .about-page {
        background: #ffffff;
        padding: 3rem 2rem 4.5rem;
        min-height: calc(100vh - 72px);
    }
    .about-inner {
        max-width: 1120px;
        margin: 0 auto;
    }
    .about-hero {
        text-align: center;
        margin-bottom: 3rem;
    }
    .about-pill {
        display: inline-block;
        background: var(--brand-mint);
        color: var(--brand-darker);
        font-family: var(--font-display);
        font-weight: 800;
        font-size: .82rem;
        padding: .4rem 1.15rem;
        border-radius: var(--radius-full);
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: .9rem;
    }
    .about-title {
        font-family: var(--font-display);
        font-size: clamp(1.75rem, 3.5vw, 2.5rem);
        font-weight: 800;
        color: #0f172a;
        margin-bottom: .65rem;
    }
    .about-sub {
        color: var(--slate-600);
        max-width: 640px;
        margin: 0 auto;
        font-size: .98rem;
    }
    .team-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.4rem;
    }
    .team-card {
        background: #ffffff;
        border: 1.5px solid var(--slate-200);
        border-radius: 22px;
        padding: 1.75rem 1.35rem;
        text-align: center;
        box-shadow: var(--shadow-sm);
        transition: transform .2s, box-shadow .2s;
    }
    .team-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
        border-color: var(--green-300);
    }
    .team-avatar {
        width: 78px;
        height: 78px;
        border-radius: 50%;
        background: var(--brand-mint);
        color: var(--brand-darker);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.85rem;
        margin: 0 auto 1.1rem;
    }
    .team-role-pill {
        display: inline-block;
        background: var(--green-50);
        color: var(--brand-dark);
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .74rem;
        padding: .25rem .7rem;
        border-radius: var(--radius-full);
        margin-bottom: .65rem;
    }
    .team-name {
        font-family: var(--font-display);
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: .45rem;
    }
    .team-desc {
        font-size: .85rem;
        color: var(--slate-600);
        line-height: 1.55;
    }

    @media (max-width: 960px) {
        .team-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 540px) {
        .about-page { padding: 2rem 1rem 3.5rem; }
        .team-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="about-page">
    <div class="about-inner">
        <div class="about-hero">
            <div class="about-pill">Tim Pengembang Pikas B3</div>
            <h1 class="about-title">Orang di Balik Pikas B3</h1>
            <p class="about-sub">
                Pikas B3 dikembangkan sebagai sistem kolaboratif untuk membantu masyarakat mengenali sampah Berbahaya &amp; Beracun (B3) secara cepat, akurat, dan mudah digunakan.
            </p>
        </div>

        <div class="team-grid">
            <div class="team-card">
                <div class="team-avatar"><i class="fas fa-user-astronaut"></i></div>
                <div class="team-role-pill">Deteksi Cepat &amp; Web</div>
                <h2 class="team-name">[Nama Anggota 1]</h2>
                <p class="team-desc">Pengembang model deteksi cepat (YOLO11), arsitektur antarmuka Laravel, serta integrasi peta lokasi pembuangan resmi.</p>
            </div>

            <div class="team-card">
                <div class="team-avatar"><i class="fas fa-layer-group"></i></div>
                <div class="team-role-pill">Deteksi Multi-Skala</div>
                <h2 class="team-name">[Nama Anggota 2]</h2>
                <p class="team-desc">Pengembang model deteksi objek SSD-MobileNetV4 untuk pengenalan objek sampah pada berbagai ukuran.</p>
            </div>

            <div class="team-card">
                <div class="team-avatar"><i class="fas fa-sliders-h"></i></div>
                <div class="team-role-pill">Klasifikasi Hybrid</div>
                <h2 class="team-name">[Nama Anggota 3]</h2>
                <p class="team-desc">Pengembang ekstraksi fitur visual dan model verifikasi Random Forest Hybrid untuk penyaringan B3 dan Non-B3.</p>
            </div>

            <div class="team-card">
                <div class="team-avatar" style="background:#fef3c7;color:#92400e"><i class="fas fa-chalkboard-teacher"></i></div>
                <div class="team-role-pill" style="background:#fef3c7;color:#92400e">Dosen Pembimbing</div>
                <h2 class="team-name">[Nama Dosen Pembimbing]</h2>
                <p class="team-desc">Pembimbing penelitian, penyusunan metodologi evaluasi model, serta validasi panduan keselamatan limbah B3.</p>
            </div>
        </div>
    </div>
</div>
@endsection
