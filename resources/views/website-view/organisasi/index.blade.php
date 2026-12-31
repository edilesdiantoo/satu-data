@extends('website-view.layout.layout')
@section('title', 'Organisasi')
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

        .opd-page-wrapper {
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
        .opd-masthead {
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

        .opd-masthead::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #071952 0%, #1a42a9 62%, #f59e0b 100%);
        }

        .opd-masthead::after {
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

        .opd-masthead-inner {
            position: relative;
            z-index: 1;
        }

        .opd-eyebrow {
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

        .opd-eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: var(--jdac-gold, #f59e0b);
        }

        .opd-page-title {
            font-size: clamp(1.45rem, 2.4vw, 1.9rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 6px;
            line-height: 1.25;
        }

        .opd-count-pill {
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

        .opd-page-subtitle {
            color: var(--jdac-muted, #475569);
            font-size: 14px;
            line-height: 1.6;
            max-width: 540px;
            margin-bottom: 0;
        }

        .opd-search-group {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 50px;
            padding: 5px 6px 5px 18px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .opd-search-group:focus-within {
            border-color: var(--jdac-blue, #1a42a9);
            box-shadow: 0 0 0 4px rgba(26, 66, 169, 0.1);
            background: #ffffff;
        }

        .opd-search-group input {
            border: none;
            background: transparent;
            box-shadow: none !important;
            font-size: 14px;
            color: var(--jdac-text, #0f172a);
            padding: 9px 10px;
        }

        .opd-search-group input::placeholder {
            color: #94a3b8;
        }

        .opd-search-btn {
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

        .opd-search-btn:hover {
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
               SIDEBAR FILTER ORGANISASI (Sticky & Quick Search)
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

        .opd-quick-search {
            position: relative;
            margin-bottom: 10px;
        }

        .opd-quick-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 12.5px;
            pointer-events: none;
        }

        .opd-quick-search input {
            width: 100%;
            padding: 7px 12px 7px 32px;
            font-size: 12.5px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            color: var(--jdac-text, #0f172a);
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .opd-quick-search input:focus {
            outline: none;
            border-color: var(--jdac-blue, #1a42a9);
            background: #ffffff;
        }

        .filter-opd-list {
            display: flex;
            flex-direction: column;
            gap: 2px;
            max-height: 440px;
            overflow-y: auto;
            padding-right: 4px;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        .filter-opd-list::-webkit-scrollbar {
            width: 5px;
        }

        .filter-opd-list::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 10px;
        }

        .filter-opd-item {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 12.5px;
            color: #334155;
            border: 1px solid transparent;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
            margin: 0;
        }

        .filter-opd-item:hover {
            background-color: #f1f5f9;
            color: var(--jdac-navy, #071952);
        }

        .filter-opd-item.active {
            background: linear-gradient(90deg, #eef4ff 0%, #f5f8ff 100%);
            border-color: #cfe0ff;
            color: var(--jdac-blue, #1a42a9);
            font-weight: 700;
        }

        .filter-opd-item input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .filter-opd-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #cbd5e1;
            flex-shrink: 0;
            transition: background-color 0.15s ease, transform 0.15s ease;
        }

        .filter-opd-item.active .filter-opd-dot {
            background: var(--jdac-gold, #f59e0b);
            transform: scale(1.25);
        }

        .filter-opd-name {
            flex: 1;
            line-height: 1.35;
        }

        .filter-opd-check {
            font-size: 14px;
            color: var(--jdac-blue, #1a42a9);
            opacity: 0;
            transition: opacity 0.15s ease;
            flex-shrink: 0;
        }

        .filter-opd-item.active .filter-opd-check {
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
        .opd-toolbar {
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

        .toolbar-select-wrap {
            display: inline-flex;
            align-items: center;
            gap: 8px;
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
               KARTU ORGANISASI (OPD) MODERN
               ========================================================= */
        .opd-card-link {
            position: relative;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 18px;
            padding: 20px 16px 16px;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            text-align: center;
            text-decoration: none;
            overflow: hidden;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 8px 22px -16px rgba(7, 25, 82, 0.14);
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
        }

        .opd-card-link::after {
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

        .opd-card-link:hover {
            transform: translateY(-5px);
            border-color: #cbd5e1;
            box-shadow: 0 18px 34px -18px rgba(7, 25, 82, 0.22);
        }

        .opd-card-link:hover::after {
            transform: scaleX(1);
        }

        .opd-logo-frame {
            width: 100%;
            height: 112px;
            background: #f8fafc;
            border: 1px solid #eef2f6;
            border-radius: 14px;
            padding: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .opd-card-link:hover .opd-logo-frame {
            background: #eef4ff;
            border-color: #dbe6ff;
        }

        .opd-logo-frame img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .opd-card-link:hover .opd-logo-frame img {
            transform: scale(1.06);
        }

        .opd-logo-fallback {
            font-size: 2.2rem;
            color: var(--jdac-blue, #1a42a9);
            opacity: 0.7;
        }

        .opd-card-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            line-height: 1.45;
            color: var(--jdac-navy, #071952);
            margin-bottom: 14px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-wrap: pretty;
        }

        .opd-card-link:hover .opd-card-title {
            color: var(--jdac-blue, #1a42a9);
        }

        .opd-card-footer {
            width: 100%;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 700;
            color: var(--jdac-blue, #1a42a9);
        }

        .opd-card-footer i {
            transition: transform 0.2s ease;
        }

        .opd-card-link:hover .opd-card-footer {
            color: var(--jdac-navy, #071952);
        }

        .opd-card-link:hover .opd-card-footer i {
            transform: translateX(3px);
        }

        /* =========================================================
               EMPTY STATE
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

        /* =========================================================
               RESPONSIVE TABLET & MOBILE
               ========================================================= */
        @media (max-width: 991.98px) {
            .filter-sidebar {
                position: static;
            }

            .filter-opd-list {
                max-height: 260px;
            }
        }

        @media (max-width: 575.98px) {
            .opd-page-wrapper {
                padding: 20px 0 48px;
            }

            .opd-masthead {
                padding: 22px 18px;
                border-radius: 18px;
                margin-bottom: 20px;
            }

            .opd-masthead::after {
                display: none;
            }

            .opd-count-pill {
                margin-left: 0;
                margin-top: 8px;
            }

            .opd-search-group {
                border-radius: 14px;
                padding: 8px;
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .opd-search-group .bi-search {
                display: none;
            }

            .opd-search-group input {
                padding: 6px 8px;
            }

            .opd-search-btn {
                width: 100%;
                justify-content: center;
                border-radius: 10px;
            }

            .opd-toolbar {
                padding: 12px;
            }

            .toolbar-select-wrap {
                width: 100%;
                justify-content: space-between;
            }

            .opd-card-link {
                padding: 14px 12px 12px;
                border-radius: 14px;
            }

            .opd-logo-frame {
                height: 88px;
                padding: 10px;
                margin-bottom: 10px;
            }

            .opd-card-title {
                font-size: 12px;
                margin-bottom: 10px;
            }
        }
    </style>

    @php
        $opdMap = collect($s_opd ?? [])->pluck('nama_opd', 'id');
        $selectedJudul = request('judul');
        $selectedOpd = request('opd');
        $selectedUrut = request('urut', 'abjad');
        $totalOpd = collect($opd)->count();
        $hasActiveFilter = request()->filled('judul') || request()->filled('opd');
    @endphp

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Organisasi</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li>Organisasi</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="opd-page-wrapper">
            <div class="container">
                <form role="form" id="form_filter_opd" method="GET" action="{{ route('organisasi.informasi') }}">
                    <!-- Editorial Masthead & Pencarian -->
                    <div class="opd-masthead">
                        <div class="opd-masthead-inner">
                            <div class="row g-4 align-items-center">
                                <div class="col-lg-6">
                                    <span class="opd-eyebrow">Produsen Data Daerah</span>
                                    <h1 class="opd-page-title">
                                        Organisasi Perangkat Daerah
                                        <span class="opd-count-pill">
                                            <i class="bi bi-buildings text-primary"></i>
                                            {{ number_format($totalOpd) }} OPD
                                        </span>
                                    </h1>
                                    <p class="opd-page-subtitle">
                                        Pilih instansi atau Perangkat Daerah Pemerintah Provinsi Jambi untuk menelusuri
                                        koleksi dataset sektoral yang dipublikasikan.
                                    </p>
                                </div>

                                <div class="col-lg-6">
                                    <div class="opd-search-group">
                                        <i class="bi bi-search text-muted"></i>
                                        <input type="search" class="form-control" name="judul"
                                            value="{{ $selectedJudul }}" placeholder="Cari nama dinas, badan, atau biro..."
                                            aria-label="Cari nama organisasi atau OPD">
                                        <button type="submit" class="opd-search-btn">
                                            <i class="bi bi-search"></i> Cari
                                        </button>
                                    </div>

                                    @if ($hasActiveFilter)
                                        <div class="active-filter-bar">
                                            <span class="text-muted">Filter aktif:</span>
                                            @if (request()->filled('judul'))
                                                <a href="{{ route('organisasi.informasi', request()->except('judul')) }}"
                                                    class="filter-chip" title="Hapus filter kata kunci">
                                                    <span>“{{ $selectedJudul }}”</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            @if (request()->filled('opd') && isset($opdMap[$selectedOpd]))
                                                <a href="{{ route('organisasi.informasi', request()->except('opd')) }}"
                                                    class="filter-chip" title="Hapus filter organisasi">
                                                    <span>{{ \Illuminate\Support\Str::limit($opdMap[$selectedOpd], 36, '...') }}</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('organisasi.informasi') }}" class="filter-chip-reset">
                                                Reset semua
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Konten Utama: Sidebar Filter OPD + Toolbar & Grid -->
                    <div class="row g-4 align-items-start">
                        <!-- Sidebar Filter Organisasi -->
                        <aside class="col-lg-3">
                            <div class="filter-sidebar">
                                <!-- Tombol Collapse khusus Mobile/Tablet -->
                                <button class="filter-mobile-toggle d-lg-none" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#opdFilterCollapse"
                                    aria-expanded="{{ request()->filled('opd') ? 'true' : 'false' }}"
                                    aria-controls="opdFilterCollapse">
                                    <span>
                                        <i class="bi bi-funnel-fill text-warning me-2"></i>
                                        Filter Organisasi
                                        @if (request()->filled('opd'))
                                            <span class="badge bg-primary ms-1">1</span>
                                        @endif
                                    </span>
                                    <i class="bi bi-chevron-down"></i>
                                </button>

                                <div class="collapse d-lg-block {{ request()->filled('opd') ? 'show' : '' }}"
                                    id="opdFilterCollapse">
                                    <div class="filter-card">
                                        <div class="filter-card-header">
                                            <h2 class="filter-card-title">
                                                <i class="bi bi-funnel-fill"></i>
                                                Daftar Organisasi
                                            </h2>
                                            @if (request()->filled('opd'))
                                                <a href="{{ route('organisasi.informasi', request()->except('opd')) }}"
                                                    class="small text-danger text-decoration-none fw-semibold">
                                                    Reset
                                                </a>
                                            @endif
                                        </div>

                                        <div class="filter-card-body">
                                            <div class="opd-quick-search">
                                                <i class="bi bi-search"></i>
                                                <input type="text" id="opdQuickInput" placeholder="Saring daftar OPD..."
                                                    aria-label="Saring daftar OPD" autocomplete="off">
                                            </div>

                                            <div class="filter-opd-list" id="opdFilterList">
                                                <label class="filter-opd-item {{ empty($selectedOpd) ? 'active' : '' }}"
                                                    for="opd_all" data-name="tampilkan semua">
                                                    <input id="opd_all" name="opd" value="" type="radio"
                                                        onchange="this.form.submit()"
                                                        {{ empty($selectedOpd) ? 'checked' : '' }}>
                                                    <span class="filter-opd-dot"></span>
                                                    <span class="filter-opd-name">Tampilkan Semua</span>
                                                    <i class="bi bi-check2 filter-opd-check"></i>
                                                </label>

                                                @foreach ($s_opd as $item)
                                                    @php
                                                        $isActive = (string) $selectedOpd === (string) $item->id;
                                                    @endphp
                                                    <label class="filter-opd-item {{ $isActive ? 'active' : '' }}"
                                                        for="opd_{{ $item->id }}"
                                                        data-name="{{ mb_strtolower($item->nama_opd) }}">
                                                        <input id="opd_{{ $item->id }}" name="opd"
                                                            value="{{ $item->id }}" type="radio"
                                                            onchange="this.form.submit()" {{ $isActive ? 'checked' : '' }}>
                                                        <span class="filter-opd-dot"></span>
                                                        <span class="filter-opd-name">{{ $item->nama_opd }}</span>
                                                        <i class="bi bi-check2 filter-opd-check"></i>
                                                    </label>
                                                @endforeach
                                            </div>
                                            <div class="filter-empty-note" id="opdEmptyNote">
                                                Organisasi tidak ditemukan.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </aside>

                        <!-- Kolom Utama: Toolbar & Grid Kartu OPD -->
                        <div class="col-lg-9">
                            <div class="opd-toolbar">
                                <div class="toolbar-info">
                                    @if ($totalOpd > 0)
                                        Menampilkan <strong>{{ number_format($totalOpd) }}</strong> organisasi perangkat
                                        daerah
                                    @else
                                        Tidak ada organisasi yang cocok
                                    @endif
                                </div>

                                <div class="toolbar-select-wrap">
                                    <label for="urut" class="mb-0">Urutkan:</label>
                                    <select name="urut" id="urut" class="form-select form-select-sm"
                                        onchange="this.form.submit()">
                                        <option value="abjad" {{ $selectedUrut == 'abjad' ? 'selected' : '' }}>Abjad
                                            (A–Z)</option>
                                        <option value="Terbanyak" {{ $selectedUrut == 'Terbanyak' ? 'selected' : '' }}>
                                            Dataset Terbanyak</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 g-md-4">
                                @forelse ($opd as $item)
                                    <div class="col-6 col-md-4 col-xl-3 d-flex">
                                        <a href="{{ route('web-datasets.index', ['opd' => $item->nama_opd]) }}"
                                            class="opd-card-link" title="Lihat dataset dari {{ $item->nama_opd }}">
                                            <div class="w-100">
                                                <div class="opd-logo-frame">
                                                    @if (!empty($item->gambar))
                                                        <img src="{{ asset('assets/opd/' . $item->gambar) }}"
                                                            alt="Logo {{ $item->nama_opd }}"
                                                            loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}"
                                                            decoding="async"
                                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                                        <i class="bi bi-buildings opd-logo-fallback"
                                                            style="display: none;" aria-hidden="true"></i>
                                                    @else
                                                        <i class="bi bi-buildings opd-logo-fallback"
                                                            aria-hidden="true"></i>
                                                    @endif
                                                </div>

                                                <h3 class="opd-card-title">{{ $item->nama_opd }}</h3>
                                            </div>

                                            <div class="opd-card-footer">
                                                <span>Lihat Dataset</span>
                                                <i class="bi bi-arrow-right"></i>
                                            </div>
                                        </a>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="empty-state-card">
                                            <div class="empty-state-icon">
                                                <i class="bi bi-buildings"></i>
                                            </div>
                                            <h5 class="fw-bold text-dark mb-1">Organisasi tidak ditemukan</h5>
                                            <p class="text-muted small mb-4">
                                                Tidak ada Perangkat Daerah yang sesuai dengan kata kunci atau filter yang
                                                dipilih.
                                            </p>
                                            <a href="{{ route('organisasi.informasi') }}"
                                                class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-semibold"
                                                style="background: linear-gradient(135deg, #071952, #1a42a9); border: none;">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Tampilkan Semua OPD
                                            </a>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main><!-- End #main -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Saring cepat daftar OPD di sidebar (client-side, tanpa reload)
            const quickInput = document.getElementById('opdQuickInput');
            const listItems = document.querySelectorAll('#opdFilterList .filter-opd-item');
            const emptyNote = document.getElementById('opdEmptyNote');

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
