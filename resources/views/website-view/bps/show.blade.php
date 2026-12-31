@extends('website-view.layout.layout')
@section('title', trim(strip_tags($response['var'][0]['label'] ?? ($bps->judul ?? 'Statistik Dasar'))))
@section('main')
    <style>
        /* =========================================================
               BREADCRUMB & BASE
               ========================================================= */
        .breadcrumbs {
            padding: 14px 0 !important;
            min-height: auto !important;
            background: #ffffff;
            border-bottom: 1px solid #eef2f6;
        }

        .breadcrumbs h2 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--jdac-navy, #071952);
            margin-bottom: 0 !important;
        }

        .breadcrumbs ol {
            font-size: 12.5px;
            margin-bottom: 0 !important;
            flex-wrap: wrap;
        }

        .sdd-page-wrapper {
            background:
                radial-gradient(circle at 92% 4%, rgba(26, 66, 169, 0.045) 0%, transparent 38%),
                radial-gradient(circle at 8% 18%, rgba(245, 158, 11, 0.04) 0%, transparent 32%),
                var(--jdac-bg-soft, #f6f8fc);
            padding: 32px 0 72px;
            min-height: 70vh;
        }

        /* =========================================================
               MASTHEAD / HERO RINGKASAN STATISTIK DASAR
               ========================================================= */
        .sdd-masthead {
            position: relative;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 22px;
            padding: 30px 32px;
            margin-bottom: 24px;
            overflow: hidden;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 12px 32px -18px rgba(7, 25, 82, 0.14);
        }

        .sdd-masthead::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #071952 0%, #1a42a9 62%, #f59e0b 100%);
        }

        .sdd-masthead::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 240px;
            height: 100%;
            background-image: radial-gradient(rgba(26, 66, 169, 0.07) 1px, transparent 1px);
            background-size: 16px 16px;
            mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.6), transparent);
            -webkit-mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.6), transparent);
            pointer-events: none;
        }

        .sdd-masthead-inner {
            position: relative;
            z-index: 1;
        }

        .sdd-badges-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .sdd-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.25px;
            color: var(--jdac-blue, #1a42a9);
        }

        .sdd-eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: var(--jdac-gold, #f59e0b);
        }

        .sdd-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 11px;
            border-radius: 50px;
            font-variant-numeric: tabular-nums;
            text-transform: none !important;
        }

        .sdd-pill-gold {
            background: #fef3c7;
            color: #92400e;
        }

        .sdd-pill-blue {
            background: #eef4ff;
            color: var(--jdac-blue, #1a42a9);
        }

        .sdd-pill-teal {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .sdd-title {
            font-size: clamp(1.38rem, 2.3vw, 1.88rem);
            font-weight: 800;
            line-height: 1.32;
            letter-spacing: -0.02em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 14px;
            text-wrap: balance;
        }

        .sdd-note-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 3px solid var(--jdac-blue, #1a42a9);
            border-radius: 0 12px 12px 0;
            padding: 14px 16px;
            font-size: 14px;
            line-height: 1.72;
            color: #334155;
            margin-bottom: 16px;
            overflow-wrap: break-word;
        }

        .sdd-note-box p:last-child {
            margin-bottom: 0;
        }

        .sdd-source-line {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            color: #475569;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 7px 13px;
        }

        /* Panel Kanan: Produsen Data BPS & Tombol Aksi */
        .sdd-publisher-panel {
            background: linear-gradient(180deg, #f8fafc 0%, #eef4ff 100%);
            border: 1px solid #dbe6ff;
            border-radius: 18px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .sdd-opd-head {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .sdd-logo-box {
            width: 66px;
            height: 66px;
            border-radius: 14px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(7, 25, 82, 0.06);
        }

        .sdd-logo-box img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }

        .sdd-logo-fallback {
            font-size: 1.75rem;
            color: #d97706;
        }

        .sdd-opd-label {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            margin-bottom: 2px;
        }

        .sdd-opd-name {
            font-size: 13.5px;
            font-weight: 800;
            line-height: 1.35;
            color: var(--jdac-navy, #071952);
            text-decoration: none;
            display: block;
        }

        .sdd-opd-name:hover {
            color: var(--jdac-blue, #1a42a9);
        }

        .sdd-opd-sub {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 2px;
        }

        .sdd-metrics-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .sdd-metric-tile {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px;
            text-align: center;
        }

        .sdd-metric-tile i {
            font-size: 14px;
            color: var(--jdac-blue, #1a42a9);
            display: block;
            margin-bottom: 3px;
        }

        .sdd-metric-val {
            font-size: 12.5px;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            line-height: 1.25;
            font-variant-numeric: tabular-nums;
            word-break: break-word;
        }

        .sdd-metric-lbl {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
        }

        .sdd-action-stack {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .btn-sdd-download {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 11px 16px;
            font-size: 13.5px;
            font-weight: 700;
            text-transform: none !important;
            box-shadow: 0 8px 18px -8px rgba(26, 66, 169, 0.5);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .btn-sdd-download:hover,
        .btn-sdd-download:focus {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 12px 22px -8px rgba(26, 66, 169, 0.6);
        }

        .sdd-download-menu {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 6px;
            box-shadow: 0 14px 30px -10px rgba(7, 25, 82, 0.2);
            width: 100%;
        }

        .sdd-download-menu .dropdown-item {
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sdd-download-menu .dropdown-item:hover {
            background: var(--jdac-blue-light, #eef4ff);
            color: var(--jdac-navy, #071952);
        }

        .sdd-secondary-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .btn-sdd-outline {
            flex: 1 1 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #ffffff;
            color: var(--jdac-navy, #071952);
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 8px 12px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            text-transform: none !important;
            transition: all 0.18s ease;
        }

        .btn-sdd-outline:hover {
            border-color: var(--jdac-blue, #1a42a9);
            color: var(--jdac-blue, #1a42a9);
            background: #f8fafc;
        }

        .btn-sdd-pdf {
            flex: 1 1 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 8px 12px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            text-transform: none !important;
            transition: all 0.18s ease;
        }

        .btn-sdd-pdf:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        /* =========================================================
               WORKSPACE CARD & TOOLBAR TABEL
               ========================================================= */
        .sdd-workspace-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 22px;
            overflow: hidden;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 12px 32px -18px rgba(7, 25, 82, 0.14);
        }

        .sdd-workspace-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .sdd-nav-pills .nav-link {
            border: 1px solid transparent;
            border-radius: 12px;
            padding: 9px 18px;
            font-size: 13.5px;
            font-weight: 700;
            color: #475569;
            background: transparent;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-transform: none !important;
        }

        .sdd-nav-pills .nav-link.active {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            box-shadow: 0 6px 14px -6px rgba(26, 66, 169, 0.45);
        }

        .sdd-workspace-body {
            padding: 24px 28px;
        }

        .sdd-table-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .sdd-pane-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .sdd-pane-title::before {
            content: "";
            width: 4px;
            height: 20px;
            border-radius: 4px;
            background: var(--jdac-gold, #f59e0b);
            display: inline-block;
        }

        .sdd-toolbar-controls {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .sdd-row-search {
            position: relative;
            min-width: 220px;
        }

        .sdd-row-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
            pointer-events: none;
        }

        .sdd-row-search input {
            width: 100%;
            padding: 6px 12px 6px 34px;
            font-size: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            color: var(--jdac-navy, #071952);
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .sdd-row-search input:focus {
            outline: none;
            border-color: var(--jdac-blue, #1a42a9);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(26, 66, 169, 0.1);
        }

        .sdd-year-switcher {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: #475569;
        }

        .sdd-year-switcher select {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--jdac-navy, #071952);
            border-radius: 10px;
            border-color: #cbd5e1;
            padding: 6px 28px 6px 12px;
            background-color: #f8fafc;
            cursor: pointer;
            appearance: auto;
        }

        /* =========================================================
               TABEL DINAMIS BPS (Multi-Header + Sticky Kolom Pertama)
               ========================================================= */
        .sdd-table-scroll {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            background: #ffffff;
        }

        #table-1 {
            width: 100%;
            margin-bottom: 0 !important;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13px;
        }

        #table-1 thead {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
        }

        #table-1 thead th {
            background: transparent !important;
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 700;
            padding: 11px 14px;
            border-right: 1px solid rgba(255, 255, 255, 0.18);
            border-bottom: 1px solid rgba(255, 255, 255, 0.18);
            vertical-align: middle;
            text-align: center;
            line-height: 1.35;
        }

        #table-1 thead th:last-child {
            border-right: none;
        }

        #table-1 tbody td {
            padding: 10px 14px;
            color: #1e293b;
            border-right: 1px solid #eef2f6;
            border-bottom: 1px solid #eef2f6;
            vertical-align: middle;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        #table-1 tbody td:last-child {
            border-right: none;
        }

        #table-1 tbody tr:last-child td {
            border-bottom: none;
        }

        #table-1 tbody tr:nth-child(even) td {
            background: #f8fafc;
        }

        #table-1 tbody tr:hover td {
            background: #eef4ff;
        }

        /* Sticky kolom pertama (Wilayah / Kategori) saat di-scroll horizontal */
        #table-1 th.sticky-col-head {
            position: sticky;
            left: 0;
            z-index: 3;
            background: #071952 !important;
            text-align: left;
            min-width: 210px;
            box-shadow: 2px 0 6px -2px rgba(7, 25, 82, 0.25);
        }

        #table-1 tbody td.sticky-col-cell {
            position: sticky;
            left: 0;
            z-index: 2;
            background: #ffffff;
            font-weight: 600;
            color: var(--jdac-navy, #071952);
            white-space: normal;
            min-width: 210px;
            max-width: 300px;
            box-shadow: 2px 0 6px -3px rgba(15, 23, 42, 0.12);
        }

        #table-1 tbody tr:nth-child(even) td.sticky-col-cell {
            background: #f8fafc;
        }

        #table-1 tbody tr:hover td.sticky-col-cell {
            background: #eef4ff;
        }

        .sdd-table-footer-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 14px;
            font-size: 12.5px;
            color: #64748b;
            font-variant-numeric: tabular-nums;
        }

        /* =========================================================
               TABEL STATIS BPS
               ========================================================= */
        .bps-static-table-wrapper {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            background: #ffffff;
        }

        .bps-static-table-wrapper table {
            width: 100% !important;
            border-collapse: collapse;
            font-size: 13px;
            margin-bottom: 0 !important;
        }

        .bps-static-table-wrapper table th,
        .bps-static-table-wrapper table td {
            border: 1px solid #e2e8f0 !important;
            padding: 9px 12px !important;
            vertical-align: middle;
            font-variant-numeric: tabular-nums;
        }

        .bps-static-table-wrapper table thead th {
            background: #071952 !important;
            color: #ffffff !important;
            text-align: center;
            font-weight: 700;
            font-size: 12.5px;
            border-color: rgba(255, 255, 255, 0.18) !important;
        }

        .bps-static-table-wrapper table tbody tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .bps-static-table-wrapper table tbody tr:hover td {
            background-color: #eef4ff;
        }

        .sdd-empty-table {
            text-align: center;
            padding: 48px 20px;
            color: #64748b;
        }

        /* =========================================================
               RESPONSIVE TABLET & MOBILE
               ========================================================= */
        @media (max-width: 767.98px) {
            .sdd-page-wrapper {
                padding: 20px 0 48px;
            }

            .sdd-masthead {
                padding: 22px 18px;
                border-radius: 18px;
            }

            .sdd-masthead::after {
                display: none;
            }

            .sdd-workspace-header {
                padding: 12px 16px;
            }

            .sdd-workspace-body {
                padding: 18px 16px;
            }

            .sdd-toolbar-controls {
                width: 100%;
                justify-content: space-between;
            }

            .sdd-row-search {
                flex: 1 1 100%;
                min-width: 0;
            }

            #table-1 th.sticky-col-head,
            #table-1 tbody td.sticky-col-cell {
                position: static;
                box-shadow: none;
                min-width: 150px;
            }
        }
    </style>

    @php
        $isStatic = !empty($isStaticTable) && !empty($staticData['table']);
        $rawTitle = $response['var'][0]['label'] ?? ($bps->judul ?? '-');
        $rawNote = trim((string) ($response['var'][0]['note'] ?? ''));
        $createdLabel = optional($bps->created_at ?? null)->format('d M Y') ?? '-';
        $subKategoriLabel = $bps->sub_kategori ?? 'Provinsi Jambi';
        $kategoriLabel = $bps->kategori ?? null;
        $tahunLabel = $tahun_data ?? date('Y');

        $idvariabel = $response['var'][0]['val'] ?? '';
        $vervar = $response['vervar'] ?? [];
        $turvar = $response['turvar'] ?? [];
        $tahunList = $response['tahun'] ?? [];
        $turtahunList = $response['turtahun'] ?? [];
        $datacontent = $response['datacontent'] ?? [];

        $jumlahbaris = count($vervar);
        $jumlahkarakteristik = count($turvar);
        $jumlahtahun = count($tahunList);
        $jumlahturtahun = count($turtahunList);
        $hasDynamicData =
            !$isStatic && $jumlahbaris > 0 && $jumlahkarakteristik > 0 && $jumlahtahun > 0 && $jumlahturtahun > 0;
    @endphp

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h2>Detail Statistik Dasar</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('web-datadasar.index') }}">Statistik Dasar</a></li>
                        <li>Badan Pusat Statistik</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="sdd-page-wrapper">
            <div class="container">
                <!-- Masthead: Ringkasan Tabel BPS & Panel Aksi -->
                <div class="sdd-masthead">
                    <div class="sdd-masthead-inner">
                        <div class="row g-4 align-items-start">
                            <!-- Kolom Kiri: Identitas & Catatan Variabel -->
                            <div class="col-lg-8">
                                <div class="sdd-badges-row">
                                    <span class="sdd-eyebrow">Statistik Dasar • BPS</span>
                                    @if ($isStatic)
                                        <span class="sdd-pill sdd-pill-teal">
                                            <i class="bi bi-table"></i> Tabel Statistik BPS
                                        </span>
                                    @else
                                        <span class="sdd-pill sdd-pill-gold">
                                            <i class="bi bi-calendar3"></i> Data Series {{ $tahunLabel }}
                                        </span>
                                    @endif
                                    @if (!empty($kategoriLabel))
                                        <span class="sdd-pill sdd-pill-blue">{{ $kategoriLabel }}</span>
                                    @endif
                                </div>

                                <h1 class="sdd-title">{!! $rawTitle !!}</h1>

                                @if ($rawNote !== '')
                                    <div class="sdd-note-box">
                                        {!! $rawNote !!}
                                    </div>
                                @endif

                                <div class="sdd-source-line">
                                    <i class="bi bi-shield-check text-primary"></i>
                                    <span>
                                        <strong>Sumber Resmi:</strong> Badan Pusat Statistik (BPS) Provinsi Jambi
                                        @if (!empty($bps->sub_kategori))
                                            — {{ $bps->sub_kategori }}
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <!-- Kolom Kanan: Panel Produsen Data & Unduhan -->
                            <div class="col-lg-4">
                                <div class="sdd-publisher-panel">
                                    <div class="sdd-opd-head">
                                        <div class="sdd-logo-box">
                                            <img src="{{ asset('assets/img/logo_bps.png') }}"
                                                alt="Logo Badan Pusat Statistik"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                            <i class="bi bi-bar-chart-fill sdd-logo-fallback" style="display: none;"
                                                aria-hidden="true"></i>
                                        </div>
                                        <div>
                                            <div class="sdd-opd-label">Produsen Data</div>
                                            <a href="{{ route('web-datadasar.index') }}" class="sdd-opd-name">
                                                Badan Pusat Statistik
                                            </a>
                                            <div class="sdd-opd-sub">{{ $subKategoriLabel }}</div>
                                        </div>
                                    </div>

                                    <div class="sdd-metrics-grid">
                                        <div class="sdd-metric-tile">
                                            <i class="bi bi-calendar3"></i>
                                            <div class="sdd-metric-val">{{ $createdLabel }}</div>
                                            <div class="sdd-metric-lbl">Tercatat</div>
                                        </div>
                                        <div class="sdd-metric-tile">
                                            <i class="bi bi-layers"></i>
                                            <div class="sdd-metric-val">
                                                @if ($isStatic)
                                                    Tabel Statis
                                                @else
                                                    {{ number_format($jumlahbaris) }} Baris
                                                @endif
                                            </div>
                                            <div class="sdd-metric-lbl">Cakupan Data</div>
                                        </div>
                                    </div>

                                    <div class="sdd-action-stack">
                                        <div class="dropdown">
                                            <button type="button" class="btn-sdd-download dropdown-toggle"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-download"></i>
                                                Unduh Dataset
                                            </button>
                                            <ul class="dropdown-menu sdd-download-menu">
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('web-datadasar.download', ['id' => $id, 'tahun' => $tahunLabel]) }}">
                                                        <i class="bi bi-file-earmark-excel text-success fs-5"></i>
                                                        <span>Unduh Excel (.xlsx)</span>
                                                    </a>
                                                </li>
                                                @if ($isStatic && !empty($staticData['pdf']))
                                                    <li>
                                                        <a class="dropdown-item" href="{{ $staticData['pdf'] }}"
                                                            target="_blank" rel="noopener noreferrer">
                                                            <i class="bi bi-file-earmark-pdf text-danger fs-5"></i>
                                                            <span>Unduh PDF Asli BPS</span>
                                                        </a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>

                                        <div class="sdd-secondary-actions">
                                            @if ($isStatic && !empty($staticData['pdf']))
                                                <a href="{{ $staticData['pdf'] }}" target="_blank"
                                                    rel="noopener noreferrer" class="btn-sdd-pdf">
                                                    <i class="bi bi-file-earmark-pdf"></i> PDF BPS
                                                </a>
                                            @endif
                                            <button type="button" class="btn-sdd-outline" id="copyBpsLinkBtn">
                                                <i class="bi bi-link-45deg"></i> <span>Salin Tautan</span>
                                            </button>
                                            <a href="{{ route('web-datadasar.index') }}" class="btn-sdd-outline">
                                                <i class="bi bi-arrow-left"></i> Kembali
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Workspace Utama: Tabel Data Statistik Dasar -->
                <div class="sdd-workspace-card">
                    <div class="sdd-workspace-header">
                        <nav aria-label="Tampilan Data">
                            <div class="nav nav-pills sdd-nav-pills" id="nav-tab" role="tablist">
                                <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home"
                                    aria-selected="true">
                                    <i class="bi bi-table"></i>
                                    <span>Tabel Data</span>
                                </button>
                            </div>
                        </nav>

                        @if (!$isStatic && !empty($availableYears) && count($availableYears) > 1)
                            <form action="{{ url()->current() }}" method="get" class="sdd-year-switcher">
                                <label for="pilihTahunDetail" class="fw-bold mb-0">Tahun Data:</label>
                                <select name="tahun" id="pilihTahunDetail" class="form-select form-select-sm"
                                    onchange="this.form.submit()">
                                    @foreach ($availableYears as $yr)
                                        <option value="{{ $yr }}"
                                            {{ (string) $yr === (string) $tahunLabel ? 'selected' : '' }}>
                                            {{ $yr }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        @endif
                    </div>

                    <div class="sdd-workspace-body">
                        <div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-home" role="tabpanel"
                                aria-labelledby="nav-home-tab" tabindex="0">

                                @if ($isStatic)
                                    <div class="sdd-table-toolbar">
                                        <h2 class="sdd-pane-title">Tabel Statistik BPS</h2>
                                        @if (!empty($staticData['pdf']))
                                            <a href="{{ $staticData['pdf'] }}" target="_blank" rel="noopener noreferrer"
                                                class="btn-sdd-pdf" style="flex: 0 0 auto;">
                                                <i class="bi bi-file-earmark-pdf"></i> Unduh PDF Asli BPS
                                            </a>
                                        @endif
                                    </div>

                                    <div class="bps-static-table-wrapper">
                                        {!! html_entity_decode($staticData['table']) !!}
                                    </div>
                                @elseif ($hasDynamicData)
                                    <div class="sdd-table-toolbar">
                                        <div>
                                            <h2 class="sdd-pane-title">Tabel Data Series {{ $tahunLabel }}</h2>
                                        </div>

                                        <div class="sdd-toolbar-controls">
                                            <div class="sdd-row-search">
                                                <i class="bi bi-search"></i>
                                                <input type="search" id="bpsTableFilterInput"
                                                    placeholder="Saring wilayah atau baris..."
                                                    aria-label="Saring baris tabel" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="sdd-table-scroll">
                                        <table class="table" id="table-1">
                                            <thead>
                                                @if ($jumlahturtahun == 1 && $jumlahkarakteristik == 1)
                                                    <tr>
                                                        <th rowspan="2" class="sticky-col-head">
                                                            {{ $response['labelvervar'] ?? 'Wilayah / Kategori' }}
                                                        </th>
                                                        <th colspan="{{ $jumlahtahun }}">
                                                            {!! $response['var'][0]['label'] ?? '' !!}
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        @for ($i = 0; $i < $jumlahtahun; $i++)
                                                            <th>{{ $tahunList[$i]['label'] }}</th>
                                                        @endfor
                                                    </tr>
                                                @elseif ($jumlahturtahun > 1 && $jumlahkarakteristik == 1)
                                                    <tr>
                                                        <th rowspan="3" class="sticky-col-head">
                                                            {{ $response['labelvervar'] ?? 'Wilayah / Kategori' }}
                                                        </th>
                                                        <th colspan="{{ $jumlahtahun * $jumlahturtahun }}">
                                                            {!! $response['var'][0]['label'] ?? '' !!}
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        @for ($i = 0; $i < $jumlahtahun; $i++)
                                                            <th colspan="{{ $jumlahturtahun }}">
                                                                {{ $tahunList[$i]['label'] }}
                                                            </th>
                                                        @endfor
                                                    </tr>
                                                    <tr>
                                                        @for ($i = 0; $i < $jumlahtahun; $i++)
                                                            @for ($j = 0; $j < $jumlahturtahun; $j++)
                                                                <th>{{ $turtahunList[$j]['label'] }}</th>
                                                            @endfor
                                                        @endfor
                                                    </tr>
                                                @elseif ($jumlahturtahun == 1 && $jumlahkarakteristik > 1)
                                                    <tr>
                                                        <th rowspan="3" class="sticky-col-head">
                                                            {{ $response['labelvervar'] ?? 'Wilayah / Kategori' }}
                                                        </th>
                                                        <th colspan="{{ $jumlahkarakteristik * $jumlahtahun }}">
                                                            {!! $response['var'][0]['label'] ?? '' !!}
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        @for ($i = 0; $i < $jumlahkarakteristik; $i++)
                                                            <th colspan="{{ $jumlahtahun }}">
                                                                {{ $turvar[$i]['label'] }}
                                                            </th>
                                                        @endfor
                                                    </tr>
                                                    <tr>
                                                        @for ($i = 0; $i < $jumlahkarakteristik; $i++)
                                                            @for ($j = 0; $j < $jumlahtahun; $j++)
                                                                <th>{{ $tahunList[$j]['label'] }}</th>
                                                            @endfor
                                                        @endfor
                                                    </tr>
                                                @elseif ($jumlahturtahun > 1 && $jumlahkarakteristik > 1)
                                                    <tr>
                                                        <th rowspan="4" class="sticky-col-head">
                                                            {{ $response['labelvervar'] ?? 'Wilayah / Kategori' }}
                                                        </th>
                                                        <th
                                                            colspan="{{ $jumlahkarakteristik * $jumlahtahun * $jumlahturtahun }}">
                                                            {!! $response['var'][0]['label'] ?? '' !!}
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        @for ($i = 0; $i < $jumlahkarakteristik; $i++)
                                                            <th colspan="{{ $jumlahtahun * $jumlahturtahun }}">
                                                                {{ $turvar[$i]['label'] }}
                                                            </th>
                                                        @endfor
                                                    </tr>
                                                    <tr>
                                                        @for ($i = 0; $i < $jumlahkarakteristik; $i++)
                                                            @for ($j = 0; $j < $jumlahtahun; $j++)
                                                                <th colspan="{{ $jumlahturtahun }}">
                                                                    {{ $tahunList[$j]['label'] }}
                                                                </th>
                                                            @endfor
                                                        @endfor
                                                    </tr>
                                                    <tr>
                                                        @for ($i = 0; $i < $jumlahkarakteristik; $i++)
                                                            @for ($j = 0; $j < $jumlahtahun; $j++)
                                                                @for ($k = 0; $k < $jumlahturtahun; $k++)
                                                                    <th>{{ $turtahunList[$k]['label'] }}</th>
                                                                @endfor
                                                            @endfor
                                                        @endfor
                                                    </tr>
                                                @endif
                                            </thead>
                                            <tbody id="bpsTableBody">
                                                @for ($i = 0; $i < $jumlahbaris; $i++)
                                                    <tr>
                                                        <td class="sticky-col-cell">{!! $vervar[$i]['label'] !!}</td>
                                                        @for ($j = 0; $j < $jumlahkarakteristik; $j++)
                                                            @for ($k = 0; $k < $jumlahtahun; $k++)
                                                                @for ($l = 0; $l < $jumlahturtahun; $l++)
                                                                    @php
                                                                        $id_data =
                                                                            $vervar[$i]['val'] .
                                                                            $idvariabel .
                                                                            $turvar[$j]['val'] .
                                                                            $tahunList[$k]['val'] .
                                                                            $turtahunList[$l]['val'];
                                                                        $nilai = $datacontent[$id_data] ?? '-';
                                                                    @endphp
                                                                    <td class="text-end">
                                                                        {{ is_numeric($nilai) ? number_format((float) $nilai, fmod((float) $nilai, 1) !== 0.0 ? 2 : 0, ',', '.') : $nilai }}
                                                                    </td>
                                                                @endfor
                                                            @endfor
                                                        @endfor
                                                    </tr>
                                                @endfor
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="sdd-table-footer-bar">
                                        <span id="bpsRowCountInfo">
                                            Menampilkan <strong>{{ number_format($jumlahbaris) }}</strong> baris data
                                        </span>
                                        <span>
                                            <i class="bi bi-arrows-expand-vertical me-1"></i>
                                            Geser tabel ke samping jika kolom melebihi lebar layar
                                        </span>
                                    </div>
                                @else
                                    <div class="sdd-empty-table">
                                        <i class="bi bi-table fs-1 text-primary opacity-50 d-block mb-2"></i>
                                        <h6 class="fw-bold text-dark mb-1">Data tabel belum tersedia</h6>
                                        <p class="small mb-0">Tidak ada baris data statistik untuk periode yang dipilih.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main><!-- End #main -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Saring cepat baris tabel BPS (client-side)
            const filterInput = document.getElementById('bpsTableFilterInput');
            const tbody = document.getElementById('bpsTableBody');
            const countInfo = document.getElementById('bpsRowCountInfo');

            if (filterInput && tbody) {
                const rows = Array.from(tbody.querySelectorAll('tr'));
                const totalRows = rows.length;

                filterInput.addEventListener('input', function() {
                    const q = this.value.trim().toLowerCase();
                    let visible = 0;

                    rows.forEach(row => {
                        const firstCell = row.querySelector('td');
                        const text = (firstCell ? firstCell.textContent : row.textContent)
                            .toLowerCase();
                        const match = q === '' || text.includes(q);
                        row.style.display = match ? '' : 'none';
                        if (match) visible++;
                    });

                    if (countInfo) {
                        countInfo.innerHTML = q === '' ?
                            `Menampilkan <strong>${totalRows.toLocaleString('id-ID')}</strong> baris data` :
                            `Menampilkan <strong>${visible.toLocaleString('id-ID')}</strong> dari <strong>${totalRows.toLocaleString('id-ID')}</strong> baris data`;
                    }
                });
            }

            // 2. Salin tautan halaman (dengan fallback untuk HTTP lokal)
            const copyBtn = document.getElementById('copyBpsLinkBtn');
            if (copyBtn) {
                const showCopied = () => {
                    const span = copyBtn.querySelector('span');
                    const icon = copyBtn.querySelector('i');
                    if (span) span.textContent = 'Tersalin!';
                    if (icon) icon.className = 'bi bi-check2 text-success';
                    setTimeout(() => {
                        if (span) span.textContent = 'Salin Tautan';
                        if (icon) icon.className = 'bi bi-link-45deg';
                    }, 1800);
                };

                copyBtn.addEventListener('click', function() {
                    const url = window.location.href;
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(url).then(showCopied).catch(() => fallbackCopy(url));
                    } else {
                        fallbackCopy(url);
                    }
                });

                function fallbackCopy(text) {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.focus();
                    ta.select();
                    try {
                        document.execCommand('copy');
                        showCopied();
                    } catch (err) {}
                    document.body.removeChild(ta);
                }
            }
        });
    </script>
@endsection
