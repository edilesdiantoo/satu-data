@extends('website-view.layout.layout')
@section('title', 'Storyboard')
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
        }

        .sb-page-wrapper {
            background:
                radial-gradient(circle at 92% 4%, rgba(26, 66, 169, 0.045) 0%, transparent 38%),
                radial-gradient(circle at 8% 18%, rgba(245, 158, 11, 0.04) 0%, transparent 32%),
                var(--jdac-bg-soft, #f6f8fc);
            padding: 32px 0 72px;
            min-height: 70vh;
        }

        /* =========================================================
               EDITORIAL MASTHEAD & SEARCH
               ========================================================= */
        .sb-masthead {
            position: relative;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 22px;
            padding: 30px 32px;
            margin-bottom: 28px;
            overflow: hidden;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 12px 32px -18px rgba(7, 25, 82, 0.14);
        }

        .sb-masthead::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #071952 0%, #1a42a9 62%, #f59e0b 100%);
        }

        .sb-masthead::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 240px;
            height: 100%;
            background-image: radial-gradient(rgba(26, 66, 169, 0.09) 1px, transparent 1px);
            background-size: 16px 16px;
            mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.7), transparent);
            -webkit-mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.7), transparent);
            pointer-events: none;
        }

        .sb-masthead-inner {
            position: relative;
            z-index: 1;
        }

        .sb-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.3px;
            color: var(--jdac-blue, #1a42a9);
            margin-bottom: 10px;
        }

        .sb-eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: var(--jdac-gold, #f59e0b);
        }

        .sb-page-title {
            font-size: clamp(1.45rem, 2.4vw, 1.9rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 6px;
            line-height: 1.25;
        }

        .sb-count-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            color: var(--jdac-navy, #071952);
            background: #eef4ff;
            border: 1px solid #dbe6ff;
            padding: 4px 12px;
            border-radius: 50px;
            margin-left: 8px;
            vertical-align: middle;
            font-variant-numeric: tabular-nums;
        }

        .sb-page-subtitle {
            color: var(--jdac-muted, #475569);
            font-size: 14px;
            line-height: 1.6;
            max-width: 540px;
            margin-bottom: 0;
        }

        .sb-search-group {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 50px;
            padding: 5px 6px 5px 18px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .sb-search-group:focus-within {
            border-color: var(--jdac-blue, #1a42a9);
            box-shadow: 0 0 0 4px rgba(26, 66, 169, 0.1);
            background: #ffffff;
        }

        .sb-search-group input {
            border: none;
            background: transparent;
            box-shadow: none !important;
            font-size: 14px;
            color: var(--jdac-text, #0f172a);
            padding: 9px 10px;
        }

        .sb-search-group input::placeholder {
            color: #94a3b8;
        }

        .sb-search-btn {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 10px 24px;
            font-size: 13.5px;
            font-weight: 700;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .sb-search-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(26, 66, 169, 0.28);
            color: #ffffff;
        }

        /* Chip Filter Aktif */
        .active-filter-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            font-size: 12px;
        }

        .filter-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px 4px 12px;
            border-radius: 50px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: var(--jdac-navy, #071952);
            font-weight: 600;
            text-decoration: none;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .filter-chip:hover {
            border-color: #dc2626;
            background: #fef2f2;
            color: #991b1b;
        }

        .filter-chip-reset {
            color: #dc2626;
            font-weight: 700;
            text-decoration: none;
            padding: 4px 8px;
        }

        .filter-chip-reset:hover {
            text-decoration: underline;
            color: #991b1b;
        }

        /* =========================================================
               SIDEBAR FILTER SEKTOR (Sticky & Quick Search)
               ========================================================= */
        .filter-sidebar {
            position: sticky;
            top: 92px;
        }

        .filter-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 18px;
            overflow: hidden;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 10px 26px -18px rgba(7, 25, 82, 0.14);
        }

        .filter-card-header {
            background: #ffffff;
            border-bottom: 1px solid #eef2f6;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .filter-card-title {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }

        .filter-card-title i {
            color: var(--jdac-gold, #f59e0b);
        }

        .filter-mobile-toggle {
            width: 100%;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--jdac-navy, #071952);
            margin-bottom: 12px;
        }

        .filter-card-body {
            padding: 14px 14px 16px;
        }

        .sektor-quick-search {
            position: relative;
            margin-bottom: 10px;
        }

        .sektor-quick-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 12.5px;
            pointer-events: none;
        }

        .sektor-quick-search input {
            width: 100%;
            padding: 7px 12px 7px 32px;
            font-size: 12.5px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            color: var(--jdac-text, #0f172a);
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .sektor-quick-search input:focus {
            outline: none;
            border-color: var(--jdac-blue, #1a42a9);
            background: #ffffff;
        }

        .filter-sektor-list {
            display: flex;
            flex-direction: column;
            gap: 2px;
            max-height: 410px;
            overflow-y: auto;
            padding-right: 4px;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        .filter-sektor-list::-webkit-scrollbar {
            width: 5px;
        }

        .filter-sektor-list::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 10px;
        }

        .filter-sektor-item {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13px;
            color: #334155;
            border: 1px solid transparent;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
            margin: 0;
        }

        .filter-sektor-item:hover {
            background-color: #f1f5f9;
            color: var(--jdac-navy, #071952);
        }

        .filter-sektor-item.active {
            background: linear-gradient(90deg, #eef4ff 0%, #f5f8ff 100%);
            border-color: #cfe0ff;
            color: var(--jdac-blue, #1a42a9);
            font-weight: 700;
        }

        .filter-sektor-item input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .filter-sektor-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #cbd5e1;
            flex-shrink: 0;
            transition: background-color 0.15s ease, transform 0.15s ease;
        }

        .filter-sektor-item.active .filter-sektor-dot {
            background: var(--jdac-gold, #f59e0b);
            transform: scale(1.25);
        }

        .filter-sektor-name {
            flex: 1;
            line-height: 1.35;
        }

        .filter-sektor-check {
            font-size: 14px;
            color: var(--jdac-blue, #1a42a9);
            opacity: 0;
            transition: opacity 0.15s ease;
            flex-shrink: 0;
        }

        .filter-sektor-item.active .filter-sektor-check {
            opacity: 1;
        }

        .filter-empty-note {
            font-size: 12px;
            color: #94a3b8;
            text-align: center;
            padding: 16px 8px;
            display: none;
        }

        /* =========================================================
               TOOLBAR RINGKASAN & URUTKAN
               ========================================================= */
        .sb-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 14px;
            padding: 11px 16px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
        }

        .toolbar-info {
            font-size: 13px;
            color: #475569;
            font-variant-numeric: tabular-nums;
        }

        .toolbar-info strong {
            color: var(--jdac-navy, #071952);
        }

        .toolbar-controls {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .toolbar-select-wrap {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            color: #64748b;
        }

        .toolbar-select-wrap select {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--jdac-navy, #071952);
            border-radius: 10px;
            border-color: #cbd5e1;
            padding: 5px 28px 5px 10px;
            background-color: #f8fafc;
            cursor: pointer;
        }

        .toolbar-select-wrap select:focus {
            border-color: var(--jdac-blue, #1a42a9);
            box-shadow: 0 0 0 3px rgba(26, 66, 169, 0.1);
            background-color: #ffffff;
        }

        /* =========================================================
               KARTU STORYBOARD MODERN
               ========================================================= */
        .sb-card {
            position: relative;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 18px;
            overflow: hidden;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            text-decoration: none;
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 8px 22px -16px rgba(7, 25, 82, 0.14);
        }

        .sb-card::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #1a42a9, #f59e0b);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.28s ease;
        }

        .sb-card:hover {
            transform: translateY(-5px);
            border-color: #cbd5e1;
            box-shadow: 0 18px 34px -18px rgba(7, 25, 82, 0.22);
        }

        .sb-card:hover::after {
            transform: scaleX(1);
        }

        .sb-thumb-wrap {
            position: relative;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            background: linear-gradient(135deg, #eef4ff, #e2e8f0);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sb-thumb-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
            display: block;
        }

        .sb-card:hover .sb-thumb-wrap img {
            transform: scale(1.06);
        }

        .sb-thumb-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(7, 25, 82, 0.42) 0%, rgba(7, 25, 82, 0.04) 45%, transparent 100%);
            opacity: 0.7;
            transition: opacity 0.25s ease;
            pointer-events: none;
        }

        .sb-card:hover .sb-thumb-scrim {
            opacity: 1;
        }

        .sb-thumb-fallback {
            font-size: 2.6rem;
            color: var(--jdac-blue, #1a42a9);
            opacity: 0.55;
        }

        .sb-type-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 2;
            background: rgba(7, 25, 82, 0.82);
            backdrop-filter: blur(6px);
            color: var(--jdac-gold-bright, #fbbf24);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .sb-hover-cue {
            position: absolute;
            bottom: 12px;
            right: 12px;
            z-index: 2;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.94);
            color: var(--jdac-navy, #071952);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(7, 25, 82, 0.22);
            transform: translateY(6px);
            opacity: 0;
            transition: transform 0.22s ease, opacity 0.22s ease;
        }

        .sb-card:hover .sb-hover-cue {
            transform: translateY(0);
            opacity: 1;
        }

        .sb-card-body {
            padding: 16px 18px 16px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sb-sektor-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.2px;
            padding: 3px 10px;
            border-radius: 50px;
            background: #eef4ff;
            color: var(--jdac-blue, #1a42a9);
            margin-bottom: 10px;
        }

        .sb-sektor-badge::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--jdac-blue, #1a42a9);
        }

        .sb-card-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14.5px;
            font-weight: 700;
            line-height: 1.45;
            letter-spacing: -0.01em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 14px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-wrap: pretty;
        }

        .sb-card:hover .sb-card-title {
            color: var(--jdac-blue, #1a42a9);
        }

        .sb-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 11px;
            border-top: 1px solid #f1f5f9;
            font-size: 12px;
            font-variant-numeric: tabular-nums;
        }

        .sb-meta-text {
            color: #64748b;
            font-weight: 500;
        }

        .sb-more-link {
            font-weight: 700;
            color: var(--jdac-blue, #1a42a9);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .sb-more-link i {
            transition: transform 0.2s ease;
        }

        .sb-card:hover .sb-more-link {
            color: var(--jdac-navy, #071952);
        }

        .sb-card:hover .sb-more-link i {
            transform: translateX(3px);
        }

        /* =========================================================
               EMPTY STATE & PAGINATION (Selaras Halaman Artikel)
               ========================================================= */
        .empty-state-card {
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 20px;
            padding: 56px 24px;
            text-align: center;
        }

        .empty-state-icon {
            width: 68px;
            height: 68px;
            border-radius: 20px;
            background: var(--jdac-blue-light, #eef4ff);
            color: var(--jdac-blue, #1a42a9);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.9rem;
            margin-bottom: 16px;
        }

        .sb-pagination-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .sb-pagination-info {
            font-size: 13px;
            color: #64748b;
            font-variant-numeric: tabular-nums;
        }

        .sb-pagination-info strong {
            color: var(--jdac-navy, #071952);
        }

        .sb-pagination p.small.text-muted,
        .sb-pagination .d-none.d-sm-flex>div:first-child {
            display: none !important;
        }

        .sb-pagination nav,
        .sb-pagination .d-none.d-sm-flex {
            justify-content: flex-end !important;
            width: auto !important;
        }

        .sb-pagination .pagination {
            gap: 6px;
            margin-bottom: 0;
        }

        .sb-pagination .page-link {
            border-radius: 10px !important;
            border: 1px solid #e2e8f0;
            color: var(--jdac-navy, #071952);
            font-size: 13.5px;
            font-weight: 600;
            min-width: 38px;
            height: 38px;
            padding: 0 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            transition: all 0.15s ease;
        }

        .sb-pagination .page-link:hover {
            background: var(--jdac-blue-light, #eef4ff);
            border-color: #bfdbfe;
            color: var(--jdac-blue, #1a42a9);
        }

        .sb-pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            border-color: #071952;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(26, 66, 169, 0.25);
        }

        .sb-pagination .page-item.disabled .page-link {
            color: #94a3b8;
            background: #f8fafc;
            border-color: #e2e8f0;
        }

        /* =========================================================
               RESPONSIVE TABLET & MOBILE
               ========================================================= */
        @media (max-width: 991.98px) {
            .filter-sidebar {
                position: static;
            }

            .filter-sektor-list {
                max-height: 260px;
            }
        }

        @media (max-width: 575.98px) {
            .sb-page-wrapper {
                padding: 20px 0 48px;
            }

            .sb-masthead {
                padding: 22px 18px;
                border-radius: 18px;
                margin-bottom: 20px;
            }

            .sb-masthead::after {
                display: none;
            }

            .sb-count-pill {
                margin-left: 0;
                margin-top: 8px;
            }

            .sb-search-group {
                border-radius: 14px;
                padding: 8px;
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .sb-search-group .bi-search {
                display: none;
            }

            .sb-search-group input {
                padding: 6px 8px;
            }

            .sb-search-btn {
                width: 100%;
                justify-content: center;
                border-radius: 10px;
            }

            .sb-toolbar {
                padding: 12px;
            }

            .toolbar-controls {
                width: 100%;
                justify-content: space-between;
            }

            .sb-pagination-bar {
                flex-direction: column;
                justify-content: center;
                text-align: center;
                gap: 12px;
            }
        }
    </style>

    @php
        $sektorMap = collect($sektor ?? [])->pluck('nama_sektor', 'id');
        $selectedJudul = request('judul');
        $selectedSektor = request('sektor');
        $selectedUrut = request('urut', 'terbaru');
        $defaultRecord = method_exists($visualisasi, 'perPage') ? (int) $visualisasi->perPage() : 10;
        $selectedRecord = (int) request('record', $defaultRecord);
        $totalStoryboard = method_exists($visualisasi, 'total') ? $visualisasi->total() : $visualisasi->count();
        $hasActiveFilter = request()->filled('judul') || request()->filled('sektor');
    @endphp

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Storyboard</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li>Visualisasi</li>
                        <li>Storyboard</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="sb-page-wrapper">
            <div class="container">
                <form role="form" id="form_filter_storyboard" method="get" action="{{ route('web-storyboard.index') }}">
                    <!-- Editorial Masthead & Pencarian -->
                    <div class="sb-masthead">
                        <div class="sb-masthead-inner">
                            <div class="row g-4 align-items-center">
                                <div class="col-lg-6">
                                    <span class="sb-eyebrow">Visualisasi & Cerita Data</span>
                                    <h1 class="sb-page-title">
                                        Storyboard Statistik
                                        <span class="sb-count-pill">
                                            <i class="bi bi-file-earmark-richtext text-primary"></i>
                                            {{ number_format($totalStoryboard) }} storyboard
                                        </span>
                                    </h1>
                                    <p class="sb-page-subtitle">
                                        Sajian narasi berbasis data dan indikator visual untuk memudahkan pemahaman isu
                                        strategis pembangunan Provinsi Jambi.
                                    </p>
                                </div>

                                <div class="col-lg-6">
                                    <div class="sb-search-group">
                                        <i class="bi bi-search text-muted"></i>
                                        <input type="search" class="form-control" name="judul"
                                            value="{{ $selectedJudul }}" placeholder="Cari judul atau topik storyboard..."
                                            aria-label="Cari judul atau topik storyboard">
                                        <button type="submit" class="sb-search-btn">
                                            <i class="bi bi-search"></i> Cari
                                        </button>
                                    </div>

                                    @if ($hasActiveFilter)
                                        <div class="active-filter-bar">
                                            <span class="text-muted">Filter aktif:</span>
                                            @if (request()->filled('judul'))
                                                <a href="{{ route('web-storyboard.index', request()->except(['judul', 'page'])) }}"
                                                    class="filter-chip" title="Hapus filter kata kunci">
                                                    <span>“{{ $selectedJudul }}”</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            @if (request()->filled('sektor') && isset($sektorMap[$selectedSektor]))
                                                <a href="{{ route('web-storyboard.index', request()->except(['sektor', 'page'])) }}"
                                                    class="filter-chip" title="Hapus filter sektor">
                                                    <span>{{ $sektorMap[$selectedSektor] }}</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('web-storyboard.index') }}" class="filter-chip-reset">
                                                Reset semua
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Konten Utama: Sidebar Sektor + Toolbar & Grid Storyboard -->
                    <div class="row g-4 align-items-start">
                        <!-- Sidebar Filter Sektor -->
                        <aside class="col-lg-3">
                            <div class="filter-sidebar">
                                <!-- Tombol Collapse khusus Mobile/Tablet -->
                                <button class="filter-mobile-toggle d-lg-none" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#sbFilterCollapse"
                                    aria-expanded="{{ request()->filled('sektor') ? 'true' : 'false' }}"
                                    aria-controls="sbFilterCollapse">
                                    <span>
                                        <i class="bi bi-funnel-fill text-warning me-2"></i>
                                        Filter Sektor
                                        @if (request()->filled('sektor') && isset($sektorMap[$selectedSektor]))
                                            <span class="badge bg-primary ms-1">1</span>
                                        @endif
                                    </span>
                                    <i class="bi bi-chevron-down"></i>
                                </button>

                                <div class="collapse d-lg-block {{ request()->filled('sektor') ? 'show' : '' }}"
                                    id="sbFilterCollapse">
                                    <div class="filter-card">
                                        <div class="filter-card-header">
                                            <h2 class="filter-card-title">
                                                <i class="bi bi-funnel-fill"></i>
                                                Topik / Sektor
                                            </h2>
                                            @if (request()->filled('sektor'))
                                                <a href="{{ route('web-storyboard.index', request()->except(['sektor', 'page'])) }}"
                                                    class="small text-danger text-decoration-none fw-semibold">
                                                    Reset
                                                </a>
                                            @endif
                                        </div>

                                        <div class="filter-card-body">
                                            <div class="sektor-quick-search">
                                                <i class="bi bi-search"></i>
                                                <input type="text" id="sektorQuickInput"
                                                    placeholder="Saring daftar sektor..." aria-label="Saring daftar sektor"
                                                    autocomplete="off">
                                            </div>

                                            <div class="filter-sektor-list" id="sektorFilterList">
                                                <label
                                                    class="filter-sektor-item {{ empty($selectedSektor) ? 'active' : '' }}"
                                                    for="sektor_all" data-name="semua sektor">
                                                    <input id="sektor_all" name="sektor" value="" type="radio"
                                                        onchange="this.form.submit()"
                                                        {{ empty($selectedSektor) ? 'checked' : '' }}>
                                                    <span class="filter-sektor-dot"></span>
                                                    <span class="filter-sektor-name">Semua Sektor</span>
                                                    <i class="bi bi-check2 filter-sektor-check"></i>
                                                </label>

                                                @foreach ($sektor as $item)
                                                    @php
                                                        $isActive = (string) $selectedSektor === (string) $item->id;
                                                    @endphp
                                                    <label class="filter-sektor-item {{ $isActive ? 'active' : '' }}"
                                                        for="sektor_{{ $item->id }}"
                                                        data-name="{{ mb_strtolower($item->nama_sektor) }}">
                                                        <input id="sektor_{{ $item->id }}" name="sektor"
                                                            value="{{ $item->id }}" type="radio"
                                                            onchange="this.form.submit()" {{ $isActive ? 'checked' : '' }}>
                                                        <span class="filter-sektor-dot"></span>
                                                        <span class="filter-sektor-name">{{ $item->nama_sektor }}</span>
                                                        <i class="bi bi-check2 filter-sektor-check"></i>
                                                    </label>
                                                @endforeach
                                            </div>
                                            <div class="filter-empty-note" id="sektorEmptyNote">
                                                Sektor tidak ditemukan.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </aside>

                        <!-- Kolom Utama: Toolbar & Grid Storyboard -->
                        <div class="col-lg-9">
                            <div class="sb-toolbar">
                                <div class="toolbar-info">
                                    @if ($totalStoryboard > 0)
                                        Menampilkan
                                        @if (method_exists($visualisasi, 'firstItem'))
                                            <strong>{{ $visualisasi->firstItem() ?? 1 }}–{{ $visualisasi->lastItem() ?? $visualisasi->count() }}</strong>
                                            dari
                                        @endif
                                        <strong>{{ number_format($totalStoryboard) }}</strong> storyboard
                                    @else
                                        Tidak ada storyboard yang cocok
                                    @endif
                                </div>

                                <div class="toolbar-controls">
                                    <div class="toolbar-select-wrap">
                                        <label for="urut" class="mb-0">Urutkan:</label>
                                        <select name="urut" id="urut" class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            <option value="terbaru" {{ $selectedUrut == 'terbaru' ? 'selected' : '' }}>
                                                Terbaru</option>
                                            <option value="abjad" {{ $selectedUrut == 'abjad' ? 'selected' : '' }}>Abjad
                                                (A–Z)</option>
                                        </select>
                                    </div>

                                    <div class="toolbar-select-wrap">
                                        <label for="record" class="mb-0">Tampilkan:</label>
                                        <select name="record" id="record" class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            @foreach ([10, 20] as $limit)
                                                <option value="{{ $limit }}"
                                                    {{ $selectedRecord == $limit ? 'selected' : '' }}>
                                                    {{ $limit }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Grid Kartu Storyboard -->
                            <div class="row g-4">
                                @forelse ($visualisasi as $item)
                                    @php
                                        $namaSektor =
                                            $sektorMap[$item->sektor] ??
                                            App\Http\Controllers\WebController\HomeController::getSektor($item->sektor);
                                    @endphp
                                    <div class="col-12 col-sm-6 col-xl-4 d-flex">
                                        <a href="{{ route('web-visualisasi.show', [$item->id, 'storyboard']) }}"
                                            class="sb-card" title="Buka storyboard {{ $item->judul }}">
                                            <div class="sb-thumb-wrap">
                                                @if (!empty($item->gambar))
                                                    <img src="{{ asset('assets/visualisasi-thumbnail/' . $item->gambar) }}"
                                                        alt="{{ $item->judul }}"
                                                        loading="{{ $loop->index < 3 ? 'eager' : 'lazy' }}"
                                                        decoding="async"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                                    <i class="bi bi-file-earmark-richtext sb-thumb-fallback"
                                                        style="display: none;" aria-hidden="true"></i>
                                                @else
                                                    <i class="bi bi-file-earmark-richtext sb-thumb-fallback"
                                                        aria-hidden="true"></i>
                                                @endif
                                                <div class="sb-thumb-scrim"></div>
                                                <span class="sb-type-badge">
                                                    <i class="bi bi-easel2 me-1"></i>Storyboard
                                                </span>
                                                <span class="sb-hover-cue" aria-hidden="true">
                                                    <i class="bi bi-arrow-up-right"></i>
                                                </span>
                                            </div>

                                            <div class="sb-card-body">
                                                <div>
                                                    <span class="sb-sektor-badge">{{ $namaSektor }}</span>
                                                    <h3 class="sb-card-title">
                                                        {{ \Illuminate\Support\Str::limit($item->judul, 78, '...') }}
                                                    </h3>
                                                </div>

                                                <div class="sb-card-footer">
                                                    <span class="sb-meta-text">
                                                        @if (!empty($item->created_at))
                                                            <i
                                                                class="bi bi-calendar3 me-1"></i>{{ $item->created_at->format('d M Y') }}
                                                        @else
                                                            <i class="bi bi-bar-chart-line me-1"></i>Visual Interaktif
                                                        @endif
                                                    </span>
                                                    <span class="sb-more-link">
                                                        Lihat <i class="bi bi-arrow-right"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="empty-state-card">
                                            <div class="empty-state-icon">
                                                <i class="bi bi-file-earmark-richtext"></i>
                                            </div>
                                            <h5 class="fw-bold text-dark mb-1">Storyboard tidak ditemukan</h5>
                                            <p class="text-muted small mb-4">
                                                Tidak ada storyboard yang sesuai dengan kata kunci atau sektor yang dipilih.
                                                Coba gunakan kata kunci yang lebih umum.
                                            </p>
                                            <a href="{{ route('web-storyboard.index') }}"
                                                class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-semibold"
                                                style="background: linear-gradient(135deg, #071952, #1a42a9); border: none;">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Tampilkan Semua
                                                Storyboard
                                            </a>
                                        </div>
                                    </div>
                                @endforelse
                            </div>

                            <!-- Pagination Rapi & Sejajar -->
                            @if (method_exists($visualisasi, 'hasPages') && $visualisasi->hasPages())
                                <div class="sb-pagination-bar mt-5">
                                    <div class="sb-pagination-info">
                                        Menampilkan
                                        <strong>{{ $visualisasi->firstItem() }}–{{ $visualisasi->lastItem() }}</strong>
                                        dari <strong>{{ number_format($visualisasi->total()) }}</strong> storyboard
                                    </div>
                                    <div class="sb-pagination">
                                        {{ $visualisasi->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main><!-- End #main -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Saring cepat daftar sektor di sidebar (client-side, tanpa reload)
            const quickInput = document.getElementById('sektorQuickInput');
            const listItems = document.querySelectorAll('#sektorFilterList .filter-sektor-item');
            const emptyNote = document.getElementById('sektorEmptyNote');

            if (quickInput && listItems.length) {
                quickInput.addEventListener('input', function() {
                    const q = this.value.trim().toLowerCase();
                    let visibleCount = 0;

                    listItems.forEach(item => {
                        const name = item.getAttribute('data-name') || '';
                        const match = q === '' || name.includes(q);
                        item.style.display = match ? 'flex' : 'none';
                        if (match) visibleCount++;
                    });

                    if (emptyNote) {
                        emptyNote.style.display = visibleCount === 0 ? 'block' : 'none';
                    }
                });
            }
        });
    </script>
@endsection
