@extends('layouts.app')

@section('title', 'Edukasi Sampah B3 — Pikas B3')

@push('styles')
<style>
    .edu-page {
        background: #ffffff;
        padding-bottom: 4.5rem;
    }

    .edu-container {
        max-width: 1220px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    /* ============================================================
       HERO & PENCARIAN INTERAKTIF (Desktop - 9)
    ============================================================ */
    .edu-hero {
        padding: 3.5rem 0 2.5rem;
        text-align: center;
    }

    .edu-badge {
        display: inline-block;
        background: var(--brand-primary);
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .95rem;
        padding: .55rem 1.5rem;
        border-radius: var(--radius-full);
        margin-bottom: 1.25rem;
    }

    .edu-title {
        font-family: var(--font-display);
        font-size: clamp(1.9rem, 4.2vw, 3rem);
        font-weight: 800;
        color: #0f172a;
        line-height: 1.18;
        margin-bottom: .9rem;
    }

    .edu-title span {
        color: var(--brand-primary);
    }

    .edu-subtitle {
        font-size: 1.02rem;
        color: var(--slate-600);
        max-width: 650px;
        margin: 0 auto 2rem;
        line-height: 1.65;
    }

    .edu-search-wrap {
        max-width: 640px;
        margin: 0 auto 1rem;
        background: #ffffff;
        border: 1.5px solid var(--slate-200);
        border-radius: var(--radius-full);
        padding: .4rem .45rem .4rem 1.15rem;
        display: flex;
        align-items: center;
        gap: .65rem;
        box-shadow: var(--shadow-md);
        transition: border-color .2s, box-shadow .2s;
    }

    .edu-search-wrap:focus-within {
        border-color: var(--brand-primary);
        box-shadow: 0 10px 28px rgba(24, 169, 78, .15);
    }

    .edu-search-wrap i {
        color: var(--slate-400);
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .edu-search-input {
        flex: 1;
        min-width: 0;
        border: none;
        outline: none;
        font-family: var(--font-body);
        font-size: .95rem;
        color: #0f172a;
        background: transparent;
    }

    .edu-search-btn {
        border: none;
        background: var(--brand-primary);
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .9rem;
        padding: .68rem 1.35rem;
        border-radius: var(--radius-full);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        flex-shrink: 0;
        transition: background .2s;
    }

    .edu-search-btn:hover { background: var(--brand-dark); }

    .search-status {
        display: none;
        max-width: 640px;
        margin: .75rem auto 0;
        padding: .65rem 1rem;
        border-radius: var(--radius-md);
        background: var(--green-50);
        border: 1px solid var(--green-200);
        color: var(--brand-darker);
        font-size: .88rem;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        text-align: left;
    }

    .search-status.visible { display: flex; }

    .search-reset-btn {
        border: none;
        background: #ffffff;
        color: var(--brand-dark);
        font-weight: 700;
        font-size: .8rem;
        padding: .3rem .75rem;
        border-radius: var(--radius-full);
        cursor: pointer;
        border: 1px solid var(--green-300);
        flex-shrink: 0;
    }

    /* ============================================================
       PERBANDINGAN NON-B3 VS B3 (Desktop - 9)
    ============================================================ */
    .compare-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.75rem;
        margin-top: 2rem;
    }

    .compare-card {
        border-radius: 26px;
        padding: 2rem 1.85rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: opacity .2s, transform .2s;
    }

    .compare-card.nonb3 { background: #eceef1; }
    .compare-card.b3    { background: #f8cfc0; }
    .compare-card.is-hidden { display: none; }

    .compare-head {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.1rem;
    }

    .compare-icon {
        width: 62px;
        height: 62px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        flex-shrink: 0;
    }

    .compare-card.nonb3 .compare-icon { background: #6df085; color: #0b461f; }
    .compare-card.b3    .compare-icon { background: #ef4444; color: #0f172a; }

    .compare-title {
        font-family: var(--font-display);
        font-size: 1.45rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }

    .compare-sub {
        font-size: .88rem;
        font-weight: 600;
        color: var(--brand-darker);
    }

    .compare-desc {
        font-size: .92rem;
        color: #1e293b;
        line-height: 1.65;
        margin-bottom: 1.35rem;
    }

    .compare-pills {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: .75rem;
        margin-bottom: 1.25rem;
    }

    .cmp-pill {
        border-radius: var(--radius-full);
        padding: .58rem .95rem;
        font-size: .84rem;
        font-weight: 700;
        text-align: center;
        color: #0f172a;
    }

    .compare-card.nonb3 .cmp-pill { background: #6df085; }
    .compare-card.b3    .cmp-pill { background: #f59f7f; }
    .cmp-pill.match-highlight {
        outline: 3px solid #0f172a;
        transform: scale(1.02);
    }

    .compare-footer {
        border-radius: var(--radius-full);
        padding: .68rem 1rem;
        font-size: .84rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        text-align: center;
        color: #0f172a;
    }

    .compare-card.nonb3 .compare-footer { background: #6df085; }
    .compare-card.b3    .compare-footer { background: #f59f7f; }

    /* ============================================================
       4 KELOMPOK UTAMA B3 RUMAH TANGGA (Desktop - 8)
    ============================================================ */
    .catalog-section {
        margin-top: 4.5rem;
        padding-top: 3rem;
        border-top: 1.5px solid var(--slate-100);
    }

    .catalog-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1.25rem;
        margin-bottom: 2.25rem;
    }

    .catalog-kicker {
        font-family: var(--font-display);
        font-weight: 800;
        font-size: .82rem;
        letter-spacing: .06em;
        color: var(--brand-primary);
        text-transform: uppercase;
        margin-bottom: .35rem;
    }

    .catalog-title {
        font-family: var(--font-display);
        font-size: clamp(1.55rem, 3vw, 2.25rem);
        font-weight: 800;
        color: #0f172a;
    }

    .catalog-note {
        font-size: .92rem;
        color: var(--slate-500);
        max-width: 400px;
    }

    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.35rem;
    }

    .b3-group-card {
        background: #ffffff;
        border: 1.5px solid var(--slate-200);
        border-radius: 22px;
        padding: 1.45rem 1.3rem;
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform .2s, box-shadow .2s, border-color .2s;
    }

    .b3-group-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
        border-color: var(--green-300);
    }

    .b3-group-card.is-hidden { display: none; }
    .b3-group-card.match-highlight {
        border-color: var(--brand-primary);
        box-shadow: 0 8px 26px rgba(24, 169, 78, .18);
    }

    .b3-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
        margin-bottom: 1rem;
    }

    .b3-card-icon {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #fee2e2;
        color: var(--red-600);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .95rem;
        flex-shrink: 0;
    }

    .danger-pill {
        font-size: .72rem;
        font-weight: 800;
        padding: .28rem .75rem;
        border-radius: var(--radius-full);
        text-transform: uppercase;
        letter-spacing: .03em;
    }

    .danger-pill.red  { background: #fee2e2; color: #b91c1c; }
    .danger-pill.blue { background: #e0f2fe; color: #0369a1; }

    .b3-card-title {
        font-family: var(--font-display);
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: .65rem;
    }

    .b3-card-desc {
        font-size: .84rem;
        color: var(--slate-600);
        line-height: 1.55;
        margin-bottom: .85rem;
    }

    .b3-examples-lbl {
        font-size: .78rem;
        font-weight: 700;
        color: var(--slate-700);
        margin-bottom: .35rem;
    }

    .b3-examples {
        margin: 0 0 1rem 1.05rem;
        font-size: .81rem;
        color: var(--slate-600);
        line-height: 1.5;
    }

    .quick-handle-label {
        font-size: .72rem;
        font-weight: 800;
        color: var(--red-600);
        text-transform: uppercase;
        letter-spacing: .03em;
        margin-bottom: .25rem;
    }

    .quick-handle-text {
        font-size: .8rem;
        color: var(--slate-700);
        line-height: 1.5;
        margin-bottom: 1.15rem;
    }

    .btn-detail-hazard {
        width: 100%;
        border: none;
        background: #eff6ff;
        color: #1e293b;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .8rem;
        padding: .62rem .85rem;
        border-radius: var(--radius-full);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        transition: background .2s, color .2s;
    }

    .btn-detail-hazard:hover {
        background: var(--brand-dark);
        color: #ffffff;
    }

    .empty-search-box {
        display: none;
        text-align: center;
        padding: 2.5rem 1.5rem;
        background: var(--slate-50);
        border: 1.5px dashed var(--slate-200);
        border-radius: 22px;
        margin-top: 1.5rem;
        color: var(--slate-600);
    }
    .empty-search-box.visible { display: block; }

    /* ============================================================
       PROTOKOL AMAN: 3 LANGKAH (Desktop - 10)
    ============================================================ */
    .protocol-section {
        margin-top: 4.5rem;
        padding-top: 3rem;
        border-top: 1.5px solid var(--slate-100);
        text-align: center;
    }

    .protocol-pill {
        display: inline-block;
        background: var(--brand-primary);
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 800;
        font-size: .92rem;
        letter-spacing: .04em;
        padding: .55rem 2.2rem;
        border-radius: var(--radius-full);
        margin-bottom: 1.1rem;
    }

    .protocol-title {
        font-family: var(--font-display);
        font-size: clamp(1.6rem, 3.2vw, 2.3rem);
        font-weight: 800;
        color: #0f172a;
        margin-bottom: .65rem;
    }

    .protocol-sub {
        font-size: .98rem;
        color: var(--slate-600);
        max-width: 660px;
        margin: 0 auto 2.5rem;
    }

    .protocol-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.75rem;
        margin-bottom: 2.5rem;
    }

    .protocol-card {
        background: #ffffff;
        border: 1.5px solid var(--slate-100);
        border-radius: 22px;
        padding: 1.85rem 1.35rem;
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .protocol-num {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: var(--brand-darker);
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 800;
        font-size: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }

    .protocol-icon {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        background: var(--green-100);
        color: var(--brand-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
        margin-bottom: 1rem;
    }

    .protocol-step-title {
        font-family: var(--font-display);
        font-size: 1.08rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: .45rem;
    }

    .protocol-step-desc {
        font-size: .9rem;
        color: var(--slate-600);
        line-height: 1.55;
    }

    .btn-find-tps {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .65rem;
        background: var(--brand-primary);
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .98rem;
        padding: .95rem 2.2rem;
        border-radius: var(--radius-full);
        text-decoration: none;
        box-shadow: 0 8px 24px rgba(24, 169, 78, .28);
        transition: background .2s, transform .2s;
    }

    .btn-find-tps:hover {
        background: var(--brand-dark);
        transform: translateY(-2px);
    }

    /* ============================================================
       KUIS INTERAKTIF (Desktop - 11)
    ============================================================ */
    .quiz-section {
        margin-top: 4.5rem;
    }

    .quiz-card {
        max-width: 920px;
        margin: 0 auto;
        background: #ffffff;
        border: 1.5px solid var(--slate-200);
        border-radius: 26px;
        padding: 2rem 2.15rem;
        box-shadow: var(--shadow-lg);
    }

    .quiz-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .quiz-head-left {
        display: flex;
        align-items: center;
        gap: .9rem;
    }

    .quiz-icon-box {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        background: #6df085;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
        flex-shrink: 0;
    }

    .quiz-title {
        font-family: var(--font-display);
        font-size: 1.3rem;
        font-weight: 800;
        color: #0f172a;
    }

    .quiz-sub {
        font-size: .86rem;
        color: var(--slate-500);
    }

    .quiz-score-badge {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        background: #f1f5f9;
        border: 1px solid var(--slate-200);
        border-radius: var(--radius-full);
        padding: .45rem 1rem;
        font-family: var(--font-display);
        font-weight: 800;
        font-size: .88rem;
        color: #0f172a;
    }

    .quiz-score-badge i { color: var(--brand-primary); }

    .quiz-question-box {
        background: #f1f5f9;
        border-radius: 18px;
        padding: 1.35rem 1.5rem;
        margin-bottom: 1.25rem;
    }

    .quiz-progress {
        font-family: var(--font-display);
        font-size: .78rem;
        font-weight: 800;
        letter-spacing: .04em;
        color: var(--brand-primary);
        text-transform: uppercase;
        margin-bottom: .45rem;
    }

    .quiz-question-text {
        font-family: var(--font-display);
        font-size: 1.18rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.4;
    }

    .quiz-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1.1rem;
    }

    .quiz-opt-btn {
        text-align: left;
        background: #f8fafc;
        border: 2px solid var(--slate-200);
        border-radius: 18px;
        padding: 1rem 1.1rem;
        cursor: pointer;
        display: flex;
        align-items: flex-start;
        gap: .85rem;
        transition: all .2s;
        font-family: var(--font-body);
    }

    .quiz-opt-btn:hover:not(:disabled) {
        border-color: var(--brand-primary);
        background: var(--green-50);
    }

    .quiz-opt-btn:disabled { cursor: default; }

    .quiz-opt-btn.correct {
        background: #ecfdf5;
        border-color: var(--brand-primary);
    }

    .quiz-opt-btn.wrong {
        background: #fef2f2;
        border-color: var(--red-500);
    }

    .quiz-opt-letter {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #ffffff;
        border: 1.5px solid var(--slate-200);
        font-family: var(--font-display);
        font-weight: 800;
        font-size: .88rem;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .quiz-opt-btn.correct .quiz-opt-letter {
        background: var(--brand-primary);
        border-color: var(--brand-primary);
        color: #ffffff;
    }

    .quiz-opt-btn.wrong .quiz-opt-letter {
        background: var(--red-500);
        border-color: var(--red-500);
        color: #ffffff;
    }

    .quiz-opt-title {
        font-family: var(--font-display);
        font-weight: 800;
        font-size: .95rem;
        color: #0f172a;
        margin-bottom: .2rem;
    }

    .quiz-opt-sub {
        font-size: .82rem;
        color: var(--slate-600);
        line-height: 1.45;
    }

    .quiz-feedback {
        display: none;
        border-radius: 14px;
        padding: .95rem 1.15rem;
        font-size: .88rem;
        line-height: 1.55;
        margin-bottom: 1.15rem;
    }
    .quiz-feedback.show { display: block; }
    .quiz-feedback.ok  { background: #dcfce7; color: #14532d; border: 1px solid #86efac; }
    .quiz-feedback.bad { background: #fee2e2; color: #7f1d1d; border: 1px solid #fca5a5; }

    .quiz-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem;
        padding-top: .5rem;
    }

    .quiz-footer-note {
        font-size: .85rem;
        color: var(--slate-500);
    }

    .quiz-actions {
        display: flex;
        gap: .65rem;
        flex-wrap: wrap;
    }

    .btn-quiz-secondary,
    .btn-quiz-next {
        border-radius: var(--radius-full);
        padding: .6rem 1.2rem;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .86rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        transition: all .2s;
    }

    .btn-quiz-secondary {
        background: #f1f5f9;
        border: 1.5px solid var(--slate-200);
        color: #0f172a;
    }
    .btn-quiz-secondary:hover { background: var(--slate-200); }

    .btn-quiz-next {
        background: var(--brand-primary);
        border: none;
        color: #ffffff;
    }
    .btn-quiz-next:hover { background: var(--brand-dark); }

    .quiz-summary {
        display: none;
        text-align: center;
        padding: 1.5rem 1rem;
    }
    .quiz-summary.show { display: block; }

    .quiz-summary-score {
        font-family: var(--font-display);
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--brand-dark);
        margin-bottom: .5rem;
    }

    /* ============================================================
       MODAL DETAIL BAHAYA B3
    ============================================================ */
    .edu-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, .58);
        backdrop-filter: blur(4px);
        z-index: 5000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .edu-modal-overlay.open { display: flex; }

    .edu-modal-box {
        background: #ffffff;
        border-radius: 24px;
        max-width: 540px;
        width: 100%;
        padding: 1.75rem;
        box-shadow: var(--shadow-xl);
    }

    .edu-modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
        padding-bottom: .85rem;
        border-bottom: 1.5px solid var(--slate-100);
    }

    .edu-modal-title {
        font-family: var(--font-display);
        font-size: 1.2rem;
        font-weight: 800;
        color: #0f172a;
    }

    .edu-modal-close {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: none;
        background: var(--slate-100);
        color: var(--slate-600);
        cursor: pointer;
        font-size: .95rem;
    }

    .edu-modal-body p {
        font-size: .92rem;
        color: var(--slate-700);
        line-height: 1.65;
        margin-bottom: .85rem;
    }

    .edu-modal-list {
        margin: 0 0 1rem 1.2rem;
        font-size: .88rem;
        color: var(--slate-700);
        line-height: 1.6;
    }

    /* ============================================================
       RESPONSIVE (TABLET & SMARTPHONE 375px)
    ============================================================ */
    @media (max-width: 1024px) {
        .catalog-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 768px) {
        .edu-container { padding: 0 1.25rem; }
        .compare-grid  { grid-template-columns: 1fr; }
        .protocol-grid { grid-template-columns: 1fr; gap: 1.15rem; }
        .quiz-options  { grid-template-columns: 1fr; }
    }

    @media (max-width: 540px) {
        .edu-container { padding: 0 1rem; }
        .edu-hero { padding: 2.25rem 0 1.75rem; }
        .edu-search-wrap { padding: .35rem .35rem .35rem .9rem; }
        .edu-search-btn span { display: none; }
        .edu-search-btn { padding: .65rem .95rem; }
        .compare-card { padding: 1.45rem 1.15rem; }
        .compare-pills { grid-template-columns: 1fr; }
        .catalog-grid { grid-template-columns: 1fr; }
        .quiz-card { padding: 1.35rem 1.1rem; }
        .btn-find-tps { width: 100%; }
    }
</style>
@endpush

@section('content')
<div class="edu-page">
    <div class="edu-container">

        <!-- HERO & PENCARIAN INTERAKTIF (Desktop - 9) -->
        <section class="edu-hero">
            <div class="edu-badge">Edukasi Lingkungan &amp; Keselamatan B3</div>
            <h1 class="edu-title">Pahami Sampah <span>B3</span> di Sekitarmu</h1>
            <p class="edu-subtitle">
                Kenali, pisahkan, dan buang sampah berbahaya rumah tangga dengan aman demi melindungi keluarga serta kelestarian lingkungan kita.
            </p>

            <form class="edu-search-wrap" onsubmit="event.preventDefault(); filterEducation();">
                <i class="fas fa-search"></i>
                <input
                    type="text"
                    id="eduSearchInput"
                    class="edu-search-input"
                    placeholder="Cari jenis benda... contoh: baterai, kaca, lampu, jarum suntik"
                    oninput="filterEducation()"
                    aria-label="Cari jenis sampah"
                >
                <button type="submit" class="edu-search-btn">
                    <span>Telusuri</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <div class="search-status" id="searchStatus">
                <span id="searchStatusText"></span>
                <button type="button" class="search-reset-btn" onclick="resetEduSearch()">Reset</button>
            </div>
        </section>

        <!-- PERBANDINGAN LIMBAH BIASA VS BERBAHAYA (Desktop - 9) -->
        <section aria-label="Perbandingan limbah biasa dan limbah berbahaya">
            <div class="compare-grid">
                <div class="compare-card nonb3 searchable-card" data-keywords="botol plastik kardus kertas bersih sisa makanan kompos kaleng minuman daun organik non b3 biasa daur ulang">
                    <div>
                        <div class="compare-head">
                            <div class="compare-icon"><i class="fas fa-recycle"></i></div>
                            <div>
                                <h2 class="compare-title">Limbah Biasa (Non-B3)</h2>
                                <div class="compare-sub">Dapat dikelola &amp; didaur ulang</div>
                            </div>
                        </div>
                        <p class="compare-desc">
                            Sisa konsumsi rumah tangga yang tidak memiliki kandungan bahan kimia aktif berbahaya. Dapat diurai secara alami atau dipilah untuk didaur ulang.
                        </p>
                        <div class="compare-pills">
                            <div class="cmp-pill searchable-pill" data-keywords="botol plastik gelas kemasan">Botol &amp; plastik</div>
                            <div class="cmp-pill searchable-pill" data-keywords="kardus kertas koran buku">Kardus &amp; kertas bersih</div>
                            <div class="cmp-pill searchable-pill" data-keywords="sisa makanan kompos sayur buah daun">Sisa makanan / kompos</div>
                            <div class="cmp-pill searchable-pill" data-keywords="kaleng makanan minuman aluminium kaca">Kaleng makanan &amp; minuman</div>
                        </div>
                    </div>
                    <div class="compare-footer">
                        <i class="fas fa-check-circle"></i>
                        <span>Aman disetor ke bank sampah dan komposter organik</span>
                    </div>
                </div>

                <div class="compare-card b3 searchable-card" data-keywords="baterai aki bekas lampu neon led kaleng cat thinner pelarut solvent masker jarum suntik obat elektronik hp powerbank beracun b3 berbahaya">
                    <div>
                        <div class="compare-head">
                            <div class="compare-icon"><i class="fas fa-skull-crossbones"></i></div>
                            <div>
                                <h2 class="compare-title">Limbah Berbahaya (B3)</h2>
                                <div class="compare-sub" style="color:#991b1b">Bahan berbahaya dan beracun</div>
                            </div>
                        </div>
                        <p class="compare-desc">
                            Sampah yang mengandung residu kimiawi beracun, mudah terbakar, atau bersifat korosif. Berisiko mencemari tanah, air tanah, dan mengancam kesehatan pernapasan.
                        </p>
                        <div class="compare-pills">
                            <div class="cmp-pill searchable-pill" data-keywords="baterai aki bekas">Baterai &amp; aki bekas</div>
                            <div class="cmp-pill searchable-pill" data-keywords="lampu neon led kaleng cat">Lampu &amp; kaleng cat</div>
                            <div class="cmp-pill searchable-pill" data-keywords="cat thinner pelarut solvent">Cat, thinner &amp; pelarut</div>
                            <div class="cmp-pill searchable-pill" data-keywords="masker jarum suntik medis obat">Masker &amp; jarum suntik</div>
                        </div>
                    </div>
                    <div class="compare-footer">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>Dilarang keras dicampur dengan sampah harian atau dibakar</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4 KELOMPOK UTAMA SAMPAH B3 RUMAH TANGGA (Desktop - 8) -->
        <section class="catalog-section" id="jenis">
            <div class="catalog-header">
                <div>
                    <div class="catalog-kicker">Katalog Spesifik</div>
                    <h2 class="catalog-title">4 Kategori Utama B3 Rumah Tangga</h2>
                </div>
                <p class="catalog-note">
                    Kenali karakteristik masing-masing bahaya dan lakukan isolasi fisik sebelum membawanya ke fasilitas pengumpulan resmi.
                </p>
            </div>

            <div class="catalog-grid">
                <!-- 1. Elektronik & Baterai -->
                <article class="b3-group-card searchable-card" data-keywords="elektronik baterai aa aaa kancing aki kendaraan ups powerbank hp rusak charger kabel logam berat">
                    <div>
                        <div class="b3-card-top">
                            <div class="b3-card-icon"><i class="fas fa-battery-three-quarters"></i></div>
                            <span class="danger-pill red">Sangat Beracun</span>
                        </div>
                        <h3 class="b3-card-title">Elektronik &amp; Baterai</h3>
                        <p class="b3-card-desc">
                            Mengandung logam berat (timbal, merkuri, kadmium, litium) yang mudah bocor, memicu percikan api, dan mencemari air sumur.
                        </p>
                        <div class="b3-examples-lbl">Contoh:</div>
                        <ul class="b3-examples">
                            <li>Baterai AA, AAA, &amp; baterai kancing</li>
                            <li>Aki kendaraan &amp; UPS</li>
                            <li>Powerbank &amp; HP rusak</li>
                        </ul>
                        <div class="quick-handle-label">Penanganan Cepat:</div>
                        <p class="quick-handle-text">
                            Tutup kedua kutub baterai dengan selotip/isolasi transparan untuk mencegah percikan api atau korsleting.
                        </p>
                    </div>
                    <button type="button" class="btn-detail-hazard" onclick="openHazardModal('elektronik')">
                        <span>Lihat Detail Bahaya</span>
                        <i class="fas fa-eye"></i>
                    </button>
                </article>

                <!-- 2. Kimia & Pembersih -->
                <article class="b3-group-card searchable-card" data-keywords="kimia pembersih lantai keramik klorin pemutih insektisida semprot nyamuk obat nyamuk aerosol pilok cat thinner deterjen">
                    <div>
                        <div class="b3-card-top">
                            <div class="b3-card-icon"><i class="fas fa-spray-can"></i></div>
                            <span class="danger-pill red">Korosif &amp; Toksik</span>
                        </div>
                        <h3 class="b3-card-title">Kimia &amp; Pembersih</h3>
                        <p class="b3-card-desc">
                            Cairan asam kuat, klorin, dan kaleng aerosol bertekanan mudah meledak jika terkena panas serta menimbulkan iritasi saluran napas.
                        </p>
                        <div class="b3-examples-lbl">Contoh:</div>
                        <ul class="b3-examples">
                            <li>Pembersih lantai &amp; keramik</li>
                            <li>Insektisida / semprot nyamuk</li>
                            <li>Kaleng aerosol, pilok, &amp; cat</li>
                        </ul>
                        <div class="quick-handle-label">Penanganan Cepat:</div>
                        <p class="quick-handle-text">
                            Jangan menusuk atau membakar tabung aerosol. Pertahankan label asli botol agar petugas mengetahui isinya.
                        </p>
                    </div>
                    <button type="button" class="btn-detail-hazard" onclick="openHazardModal('kimia')">
                        <span>Lihat Detail Bahaya</span>
                        <i class="fas fa-eye"></i>
                    </button>
                </article>

                <!-- 3. Obat & Limbah Medis -->
                <article class="b3-group-card searchable-card" data-keywords="obat kedaluwarsa antibiotik tablet sirup jarum suntik lancet insulin termometer air raksa masker medis">
                    <div>
                        <div class="b3-card-top">
                            <div class="b3-card-icon"><i class="fas fa-pills"></i></div>
                            <span class="danger-pill red">Sangat Beracun</span>
                        </div>
                        <h3 class="b3-card-title">Obat &amp; Limbah Medis</h3>
                        <p class="b3-card-desc">
                            Obat kedaluwarsa berpotensi mencemari ekosistem air, memicu resistensi antibiotik, dan benda tajam medis dapat melukai petugas kebersihan.
                        </p>
                        <div class="b3-examples-lbl">Contoh:</div>
                        <ul class="b3-examples">
                            <li>Antibiotik &amp; tablet sisa</li>
                            <li>Jarum suntik &amp; lancet insulin</li>
                            <li>Termometer air raksa retak</li>
                        </ul>
                        <div class="quick-handle-label">Penanganan Cepat:</div>
                        <p class="quick-handle-text">
                            Pisahkan tablet dari kemasan, rusak label nama, dan masukkan jarum suntik ke dalam botol plastik tebal tertutup rapat.
                        </p>
                    </div>
                    <button type="button" class="btn-detail-hazard" onclick="openHazardModal('medis')">
                        <span>Lihat Detail Bahaya</span>
                        <i class="fas fa-eye"></i>
                    </button>
                </article>

                <!-- 4. Lampu & Kaca -->
                <article class="b3-group-card searchable-card" data-keywords="lampu neon tl cfl spiral kompak bohlam merkuri pecahan kaca kimia cermin">
                    <div>
                        <div class="b3-card-top">
                            <div class="b3-card-icon"><i class="fas fa-lightbulb"></i></div>
                            <span class="danger-pill blue">Uap Beracun</span>
                        </div>
                        <h3 class="b3-card-title">Lampu &amp; Kaca</h3>
                        <p class="b3-card-desc">
                            Lampu fluorescent (TL/neon dan CFL) mengandung uap merkuri yang sangat berbahaya bagi sistem saraf jika pecah dan terhirup.
                        </p>
                        <div class="b3-examples-lbl">Contoh:</div>
                        <ul class="b3-examples">
                            <li>Lampu neon tabung TL</li>
                            <li>Lampu CFL spiral kompak</li>
                            <li>Pecahan kaca kimia / lab</li>
                        </ul>
                        <div class="quick-handle-label">Penanganan Cepat:</div>
                        <p class="quick-handle-text">
                            Bungkus tabung lampu utuh dengan kardus atau karton pelindung tebal agar tidak pecah selama penyimpanan dan pengangkutan.
                        </p>
                    </div>
                    <button type="button" class="btn-detail-hazard" onclick="openHazardModal('lampu')">
                        <span>Lihat Detail Bahaya</span>
                        <i class="fas fa-eye"></i>
                    </button>
                </article>
            </div>

            <div class="empty-search-box" id="emptySearchBox">
                <i class="fas fa-search" style="font-size:2rem;color:var(--slate-400);margin-bottom:.65rem;display:block"></i>
                <p style="font-weight:700;color:#0f172a;margin-bottom:.25rem">Benda tidak ditemukan di panduan cepat</p>
                <p style="font-size:.88rem;margin-bottom:1rem">Coba kata kunci lain seperti <strong>baterai</strong>, <strong>lampu</strong>, <strong>obat</strong>, <strong>cat</strong>, atau cek fotonya langsung lewat kamera.</p>
                <a href="{{ url('/deteksi') }}" class="btn-find-tps" style="padding:.65rem 1.4rem;font-size:.88rem">
                    <i class="fas fa-camera"></i> Cek Foto Sampah Sekarang
                </a>
            </div>
        </section>

        <!-- PROTOKOL AMAN: 3 LANGKAH (Desktop - 10) -->
        <section class="protocol-section" id="cara">
            <div class="protocol-pill">PROTOKOL STANDAR</div>
            <h2 class="protocol-title">3 Langkah Aman Membuang Sampah B3</h2>
            <p class="protocol-sub">
                Ikuti panduan ringkas berikut agar petugas kebersihan dan lingkungan di sekitar hunianmu tetap aman dari zat beracun.
            </p>

            <div class="protocol-grid">
                <div class="protocol-card">
                    <div class="protocol-num">1</div>
                    <div class="protocol-icon"><i class="fas fa-box-open"></i></div>
                    <h3 class="protocol-step-title">Pisahkan &amp; Bungkus Rapat</h3>
                    <p class="protocol-step-desc">
                        Jangan campur sampah B3 dengan sampah harian lainnya. Bungkus atau masukkan ke wadah tertutup dan beri label peringatan.
                    </p>
                </div>

                <div class="protocol-card">
                    <div class="protocol-num">2</div>
                    <div class="protocol-icon"><i class="fas fa-lock"></i></div>
                    <h3 class="protocol-step-title">Simpan di Tempat Kering</h3>
                    <p class="protocol-step-desc">
                        Simpan sementara di tempat sejuk, kering, jauh dari sinar matahari langsung, sumber api, serta jangkauan anak-anak dan hewan peliharaan.
                    </p>
                </div>

                <div class="protocol-card">
                    <div class="protocol-num">3</div>
                    <div class="protocol-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <h3 class="protocol-step-title">Bawa ke Lokasi Buang Resmi</h3>
                    <p class="protocol-step-desc">
                        Kumpulkan sampah B3 lalu serahkan ke Drop Box B3, e-Waste point, atau Bank Sampah Induk resmi terdekat.
                    </p>
                </div>
            </div>

            <a href="{{ url('/lokasi') }}" class="btn-find-tps">
                <i class="fas fa-paper-plane"></i>
                <span>Temukan Lokasi Buang Terdekat</span>
            </a>
        </section>

        <!-- KUIS INTERAKTIF (Desktop - 11) -->
        <section class="quiz-section" id="kuis">
            <div class="quiz-card">
                <div class="quiz-header">
                    <div class="quiz-head-left">
                        <div class="quiz-icon-box"><i class="fas fa-question-circle"></i></div>
                        <div>
                            <h2 class="quiz-title">Uji Pengetahuan Sampahmu</h2>
                            <p class="quiz-sub">Mini Kuis Interaktif Seputar Bahaya Limbah B3 (5 Soal)</p>
                        </div>
                    </div>
                    <div class="quiz-score-badge">
                        <i class="fas fa-bullseye"></i>
                        <span id="quizScoreLabel">Skor: 0 / 5</span>
                    </div>
                </div>

                <div id="quizBody">
                    <div class="quiz-question-box">
                        <div class="quiz-progress" id="quizProgress">PERTANYAAN 1 DARI 5</div>
                        <div class="quiz-question-text" id="quizQuestionText"></div>
                    </div>

                    <div class="quiz-options" id="quizOptions"></div>

                    <div class="quiz-feedback" id="quizFeedback"></div>

                    <div class="quiz-footer">
                        <span class="quiz-footer-note">Bagikan pengetahuan ini kepada keluarga &amp; tetangga sekitar.</span>
                        <div class="quiz-actions">
                            <button type="button" class="btn-quiz-secondary" onclick="restartQuiz()">
                                <i class="fas fa-redo"></i> Ulangi Kuis
                            </button>
                            <button type="button" class="btn-quiz-next" id="quizNextBtn" onclick="nextQuestion()" style="display:none">
                                <span id="quizNextText">Pertanyaan Berikutnya</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="quiz-summary" id="quizSummary">
                    <div class="quiz-summary-score" id="quizFinalScore">5 / 5</div>
                    <h3 style="font-family:var(--font-display);font-size:1.35rem;font-weight:800;color:#0f172a;margin-bottom:.5rem" id="quizSummaryTitle">
                        Luar Biasa!
                    </h3>
                    <p style="color:var(--slate-600);max-width:520px;margin:0 auto 1.5rem;font-size:.95rem" id="quizSummaryMsg"></p>
                    <div style="display:flex;justify-content:center;gap:.85rem;flex-wrap:wrap">
                        <button type="button" class="btn-quiz-next" onclick="restartQuiz()">
                            <i class="fas fa-redo"></i> Main Lagi
                        </button>
                        <a href="{{ url('/deteksi') }}" class="btn-quiz-secondary" style="text-decoration:none">
                            <i class="fas fa-camera"></i> Cek Sampah Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>

<!-- Modal Detail Bahaya B3 -->
<div class="edu-modal-overlay" id="hazardModal" onclick="closeHazardModal(event)">
    <div class="edu-modal-box">
        <div class="edu-modal-head">
            <h3 class="edu-modal-title" id="hazardModalTitle">Detail Bahaya B3</h3>
            <button type="button" class="edu-modal-close" onclick="closeHazardModal()" aria-label="Tutup modal">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="edu-modal-body" id="hazardModalBody"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
/* ============================================================
   PENCARIAN INTERAKTIF JENIS SAMPAH
============================================================ */
function filterEducation() {
    const rawQuery = document.getElementById('eduSearchInput').value.trim();
    const q = rawQuery.toLowerCase();
    const cards = document.querySelectorAll('.searchable-card');
    const pills = document.querySelectorAll('.searchable-pill');
    const statusBar = document.getElementById('searchStatus');
    const statusText = document.getElementById('searchStatusText');
    const emptyBox = document.getElementById('emptySearchBox');

    pills.forEach(p => p.classList.remove('match-highlight'));

    if (!q) {
        cards.forEach(c => c.classList.remove('is-hidden', 'match-highlight'));
        statusBar.classList.remove('visible');
        emptyBox.classList.remove('visible');
        return;
    }

    let matchCount = 0;
    cards.forEach(card => {
        const text = (card.textContent + ' ' + (card.dataset.keywords || '')).toLowerCase();
        const matched = text.includes(q);
        card.classList.toggle('is-hidden', !matched);
        card.classList.toggle('match-highlight', matched);
        if (matched) matchCount++;
    });

    pills.forEach(pill => {
        const pText = (pill.textContent + ' ' + (pill.dataset.keywords || '')).toLowerCase();
        if (pText.includes(q)) {
            pill.classList.add('match-highlight');
        }
    });

    statusBar.classList.add('visible');
    statusText.innerHTML = matchCount > 0
        ? `Ditemukan <strong>${matchCount}</strong> kartu panduan untuk kata kunci "<strong>${escapeHtml(rawQuery)}</strong>".`
        : `Tidak ada panduan yang cocok dengan "<strong>${escapeHtml(rawQuery)}</strong>".`;

    emptyBox.classList.toggle('visible', matchCount === 0);
}

function resetEduSearch() {
    document.getElementById('eduSearchInput').value = '';
    filterEducation();
}

function escapeHtml(str) {
    return str.replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
}

/* ============================================================
   MODAL DETAIL BAHAYA B3
============================================================ */
const HAZARD_DETAILS = {
    elektronik: {
        title: 'Bahaya Limbah Elektronik & Baterai',
        summary: 'Baterai bekas, aki, dan perangkat elektronik rusak mengandung logam berat beracun seperti timbal, kadmium, nikel, dan litium.',
        risks: [
            'Jika terbakar atau tertimbun di TPA terbuka, logam berat merembes ke air tanah.',
            'Baterai litium yang terjepit atau korslet dapat memicu percikan api di truk sampah.',
            'Paparan timbal jangka panjang berbahaya bagi tumbuh kembang anak.'
        ],
        steps: 'Tempelkan selotip di kedua ujung kutub baterai, pisahkan dari sampah basah, lalu setorkan ke Drop Box e-Waste atau Bank Sampah Induk.'
    },
    kimia: {
        title: 'Bahaya Limbah Kimia & Pembersih',
        summary: 'Pembersih kamar mandi asam kuat, pemutih klorin, cat, thinner, dan kaleng aerosol mengandung senyawa volatil serta bahan mudah meledak.',
        risks: [
            'Kaleng aerosol bertekanan dapat meledak jika terkena panas atau tertekan alat pemadat sampah.',
            'Pencampuran bahan kimia berbeda (misal pemutih dan asam pembersih) menghasilkan gas klorin beracun.',
            'Sisa cat dan pelarut merusak kesuburan tanah dan mencemari sungai.'
        ],
        steps: 'Tutup rapat wadah aslinya tanpa melepas label, simpan di ruang berventilasi baik, dan bawa ke titik pengumpulan B3.'
    },
    medis: {
        title: 'Bahaya Obat Kedaluwarsa & Limbah Medis',
        summary: 'Sisa antibiotik, obat keras kedaluwarsa, jarum suntik, maupun termometer air raksa berisiko membahayakan lingkungan dan manusia.',
        risks: [
            'Pembuangan antibiotik ke kloset atau selokan dapat memicu bakteri kebal obat di perairan.',
            'Jarum suntik dan benda tajam medis dapat melukai petugas kebersihan dan menularkan infeksi.',
            'Uap merkuri dari termometer pecah sangat beracun bila terhirup.'
        ],
        steps: 'Masukkan jarum/benda tajam ke botol plastik tebal yang tertutup rapat dan berlabel; serahkan obat sisa ke apotek atau fasilitas kesehatan yang menerima pengembalian obat.'
    },
    lampu: {
        title: 'Bahaya Lampu Neon (TL/CFL) & Kaca Khusus',
        summary: 'Lampu tabung neon dan lampu hemat energi CFL berisi sedikit uap merkuri serta lapisan fosfor berbahaya di dalam kacanya.',
        risks: [
            'Saat lampu pecah, uap merkuri langsung menyebar di udara dan berbahaya bila terhirup.',
            'Pecahan kaca tajam berisiko melukai tangan petugas pemilah sampah.'
        ],
        steps: 'Jangan mematahkan lampu bekas. Bungkus utuh dengan kardus bekas atau koran tebal, beri tulisan "Awas Pecahan Lampu B3", dan antarkan ke Drop Box B3.'
    }
};

function openHazardModal(key) {
    const info = HAZARD_DETAILS[key];
    if (!info) return;
    document.getElementById('hazardModalTitle').textContent = info.title;
    document.getElementById('hazardModalBody').innerHTML = `
        <p>${info.summary}</p>
        <p style="font-weight:700;color:#b91c1c;margin-bottom:.35rem">Risiko Utama:</p>
        <ul class="edu-modal-list">
            ${info.risks.map(r => `<li>${r}</li>`).join('')}
        </ul>
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:14px;padding:.9rem 1rem">
            <strong style="color:#0b5428;display:block;margin-bottom:.25rem">Langkah Aman:</strong>
            <span style="font-size:.88rem;color:#1e293b">${info.steps}</span>
        </div>
    `;
    document.getElementById('hazardModal').classList.add('open');
}

function closeHazardModal(e) {
    if (e && e.target !== document.getElementById('hazardModal')) return;
    document.getElementById('hazardModal').classList.remove('open');
}

/* ============================================================
   KUIS INTERAKTIF (5 SOAL)
============================================================ */
const QUIZ_DATA = [
    {
        question: 'Apakah baterai remote TV bekas boleh dibuang langsung ke tempat sampah rumah tangga biasa?',
        options: [
            { letter: 'A', title: 'Boleh, karena ukurannya kecil', desc: 'Baterai kecil dianggap tidak berbahaya jika dibuang ke tempat pembuangan akhir.' },
            { letter: 'B', title: 'Tidak Boleh! Mengandung racun B3', desc: 'Mengandung logam berat yang merembes ke air sumur warga dan tanah pertanian.' }
        ],
        correct: 1,
        explanation: 'Benar! Baterai bekas termasuk Sampah B3 karena mengandung logam berat seperti timbal, kadmium, dan merkuri yang dapat mencemari air dan tanah.'
    },
    {
        question: 'Bagaimana cara paling aman menangani lampu neon (TL) atau lampu spiral CFL yang sudah mati?',
        options: [
            { letter: 'A', title: 'Patahkan dulu supaya muat di kantong sampah', desc: 'Agar tidak memakan banyak tempat di keranjang sampah.' },
            { letter: 'B', title: 'Bungkus utuh dengan kardus & serahkan ke Drop Box B3', desc: 'Mencegah lampu pecah agar uap merkurinya tidak terhirup.' }
        ],
        correct: 1,
        explanation: 'Lampu neon dan CFL mengandung uap merkuri beracun. Membungkusnya utuh dengan pelindung karton mencegah kaca pecah dan uap menyebar.'
    },
    {
        question: 'Di rumah ada jarum suntik bekas pakai atau lancet cek gula darah. Langkah terbaiknya adalah...',
        options: [
            { letter: 'A', title: 'Masukkan ke botol plastik tebal tertutup & beri label', desc: 'Melindungi petugas kebersihan agar tidak tertusuk jarum.' },
            { letter: 'B', title: 'Bungkus tisu tipis lalu buang ke tong sampah dapur', desc: 'Asal tertutup tisu sudah dianggap cukup aman.' }
        ],
        correct: 0,
        explanation: 'Limbah medis tajam harus diisolasi di wadah keras anti-tembus (seperti botol plastik tebal tertutup rapat) sebelum diserahkan ke fasilitas medis atau Drop Box B3.'
    },
    {
        question: 'Manakah kelompok benda berikut yang tergolong Sampah Biasa (Non-B3) dan aman didaur ulang?',
        options: [
            { letter: 'A', title: 'Botol air mineral bersih, kardus, dan kaleng minuman', desc: 'Tidak mengandung residu kimia berbahaya dan bernilai guna ulang.' },
            { letter: 'B', title: 'Kaleng cat minyak, thinner, dan semprotan nyamuk bekas', desc: 'Wadah logam atau kaleng selalu mudah didaur ulang langsung.' }
        ],
        correct: 0,
        explanation: 'Botol plastik bersih, kardus, dan kaleng minuman adalah Sampah Biasa (Non-B3). Sebaliknya, kaleng cat, thinner, dan aerosol termasuk Sampah B3.'
    },
    {
        question: 'Apa bahaya membuang sisa obat antibiotik atau tablet kedaluwarsa langsung ke kloset/saluran air?',
        options: [
            { letter: 'A', title: 'Tidak apa-apa karena langsung larut terbawa air', desc: 'Obat akan hilang dan menjadi netral di selokan.' },
            { letter: 'B', title: 'Mencemari perairan & memicu bakteri kebal antibiotik', desc: 'Zat aktif obat merusak ekosistem air dan berbahaya bagi kesehatan.' }
        ],
        correct: 1,
        explanation: 'Membuang obat ke saluran air tidak menghilangkan senyawa aktifnya, melainkan mencemari perairan dan berpotensi memicu resistensi antibiotik.'
    }
];

let currentIdx = 0;
let quizScore  = 0;
let answered   = false;

function renderQuestion() {
    answered = false;
    const q = QUIZ_DATA[currentIdx];
    document.getElementById('quizProgress').textContent = `PERTANYAAN ${currentIdx + 1} DARI ${QUIZ_DATA.length}`;
    document.getElementById('quizQuestionText').textContent = q.question;
    document.getElementById('quizScoreLabel').textContent = `Skor: ${quizScore} / ${QUIZ_DATA.length}`;

    const fb = document.getElementById('quizFeedback');
    fb.className = 'quiz-feedback';
    fb.textContent = '';

    const nextBtn = document.getElementById('quizNextBtn');
    nextBtn.style.display = 'none';
    document.getElementById('quizNextText').textContent =
        currentIdx === QUIZ_DATA.length - 1 ? 'Lihat Skor Akhir' : 'Pertanyaan Berikutnya';

    const optWrap = document.getElementById('quizOptions');
    optWrap.innerHTML = '';

    q.options.forEach((opt, idx) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'quiz-opt-btn';
        btn.onclick = () => selectAnswer(idx);

        const letter = document.createElement('div');
        letter.className = 'quiz-opt-letter';
        letter.textContent = opt.letter;

        const textWrap = document.createElement('div');
        const title = document.createElement('div');
        title.className = 'quiz-opt-title';
        title.textContent = opt.title;
        const sub = document.createElement('div');
        sub.className = 'quiz-opt-sub';
        sub.textContent = opt.desc;

        textWrap.appendChild(title);
        textWrap.appendChild(sub);
        btn.appendChild(letter);
        btn.appendChild(textWrap);
        optWrap.appendChild(btn);
    });
}

function selectAnswer(chosenIdx) {
    if (answered) return;
    answered = true;

    const q = QUIZ_DATA[currentIdx];
    const buttons = document.querySelectorAll('.quiz-opt-btn');
    buttons.forEach((btn, idx) => {
        btn.disabled = true;
        if (idx === q.correct) {
            btn.classList.add('correct');
        } else if (idx === chosenIdx) {
            btn.classList.add('wrong');
        }
    });

    const isCorrect = chosenIdx === q.correct;
    if (isCorrect) quizScore++;

    document.getElementById('quizScoreLabel').textContent = `Skor: ${quizScore} / ${QUIZ_DATA.length}`;

    const fb = document.getElementById('quizFeedback');
    fb.className = `quiz-feedback show ${isCorrect ? 'ok' : 'bad'}`;
    fb.innerHTML = `<strong>${isCorrect ? 'Jawaban Tepat!' : 'Kurang Tepat.'}</strong> ${q.explanation}`;

    document.getElementById('quizNextBtn').style.display = 'inline-flex';
}

function nextQuestion() {
    if (currentIdx < QUIZ_DATA.length - 1) {
        currentIdx++;
        renderQuestion();
    } else {
        showQuizSummary();
    }
}

function showQuizSummary() {
    document.getElementById('quizBody').style.display = 'none';
    const summary = document.getElementById('quizSummary');
    summary.classList.add('show');
    document.getElementById('quizFinalScore').textContent = `${quizScore} / ${QUIZ_DATA.length}`;

    let title = 'Bagus, Terus Belajar!';
    let msg = 'Kamu sudah mulai memahami bahaya sampah B3. Yuk baca kembali panduan di atas agar makin teliti saat memilah sampah di rumah.';
    if (quizScore >= 4) {
        title = 'Hebat! Pengetahuan B3 Kamu Sangat Baik!';
        msg = 'Kamu sudah paham cara memilah dan menangani sampah berbahaya rumah tangga dengan aman. Bagikan pengetahuan ini ke orang terdekatmu!';
    }
    document.getElementById('quizSummaryTitle').textContent = title;
    document.getElementById('quizSummaryMsg').textContent = msg;
}

function restartQuiz() {
    currentIdx = 0;
    quizScore = 0;
    document.getElementById('quizSummary').classList.remove('show');
    document.getElementById('quizBody').style.display = 'block';
    renderQuestion();
}

document.addEventListener('DOMContentLoaded', () => {
    renderQuestion();
});
</script>
@endpush
