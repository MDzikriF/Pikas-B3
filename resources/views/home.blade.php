@extends('layouts.app')

@section('title', 'Pikas B3 — Cek Sampah Berbahaya (B3) & Sampah Biasa')

@push('styles')
<style>
    /* ============================================================
       HERO SECTION (Desktop - 1)
    ============================================================ */
    .hero {
        background: #ffffff;
        padding: 4.5rem 2rem 4rem;
    }

    .hero-inner {
        max-width: 1220px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.05fr 0.95fr;
        gap: 3.5rem;
        align-items: center;
    }

    .hero-title {
        font-family: var(--font-display);
        font-size: clamp(2.1rem, 4.5vw, 3.35rem);
        font-weight: 800;
        line-height: 1.14;
        letter-spacing: -.02em;
        color: #0f172a;
        margin-bottom: 1.25rem;
    }

    .hero-title .hero-green {
        color: var(--brand-dark);
    }

    .hero-subtitle {
        font-size: 1.05rem;
        color: var(--slate-600);
        line-height: 1.7;
        margin-bottom: 2rem;
        max-width: 530px;
    }

    .hero-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .btn-hero {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .6rem;
        padding: .95rem 1.75rem;
        border-radius: var(--radius-md);
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .95rem;
        text-decoration: none;
        transition: transform .2s, box-shadow .2s, background .2s;
        white-space: nowrap;
    }

    .btn-hero-primary {
        background: var(--brand-primary);
        color: #ffffff;
        box-shadow: 0 8px 22px rgba(24, 169, 78, .28);
    }

    .btn-hero-primary:hover {
        background: #159444;
        transform: translateY(-2px);
        box-shadow: 0 12px 26px rgba(24, 169, 78, .35);
    }

    .btn-hero-dark {
        background: var(--brand-darker);
        color: #ffffff;
        box-shadow: 0 8px 20px rgba(11, 84, 40, .2);
    }

    .btn-hero-dark:hover {
        background: #083e1d;
        transform: translateY(-2px);
    }

    /* Hero Right Preview Card */
    .hero-visual {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .hero-preview-box {
        background: var(--brand-mint);
        border-radius: 26px;
        min-height: 290px;
        padding: 2.5rem 1.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 1.15rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .hero-cam-circle {
        width: 112px;
        height: 112px;
        border-radius: 50%;
        background: rgba(24, 169, 78, .35);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero-cam-circle i {
        font-size: 2.75rem;
        color: rgba(15, 106, 52, .72);
    }

    .hero-preview-caption {
        font-family: var(--font-display);
        font-weight: 800;
        font-size: 1.3rem;
        color: #0f172a;
    }

    .hero-mini-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .hero-mini-card {
        border-radius: 18px;
        padding: 1.15rem 1rem;
        text-align: center;
    }

    .hero-mini-card.mint {
        background: var(--brand-mint);
        color: #0f172a;
    }

    .hero-mini-card.pink {
        background: #fde2ea;
        color: #c81e4b;
    }

    .hero-mini-label {
        font-size: .82rem;
        font-weight: 600;
        margin-bottom: .25rem;
        opacity: .85;
    }

    .hero-mini-value {
        font-family: var(--font-display);
        font-size: 1.1rem;
        font-weight: 800;
    }

    /* ============================================================
       4 LANGKAH MUDAH CEK SAMPAH (Desktop - 4)
    ============================================================ */
    .steps-section {
        padding: 4.5rem 2rem 5rem;
        background: #ffffff;
    }

    .steps-inner {
        max-width: 1220px;
        margin: 0 auto;
        text-align: center;
    }

    .section-pill {
        display: inline-block;
        background: var(--brand-darker);
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: 1rem;
        padding: .55rem 1.75rem;
        border-radius: var(--radius-md);
        margin-bottom: 1.35rem;
    }

    .steps-title {
        font-family: var(--font-display);
        font-size: clamp(1.7rem, 3.5vw, 2.55rem);
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 3.5rem;
    }

    .steps-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
    }

    .step-card {
        position: relative;
        border-radius: 22px;
        padding: 3rem 1.35rem 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .step-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }

    .step-card.step-1 { background: #e2e4e8; }
    .step-card.step-2 { background: #fef08a; }
    .step-card.step-3 { background: #e2f8a3; }
    .step-card.step-4 { background: #f8c6ca; }

    .step-num {
        position: absolute;
        top: -21px;
        left: 50%;
        transform: translateX(-50%);
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: var(--brand-primary);
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 800;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 14px rgba(24, 169, 78, .35);
    }

    .step-icon {
        font-size: 2.6rem;
        color: var(--brand-primary);
        margin-bottom: 1.1rem;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .step-heading {
        font-family: var(--font-display);
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: .75rem;
        line-height: 1.25;
    }

    .step-desc {
        font-size: .88rem;
        color: #334155;
        line-height: 1.55;
    }

    /* ============================================================
       PIKAS B3 DALAM ANGKA (Desktop - 7)
    ============================================================ */
    .numbers-band {
        background: var(--brand-primary);
        color: #ffffff;
        padding: 3.25rem 2rem;
    }

    .numbers-inner {
        max-width: 1180px;
        margin: 0 auto;
        text-align: center;
    }

    .numbers-title {
        font-family: var(--font-display);
        font-size: clamp(1.6rem, 3vw, 2.25rem);
        font-weight: 800;
        margin-bottom: 2.25rem;
        color: #ffffff;
    }

    .numbers-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        align-items: center;
    }

    .number-item {
        padding: .75rem 1.25rem;
        position: relative;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: 1.2rem;
        line-height: 1.35;
    }

    .number-item:not(:last-child)::after {
        content: '';
        position: absolute;
        right: 0;
        top: 15%;
        bottom: 15%;
        width: 3px;
        border-radius: 3px;
        background: rgba(255,255,255,.78);
    }

    /* ============================================================
       KOTAK AJAKAN MULAI / CTA (Desktop - 7)
    ============================================================ */
    .cta-section {
        background: #ffffff;
        padding: 4.5rem 1.5rem 5rem;
    }

    .cta-card {
        max-width: 720px;
        margin: 0 auto;
        background: var(--brand-mint);
        border-radius: 28px;
        padding: 3.5rem 2rem;
        text-align: center;
    }

    .cta-icon {
        font-size: 4.25rem;
        color: var(--brand-primary);
        margin-bottom: 1.25rem;
        display: inline-block;
    }

    .cta-title {
        font-family: var(--font-display);
        font-size: clamp(1.6rem, 3.2vw, 2.25rem);
        font-weight: 800;
        color: #0f172a;
        margin-bottom: .75rem;
    }

    .cta-sub {
        font-size: .98rem;
        color: var(--slate-700);
        max-width: 520px;
        margin: 0 auto 2rem;
    }

    .cta-actions {
        display: flex;
        justify-content: center;
        gap: 1.1rem;
        flex-wrap: wrap;
    }

    .btn-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .6rem;
        background: var(--brand-primary);
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .95rem;
        padding: .9rem 1.85rem;
        border-radius: var(--radius-md);
        text-decoration: none;
        box-shadow: 0 8px 20px rgba(24, 169, 78, .25);
        transition: transform .2s, background .2s;
        white-space: nowrap;
    }

    .btn-cta:hover {
        background: #149343;
        transform: translateY(-2px);
    }

    /* ============================================================
       RESPONSIVE (DESKTOP -> SMARTPHONE 375px)
    ============================================================ */
    @media (max-width: 960px) {
        .hero { padding: 3rem 1.25rem; }
        .hero-inner {
            grid-template-columns: 1fr;
            gap: 2.25rem;
        }
        .steps-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 2.25rem 1.25rem;
        }
        .numbers-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem 1rem;
        }
        .number-item:nth-child(2)::after { display: none; }
    }

    @media (max-width: 540px) {
        .hero { padding: 2.25rem 1rem 2.75rem; }
        .hero-actions { flex-direction: column; align-items: stretch; }
        .btn-hero { width: 100%; }
        .hero-preview-box { min-height: 230px; padding: 2rem 1rem; }
        .hero-mini-grid { grid-template-columns: 1fr; }

        .steps-section { padding: 3rem 1rem 3.5rem; }
        .steps-grid {
            grid-template-columns: 1fr;
            gap: 2.25rem;
        }

        .numbers-band { padding: 2.75rem 1rem; }
        .numbers-grid { grid-template-columns: 1fr; gap: 1.25rem; }
        .number-item::after { display: none !important; }
        .number-item:not(:last-child) {
            border-bottom: 1px solid rgba(255,255,255,.25);
            padding-bottom: 1.25rem;
        }

        .cta-section { padding: 3rem 1rem 3.5rem; }
        .cta-card { padding: 2.5rem 1.25rem; }
        .cta-actions { flex-direction: column; }
        .btn-cta { width: 100%; }
    }
</style>
@endpush

@section('content')

<!-- ===== HERO (Desktop - 1) ===== -->
<section class="hero">
    <div class="hero-inner">
        <div>
            <h1 class="hero-title">
                Deteksi Sampah <span class="hero-green">B3 &amp; Non-B3</span> dengan Kecerdasan Buatan
            </h1>
            <p class="hero-subtitle">
                Identifikasi jenis sampah berbahaya dan beracun (B3) maupun sampah biasa secara otomatis menggunakan kamera atau unggah foto, disertai panduan cara menanganinya dengan aman.
            </p>
            <div class="hero-actions">
                <a href="{{ url('/deteksi') }}" class="btn-hero btn-hero-primary">
                    <i class="fas fa-camera"></i>
                    <span>Mulai Cek Sekarang</span>
                </a>
                <a href="{{ url('/edukasi') }}" class="btn-hero btn-hero-dark">
                    <i class="fas fa-book-open"></i>
                    <span>Pelajari Sampah B3</span>
                </a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-preview-box">
                <div class="hero-cam-circle">
                    <i class="fas fa-camera"></i>
                </div>
                <p class="hero-preview-caption">Arahkan kamera ke sampah</p>
            </div>
            <div class="hero-mini-grid">
                <div class="hero-mini-card mint">
                    <div class="hero-mini-label">Tingkat Keyakinan</div>
                    <div class="hero-mini-value">95% Yakin</div>
                </div>
                <div class="hero-mini-card pink">
                    <div class="hero-mini-label">Kategori</div>
                    <div class="hero-mini-value">Sampah Berbahaya (B3)</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== 4 LANGKAH MUDAH CEK SAMPAH (Desktop - 4) ===== -->
<section class="steps-section" id="cara-kerja">
    <div class="steps-inner">
        <div class="section-pill">Cara Kerja</div>
        <h2 class="steps-title">Cara Mudah Cek Sampah dalam 4 Langkah</h2>

        <div class="steps-grid">
            <div class="step-card step-1">
                <div class="step-num">1</div>
                <div class="step-icon"><i class="fas fa-camera"></i></div>
                <h3 class="step-heading">Foto Sampah</h3>
                <p class="step-desc">Arahkan kamera atau unggah foto sampah yang ingin kamu cek.</p>
            </div>

            <div class="step-card step-2">
                <div class="step-num">2</div>
                <div class="step-icon"><i class="fas fa-microchip"></i></div>
                <h3 class="step-heading">Pindai Otomatis</h3>
                <p class="step-desc">Kecerdasan buatan akan membaca dan mengenali bentuk sampahmu dalam hitungan detik.</p>
            </div>

            <div class="step-card step-3">
                <div class="step-num">3</div>
                <div class="step-icon"><i class="fas fa-bell"></i></div>
                <h3 class="step-heading">Lihat Kategori</h3>
                <p class="step-desc">Sistem menentukan apakah sampah tersebut masuk kategori Berbahaya (B3) atau Sampah Biasa (Non-B3).</p>
            </div>

            <div class="step-card step-4">
                <div class="step-num">4</div>
                <div class="step-icon"><i class="fas fa-file-signature"></i></div>
                <h3 class="step-heading">Ikuti Cara Buang Aman</h3>
                <p class="step-desc">Dapatkan info jenis sampah beserta panduan lengkap cara membuangnya dengan aman.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== PIKAS B3 DALAM ANGKA (Desktop - 7) ===== -->
<section class="numbers-band" id="statistik">
    <div class="numbers-inner">
        <h2 class="numbers-title">Pikas B3 dalam Angka</h2>
        <div class="numbers-grid">
            <div class="number-item">100% Gratis &amp;<br>Tanpa Instalasi</div>
            <div class="number-item">Cepat &amp; Praktis<br>di Kamera HP</div>
            <div class="number-item">24/7 Akses Panduan<br>Penanganan B3</div>
            <div class="number-item">20+ Jenis Sampah<br>Terdaftar</div>
        </div>
    </div>
</section>

<!-- ===== KOTAK AJAKAN MULAI (Desktop - 7) ===== -->
<section class="cta-section">
    <div class="cta-card">
        <span class="cta-icon" aria-hidden="true"><i class="fas fa-recycle"></i></span>
        <h2 class="cta-title">Sudah siap cek sampahmu?</h2>
        <p class="cta-sub">Gunakan kamera HP atau unggah foto untuk mengetahui apakah sampahmu tergolong Sampah Berbahaya (B3) atau Sampah Biasa.</p>
        <div class="cta-actions">
            <a href="{{ url('/deteksi') }}" class="btn-cta">
                <i class="fas fa-camera"></i>
                <span>Aktifkan Kamera</span>
            </a>
            <a href="{{ url('/deteksi') }}#upload" class="btn-cta">
                <i class="fas fa-cloud-upload-alt"></i>
                <span>Unggah Foto</span>
            </a>
        </div>
    </div>
</section>

@endsection
