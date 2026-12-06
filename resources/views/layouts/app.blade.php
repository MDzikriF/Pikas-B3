<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pikas B3 — Pilih Sampah Cerdas B3 & Non-B3')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --brand-dark:    #0F6A34;
            --brand-darker:  #0B5428;
            --brand-primary: #18A94E;
            --brand-bright:  #22C55E;
            --brand-mint:    #BCF5C6;
            --brand-mint-50: #ECFEF0;

            --green-50:  #f0fdf4;
            --green-100: #dcfce7;
            --green-200: #bbf7d0;
            --green-300: #86efac;
            --green-400: #4ade80;
            --green-500: #22c55e;
            --green-600: #16a34a;
            --green-700: #15803d;

            --lime-400:  #a3e635;
            --lime-500:  #84cc16;

            --amber-400: #fbbf24;
            --amber-500: #f59e0b;

            --red-100:   #fee2e2;
            --red-400:   #f87171;
            --red-500:   #ef4444;
            --red-600:   #dc2626;
            --red-700:   #b91c1c;

            --sky-400:   #38bdf8;
            --sky-500:   #0ea5e9;

            --slate-50:  #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-400: #94a3b8;
            --slate-500: #64748b;
            --slate-600: #475569;
            --slate-700: #334155;
            --slate-800: #1e293b;
            --slate-900: #0f172a;

            --white: #ffffff;

            --font-display: 'Plus Jakarta Sans', sans-serif;
            --font-body:    'DM Sans', 'Plus Jakarta Sans', sans-serif;

            --shadow-sm:  0 1px 3px rgba(0,0,0,.07);
            --shadow-md:  0 6px 20px rgba(15, 23, 42, .08);
            --shadow-lg:  0 12px 36px rgba(15, 23, 42, .12);
            --shadow-xl:  0 24px 60px rgba(15, 23, 42, .16);

            --radius-sm:  10px;
            --radius-md:  14px;
            --radius-lg:  20px;
            --radius-xl:  28px;
            --radius-full: 9999px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font-body);
            background-color: var(--white);
            color: var(--slate-800);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ============================================================
           NAVBAR (HIJAU TUA SESUAI MOCKUP PIKAS B3)
        ============================================================ */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            height: 72px;
            padding: 0 2rem;
            background: var(--brand-dark);
            border-bottom: 1px solid rgba(255,255,255,.10);
            transition: box-shadow .25s ease, background .25s ease;
        }

        .navbar.scrolled {
            background: var(--brand-darker);
            box-shadow: 0 6px 24px rgba(0, 0, 0, .18);
        }

        .navbar-inner {
            max-width: 1220px;
            height: 100%;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .nav-brand {
            display: inline-flex;
            align-items: center;
            gap: .65rem;
            text-decoration: none;
            flex-shrink: 0;
        }

        .nav-brand-svg {
            width: 38px;
            height: 42px;
            display: block;
            flex-shrink: 0;
        }

        .nav-brand-text {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: -.02em;
            color: #ffffff;
        }

        .nav-brand-text span {
            color: #4ade80;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: .35rem;
            list-style: none;
        }

        .nav-menu a {
            text-decoration: none;
            color: rgba(255,255,255,.88);
            font-weight: 600;
            font-size: .92rem;
            padding: .5rem 1rem;
            border-radius: var(--radius-full);
            transition: background .2s, color .2s;
            white-space: nowrap;
        }

        .nav-menu a:hover {
            background: rgba(255,255,255,.14);
            color: #ffffff;
        }

        .nav-menu a.active {
            background: rgba(255,255,255,.22);
            color: #ffffff;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: .75rem;
            flex-shrink: 0;
        }

        .nav-cta {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            text-decoration: none;
            background: var(--brand-primary);
            color: #ffffff;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: .9rem;
            padding: .58rem 1.25rem;
            border-radius: var(--radius-md);
            box-shadow: 0 4px 14px rgba(0, 0, 0, .18);
            transition: background .2s, transform .2s;
            white-space: nowrap;
        }

        .nav-cta:hover {
            background: #20bc59;
            transform: translateY(-1px);
        }

        .nav-hamburger {
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 5px;
            width: 44px;
            height: 44px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: var(--radius-sm);
            background: rgba(255,255,255,.08);
            cursor: pointer;
        }

        .nav-hamburger span {
            display: block;
            width: 20px;
            height: 2px;
            background: #ffffff;
            border-radius: 2px;
            transition: transform .25s, opacity .25s;
        }

        .nav-hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .nav-hamburger.open span:nth-child(2) { opacity: 0; }
        .nav-hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

        .mobile-drawer {
            display: none;
            position: fixed;
            top: 72px;
            left: 0;
            right: 0;
            background: var(--brand-darker);
            border-top: 1px solid rgba(255,255,255,.1);
            padding: 1rem 1.25rem 1.5rem;
            z-index: 999;
            box-shadow: 0 16px 32px rgba(0,0,0,.22);
        }

        .mobile-drawer.open {
            display: flex;
            flex-direction: column;
            gap: .4rem;
        }

        .mobile-drawer a {
            text-decoration: none;
            color: rgba(255,255,255,.92);
            font-weight: 600;
            font-size: .95rem;
            padding: .75rem 1rem;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            gap: .65rem;
        }

        .mobile-drawer a:hover,
        .mobile-drawer a.active {
            background: rgba(255,255,255,.16);
            color: #ffffff;
        }

        .mobile-drawer .mobile-cta {
            margin-top: .5rem;
            justify-content: center;
            background: var(--brand-primary);
            color: #ffffff;
            font-weight: 700;
        }

        /* ============================================================
           MAIN CONTENT WRAPPER
        ============================================================ */
        .page-wrapper {
            padding-top: 72px;
            min-height: calc(100vh - 200px);
        }

        /* ============================================================
           FOOTER
        ============================================================ */
        .footer {
            background: var(--slate-900);
            color: #94a3b8;
            padding: 3.5rem 2rem 2rem;
        }

        .footer-inner {
            max-width: 1220px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 2.5rem;
        }

        .footer-brand p {
            margin-top: .85rem;
            font-size: .88rem;
            line-height: 1.7;
            max-width: 310px;
            color: #94a3b8;
        }

        .footer-col h4 {
            color: #ffffff;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: .92rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-bottom: 1rem;
        }

        .footer-col ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: .55rem;
        }

        .footer-col ul a {
            color: #94a3b8;
            text-decoration: none;
            font-size: .88rem;
            transition: color .2s;
        }

        .footer-col ul a:hover {
            color: var(--green-400);
        }

        .footer-bottom {
            max-width: 1220px;
            margin: 2.25rem auto 0;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255,255,255,.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            font-size: .82rem;
            color: #64748b;
        }

        /* ============================================================
           TOAST NOTIFICATION
        ============================================================ */
        .toast-container {
            position: fixed;
            top: 84px;
            right: 1.25rem;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: .75rem;
            pointer-events: none;
        }

        .toast {
            background: #ffffff;
            border-radius: var(--radius-md);
            padding: .95rem 1.2rem;
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: .75rem;
            min-width: 260px;
            max-width: 360px;
            pointer-events: all;
            border-left: 4px solid var(--green-500);
            animation: toastIn .3s ease both;
        }

        .toast.error { border-left-color: var(--red-500); }
        .toast.warning { border-left-color: var(--amber-500); }

        .toast-icon {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--green-100);
            color: var(--green-700);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .85rem;
            flex-shrink: 0;
        }

        .toast.error .toast-icon { background: #fef2f2; color: var(--red-600); }
        .toast.warning .toast-icon { background: #fef3c7; color: #b45309; }

        .toast-text { flex: 1; }
        .toast-title { font-weight: 700; font-size: .875rem; color: var(--slate-800); }
        .toast-msg   { font-size: .8rem; color: var(--slate-600); }

        @keyframes toastIn {
            from { opacity: 0; transform: translateX(120%); }
            to   { opacity: 1; transform: translateX(0); }
        }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media (max-width: 960px) {
            .navbar { padding: 0 1rem; }
            .nav-menu, .nav-cta { display: none; }
            .nav-hamburger { display: flex; }

            .footer-inner {
                grid-template-columns: 1fr 1fr;
                gap: 2rem;
            }
        }

        @media (max-width: 540px) {
            .footer { padding: 2.5rem 1.25rem 1.75rem; }
            .footer-inner {
                grid-template-columns: 1fr;
                gap: 1.75rem;
            }
            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
            .toast-container {
                left: 1rem;
                right: 1rem;
            }
            .toast { max-width: 100%; }
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- ============================================================ NAVBAR -->
<nav class="navbar" id="mainNav">
    <div class="navbar-inner">
        <a href="{{ url('/') }}" class="nav-brand" aria-label="Beranda Pikas B3">
            <svg class="nav-brand-svg" viewBox="0 0 64 72" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M32 3L59 13.5V34.5C59 51.2 47.6 64.2 32 69C16.4 64.2 5 51.2 5 34.5V13.5L32 3Z" fill="#18A94E" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round"/>
                <path d="M29.4 20.8L23.5 31L18.8 28.3L22.5 21.8C23.5 20 25.4 19 27.4 19.2L29.4 20.8Z" fill="#FDE047"/>
                <path d="M33.2 19.2C35.2 19 37.1 20 38.1 21.8L41.8 28.3L44.8 26.6L41.5 34.2L33.4 33.2L36.4 31.4L33 25.4L29.5 25.4L33.2 19.2Z" fill="#FDE047"/>
                <path d="M45.1 35.6L48.1 40.8C49.1 42.5 48.9 44.7 47.6 46.2L44.2 49.4H35.5V44H42.2L44.8 39.5L42.2 35.6H45.1Z" fill="#FDE047"/>
                <path d="M32.5 49.4H24.2C22.1 49.4 20.2 48.2 19.3 46.4L17 42.3L14 44L17.2 36.2L25.4 37.3L22.4 39L25.8 45L32.5 45V49.4Z" fill="#FDE047"/>
            </svg>
            <span class="nav-brand-text">Pikas<span>B3</span></span>
        </a>

        <ul class="nav-menu">
            <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ url('/deteksi') }}" class="{{ request()->is('deteksi*') ? 'active' : '' }}">Cek Sampah</a></li>
            <li><a href="{{ url('/lokasi') }}" class="{{ request()->is('lokasi*') ? 'active' : '' }}">Lokasi Buang</a></li>
            <li><a href="{{ url('/riwayat') }}" class="{{ request()->is('riwayat*') ? 'active' : '' }}">Riwayat</a></li>
            <li><a href="{{ url('/edukasi') }}" class="{{ request()->is('edukasi*') ? 'active' : '' }}">Edukasi</a></li>
        </ul>

        <div class="nav-actions">
            <a href="{{ url('/deteksi') }}" class="nav-cta">
                <i class="fas fa-camera"></i>
                <span>Mulai Cek</span>
            </a>
            <button class="nav-hamburger" id="hamburgerBtn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" onclick="toggleNav()">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</nav>

<div class="mobile-drawer" id="mobileDrawer">
    <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">
        <i class="fas fa-home"></i> Beranda
    </a>
    <a href="{{ url('/deteksi') }}" class="{{ request()->is('deteksi*') ? 'active' : '' }}">
        <i class="fas fa-camera"></i> Cek Sampah
    </a>
    <a href="{{ url('/lokasi') }}" class="{{ request()->is('lokasi*') ? 'active' : '' }}">
        <i class="fas fa-map-marker-alt"></i> Lokasi Buang
    </a>
    <a href="{{ url('/riwayat') }}" class="{{ request()->is('riwayat*') ? 'active' : '' }}">
        <i class="fas fa-history"></i> Riwayat
    </a>
    <a href="{{ url('/edukasi') }}" class="{{ request()->is('edukasi*') ? 'active' : '' }}">
        <i class="fas fa-book-open"></i> Edukasi
    </a>
    <a href="{{ url('/deteksi') }}" class="mobile-cta">
        <i class="fas fa-camera"></i> Mulai Cek Sekarang
    </a>
</div>

<!-- ============================================================ PAGE CONTENT -->
<main class="page-wrapper">
    @yield('content')
</main>

<!-- ============================================================ FOOTER -->
<footer class="footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <a href="{{ url('/') }}" class="nav-brand">
                <svg class="nav-brand-svg" viewBox="0 0 64 72" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M32 3L59 13.5V34.5C59 51.2 47.6 64.2 32 69C16.4 64.2 5 51.2 5 34.5V13.5L32 3Z" fill="#18A94E" stroke="#FFFFFF" stroke-width="2.5" stroke-linejoin="round"/>
                    <path d="M29.4 20.8L23.5 31L18.8 28.3L22.5 21.8C23.5 20 25.4 19 27.4 19.2L29.4 20.8Z" fill="#FDE047"/>
                    <path d="M33.2 19.2C35.2 19 37.1 20 38.1 21.8L41.8 28.3L44.8 26.6L41.5 34.2L33.4 33.2L36.4 31.4L33 25.4L29.5 25.4L33.2 19.2Z" fill="#FDE047"/>
                    <path d="M45.1 35.6L48.1 40.8C49.1 42.5 48.9 44.7 47.6 46.2L44.2 49.4H35.5V44H42.2L44.8 39.5L42.2 35.6H45.1Z" fill="#FDE047"/>
                    <path d="M32.5 49.4H24.2C22.1 49.4 20.2 48.2 19.3 46.4L17 42.3L14 44L17.2 36.2L25.4 37.3L22.4 39L25.8 45L32.5 45V49.4Z" fill="#FDE047"/>
                </svg>
                <span class="nav-brand-text">Pikas<span>B3</span></span>
            </a>
            <p>Platform cerdas untuk membantu masyarakat mengenali dan memilah sampah Berbahaya &amp; Beracun (B3) serta Sampah Biasa agar rumah dan lingkungan tetap aman.</p>
        </div>

        <div class="footer-col">
            <h4>Navigasi Cepat</h4>
            <ul>
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li><a href="{{ url('/deteksi') }}">Cek Kamera Langsung</a></li>
                <li><a href="{{ url('/deteksi#upload') }}">Unggah Foto Sampah</a></li>
                <li><a href="{{ url('/lokasi') }}">Lokasi Buang &amp; Bank Sampah</a></li>
                <li><a href="{{ url('/riwayat') }}">Riwayat Pengecekan</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Edukasi &amp; Panduan</h4>
            <ul>
                <li><a href="{{ url('/edukasi') }}">Apa Itu Sampah B3?</a></li>
                <li><a href="{{ url('/edukasi#jenis') }}">Jenis Sampah B3</a></li>
                <li><a href="{{ url('/edukasi#cara') }}">Cara Buang Aman</a></li>
                <li><a href="{{ url('/edukasi#kuis') }}">Kuis Pengetahuan</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Tentang</h4>
            <ul>
                <li><a href="{{ url('/tentang/tim') }}">Tim Kami</a></li>
                <li><a href="{{ url('/tentang/kontak') }}">Hubungi Kami</a></li>
                <li><a href="{{ url('/tentang/privasi') }}">Kebijakan Privasi</a></li>
                <li><a href="{{ url('/tentang/api-docs') }}">Panduan API</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <span>© {{ date('Y') }} Pikas B3. Dibuat untuk pemilahan sampah yang lebih aman di Indonesia.</span>
        <span>3 Pemeriksaan AI • Ramah Lingkungan</span>
    </div>
</footer>

<!-- ============================================================ TOAST -->
<div class="toast-container" id="toastContainer"></div>

<div id="flash-messages"
     data-success="{{ session('success') }}"
     data-error="{{ session('error') }}"
     style="display: none;">
</div>

<script>
    const nav = document.getElementById('mainNav');
    window.addEventListener('scroll', () => {
        nav.classList.toggle('scrolled', window.scrollY > 16);
    });

    function toggleNav() {
        const drawer = document.getElementById('mobileDrawer');
        const btn = document.getElementById('hamburgerBtn');
        const isOpen = drawer.classList.toggle('open');
        btn.classList.toggle('open', isOpen);
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }

    document.querySelectorAll('#mobileDrawer a').forEach(link => {
        link.addEventListener('click', () => {
            document.getElementById('mobileDrawer').classList.remove('open');
            const btn = document.getElementById('hamburgerBtn');
            btn.classList.remove('open');
            btn.setAttribute('aria-expanded', 'false');
        });
    });

    function showToast(title, msg = '', type = 'success') {
        const c = document.getElementById('toastContainer');
        const icons = { success: 'fa-check', error: 'fa-times', warning: 'fa-exclamation' };
        const t = document.createElement('div');
        t.className = `toast ${type !== 'success' ? type : ''}`;
        t.innerHTML = `
            <div class="toast-icon"><i class="fas ${icons[type] || icons.success}"></i></div>
            <div class="toast-text">
                <div class="toast-title">${title}</div>
                ${msg ? `<div class="toast-msg">${msg}</div>` : ''}
            </div>
            <button onclick="this.parentElement.remove()" aria-label="Tutup" style="background:none;border:none;cursor:pointer;color:#94a3b8;font-size:.85rem;padding:.25rem">✕</button>`;
        c.appendChild(t);
        setTimeout(() => {
            t.style.opacity = '0';
            t.style.transform = 'translateX(120%)';
            t.style.transition = 'all .3s';
            setTimeout(() => t.remove(), 300);
        }, 4500);
    }

    const flashMessages = document.getElementById('flash-messages');
    const successMsg = flashMessages ? flashMessages.getAttribute('data-success') : '';
    const errorMsg = flashMessages ? flashMessages.getAttribute('data-error') : '';

    if (successMsg) showToast('Berhasil', successMsg, 'success');
    if (errorMsg) showToast('Terjadi Kesalahan', errorMsg, 'error');
</script>

@stack('scripts')
</body>
</html>
