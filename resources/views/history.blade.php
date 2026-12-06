@extends('layouts.app')

@section('title', 'Riwayat Pengecekan — Pikas B3')

@push('styles')
<style>
    .history-page {
        background: #ffffff;
        min-height: calc(100vh - 72px);
        padding: 2.5rem 2rem 4rem;
    }

    .history-inner {
        max-width: 1180px;
        margin: 0 auto;
    }

    /* Header */
    .history-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .history-title {
        font-family: var(--font-display);
        font-size: clamp(1.6rem, 3vw, 2.05rem);
        font-weight: 800;
        color: #0f172a;
    }

    .history-subtitle {
        font-size: .92rem;
        color: var(--slate-500);
        margin-top: .2rem;
    }

    .history-top-actions {
        display: flex;
        align-items: center;
        gap: .65rem;
        flex-wrap: wrap;
    }

    .btn-top-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        min-height: 42px;
        padding: .55rem 1.15rem;
        border-radius: var(--radius-full);
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .85rem;
        cursor: pointer;
        transition: all .2s;
    }

    .btn-export {
        background: #ffffff;
        border: 1.5px solid var(--slate-200);
        color: var(--slate-700);
    }
    .btn-export:hover {
        background: var(--green-50);
        border-color: var(--green-300);
        color: var(--brand-dark);
    }

    .btn-clear-all {
        background: #fef2f2;
        border: 1.5px solid #fecaca;
        color: var(--red-600);
    }
    .btn-clear-all:hover {
        background: #fee2e2;
        border-color: #fca5a5;
    }

    /* 4 Kartu Ringkasan Statistik (Desktop - 3) */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.25rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: #f8fafc;
        border: 1.5px solid var(--slate-100);
        border-radius: 18px;
        padding: 1.2rem 1.35rem;
        display: flex;
        align-items: center;
        gap: .95rem;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .stat-num {
        font-family: var(--font-display);
        font-size: 1.65rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
    }

    .stat-lbl {
        font-size: .82rem;
        font-weight: 600;
        color: var(--slate-600);
        margin-top: .15rem;
    }

    /* Filter & Search Bar (Desktop - 3) */
    .filter-bar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .65rem;
        margin-bottom: 1.35rem;
    }

    .filter-btn {
        min-height: 38px;
        padding: .45rem 1.2rem;
        border-radius: var(--radius-full);
        border: 1.5px solid var(--slate-200);
        background: #ffffff;
        color: var(--slate-700);
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .84rem;
        cursor: pointer;
        transition: all .2s;
    }

    .filter-btn:hover {
        border-color: var(--green-400);
        color: var(--brand-dark);
    }

    .filter-btn.active {
        background: var(--brand-primary);
        border-color: var(--brand-primary);
        color: #ffffff;
    }

    .filter-btn.danger.active {
        background: var(--red-500);
        border-color: var(--red-500);
        color: #ffffff;
    }

    .search-wrap {
        flex: 1;
        min-width: 210px;
        max-width: 340px;
        position: relative;
        margin-left: auto;
    }

    .search-wrap i {
        position: absolute;
        left: .95rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--slate-400);
        font-size: .88rem;
    }

    .search-input {
        width: 100%;
        min-height: 40px;
        padding: .5rem 1rem .5rem 2.4rem;
        border-radius: var(--radius-full);
        border: 1.5px solid var(--slate-200);
        font-family: var(--font-body);
        font-size: .88rem;
        color: #0f172a;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .search-input:focus {
        border-color: var(--brand-primary);
        box-shadow: 0 0 0 3px rgba(24, 169, 78, .12);
    }

    /* Mint-Green Table Card (Desktop - 3) */
    .history-mint-wrap {
        background: var(--brand-mint);
        border-radius: 26px;
        padding: 1.25rem 1.5rem 1rem;
        overflow: hidden;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
    }

    .history-table thead th {
        padding: .85rem .9rem 1rem;
        text-align: left;
        font-family: var(--font-display);
        font-size: .78rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: .04em;
        text-transform: uppercase;
        border-bottom: 1.5px solid rgba(15, 23, 42, .45);
        white-space: nowrap;
    }

    .history-table tbody td {
        padding: 1rem .9rem;
        font-size: .9rem;
        color: #0f172a;
        vertical-align: middle;
        border-bottom: 1px solid rgba(15, 23, 42, .08);
    }

    .history-table tbody tr:last-child td {
        border-bottom: none;
    }

    .history-table tbody tr:hover td {
        background: rgba(255, 255, 255, .35);
    }

    .thumb {
        width: 72px;
        height: 52px;
        border-radius: 10px;
        object-fit: cover;
        background: rgba(255,255,255,.7);
        display: block;
    }

    .obj-name {
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .94rem;
        color: #0f172a;
    }

    .obj-id {
        font-size: .75rem;
        color: var(--slate-600);
        margin-top: .1rem;
    }

    .badge-b3 {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        background: #fee2e2;
        color: #dc2626;
        border: 1px solid #fca5a5;
        border-radius: var(--radius-full);
        padding: .25rem .75rem;
        font-size: .76rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .badge-nonb3 {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        background: #ffffff;
        color: var(--brand-darker);
        border: 1px solid #86efac;
        border-radius: var(--radius-full);
        padding: .25rem .75rem;
        font-size: .76rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .conf-cell {
        display: flex;
        align-items: center;
        gap: .55rem;
        min-width: 120px;
    }

    .conf-track {
        flex: 1;
        height: 6px;
        background: rgba(255, 255, 255, .75);
        border-radius: 99px;
        overflow: hidden;
    }

    .conf-bar {
        height: 100%;
        border-radius: 99px;
    }

    .conf-pct {
        font-family: var(--font-display);
        font-weight: 800;
        font-size: .84rem;
        white-space: nowrap;
    }

    .action-btns {
        display: flex;
        align-items: center;
        gap: .45rem;
    }

    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        border: 1px solid rgba(15, 23, 42, .12);
        background: rgba(255, 255, 255, .85);
        color: #0f172a;
        font-size: .85rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all .2s;
    }

    .action-btn:hover {
        background: var(--brand-dark);
        border-color: var(--brand-dark);
        color: #ffffff;
    }

    .action-btn.del:hover {
        background: var(--red-600);
        border-color: var(--red-600);
        color: #ffffff;
    }

    /* Pagination */
    .pagination-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem;
        padding-top: 1.1rem;
        margin-top: .5rem;
        border-top: 1px solid rgba(15, 23, 42, .12);
    }

    .page-info {
        font-size: .82rem;
        font-weight: 600;
        color: #1e293b;
    }

    .pagination {
        display: flex;
        list-style: none;
        gap: .5rem;
        margin: 0;
        padding: 0;
    }

    .page-item .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: .42rem .9rem;
        border-radius: var(--radius-full);
        background: #ffffff;
        color: #0f172a;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: .82rem;
        text-decoration: none;
        border: 1px solid rgba(15, 23, 42, .12);
    }

    .page-item.disabled .page-link {
        opacity: .45;
        pointer-events: none;
    }

    .page-item .page-link:hover {
        background: var(--brand-dark);
        color: #ffffff;
    }

    /* Empty search state inside table */
    .empty-row-cell {
        text-align: center;
        padding: 3rem 1rem !important;
        color: #334155;
    }

    /* Modal Detail */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, .58);
        backdrop-filter: blur(4px);
        z-index: 5000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        opacity: 0;
        pointer-events: none;
        transition: opacity .25s;
    }

    .modal-overlay.open {
        opacity: 1;
        pointer-events: all;
    }

    .modal-box {
        background: #ffffff;
        border-radius: 24px;
        width: 100%;
        max-width: 560px;
        box-shadow: var(--shadow-xl);
        overflow: hidden;
        transform: scale(.96);
        transition: transform .25s;
    }

    .modal-overlay.open .modal-box { transform: scale(1); }

    .modal-header {
        padding: 1.15rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1.5px solid var(--slate-100);
    }

    .modal-title {
        font-family: var(--font-display);
        font-weight: 800;
        font-size: 1.05rem;
        color: #0f172a;
    }

    .modal-close {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: none;
        background: var(--slate-100);
        color: var(--slate-600);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-body { padding: 1.4rem 1.5rem; }

    .modal-img {
        width: 100%;
        max-height: 280px;
        object-fit: contain;
        border-radius: 14px;
        background: var(--slate-50);
        margin-bottom: 1.15rem;
    }

    /* ============================================================
       RESPONSIVE: KARTU NYAMAN DI LAYAR SMARTPHONE (375px)
    ============================================================ */
    @media (max-width: 960px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 720px) {
        .history-page { padding: 1.5rem 1rem 3rem; }
        .search-wrap { max-width: 100%; width: 100%; margin-left: 0; }

        .history-mint-wrap {
            padding: 1rem;
            border-radius: 20px;
        }

        .history-table,
        .history-table tbody {
            display: block;
            width: 100%;
        }

        .history-table thead {
            display: none;
        }

        .history-table tbody tr {
            display: grid;
            grid-template-columns: 76px 1fr;
            gap: .65rem .85rem;
            background: rgba(255, 255, 255, .88);
            border-radius: 16px;
            padding: .9rem;
            margin-bottom: .75rem;
            box-shadow: var(--shadow-sm);
        }

        .history-table tbody tr:last-child {
            margin-bottom: 0;
        }

        .history-table tbody tr.empty-state-row {
            display: block;
            padding: 1.5rem 1rem;
        }

        .history-table tbody td {
            display: block;
            padding: 0;
            border: none;
        }

        .history-table tbody tr:hover td {
            background: transparent;
        }

        /* Cell 1: Thumbnail */
        .history-table tbody td:nth-child(1) {
            grid-column: 1;
            grid-row: 1 / span 2;
        }

        .thumb {
            width: 76px;
            height: 76px;
        }

        /* Cell 2: Nama Objek */
        .history-table tbody td:nth-child(2) {
            grid-column: 2;
            grid-row: 1;
        }

        /* Cell 3: Kategori */
        .history-table tbody td:nth-child(3) {
            grid-column: 2;
            grid-row: 2;
        }

        /* Cell 4: Tingkat Keyakinan */
        .history-table tbody td:nth-child(4) {
            grid-column: 1 / span 2;
            padding-top: .35rem;
            border-top: 1px solid var(--slate-100);
        }

        /* Cell 5: Waktu */
        .history-table tbody td:nth-child(5) {
            grid-column: 1;
            display: flex;
            align-items: center;
            gap: .35rem;
        }

        /* Cell 6: Aksi */
        .history-table tbody td:nth-child(6) {
            grid-column: 2;
            justify-self: end;
        }
    }

    @media (max-width: 480px) {
        .stats-row { gap: .75rem; }
        .stat-card { padding: .95rem; gap: .65rem; }
        .stat-icon { width: 38px; height: 38px; font-size: .95rem; }
        .stat-num { font-size: 1.35rem; }
        .history-top-actions { width: 100%; }
        .history-top-actions form { flex: 1; }
        .btn-top-action { width: 100%; flex: 1; }
    }
</style>
@endpush

@section('content')
<div class="history-page">
    <div class="history-inner">

        <!-- Header -->
        <div class="history-header">
            <div>
                <h1 class="history-title">Riwayat Pengecekan</h1>
                <p class="history-subtitle">Total {{ $totalDetections ?? 0 }} pengecekan sampah tercatat</p>
            </div>
            <div class="history-top-actions">
                <button type="button" class="btn-top-action btn-export" onclick="exportCSV()">
                    <i class="fas fa-file-download"></i>
                    <span>Unduh Laporan (CSV)</span>
                </button>
                <form method="POST" action="{{ route('history.clear') }}" onsubmit="return confirm('Yakin ingin menghapus semua riwayat pengecekan?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-top-action btn-clear-all">
                        <i class="fas fa-trash-alt"></i>
                        <span>Hapus Semua</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- 4 Kartu Ringkasan Statistik (Desktop - 3) -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon" style="background:#eff6ff;color:#2563eb"><i class="fas fa-history"></i></div>
                <div>
                    <div class="stat-num">{{ $totalDetections ?? 0 }}</div>
                    <div class="stat-lbl">Total Pengecekan</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#fef2f2;color:#dc2626"><i class="fas fa-biohazard"></i></div>
                <div>
                    <div class="stat-num">{{ $totalB3 ?? 0 }}</div>
                    <div class="stat-lbl">Sampah Berbahaya (B3)</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#ecfdf5;color:#16a34a"><i class="fas fa-leaf"></i></div>
                <div>
                    <div class="stat-num">{{ $totalNonB3 ?? 0 }}</div>
                    <div class="stat-lbl">Sampah Biasa (Non-B3)</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#f5f3ff;color:#7c3aed"><i class="fas fa-check-double"></i></div>
                <div>
                    <div class="stat-num">{{ $avgAccuracy !== null ? $avgAccuracy . '%' : '—' }}</div>
                    <div class="stat-lbl">Rata-rata Keyakinan</div>
                </div>
            </div>
        </div>

        <!-- Filter & Pencarian -->
        <div class="filter-bar">
            <button type="button" class="filter-btn active" onclick="filterTable('all', this)">Semua</button>
            <button type="button" class="filter-btn danger" onclick="filterTable('b3', this)">B3</button>
            <button type="button" class="filter-btn" onclick="filterTable('nonb3', this)">Non-B3</button>
            <button type="button" class="filter-btn" onclick="filterTable('today', this)">Hari Ini</button>

            <div class="search-wrap">
                <i class="fas fa-search"></i>
                <input
                    type="text"
                    id="historySearchInput"
                    class="search-input"
                    placeholder="Cari nama objek..."
                    oninput="searchTable(this.value)"
                    aria-label="Cari riwayat pengecekan"
                >
            </div>
        </div>

        <!-- Tabel / Daftar Riwayat Mint Green (Desktop - 3) -->
        <div class="history-mint-wrap">
            <table class="history-table" id="historyTable">
                <thead>
                    <tr>
                        <th>Thumbnail</th>
                        <th>Nama Objek</th>
                        <th>Kategori</th>
                        <th>Tingkat Keyakinan</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($detections ?? [] as $det)
                    @php
                        $isB3 = $det->category === 'B3';
                        $displayName = $isB3 ? 'Sampah Berbahaya (B3)' : 'Sampah Biasa (Non-B3)';
                        $thumbUrl = $det->image_path ? '/storage/' . ltrim($det->image_path, '/') : null;
                    @endphp
                    <tr
                        data-category="{{ strtolower($det->category) }}"
                        data-label="{{ strtolower($det->label . ' ' . $displayName . ' ' . $det->category) }}"
                        data-date="{{ $det->created_at->toDateString() }}"
                    >
                        <td>
                            @if($thumbUrl)
                                <img src="{{ $thumbUrl }}" class="thumb" alt="{{ $displayName }}">
                            @else
                                <div class="thumb" style="display:flex;align-items:center;justify-content:center;color:var(--slate-400)">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="obj-name">{{ $det->label ?: $displayName }}</div>
                            <div class="obj-id">ID #{{ $det->id }}</div>
                        </td>
                        <td>
                            @if($isB3)
                                <span class="badge-b3"><i class="fas fa-exclamation-triangle"></i> B3</span>
                            @else
                                <span class="badge-nonb3"><i class="fas fa-check-circle"></i> Non-B3</span>
                            @endif
                        </td>
                        <td>
                            <div class="conf-cell">
                                <div class="conf-track">
                                    <div class="conf-bar" @style([
                                        'width: ' . min(100, max(0, round($det->confidence * 100))) . '%',
                                        'background: #ef4444' => $isB3,
                                        'background: #16a34a' => !$isB3,
                                    ])></div>
                                </div>
                                <span class="conf-pct">{{ round($det->confidence * 100) }}%</span>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:600;font-size:.86rem">{{ $det->created_at->format('d M Y') }}</div>
                            <div style="font-size:.76rem;color:var(--slate-600)">{{ $det->created_at->format('H:i') }}</div>
                        </td>
                        <td>
                            <div class="action-btns">
                                <button type="button" class="action-btn" onclick="viewDetail('{{ $det->id }}')" title="Lihat Detail" aria-label="Lihat detail ID {{ $det->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <form method="POST" action="{{ route('history.destroy', $det->id) }}" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn del" title="Hapus" aria-label="Hapus ID {{ $det->id }}" onclick="return confirm('Hapus item riwayat ini?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr class="empty-state-row">
                        <td colspan="6" class="empty-row-cell">
                            <i class="fas fa-inbox" style="font-size:2.4rem;opacity:.4;display:block;margin-bottom:.75rem"></i>
                            <div style="font-weight:700;margin-bottom:.35rem">Belum ada riwayat pengecekan.</div>
                            <a href="{{ route('detect') }}" style="color:var(--brand-dark);font-weight:700;text-decoration:none">
                                Mulai cek sampah sekarang →
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination-bar">
                <div class="page-info">
                    Menampilkan {{ $detections->firstItem() ?? 0 }}–{{ $detections->lastItem() ?? 0 }}
                    dari {{ $detections->total() ?? 0 }} hasil
                </div>
                <div>
                    {{ $detections->links('pagination::simple-bootstrap-4') }}
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Detail Modal -->
<div class="modal-overlay" id="detailModal" onclick="closeModal(event)">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Detail Hasil Pengecekan</div>
            <button type="button" class="modal-close" onclick="closeModal()" aria-label="Tutup modal">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body" id="modalBody">
            <div style="text-align:center;padding:2rem;color:var(--slate-400)">Memuat...</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentFilter = 'all';
let currentQuery  = '';

function applyFilters() {
    const today = new Date().toISOString().slice(0, 10);
    document.querySelectorAll('#tableBody tr[data-category]').forEach(row => {
        const cat   = row.dataset.category;
        const label = row.dataset.label || '';
        const date  = row.dataset.date;

        let passFilter = true;
        if (currentFilter === 'b3')    passFilter = cat === 'b3';
        if (currentFilter === 'nonb3') passFilter = cat !== 'b3';
        if (currentFilter === 'today') passFilter = date === today;

        const passSearch = !currentQuery || label.includes(currentQuery);
        row.style.display = (passFilter && passSearch) ? '' : 'none';
    });
}

function filterTable(type, btn) {
    currentFilter = type;
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    applyFilters();
}

function searchTable(q) {
    currentQuery = (q || '').trim().toLowerCase();
    applyFilters();
}

async function viewDetail(id) {
    const modal = document.getElementById('detailModal');
    const body = document.getElementById('modalBody');
    modal.classList.add('open');
    body.innerHTML = '<div style="text-align:center;padding:2rem;color:var(--slate-400)"><i class="fas fa-spinner fa-spin" style="font-size:2rem"></i><p style="margin-top:.85rem">Memuat detail...</p></div>';

    try {
        const res = await fetch(`/riwayat/${id}`, { headers: { 'Accept': 'application/json' } });
        if (!res.ok) throw new Error('Gagal mengambil data');
        const data = await res.json();
        const isB3 = data.category === 'B3';
        const pct = Math.round(data.confidence * 100);

        body.innerHTML = `
            ${data.image_url ? `<img src="${data.image_url}" class="modal-img" alt="Foto hasil pengecekan">` : ''}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                <div style="padding:.85rem;background:var(--slate-50);border-radius:14px">
                    <div style="font-size:.72rem;font-weight:700;color:var(--slate-500);text-transform:uppercase;margin-bottom:.25rem">Objek</div>
                    <div style="font-weight:700;color:#0f172a">${isB3 ? 'Sampah Berbahaya (B3)' : 'Sampah Biasa (Non-B3)'}</div>
                </div>
                <div style="padding:.85rem;background:${isB3 ? '#fef2f2' : '#f0fdf4'};border-radius:14px">
                    <div style="font-size:.72rem;font-weight:700;color:var(--slate-500);text-transform:uppercase;margin-bottom:.25rem">Kategori</div>
                    <div style="font-weight:800;color:${isB3 ? '#dc2626' : '#15803d'}">${isB3 ? 'B3 — Perlu Penanganan Khusus' : 'Non-B3 — Aman'}</div>
                </div>
                <div style="padding:.85rem;background:var(--slate-50);border-radius:14px">
                    <div style="font-size:.72rem;font-weight:700;color:var(--slate-500);text-transform:uppercase;margin-bottom:.25rem">Tingkat Keyakinan</div>
                    <div style="font-weight:800;font-size:1.25rem;color:#0f172a">${pct}% Yakin</div>
                </div>
                <div style="padding:.85rem;background:var(--slate-50);border-radius:14px">
                    <div style="font-size:.72rem;font-weight:700;color:var(--slate-500);text-transform:uppercase;margin-bottom:.25rem">Waktu</div>
                    <div style="font-weight:600;color:#334155">${data.created_at}</div>
                </div>
            </div>
            ${isB3 ? `
            <div style="margin-top:1rem;background:#fef2f2;border:1px solid #fecaca;border-radius:16px;padding:1rem">
                <div style="font-weight:800;color:#b91c1c;font-size:.88rem;margin-bottom:.35rem">
                    <i class="fas fa-exclamation-triangle"></i> Peringatan — Sampah Berbahaya (B3)
                </div>
                <p style="font-size:.82rem;color:#7f1d1d;line-height:1.55;margin-bottom:.75rem">
                    Jangan buang ke tempat sampah biasa. Bungkus rapat lalu serahkan ke Drop Box B3 atau Bank Sampah resmi terdekat.
                </p>
                <a href="{{ url('/lokasi') }}" style="display:inline-flex;align-items:center;justify-content:center;gap:.45rem;width:100%;padding:.65rem 1rem;border-radius:12px;background:#dc2626;color:#fff;font-weight:700;font-size:.84rem;text-decoration:none">
                    <i class="fas fa-map-marker-alt"></i> Cari Lokasi Buang Terdekat
                </a>
            </div>` : ''}`;
    } catch {
        body.innerHTML = '<p style="color:#dc2626;text-align:center;padding:2rem">Gagal memuat detail pengecekan.</p>';
    }
}

function closeModal(e) {
    if (e && e.target !== document.getElementById('detailModal')) return;
    document.getElementById('detailModal').classList.remove('open');
}

function exportCSV() {
    window.location.href = '{{ route("history.export") }}';
}
</script>
@endpush
