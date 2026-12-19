@extends('layouts.app')

@section('title', 'GroinVision — Laporan Hasil Deteksi Kerusakan')

@section('content')
@php
    // Data fallback agar halaman langsung bisa dipreview sebelum disambungkan ke Controller/DB
    $summary = $summary ?? [
        'total_groin' => 32,
        'wilayah' => 7,
        'segmen' => 120,
        'total_temuan' => 38,
        'kritis' => 9,
        'sedang' => 16,
        'ringan' => 13,
        'terselesaikan' => 12,
        'ikb' => 78.2,
        'akurasi_ai' => 94.6,
    ];

    $reports = array_values($reports ?? [
        [
            'id' => 'GR-CONG-01',
            'lokasi' => 'Pantai Congot, DIY',
            'pantai' => 'Pantai Congot',
            'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=320&q=70',
            'box_label' => 'Pergeseran Tetrapod (95%)',
            'box_color' => '#dc2626',
            'jenis' => 'Pergeseran Unit Tetrapod (Segment Tengah)',
            'kategori' => 'Pergeseran Tetrapod',
            'keparahan' => 'Kritis / Berat',
            'keparahan_key' => 'kritis',
            'skor' => '95.4%',
            'tanggal' => '14 Des 2026, 10:24 WIB',
            'status' => 'Perlu Tindakan Segera',
            'status_key' => 'segera',
            'strategi' => 'Rehabilitasi Darurat & Penguatan Inti',
            'timeline' => 'Segera (1–14 Hari Kerja)',
            'rekomendasi' => 'Pemasangan ulang tetrapod 5-7 ton & penguatan dasar rip-rap pada segmen 35m-50m.',
            'rekomendasi_steps' => [
                'Pemasangan ulang tetrapod 5-7 ton pada segmen 35m-50m.',
                'Penguatan dasar rip-rap dan pemasangan geotekstil di kaki struktur.',
            ],
        ],
        [
            'id' => 'GR-SAN-03',
            'lokasi' => 'Pantai Sanur, Bali',
            'pantai' => 'Pantai Sanur',
            'image' => 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=320&q=70',
            'box_label' => 'Retak Beton (91%)',
            'box_color' => '#ea580c',
            'jenis' => 'Retak Struktur & Spalling Beton',
            'kategori' => 'Retak Beton / Spalling',
            'keparahan' => 'Sedang',
            'keparahan_key' => 'sedang',
            'skor' => '91.8%',
            'tanggal' => '12 Des 2026, 14:15 WIB',
            'status' => 'Dalam Evaluasi',
            'status_key' => 'evaluasi',
            'strategi' => 'Perbaikan Lokal & Stabilisasi Segmen',
            'timeline' => 'Jangka Pendek (2–4 Minggu)',
            'rekomendasi' => 'Injeksi epoxy grouting pada celah retak dan pelapisan pelindung korosi.',
            'rekomendasi_steps' => [
                'Injeksi epoxy grouting pada celah retak struktur.',
                'Pelapisan pelindung korosi menggunakan mortar tahan sulfat.',
            ],
        ],
        [
            'id' => 'GR-KUT-02',
            'lokasi' => 'Pantai Kuta, Bali',
            'pantai' => 'Pantai Kuta',
            'image' => 'https://images.unsplash.com/photo-1505118380757-91f5f5632de0?auto=format&fit=crop&w=320&q=70',
            'box_label' => 'Erosi Dasar (88%)',
            'box_color' => '#d97706',
            'jenis' => 'Erosi Dasar / Gerusan (Scour)',
            'kategori' => 'Erosi Dasar / Scour',
            'keparahan' => 'Sedang',
            'keparahan_key' => 'sedang',
            'skor' => '88.5%',
            'tanggal' => '11 Des 2026, 09:30 WIB',
            'status' => 'Pemantauan Rutin',
            'status_key' => 'pantau',
            'strategi' => 'Perbaikan Lokal & Stabilisasi Segmen',
            'timeline' => 'Jangka Pendek (2–4 Minggu)',
            'rekomendasi' => 'Penambahan batu pelindung toe protection dan evaluasi batimetri berkala.',
            'rekomendasi_steps' => [
                'Penambahan batu pelindung toe protection pada area gerusan.',
                'Evaluasi batimetri berkala di ujung struktur groin.',
            ],
        ],
        [
            'id' => 'GR-GLA-01',
            'lokasi' => 'Pantai Glagah, DIY',
            'pantai' => 'Pantai Glagah',
            'image' => 'https://images.unsplash.com/photo-1473116763249-2faaef81ccda?auto=format&fit=crop&w=320&q=70',
            'box_label' => 'Amblas / Deformasi (93%)',
            'box_color' => '#dc2626',
            'jenis' => 'Amblas & Deformasi Struktur',
            'kategori' => 'Amblas & Deformasi',
            'keparahan' => 'Kritis / Berat',
            'keparahan_key' => 'kritis',
            'skor' => '93.2%',
            'tanggal' => '09 Des 2026, 16:05 WIB',
            'status' => 'Perlu Tindakan Segera',
            'status_key' => 'segera',
            'strategi' => 'Rehabilitasi Darurat & Penguatan Inti',
            'timeline' => 'Segera (1–14 Hari Kerja)',
            'rekomendasi' => 'Stabilisasi fondasi inti dan rekonstruksi puncak struktur groin.',
            'rekomendasi_steps' => [
                'Stabilisasi fondasi inti dan pengisian ulang underlayer.',
                'Rekonstruksi elevasi puncak struktur groin.',
            ],
        ],
        [
            'id' => 'GR-CONG-02',
            'lokasi' => 'Pantai Congot, DIY',
            'pantai' => 'Pantai Congot',
            'image' => 'https://images.unsplash.com/photo-1468413253725-0d5181091126?auto=format&fit=crop&w=320&q=70',
            'box_label' => 'Retak Ringan (89%)',
            'box_color' => '#16a34a',
            'jenis' => 'Retak Ringan Permukaan',
            'kategori' => 'Retak Beton / Spalling',
            'keparahan' => 'Ringan',
            'keparahan_key' => 'ringan',
            'skor' => '89.1%',
            'tanggal' => '08 Des 2026, 11:20 WIB',
            'status' => 'Aman / Terkendali',
            'status_key' => 'aman',
            'strategi' => 'Pemeliharaan Rutin & Monitoring',
            'timeline' => 'Inspeksi Berkala (3–6 Bulan)',
            'rekomendasi' => 'Penambalan mortar permukaan pada jadwal pemeliharaan rutin.',
            'rekomendasi_steps' => [
                'Penambalan mortar permukaan pada jadwal pemeliharaan rutin.',
                'Dokumentasi visual berkala pasca-gelombang pasang.',
            ],
        ],
    ]);

    $criticalFinding = $criticalFinding ?? (collect($reports)->firstWhere('keparahan_key', 'kritis') ?? ($reports[0] ?? null));

    $damageChart = $damageChart ?? [
        'labels' => ['Pergeseran Tetrapod', 'Retak Beton / Spalling', 'Erosi Dasar / Scour', 'Amblas & Deformasi', 'Patah Struktur'],
        'values' => [32, 26, 22, 14, 6],
    ];
    $damageColors = ['#1e6091', '#168aad', '#00b4d8', '#f59e0b', '#7c3aed'];

    $locationChart = $locationChart ?? [
        'labels' => ['Pantai Congot', 'Pantai Sanur', 'Pantai Glagah', 'Pantai Kuta', 'Pantai Parangtritis', 'Pantai Trisik'],
        'kritis' => [4, 3, 3, 2, 2, 1],
        'sedang' => [4, 4, 3, 3, 2, 1],
        'ringan' => [3, 2, 2, 1, 1, 2],
    ];

    $uniqueLocations = collect($reports)->pluck('pantai')->filter()->unique()->values();
@endphp

<!-- Leaflet CSS untuk Peta Interaktif -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    :root {
        --gv-bg: #f4f7fa;
        --gv-card: #ffffff;
        --gv-border: #e2e8f0;
        --gv-text: #0f172a;
        --gv-muted: #64748b;
        --gv-primary: #1479b8;
        --gv-primary-hover: #0f6296;
        --gv-danger-bg: #fee2e2;
        --gv-danger-text: #b91c1c;
        --gv-warn-bg: #ffedd5;
        --gv-warn-text: #c2410c;
        --gv-yellow-bg: #fef9c3;
        --gv-yellow-text: #a16207;
        --gv-success-bg: #dcfce7;
        --gv-success-text: #15803d;
        --gv-radius: 12px;
        --gv-shadow: 0 1px 3px rgba(15, 23, 42, 0.06), 0 1px 2px rgba(15, 23, 42, 0.04);
    }

    .gv-report-page {
        background-color: var(--gv-bg);
        color: var(--gv-text);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        min-height: calc(100vh - 64px);
        padding: 24px 28px 48px;
    }

    .gv-container {
        max-width: 1440px;
        margin: 0 auto;
    }

    /* Breadcrumb & Header */
    .gv-breadcrumb {
        font-size: 13px;
        color: var(--gv-muted);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .gv-breadcrumb a {
        color: var(--gv-primary);
        text-decoration: none;
        font-weight: 500;
    }
    .gv-breadcrumb a:hover { text-decoration: underline; }

    .gv-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 22px;
    }
    .gv-title {
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 4px 0;
        color: #0b192c;
        letter-spacing: -0.02em;
    }
    .gv-subtitle {
        font-size: 13.5px;
        color: var(--gv-muted);
        margin: 0;
    }

    .gv-header-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    /* Buttons */
    .gv-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 14px;
        border-radius: 8px;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all 0.15s ease;
        text-decoration: none;
        white-space: nowrap;
    }
    .gv-btn-primary {
        background: var(--gv-primary);
        color: #ffffff;
    }
    .gv-btn-primary:hover { background: var(--gv-primary-hover); }
    .gv-btn-outline {
        background: #ffffff;
        color: #1e293b;
        border-color: #cbd5e1;
    }
    .gv-btn-outline:hover { background: #f8fafc; border-color: #94a3b8; }
    .gv-btn-sm {
        padding: 5px 10px;
        font-size: 12px;
        border-radius: 6px;
        font-weight: 500;
    }

    /* Layout Utama: Kiri (Main) & Kanan (Sidebar) */
    .gv-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 20px;
        align-items: start;
    }

    .gv-card {
        background: var(--gv-card);
        border: 1px solid var(--gv-border);
        border-radius: var(--gv-radius);
        box-shadow: var(--gv-shadow);
        padding: 18px 20px;
    }

    .gv-main-col {
        display: flex;
        flex-direction: column;
        gap: 18px;
        min-width: 0;
    }

    .gv-side-col {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    /* 4 KPI Cards */
    .gv-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }
    .gv-kpi-card {
        background: var(--gv-card);
        border: 1px solid var(--gv-border);
        border-radius: var(--gv-radius);
        box-shadow: var(--gv-shadow);
        padding: 16px 18px;
    }
    .gv-kpi-label {
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .gv-kpi-value {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
        margin-bottom: 6px;
    }
    .gv-kpi-meta {
        font-size: 11.5px;
        color: var(--gv-muted);
    }

    /* Filter Bar */
    .gv-filter-card {
        padding: 16px 20px 0 20px;
    }
    .gv-filter-controls {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 14px;
    }
    .gv-search-wrap {
        position: relative;
        flex: 1 1 240px;
    }
    .gv-search-wrap svg {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }
    .gv-input, .gv-select {
        height: 36px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 12.5px;
        color: #1e293b;
        background: #ffffff;
        padding: 0 12px;
        outline: none;
        transition: border-color 0.15s;
    }
    .gv-input {
        width: 100%;
        padding-left: 34px;
        box-sizing: border-box;
    }
    .gv-input:focus, .gv-select:focus {
        border-color: var(--gv-primary);
    }

    .gv-tabs {
        display: flex;
        gap: 20px;
        overflow-x: auto;
        border-top: 1px solid #f1f5f9;
        padding-top: 2px;
    }
    .gv-tab {
        background: none;
        border: none;
        border-bottom: 2.5px solid transparent;
        padding: 10px 2px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--gv-muted);
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.15s;
    }
    .gv-tab:hover { color: var(--gv-text); }
    .gv-tab.active {
        color: var(--gv-primary);
        border-bottom-color: var(--gv-primary);
    }

    /* Charts Row */
    .gv-charts-grid {
        display: grid;
        grid-template-columns: 1fr 1.35fr;
        gap: 16px;
    }
    .gv-card-title {
        font-size: 14.5px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 14px 0;
    }
    .gv-donut-wrap {
        display: flex;
        align-items: center;
        gap: 18px;
    }
    .gv-donut-canvas {
        width: 145px;
        height: 145px;
        flex-shrink: 0;
    }
    .gv-legend-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
        font-size: 12px;
        color: #334155;
    }
    .gv-legend-list li {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .gv-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* Table */
    .gv-table-card {
        padding: 18px 0 14px 0;
    }
    .gv-table-card .gv-card-title {
        padding: 0 20px;
    }
    .gv-table-responsive {
        overflow-x: auto;
    }
    .gv-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
    }
    .gv-table thead th {
        text-align: left;
        padding: 11px 14px;
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
        font-size: 12px;
        border-top: 1px solid var(--gv-border);
        border-bottom: 1px solid var(--gv-border);
        white-space: nowrap;
    }
    .gv-table thead th:first-child,
    .gv-table tbody td:first-child { padding-left: 20px; }
    .gv-table thead th:last-child,
    .gv-table tbody td:last-child { padding-right: 20px; }

    .gv-table tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        color: #1e293b;
    }
    .gv-table tbody tr:hover { background: #f8fafc; }

    .gv-groin-id {
        font-weight: 700;
        color: #0f172a;
        display: block;
    }
    .gv-groin-loc {
        font-size: 11.5px;
        color: var(--gv-muted);
    }

    .gv-thumb-box {
        position: relative;
        width: 82px;
        height: 46px;
        border-radius: 6px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        background: #0f172a;
    }
    .gv-thumb-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .gv-thumb-tag {
        position: absolute;
        top: 3px;
        left: 3px;
        right: 3px;
        font-size: 8px;
        font-weight: 700;
        color: #fff;
        padding: 1px 4px;
        border-radius: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Badges */
    .gv-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }
    .gv-badge-kritis, .gv-badge-segera { background: var(--gv-danger-bg); color: var(--gv-danger-text); }
    .gv-badge-sedang, .gv-badge-evaluasi { background: var(--gv-warn-bg); color: var(--gv-warn-text); }
    .gv-badge-ringan, .gv-badge-pantau { background: var(--gv-yellow-bg); color: var(--gv-yellow-text); }
    .gv-badge-aman { background: var(--gv-success-bg); color: var(--gv-success-text); }

    .gv-score-val { font-weight: 700; display: block; color: #0f172a; }
    .gv-score-sub { font-size: 11px; color: var(--gv-muted); }

    .gv-actions-cell {
        display: flex;
        gap: 6px;
        white-space: nowrap;
    }

    /* Pagination */
    .gv-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 14px 20px 0;
        font-size: 12.5px;
        color: var(--gv-muted);
    }
    .gv-page-btns {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .gv-page-btn {
        min-width: 28px;
        height: 28px;
        padding: 0 8px;
        border-radius: 6px;
        border: 1px solid transparent;
        background: transparent;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .gv-page-btn.active {
        background: #e0f2fe;
        color: var(--gv-primary);
    }
    .gv-page-btn:hover:not(.active) { background: #f1f5f9; }

    /* Sidebar: Critical Finding */
    .gv-critical-img-wrap {
        position: relative;
        width: 100%;
        height: 175px;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 12px;
        background: #1e293b;
    }
    .gv-critical-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .gv-ai-bbox {
        position: absolute;
        border: 2px solid #f97316;
        border-radius: 4px;
        background: radial-gradient(circle, rgba(239,68,68,0.45) 0%, rgba(250,204,21,0.22) 55%, transparent 75%);
        box-shadow: 0 0 12px rgba(239, 68, 68, 0.5);
    }
    .gv-critical-meta {
        font-size: 12.5px;
        line-height: 1.55;
        color: #334155;
        margin-bottom: 14px;
    }
    .gv-critical-meta p { margin: 0 0 6px 0; }
    .gv-critical-meta strong { color: #0f172a; }
    .gv-text-danger { color: #b91c1c; font-weight: 700; }

    .gv-side-btns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    .gv-side-btns .gv-btn { justify-content: center; font-size: 12.5px; padding: 8px 10px; }

    /* Sidebar: Map */
    #gv-groin-map {
        width: 100%;
        height: 170px;
        border-radius: 10px;
        border: 1px solid var(--gv-border);
        margin-bottom: 10px;
        z-index: 1;
    }
    .gv-map-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 11.5px;
        color: #475569;
    }
    .gv-map-legend {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    .gv-map-legend span {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .gv-link-arrow {
        color: var(--gv-primary);
        font-weight: 600;
        text-decoration: none;
    }
    .gv-link-arrow:hover { text-decoration: underline; }

    /* Sidebar: Quick Export */
    .gv-export-subtitle {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin: -6px 0 10px 0;
    }
    .gv-export-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    .gv-export-item {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 8px 10px;
        background: #f8fafc;
        border: 1px solid var(--gv-border);
        border-radius: 8px;
        font-size: 11.5px;
        font-weight: 600;
        color: #1e293b;
        cursor: pointer;
        text-align: left;
        transition: all 0.15s;
    }
    .gv-export-item:hover {
        background: #eff6ff;
        border-color: #93c5fd;
        color: var(--gv-primary);
    }

    /* Modal Detail AI */
    .gv-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .gv-modal-backdrop.open { display: flex; }
    .gv-modal {
        background: #fff;
        border-radius: 14px;
        max-width: 580px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        padding: 22px 24px;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.25);
    }
    .gv-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }
    .gv-modal-close {
        background: none;
        border: none;
        font-size: 22px;
        cursor: pointer;
        color: var(--gv-muted);
    }

    /* Responsif Tablet & Mobile */
    @media (max-width: 1200px) {
        .gv-layout { grid-template-columns: 1fr; }
        .gv-side-col {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
        }
    }
    @media (max-width: 900px) {
        .gv-kpi-grid { grid-template-columns: repeat(2, 1fr); }
        .gv-charts-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 560px) {
        .gv-report-page { padding: 16px; }
        .gv-kpi-grid { grid-template-columns: 1fr; }
        .gv-donut-wrap { flex-direction: column; align-items: flex-start; }
    }

    /* Sembunyikan template dokumen cetak saat dilihat di layar */
    .gv-print-sheet {
        display: none;
    }

    /* Desain Khusus PDF A4 */
    @page {
        size: A4 portrait;
        margin: 12mm 14mm;
    }

    @media print {
        /* Sembunyikan navbar, footer, dashboard, dan modal agar tidak menimpa isi PDF */
        header, nav, footer, .navbar, .site-header, .app-header, .topbar, .gv-report-page, .gv-modal-backdrop {
            display: none !important;
        }

        html, body {
            background: #ffffff !important;
            color: #0f172a !important;
            margin: 0 !important;
            padding: 0 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        }

        .gv-print-sheet {
            display: block !important;
            width: 100%;
            font-size: 11px;
            line-height: 1.5;
            color: #0f172a;
        }

        /* Kop Laporan */
        .gvp-kop {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2.5px solid #0a233f;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .gvp-brand {
            font-size: 18px;
            font-weight: 800;
            color: #0a233f;
            letter-spacing: -0.02em;
            margin: 0 0 2px;
        }
        .gvp-brand span { color: #0284c7; }
        .gvp-doc-title {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }
        .gvp-doc-sub {
            font-size: 10px;
            color: #64748b;
            margin: 2px 0 0;
        }
        .gvp-meta-box {
            text-align: right;
            font-size: 10px;
            color: #334155;
        }
        .gvp-meta-box div { margin-bottom: 2px; }

        /* Ringkasan KPI 4 Kolom */
        .gvp-section-title {
            font-size: 11.5px;
            font-weight: 700;
            color: #0a233f;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-left: 3.5px solid #0284c7;
            padding-left: 8px;
            margin: 14px 0 8px;
        }
        .gvp-kpi-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 12px;
        }
        .gvp-kpi-box {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 8px 10px;
            background: #f8fafc;
        }
        .gvp-kpi-lbl { font-size: 9.5px; color: #475569; font-weight: 600; }
        .gvp-kpi-val { font-size: 15px; font-weight: 800; color: #0f172a; margin: 2px 0; }
        .gvp-kpi-sub { font-size: 9px; color: #64748b; }

        /* Kartu Detail Temuan (Anti Terpotong Antar Halaman) */
        .gvp-item-card {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 10px;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .gvp-item-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }
        .gvp-item-id { font-size: 12px; font-weight: 800; color: #0a233f; }
        .gvp-item-grid {
            display: grid;
            grid-template-columns: 165px 1fr;
            gap: 12px;
            align-items: start;
        }
        .gvp-item-img {
            width: 165px;
            height: 110px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
        }
        .gvp-info-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5px;
            margin-bottom: 6px;
        }
        .gvp-info-table td {
            padding: 2px 4px;
            vertical-align: top;
        }
        .gvp-info-table td:first-child {
            width: 118px;
            color: #475569;
            font-weight: 600;
        }
        .gvp-rec-box {
            margin-top: 6px;
            padding: 7px 10px;
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 6px;
            font-size: 10px;
        }
        .gvp-rec-box ol {
            margin: 4px 0 0;
            padding-left: 16px;
        }
        .gvp-rec-box li { margin-bottom: 2px; }

        .gvp-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 9.5px;
            font-weight: 700;
        }
        .gvp-badge-kritis { background: #fee2e2; color: #b91c1c; }
        .gvp-badge-sedang { background: #ffedd5; color: #c2410c; }
        .gvp-badge-ringan { background: #dcfce7; color: #15803d; }

        /* Blok Tanda Tangan */
        .gvp-sign-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 22px;
            page-break-inside: avoid;
            break-inside: avoid;
            text-align: center;
            font-size: 10.5px;
        }
        .gvp-sign-space { height: 52px; }
        .gvp-sign-line {
            border-top: 1px solid #334155;
            width: 75%;
            margin: 0 auto 3px;
        }
    }
</style>

<div class="gv-report-page">
    <div class="gv-container">
        <!-- Breadcrumb -->
        <nav class="gv-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Beranda</a>
            <span>/</span>
            <a href="{{ url('/report') }}">Laporan Inspeksi</a>
            <span>/</span>
            <span>Hasil Deteksi</span>
        </nav>

        <!-- Header -->
        <div class="gv-header">
            <div>
                <h1 class="gv-title">Laporan Hasil Deteksi Kerusakan Groin Pantai</h1>
                <p class="gv-subtitle">Ringkasan analisis AI, riwayat inspeksi berkala, dan status penanganan struktur pelindung pantai.</p>
            </div>
            <div class="gv-header-actions">
                <button type="button" class="gv-btn gv-btn-primary" onclick="printAllReports()">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg>
                    Unduh PDF Laporan
                </button>
                <button type="button" class="gv-btn gv-btn-outline" onclick="exportTableToCSV()">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Ekspor Data (.xlsx / .csv)
                </button>
                <select class="gv-select" id="gvDateRange" style="height:37px; font-weight:500;">
                    <option value="dec">Tanggal: 1 Des - 15 Des 2026</option>
                    <option value="nov">Tanggal: 1 Nov - 30 Nov 2026</option>
                    <option value="q4">Tanggal: Kuartal IV 2026</option>
                </select>
                <a href="{{ url('/scanner') }}" class="gv-btn gv-btn-primary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Buat Laporan Baru
                </a>
            </div>
        </div>

        <!-- Main Grid -->
        <div class="gv-layout">
            <!-- KOLOM KIRI -->
            <div class="gv-main-col">
                <!-- 4 KPI Cards -->
                <div class="gv-kpi-grid">
                    <div class="gv-kpi-card">
                        <div class="gv-kpi-label">Total Groin Diperiksa</div>
                        <div class="gv-kpi-value">{{ $summary['total_groin'] }} Struktur</div>
                        <div class="gv-kpi-meta">{{ $summary['wilayah'] }} Wilayah Pantai &middot; {{ $summary['segmen'] }} Segmen</div>
                    </div>
                    <div class="gv-kpi-card">
                        <div class="gv-kpi-label">Titik Kerusakan Terdeteksi</div>
                        <div class="gv-kpi-value">{{ $summary['total_temuan'] }} Temuan</div>
                        <div class="gv-kpi-meta">{{ $summary['kritis'] }} Kritis &middot; {{ $summary['sedang'] }} Sedang &middot; {{ $summary['ringan'] }} Ringan</div>
                    </div>
                    <div class="gv-kpi-card">
                        <div class="gv-kpi-label">Indeks Kondisi Struktur (IKB)</div>
                        <div class="gv-kpi-value">{{ $summary['ikb'] }}%</div>
                        <div class="gv-kpi-meta">Kondisi: Cukup (Fair) &middot; Tren Stabil</div>
                    </div>
                    <div class="gv-kpi-card">
                        <div class="gv-kpi-label">Tingkat Akurasi AI</div>
                        <div class="gv-kpi-value">{{ $summary['akurasi_ai'] }}%</div>
                        <div class="gv-kpi-meta">Model YOLOv11s &middot; Drone &amp; Kamera</div>
                    </div>
                </div>

                <!-- Filter & Search -->
                <div class="gv-card gv-filter-card">
                    <div class="gv-filter-controls">
                        <div class="gv-search-wrap">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input type="text" id="gvSearchInput" class="gv-input" placeholder="Cari ID Groin, lokasi pantai, atau tipe kerusakan...">
                        </div>
                        <select id="gvFilterLokasi" class="gv-select">
                            <option value="">Semua Lokasi Pantai</option>
                            @foreach ($uniqueLocations as $pantai)
                                <option value="{{ $pantai }}">{{ $pantai }}</option>
                            @endforeach
                        </select>
                        <select id="gvFilterKeparahan" class="gv-select">
                            <option value="">Tingkat Keparahan: Semua</option>
                            <option value="kritis">Kritis / Berat</option>
                            <option value="sedang">Sedang</option>
                            <option value="ringan">Ringan</option>
                        </select>
                        <select id="gvFilterJenis" class="gv-select">
                            <option value="">Jenis Kerusakan: Semua</option>
                            <option value="Pergeseran Tetrapod">Pergeseran Tetrapod</option>
                            <option value="Retak Beton / Spalling">Retak Beton / Spalling</option>
                            <option value="Erosi Dasar / Scour">Erosi Dasar / Scour</option>
                            <option value="Amblas & Deformasi">Amblas &amp; Deformasi</option>
                            <option value="Patah Struktur">Patah Struktur</option>
                        </select>
                        <select id="gvFilterStatus" class="gv-select">
                            <option value="">Status Validasi: Semua</option>
                            <option value="segera">Perlu Tindakan Segera</option>
                            <option value="evaluasi">Dalam Evaluasi</option>
                            <option value="pantau">Pemantauan Rutin</option>
                            <option value="aman">Aman / Terkendali</option>
                        </select>
                    </div>

                    <div class="gv-tabs" id="gvSeverityTabs">
                        <button type="button" class="gv-tab active" data-tab="all">Semua Laporan ({{ $summary['total_temuan'] }})</button>
                        <button type="button" class="gv-tab" data-tab="kritis">Kritis / Berat ({{ $summary['kritis'] }})</button>
                        <button type="button" class="gv-tab" data-tab="sedang">Sedang ({{ $summary['sedang'] }})</button>
                        <button type="button" class="gv-tab" data-tab="ringan">Ringan ({{ $summary['ringan'] }})</button>
                        <button type="button" class="gv-tab" data-tab="aman">Terselesaikan ({{ $summary['terselesaikan'] }})</button>
                    </div>
                </div>

                <!-- 2 Charts Row -->
                <div class="gv-charts-grid">
                    <!-- Donut Chart -->
                    <div class="gv-card">
                        <h2 class="gv-card-title">Tipe Kerusakan Terdeteksi</h2>
                        <div class="gv-donut-wrap">
                            <div class="gv-donut-canvas">
                                <canvas id="gvDamageTypeChart"></canvas>
                            </div>
                            <ul class="gv-legend-list">
                                @foreach ($damageChart['labels'] as $idx => $label)
                                    <li>
                                        <span class="gv-dot" style="background:{{ $damageColors[$idx % count($damageColors)] }}"></span>
                                        {{ $label }} ({{ $damageChart['values'][$idx] ?? 0 }}%)
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Stacked Bar Chart -->
                    <div class="gv-card">
                        <h2 class="gv-card-title">Distribusi Kerusakan per Lokasi Pantai</h2>
                        <div style="height: 165px;">
                            <canvas id="gvLocationBarChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Tabel Daftar Laporan -->
                <div class="gv-card gv-table-card">
                    <h2 class="gv-card-title">Daftar Laporan Deteksi Kerusakan</h2>
                    <div class="gv-table-responsive">
                        <table class="gv-table" id="gvReportTable">
                            <thead>
                                <tr>
                                    <th>ID Groin &amp; Lokasi</th>
                                    <th>Citra Deteksi AI</th>
                                    <th>Jenis Kerusakan</th>
                                    <th>Tingkat Keparahan</th>
                                    <th>Skor AI</th>
                                    <th>Tanggal Inspeksi</th>
                                    <th>Status Tindakan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="gvReportTableBody">
                                @forelse ($reports as $item)
                                    <tr
                                        data-lokasi="{{ $item['pantai'] }}"
                                        data-keparahan="{{ $item['keparahan_key'] }}"
                                        data-kategori="{{ $item['kategori'] }}"
                                        data-status="{{ $item['status_key'] }}"
                                        data-search="{{ strtolower($item['id'].' '.$item['lokasi'].' '.$item['jenis']) }}"
                                    >
                                        <td>
                                            <span class="gv-groin-id">{{ $item['id'] }}</span>
                                            <span class="gv-groin-loc">{{ $item['lokasi'] }}</span>
                                        </td>
                                        <td>
                                            <div class="gv-thumb-box">
                                                <img src="{{ $item['image'] }}" alt="Citra {{ $item['id'] }}">
                                                <span class="gv-thumb-tag" style="background: {{ $item['box_color'] }}cc">{{ $item['box_label'] }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $item['jenis'] }}</td>
                                        <td>
                                            <span class="gv-badge gv-badge-{{ $item['keparahan_key'] }}">
                                                {{ $item['keparahan'] }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="gv-score-val">{{ $item['skor'] }}</span>
                                            <span class="gv-score-sub">Confidence</span>
                                        </td>
                                        <td style="white-space:nowrap;">{{ $item['tanggal'] }}</td>
                                        <td>
                                            <span class="gv-badge gv-badge-{{ $item['status_key'] }}">
                                                {{ $item['status'] }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="gv-actions-cell">
                                                <button
                                                    type="button"
                                                    class="gv-btn gv-btn-outline gv-btn-sm"
                                                    onclick="openDetailModalByIndex({{ $loop->index }})"
                                                >Detail</button>
                                                <button
                                                    type="button"
                                                    class="gv-btn gv-btn-outline gv-btn-sm"
                                                    onclick="printSingleReportByIndex({{ $loop->index }})"
                                                >Unduh PDF</button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" style="text-align:center; padding: 28px; color: #64748b;">
                                            Belum ada data laporan deteksi kerusakan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="gv-pagination">
                        <div id="gvTableCount">Menampilkan 1-{{ count($reports) }} dari {{ $summary['total_temuan'] }} laporan</div>
                        <div class="gv-page-btns">
                            <button type="button" class="gv-page-btn">&lsaquo;</button>
                            <button type="button" class="gv-page-btn active">1</button>
                            <button type="button" class="gv-page-btn">2</button>
                            <button type="button" class="gv-page-btn">3</button>
                            <span style="padding:0 4px;">...</span>
                            <button type="button" class="gv-page-btn">8</button>
                            <button type="button" class="gv-page-btn">Next &rsaquo;</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN (SIDEBAR) -->
            <aside class="gv-side-col">
                <!-- Temuan Kritis Terbaru -->
                @if ($criticalFinding)
                <div class="gv-card">
                    <h2 class="gv-card-title">Temuan Prioritas Terbaru</h2>
                    <div class="gv-critical-img-wrap">
                        <img src="{{ $criticalFinding['image'] }}" alt="Temuan {{ $criticalFinding['id'] }}">
                        <div class="gv-ai-bbox" style="top:34%; left:46%; width:26%; height:36%;"></div>
                        <div class="gv-ai-bbox" style="top:48%; left:54%; width:22%; height:28%; border-color:#38bdf8;"></div>
                    </div>
                    <div class="gv-critical-meta">
                        <p><strong>ID: {{ $criticalFinding['id'] }}</strong> &middot; {{ $criticalFinding['pantai'] }}</p>
                        <p><strong>Tingkat:</strong> <span class="gv-text-danger">{{ strtoupper($criticalFinding['keparahan']) }}</span></p>
                        <p><strong>Detail:</strong> {{ $criticalFinding['jenis'] }}</p>
                        <p><strong>Rekomendasi:</strong> {{ \Illuminate\Support\Str::limit($criticalFinding['rekomendasi'] ?? '-', 140) }}</p>
                    </div>
                    <div class="gv-side-btns">
                        <button type="button" class="gv-btn gv-btn-primary" onclick="openCriticalDetailModal()">Tinjau Detail AI</button>
                        <button type="button" class="gv-btn gv-btn-outline" onclick="printSingleReport(criticalFindingItem)">Cetak PDF Ini</button>
                    </div>
                </div>
                @endif

                <!-- Peta Sebaran Groin -->
                <div class="gv-card">
                    <h2 class="gv-card-title">Peta Sebaran Groin &amp; Lokasi Kerusakan</h2>
                    <div id="gv-groin-map"></div>
                    <div class="gv-map-footer">
                        <div class="gv-map-legend">
                            <span><i class="gv-dot" style="background:#ef4444"></i> {{ $summary['kritis'] }} Kritis</span>
                            <span><i class="gv-dot" style="background:#f59e0b"></i> {{ $summary['sedang'] }} Sedang</span>
                            <span><i class="gv-dot" style="background:#22c55e"></i> {{ $summary['terselesaikan'] }} Aman</span>
                        </div>
                        <a href="#gv-groin-map" class="gv-link-arrow">Buka Peta Interaktif &rarr;</a>
                    </div>
                </div>

                <!-- Quick Export -->
                <div class="gv-card gv-export-card">
                    <h2 class="gv-card-title">Quick Export</h2>
                    <div class="gv-export-subtitle">Format Laporan Resmi:</div>
                    <div class="gv-export-grid">
                        <button type="button" class="gv-export-item" onclick="printAllReports()">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            PDF (BBWS/PUPR)
                        </button>
                        <button type="button" class="gv-export-item" onclick="printAllReports()">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="7" y1="8" x2="17" y2="8"/><line x1="7" y1="12" x2="13" y2="12"/></svg>
                            Ringkasan Eksekutif
                        </button>
                        <button type="button" class="gv-export-item" onclick="exportTableToCSV()">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M4 10h16"/><path d="M10 4v16"/></svg>
                            CSV
                        </button>
                        <button type="button" class="gv-export-item" onclick="alert('Mengunduh arsip ZIP lampiran foto deteksi AI...')">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            Lampiran Foto
                        </button>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

<!-- Modal Detail AI -->
<div class="gv-modal-backdrop" id="gvDetailModal" onclick="if(event.target === this) closeDetailModal()">
    <div class="gv-modal">
        <div class="gv-modal-header">
            <h3 id="modalTitle" style="margin:0; font-size:17px;">Detail Deteksi AI</h3>
            <button type="button" class="gv-modal-close" onclick="closeDetailModal()">&times;</button>
        </div>
        <img id="modalImage" src="" alt="Citra AI" style="width:100%; height:200px; object-fit:cover; border-radius:10px; margin-bottom:14px;">
        <div style="font-size:13px; line-height:1.65; color:#334155;">
            <p style="margin:0 0 6px;"><strong>Lokasi:</strong> <span id="modalLokasi"></span></p>
            <p style="margin:0 0 6px;"><strong>Jenis Kerusakan:</strong> <span id="modalJenis"></span></p>
            <p style="margin:0 0 6px;"><strong>Tingkat Keparahan:</strong> <span id="modalKeparahan"></span> &middot; <strong>Skor AI:</strong> <span id="modalSkor"></span></p>
            <p style="margin:0 0 6px;"><strong>Waktu Inspeksi:</strong> <span id="modalTanggal"></span></p>
            <p style="margin:0 0 6px;"><strong>Strategi &amp; Target Tanggap:</strong> <span id="modalStrategi">-</span></p>
            <div style="margin:0 0 14px;">
                <strong>Rekomendasi Penanganan:</strong>
                <ol id="modalRekomendasiList" style="margin:6px 0 0; padding-left:18px; line-height:1.6;"></ol>
            </div>
        </div>
        <div style="display:flex; justify-content:flex-end; gap:8px;">
            <button type="button" class="gv-btn gv-btn-outline" onclick="closeDetailModal()">Tutup</button>
            <button type="button" class="gv-btn gv-btn-primary" onclick="printSingleReport(activeModalItem)">Cetak Laporan Ini</button>
        </div>
    </div>
</div>

<!-- Template Khusus Dokumen PDF A4 (Hanya tampil saat dicetak / simpan PDF) -->
<div id="gvPrintSheet" class="gv-print-sheet">
    <div class="gvp-kop">
        <div>
            <p class="gvp-brand">Groin<span>Vision</span></p>
            <h1 class="gvp-doc-title" id="gvpDocTitle">LAPORAN HASIL INSPEKSI KERUSAKAN GROIN PANTAI</h1>
            <p class="gvp-doc-sub">Sistem Deteksi Kerusakan Struktur Pelindung Pantai Berbasis AI (YOLOv11s)</p>
        </div>
        <div class="gvp-meta-box">
            <div><strong>No. Dokumen:</strong> <span id="gvpDocNumber">GV/RPT/{{ now()->format('Y/m/d') }}</span></div>
            <div><strong>Tanggal Cetak:</strong> {{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</div>
            <div><strong>Status Laporan:</strong> Resmi / Inspeksi Lapangan</div>
        </div>
    </div>

    <!-- Ringkasan Eksekutif -->
    <div id="gvpSummarySection">
        <div class="gvp-section-title">I. Ringkasan Eksekutif Kondisi Struktur</div>
        <div class="gvp-kpi-row">
            <div class="gvp-kpi-box">
                <div class="gvp-kpi-lbl">Total Groin Diperiksa</div>
                <div class="gvp-kpi-val">{{ $summary['total_groin'] }} Struktur</div>
                <div class="gvp-kpi-sub">{{ $summary['wilayah'] }} Wilayah &middot; {{ $summary['segmen'] }} Segmen</div>
            </div>
            <div class="gvp-kpi-box">
                <div class="gvp-kpi-lbl">Titik Kerusakan Terdeteksi</div>
                <div class="gvp-kpi-val">{{ $summary['total_temuan'] }} Temuan</div>
                <div class="gvp-kpi-sub">{{ $summary['kritis'] }} Kritis &middot; {{ $summary['sedang'] }} Sedang &middot; {{ $summary['ringan'] }} Ringan</div>
            </div>
            <div class="gvp-kpi-box">
                <div class="gvp-kpi-lbl">Indeks Kondisi Struktur (IKB)</div>
                <div class="gvp-kpi-val">{{ $summary['ikb'] }}%</div>
                <div class="gvp-kpi-sub">Evaluasi Berbasis AI</div>
            </div>
            <div class="gvp-kpi-box">
                <div class="gvp-kpi-lbl">Rata-Rata Confidence AI</div>
                <div class="gvp-kpi-val">{{ $summary['akurasi_ai'] }}%</div>
                <div class="gvp-kpi-sub">Model YOLOv11s</div>
            </div>
        </div>
    </div>

    <!-- Daftar Temuan & Rekomendasi Penanganan -->
    <div class="gvp-section-title" id="gvpFindingsHeading">II. Rincian Temuan Deteksi &amp; Rekomendasi Penanganan</div>
    <div id="gvpFindingsContainer"></div>

    <!-- Blok Pengesahan -->
    <div class="gvp-sign-grid">
        <div>
            <div>Mengetahui,</div>
            <div><strong>Penanggung Jawab Teknis / BBWS</strong></div>
            <div class="gvp-sign-space"></div>
            <div class="gvp-sign-line"></div>
            <div>NIP. ........................................</div>
        </div>
        <div>
            <div>{{ now()->timezone('Asia/Jakarta')->format('d F Y') }}</div>
            <div><strong>Inspektur Lapangan GroinVision</strong></div>
            <div class="gvp-sign-space"></div>
            <div class="gvp-sign-line"></div>
            <div>Nama &amp; Tanda Tangan</div>
        </div>
    </div>
</div>

<!-- CDN Chart.js & Leaflet.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
const allReportItems = @json($reports);
const criticalFindingItem = @json($criticalFinding);
const damageChartData = @json($damageChart);
const locationChartData = @json($locationChart);
let activeModalItem = null;

function gvEscapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

document.addEventListener('DOMContentLoaded', function () {
    // 1. Donut Chart: Tipe Kerusakan Terdeteksi
    const donutCtx = document.getElementById('gvDamageTypeChart');
    if (donutCtx) {
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: damageChartData.labels || [],
                datasets: [{
                    data: damageChartData.values || [],
                    backgroundColor: ['#1e6091', '#168aad', '#00b4d8', '#f59e0b', '#7c3aed'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '56%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

    // 2. Horizontal Stacked Bar Chart: Distribusi Kerusakan per Lokasi
    const barCtx = document.getElementById('gvLocationBarChart');
    if (barCtx) {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: locationChartData.labels || [],
                datasets: [
                    { label: 'Kritis', data: locationChartData.kritis || [], backgroundColor: '#ef4444', borderRadius: 2 },
                    { label: 'Sedang', data: locationChartData.sedang || [], backgroundColor: '#f59e0b', borderRadius: 2 },
                    { label: 'Ringan', data: locationChartData.ringan || [], backgroundColor: '#fde047', borderRadius: 2 },
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { stacked: true, display: false, grid: { display: false } },
                    y: {
                        stacked: true,
                        grid: { display: false },
                        ticks: { font: { size: 11 }, color: '#475569' }
                    }
                }
            }
        });
    }

    // 3. Peta Sebaran Groin (Leaflet Satelit)
    const mapEl = document.getElementById('gv-groin-map');
    if (mapEl && typeof L !== 'undefined') {
        const map = L.map('gv-groin-map', { zoomControl: false, attributionControl: false })
            .setView([-7.912, 110.055], 12);

        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 18
        }).addTo(map);

        const pins = [
            { coords: [-7.904, 110.032], color: '#ef4444', label: 'GR-CONG-01 (Kritis)' },
            { coords: [-7.910, 110.048], color: '#ef4444', label: 'GR-GLA-01 (Kritis)' },
            { coords: [-7.915, 110.062], color: '#f59e0b', label: 'GR-CONG-04 (Sedang)' },
            { coords: [-7.919, 110.078], color: '#f59e0b', label: 'GR-GLA-02 (Sedang)' },
            { coords: [-7.923, 110.092], color: '#22c55e', label: 'GR-CONG-02 (Aman)' }
        ];

        pins.forEach(p => {
            L.circleMarker(p.coords, {
                radius: 7,
                fillColor: p.color,
                color: '#ffffff',
                weight: 2,
                fillOpacity: 0.95
            }).addTo(map).bindPopup(`<strong>${p.label}</strong>`);
        });
    }

    // 4. Filter, Search, dan Tab Interaktif
    const searchInput = document.getElementById('gvSearchInput');
    const filterLokasi = document.getElementById('gvFilterLokasi');
    const filterKeparahan = document.getElementById('gvFilterKeparahan');
    const filterJenis = document.getElementById('gvFilterJenis');
    const filterStatus = document.getElementById('gvFilterStatus');
    const tabBtns = document.querySelectorAll('#gvSeverityTabs .gv-tab');
    const rows = document.querySelectorAll('#gvReportTableBody tr[data-search]');
    const countLabel = document.getElementById('gvTableCount');
    let activeTab = 'all';

    function applyFilters() {
        const q = searchInput.value.trim().toLowerCase();
        const lok = filterLokasi.value;
        const kep = filterKeparahan.value;
        const jen = filterJenis.value;
        const stat = filterStatus.value;
        let visibleCount = 0;

        rows.forEach(row => {
            const matchSearch = !q || row.dataset.search.includes(q);
            const matchLok = !lok || row.dataset.lokasi === lok;
            const matchKep = !kep || row.dataset.keparahan === kep;
            const matchJen = !jen || row.dataset.kategori === jen;
            const matchStat = !stat || row.dataset.status === stat;
            const matchTab = activeTab === 'all'
                || (activeTab === 'aman' ? row.dataset.status === 'aman' : row.dataset.keparahan === activeTab);

            const show = matchSearch && matchLok && matchKep && matchJen && matchStat && matchTab;
            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        countLabel.textContent = `Menampilkan ${visibleCount} dari {{ $summary['total_temuan'] }} laporan`;
    }

    [searchInput, filterLokasi, filterKeparahan, filterJenis, filterStatus].forEach(el => {
        el.addEventListener('input', applyFilters);
        el.addEventListener('change', applyFilters);
    });

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            tabBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeTab = btn.dataset.tab;
            applyFilters();
        });
    });
});

// Modal Detail AI
function openDetailModalByIndex(index) {
    if (allReportItems[index]) {
        openDetailModal(allReportItems[index]);
    }
}

function openCriticalDetailModal() {
    if (criticalFindingItem) {
        openDetailModal(criticalFindingItem);
    }
}

function openDetailModal(item) {
    if (!item) return;
    activeModalItem = item;
    document.getElementById('modalTitle').textContent = `Detail AI — ${item.id}`;
    document.getElementById('modalImage').src = item.image;
    document.getElementById('modalLokasi').textContent = item.lokasi;
    document.getElementById('modalJenis').textContent = item.jenis;
    document.getElementById('modalKeparahan').textContent = item.keparahan;
    document.getElementById('modalSkor').textContent = item.skor;
    document.getElementById('modalTanggal').textContent = item.tanggal;

    const strategiEl = document.getElementById('modalStrategi');
    if (strategiEl) {
        strategiEl.textContent = item.strategi
            ? `${item.strategi} (${item.timeline || '-'})`
            : 'Penanganan Standar Struktur Groin';
    }

    const listEl = document.getElementById('modalRekomendasiList');
    if (listEl) {
        const steps = Array.isArray(item.rekomendasi_steps) && item.rekomendasi_steps.length
            ? item.rekomendasi_steps
            : [item.rekomendasi || 'Lakukan verifikasi lapangan lanjutan.'];
        listEl.innerHTML = steps.map(step => `<li>${gvEscapeHtml(step)}</li>`).join('');
    }

    document.getElementById('gvDetailModal').classList.add('open');
}

function closeDetailModal() {
    document.getElementById('gvDetailModal').classList.remove('open');
}

// Template Builder & Cetak PDF A4
function buildPrintCardHtml(item) {
    const steps = Array.isArray(item.rekomendasi_steps) && item.rekomendasi_steps.length
        ? item.rekomendasi_steps
        : [item.rekomendasi || 'Lakukan verifikasi lapangan lanjutan.'];

    const badgeCls = item.keparahan_key === 'kritis'
        ? 'gvp-badge-kritis'
        : (item.keparahan_key === 'sedang' ? 'gvp-badge-sedang' : 'gvp-badge-ringan');

    const strategiText = item.strategi
        ? `${item.strategi} (${item.timeline || '-'})`
        : 'Penanganan Standar Struktur Groin';

    return `
        <div class="gvp-item-card">
            <div class="gvp-item-head">
                <span class="gvp-item-id">${gvEscapeHtml(item.id)} — ${gvEscapeHtml(item.lokasi)}</span>
                <span class="gvp-badge ${badgeCls}">${gvEscapeHtml(item.keparahan)} · ${gvEscapeHtml(item.status)}</span>
            </div>
            <div class="gvp-item-grid">
                <img class="gvp-item-img" src="${gvEscapeHtml(item.image)}" alt="Citra ${gvEscapeHtml(item.id)}">
                <div>
                    <table class="gvp-info-table">
                        <tr><td>Jenis Kerusakan</td><td>: ${gvEscapeHtml(item.jenis)}</td></tr>
                        <tr><td>Skor Keyakinan AI</td><td>: <strong>${gvEscapeHtml(item.skor)}</strong></td></tr>
                        <tr><td>Waktu Inspeksi</td><td>: ${gvEscapeHtml(item.tanggal)}</td></tr>
                        <tr><td>Strategi &amp; Tanggap</td><td>: <strong>${gvEscapeHtml(strategiText)}</strong></td></tr>
                    </table>
                    <div class="gvp-rec-box">
                        <strong>Rekomendasi Penanganan Teknis:</strong>
                        <ol>${steps.map(s => `<li>${gvEscapeHtml(s)}</li>`).join('')}</ol>
                    </div>
                </div>
            </div>
        </div>
    `;
}

function printAllReports() {
    document.getElementById('gvpDocTitle').textContent = 'LAPORAN HASIL INSPEKSI KERUSAKAN GROIN PANTAI';
    document.getElementById('gvpDocNumber').textContent = 'GV/RPT/REKAP-{{ now()->format("Ymd") }}';
    document.getElementById('gvpSummarySection').style.display = 'block';
    document.getElementById('gvpFindingsHeading').textContent = 'II. Rincian Temuan Deteksi & Rekomendasi Penanganan';
    document.getElementById('gvpFindingsContainer').innerHTML = allReportItems.map(buildPrintCardHtml).join('');
    window.print();
}

function printSingleReportByIndex(index) {
    if (allReportItems[index]) {
        printSingleReport(allReportItems[index]);
    }
}

function printSingleReport(item) {
    if (!item) return;
    document.getElementById('gvpDocTitle').textContent = `LAPORAN DETAIL INSPEKSI — ${item.id}`;
    document.getElementById('gvpDocNumber').textContent = `GV/RPT/${item.id}`;
    document.getElementById('gvpSummarySection').style.display = 'none';
    document.getElementById('gvpFindingsHeading').textContent = 'I. Hasil Deteksi Visual & Rekomendasi Penanganan';
    document.getElementById('gvpFindingsContainer').innerHTML = buildPrintCardHtml(item);
    window.print();
}

// Ekspor CSV langsung dari tabel
function exportTableToCSV() {
    const rows = document.querySelectorAll('#gvReportTable tr');
    const csv = [];
    rows.forEach(row => {
        if (row.style.display === 'none') return;
        const cols = row.querySelectorAll('th, td');
        const rowData = [];
        cols.forEach((col, index) => {
            if (index === 1 || index === 7) return;
            rowData.push('"' + col.innerText.replace(/\s+/g, ' ').trim().replace(/"/g, '""') + '"');
        });
        if (rowData.length) csv.push(rowData.join(','));
    });

    const blob = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'laporan-groinvision.csv';
    a.click();
    URL.revokeObjectURL(url);
}
</script>
@endsection