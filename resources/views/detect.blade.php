@extends('layouts.app')

@section('title', 'Cek Sampah — Pikas B3')

@push('styles')
<style>
    .detect-page {
        background: #ffffff;
        min-height: calc(100vh - 72px);
        padding: 2.25rem 2rem 4rem;
    }

    .detect-inner {
        max-width: 1220px;
        margin: 0 auto;
    }

    /* Page Header */
    .page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .page-header-top {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .85rem;
        margin-bottom: .35rem;
    }

    .page-title {
        font-family: var(--font-display);
        font-size: clamp(1.55rem, 3vw, 2rem);
        font-weight: 800;
        color: #0f172a;
    }

    .page-subtitle {
        color: var(--slate-600);
        font-size: .95rem;
        max-width: 680px;
    }

    .status-chip {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .35rem .9rem;
        border-radius: var(--radius-full);
        font-size: .8rem;
        font-weight: 700;
    }

    .status-chip.ready      { background: var(--green-100); color: var(--green-700); }
    .status-chip.detecting  { background: #fef3c7; color: #92400e; }
    .status-chip.done       { background: #e0f2fe; color: #0369a1; }
    .status-chip.error      { background: #fee2e2; color: var(--red-700); }
    .status-chip.connecting { background: #fef3c7; color: #92400e; }

    .dot-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        animation: blinkDot 1.4s infinite;
    }

    @keyframes blinkDot {
        0%, 100% { opacity: 1; }
        50%      { opacity: .35; }
    }

    /* Tab Bar (Desktop - 2 & 5) */
    .tab-bar {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .tab-btn {
        padding: .85rem 1.25rem;
        border-radius: var(--radius-full);
        border: none;
        background: #9ca3af;
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .95rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .55rem;
        transition: background .2s, transform .15s, box-shadow .2s;
    }

    .tab-btn:hover:not(.active) {
        background: #6b7280;
    }

    .tab-btn.active {
        background: var(--brand-primary);
        color: #ffffff;
        box-shadow: 0 6px 18px rgba(24, 169, 78, .28);
    }

    /* Mode Selector Bar */
    .mode-bar {
        background: var(--green-50);
        border: 1.5px solid var(--green-200);
        border-radius: var(--radius-lg);
        padding: .85rem 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .85rem;
        margin-bottom: 1.5rem;
    }

    .mode-bar-label {
        display: flex;
        align-items: center;
        gap: .55rem;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .9rem;
        color: var(--brand-darker);
    }

    .mode-switch {
        display: inline-flex;
        background: #ffffff;
        border: 1.5px solid var(--green-200);
        border-radius: var(--radius-full);
        padding: .25rem;
        gap: .25rem;
        flex-wrap: wrap;
    }

    .mode-opt {
        border: none;
        background: transparent;
        color: var(--slate-600);
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .82rem;
        padding: .48rem 1rem;
        border-radius: var(--radius-full);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        transition: all .2s;
    }

    .mode-opt.active {
        background: var(--brand-dark);
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(15, 106, 52, .22);
    }

    .mode-hint {
        font-size: .82rem;
        color: var(--slate-600);
        width: 100%;
    }

    /* Main Grid */
    .detect-grid {
        display: grid;
        grid-template-columns: 1.12fr 0.88fr;
        gap: 1.75rem;
        align-items: start;
    }

    /* Camera & Upload Viewport */
    .scanner-card {
        background: #ffffff;
        border-radius: 24px;
    }

    .camera-viewport {
        position: relative;
        background: #242424;
        border-radius: 20px;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: var(--shadow-md);
    }

    #videoFeed {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: none;
    }

    #snapshotCanvas,
    #detectionCanvas {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }

    #snapshotCanvas { display: none; }

    .camera-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem 1.5rem;
        color: #ffffff;
        gap: .75rem;
    }

    .camera-placeholder-circle {
        width: 82px;
        height: 82px;
        border-radius: 50%;
        background: #ffffff;
        color: var(--brand-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: .35rem;
    }

    .camera-placeholder h3 {
        font-family: var(--font-display);
        font-size: 1.15rem;
        font-weight: 800;
        color: #ffffff;
    }

    .camera-placeholder p {
        font-size: .85rem;
        color: rgba(255,255,255,.78);
        max-width: 320px;
    }

    .scan-overlay {
        position: absolute;
        inset: 0;
        pointer-events: none;
        display: none;
    }
    .scan-overlay.active { display: block; }

    .scan-corner {
        position: absolute;
        width: 26px;
        height: 26px;
        border-color: var(--green-400);
        border-style: solid;
    }
    .scan-corner.tl { top: 14px; left: 14px; border-width: 3px 0 0 3px; border-radius: 4px 0 0 0; }
    .scan-corner.tr { top: 14px; right: 14px; border-width: 3px 3px 0 0; border-radius: 0 4px 0 0; }
    .scan-corner.bl { bottom: 14px; left: 14px; border-width: 0 0 3px 3px; border-radius: 0 0 0 4px; }
    .scan-corner.br { bottom: 14px; right: 14px; border-width: 0 3px 3px 0; border-radius: 0 0 4px 0; }

    .cam-overlay-info {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(15, 23, 42, .68);
        backdrop-filter: blur(6px);
        color: #ffffff;
        border-radius: var(--radius-full);
        padding: .3rem .8rem;
        font-size: .76rem;
        font-weight: 700;
        display: none;
        align-items: center;
        gap: .6rem;
    }
    .cam-overlay-info.visible { display: inline-flex; }

    .cam-controls {
        position: absolute;
        bottom: 12px;
        right: 12px;
        display: none;
        gap: .5rem;
    }
    .cam-controls.visible { display: flex; }

    .cam-ctrl-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,.25);
        background: rgba(15, 23, 42, .65);
        color: #ffffff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .95rem;
        transition: background .2s;
    }
    .cam-ctrl-btn:hover { background: var(--brand-primary); }

    /* Action Bar */
    .cam-actions {
        margin-top: 1.1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: .65rem;
    }

    .btn-primary-scan {
        padding: .85rem 1.75rem;
        border-radius: var(--radius-md);
        border: none;
        background: var(--brand-primary);
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .95rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .55rem;
        box-shadow: 0 6px 18px rgba(24, 169, 78, .25);
        transition: background .2s, transform .15s;
    }

    .btn-primary-scan:hover:not(:disabled) {
        background: #149343;
        transform: translateY(-1px);
    }
    .btn-primary-scan:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    .btn-secondary-act {
        min-height: 44px;
        padding: .6rem 1rem;
        border-radius: var(--radius-md);
        border: 1.5px solid var(--slate-200);
        background: #ffffff;
        color: var(--slate-700);
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .84rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        transition: all .2s;
    }

    .btn-secondary-act:hover:not(:disabled) {
        background: var(--green-50);
        border-color: var(--green-300);
        color: var(--brand-dark);
    }

    .btn-secondary-act:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    /* Upload Zone (Desktop - 5) */
    .upload-zone {
        position: relative;
        background: #242424;
        border: 2.5px dashed #475569;
        border-radius: 20px;
        aspect-ratio: 4 / 3;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem 1.5rem;
        cursor: pointer;
        transition: border-color .2s, background .2s;
        color: #ffffff;
    }

    .upload-zone:hover,
    .upload-zone.dragover {
        border-color: var(--green-400);
        background: #1a2a20;
    }

    .upload-zone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .upload-icon-circle {
        width: 82px;
        height: 82px;
        border-radius: 50%;
        background: #ffffff;
        color: var(--brand-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: .9rem;
    }

    .upload-title {
        font-family: var(--font-display);
        font-weight: 800;
        font-size: 1.1rem;
        color: #ffffff;
        margin-bottom: .3rem;
    }

    .upload-sub {
        font-size: .85rem;
        color: rgba(255,255,255,.78);
    }

    .upload-formats {
        display: flex;
        gap: .45rem;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: .9rem;
    }

    .format-badge {
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.22);
        color: #f8fafc;
        border-radius: 6px;
        padding: .2rem .55rem;
        font-size: .72rem;
        font-weight: 700;
    }

    #uploadPreviewWrap {
        display: none;
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        background: #18181b;
        box-shadow: var(--shadow-md);
    }

    #uploadPreviewImg {
        display: block;
        width: 100%;
        height: auto;
        object-fit: contain;
    }

    #uploadResultCanvas {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }

    /* Processing Overlay */
    .processing-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, .78);
        backdrop-filter: blur(4px);
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: .85rem;
        z-index: 10;
        text-align: center;
        padding: 1rem;
    }
    .processing-overlay.show { display: flex; }

    .processing-spinner {
        width: 50px;
        height: 50px;
        border: 4px solid rgba(74, 222, 128, .28);
        border-top-color: var(--green-400);
        border-radius: 50%;
        animation: spin .8s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    .processing-text { color: #ffffff; font-family: var(--font-display); font-weight: 700; font-size: 1rem; }
    .processing-sub  { color: #cbd5e1; font-size: .82rem; }

    /* ============================================================
       RIGHT RESULTS PANEL (Desktop - 2 + Saran Penanganan)
    ============================================================ */
    .results-panel {
        display: flex;
        flex-direction: column;
        gap: 1.2rem;
    }

    .mint-card {
        background: var(--brand-mint);
        border-radius: 24px;
        padding: 1.35rem 1.4rem;
    }

    .mint-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
        margin-bottom: 1rem;
    }

    .mint-card-title {
        font-family: var(--font-display);
        font-weight: 800;
        font-size: 1rem;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .summary-boxes {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: .85rem;
    }

    .sum-box {
        border-radius: 16px;
        padding: 1.1rem .85rem;
        text-align: center;
        color: #0f172a;
    }

    .sum-box.b3    { background: #fca5a5; }
    .sum-box.nonb3 { background: #5de276; }

    .sum-num {
        font-family: var(--font-display);
        font-size: 2.25rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: .35rem;
    }

    .sum-lbl {
        font-size: .82rem;
        font-weight: 700;
    }

    .conf-bars {
        margin-top: 1rem;
        display: flex;
        flex-direction: column;
        gap: .6rem;
    }

    .conf-row-head {
        display: flex;
        justify-content: space-between;
        font-size: .78rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: .25rem;
    }

    .conf-track {
        height: 7px;
        background: rgba(255,255,255,.65);
        border-radius: 99px;
        overflow: hidden;
    }

    .conf-fill {
        height: 100%;
        width: 0%;
        border-radius: 99px;
        transition: width .45s ease;
    }

    .mode-used-pill {
        display: none;
        margin-top: .85rem;
        font-size: .76rem;
        font-weight: 700;
        color: var(--brand-darker);
        background: rgba(255,255,255,.65);
        padding: .3rem .75rem;
        border-radius: var(--radius-full);
        width: fit-content;
    }
    .mode-used-pill.visible { display: inline-flex; align-items: center; gap: .35rem; }

    .result-empty {
        text-align: center;
        padding: 1.5rem .75rem;
        color: var(--slate-600);
        font-size: .88rem;
    }

    .detection-list-items {
        display: flex;
        flex-direction: column;
        gap: .6rem;
    }

    .detection-item {
        display: flex;
        align-items: center;
        gap: .8rem;
        padding: .75rem .9rem;
        border-radius: 14px;
        background: #ffffff;
        border: 1.5px solid transparent;
    }

    .detection-item.b3    { border-color: #ef4444; background: #fff5f5; }
    .detection-item.nonb3 { border-color: #22c55e; background: #f0fdf4; }

    .det-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .detection-item.b3 .det-icon    { background: #fee2e2; color: var(--red-600); }
    .detection-item.nonb3 .det-icon { background: #dcfce7; color: var(--green-700); }

    .det-info { flex: 1; min-width: 0; }
    .det-label { font-family: var(--font-display); font-weight: 700; font-size: .9rem; color: #0f172a; }
    .det-category { font-size: .78rem; font-weight: 700; }
    .detection-item.b3 .det-category    { color: var(--red-600); }
    .detection-item.nonb3 .det-category { color: var(--green-700); }

    .det-conf {
        font-family: var(--font-display);
        font-weight: 800;
        font-size: .86rem;
        white-space: nowrap;
    }
    .detection-item.b3 .det-conf    { color: var(--red-600); }
    .detection-item.nonb3 .det-conf { color: var(--green-700); }

    /* Saran Penanganan Card */
    .advice-card {
        background: #ffffff;
        border: 1.5px solid var(--slate-200);
        border-radius: 24px;
        padding: 1.35rem 1.4rem;
        box-shadow: var(--shadow-sm);
    }

    .b3-priority-box {
        display: none;
        background: #fef2f2;
        border: 2px solid #fca5a5;
        border-radius: 16px;
        padding: 1rem 1.1rem;
        margin-bottom: 1rem;
    }
    .b3-priority-box.show { display: block; }

    .b3-priority-title {
        display: flex;
        align-items: center;
        gap: .5rem;
        color: var(--red-700);
        font-family: var(--font-display);
        font-weight: 800;
        font-size: .92rem;
        margin-bottom: .45rem;
    }

    .b3-priority-list {
        margin: 0 0 .85rem 1.15rem;
        font-size: .83rem;
        color: #7f1d1d;
        line-height: 1.55;
    }

    .btn-lokasi-danger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        width: 100%;
        padding: .72rem 1rem;
        border-radius: var(--radius-md);
        background: var(--red-600);
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .86rem;
        text-decoration: none;
        transition: background .2s;
    }
    .btn-lokasi-danger:hover { background: var(--red-700); }

    /* Kartu Dinamis Potensi Daur Ulang & Nilai Jual Pasca-Scan */
    .value-guide-box {
        display: none;
        border-radius: 16px;
        padding: .95rem 1.05rem;
        margin-bottom: 1rem;
    }
    .value-guide-box.show { display: block; }

    .value-guide-box.b3 {
        background: #fffbeb;
        border: 1.5px solid #fcd34d;
    }
    .value-guide-box.nonb3 {
        background: #f0fdf4;
        border: 1.5px solid #86efac;
    }

    .value-guide-title {
        display: flex;
        align-items: center;
        gap: .45rem;
        font-family: var(--font-display);
        font-weight: 800;
        font-size: .88rem;
        margin-bottom: .55rem;
    }
    .value-guide-box.b3 .value-guide-title    { color: #92400e; }
    .value-guide-box.nonb3 .value-guide-title { color: var(--brand-darker); }

    .value-guide-list {
        display: flex;
        flex-direction: column;
        gap: .5rem;
    }

    .value-guide-item {
        font-size: .81rem;
        line-height: 1.5;
        color: var(--slate-700);
        background: rgba(255, 255, 255, .75);
        border: 1px solid rgba(15, 23, 42, .06);
        border-radius: 11px;
        padding: .55rem .7rem;
    }

    .value-badge {
        display: inline-block;
        font-family: var(--font-display);
        font-size: .71rem;
        font-weight: 800;
        padding: .12rem .48rem;
        border-radius: 999px;
        margin-right: .35rem;
        vertical-align: 1px;
    }
    .value-badge.sell    { background: #dcfce7; color: #166534; }
    .value-badge.organic { background: #ecfccb; color: #3f6212; }
    .value-badge.residu  { background: #f1f5f9; color: #475569; }
    .value-badge.ewaste  { background: #fef3c7; color: #92400e; }
    .value-badge.nobuy   { background: #fee2e2; color: #991b1b; }

    .value-tip-note {
        margin-top: .55rem;
        font-size: .78rem;
        line-height: 1.48;
        color: #166534;
        display: flex;
        align-items: flex-start;
        gap: .4rem;
    }
    .value-tip-note i { margin-top: .18rem; flex-shrink: 0; }

    .btn-lokasi-value {
        margin-top: .7rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        width: 100%;
        padding: .65rem .9rem;
        border-radius: var(--radius-md);
        background: var(--brand-primary);
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .83rem;
        text-decoration: none;
        transition: background .2s, transform .15s;
    }
    .btn-lokasi-value:hover {
        background: var(--brand-dark);
        transform: translateY(-1px);
    }

    /* Kartu Panduan Spesifik Per Jenis Sampah + Chip Koreksi 1 Klik */
    .specific-item-box {
        display: none;
        border-radius: 16px;
        padding: 1rem 1.05rem;
        margin-bottom: 1rem;
        background: #f8fafc;
        border: 1.5px solid var(--slate-200);
    }
    .specific-item-box.show { display: block; }
    .specific-item-box.cat-nonb3 {
        background: #f0fdf4;
        border-color: #86efac;
    }
    .specific-item-box.cat-b3 {
        background: #fffbeb;
        border-color: #fcd34d;
    }

    .specific-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
        flex-wrap: wrap;
        margin-bottom: .4rem;
    }

    .specific-kicker {
        font-size: .74rem;
        font-weight: 700;
        color: var(--slate-600);
        display: inline-flex;
        align-items: center;
        gap: .35rem;
    }

    .specific-source-tag {
        font-family: var(--font-display);
        font-size: .69rem;
        font-weight: 800;
        padding: .15rem .52rem;
        border-radius: 999px;
        background: #e0f2fe;
        color: #0369a1;
    }
    .specific-source-tag.manual {
        background: #ede9fe;
        color: #5b21b6;
    }

    .specific-name {
        font-family: var(--font-display);
        font-size: .98rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: .45rem;
    }

    .specific-meta-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .4rem;
        margin-bottom: .55rem;
    }

    .specific-value-pill {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        font-size: .77rem;
        font-weight: 700;
        color: #0f172a;
        background: rgba(255, 255, 255, .88);
        border: 1px solid rgba(15, 23, 42, .08);
        border-radius: 9px;
        padding: .3rem .6rem;
    }

    .specific-detail-card {
        background: rgba(255, 255, 255, .82);
        border: 1px solid rgba(15, 23, 42, .06);
        border-radius: 12px;
        padding: .65rem .78rem;
        font-size: .81rem;
        line-height: 1.52;
        color: var(--slate-700);
    }

    .specific-prep {
        margin-top: .45rem;
        padding-top: .45rem;
        border-top: 1px dashed var(--slate-200);
        color: #0f172a;
    }

    .chip-picker-wrap {
        margin-top: .75rem;
        padding-top: .65rem;
        border-top: 1px solid rgba(15, 23, 42, .08);
    }

    .chip-picker-label {
        font-size: .74rem;
        font-weight: 700;
        color: var(--slate-600);
        margin-bottom: .45rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
    }

    .chip-picker-list {
        display: flex;
        flex-wrap: wrap;
        gap: .38rem;
    }

    .waste-chip {
        border: 1px solid var(--slate-300);
        background: #ffffff;
        color: var(--slate-700);
        font-family: var(--font-body);
        font-size: .75rem;
        font-weight: 600;
        padding: .3rem .62rem;
        border-radius: 999px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: .32rem;
        transition: all .15s;
    }
    .waste-chip:hover {
        border-color: var(--brand-primary);
        color: var(--brand-dark);
        background: var(--green-50);
    }
    .waste-chip.active {
        background: var(--brand-dark);
        border-color: var(--brand-dark);
        color: #ffffff;
    }
    .waste-chip.chip-b3:hover {
        border-color: #f59e0b;
        color: #92400e;
        background: #fef3c7;
    }
    .waste-chip.chip-b3.active {
        background: #b45309;
        border-color: #b45309;
        color: #ffffff;
    }

    .detection-item.clickable {
        cursor: pointer;
        transition: transform .15s, box-shadow .15s;
    }
    .detection-item.clickable:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, .08);
    }

    .tip-item {
        display: flex;
        gap: .75rem;
        align-items: flex-start;
        padding: .75rem 0;
        border-bottom: 1px solid var(--slate-100);
    }
    .tip-item:last-of-type { border-bottom: none; }

    .tip-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: var(--green-50);
        color: var(--green-700);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: .88rem;
    }

    .tip-text { font-size: .83rem; color: var(--slate-600); line-height: 1.55; flex: 1; }
    .tip-text strong { display: block; color: #0f172a; font-size: .86rem; margin-bottom: .15rem; }

    .btn-lokasi-primary {
        margin-top: .65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        width: 100%;
        padding: .75rem 1rem;
        border-radius: var(--radius-md);
        background: var(--brand-dark);
        color: #ffffff;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .88rem;
        text-decoration: none;
        transition: background .2s, transform .15s;
    }
    .btn-lokasi-primary:hover {
        background: var(--brand-darker);
        transform: translateY(-1px);
    }

    /* ============================================================
       PANDUAN CEPAT KATEGORI SAMPAH (Desktop - 6)
    ============================================================ */
    .guide-section {
        margin-top: 3.75rem;
        padding-top: 2.75rem;
        border-top: 1.5px solid var(--slate-100);
    }

    .guide-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1.25rem;
        margin-bottom: 2rem;
    }

    .guide-pill {
        display: inline-block;
        background: var(--brand-mint);
        color: var(--brand-dark);
        font-family: var(--font-display);
        font-weight: 800;
        font-size: 1rem;
        padding: .5rem 1.25rem;
        border-radius: var(--radius-md);
        margin-bottom: .65rem;
        letter-spacing: .02em;
    }

    .guide-sub {
        color: var(--slate-600);
        font-size: .95rem;
        max-width: 470px;
    }

    .btn-guide-more {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .75rem 1.5rem;
        border-radius: var(--radius-full);
        border: 1.5px solid #0f172a;
        background: #ffffff;
        color: #0f172a;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .9rem;
        text-decoration: none;
        transition: all .2s;
        white-space: nowrap;
    }
    .btn-guide-more:hover {
        background: var(--brand-dark);
        border-color: var(--brand-dark);
        color: #ffffff;
    }

    .guide-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.75rem;
    }

    .guide-card {
        border-radius: 26px;
        padding: 2rem 1.75rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .guide-card.b3    { background: #fbd5d7; }
    .guide-card.nonb3 { background: var(--brand-mint); }

    .guide-card-title {
        font-family: var(--font-display);
        font-size: 1.45rem;
        font-weight: 800;
        margin-bottom: 1.35rem;
    }
    .guide-card.b3 .guide-card-title    { color: #9b3d42; }
    .guide-card.nonb3 .guide-card-title { color: var(--brand-darker); }

    .guide-items {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: .85rem;
        margin-bottom: 1.5rem;
    }

    .guide-item-pill {
        background: rgba(255,255,255,.88);
        border-radius: var(--radius-full);
        padding: .65rem 1rem;
        font-size: .86rem;
        font-weight: 700;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .guide-card.b3 .guide-item-pill i    { color: var(--red-600); }
    .guide-card.nonb3 .guide-item-pill i { color: var(--green-700); }

    .guide-footer-banner {
        border-radius: var(--radius-full);
        padding: .7rem 1.15rem;
        text-align: center;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .86rem;
        color: #0f172a;
    }

    .guide-card.b3 .guide-footer-banner    { background: #fc8b8b; }
    .guide-card.nonb3 .guide-footer-banner { background: #6ff088; }

    /* ============================================================
       RESPONSIVE (SMARTPHONE 375px & TABLET)
    ============================================================ */
    @media (max-width: 960px) {
        .detect-grid { grid-template-columns: 1fr; }
        .guide-grid  { grid-template-columns: 1fr; }
    }

    @media (max-width: 540px) {
        .detect-page { padding: 1.25rem 1rem 3rem; }
        .tab-bar { gap: .6rem; }
        .tab-btn { font-size: .85rem; padding: .75rem .75rem; }

        .mode-bar { padding: .85rem; }
        .mode-switch { width: 100%; display: grid; grid-template-columns: 1fr 1fr; }
        .mode-opt { justify-content: center; font-size: .78rem; padding: .5rem .5rem; }

        .cam-actions { justify-content: stretch; }
        .btn-primary-scan { width: 100%; }

        .guide-card { padding: 1.5rem 1.15rem; }
        .guide-items { grid-template-columns: 1fr; gap: .6rem; }
        .btn-guide-more { width: 100%; }
    }
</style>
@endpush

@section('content')
<div class="detect-page">
    <div class="detect-inner">

        <!-- Header -->
        <div class="page-header">
            <div>
                <div class="page-header-top">
                    <h1 class="page-title">Cek Sampah</h1>
                    <div class="status-chip ready" id="statusChip">
                        <span class="dot-indicator"></span>
                        <span id="statusText">Siap Digunakan</span>
                    </div>
                </div>
                <p class="page-subtitle">Gunakan kamera HP atau unggah foto untuk mengecek apakah sampahmu termasuk Sampah Berbahaya (B3) atau Sampah Biasa (Non-B3).</p>
            </div>
        </div>

        <!-- Tab Bar (Desktop - 2 & 5) -->
        <div class="tab-bar">
            <button class="tab-btn active" id="tabCamera" type="button" onclick="switchTab('camera')">
                <i class="fas fa-camera"></i>
                <span>Kamera Langsung</span>
            </button>
            <button class="tab-btn" id="tabUpload" type="button" onclick="switchTab('upload')">
                <i class="fas fa-image"></i>
                <span>Unggah Foto</span>
            </button>
        </div>

        <!-- Pilihan Mode Analisis (Cepat vs Teliti) -->
        <div class="mode-bar">
            <div class="mode-bar-label">
                <i class="fas fa-sliders-h"></i>
                <span>Mode Pengecekan</span>
            </div>
            <div class="mode-switch" role="group" aria-label="Pilih mode pengecekan">
                <button type="button" class="mode-opt active" id="modeFastBtn" onclick="setAnalysisMode('fast')">
                    <i class="fas fa-bolt"></i>
                    <span>Cepat</span>
                </button>
                <button type="button" class="mode-opt" id="modeHybridBtn" onclick="setAnalysisMode('hybrid')">
                    <i class="fas fa-shield-alt"></i>
                    <span>Teliti (3 Pemeriksaan AI)</span>
                </button>
            </div>
            <p class="mode-hint" id="modeHintText">
                <strong>Mode Cepat:</strong> Pindai lebih ringan &amp; lancar untuk kamera langsung di HP.
            </p>
        </div>

        <!-- Detection Grid -->
        <div class="detect-grid">

            <!-- LEFT: Kamera / Upload -->
            <div>
                <!-- CAMERA PANEL -->
                <div id="cameraPanel" class="scanner-card">
                    <div class="camera-viewport">
                        <video id="videoFeed" autoplay playsinline muted></video>
                        <canvas id="snapshotCanvas"></canvas>
                        <canvas id="detectionCanvas"></canvas>

                        <div class="camera-placeholder" id="cameraPlaceholder">
                            <div class="camera-placeholder-circle">
                                <i class="fas fa-camera"></i>
                            </div>
                            <h3>Kamera Belum Aktif</h3>
                            <p>Tekan tombol "Aktifkan Kamera" di bawah untuk mulai mengecek sampah</p>
                        </div>

                        <div class="scan-overlay" id="scanOverlay">
                            <div class="scan-corner tl"></div>
                            <div class="scan-corner tr"></div>
                            <div class="scan-corner bl"></div>
                            <div class="scan-corner br"></div>
                        </div>

                        <div class="cam-overlay-info" id="camInfo">
                            <span>● LIVE</span>
                            <span id="liveSpeedBadge">Siap</span>
                            <span>Objek: <strong id="objCounter">0</strong></span>
                        </div>

                        <div class="cam-controls" id="camControls">
                            <button class="cam-ctrl-btn" type="button" onclick="flipCamera()" title="Ganti Kamera Depan / Belakang" aria-label="Ganti kamera">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                            <button class="cam-ctrl-btn" type="button" onclick="detectOnce()" title="Tangkap Foto &amp; Simpan ke Riwayat" aria-label="Tangkap dan simpan foto">
                                <i class="fas fa-camera"></i>
                            </button>
                        </div>

                        <div class="processing-overlay" id="processingOverlay">
                            <div class="processing-spinner"></div>
                            <div class="processing-text">Menyimpan &amp; Memeriksa Foto...</div>
                            <div class="processing-sub" id="cameraProcessingSub">Memindai objek dari kamera</div>
                        </div>
                    </div>

                    <div class="cam-actions">
                        <button class="btn-primary-scan" id="btnCamera" type="button" onclick="toggleCamera()">
                            <i class="fas fa-camera" id="btnCameraIcon"></i>
                            <span id="btnCameraText">Aktifkan Kamera</span>
                        </button>
                        <button class="btn-secondary-act" id="btnAutoDetect" type="button" onclick="handlePlayBtn()" disabled title="Jeda atau lanjutkan deteksi live">
                            <i class="fas fa-play"></i>
                            <span id="btnAutoText">Mulai Live</span>
                        </button>
                        <button class="btn-secondary-act" id="btnDetect" type="button" onclick="detectOnce()" disabled title="Tangkap 1 foto dan simpan ke Riwayat">
                            <i class="fas fa-bookmark"></i>
                            <span>Tangkap &amp; Simpan</span>
                        </button>
                        <button class="btn-secondary-act" id="btnFlipCam" type="button" onclick="flipCamera()" disabled title="Ganti kamera depan / belakang">
                            <i class="fas fa-sync-alt"></i>
                            <span>Putar Kamera</span>
                        </button>
                        <button class="btn-secondary-act" id="btnSaveCam" type="button" onclick="saveResult()" title="Unduh gambar hasil pengecekan">
                            <i class="fas fa-download"></i>
                        </button>
                    </div>
                </div>

                <!-- UPLOAD PANEL -->
                <div id="uploadPanel" class="scanner-card" style="display:none">
                    <div class="upload-zone" id="uploadZone">
                        <input type="file" id="fileInput" accept="image/jpeg,image/png,image/webp,image/*" onchange="handleFileUpload(event)">
                        <div class="upload-icon-circle">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="upload-title">Seret &amp; Lepas Foto Sampah</div>
                        <p class="upload-sub">atau ketuk di sini untuk memilih foto dari galeri perangkatmu</p>
                        <div class="upload-formats">
                            <span class="format-badge">JPG</span>
                            <span class="format-badge">PNG</span>
                            <span class="format-badge">WEBP</span>
                            <span class="format-badge">Maks 10MB</span>
                        </div>
                    </div>

                    <div id="uploadPreviewWrap">
                        <img id="uploadPreviewImg" src="" alt="Pratinjau foto sampah">
                        <canvas id="uploadResultCanvas"></canvas>
                        <div class="processing-overlay" id="uploadProcessing">
                            <div class="processing-spinner"></div>
                            <div class="processing-text">Melakukan 3 Pemeriksaan AI...</div>
                            <div class="processing-sub" id="uploadProcessingSub">Mohon tunggu sebentar, sedang mencocokkan hasil</div>
                        </div>
                    </div>

                    <div class="cam-actions" id="uploadActions" style="display:none">
                        <button class="btn-primary-scan" id="btnRunUpload" type="button" onclick="runUploadDetection()">
                            <i class="fas fa-search"></i>
                            <span>Cek Sampah Sekarang</span>
                        </button>
                        <button class="btn-secondary-act" type="button" onclick="resetUpload()">
                            <i class="fas fa-redo"></i>
                            <span>Ganti Foto</span>
                        </button>
                        <button class="btn-secondary-act" type="button" onclick="saveUploadResult()">
                            <i class="fas fa-download"></i>
                            <span>Simpan</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Ringkasan, Objek Terdeteksi, Saran Penanganan -->
            <div class="results-panel">

                <!-- Ringkasan Pengecekan (Desktop - 2) -->
                <div class="mint-card">
                    <div class="mint-card-header">
                        <div class="mint-card-title">
                            <i class="fas fa-chart-pie" style="color:var(--brand-dark)"></i>
                            <span>Ringkasan Pengecekan</span>
                        </div>
                        <button type="button" onclick="clearResults()" title="Bersihkan hasil" aria-label="Bersihkan hasil"
                            style="background:rgba(255,255,255,.7);border:none;border-radius:8px;width:32px;height:32px;cursor:pointer;color:var(--slate-700)">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>

                    <div class="summary-boxes">
                        <div class="sum-box b3">
                            <div class="sum-num" id="sumB3">0</div>
                            <div class="sum-lbl">Sampah B3</div>
                        </div>
                        <div class="sum-box nonb3">
                            <div class="sum-num" id="sumNonB3">0</div>
                            <div class="sum-lbl">Sampah Biasa (Non-B3)</div>
                        </div>
                    </div>

                    <div class="conf-bars">
                        <div>
                            <div class="conf-row-head">
                                <span>Tingkat Keyakinan B3</span>
                                <span id="avgConfB3">—</span>
                            </div>
                            <div class="conf-track">
                                <div class="conf-fill" id="barB3" style="background:var(--red-500)"></div>
                            </div>
                        </div>
                        <div>
                            <div class="conf-row-head">
                                <span>Tingkat Keyakinan Non-B3</span>
                                <span id="avgConfNonB3">—</span>
                            </div>
                            <div class="conf-track">
                                <div class="conf-fill" id="barNonB3" style="background:var(--brand-dark)"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mode-used-pill" id="modeUsedPill">
                        <i class="fas fa-check-circle"></i>
                        <span id="modeUsedText">Mode Teliti</span>
                    </div>
                </div>

                <!-- Objek Terdeteksi (Desktop - 2) -->
                <div class="mint-card">
                    <div class="mint-card-header">
                        <div class="mint-card-title">
                            <i class="fas fa-list-ul" style="color:var(--brand-dark)"></i>
                            <span>Objek Terdeteksi</span>
                        </div>
                        <span style="font-size:.82rem;font-weight:700;color:var(--slate-700)" id="detCount">0 item</span>
                    </div>

                    <div id="detectionList">
                        <div class="result-empty" id="emptyState">
                            Belum ada objek terdeteksi.<br>Aktifkan kamera atau unggah foto untuk memulai.
                        </div>
                    </div>
                </div>

                <!-- Saran Penanganan, Daur Ulang & Nilai Jual -->
                <div class="advice-card">
                    <div class="mint-card-header" style="margin-bottom:.75rem">
                        <div class="mint-card-title">
                            <i class="fas fa-lightbulb" style="color:var(--amber-500)"></i>
                            <span>Saran Penanganan &amp; Nilai Daur Ulang</span>
                        </div>
                    </div>

                    <div class="b3-priority-box" id="b3WarningBox">
                        <div class="b3-priority-title">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>Perhatian: Terdeteksi Sampah Berbahaya (B3)!</span>
                        </div>
                        <ul class="b3-priority-list">
                            <li>Jangan dibuang atau dicampur ke tempat sampah rumah tangga biasa.</li>
                            <li>Bungkus rapat atau masukkan ke wadah tertutup di tempat kering &amp; jauh dari anak-anak.</li>
                            <li>Serahkan ke Bank Sampah Induk atau Drop Box B3 resmi terdekat.</li>
                        </ul>
                        <a href="{{ url('/lokasi?b3=1') }}" class="btn-lokasi-danger">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Cari Lokasi Buang Terdekat</span>
                        </a>
                    </div>

                    <!-- Dinamis: Panduan Spesifik Per Benda (Otomatis ResNet50 + Chip Koreksi 1 Klik) -->
                    <div class="specific-item-box" id="specificItemBox" aria-live="polite">
                        <div id="specificItemContent"></div>
                        <div class="chip-picker-wrap">
                            <div class="chip-picker-label">
                                <span id="chipPickerPrompt">Bukan benda ini? Pilih cepat:</span>
                            </div>
                            <div class="chip-picker-list" id="wasteChipList"></div>
                        </div>
                    </div>

                    <!-- Dinamis: Status Daur Ulang & Nilai Ekonomi Sampah B3 -->
                    <div class="value-guide-box b3" id="b3ValueBox" aria-live="polite">
                        <div class="value-guide-title">
                            <i class="fas fa-coins"></i>
                            <span>Potensi Daur Ulang &amp; Nilai Ekonomi B3</span>
                        </div>
                        <div class="value-guide-list">
                            <div class="value-guide-item">
                                <span class="value-badge ewaste">Daur Ulang Khusus &bull; Berpotensi Bernilai</span>
                                <strong>Elektronik (e-Waste):</strong> HP bekas, laptop, charger, kabel tembaga, PCB, &amp; aki bekas mengandung logam berharga. <strong>Jangan dibongkar sendiri</strong> — serahkan ke Drop Box e-Waste, Bank Sampah Induk, atau program <em>trade-in</em> resmi.
                            </div>
                            <div class="value-guide-item">
                                <span class="value-badge nobuy">Tidak Bernilai Jual &bull; Penanganan Khusus</span>
                                <strong>B3 Kimia &amp; Medis:</strong> Baterai kering, lampu neon/CFL, obat kedaluwarsa, kaleng cat/aerosol, &amp; limbah medis tajam wajib dibungkus aman dan diserahkan gratis ke Drop Box B3 / Pos B3.
                            </div>
                        </div>
                    </div>

                    <!-- Dinamis: Potensi Daur Ulang & Nilai Jual Sampah Biasa (Non-B3) -->
                    <div class="value-guide-box nonb3" id="nonB3ValueBox" aria-live="polite">
                        <div class="value-guide-title">
                            <i class="fas fa-hand-holding-usd"></i>
                            <span>Potensi Daur Ulang &amp; Nilai Jual (Non-B3)</span>
                        </div>
                        <div class="value-guide-list">
                            <div class="value-guide-item">
                                <span class="value-badge sell">Bernilai Jual</span>
                                <strong>Setor ke Bank Sampah:</strong> Botol plastik PET bersih (&plusmn;Rp 2.500&ndash;5.000/kg), kardus &amp; kertas kering (&plusmn;Rp 1.500&ndash;3.000/kg), kaleng aluminium/logam (&plusmn;Rp 10.000&ndash;18.000/kg), botol kaca utuh, &amp; minyak jelantah (&plusmn;Rp 4.000&ndash;7.000/L).
                            </div>
                            <div class="value-guide-item">
                                <span class="value-badge organic">Organik</span>
                                <strong>Bisa Dikompos:</strong> Sisa makanan, daun, &amp; ranting dapat diolah menjadi kompos rumah tangga atau pakan maggot.
                            </div>
                            <div class="value-guide-item">
                                <span class="value-badge residu">Residu &bull; Non-Jual</span>
                                <strong>Buang ke Tong Residu:</strong> Popok sekali pakai, pembalut, tisu kotor, &amp; kemasan <em>sachet</em> berlapis aman dari bahaya B3, namun tidak dapat didaur ulang.
                            </div>
                        </div>
                        <div class="value-tip-note">
                            <i class="fas fa-check-circle"></i>
                            <span><strong>Tips sebelum setor:</strong> Kosongkan isi, bilas ringan, keringkan, dan pipihkan kemasan agar diterima Bank Sampah dengan harga optimal.</span>
                        </div>
                        <a href="{{ url('/lokasi') }}" class="btn-lokasi-value">
                            <i class="fas fa-store-alt"></i>
                            <span>Cek Bank Sampah &amp; Kurs Harga Terdekat</span>
                        </a>
                    </div>

                    <div class="tip-item">
                        <div class="tip-icon" style="background:#fef2f2;color:var(--red-600)">
                            <i class="fas fa-biohazard"></i>
                        </div>
                        <div class="tip-text">
                            <strong>Jika Sampah Berbahaya (B3)</strong>
                            Jangan dibakar atau dibuang ke saluran air karena berisiko mencemari tanah dan kesehatan.
                        </div>
                    </div>

                    <div class="tip-item">
                        <div class="tip-icon">
                            <i class="fas fa-recycle"></i>
                        </div>
                        <div class="tip-text">
                            <strong>Jika Sampah Biasa (Non-B3)</strong>
                            Bilas wadah plastik atau kaleng yang masih kotor, lalu pisahkan agar mudah didaur ulang.
                        </div>
                    </div>

                    <div class="tip-item">
                        <div class="tip-icon" style="background:#eff6ff;color:#2563eb">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <div class="tip-text">
                            <strong>Lokasi Buang Resmi &amp; Bank Sampah</strong>
                            Temukan titik Drop Box B3 atau Bank Sampah terdekat dari posisimu sekarang.
                        </div>
                    </div>

                    <a href="{{ url('/lokasi') }}" class="btn-lokasi-primary">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Cari Lokasi Buang Terdekat</span>
                    </a>
                </div>

            </div>
        </div>

        <!-- Panduan Cepat Kategori Sampah (Desktop - 6) -->
        <section class="guide-section" aria-label="Panduan cepat kategori sampah">
            <div class="guide-header">
                <div>
                    <div class="guide-pill">KATEGORI SAMPAH</div>
                    <p class="guide-sub">Kenali perbedaan sampah yang berbahaya dan tidak berbahaya agar dapat ditangani dengan benar.</p>
                </div>
                <a href="{{ url('/edukasi') }}" class="btn-guide-more">
                    <span>Pelajari Lebih Lanjut</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="guide-grid">
                <div class="guide-card b3">
                    <div>
                        <h2 class="guide-card-title">Sampah Berbahaya (B3)</h2>
                        <div class="guide-items">
                            <div class="guide-item-pill"><i class="fas fa-battery-three-quarters"></i> Baterai Bekas</div>
                            <div class="guide-item-pill"><i class="fas fa-lightbulb"></i> Lampu Neon &amp; LED</div>
                            <div class="guide-item-pill"><i class="fas fa-pills"></i> Obat Kedaluwarsa</div>
                            <div class="guide-item-pill"><i class="fas fa-plug"></i> Elektronik Rusak</div>
                            <div class="guide-item-pill"><i class="fas fa-paint-roller"></i> Kaleng Cat &amp; Thinner</div>
                            <div class="guide-item-pill"><i class="fas fa-tint"></i> Tinta &amp; Toner Printer</div>
                            <div class="guide-item-pill"><i class="fas fa-spray-can"></i> Kaleng Aerosol</div>
                            <div class="guide-item-pill"><i class="fas fa-syringe"></i> Limbah Medis Tajam</div>
                        </div>
                    </div>
                    <div class="guide-footer-banner">
                        Jangan dibuang sembarangan — perlu penanganan khusus
                    </div>
                </div>

                <div class="guide-card nonb3">
                    <div>
                        <h2 class="guide-card-title">Sampah Biasa (Non-B3)</h2>
                        <div class="guide-items">
                            <div class="guide-item-pill"><i class="fas fa-wine-bottle"></i> Botol Plastik</div>
                            <div class="guide-item-pill"><i class="fas fa-box-open"></i> Kertas &amp; Kardus</div>
                            <div class="guide-item-pill"><i class="fas fa-apple-alt"></i> Sisa Makanan</div>
                            <div class="guide-item-pill"><i class="fas fa-prescription-bottle"></i> Kaleng Minuman</div>
                            <div class="guide-item-pill"><i class="fas fa-glass-whiskey"></i> Botol Kaca</div>
                            <div class="guide-item-pill"><i class="fas fa-leaf"></i> Daun &amp; Ranting</div>
                            <div class="guide-item-pill"><i class="fas fa-shopping-bag"></i> Kemasan Makanan</div>
                            <div class="guide-item-pill"><i class="fas fa-tshirt"></i> Kain &amp; Pakaian</div>
                        </div>
                    </div>
                    <div class="guide-footer-banner">
                        Dapat didaur ulang dan dikelola secara normal
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection

@push('scripts')
<script>
const API_DETECT_URL  = '{{ route("api.detect") }}';
const DIRECT_AI_BASE  = @json(rtrim((string) config('services.python_ai.url', ''), '/'));
const CSRF_TOKEN      = document.querySelector('meta[name="csrf-token"]')?.content || '';

let allowDirectPython = (() => {
    if (!DIRECT_AI_BASE) return false;
    try {
        const target = new URL(DIRECT_AI_BASE, window.location.href);
        if (window.location.protocol === 'https:' && target.protocol === 'http:') return false;
        const localHosts = ['127.0.0.1', 'localhost', '::1'];
        if (localHosts.includes(target.hostname) && !localHosts.includes(window.location.hostname)) {
            return false;
        }
        return true;
    } catch {
        return false;
    }
})();

let stream                 = null;
let facingMode             = 'environment'; // Prioritaskan kamera belakang HP
let autoDetect             = false;
let autoTimer              = null;
let isDetecting            = false;
let analysisMode           = 'fast';        // 'fast' untuk kamera langsung, 'hybrid' untuk unggah foto
let lastDetections         = [];
let liveAbortCtrl          = null;
let liveSessionSeq         = 0;
let consecutiveLiveErrors  = 0;
let liveEmptyStreak        = 0;
let lastB3AlertAt          = 0;
let hadB3InLive            = false;
const liveFrameCanvas      = document.createElement('canvas');

/* ============================================================
   MODE & TAB
============================================================ */
function setAnalysisMode(mode) {
    analysisMode = mode === 'fast' ? 'fast' : 'hybrid';
    document.getElementById('modeFastBtn').classList.toggle('active', analysisMode === 'fast');
    document.getElementById('modeHybridBtn').classList.toggle('active', analysisMode === 'hybrid');

    const hint = document.getElementById('modeHintText');
    if (analysisMode === 'fast') {
        hint.innerHTML = '<strong>Mode Cepat:</strong> Pindai lebih ringan &amp; lancar untuk kamera langsung di HP.';
        document.getElementById('cameraProcessingSub').textContent = 'Mode Cepat sedang memindai...';
        document.getElementById('uploadProcessingSub').textContent = 'Mode Cepat sedang memindai foto...';
    } else {
        hint.innerHTML = '<strong>Mode Teliti (3 Pemeriksaan AI):</strong> Gabungan 3 pemeriksaan kecerdasan buatan untuk hasil lebih akurat.';
        document.getElementById('cameraProcessingSub').textContent = 'Melakukan 3 pemeriksaan AI...';
        document.getElementById('uploadProcessingSub').textContent = 'Melakukan 3 pemeriksaan AI pada foto...';
    }
}

function switchTab(tab) {
    const isCamera = tab === 'camera';
    document.getElementById('cameraPanel').style.display = isCamera ? '' : 'none';
    document.getElementById('uploadPanel').style.display = isCamera ? 'none' : '';
    document.getElementById('tabCamera').classList.toggle('active', isCamera);
    document.getElementById('tabUpload').classList.toggle('active', !isCamera);

    if (isCamera) {
        setAnalysisMode('fast');
    } else {
        if (stream) stopCamera();
        setAnalysisMode('hybrid');
    }
}

/* ============================================================
   KAMERA & DETEKSI LIVE REAL-TIME
============================================================ */
async function toggleCamera() {
    stream ? stopCamera() : await startCamera();
}

async function waitForVideoReady(video, timeoutMs = 2500) {
    if (video.videoWidth > 0 && video.videoHeight > 0) return;
    await new Promise(resolve => {
        let done = false;
        const finish = () => {
            if (done) return;
            done = true;
            video.removeEventListener('loadedmetadata', finish);
            video.removeEventListener('playing', finish);
            resolve();
        };
        video.addEventListener('loadedmetadata', finish);
        video.addEventListener('playing', finish);
        setTimeout(finish, timeoutMs);
    });
}

async function startCamera() {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        setStatus('error', 'Kamera Tidak Didukung');
        showToast('Kamera Tidak Tersedia', 'Pastikan situs diakses lewat HTTPS atau localhost.', 'error');
        return;
    }

    try {
        setStatus('connecting', 'Menghubungkan Kamera...');
        stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: { ideal: facingMode }, width: { ideal: 1280 }, height: { ideal: 720 } },
            audio: false
        });
        const video = document.getElementById('videoFeed');
        const snap = document.getElementById('snapshotCanvas');
        snap.style.display = 'none';
        video.srcObject = stream;
        video.style.display = 'block';
        await video.play().catch(() => {});
        await waitForVideoReady(video);

        document.getElementById('cameraPlaceholder').style.display = 'none';
        document.getElementById('scanOverlay').classList.add('active');
        document.getElementById('camInfo').classList.add('visible');
        document.getElementById('camControls').classList.add('visible');
        document.getElementById('btnCameraIcon').className = 'fas fa-stop';
        document.getElementById('btnCameraText').textContent = 'Matikan Kamera';
        document.getElementById('btnDetect').disabled = false;
        document.getElementById('btnAutoDetect').disabled = false;
        document.getElementById('btnFlipCam').disabled = false;

        // Otomatis mulai deteksi live overlay tanpa membekukan kamera
        startLiveScan(true);
        showToast('Kamera Live Aktif', 'Deteksi real-time berjalan langsung di atas video kamera.', 'success');
    } catch (err) {
        setStatus('error', 'Kamera Gagal');
        showToast('Kamera Tidak Bisa Diakses', err.message || 'Periksa izin kamera pada browser.', 'error');
    }
}

function stopCamera() {
    liveSessionSeq++;
    stopLiveScan(false);

    if (stream) {
        stream.getTracks().forEach(t => t.stop());
        stream = null;
    }

    const video = document.getElementById('videoFeed');
    video.srcObject = null;
    video.style.display = 'none';
    document.getElementById('snapshotCanvas').style.display = 'none';
    document.getElementById('cameraPlaceholder').style.display = '';
    document.getElementById('scanOverlay').classList.remove('active');
    document.getElementById('camInfo').classList.remove('visible');
    document.getElementById('camControls').classList.remove('visible');
    document.getElementById('btnCameraIcon').className = 'fas fa-camera';
    document.getElementById('btnCameraText').textContent = 'Aktifkan Kamera';
    document.getElementById('btnDetect').disabled = true;
    document.getElementById('btnAutoDetect').disabled = true;
    document.getElementById('btnFlipCam').disabled = true;
    document.getElementById('liveSpeedBadge').textContent = 'Siap';
    setStatus('ready', 'Siap Digunakan');

    const dc = document.getElementById('detectionCanvas');
    dc.getContext('2d').clearRect(0, 0, dc.width, dc.height);
    clearResults();
}

async function flipCamera() {
    facingMode = facingMode === 'environment' ? 'user' : 'environment';
    if (stream) {
        stopCamera();
        await startCamera();
    }
}

function setLiveButtonUI(active) {
    const btn = document.getElementById('btnAutoDetect');
    const label = document.getElementById('btnAutoText');
    if (active) {
        btn.style.background = '#dcfce7';
        btn.style.borderColor = '#86efac';
        btn.style.color = '#15803d';
        btn.querySelector('i').className = 'fas fa-pause';
        label.textContent = 'Jeda Live';
    } else {
        btn.style.cssText = '';
        btn.querySelector('i').className = 'fas fa-play';
        label.textContent = 'Lanjut Live';
    }
}

function startLiveScan(silent = false) {
    if (!stream) return;
    resumeVideo();
    autoDetect = true;
    consecutiveLiveErrors = 0;
    liveEmptyStreak = 0;
    liveSessionSeq++;
    const sessionToken = liveSessionSeq;
    setLiveButtonUI(true);
    setStatus('detecting', 'Live Real-Time Aktif');
    document.getElementById('liveSpeedBadge').textContent = 'Real-time';

    if (!silent) {
        showToast('Deteksi Live Aktif', 'Kamera memindai objek B3 & Non-B3 secara langsung.', 'success');
    }

    runLiveFrame(sessionToken);
}

function stopLiveScan(updateStatus = true) {
    autoDetect = false;
    hadB3InLive = false;
    liveEmptyStreak = 0;
    if (autoTimer) {
        clearTimeout(autoTimer);
        autoTimer = null;
    }
    if (liveAbortCtrl) {
        liveAbortCtrl.abort();
        liveAbortCtrl = null;
    }
    setLiveButtonUI(false);
    if (updateStatus && stream) {
        document.getElementById('liveSpeedBadge').textContent = 'Dijeda';
        setStatus('ready', 'Live Dijeda');
    }
}

async function runLiveFrame(sessionToken) {
    if (!stream || !autoDetect || sessionToken !== liveSessionSeq) return;

    const video = document.getElementById('videoFeed');
    if (!video.videoWidth || !video.videoHeight || isDetecting) {
        autoTimer = setTimeout(() => runLiveFrame(sessionToken), 150);
        return;
    }

    isDetecting = true;
    liveAbortCtrl = new AbortController();

    try {
        const vw = video.videoWidth;
        const vh = video.videoHeight;
        // Perkecil frame ke lebar maks 640px agar upload & deteksi super ringan untuk live video
        const maxLiveWidth = 640;
        const scale = vw > maxLiveWidth ? (maxLiveWidth / vw) : 1;
        const sendW = Math.max(160, Math.round(vw * scale));
        const sendH = Math.max(120, Math.round(vh * scale));

        liveFrameCanvas.width = sendW;
        liveFrameCanvas.height = sendH;
        liveFrameCanvas.getContext('2d').drawImage(video, 0, 0, sendW, sendH);

        const blob = await new Promise(res => liveFrameCanvas.toBlob(res, 'image/jpeg', 0.72));
        if (!blob || !autoDetect || sessionToken !== liveSessionSeq) return;

        const resData = await sendToAPI(blob, {
            saveHistory: false,
            signal: liveAbortCtrl.signal
        });

        if (!autoDetect || sessionToken !== liveSessionSeq) return;

        consecutiveLiveErrors = 0;
        const detections = resData.detections || [];
        const canvas = document.getElementById('detectionCanvas');

        if (detections.length > 0) {
            liveEmptyStreak = 0;
            renderDetections(detections, canvas, sendW, sendH);
            updateResultsPanel(detections, resData.mode_used, { isLive: true });
        } else {
            liveEmptyStreak++;
            if (lastDetections.length === 0 || liveEmptyStreak >= 2) {
                renderDetections([], canvas, sendW, sendH);
                updateResultsPanel([], resData.mode_used, { isLive: true });
            }
        }

        if (resData.inference_ms) {
            document.getElementById('liveSpeedBadge').textContent = `${Math.round(resData.inference_ms)} ms`;
        }
        setStatus('done', `Live Aktif (${detections.length} objek)`);
    } catch (e) {
        if (e.name === 'AbortError' || !autoDetect || sessionToken !== liveSessionSeq) {
            return;
        }
        consecutiveLiveErrors++;
        const isWarming = (e.message || '').includes('503') || (e.message || '').toLowerCase().includes('bersiap');
        if (isWarming || consecutiveLiveErrors >= 2) {
            stopLiveScan(false);
            document.getElementById('liveSpeedBadge').textContent = 'Terhenti';
            setStatus('error', 'Koneksi AI Terputus');
            showToast('Deteksi Live Dijeda', e.message || 'Layanan AI belum merespons. Tekan Lanjut Live setelah server siap.', 'warning');
            return;
        }
    } finally {
        isDetecting = false;
        liveAbortCtrl = null;
        if (stream && autoDetect && sessionToken === liveSessionSeq) {
            const delayMs = analysisMode === 'fast' ? 40 : 400;
            autoTimer = setTimeout(() => runLiveFrame(sessionToken), delayMs);
        }
    }
}

async function detectOnce() {
    const video = document.getElementById('videoFeed');
    if (!stream || !video.videoWidth) return;

    liveSessionSeq++;
    stopLiveScan(false);

    // Tunggu siklus live yang mungkin baru selesai abort
    if (isDetecting) {
        await new Promise(r => setTimeout(r, 120));
    }

    isDetecting = true;
    let ok = false;
    showProcessing(true);
    setStatus('detecting', 'Menangkap & Menyimpan...');

    try {
        const vw = video.videoWidth;
        const vh = video.videoHeight;
        const tmpCanvas = document.createElement('canvas');
        tmpCanvas.width = vw;
        tmpCanvas.height = vh;
        tmpCanvas.getContext('2d').drawImage(video, 0, 0);

        const snap = document.getElementById('snapshotCanvas');
        const viewport = snap.parentElement.getBoundingClientRect();
        snap.width = viewport.width;
        snap.height = viewport.height;

        const containerRatio = viewport.width / viewport.height;
        const sourceRatio = vw / vh;
        let rW, rH, oX = 0, oY = 0;
        if (sourceRatio > containerRatio) {
            rW = viewport.width;
            rH = viewport.width / sourceRatio;
            oY = (viewport.height - rH) / 2;
        } else {
            rH = viewport.height;
            rW = viewport.height * sourceRatio;
            oX = (viewport.width - rW) / 2;
        }
        snap.getContext('2d').drawImage(tmpCanvas, oX, oY, rW, rH);
        snap.style.display = 'block';
        video.style.display = 'none';

        const blob = await new Promise(res => tmpCanvas.toBlob(res, 'image/jpeg', 0.88));
        const resData = await sendToAPI(blob, { saveHistory: true });
        const detections = resData.detections || [];

        const canvas = document.getElementById('detectionCanvas');
        renderDetections(detections, canvas, vw, vh);
        updateResultsPanel(detections, resData.mode_used, { isLive: false });
        ok = true;
        showToast('Tersimpan ke Riwayat', `${detections.length} objek terdeteksi. Tekan Lanjut Live untuk kembali ke video.`, 'success');
    } catch (e) {
        showToast('Pengecekan Gagal', e.message, 'error');
        setStatus('error', 'Pengecekan Gagal');
        resumeVideo();
    } finally {
        isDetecting = false;
        showProcessing(false);
        if (ok && stream) {
            setLiveButtonUI(false);
            document.getElementById('liveSpeedBadge').textContent = 'Foto Tertangkap';
            setStatus('done', 'Tersimpan — Tekan Lanjut Live');
        }
    }
}

function resumeVideo() {
    const video = document.getElementById('videoFeed');
    const snap = document.getElementById('snapshotCanvas');
    snap.style.display = 'none';
    video.style.display = 'block';
    const canvas = document.getElementById('detectionCanvas');
    canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
    if (stream) setStatus('ready', 'Kamera Aktif');
}

function handlePlayBtn() {
    if (!stream) return;
    if (autoDetect) {
        stopLiveScan(true);
    } else {
        startLiveScan(false);
    }
}

/* ============================================================
   API REQUEST
============================================================ */
async function postToEndpoint(url, blob, { saveHistory = true, signal = undefined, isLaravel = true } = {}) {
    const form = new FormData();
    form.append('image', blob, 'frame.jpg');
    form.append('mode', analysisMode);
    if (isLaravel) {
        form.append('save_history', saveHistory ? '1' : '0');
    }

    const headers = { 'Accept': 'application/json' };
    if (isLaravel) {
        headers['X-CSRF-TOKEN'] = CSRF_TOKEN;
    } else {
        headers['X-Pinggy-No-Screen'] = '1';
        headers['ngrok-skip-browser-warning'] = 'true';
    }

    const res = await fetch(url, {
        method: 'POST',
        body: form,
        signal,
        headers,
    });

    if ([429, 502, 503, 504].includes(res.status)) {
        const err = await res.json().catch(() => ({}));
        throw new Error(err.message || 'Sistem AI sedang bersiap, silakan coba lagi dalam beberapa detik. (503)');
    }

    if (!res.ok) {
        const err = await res.json().catch(() => ({}));
        throw new Error(err.message || err.detail || `Terjadi gangguan pada server (${res.status})`);
    }

    const data = await res.json();
    if (!data.success) throw new Error(data.message || 'Pengecekan gagal');
    return data;
}

async function sendToAPI(blob, { saveHistory = true, signal = undefined } = {}) {
    // Frame live (tanpa simpan riwayat) langsung ke layanan Python AI jika aman secara protokol & host
    if (!saveHistory && allowDirectPython) {
        try {
            return await postToEndpoint(`${DIRECT_AI_BASE}/detect`, blob, {
                saveHistory: false,
                signal,
                isLaravel: false,
            });
        } catch (err) {
            if (err.name === 'AbortError') throw err;
            // Jika CORS/jaringan ke host AI langsung terhalang, fallback mulus ke proxy Laravel
            if (err instanceof TypeError) {
                allowDirectPython = false;
            } else {
                throw err;
            }
        }
    }

    return await postToEndpoint(API_DETECT_URL, blob, {
        saveHistory,
        signal,
        isLaravel: true,
    });
}

/* ============================================================
   GAMBAR KOTAK PENANDA OBJEK
============================================================ */
function renderDetections(detections, canvas, sourceW, sourceH) {
    const rect = canvas.parentElement.getBoundingClientRect();
    canvas.width = rect.width;
    canvas.height = rect.height;

    const ctx = canvas.getContext('2d');
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    if (!detections.length) return;

    const containerRatio = rect.width / rect.height;
    const sourceRatio = sourceW / sourceH;

    let renderedW, renderedH, offsetX = 0, offsetY = 0;
    if (sourceRatio > containerRatio) {
        renderedW = rect.width;
        renderedH = rect.width / sourceRatio;
        offsetY = (rect.height - renderedH) / 2;
    } else {
        renderedH = rect.height;
        renderedW = rect.height * sourceRatio;
        offsetX = (rect.width - renderedW) / 2;
    }

    const scaleX = renderedW / sourceW;
    const scaleY = renderedH / sourceH;

    detections.forEach(d => {
        const isB3 = d.category === 'B3';
        const color = isB3 ? '#ef4444' : '#18a94e';

        const x = offsetX + d.bbox[0] * scaleX;
        const y = offsetY + d.bbox[1] * scaleY;
        const w = (d.bbox[2] - d.bbox[0]) * scaleX;
        const h = (d.bbox[3] - d.bbox[1]) * scaleY;

        ctx.strokeStyle = color;
        ctx.lineWidth = 3;
        ctx.strokeRect(x, y, w, h);

        const pct = Math.round(d.confidence * 100);
        const tag = `${isB3 ? 'Sampah Berbahaya (B3)' : 'Sampah Biasa'} • ${pct}% Yakin`;
        ctx.font = 'bold 12px "DM Sans", sans-serif';
        const tw = ctx.measureText(tag).width;
        const lh = 22;
        const lx = Math.max(4, Math.min(x, canvas.width - tw - 20));
        const ly = y > lh + 4 ? y - lh - 4 : y + 4;

        ctx.fillStyle = color;
        ctx.beginPath();
        if (ctx.roundRect) {
            ctx.roundRect(lx, ly, tw + 16, lh, 6);
        } else {
            ctx.rect(lx, ly, tw + 16, lh);
        }
        ctx.fill();

        ctx.fillStyle = '#ffffff';
        ctx.fillText(tag, lx + 8, ly + 15);
    });
}

/* ============================================================
   UNGGAH FOTO
============================================================ */
function handleFileUpload(e) {
    const file = e.target.files[0];
    if (!file) return;

    const wrap = document.getElementById('uploadPreviewWrap');
    const img = document.getElementById('uploadPreviewImg');
    const canvas = document.getElementById('uploadResultCanvas');

    document.getElementById('uploadZone').style.display = 'none';
    wrap.style.display = 'block';
    document.getElementById('uploadActions').style.display = 'flex';

    canvas.width = 10;
    canvas.height = 10;
    canvas.getContext('2d').clearRect(0, 0, 10, 10);
    clearResults();

    const objectURL = URL.createObjectURL(file);
    img.onload = () => {
        canvas.width = img.offsetWidth;
        canvas.height = img.offsetHeight;
        canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
        URL.revokeObjectURL(objectURL);
    };
    img.src = objectURL;
}

async function runUploadDetection() {
    const file = document.getElementById('fileInput').files[0];
    if (!file) return;

    const btn = document.getElementById('btnRunUpload');
    btn.disabled = true;
    document.getElementById('uploadProcessing').classList.add('show');
    setStatus('detecting', 'Memeriksa Foto...');

    try {
        const resData = await sendToAPI(file);
        const detections = resData.detections || [];

        const img = document.getElementById('uploadPreviewImg');
        const canvas = document.getElementById('uploadResultCanvas');
        renderDetections(detections, canvas, img.naturalWidth, img.naturalHeight);

        updateResultsPanel(detections, resData.mode_used);
        setStatus('done', 'Pengecekan Selesai');
        showToast('Pengecekan Selesai', `${detections.length} objek sampah ditemukan.`, 'success');
    } catch (err) {
        showToast('Gagal Memeriksa', err.message, 'error');
        setStatus('error', 'Gagal');
    } finally {
        btn.disabled = false;
        document.getElementById('uploadProcessing').classList.remove('show');
    }
}

function resetUpload() {
    document.getElementById('uploadZone').style.display = '';
    document.getElementById('uploadPreviewWrap').style.display = 'none';
    document.getElementById('uploadActions').style.display = 'none';
    document.getElementById('fileInput').value = '';
    clearResults();
    setStatus('ready', 'Siap Digunakan');
}

const zone = document.getElementById('uploadZone');
zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('fileInput').files = dt.files;
        handleFileUpload({ target: { files: dt.files } });
    }
});

/* ============================================================
   KATALOG PANDUAN SPESIFIK PER JENIS SAMPAH (OPSI 3)
============================================================ */
const LOKASI_URL    = '{{ url("/lokasi") }}';
const LOKASI_B3_URL = '{{ url("/lokasi?b3=1") }}';

const WASTE_ITEM_CATALOG = {
    botol_plastik: {
        category: 'Non-B3',
        shortName: 'Botol Plastik',
        title: 'Botol & Kemasan Plastik',
        icon: 'fa-wine-bottle',
        badgeText: 'Bisa Didaur Ulang • Bernilai Jual',
        badgeClass: 'sell',
        valueText: '±Rp 2.500 – Rp 5.000 / kg (Bank Sampah)',
        summary: 'Botol plastik PET dan kemasan plastik bersih (HDPE/PP) termasuk sampah anorganik bernilai ekonomi yang mudah didaur ulang menjadi bijih plastik baru.',
        prep: 'Kosongkan cairan, bilas ringan, lepaskan label jika memungkinkan, lalu pipihkan botol agar hemat ruang dan diterima dengan harga optimal.',
        ctaText: 'Cek Bank Sampah & Kurs Harga',
        ctaUrl: LOKASI_URL,
        ctaClass: 'btn-lokasi-value',
    },
    kardus_kertas: {
        category: 'Non-B3',
        shortName: 'Kardus / Kertas',
        title: 'Kardus & Kertas',
        icon: 'fa-box-open',
        badgeText: 'Bisa Didaur Ulang • Bernilai Jual',
        badgeClass: 'sell',
        valueText: '±Rp 1.500 – Rp 3.000 / kg (Bank Sampah)',
        summary: 'Kardus bekas, koran, buku, dan kertas HVS kering bernilai jual di Bank Sampah selama tidak basah atau terkontaminasi minyak makanan.',
        prep: 'Lipat pipih kardus, lepaskan lakban atau plastik pelapis, lalu simpan di tempat kering sebelum disetor.',
        ctaText: 'Cek Bank Sampah & Kurs Harga',
        ctaUrl: LOKASI_URL,
        ctaClass: 'btn-lokasi-value',
    },
    kaleng_logam: {
        category: 'Non-B3',
        shortName: 'Kaleng / Logam',
        title: 'Kaleng & Logam',
        icon: 'fa-prescription-bottle',
        badgeText: 'Bisa Didaur Ulang • Nilai Jual Tinggi',
        badgeClass: 'sell',
        valueText: '±Rp 10.000 – Rp 18.000 / kg (Aluminium/Logam)',
        summary: 'Kaleng minuman aluminium, kaleng makanan, dan potongan logam bersih termasuk sampah daur ulang dengan harga beli paling tinggi di Bank Sampah.',
        prep: 'Bilas sisa minuman atau makanan agar tidak berbau, keringkan, lalu penyokkan kaleng agar ringkas saat dikumpulkan.',
        ctaText: 'Cek Bank Sampah & Kurs Harga',
        ctaUrl: LOKASI_URL,
        ctaClass: 'btn-lokasi-value',
    },
    kaca_gelas: {
        category: 'Non-B3',
        shortName: 'Botol Kaca',
        title: 'Botol & Gelas Kaca',
        icon: 'fa-glass-whiskey',
        badgeText: 'Bisa Didaur Ulang • Bernilai Jual',
        badgeClass: 'sell',
        valueText: '±Rp 500 – Rp 1.500 / kg atau per botol utuh',
        summary: 'Botol kaca utuh (kecap, sirup, minuman) dan beling bersih dapat didaur ulang berulang kali tanpa menurunkan kualitas material kacanya.',
        prep: 'Cuci bersih, pisahkan tutup logam/plastik, dan bungkus kardus/koran jika ada pecahan kaca agar aman bagi petugas.',
        ctaText: 'Cek Bank Sampah & Kurs Harga',
        ctaUrl: LOKASI_URL,
        ctaClass: 'btn-lokasi-value',
    },
    minyak_jelantah: {
        category: 'Non-B3',
        shortName: 'Minyak Jelantah',
        title: 'Minyak Goreng Bekas (Jelantah)',
        icon: 'fa-oil-can',
        badgeText: 'Bisa Didaur Ulang • Bernilai Jual',
        badgeClass: 'sell',
        valueText: '±Rp 4.000 – Rp 7.000 / liter (Bank Sampah)',
        summary: 'Minyak jelantah bernilai jual untuk diolah menjadi biodiesel dan sabun. Jangan dibuang ke saluran air karena menyumbat pipa dan mencemari sungai.',
        prep: 'Dinginkan minyak, saring ampas makanan, lalu kumpulkan dalam botol atau jeriken plastik tertutup rapat.',
        ctaText: 'Cek Bank Sampah & Kurs Harga',
        ctaUrl: LOKASI_URL,
        ctaClass: 'btn-lokasi-value',
    },
    organik: {
        category: 'Non-B3',
        shortName: 'Organik',
        title: 'Sampah Organik & Sisa Makanan',
        icon: 'fa-leaf',
        badgeText: 'Daur Ulang Kompos • Non-Jual',
        badgeClass: 'organic',
        valueText: 'Diolah menjadi Kompos / Pakan Maggot',
        summary: 'Sisa makanan, kulit buah, sayur, dan daun termasuk sampah Non-B3 yang aman terurai alami dan sangat baik untuk pupuk kompos.',
        prep: 'Tiriskan air berlebih, pisahkan dari plastik/kemasan, lalu masukkan ke komposter, lubang biopori, atau tong sampah organik.',
        ctaText: 'Lihat Lokasi Pengelolaan Sampah',
        ctaUrl: LOKASI_URL,
        ctaClass: 'btn-lokasi-value',
    },
    popok_residu: {
        category: 'Non-B3',
        shortName: 'Popok / Residu',
        title: 'Popok, Tisu & Sampah Residu',
        icon: 'fa-trash-alt',
        badgeText: 'Residu • Tidak Bernilai Jual',
        badgeClass: 'residu',
        valueText: 'Rp 0 (Tidak diterima Bank Sampah)',
        summary: 'Popok bayi sekali pakai rumah tangga, pembalut, tisu kotor, dan kemasan sachet berlapis secara regulasi masuk sampah residu Non-B3 (aman dari bahan kimia B3, namun belum bisa didaur ulang).',
        prep: 'Untuk popok, buang kotoran ke kloset terlebih dahulu, gulung rapat, bungkus kantong terpisah, lalu buang ke tong sampah residu.',
        ctaText: 'Lihat Info Lokasi Pengelolaan',
        ctaUrl: LOKASI_URL,
        ctaClass: 'btn-lokasi-value',
    },
    kain_pakaian: {
        category: 'Non-B3',
        shortName: 'Kain / Pakaian',
        title: 'Kain, Pakaian & Alas Kaki',
        icon: 'fa-tshirt',
        badgeText: 'Guna Ulang / Donasi • Terbatas',
        badgeClass: 'organic',
        valueText: 'Donasi / Drop Box Tekstil (Sebagian Bank Sampah)',
        summary: 'Pakaian, kain, atau alas kaki bekas yang masih layak pakai ideal untuk didonasikan; yang rusak berat dapat dimanfaatkan menjadi kain lap atau bahan serat daur ulang.',
        prep: 'Pastikan dalam kondisi bersih dan kering, pisahkan barang layak pakai untuk donasi dan yang rusak untuk pengumpul tekstil/residu.',
        ctaText: 'Cek Bank Sampah Terdekat',
        ctaUrl: LOKASI_URL,
        ctaClass: 'btn-lokasi-value',
    },
    elektronik_ewaste: {
        category: 'B3',
        shortName: 'Elektronik / e-Waste',
        title: 'Elektronik & Gadget Bekas (e-Waste)',
        icon: 'fa-plug',
        badgeText: 'Daur Ulang Khusus • Berpotensi Bernilai',
        badgeClass: 'ewaste',
        valueText: 'Berpotensi bernilai / tukar poin (e-Waste resmi)',
        summary: 'HP bekas, laptop, charger, kabel tembaga, dan PCB mengandung logam berharga sekaligus zat beracun (timbal/kadmium) sehingga hanya boleh didaur ulang oleh pengelola berizin.',
        prep: 'Jangan dibongkar atau dibakar sendiri. Hapus data pribadi, simpan di tempat kering, lalu serahkan ke Drop Box e-Waste DLH DKI, Bank Sampah Induk, atau program trade-in resmi.',
        ctaText: 'Cari Drop Box B3 / e-Waste Terdekat',
        ctaUrl: LOKASI_B3_URL,
        ctaClass: 'btn-lokasi-danger',
    },
    baterai_aki: {
        category: 'B3',
        shortName: 'Baterai / Aki',
        title: 'Baterai & Aki Bekas',
        icon: 'fa-battery-three-quarters',
        badgeText: 'B3 Berbahaya • Penanganan Khusus',
        badgeClass: 'nobuy',
        valueText: 'Rp 0 untuk baterai kering (Aki bekas bisa tukar tambah bengkel resmi)',
        summary: 'Baterai mengandung logam berat (merkuri, timbal, kadmium, litium) yang mudah bocor, mencemari air tanah, dan berisiko terbakar bila tertekan.',
        prep: 'Rekatkan selotip pada kutub positif/negatif baterai untuk mencegah korsleting, simpan dalam wadah plastik kering, lalu serahkan ke Drop Box B3.',
        ctaText: 'Cari Drop Box B3 / Pos B3 Terdekat',
        ctaUrl: LOKASI_B3_URL,
        ctaClass: 'btn-lokasi-danger',
    },
    lampu_b3: {
        category: 'B3',
        shortName: 'Lampu Neon / LED',
        title: 'Lampu Neon, CFL & LED Bekas',
        icon: 'fa-lightbulb',
        badgeText: 'B3 Berbahaya • Tidak Bernilai Jual',
        badgeClass: 'nobuy',
        valueText: 'Rp 0 (Serahkan gratis ke Drop Box B3)',
        summary: 'Lampu neon/TL/CFL mengandung uap merkuri beracun dan lampu LED memiliki komponen elektronik B3 yang berbahaya bila pecah di tempat sampah biasa.',
        prep: 'Jangan dipecahkan! Bungkus kembali dengan dus aslinya atau koran tebal agar aman sampai ke Drop Box B3 / Pos B3.',
        ctaText: 'Cari Drop Box B3 / Pos B3 Terdekat',
        ctaUrl: LOKASI_B3_URL,
        ctaClass: 'btn-lokasi-danger',
    },
    obat_medis: {
        category: 'B3',
        shortName: 'Obat / Medis',
        title: 'Obat Kedaluwarsa & Limbah Medis',
        icon: 'fa-pills',
        badgeText: 'B3 Medis • Tidak Bernilai Jual',
        badgeClass: 'nobuy',
        valueText: 'Rp 0 (Wajib dimusnahkan fasilitas berizin)',
        summary: 'Obat kedaluwarsa, jarum suntik, dan benda tajam medis berisiko mencemari air, memicu resistensi antibiotik, serta melukai petugas kebersihan.',
        prep: 'Lepaskan label identitas obat (jangan dibuang ke toilet/saluran air), isolasi jarum di botol plastik tebal tertutup rapat, lalu serahkan ke Puskesmas/Apotek atau Drop Box B3.',
        ctaText: 'Cari Drop Box B3 / Pos B3 Terdekat',
        ctaUrl: LOKASI_B3_URL,
        ctaClass: 'btn-lokasi-danger',
    },
    kimia_oli_aerosol: {
        category: 'B3',
        shortName: 'Oli / Cat / Aerosol',
        title: 'Oli, Cat, Aerosol & Bahan Kimia',
        icon: 'fa-spray-can',
        badgeText: 'B3 Kimia • Tidak Bernilai Jual',
        badgeClass: 'nobuy',
        valueText: 'Rp 0 (Serahkan ke Pos B3 / Bengkel Berizin)',
        summary: 'Kemasan oli bekas, kaleng cat, thinner, pestisida, dan kaleng aerosol bertekanan bersifat mudah terbakar, korosif, dan beracun bagi tanah maupun pernapasan.',
        prep: 'Pastikan wadah tertutup rapat, jangan melubangi atau membakar kaleng aerosol, lalu serahkan utuh ke Pos/TPS B3 (FPSSSB3) atau bengkel resmi untuk oli bekas.',
        ctaText: 'Cari Pos / Drop Box B3 Terdekat',
        ctaUrl: LOKASI_B3_URL,
        ctaClass: 'btn-lokasi-danger',
    },
};

const CHIP_KEYS_BY_CAT = {
    B3: ['elektronik_ewaste', 'baterai_aki', 'lampu_b3', 'obat_medis', 'kimia_oli_aerosol'],
    'Non-B3': ['botol_plastik', 'kardus_kertas', 'kaleng_logam', 'kaca_gelas', 'minyak_jelantah', 'organik', 'popok_residu', 'kain_pakaian'],
};

let manualSelectedItemType = null;
let currentAutoItemType = null;
let lastHasB3 = false;
let lastHasNonB3 = false;

function renderSpecificItemGuide({ hasB3, hasNonB3, autoItemType = null, isManual = false }) {
    const box = document.getElementById('specificItemBox');
    const content = document.getElementById('specificItemContent');
    const chipList = document.getElementById('wasteChipList');
    const promptEl = document.getElementById('chipPickerPrompt');
    const b3ValueBox = document.getElementById('b3ValueBox');
    const nonB3ValueBox = document.getElementById('nonB3ValueBox');

    if (!hasB3 && !hasNonB3) {
        box.classList.remove('show', 'cat-b3', 'cat-nonb3');
        b3ValueBox.classList.remove('show');
        nonB3ValueBox.classList.remove('show');
        return;
    }

    const activeKey = isManual ? manualSelectedItemType : (manualSelectedItemType || autoItemType);
    const activeItem = activeKey && WASTE_ITEM_CATALOG[activeKey] ? WASTE_ITEM_CATALOG[activeKey] : null;

    box.classList.add('show');
    box.classList.remove('cat-b3', 'cat-nonb3');

    if (activeItem) {
        const isManualActive = Boolean(manualSelectedItemType);
        box.classList.add(activeItem.category === 'B3' ? 'cat-b3' : 'cat-nonb3');
        content.innerHTML = `
            <div class="specific-head">
                <span class="specific-kicker">
                    <i class="fas ${activeItem.icon}"></i>
                    <span>Panduan Spesifik Jenis Sampah</span>
                </span>
                <span class="specific-source-tag ${isManualActive ? 'manual' : ''}">
                    ${isManualActive ? 'Dipilih Manual' : 'Perkiraan Otomatis AI'}
                </span>
            </div>
            <div class="specific-name">${activeItem.title}</div>
            <div class="specific-meta-row">
                <span class="value-badge ${activeItem.badgeClass}">${activeItem.badgeText}</span>
                <span class="specific-value-pill"><i class="fas fa-coins" style="color:#d97706"></i> ${activeItem.valueText}</span>
            </div>
            <div class="specific-detail-card">
                <div>${activeItem.summary}</div>
                <div class="specific-prep"><strong>Cara Penanganan:</strong> ${activeItem.prep}</div>
            </div>
            <a href="${activeItem.ctaUrl}" class="${activeItem.ctaClass}" style="margin-top:.7rem">
                <i class="fas fa-map-marker-alt"></i>
                <span>${activeItem.ctaText}</span>
            </a>
        `;
        promptEl.textContent = 'Bukan benda ini? Koreksi cepat dengan 1 klik:';

        // Sembunyikan kartu umum untuk kategori yang sudah dijelaskan spesifik agar ringkas
        b3ValueBox.classList.toggle('show', hasB3 && activeItem.category !== 'B3');
        nonB3ValueBox.classList.toggle('show', hasNonB3 && activeItem.category !== 'Non-B3');
    } else {
        box.classList.add(hasB3 ? 'cat-b3' : 'cat-nonb3');
        content.innerHTML = '';
        promptEl.textContent = 'Pilih jenis sampah yang difoto untuk panduan daur ulang & estimasi nilai jual spesifik:';
        b3ValueBox.classList.toggle('show', hasB3);
        nonB3ValueBox.classList.toggle('show', hasNonB3);
    }

    // Render daftar chip sesuai kategori yang terdeteksi
    const chipKeys = [];
    if (hasB3) chipKeys.push(...CHIP_KEYS_BY_CAT.B3);
    if (hasNonB3) chipKeys.push(...CHIP_KEYS_BY_CAT['Non-B3']);

    chipList.innerHTML = '';
    chipKeys.forEach(key => {
        const item = WASTE_ITEM_CATALOG[key];
        if (!item) return;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = `waste-chip ${item.category === 'B3' ? 'chip-b3' : ''} ${activeKey === key ? 'active' : ''}`;
        btn.innerHTML = `<i class="fas ${item.icon}"></i><span>${item.shortName}</span>`;
        btn.addEventListener('click', () => selectManualWasteItem(key));
        chipList.appendChild(btn);
    });
}

function selectManualWasteItem(itemKey) {
    manualSelectedItemType = itemKey;
    renderSpecificItemGuide({
        hasB3: lastHasB3,
        hasNonB3: lastHasNonB3,
        autoItemType: currentAutoItemType,
        isManual: true,
    });
}

/* ============================================================
   UPDATE PANEL HASIL & SARAN PENANGANAN
============================================================ */
function updateResultsPanel(detections, modeUsed = null, { isLive = false } = {}) {
    lastDetections = detections;
    const list = document.getElementById('detectionList');
    const empty = document.getElementById('emptyState');
    const warningBox = document.getElementById('b3WarningBox');
    const modePill = document.getElementById('modeUsedPill');

    document.getElementById('detCount').textContent = `${detections.length} item`;
    document.getElementById('objCounter').textContent = detections.length;

    if (modeUsed) {
        document.getElementById('modeUsedText').textContent =
            modeUsed === 'fast' ? 'Menggunakan Mode Cepat' : 'Menggunakan Mode Teliti (3 Pemeriksaan AI)';
        modePill.classList.add('visible');
    } else {
        modePill.classList.remove('visible');
    }

    list.querySelectorAll('.detection-item').forEach(el => el.remove());

    if (!detections.length) {
        if (isLive) hadB3InLive = false;
        empty.style.display = '';
        warningBox.classList.remove('show');
        lastHasB3 = false;
        lastHasNonB3 = false;
        currentAutoItemType = null;
        if (!isLive) manualSelectedItemType = null;
        renderSpecificItemGuide({ hasB3: false, hasNonB3: false });
        ['sumB3', 'sumNonB3'].forEach(id => document.getElementById(id).textContent = '0');
        ['barB3', 'barNonB3'].forEach(id => document.getElementById(id).style.width = '0%');
        ['avgConfB3', 'avgConfNonB3'].forEach(id => document.getElementById(id).textContent = '—');
        return;
    }

    if (!isLive) {
        manualSelectedItemType = null;
    }

    empty.style.display = 'none';
    const b3Items = [];
    const nonB3Items = [];

    detections.forEach(d => {
        const isB3 = d.category === 'B3';
        (isB3 ? b3Items : nonB3Items).push(d);

        const row = document.createElement('div');
        row.className = `detection-item ${isB3 ? 'b3' : 'nonb3'}${d.item_type && WASTE_ITEM_CATALOG[d.item_type] ? ' clickable' : ''}`;
        if (d.item_type && WASTE_ITEM_CATALOG[d.item_type]) {
            row.title = 'Klik untuk melihat panduan spesifik benda ini';
            row.addEventListener('click', () => selectManualWasteItem(d.item_type));
        }

        const iconWrap = document.createElement('div');
        iconWrap.className = 'det-icon';
        iconWrap.innerHTML = `<i class="fas fa-${isB3 ? 'biohazard' : 'recycle'}"></i>`;

        const info = document.createElement('div');
        info.className = 'det-info';

        const lbl = document.createElement('div');
        lbl.className = 'det-label';
        lbl.textContent = isB3 ? 'Sampah Berbahaya (B3)' : 'Sampah Biasa (Non-B3)';

        const cat = document.createElement('div');
        cat.className = 'det-category';
        if (d.item_label) {
            cat.textContent = `Perkiraan: ${d.item_label}`;
        } else {
            cat.textContent = isB3 ? 'Perlu penanganan khusus' : 'Aman dikelola normal / daur ulang';
        }

        info.appendChild(lbl);
        info.appendChild(cat);

        const conf = document.createElement('div');
        conf.className = 'det-conf';
        conf.textContent = `${Math.round(d.confidence * 100)}% Yakin`;

        row.appendChild(iconWrap);
        row.appendChild(info);
        row.appendChild(conf);
        list.appendChild(row);
    });

    document.getElementById('sumB3').textContent = b3Items.length;
    document.getElementById('sumNonB3').textContent = nonB3Items.length;

    const avgB3 = b3Items.length ? b3Items.reduce((s, d) => s + d.confidence, 0) / b3Items.length : 0;
    const avgNonB3 = nonB3Items.length ? nonB3Items.reduce((s, d) => s + d.confidence, 0) / nonB3Items.length : 0;

    document.getElementById('barB3').style.width = `${avgB3 * 100}%`;
    document.getElementById('barNonB3').style.width = `${avgNonB3 * 100}%`;
    document.getElementById('avgConfB3').textContent = avgB3 ? `${Math.round(avgB3 * 100)}% Yakin` : '—';
    document.getElementById('avgConfNonB3').textContent = avgNonB3 ? `${Math.round(avgNonB3 * 100)}% Yakin` : '—';

    if (b3Items.length > 0) {
        warningBox.classList.add('show');
        const now = Date.now();
        if (!isLive || (!hadB3InLive && now - lastB3AlertAt > 6000)) {
            lastB3AlertAt = now;
            showToast('Sampah Berbahaya (B3) Terdeteksi!', `${b3Items.length} item perlu penanganan khusus.`, 'warning');
        }
        hadB3InLive = true;
    } else {
        warningBox.classList.remove('show');
        if (isLive) hadB3InLive = false;
    }

    // Prioritaskan item spesifik B3 (jika ada) untuk keselamatan, jika tidak ambil item Non-B3 dengan skor tertinggi
    const pickBestItem = (items) => {
        const matched = items.filter(d => d.item_type && WASTE_ITEM_CATALOG[d.item_type]);
        if (!matched.length) return null;
        matched.sort((a, b) => ((b.item_confidence || 0) * b.confidence) - ((a.item_confidence || 0) * a.confidence));
        return matched[0].item_type;
    };

    lastHasB3 = b3Items.length > 0;
    lastHasNonB3 = nonB3Items.length > 0;
    currentAutoItemType = pickBestItem(b3Items) || pickBestItem(nonB3Items);

    renderSpecificItemGuide({
        hasB3: lastHasB3,
        hasNonB3: lastHasNonB3,
        autoItemType: currentAutoItemType,
        isManual: false,
    });
}

function clearResults() {
    lastDetections = [];
    manualSelectedItemType = null;
    currentAutoItemType = null;
    updateResultsPanel([], null);
    ['detectionCanvas', 'uploadResultCanvas'].forEach(id => {
        const c = document.getElementById(id);
        if (c) c.getContext('2d').clearRect(0, 0, c.width, c.height);
    });
}

/* ============================================================
   HELPERS & SIMPAN HASIL
============================================================ */
function setStatus(type, text) {
    document.getElementById('statusChip').className = `status-chip ${type}`;
    document.getElementById('statusText').textContent = text;
}

function showProcessing(show) {
    document.getElementById('processingOverlay').classList.toggle('show', show);
}

function saveResult() {
    const snap = document.getElementById('snapshotCanvas');
    const boxes = document.getElementById('detectionCanvas');
    const video = document.getElementById('videoFeed');

    if (snap.style.display === 'none' && (!stream || !video.videoWidth)) {
        showToast('Belum Ada Gambar', 'Aktifkan kamera dan pindai sampah terlebih dahulu.', 'warning');
        return;
    }

    const merged = document.createElement('canvas');
    if (snap.style.display !== 'none' && snap.width > 1) {
        merged.width = snap.width;
        merged.height = snap.height;
        const ctx = merged.getContext('2d');
        ctx.drawImage(snap, 0, 0);
        ctx.drawImage(boxes, 0, 0);
    } else {
        const vw = video.videoWidth;
        const vh = video.videoHeight;
        const vpW = boxes.width > 1 ? boxes.width : vw;
        const vpH = boxes.height > 1 ? boxes.height : vh;
        merged.width = vpW;
        merged.height = vpH;
        const ctx = merged.getContext('2d');
        const cRatio = vpW / vpH;
        const vRatio = vw / vh;
        let rW, rH, oX = 0, oY = 0;
        if (vRatio > cRatio) {
            rW = vpW;
            rH = vpW / vRatio;
            oY = (vpH - rH) / 2;
        } else {
            rH = vpH;
            rW = vpH * vRatio;
            oX = (vpW - rW) / 2;
        }
        ctx.fillStyle = '#0f172a';
        ctx.fillRect(0, 0, vpW, vpH);
        ctx.drawImage(video, oX, oY, rW, rH);
        if (boxes.width > 1) {
            ctx.drawImage(boxes, 0, 0);
        }
    }

    const a = document.createElement('a');
    a.download = `pikasb3_kamera_${Date.now()}.png`;
    a.href = merged.toDataURL();
    a.click();
    showToast('Tersimpan', 'Gambar hasil pengecekan berhasil diunduh.', 'success');
}

function saveUploadResult() {
    const img = document.getElementById('uploadPreviewImg');
    const canvas = document.getElementById('uploadResultCanvas');
    if (!img.naturalWidth) return;

    const merged = document.createElement('canvas');
    merged.width = img.naturalWidth;
    merged.height = img.naturalHeight;
    const ctx = merged.getContext('2d');
    ctx.drawImage(img, 0, 0, img.naturalWidth, img.naturalHeight);
    ctx.drawImage(canvas, 0, 0, img.naturalWidth, img.naturalHeight);

    const a = document.createElement('a');
    a.download = `pikasb3_foto_${Date.now()}.png`;
    a.href = merged.toDataURL();
    a.click();
    showToast('Tersimpan', 'Gambar hasil pengecekan berhasil diunduh.', 'success');
}

document.addEventListener('DOMContentLoaded', () => {
    ['detectionCanvas', 'uploadResultCanvas', 'snapshotCanvas'].forEach(id => {
        const c = document.getElementById(id);
        if (c) { c.width = 1; c.height = 1; }
    });
    document.getElementById('uploadPreviewWrap').style.display = 'none';
    document.getElementById('uploadActions').style.display = 'none';
    document.getElementById('uploadZone').style.display = '';

    if (window.location.hash === '#upload') {
        switchTab('upload');
    } else {
        setAnalysisMode('fast');
    }
});
</script>
@endpush
