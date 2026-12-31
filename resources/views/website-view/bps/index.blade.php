@extends('website-view.layout.layout')
@section('title', 'Statistik Dasar')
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

        .sd-page-wrapper {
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
        .sd-masthead {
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

        .sd-masthead::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #071952 0%, #1a42a9 62%, #f59e0b 100%);
        }

        .sd-masthead::after {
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

        .sd-masthead-inner {
            position: relative;
            z-index: 1;
        }

        .sd-eyebrow {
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

        .sd-eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: var(--jdac-gold, #f59e0b);
        }

        .sd-page-title {
            font-size: clamp(1.45rem, 2.4vw, 1.9rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 6px;
            line-height: 1.25;
        }

        .sd-count-pill {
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
            text-transform: none !important;
        }

        .sd-page-subtitle {
            color: var(--jdac-muted, #475569);
            font-size: 14px;
            line-height: 1.6;
            max-width: 540px;
            margin-bottom: 0;
        }

        .sd-search-group {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 50px;
            padding: 5px 6px 5px 18px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .sd-search-group:focus-within {
            border-color: var(--jdac-blue, #1a42a9);
            box-shadow: 0 0 0 4px rgba(26, 66, 169, 0.1);
            background: #ffffff;
        }

        .sd-search-group input {
            border: none;
            background: transparent;
            box-shadow: none !important;
            font-size: 14px;
            color: var(--jdac-text, #0f172a);
            padding: 9px 10px;
        }

        .sd-search-group input::placeholder {
            color: #94a3b8;
        }

        .sd-search-btn {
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
            text-transform: none !important;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .sd-search-btn:hover {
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
            text-transform: none !important;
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
               SIDEBAR SUBJEK BPS (Sticky & Accordion)
               ========================================================= */
        .filter-sidebar {
            position: sticky;
            top: 92px;
            display: flex;
            flex-direction: column;
            gap: 16px;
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
            text-transform: none !important;
        }

        .subjek-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 16px;
            overflow: hidden;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 8px 22px -18px rgba(7, 25, 82, 0.14);
        }

        .subjek-card-header {
            padding: 13px 16px;
            color: #ffffff;
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            line-height: 1.3;
        }

        .subjek-header-sosial {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
        }

        .subjek-header-ekonomi {
            background: linear-gradient(135deg, #b45309 0%, #d97706 100%);
        }

        .subjek-header-lh {
            background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);
        }

        .subjek-list {
            padding: 8px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .subjek-link-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 10px;
            font-size: 12.5px;
            line-height: 1.35;
            color: #334155;
            text-decoration: none;
            border: 1px solid transparent;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .subjek-link-item:hover {
            background: #f1f5f9;
            color: var(--jdac-navy, #071952);
        }

        .subjek-link-item.active {
            background: #eef4ff;
            border-color: #cfe0ff;
            color: var(--jdac-blue, #1a42a9);
            font-weight: 700;
        }

        .subjek-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #cbd5e1;
            flex-shrink: 0;
        }

        .subjek-link-item.active .subjek-dot {
            background: var(--jdac-gold, #f59e0b);
            transform: scale(1.25);
        }

        .subjek-toggle-btn {
            width: calc(100% - 16px);
            margin: 4px 8px 10px;
            padding: 7px 12px;
            border-radius: 10px;
            border: 1px dashed #cbd5e1;
            background: #f8fafc;
            color: var(--jdac-navy, #071952);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .subjek-toggle-btn:hover {
            background: #eef4ff;
            border-color: #93c5fd;
            color: var(--jdac-blue, #1a42a9);
        }

        .subjek-hidden-wrap {
            display: none;
            flex-direction: column;
            gap: 2px;
            padding: 0 8px 4px;
        }

        .subjek-hidden-wrap.is-open {
            display: flex;
        }

        /* =========================================================
               TOOLBAR RINGKASAN, KATEGORI & JUMLAH TAMPIL
               ========================================================= */
        .sd-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 14px;
            padding: 11px 16px;
            margin-bottom: 18px;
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
            appearance: auto;
        }

        .toolbar-select-wrap select:focus {
            border-color: var(--jdac-blue, #1a42a9);
            box-shadow: 0 0 0 3px rgba(26, 66, 169, 0.1);
            background-color: #ffffff;
        }

        /* =========================================================
               KARTU STATISTIK DASAR BPS (Horizontal Catalog)
               ========================================================= */
        .sd-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .sd-card {
            position: relative;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 18px;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            gap: 18px;
            overflow: hidden;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 8px 22px -18px rgba(7, 25, 82, 0.16);
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .sd-card::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 4px;
            background: linear-gradient(180deg, #f59e0b 0%, #1a42a9 100%);
            transform: scaleY(0);
            transform-origin: top;
            transition: transform 0.24s ease;
        }

        .sd-card:hover {
            transform: translateY(-2px);
            border-color: #cbd5e1;
            box-shadow: 0 14px 28px -18px rgba(7, 25, 82, 0.22);
        }

        .sd-card:hover::before {
            transform: scaleY(1);
        }

        .sd-icon-box {
            width: 66px;
            height: 66px;
            border-radius: 16px;
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border: 1px solid #fde68a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            flex-shrink: 0;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .sd-card:hover .sd-icon-box {
            border-color: #fcd34d;
            transform: scale(1.04);
        }

        .sd-icon-box img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }

        .sd-icon-fallback {
            font-size: 1.75rem;
            color: #d97706;
        }

        .sd-body {
            flex: 1;
            min-width: 0;
        }

        .sd-badge-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .sd-kat-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 50px;
            background: #eef4ff;
            color: var(--jdac-blue, #1a42a9);
            text-transform: none !important;
        }

        .sd-sub-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 50px;
            background: #fef3c7;
            color: #92400e;
            text-transform: none !important;
        }

        .sd-card-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15.5px;
            font-weight: 700;
            line-height: 1.42;
            letter-spacing: -0.01em;
            color: var(--jdac-navy, #071952);
            margin: 0 0 8px 0;
            word-break: break-word;
            text-wrap: pretty;
        }

        .sd-card-title a {
            color: inherit;
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .sd-card-title a:hover {
            color: #d97706;
        }

        .sd-year-select-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .sd-year-select-row select {
            width: auto;
            font-size: 12px;
            font-weight: 600;
            color: var(--jdac-navy, #071952);
            border-radius: 10px;
            border-color: #cbd5e1;
            padding: 4px 28px 4px 10px;
            background-color: #f8fafc;
            cursor: pointer;
            appearance: auto;
        }

        .sd-meta-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            font-size: 12.5px;
            color: #475569;
        }

        .sd-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-variant-numeric: tabular-nums;
        }

        .sd-meta-item i.icon-gold {
            color: #d97706;
        }

        /* Kolom Kanan: Tanggal & Tombol Lihat Data */
        .sd-action-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
            gap: 10px;
            padding-left: 18px;
            border-left: 1px solid #eef2f6;
            flex-shrink: 0;
            min-width: 152px;
        }

        .sd-date-label {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .btn-sd-detail {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--jdac-blue, #1a42a9);
            background: #ffffff;
            border: 1px solid #dbe6ff;
            border-radius: 50px;
            padding: 6px 15px;
            text-decoration: none;
            white-space: nowrap;
            text-transform: none !important;
            transition: all 0.18s ease;
        }

        .btn-sd-detail i {
            transition: transform 0.18s ease;
        }

        .sd-card:hover .btn-sd-detail,
        .btn-sd-detail:hover {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            border-color: #071952;
            color: #ffffff;
        }

        .sd-card:hover .btn-sd-detail i {
            transform: translateX(3px);
        }

        /* =========================================================
               EMPTY STATE & PAGINATION (Selaras Halaman Lain)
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
            background: #fef3c7;
            color: #d97706;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.9rem;
            margin-bottom: 16px;
        }

        .sd-pagination-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .sd-pagination-info {
            font-size: 13px;
            color: #64748b;
            font-variant-numeric: tabular-nums;
        }

        .sd-pagination-info strong {
            color: var(--jdac-navy, #071952);
        }

        .sd-pagination p.small.text-muted,
        .sd-pagination .d-none.d-sm-flex>div:first-child {
            display: none !important;
        }

        .sd-pagination nav,
        .sd-pagination .d-none.d-sm-flex {
            justify-content: flex-end !important;
            width: auto !important;
        }

        .sd-pagination .pagination {
            gap: 6px;
            margin-bottom: 0;
        }

        .sd-pagination .page-link {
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

        .sd-pagination .page-link:hover {
            background: var(--jdac-blue-light, #eef4ff);
            border-color: #bfdbfe;
            color: var(--jdac-blue, #1a42a9);
        }

        .sd-pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            border-color: #071952;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(26, 66, 169, 0.25);
        }

        .sd-pagination .page-item.disabled .page-link {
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
        }

        @media (max-width: 767.98px) {
            .sd-card {
                flex-wrap: wrap;
                padding: 16px;
                gap: 14px;
            }

            .sd-icon-box {
                width: 54px;
                height: 54px;
                border-radius: 12px;
                padding: 8px;
            }

            .sd-action-col {
                width: 100%;
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding-left: 0;
                padding-top: 12px;
                border-left: none;
                border-top: 1px solid #f1f5f9;
                min-width: 0;
            }
        }

        @media (max-width: 575.98px) {
            .sd-page-wrapper {
                padding: 20px 0 48px;
            }

            .sd-masthead {
                padding: 22px 18px;
                border-radius: 18px;
                margin-bottom: 20px;
            }

            .sd-masthead::after {
                display: none;
            }

            .sd-count-pill {
                margin-left: 0;
                margin-top: 8px;
            }

            .sd-search-group {
                border-radius: 14px;
                padding: 8px;
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .sd-search-group .bi-search {
                display: none;
            }

            .sd-search-group input {
                padding: 6px 8px;
            }

            .sd-search-btn {
                width: 100%;
                justify-content: center;
                border-radius: 10px;
            }

            .sd-toolbar {
                padding: 12px;
            }

            .toolbar-controls {
                width: 100%;
                justify-content: space-between;
            }

            .sd-card-title {
                font-size: 14px;
            }

            .sd-meta-row {
                gap: 10px;
                font-size: 12px;
            }

            .sd-pagination-bar {
                flex-direction: column;
                justify-content: center;
                text-align: center;
                gap: 12px;
            }
        }
    </style>

    @php
        if (!function_exists('hasYearRange')) {
            function hasYearRange($title)
            {
                return preg_match('/\b(19|20)\d{2}[-–]\s*(19|20)\d{2}\b/', $title);
            }
        }

        if (!function_exists('extractYearRange')) {
            function extractYearRange($title)
            {
                preg_match('/\b((19|20)\d{2})[-–]\s*((19|20)\d{2})\b/', $title, $matches);
                if (count($matches) >= 4) {
                    $startYear = (int) $matches[1];
                    $endYear = (int) $matches[3];
                    $years = [];
                    for ($year = $startYear; $year <= $endYear; $year++) {
                        $years[] = $year;
                    }
                    return $years;
                }
                return [];
            }
        }

        if (!function_exists('extractDataYears')) {
            function extractDataYears($title)
            {
                if (hasYearRange($title)) {
                    return extractYearRange($title);
                }
                if (preg_match('/,\s*(\d{4})(?:\s*$|\s*[^\d])/', $title, $matches)) {
                    return [(int) $matches[1]];
                }
                if (preg_match('/\b(19|20)\d{2}\s*$/', $title, $matches)) {
                    return [(int) $matches[0]];
                }
                preg_match_all('/\b(19|20)\d{2}\b/', $title, $matches);
                if (!empty($matches[0])) {
                    $years = array_map('intval', $matches[0]);
                    return [max($years)];
                }
                return [];
            }
        }

        $selectedJudul = request('judul');
        $selectedKategori = request('kategori');
        $activeSubKategori = request('sub_kategori');
        $selectedRecord = (int) request('record', 20);
        $hasActiveFilter =
            request()->filled('judul') || request()->filled('kategori') || request()->filled('sub_kategori');

        // Otomatis buka daftar subjek tersembunyi (indeks >= 3) jika subjek aktif ada di dalamnya
        $openSosial = collect($demografi)
            ->slice(3)
            ->contains(fn($item) => strcasecmp(trim($item['title'] ?? ''), trim((string) $activeSubKategori)) === 0);
        $openEkonomi = collect($ekonomi)
            ->slice(3)
            ->contains(fn($item) => strcasecmp(trim($item['title'] ?? ''), trim((string) $activeSubKategori)) === 0);
        $openPertanian = collect($lhdanmultidomain)
            ->slice(3)
            ->contains(fn($item) => strcasecmp(trim($item['title'] ?? ''), trim((string) $activeSubKategori)) === 0);

        $subjekGroups = [
            [
                'id' => 'hidden_sosial',
                'title' => 'Demografi dan Sosial',
                'icon' => 'bi-people-fill',
                'headerClass' => 'subjek-header-sosial',
                'items' => $demografi ?? [],
                'isOpen' => $openSosial,
            ],
            [
                'id' => 'hidden_ekonomi',
                'title' => 'Statistik Ekonomi',
                'icon' => 'bi-graph-up-arrow',
                'headerClass' => 'subjek-header-ekonomi',
                'items' => $ekonomi ?? [],
                'isOpen' => $openEkonomi,
            ],
            [
                'id' => 'hidden_pertanian',
                'title' => 'Lingkungan Hidup & Multi-domain',
                'icon' => 'bi-globe-asia-australia',
                'headerClass' => 'subjek-header-lh',
                'items' => $lhdanmultidomain ?? [],
                'isOpen' => $openPertanian,
            ],
        ];
    @endphp

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Statistik Dasar</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li>Statistik Dasar</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="sd-page-wrapper">
            <div class="container">
                @if (session('danger'))
                    <div class="alert alert-warning alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4"
                        role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('danger') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                <form role="form" id="form_filter_datadasar" method="get" action="{{ route('web-datadasar.index') }}">
                    @if (request()->filled('sub_kategori'))
                        <input type="hidden" name="sub_kategori" value="{{ $activeSubKategori }}">
                    @endif

                    <!-- Editorial Masthead & Pencarian -->
                    <div class="sd-masthead">
                        <div class="sd-masthead-inner">
                            <div class="row g-4 align-items-center">
                                <div class="col-lg-6">
                                    <span class="sd-eyebrow">Integrasi Data BPS Provinsi Jambi</span>
                                    <h1 class="sd-page-title">
                                        Statistik Dasar
                                        <span class="sd-count-pill">
                                            <i class="bi bi-bar-chart-fill text-primary"></i>
                                            {{ number_format($bps->total()) }} data
                                        </span>
                                    </h1>
                                    <p class="sd-page-subtitle">
                                        Kumpulan tabel statistik dasar resmi dari Badan Pusat Statistik (BPS) Provinsi Jambi
                                        lintas subjek demografi, ekonomi, dan lingkungan hidup.
                                    </p>
                                </div>

                                <div class="col-lg-6">
                                    <div class="sd-search-group">
                                        <i class="bi bi-search text-muted"></i>
                                        <input type="search" class="form-control" name="judul"
                                            value="{{ $selectedJudul }}"
                                            placeholder="Cari indikator atau judul tabel BPS..."
                                            aria-label="Cari statistik dasar">
                                        <button type="submit" class="sd-search-btn">
                                            <i class="bi bi-search"></i> Cari
                                        </button>
                                    </div>

                                    @if ($hasActiveFilter)
                                        <div class="active-filter-bar">
                                            <span class="text-muted">Filter aktif:</span>
                                            @if (request()->filled('kategori'))
                                                <a href="{{ route('web-datadasar.index', request()->except(['kategori', 'page'])) }}"
                                                    class="filter-chip" title="Hapus filter kategori">
                                                    <span>Kategori: {{ $selectedKategori }}</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            @if (request()->filled('sub_kategori'))
                                                <a href="{{ route('web-datadasar.index', request()->except(['sub_kategori', 'page'])) }}"
                                                    class="filter-chip" title="Hapus filter subjek">
                                                    <span>Subjek: {{ $activeSubKategori }}</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            @if (request()->filled('judul'))
                                                <a href="{{ route('web-datadasar.index', request()->except(['judul', 'page'])) }}"
                                                    class="filter-chip" title="Hapus filter kata kunci">
                                                    <span>“{{ $selectedJudul }}”</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('web-datadasar.index') }}" class="filter-chip-reset">
                                                Reset semua
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Konten Utama: Sidebar Subjek + Toolbar & Daftar Tabel BPS -->
                    <div class="row g-4 align-items-start">
                        <!-- Sidebar 3 Grup Subjek BPS -->
                        <aside class="col-lg-3">
                            <button class="filter-mobile-toggle d-lg-none" type="button" data-bs-toggle="collapse"
                                data-bs-target="#sdSubjekCollapse"
                                aria-expanded="{{ request()->filled('sub_kategori') ? 'true' : 'false' }}"
                                aria-controls="sdSubjekCollapse">
                                <span>
                                    <i class="bi bi-funnel-fill text-warning me-2"></i>
                                    Jelajahi Subjek BPS
                                    @if (request()->filled('sub_kategori'))
                                        <span class="badge bg-primary ms-1">1</span>
                                    @endif
                                </span>
                                <i class="bi bi-chevron-down"></i>
                            </button>

                            <div class="collapse d-lg-block {{ request()->filled('sub_kategori') ? 'show' : '' }}"
                                id="sdSubjekCollapse">
                                <div class="filter-sidebar">
                                    @foreach ($subjekGroups as $group)
                                        @php
                                            $groupItems = is_array($group['items'])
                                                ? $group['items']
                                                : collect($group['items'])->toArray();
                                            $visibleItems = array_slice($groupItems, 0, 3);
                                            $hiddenItems = array_slice($groupItems, 3);
                                        @endphp
                                        <div class="subjek-card">
                                            <div class="subjek-card-header {{ $group['headerClass'] }}">
                                                <span class="d-inline-flex align-items-center gap-2">
                                                    <i class="bi {{ $group['icon'] }}"></i>
                                                    {{ $group['title'] }}
                                                </span>
                                                <span class="badge bg-white bg-opacity-25 rounded-pill"
                                                    style="font-size: 10.5px;">
                                                    {{ count($groupItems) }}
                                                </span>
                                            </div>

                                            <div class="subjek-list">
                                                @foreach ($visibleItems as $sub)
                                                    @php
                                                        $title = $sub['title'] ?? '';
                                                        $isActive =
                                                            strcasecmp(
                                                                trim($title),
                                                                trim((string) $activeSubKategori),
                                                            ) === 0;
                                                    @endphp
                                                    <a class="subjek-link-item {{ $isActive ? 'active' : '' }}"
                                                        href="{{ route('web-datadasar.index', array_filter(['sub_kategori' => $title, 'record' => request('record')])) }}">
                                                        <span class="subjek-dot"></span>
                                                        <span>{{ $title }}</span>
                                                    </a>
                                                @endforeach
                                            </div>

                                            @if (count($hiddenItems) > 0)
                                                <div class="subjek-hidden-wrap {{ $group['isOpen'] ? 'is-open' : '' }}"
                                                    id="{{ $group['id'] }}">
                                                    @foreach ($hiddenItems as $sub)
                                                        @php
                                                            $title = $sub['title'] ?? '';
                                                            $isActive =
                                                                strcasecmp(
                                                                    trim($title),
                                                                    trim((string) $activeSubKategori),
                                                                ) === 0;
                                                        @endphp
                                                        <a class="subjek-link-item {{ $isActive ? 'active' : '' }}"
                                                            href="{{ route('web-datadasar.index', array_filter(['sub_kategori' => $title, 'record' => request('record')])) }}">
                                                            <span class="subjek-dot"></span>
                                                            <span>{{ $title }}</span>
                                                        </a>
                                                    @endforeach
                                                </div>

                                                <button type="button" class="subjek-toggle-btn"
                                                    onclick="toggleSubjekGroup('{{ $group['id'] }}', this, {{ count($hiddenItems) }})">
                                                    {{ $group['isOpen'] ? 'Sembunyikan' : 'Lihat ' . count($hiddenItems) . ' subjek lainnya' }}
                                                </button>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </aside>

                        <!-- Kolom Utama: Toolbar & Daftar Data BPS -->
                        <div class="col-lg-9">
                            <div class="sd-toolbar">
                                <div class="toolbar-info">
                                    @if ($bps->total() > 0)
                                        Menampilkan
                                        <strong>{{ $bps->firstItem() ?? 1 }}–{{ $bps->lastItem() ?? $bps->count() }}</strong>
                                        dari <strong>{{ number_format($bps->total()) }}</strong> data
                                    @else
                                        Tidak ada data yang cocok
                                    @endif
                                </div>

                                <div class="toolbar-controls">
                                    <div class="toolbar-select-wrap">
                                        <label for="kategori" class="mb-0">Kategori:</label>
                                        <select name="kategori" id="kategori" class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            <option value="">Semua Kategori</option>
                                            @foreach ($kategori['data'][1] ?? [] as $kat)
                                                <option value="{{ $kat['title'] }}"
                                                    {{ strcasecmp((string) $selectedKategori, (string) $kat['title']) === 0 ? 'selected' : '' }}>
                                                    {{ $kat['title'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="toolbar-select-wrap">
                                        <label for="record" class="mb-0">Tampilkan:</label>
                                        <select name="record" id="record" class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            @foreach ([20, 30, 40, 50] as $limit)
                                                <option value="{{ $limit }}"
                                                    {{ $selectedRecord == $limit ? 'selected' : '' }}>
                                                    {{ $limit }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Daftar Kartu Statistik Dasar -->
                            <div class="sd-list">
                                @forelse ($bps as $item)
                                    @php
                                        $years = extractDataYears($item->judul);
                                        $showUrl = route('web-datadasar.show', [$item->id, $item->slug]);
                                        $primaryUrl = count($years) === 1 ? $showUrl . '?tahun=' . $years[0] : $showUrl;
                                        $updatedCarbon = !empty($item->updated_at)
                                            ? \Carbon\Carbon::parse($item->updated_at)
                                            : null;
                                        $updatedYear = $updatedCarbon ? $updatedCarbon->format('Y') : '-';
                                        $updatedLabel = $updatedCarbon ? $updatedCarbon->format('d M Y') : '-';
                                    @endphp
                                    <article class="sd-card">
                                        <a href="{{ $primaryUrl }}" class="sd-icon-box"
                                            aria-label="Buka data {{ $item->judul }}">
                                            <img src="{{ asset('assets/bpsicon.png') }}" alt="BPS {{ $item->judul }}"
                                                loading="lazy" decoding="async"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                            <i class="bi bi-bar-chart-fill sd-icon-fallback" style="display: none;"
                                                aria-hidden="true"></i>
                                        </a>

                                        <div class="sd-body">
                                            <div class="sd-badge-row">
                                                @if (!empty($item->kategori))
                                                    <span class="sd-kat-badge">{{ $item->kategori }}</span>
                                                @endif
                                                @if (!empty($item->sub_kategori))
                                                    <span class="sd-sub-badge">{{ $item->sub_kategori }}</span>
                                                @endif
                                            </div>

                                            <h3 class="sd-card-title">
                                                @if (count($years) > 1)
                                                    <a href="{{ $showUrl }}"
                                                        onclick="handleCardLinkClick(event, 'select-tahun-{{ $item->id }}', '{{ $showUrl }}')">
                                                        {{ $item->judul }}
                                                    </a>
                                                @else
                                                    <a href="{{ $primaryUrl }}">{{ $item->judul }}</a>
                                                @endif
                                            </h3>

                                            @if (count($years) > 1)
                                                <div class="sd-year-select-row">
                                                    <label for="select-tahun-{{ $item->id }}"
                                                        class="small text-muted fw-semibold mb-0">
                                                        Pilih tahun:
                                                    </label>
                                                    <select id="select-tahun-{{ $item->id }}"
                                                        class="form-select form-select-sm"
                                                        onchange="redirectWithYear(this.value, '{{ $showUrl }}')">
                                                        <option value="">Terbaru (atau pilih tahun)</option>
                                                        @foreach ($years as $year)
                                                            <option value="{{ $year }}">{{ $year }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            @endif

                                            <div class="sd-meta-row">
                                                <span class="sd-meta-item">
                                                    <i class="bi bi-buildings icon-gold"></i>
                                                    Badan Pusat Statistik
                                                </span>
                                                <span class="sd-meta-item">
                                                    <i class="bi bi-geo-alt icon-gold"></i>
                                                    Provinsi Jambi
                                                </span>
                                                @if ($updatedYear !== '-')
                                                    <span class="sd-meta-item">
                                                        <i class="bi bi-calendar3 icon-gold"></i>
                                                        {{ $updatedYear }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="sd-action-col">
                                            <span class="sd-date-label" title="Tanggal pembaruan">
                                                <i class="bi bi-clock-history"></i>
                                                {{ $updatedLabel }}
                                            </span>
                                            <a href="{{ $primaryUrl }}" class="btn-sd-detail"
                                                @if (count($years) > 1) onclick="handleCardLinkClick(event, 'select-tahun-{{ $item->id }}', '{{ $showUrl }}')" @endif>
                                                Lihat Data <i class="bi bi-arrow-right"></i>
                                            </a>
                                        </div>
                                    </article>
                                @empty
                                    <div class="empty-state-card">
                                        <div class="empty-state-icon">
                                            <i class="bi bi-bar-chart"></i>
                                        </div>
                                        <h5 class="fw-bold text-dark mb-1">Data statistik BPS tidak ditemukan</h5>
                                        <p class="text-muted small mb-4">
                                            Tidak ada tabel statistik dasar yang sesuai dengan kata kunci, kategori, atau
                                            subjek yang dipilih.
                                        </p>
                                        <a href="{{ route('web-datadasar.index') }}"
                                            class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-semibold"
                                            style="background: linear-gradient(135deg, #071952, #1a42a9); border: none; text-transform: none !important;">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Tampilkan Semua Data
                                        </a>
                                    </div>
                                @endforelse
                            </div>

                            <!-- Pagination Rapi & Sejajar -->
                            @if ($bps->hasPages())
                                <div class="sd-pagination-bar mt-5">
                                    <div class="sd-pagination-info">
                                        Menampilkan
                                        <strong>{{ $bps->firstItem() }}–{{ $bps->lastItem() }}</strong>
                                        dari <strong>{{ number_format($bps->total()) }}</strong> data
                                    </div>
                                    <div class="sd-pagination">
                                        {{ $bps->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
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
        function toggleSubjekGroup(id, btn, hiddenCount) {
            const el = document.getElementById(id);
            if (!el) return;
            const isOpen = el.classList.toggle('is-open');
            if (btn) {
                btn.textContent = isOpen ?
                    'Sembunyikan' :
                    'Lihat ' + hiddenCount + ' subjek lainnya';
            }
        }

        function redirectWithYear(tahun, baseUrl) {
            if (tahun && tahun.trim() !== '') {
                window.location.href = baseUrl + '?tahun=' + encodeURIComponent(tahun);
            }
        }

        function handleCardLinkClick(event, selectId, baseUrl) {
            const selectEl = document.getElementById(selectId);
            if (selectEl && selectEl.value && selectEl.value.trim() !== '') {
                event.preventDefault();
                window.location.href = baseUrl + '?tahun=' + encodeURIComponent(selectEl.value);
            }
        }
    </script>
@endsection
