@extends('layouts.app')

@section('title', 'Hubungi Kami — Pikas B3')

@push('styles')
<style>
    .contact-page {
        background: #ffffff;
        padding: 3rem 2rem 4.5rem;
        min-height: calc(100vh - 72px);
    }
    .contact-inner {
        max-width: 1080px;
        margin: 0 auto;
    }
    .contact-header {
        margin-bottom: 2.25rem;
    }
    .contact-pill {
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
    .contact-title {
        font-family: var(--font-display);
        font-size: clamp(1.7rem, 3.2vw, 2.35rem);
        font-weight: 800;
        color: #0f172a;
        margin-bottom: .45rem;
    }
    .contact-sub {
        color: var(--slate-600);
        max-width: 600px;
    }
    .contact-grid {
        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        gap: 2rem;
        align-items: start;
    }
    .info-box {
        background: var(--brand-mint);
        border-radius: 24px;
        padding: 1.85rem;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    .info-row {
        display: flex;
        align-items: flex-start;
        gap: .9rem;
    }
    .info-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #ffffff;
        color: var(--brand-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .info-lbl {
        font-family: var(--font-display);
        font-weight: 800;
        font-size: .88rem;
        color: #0f172a;
    }
    .info-val {
        font-size: .9rem;
        color: var(--slate-700);
    }
    .form-card {
        background: #ffffff;
        border: 1.5px solid var(--slate-200);
        border-radius: 24px;
        padding: 1.85rem;
        box-shadow: var(--shadow-sm);
    }
    .form-group {
        margin-bottom: 1.1rem;
    }
    .form-label {
        display: block;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .85rem;
        color: #0f172a;
        margin-bottom: .4rem;
    }
    .form-control {
        width: 100%;
        padding: .7rem .95rem;
        border-radius: 12px;
        border: 1.5px solid var(--slate-200);
        font-family: var(--font-body);
        font-size: .92rem;
        outline: none;
    }
    .form-control:focus {
        border-color: var(--brand-primary);
        box-shadow: 0 0 0 3px rgba(24, 169, 78, .12);
    }
    .btn-submit-msg {
        width: 100%;
        padding: .85rem 1.5rem;
        border-radius: var(--radius-md);
        border: none;
        background: var(--brand-primary);
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .95rem;
        cursor: pointer;
    }
    .btn-submit-msg:hover { background: var(--brand-dark); }
    .alert-err {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        border-radius: 12px;
        padding: .75rem 1rem;
        font-size: .85rem;
        margin-bottom: 1rem;
    }

    @media (max-width: 820px) {
        .contact-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 540px) {
        .contact-page { padding: 2rem 1rem 3.5rem; }
        .info-box, .form-card { padding: 1.35rem; }
    }
</style>
@endpush

@section('content')
<div class="contact-page">
    <div class="contact-inner">
        <div class="contact-header">
            <div class="contact-pill">Hubungi Kami</div>
            <h1 class="contact-title">Masukan &amp; Informasi Kontak</h1>
            <p class="contact-sub">
                Punya saran penambahan lokasi Bank Sampah, pertanyaan seputar pengelolaan sampah B3, atau kendala penggunaan? Kirimkan pesan kepada tim kami.
            </p>
        </div>

        <div class="contact-grid">
            <div class="info-box">
                <div class="info-row">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <div class="info-lbl">Email Resmi</div>
                        <div class="info-val">[email@pikasb3-placeholder.com]</div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <div class="info-lbl">Alamat Kampus / Organisasi</div>
                        <div class="info-val">[Alamat Kampus / Laboratorium Penelitian Placeholder, Indonesia]</div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <div class="info-lbl">Jam Operasional Respon</div>
                        <div class="info-val">Senin–Jumat, 09.00–17.00 WIB</div>
                    </div>
                </div>
            </div>

            <div class="form-card">
                @if($errors->any())
                    <div class="alert-err">
                        <ul style="margin-left:1rem">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('tentang.kontak.send') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="name">Nama Lengkap</label>
                        <input class="form-control" type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan namamu" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email">Alamat Email</label>
                        <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="subject">Topik</label>
                        <input class="form-control" type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Contoh: Usulan titik Drop Box B3 baru">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="message">Pesan</label>
                        <textarea class="form-control" id="message" name="message" rows="4" placeholder="Tulis pesanmu di sini..." required>{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn-submit-msg">
                        <i class="fas fa-paper-plane"></i> Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
