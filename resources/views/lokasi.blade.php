@extends('layouts.app')

@section('title', 'Lokasi Buang Sampah & Bank Sampah Resmi DKI Jakarta — Pikas B3')

@php
    $countDropbox = $locations->where('type', 'drop_box_b3')->count();
    $countFpsB3   = $locations->where('type', 'collection_point_b3')->count();
    $countBsi     = $locations->where('type', 'bank_sampah_induk')->count();
    $countBsu     = $locations->where('type', 'bank_sampah_unit')->count();
    $geojsonBase  = url('/geojson');
    $detailApiBase = url('/api/lokasi/dlh-detail');
@endphp

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" crossorigin="">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" crossorigin="">
<style>
    .lokasi-page {
        background: #ffffff;
        min-height: calc(100vh - 72px);
        padding: 2.25rem 2rem 4rem;
    }

    .lokasi-inner {
        max-width: 1240px;
        margin: 0 auto;
    }

    .lokasi-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .lokasi-kicker {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        background: var(--brand-mint);
        color: var(--brand-darker);
        font-family: var(--font-display);
        font-weight: 800;
        font-size: .78rem;
        padding: .35rem .9rem;
        border-radius: var(--radius-full);
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: .5rem;
    }

    .lokasi-title {
        font-family: var(--font-display);
        font-size: clamp(1.55rem, 3vw, 2.15rem);
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }

    .lokasi-sub {
        color: var(--slate-600);
        font-size: .94rem;
        max-width: 720px;
        margin-top: .35rem;
        line-height: 1.55;
    }

    .btn-gps {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .55rem;
        min-height: 46px;
        padding: .72rem 1.45rem;
        border-radius: var(--radius-full);
        border: none;
        background: var(--brand-primary);
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .92rem;
        cursor: pointer;
        box-shadow: 0 6px 18px rgba(24, 169, 78, .28);
        transition: background .2s, transform .15s;
        white-space: nowrap;
    }

    .btn-gps:hover {
        background: var(--brand-dark);
        transform: translateY(-1px);
    }

    /* Ringkasan Cepat Data Resmi */
    .lokasi-stats-bar {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .75rem;
        margin-bottom: 1.15rem;
    }

    .loc-stat-pill {
        background: #f8fafc;
        border: 1.5px solid var(--slate-200);
        border-radius: 16px;
        padding: .75rem 1rem;
        display: flex;
        align-items: center;
        gap: .75rem;
    }

    .loc-stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: .95rem;
        flex-shrink: 0;
    }

    .loc-stat-val {
        font-family: var(--font-display);
        font-weight: 800;
        font-size: 1.15rem;
        color: #0f172a;
        line-height: 1.1;
    }

    .loc-stat-lbl {
        font-size: .76rem;
        color: var(--slate-600);
        font-weight: 600;
    }

    /* Filter & Search Bar */
    .lokasi-toolbar {
        background: var(--green-50);
        border: 1.5px solid var(--green-200);
        border-radius: 20px;
        padding: 1.05rem 1.15rem;
        display: flex;
        flex-direction: column;
        gap: .85rem;
        margin-bottom: 1.45rem;
    }

    .filter-pills {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .5rem;
    }

    .loc-filter-btn {
        min-height: 36px;
        padding: .38rem .92rem;
        border-radius: var(--radius-full);
        border: 1.5px solid var(--slate-200);
        background: #ffffff;
        color: var(--slate-700);
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .8rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        transition: all .2s;
    }

    .loc-filter-btn:hover { border-color: var(--brand-primary); }
    .loc-filter-btn.active {
        background: var(--brand-dark);
        border-color: var(--brand-dark);
        color: #ffffff;
    }
    .loc-filter-btn.dropbox-pill.active {
        background: #ea580c;
        border-color: #ea580c;
        color: #ffffff;
    }
    .loc-filter-btn.fps-pill.active {
        background: #b45309;
        border-color: #b45309;
        color: #ffffff;
    }
    .loc-filter-btn.bsi-pill.active {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }
    .loc-filter-btn.b3-only-pill.active {
        background: #991b1b;
        border-color: #991b1b;
        color: #ffffff;
    }

    /* Filter Wilayah Bertingkat seperti e-Bank Sampah DLH DKI */
    .cascade-filters {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .65rem;
    }

    .cascade-field {
        display: flex;
        flex-direction: column;
        gap: .25rem;
    }

    .cascade-field label {
        font-size: .74rem;
        font-weight: 700;
        color: var(--slate-700);
        padding-left: .15rem;
    }

    .toolbar-search-row {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: .65rem;
        align-items: center;
    }

    .loc-search-wrap {
        position: relative;
    }

    .loc-search-wrap i {
        position: absolute;
        left: .95rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--slate-400);
    }

    .loc-search-input,
    .loc-region-select {
        width: 100%;
        min-height: 40px;
        border-radius: var(--radius-md);
        border: 1.5px solid var(--slate-200);
        background: #ffffff;
        font-family: var(--font-body);
        font-size: .86rem;
        color: #0f172a;
        outline: none;
    }

    .loc-search-input { padding: .45rem 1rem .45rem 2.4rem; }
    .loc-region-select { padding: .42rem .75rem; }

    .loc-region-select:disabled {
        background: #f1f5f9;
        color: var(--slate-400);
        cursor: not-allowed;
    }

    .loc-search-input:focus,
    .loc-region-select:focus {
        border-color: var(--brand-primary);
        box-shadow: 0 0 0 3px rgba(24, 169, 78, .12);
    }

    .btn-reset-filter {
        min-height: 40px;
        padding: .45rem .95rem;
        border-radius: var(--radius-md);
        border: 1.5px solid var(--slate-300);
        background: #ffffff;
        color: var(--slate-700);
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .8rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        white-space: nowrap;
        transition: all .2s;
    }

    .btn-reset-filter:hover {
        border-color: var(--brand-primary);
        color: var(--brand-darker);
    }

    /* Main Split Grid */
    .lokasi-grid {
        display: grid;
        grid-template-columns: 1.12fr 0.88fr;
        gap: 1.4rem;
        align-items: start;
    }

    .map-card {
        background: #ffffff;
        border: 1.5px solid var(--slate-200);
        border-radius: 22px;
        overflow: hidden;
        box-shadow: var(--shadow-md);
        position: sticky;
        top: 86px;
    }

    #wasteMap {
        width: 100%;
        height: 540px;
        z-index: 1;
    }

    .map-legend {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .65rem;
        padding: .85rem 1.1rem;
        background: var(--slate-50);
        border-top: 1px solid var(--slate-200);
        font-size: .77rem;
        font-weight: 700;
        color: var(--slate-700);
    }

    .legend-items {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .85rem;
    }

    .legend-dot {
        display: inline-flex;
        align-items: center;
        gap: .38rem;
    }

    .dot-swatch {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }

    /* Custom Leaflet Pin & Dot */
    .pikas-pin {
        width: 32px;
        height: 32px;
        border-radius: 50% 50% 50% 0;
        transform: rotate(-45deg);
        border: 2.5px solid #ffffff;
        box-shadow: 0 3px 10px rgba(0, 0, 0, .28);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .pikas-pin i {
        transform: rotate(45deg);
        color: #ffffff;
        font-size: .74rem;
    }

    .pikas-bsu-dot {
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background: #16a34a;
        border: 2.5px solid #ffffff;
        box-shadow: 0 2px 6px rgba(0, 0, 0, .3);
        transition: transform .15s;
    }
    .pikas-bsu-dot:hover { transform: scale(1.3); }

    .pikas-user-pin {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #2563eb;
        border: 3px solid #ffffff;
        box-shadow: 0 0 0 6px rgba(37, 99, 235, .28);
    }

    /* Location Cards List */
    .list-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .4rem;
        margin-bottom: .8rem;
        font-size: .84rem;
        font-weight: 700;
        color: var(--slate-600);
    }

    .location-list {
        display: flex;
        flex-direction: column;
        gap: .9rem;
        max-height: 550px;
        overflow-y: auto;
        padding-right: .25rem;
    }

    .loc-card {
        background: #ffffff;
        border: 1.5px solid var(--slate-200);
        border-radius: 18px;
        padding: 1.05rem 1.15rem;
        box-shadow: var(--shadow-sm);
        transition: border-color .2s, box-shadow .2s;
    }

    .loc-card:hover,
    .loc-card.highlighted {
        border-color: var(--brand-primary);
        box-shadow: var(--shadow-md);
    }

    .loc-card-badges {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .4rem;
        margin-bottom: .5rem;
    }

    .type-badge {
        font-size: .72rem;
        font-weight: 800;
        padding: .22rem .65rem;
        border-radius: var(--radius-full);
    }

    .type-badge.drop_box_b3         { background: #ffedd5; color: #c2410c; }
    .type-badge.collection_point_b3 { background: #fef3c7; color: #92400e; }
    .type-badge.bank_sampah_induk   { background: #fee2e2; color: #b91c1c; }
    .type-badge.bank_sampah_unit    { background: #dcfce7; color: #166534; }

    .b3-accept-badge {
        font-size: .71rem;
        font-weight: 700;
        padding: .2rem .6rem;
        border-radius: var(--radius-full);
    }
    .b3-accept-badge.yes { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
    .b3-accept-badge.no  { background: var(--slate-100); color: var(--slate-600); }

    .distance-badge {
        margin-left: auto;
        font-family: var(--font-display);
        font-size: .75rem;
        font-weight: 800;
        color: var(--brand-darker);
        background: var(--brand-mint);
        padding: .22rem .65rem;
        border-radius: var(--radius-full);
    }

    .loc-name {
        font-family: var(--font-display);
        font-size: 1.02rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: .2rem;
    }

    .loc-region {
        font-size: .79rem;
        font-weight: 700;
        color: var(--brand-dark);
        margin-bottom: .45rem;
    }

    .loc-meta {
        font-size: .82rem;
        color: var(--slate-600);
        line-height: 1.5;
        display: flex;
        flex-direction: column;
        gap: .28rem;
        margin-bottom: .8rem;
    }

    .loc-meta div {
        display: flex;
        align-items: flex-start;
        gap: .45rem;
    }

    .loc-meta i {
        margin-top: .22rem;
        color: var(--slate-400);
        width: 14px;
        flex-shrink: 0;
    }

    .loc-card-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
    }

    .btn-loc-map,
    .btn-loc-gmaps,
    .btn-loc-detail {
        min-height: 38px;
        border-radius: 11px;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .79rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .38rem;
        text-decoration: none;
        cursor: pointer;
        transition: all .2s;
        padding: .45rem .75rem;
        flex: 1 1 auto;
    }

    .btn-loc-map {
        background: var(--green-50);
        border: 1.5px solid var(--green-300);
        color: var(--brand-darker);
    }
    .btn-loc-map:hover {
        background: var(--brand-dark);
        border-color: var(--brand-dark);
        color: #ffffff;
    }

    .btn-loc-detail {
        background: #f8fafc;
        border: 1.5px solid var(--slate-300);
        color: #0f172a;
    }
    .btn-loc-detail:hover {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }

    .btn-loc-gmaps {
        background: var(--brand-primary);
        border: 1.5px solid var(--brand-primary);
        color: #ffffff;
    }
    .btn-loc-gmaps:hover {
        background: var(--brand-dark);
        border-color: var(--brand-dark);
    }

    .btn-load-more {
        margin-top: .85rem;
        width: 100%;
        min-height: 44px;
        border-radius: 14px;
        border: 1.5px dashed var(--brand-primary);
        background: var(--green-50);
        color: var(--brand-darker);
        font-family: var(--font-display);
        font-weight: 800;
        font-size: .86rem;
        cursor: pointer;
        transition: all .2s;
    }
    .btn-load-more:hover {
        background: var(--brand-primary);
        color: #ffffff;
    }

    .empty-loc-state {
        display: none;
        text-align: center;
        padding: 2.5rem 1rem;
        border: 1.5px dashed var(--slate-200);
        border-radius: 20px;
        color: var(--slate-500);
    }
    .empty-loc-state.show { display: block; }

    /* Modal Detail & Kurs Sampah DLH */
    .dlh-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, .58);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .dlh-modal-backdrop.open { display: flex; }

    .dlh-modal-card {
        width: 100%;
        max-width: 520px;
        max-height: 88vh;
        background: #ffffff;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(0, 0, 0, .3);
        display: flex;
        flex-direction: column;
    }

    .dlh-modal-head {
        background: #0f172a;
        color: #ffffff;
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .dlh-modal-head h3 {
        font-family: var(--font-display);
        font-size: 1.05rem;
        font-weight: 800;
        margin: 0;
    }

    .dlh-modal-close {
        background: rgba(255, 255, 255, .14);
        border: none;
        color: #ffffff;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 1rem;
    }

    .dlh-modal-body {
        padding: 1.2rem 1.25rem;
        overflow-y: auto;
        font-size: .88rem;
        color: var(--slate-700);
    }

    .kurs-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: .55rem 0;
        border-bottom: 1px solid var(--slate-100);
        gap: .75rem;
    }

    .kurs-price {
        font-family: var(--font-display);
        font-weight: 800;
        color: var(--brand-darker);
        background: var(--green-50);
        padding: .2rem .55rem;
        border-radius: 8px;
        white-space: nowrap;
        font-size: .82rem;
    }

    /* Responsive (Tablet & Smartphone 375px) */
    @media (max-width: 960px) {
        .lokasi-stats-bar { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .cascade-filters { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .lokasi-grid { grid-template-columns: 1fr; }
        .map-card { position: static; }
        #wasteMap { height: 400px; }
        .location-list { max-height: none; overflow-y: visible; }
    }

    @media (max-width: 580px) {
        .lokasi-page { padding: 1.4rem .9rem 3rem; }
        .btn-gps { width: 100%; }
        .cascade-filters { grid-template-columns: 1fr; }
        .toolbar-search-row { grid-template-columns: 1fr; }
        #wasteMap { height: 320px; }
        .loc-card-actions { flex-direction: column; }
    }
</style>
@endpush

@section('content')
<div class="lokasi-page">
    <div class="lokasi-inner">

        <!-- Header -->
        <div class="lokasi-header">
            <div>
                <div class="lokasi-kicker">
                    <i class="fas fa-map-marked-alt"></i>
                    <span>Data Resmi DLH Provinsi DKI Jakarta</span>
                </div>
                <h1 class="lokasi-title">Lokasi Buang Sampah B3 &amp; Bank Sampah</h1>
                <p class="lokasi-sub">
                    Memuat <strong>{{ number_format($locations->count(), 0, ',', '.') }} titik resmi</strong> dari portal e-Bank Sampah &amp; e-Waste Dinas LH DKI Jakarta beserta batas wilayah kota, filter bertingkat Kecamatan/Kelurahan/RW, dan penunjuk arah GPS terdekat.
                </p>
            </div>
            <button type="button" class="btn-gps" id="btnFindNearest" onclick="findNearestFromMe()">
                <i class="fas fa-crosshairs"></i>
                <span>Cari Terdekat dari Saya</span>
            </button>
        </div>

        <!-- Ringkasan Jumlah Fasilitas -->
        <div class="lokasi-stats-bar">
            <div class="loc-stat-pill">
                <div class="loc-stat-icon" style="background:#ea580c"><i class="fas fa-biohazard"></i></div>
                <div>
                    <div class="loc-stat-val">{{ $countDropbox }}</div>
                    <div class="loc-stat-lbl">Drop Box B3 / e-Waste</div>
                </div>
            </div>
            <div class="loc-stat-pill">
                <div class="loc-stat-icon" style="background:#b45309"><i class="fas fa-warehouse"></i></div>
                <div>
                    <div class="loc-stat-val">{{ $countFpsB3 }}</div>
                    <div class="loc-stat-lbl">Pos &amp; TPS B3 (FPSSSB3)</div>
                </div>
            </div>
            <div class="loc-stat-pill">
                <div class="loc-stat-icon" style="background:#dc2626"><i class="fas fa-recycle"></i></div>
                <div>
                    <div class="loc-stat-val">{{ $countBsi }}</div>
                    <div class="loc-stat-lbl">Bank Sampah Induk (BSI)</div>
                </div>
            </div>
            <div class="loc-stat-pill">
                <div class="loc-stat-icon" style="background:#16a34a"><i class="fas fa-leaf"></i></div>
                <div>
                    <div class="loc-stat-val">{{ number_format($countBsu, 0, ',', '.') }}</div>
                    <div class="loc-stat-lbl">Bank Sampah Unit (BSU)</div>
                </div>
            </div>
        </div>

        <!-- Toolbar Filter & Search -->
        <div class="lokasi-toolbar">
            <div class="filter-pills">
                <button type="button" class="loc-filter-btn active" data-type-btn="official_physical" onclick="setTypeFilter('official_physical', this)">
                    <i class="fas fa-landmark"></i> Fasilitas Publik Resmi
                </button>
                <button type="button" class="loc-filter-btn dropbox-pill" data-type-btn="drop_box_b3" onclick="setTypeFilter('drop_box_b3', this)">
                    <i class="fas fa-biohazard"></i> Drop Box B3
                </button>
                <button type="button" class="loc-filter-btn fps-pill" data-type-btn="collection_point_b3" onclick="setTypeFilter('collection_point_b3', this)">
                    <i class="fas fa-warehouse"></i> Pos &amp; TPS B3
                </button>
                <button type="button" class="loc-filter-btn bsi-pill" data-type-btn="bank_sampah_induk" onclick="setTypeFilter('bank_sampah_induk', this)">
                    <i class="fas fa-recycle"></i> Bank Sampah Induk (BSI)
                </button>
                <button type="button" class="loc-filter-btn" data-type-btn="bank_sampah_unit" onclick="setTypeFilter('bank_sampah_unit', this)">
                    <i class="fas fa-leaf"></i> Posko Warga / BSU RW
                </button>
                <button type="button" class="loc-filter-btn" data-type-btn="all" onclick="setTypeFilter('all', this)">Semua Titik</button>
                <button type="button" class="loc-filter-btn b3-only-pill" id="btnOnlyB3" onclick="toggleOnlyB3(this)">
                    <i class="fas fa-shield-alt"></i> Hanya Terima B3
                </button>
            </div>

            <div id="bsuNoticeBanner" style="display:none;align-items:flex-start;gap:.65rem;background:#fefce8;border:1px solid #fde047;color:#854d0e;border-radius:12px;padding:.75rem 1rem;font-size:.82rem;line-height:1.45;">
                <i class="fas fa-info-circle" style="margin-top:.18rem;flex-shrink:0;"></i>
                <div>
                    <strong>Info Bank Sampah Unit (BSU):</strong> Titik BSU dikelola swadaya oleh warga RT/RW (umumnya di rumah pengurus atau balai warga dan hanya buka saat jadwal penimbangan, bukan TPS/tempat sampah umum). Gunakan tab <strong>Fasilitas Publik Resmi</strong> untuk lokasi fisik Drop Box B3, TPS, atau Bank Sampah Induk.
                </div>
            </div>

            <!-- Filter Bertingkat Wilayah seperti dev.banksampah.dinaslhdki.id -->
            <div class="cascade-filters">
                <div class="cascade-field">
                    <label for="locRegionSelect">Kota / Kabupaten</label>
                    <select id="locRegionSelect" class="loc-region-select" onchange="onRegionChange()">
                        <option value="all">Semua Kota</option>
                        @foreach($regions as $region)
                            <option value="{{ $region }}">{{ $region }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="cascade-field">
                    <label for="locKecamatanSelect">Kecamatan</label>
                    <select id="locKecamatanSelect" class="loc-region-select" onchange="onKecamatanChange()" disabled>
                        <option value="all">Semua Kecamatan</option>
                    </select>
                </div>
                <div class="cascade-field">
                    <label for="locKelurahanSelect">Kelurahan</label>
                    <select id="locKelurahanSelect" class="loc-region-select" onchange="onKelurahanChange()" disabled>
                        <option value="all">Semua Kelurahan</option>
                    </select>
                </div>
                <div class="cascade-field">
                    <label for="locRwSelect">RW (Rukun Warga)</label>
                    <select id="locRwSelect" class="loc-region-select" onchange="applyLocationFilters()" disabled>
                        <option value="all">Semua RW</option>
                    </select>
                </div>
            </div>

            <div class="toolbar-search-row">
                <div class="loc-search-wrap">
                    <i class="fas fa-search"></i>
                    <input
                        type="text"
                        id="locSearchInput"
                        class="loc-search-input"
                        placeholder="Cari nama tempat, stasiun MRT/KRL, kelurahan, alamat, atau jenis sampah..."
                        oninput="applyLocationFilters()"
                        aria-label="Cari lokasi buang sampah"
                    >
                </div>
                <button type="button" class="btn-reset-filter" onclick="resetAllFilters()">
                    <i class="fas fa-undo"></i>
                    <span>Reset</span>
                </button>
            </div>
        </div>

        <!-- Split Map & List -->
        <div class="lokasi-grid">
            <!-- Peta Leaflet + GeoJSON Wilayah DKI -->
            <div class="map-card">
                <div id="wasteMap" aria-label="Peta lokasi bank sampah dan drop box B3 DKI Jakarta"></div>
                <div class="map-legend">
                    <div class="legend-items">
                        <span class="legend-dot"><span class="dot-swatch" style="background:#ea580c"></span> Drop Box B3</span>
                        <span class="legend-dot"><span class="dot-swatch" style="background:#b45309"></span> Pos/TPS B3</span>
                        <span class="legend-dot"><span class="dot-swatch" style="background:#dc2626"></span> BSI (Induk)</span>
                        <span class="legend-dot"><span class="dot-swatch" style="background:#16a34a"></span> BSU (Unit)</span>
                    </div>
                    <span id="gpsStatusText" style="color:var(--slate-500)">OpenStreetMap + Batas Wilayah DKI</span>
                </div>
            </div>

            <!-- Daftar Kartu Lokasi -->
            <div>
                <div class="list-header">
                    <span id="locCountText">Menampilkan {{ number_format($locations->count(), 0, ',', '.') }} lokasi</span>
                    <span id="sortModeText">Urutan: Prioritas B3 &amp; Nama</span>
                </div>

                <div class="location-list" id="locationList"></div>
                <button type="button" id="btnLoadMore" class="btn-load-more" style="display:none" onclick="loadMoreCards()"></button>

                <div class="empty-loc-state" id="emptyLocState">
                    <i class="fas fa-map-pin" style="font-size:2rem;color:var(--slate-400);margin-bottom:.5rem;display:block"></i>
                    <strong>Tidak ada lokasi yang cocok dengan filter.</strong>
                    <p style="font-size:.86rem;margin-top:.3rem">Coba pilih "Semua Jenis" atau tekan tombol Reset.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Modal Detail Resmi & Kurs Sampah DLH DKI -->
<div id="dlhDetailModal" class="dlh-modal-backdrop" onclick="if(event.target===this) closeDlhModal()">
    <div class="dlh-modal-card" role="dialog" aria-modal="true" aria-labelledby="dlhModalTitle">
        <div class="dlh-modal-head">
            <h3 id="dlhModalTitle">Detail Bank Sampah</h3>
            <button type="button" class="dlh-modal-close" onclick="closeDlhModal()" aria-label="Tutup">&times;</button>
        </div>
        <div class="dlh-modal-body" id="dlhModalBody">
            Memuat detail...
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js" crossorigin=""></script>
<script id="waste-locations-json" type="application/json">@json($locations)</script>
<script>
const ALL_LOCATIONS = JSON.parse(document.getElementById('waste-locations-json').textContent || '[]');
const GEOJSON_BASE = @json($geojsonBase);
const DETAIL_API_BASE = @json($detailApiBase);

const DEFAULT_CENTER = [-6.1845, 106.8432];
const DEFAULT_ZOOM = 11.5;
const PAGE_SIZE = 24;

let map = null;
let markersLayer = null;
let userMarker = null;
let markersById = {};
let geoLayers = {};

let activeType = 'official_physical';
let onlyB3 = false;
let userCoords = null; // { lat, lng }
let currentFiltered = [];
let renderedLimit = PAGE_SIZE;

const TYPE_PRIORITY = {
    drop_box_b3: 1,
    collection_point_b3: 2,
    bank_sampah_induk: 3,
    bank_sampah_unit: 4
};

const PIN_META = {
    drop_box_b3:         { color: '#ea580c', icon: 'fa-biohazard', isDot: false },
    collection_point_b3: { color: '#b45309', icon: 'fa-warehouse', isDot: false },
    bank_sampah_induk:   { color: '#dc2626', icon: 'fa-recycle',   isDot: false },
    bank_sampah_unit:    { color: '#16a34a', icon: 'fa-leaf',      isDot: true  }
};

const CITY_GEO_MAP = [
    { key: 'jakbar',  match: 'barat' },
    { key: 'jakpus',  match: 'pusat' },
    { key: 'jaksel',  match: 'selatan' },
    { key: 'jaktim',  match: 'timur' },
    { key: 'jakut',   match: 'utara' },
    { key: 'kep1000', match: 'seribu' }
];

function haversineKm(lat1, lon1, lat2, lon2) {
    const toRad = deg => deg * (Math.PI / 180);
    const R = 6371;
    const dLat = toRad(lat2 - lat1);
    const dLon = toRad(lon2 - lon1);
    const a =
        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
        Math.sin(dLon / 2) * Math.sin(dLon / 2);
    return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
}

function createMarkersGroup() {
    if (typeof L.markerClusterGroup === 'function') {
        return L.markerClusterGroup({
            chunkedLoading: true,
            maxClusterRadius: 46,
            spiderfyOnMaxZoom: true,
            showCoverageOnHover: false,
            disableClusteringAtZoom: 16
        });
    }
    return L.layerGroup();
}

function initMap() {
    map = L.map('wasteMap', { scrollWheelZoom: true }).setView(DEFAULT_CENTER, DEFAULT_ZOOM);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors • Data: DLH DKI Jakarta'
    }).addTo(map);

    loadGeoBoundaries();
    markersLayer = createMarkersGroup();
    markersLayer.addTo(map);
}

function loadGeoBoundaries() {
    const cities = ['jakut', 'jaksel', 'jakpus', 'jaktim', 'jakbar', 'kep1000'];
    cities.forEach(city => {
        fetch(`${GEOJSON_BASE}/id-jk-${city}.geojson`)
            .then(r => r.ok ? r.json() : null)
            .then(geo => {
                if (!geo) return;
                const layer = L.geoJSON(geo, {
                    style: {
                        color: '#4f9bd9',
                        weight: 1.5,
                        fillColor: '#ffffff',
                        fillOpacity: 0.06
                    }
                }).addTo(map);
                layer.bringToBack();
                geoLayers[city] = layer;
            })
            .catch(() => {});
    });
}

function getCityGeoKey(regionName) {
    const val = (regionName || '').toLowerCase();
    const found = CITY_GEO_MAP.find(item => val.includes(item.match));
    return found ? found.key : null;
}

function zoomToCityGeo(regionName) {
    if (!map) return;
    if (!regionName || regionName === 'all') {
        map.setView(DEFAULT_CENTER, DEFAULT_ZOOM);
        return;
    }
    const key = getCityGeoKey(regionName);
    if (key && geoLayers[key]) {
        map.fitBounds(geoLayers[key].getBounds(), { padding: [36, 36], maxZoom: 13 });
    }
}

function zoomToKecamatanGeo(regionName, kecName) {
    if (!map) return;
    if (!kecName || kecName === 'all') {
        zoomToCityGeo(regionName);
        return;
    }
    const key = getCityGeoKey(regionName);
    if (key && geoLayers[key]) {
        const target = kecName.trim().toLowerCase();
        let matchedBounds = null;
        geoLayers[key].eachLayer(subLayer => {
            const props = subLayer.feature && subLayer.feature.properties ? subLayer.feature.properties : {};
            const featName = String(props.name || props.NAMA_KEC || '').trim().toLowerCase();
            if (featName && (featName === target || featName.includes(target) || target.includes(featName))) {
                matchedBounds = subLayer.getBounds();
            }
        });
        if (matchedBounds) {
            map.fitBounds(matchedBounds, { padding: [36, 36], maxZoom: 15 });
            return;
        }
    }
    // Fallback ke titik lokasi hasil filter
    const pts = currentFiltered.filter(x => x.latitude && x.longitude).map(x => [x.latitude, x.longitude]);
    if (pts.length) {
        map.fitBounds(L.latLngBounds(pts), { padding: [45, 45], maxZoom: 15 });
    }
}

function createPinIcon(type) {
    const cfg = PIN_META[type] || PIN_META.bank_sampah_unit;
    if (cfg.isDot) {
        return L.divIcon({
            className: '',
            html: `<div class="pikas-bsu-dot" title="Bank Sampah Unit (BSU)"></div>`,
            iconSize: [15, 15],
            iconAnchor: [8, 8],
            popupAnchor: [0, -10]
        });
    }
    return L.divIcon({
        className: '',
        html: `<div class="pikas-pin" style="background:${cfg.color}"><i class="fas ${cfg.icon}"></i></div>`,
        iconSize: [32, 32],
        iconAnchor: [16, 32],
        popupAnchor: [0, -30]
    });
}

function populateSelect(el, values, placeholder, isNumeric = false) {
    const list = Array.from(values).filter(Boolean);
    if (isNumeric) {
        list.sort((a, b) => (parseInt(a, 10) || 0) - (parseInt(b, 10) || 0));
    } else {
        list.sort((a, b) => a.localeCompare(b));
    }
    el.innerHTML = `<option value="all">${placeholder}</option>` +
        list.map(v => `<option value="${escapeHtml(v)}">${escapeHtml(isNumeric ? 'RW ' + v.padStart(2, '0') : v)}</option>`).join('');
    el.disabled = list.length === 0;
}

function matchesActiveType(loc) {
    if (activeType === 'official_physical') return loc.type !== 'bank_sampah_unit';
    if (activeType === 'all') return true;
    return loc.type === activeType;
}

function getMapsLink(loc) {
    const official = (loc.maps_url || '').trim();
    if (official) return official;
    return `https://www.google.com/maps/dir/?api=1&destination=${loc.latitude},${loc.longitude}`;
}

function onRegionChange() {
    const region = document.getElementById('locRegionSelect').value;
    const kecSelect = document.getElementById('locKecamatanSelect');
    const kelSelect = document.getElementById('locKelurahanSelect');
    const rwSelect  = document.getElementById('locRwSelect');

    if (region === 'all') {
        populateSelect(kecSelect, [], 'Semua Kecamatan');
    } else {
        const kecs = new Set(ALL_LOCATIONS.filter(l => matchesActiveType(l) && l.region === region && l.kecamatan).map(l => l.kecamatan));
        populateSelect(kecSelect, kecs, 'Semua Kecamatan');
    }
    populateSelect(kelSelect, [], 'Semua Kelurahan');
    populateSelect(rwSelect, [], 'Semua RW');

    applyLocationFilters();
    zoomToCityGeo(region);
}

function onKecamatanChange() {
    const region = document.getElementById('locRegionSelect').value;
    const kec    = document.getElementById('locKecamatanSelect').value;
    const kelSelect = document.getElementById('locKelurahanSelect');
    const rwSelect  = document.getElementById('locRwSelect');

    if (kec === 'all') {
        populateSelect(kelSelect, [], 'Semua Kelurahan');
    } else {
        const kels = new Set(ALL_LOCATIONS.filter(l => matchesActiveType(l) && l.region === region && l.kecamatan === kec && l.kelurahan).map(l => l.kelurahan));
        populateSelect(kelSelect, kels, 'Semua Kelurahan');
    }
    populateSelect(rwSelect, [], 'Semua RW');

    applyLocationFilters();
    zoomToKecamatanGeo(region, kec);
}

function onKelurahanChange() {
    const region = document.getElementById('locRegionSelect').value;
    const kec    = document.getElementById('locKecamatanSelect').value;
    const kel    = document.getElementById('locKelurahanSelect').value;
    const rwSelect = document.getElementById('locRwSelect');

    if (kel === 'all') {
        populateSelect(rwSelect, [], 'Semua RW');
    } else {
        const rws = new Set(ALL_LOCATIONS.filter(l => matchesActiveType(l) && l.region === region && l.kecamatan === kec && l.kelurahan === kel && l.rw).map(l => l.rw));
        populateSelect(rwSelect, rws, 'Semua RW', true);
    }

    applyLocationFilters();
}

function resetAllFilters() {
    activeType = 'official_physical';
    onlyB3 = false;
    document.querySelectorAll('.loc-filter-btn[data-type-btn]').forEach(b => b.classList.toggle('active', b.dataset.typeBtn === 'official_physical'));
    document.getElementById('btnOnlyB3').classList.remove('active');
    document.getElementById('locSearchInput').value = '';
    document.getElementById('locRegionSelect').value = 'all';
    populateSelect(document.getElementById('locKecamatanSelect'), [], 'Semua Kecamatan');
    populateSelect(document.getElementById('locKelurahanSelect'), [], 'Semua Kelurahan');
    populateSelect(document.getElementById('locRwSelect'), [], 'Semua RW');
    applyLocationFilters();
    zoomToCityGeo('all');
}

function setTypeFilter(type, btn) {
    activeType = type;
    document.querySelectorAll('.loc-filter-btn[data-type-btn]').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    if (document.getElementById('locRegionSelect').value !== 'all') {
        onRegionChange();
    } else {
        applyLocationFilters();
    }
}

function toggleOnlyB3(btn) {
    onlyB3 = !onlyB3;
    btn.classList.toggle('active', onlyB3);
    applyLocationFilters();
}

function escapeHtml(str) {
    return String(str ?? '').replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
}

function applyLocationFilters() {
    const q      = document.getElementById('locSearchInput').value.trim().toLowerCase();
    const region = document.getElementById('locRegionSelect').value;
    const kec    = document.getElementById('locKecamatanSelect').value;
    const kel    = document.getElementById('locKelurahanSelect').value;
    const rw     = document.getElementById('locRwSelect').value;

    const bsuBanner = document.getElementById('bsuNoticeBanner');
    if (bsuBanner) {
        bsuBanner.style.display = (activeType === 'bank_sampah_unit' || activeType === 'all') ? 'flex' : 'none';
    }

    let filtered = ALL_LOCATIONS.map(loc => {
        const dist = userCoords ? haversineKm(userCoords.lat, userCoords.lng, loc.latitude, loc.longitude) : null;
        return { ...loc, distanceKm: dist };
    }).filter(loc => {
        if (!matchesActiveType(loc)) return false;
        if (onlyB3 && !loc.accepts_b3) return false;
        if (region !== 'all' && loc.region !== region) return false;
        if (kec !== 'all' && loc.kecamatan !== kec) return false;
        if (kel !== 'all' && loc.kelurahan !== kel) return false;
        if (rw !== 'all' && loc.rw !== rw) return false;
        if (q) {
            const hay = `${loc.name} ${loc.address} ${loc.region} ${loc.kecamatan || ''} ${loc.kelurahan || ''} ${loc.accepted_waste} ${loc.type_label}`.toLowerCase();
            if (!hay.includes(q)) return false;
        }
        return true;
    });

    if (userCoords) {
        filtered.sort((a, b) => a.distanceKm - b.distanceKm);
        document.getElementById('sortModeText').textContent = 'Urutan: Terdekat dari GPS';
    } else {
        filtered.sort((a, b) => {
            const pa = TYPE_PRIORITY[a.type] || 9;
            const pb = TYPE_PRIORITY[b.type] || 9;
            if (pa !== pb) return pa - pb;
            return a.name.localeCompare(b.name);
        });
        document.getElementById('sortModeText').textContent = 'Urutan: Prioritas B3 & Nama';
    }

    currentFiltered = filtered;
    renderedLimit = PAGE_SIZE;

    renderMapMarkers(filtered);
    renderCardsList();
}

function renderMapMarkers(items) {
    markersLayer.clearLayers();
    markersById = {};

    const toAdd = [];
    items.forEach(loc => {
        if (!loc.latitude || !loc.longitude) return;

        const distLabel = loc.distanceKm !== null ? `${loc.distanceKm.toFixed(1)} km` : '';
        const gmapsUrl = getMapsLink(loc);
        const gmapsBtnText = (loc.maps_url || '').trim() ? 'Pin Resmi Google Maps' : 'Rute Google Maps';
        const isBsu = loc.type === 'bank_sampah_unit';
        const hasDlhDetail = loc.source === 'banksampah_dlh_dki' && loc.external_id;

        const marker = L.marker([loc.latitude, loc.longitude], { icon: createPinIcon(loc.type) });
        const areaText = [loc.kelurahan, loc.kecamatan, loc.region].filter(Boolean).join(', ');
        const popupHtml = `
            <div style="min-width:220px;font-family:'DM Sans',sans-serif">
                <div style="font-weight:800;font-size:.94rem;margin-bottom:.2rem;color:#0f172a">${escapeHtml(loc.name)}</div>
                <div style="font-size:.77rem;font-weight:700;color:#0f6a34;margin-bottom:.35rem">${escapeHtml(loc.type_label)}${isBsu ? ' • Posko Warga RT/RW' : ''}${distLabel ? ' • ' + distLabel : ''}</div>
                <div style="font-size:.77rem;color:#475569;margin-bottom:.35rem">${escapeHtml(loc.address || areaText)}</div>
                <div style="font-size:.74rem;color:#334155;margin-bottom:.55rem"><strong>Diterima:</strong> ${escapeHtml(loc.accepted_waste)}</div>
                <div style="display:flex;gap:.4rem;flex-wrap:wrap">
                    <a href="${gmapsUrl}" target="_blank" rel="noopener noreferrer"
                       style="display:inline-block;padding:.38rem .72rem;background:#18a94e;color:#fff;border-radius:8px;font-weight:700;font-size:.75rem;text-decoration:none">
                       ${gmapsBtnText}
                    </a>
                    ${hasDlhDetail ? `<button type="button" onclick="openDlhDetailById(${loc.id})"
                       style="padding:.38rem .72rem;background:#0f172a;color:#fff;border:none;border-radius:8px;font-weight:700;font-size:.75rem;cursor:pointer">
                       Detail &amp; Kurs
                    </button>` : ''}
                </div>
            </div>`;
        marker.bindPopup(popupHtml);
        marker.on('click', () => highlightCard(loc.id));
        markersById[loc.id] = marker;
        toAdd.push(marker);
    });

    if (typeof markersLayer.addLayers === 'function') {
        markersLayer.addLayers(toAdd);
    } else {
        toAdd.forEach(m => markersLayer.addLayer(m));
    }
}

function renderCardsList() {
    const list = document.getElementById('locationList');
    const emptyState = document.getElementById('emptyLocState');
    const loadMoreBtn = document.getElementById('btnLoadMore');

    const total = currentFiltered.length;
    const slice = currentFiltered.slice(0, renderedLimit);

    document.getElementById('locCountText').textContent =
        `Menampilkan ${slice.length} dari ${total.toLocaleString('id-ID')} lokasi`;

    list.innerHTML = '';

    if (!total) {
        emptyState.classList.add('show');
        loadMoreBtn.style.display = 'none';
        return;
    }
    emptyState.classList.remove('show');

    slice.forEach(loc => {
        const distLabel = loc.distanceKm !== null ? `${loc.distanceKm.toFixed(1)} km` : '';
        const gmapsUrl = getMapsLink(loc);
        const gmapsBtnText = (loc.maps_url || '').trim() ? 'Pin Resmi Google Maps' : 'Rute Google Maps';
        const isBsu = loc.type === 'bank_sampah_unit';
        const areaBreadcrumbs = [
            loc.rw ? `RW ${String(loc.rw).padStart(2, '0')}` : '',
            loc.kelurahan,
            loc.kecamatan,
            loc.region
        ].filter(Boolean).join(' • ');
        const hasDlhDetail = loc.source === 'banksampah_dlh_dki' && loc.external_id;

        const card = document.createElement('article');
        card.className = 'loc-card';
        card.id = `loc-card-${loc.id}`;
        card.innerHTML = `
            <div class="loc-card-badges">
                <span class="type-badge ${escapeHtml(loc.type)}">${escapeHtml(loc.type_label)}</span>
                <span class="b3-accept-badge ${loc.accepts_b3 ? 'yes' : 'no'}">
                    ${loc.accepts_b3 ? 'Terima B3' : 'Khusus Non-B3'}
                </span>
                ${isBsu ? `<span class="b3-accept-badge no" style="background:#fefce8;color:#854d0e;border:1px solid #fde047;">Posko Warga RT/RW</span>` : ''}
                ${distLabel ? `<span class="distance-badge"><i class="fas fa-route"></i> ${distLabel}</span>` : ''}
            </div>
            <h3 class="loc-name">${escapeHtml(loc.name)}</h3>
            <div class="loc-region"><i class="fas fa-map-pin"></i> ${escapeHtml(areaBreadcrumbs || loc.region)}</div>
            <div class="loc-meta">
                <div><i class="fas fa-location-dot fa-map-marker-alt"></i><span>${escapeHtml(loc.address)}</span></div>
                <div><i class="fas fa-box-open"></i><span><strong>Menerima:</strong> ${escapeHtml(loc.accepted_waste)}</span></div>
                <div><i class="fas fa-clock"></i><span><strong>Jam Buka:</strong> ${escapeHtml(loc.open_hours)}</span></div>
            </div>
            <div class="loc-card-actions">
                <button type="button" class="btn-loc-map" onclick="focusLocation(${loc.id}, ${loc.latitude}, ${loc.longitude})">
                    <i class="fas fa-map"></i>
                    <span>Lihat di Peta</span>
                </button>
                ${hasDlhDetail ? `
                <button type="button" class="btn-loc-detail" onclick="openDlhDetailById(${loc.id})">
                    <i class="fas fa-list-ul"></i>
                    <span>Detail &amp; Kurs</span>
                </button>` : ''}
                <a href="${gmapsUrl}" target="_blank" rel="noopener noreferrer" class="btn-loc-gmaps">
                    <i class="fas fa-directions"></i>
                    <span>${gmapsBtnText}</span>
                </a>
            </div>
        `;
        list.appendChild(card);
    });

    const remaining = total - slice.length;
    if (remaining > 0) {
        loadMoreBtn.style.display = 'block';
        loadMoreBtn.textContent = `Muat ${Math.min(PAGE_SIZE, remaining)} Lokasi Lainnya (Sisa ${remaining.toLocaleString('id-ID')})`;
    } else {
        loadMoreBtn.style.display = 'none';
    }
}

function loadMoreCards() {
    renderedLimit += PAGE_SIZE;
    renderCardsList();
}

function highlightCard(id) {
    document.querySelectorAll('.loc-card').forEach(c => c.classList.remove('highlighted'));
    let card = document.getElementById(`loc-card-${id}`);
    if (!card) {
        const idx = currentFiltered.findIndex(x => x.id === id);
        if (idx >= 0) {
            renderedLimit = Math.max(renderedLimit, idx + 5);
            renderCardsList();
            card = document.getElementById(`loc-card-${id}`);
        }
    }
    if (card) {
        card.classList.add('highlighted');
        card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}

function focusLocation(id, lat, lng) {
    if (!map) return;
    const marker = markersById[id];
    if (marker && typeof markersLayer.zoomToShowLayer === 'function') {
        markersLayer.zoomToShowLayer(marker, () => marker.openPopup());
    } else {
        map.flyTo([lat, lng], 16, { duration: 0.7 });
        if (marker) marker.openPopup();
    }
    highlightCard(id);
}

async function openDlhDetailById(locId) {
    const loc = ALL_LOCATIONS.find(x => x.id === locId);
    if (!loc || !loc.external_id) return;

    const modal = document.getElementById('dlhDetailModal');
    const titleEl = document.getElementById('dlhModalTitle');
    const bodyEl = document.getElementById('dlhModalBody');

    titleEl.textContent = loc.name;
    bodyEl.innerHTML = `<p style="text-align:center;padding:1.5rem 0;color:var(--slate-500)"><i class="fas fa-spinner fa-spin"></i> Mengambil detail &amp; kurs resmi dari DLH DKI...</p>`;
    modal.classList.add('open');

    try {
        const res = await fetch(`${DETAIL_API_BASE}/${encodeURIComponent(loc.external_id)}`);
        const data = await res.json();
        const gmapsUrl = getMapsLink(loc);

        let kursHtml = '<p style="font-size:.82rem;color:var(--slate-500);margin-top:.35rem">Daftar kurs harga belum dipublikasikan atau server DLH sedang sibuk.</p>';
        if (data.kurs && data.kurs.length) {
            kursHtml = data.kurs.map(k => `
                <div class="kurs-row">
                    <span>${escapeHtml(k.item)}</span>
                    <span class="kurs-price">${escapeHtml(k.price)} ${escapeHtml(k.unit)}</span>
                </div>
            `).join('');
        }

        bodyEl.innerHTML = `
            <div style="margin-bottom:.9rem">
                <div style="font-weight:800;color:#0f172a;margin-bottom:.25rem"><i class="fas fa-map-marker-alt" style="color:#dc2626"></i> Alamat Lengkap</div>
                <div>${escapeHtml(data.address_detail || loc.address)}</div>
                ${data.area_detail ? `<div style="font-size:.78rem;color:var(--slate-500);margin-top:.15rem">${escapeHtml(data.area_detail)}</div>` : ''}
            </div>
            ${data.phone ? `
            <div style="margin-bottom:.9rem">
                <div style="font-weight:800;color:#0f172a;margin-bottom:.2rem"><i class="fas fa-phone" style="color:#16a34a"></i> Kontak Pengelola</div>
                <div>${escapeHtml(data.phone)}</div>
            </div>` : ''}
            <div style="margin-bottom:1rem">
                <a href="${gmapsUrl}" target="_blank" rel="noopener noreferrer" class="btn-loc-gmaps" style="width:100%">
                    <i class="fas fa-directions"></i>
                    <span>Buka Rute di Google Maps</span>
                </a>
            </div>
            <hr style="border:none;border-top:1px solid var(--slate-200);margin:.85rem 0">
            <div style="font-weight:800;font-size:.82rem;text-transform:uppercase;letter-spacing:.04em;color:var(--slate-500);margin-bottom:.4rem">
                Kurs Sampah Daur Ulang (${data.live_fetched ? 'Live DLH DKI' : 'Info Lokal'})
            </div>
            ${kursHtml}
        `;
    } catch (e) {
        bodyEl.innerHTML = `<p style="color:#dc2626">Gagal memuat detail tambahan. Silakan langsung gunakan rute Google Maps.</p>`;
    }
}

function closeDlhModal() {
    document.getElementById('dlhDetailModal').classList.remove('open');
}

function findNearestFromMe() {
    if (!navigator.geolocation) {
        showToast('GPS Tidak Tersedia', 'Browser perangkatmu tidak mendukung fitur lokasi GPS.', 'error');
        return;
    }

    const btn = document.getElementById('btnFindNearest');
    const origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Mengambil Posisi GPS...</span>';

    navigator.geolocation.getCurrentPosition(
        pos => {
            btn.disabled = false;
            btn.innerHTML = origHtml;

            userCoords = { lat: pos.coords.latitude, lng: pos.coords.longitude };
            document.getElementById('gpsStatusText').textContent = 'GPS Aktif • Diurutkan Terdekat';

            if (userMarker) map.removeLayer(userMarker);
            userMarker = L.marker([userCoords.lat, userCoords.lng], {
                icon: L.divIcon({
                    className: '',
                    html: '<div class="pikas-user-pin" title="Lokasi Anda"></div>',
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                })
            }).bindPopup('<strong>Lokasi Anda Saat Ini</strong>').addTo(map);

            applyLocationFilters();

            const nearestLoc = currentFiltered[0];
            if (nearestLoc && markersById[nearestLoc.id]) {
                const bounds = L.latLngBounds(
                    [userCoords.lat, userCoords.lng],
                    [nearestLoc.latitude, nearestLoc.longitude]
                );
                map.fitBounds(bounds, { padding: [55, 55], maxZoom: 15 });
                setTimeout(() => {
                    if (typeof markersLayer.zoomToShowLayer === 'function') {
                        markersLayer.zoomToShowLayer(markersById[nearestLoc.id], () => markersById[nearestLoc.id].openPopup());
                    } else {
                        markersById[nearestLoc.id].openPopup();
                    }
                }, 400);
            }
            showToast('Lokasi Ditemukan', 'Daftar sudah diurutkan dari jarak terdekat.', 'success');
        },
        err => {
            btn.disabled = false;
            btn.innerHTML = origHtml;
            showToast('Izin Lokasi Ditolak / Gagal', err.message || 'Aktifkan GPS lalu izinkan akses lokasi.', 'warning');
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
}

document.addEventListener('DOMContentLoaded', () => {
    initMap();
    const params = new URLSearchParams(window.location.search);
    if (params.get('b3') === '1') {
        onlyB3 = true;
        document.getElementById('btnOnlyB3').classList.add('active');
    }
    applyLocationFilters();
});
</script>
@endpush
