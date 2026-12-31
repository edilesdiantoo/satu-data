@extends('website-view.layout.layout')
@section('title', 'Artikel Provinsi Jambi')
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

        .artikel-page-wrapper {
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
        .artikel-masthead {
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

        /* Aksen garis gradien halus di tepi atas masthead */
        .artikel-masthead::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #071952 0%, #1a42a9 62%, #f59e0b 100%);
        }

        /* Pola titik halus dekoratif di sudut kanan */
        .artikel-masthead::after {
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

        .artikel-masthead-inner {
            position: relative;
            z-index: 1;
        }

        .artikel-eyebrow {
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

        .artikel-eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: var(--jdac-gold, #f59e0b);
        }

        .artikel-page-title {
            font-size: clamp(1.45rem, 2.4vw, 1.9rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 6px;
            line-height: 1.25;
        }

        .artikel-page-subtitle {
            color: var(--jdac-muted, #475569);
            font-size: 14px;
            line-height: 1.6;
            max-width: 520px;
            margin-bottom: 0;
        }

        .artikel-count-pill {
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

        .artikel-search-group {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 50px;
            padding: 5px 6px 5px 18px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .artikel-search-group:focus-within {
            border-color: var(--jdac-blue, #1a42a9);
            box-shadow: 0 0 0 4px rgba(26, 66, 169, 0.1);
            background: #ffffff;
        }

        .artikel-search-group input {
            border: none;
            background: transparent;
            box-shadow: none !important;
            font-size: 14px;
            color: var(--jdac-text, #0f172a);
            padding: 9px 10px;
        }

        .artikel-search-group input::placeholder {
            color: #94a3b8;
        }

        .artikel-search-btn {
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

        .artikel-search-btn:hover {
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
                   SIDEBAR FILTER SEKTOR (Sticky & Sleek)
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
        .artikel-toolbar {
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
                   SPOTLIGHT / ARTIKEL UTAMA (Halaman 1 tanpa filter)
                   ========================================================= */
        .spotlight-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 24px;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 14px 34px -20px rgba(7, 25, 82, 0.18);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .spotlight-card:hover {
            transform: translateY(-3px);
            border-color: #cbd5e1;
            box-shadow: 0 20px 40px -22px rgba(7, 25, 82, 0.25);
        }

        .spotlight-thumb-wrap {
            position: relative;
            height: 100%;
            min-height: 290px;
            overflow: hidden;
            background: #e2e8f0;
        }

        .spotlight-thumb-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
            display: block;
        }

        .spotlight-card:hover .spotlight-thumb-wrap img {
            transform: scale(1.04);
        }

        .spotlight-label-float {
            position: absolute;
            top: 16px;
            left: 16px;
            background: rgba(7, 25, 82, 0.86);
            backdrop-filter: blur(8px);
            color: #fbbf24;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .spotlight-body {
            padding: 28px 30px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .spotlight-title {
            font-size: clamp(1.2rem, 1.9vw, 1.5rem);
            font-weight: 800;
            line-height: 1.35;
            letter-spacing: -0.015em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 12px;
            text-wrap: balance;
        }

        .spotlight-title a {
            color: inherit;
            text-decoration: none;
        }

        .spotlight-title a:hover {
            color: var(--jdac-blue, #1a42a9);
        }

        .spotlight-excerpt {
            font-size: 14px;
            line-height: 1.7;
            color: #475569;
            margin-bottom: 18px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .spotlight-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--jdac-blue-light, #eef4ff);
            color: var(--jdac-blue, #1a42a9);
            font-weight: 700;
            font-size: 13px;
            padding: 8px 16px;
            border-radius: 50px;
            text-decoration: none;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .spotlight-cta i {
            transition: transform 0.2s ease;
        }

        .spotlight-card:hover .spotlight-cta {
            background: var(--jdac-blue, #1a42a9);
            color: #ffffff;
        }

        .spotlight-card:hover .spotlight-cta i {
            transform: translateX(3px);
        }

        /* =========================================================
                   KARTU ARTIKEL GRID (Bersih & Refined)
                   ========================================================= */
        .article-grid-card {
            position: relative;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 18px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 8px 22px -16px rgba(7, 25, 82, 0.14);
        }

        .article-grid-card::after {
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

        .article-grid-card:hover {
            transform: translateY(-5px);
            border-color: #cbd5e1;
            box-shadow: 0 18px 34px -18px rgba(7, 25, 82, 0.22);
        }

        .article-grid-card:hover::after {
            transform: scaleX(1);
        }

        .article-thumb-wrap {
            position: relative;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: linear-gradient(135deg, #e2e8f0, #f1f5f9);
        }

        .article-thumb-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
            display: block;
        }

        .article-grid-card:hover .article-thumb-wrap img {
            transform: scale(1.06);
        }

        .article-thumb-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(7, 25, 82, 0.26) 0%, transparent 45%);
            pointer-events: none;
        }

        .article-readtime-float {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(7, 25, 82, 0.78);
            backdrop-filter: blur(6px);
            color: #ffffff;
            font-size: 10.5px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 50px;
            letter-spacing: 0.2px;
        }

        .article-card-body {
            padding: 18px 18px 16px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .article-sektor-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.2px;
            padding: 3px 10px;
            border-radius: 50px;
            background: #fef3c7;
            color: #92400e;
            margin-bottom: 10px;
        }

        .article-sektor-badge::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #d97706;
        }

        .article-card-title {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.45;
            letter-spacing: -0.01em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 16px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-wrap: pretty;
        }

        .article-card-title a {
            color: inherit;
            text-decoration: none;
        }

        .article-card-title a:hover {
            color: var(--jdac-blue, #1a42a9);
        }

        .article-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
            font-size: 12px;
            font-variant-numeric: tabular-nums;
        }

        .article-date-text {
            color: #64748b;
            font-weight: 500;
        }

        .article-more-link {
            font-weight: 700;
            color: var(--jdac-blue, #1a42a9);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .article-more-link i {
            transition: transform 0.2s ease;
        }

        .article-grid-card:hover .article-more-link {
            color: var(--jdac-navy, #071952);
        }

        .article-grid-card:hover .article-more-link i {
            transform: translateX(3px);
        }

        /* =========================================================
                   EMPTY STATE & PAGINATION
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

        .artikel-pagination .pagination {
            gap: 6px;
            margin-bottom: 0;
        }

        .artikel-pagination .page-link {
            border-radius: 10px !important;
            border: 1px solid #e2e8f0;
            color: var(--jdac-navy, #071952);
            font-size: 13px;
            font-weight: 600;
            padding: 7px 13px;
            min-width: 38px;
            text-align: center;
            transition: all 0.15s ease;
        }

        .artikel-pagination .page-link:hover {
            background: var(--jdac-blue-light, #eef4ff);
            border-color: #bfdbfe;
            color: var(--jdac-blue, #1a42a9);
        }

        .artikel-pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            border-color: #071952;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(26, 66, 169, 0.25);
        }

        .artikel-pagination .page-item.disabled .page-link {
            color: #94a3b8;
            background: #f8fafc;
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

            .spotlight-thumb-wrap {
                min-height: 240px;
            }

            .spotlight-body {
                padding: 22px;
            }
        }

        @media (max-width: 575.98px) {
            .artikel-page-wrapper {
                padding: 20px 0 48px;
            }

            .artikel-masthead {
                padding: 22px 18px;
                border-radius: 18px;
                margin-bottom: 20px;
            }

            .artikel-masthead::after {
                display: none;
            }

            .artikel-count-pill {
                margin-left: 0;
                margin-top: 8px;
            }

            .artikel-search-group {
                border-radius: 14px;
                padding: 8px;
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .artikel-search-group .bi-search {
                display: none;
            }

            .artikel-search-group input {
                padding: 6px 8px;
            }

            .artikel-search-btn {
                width: 100%;
                justify-content: center;
                border-radius: 10px;
            }

            .artikel-toolbar {
                padding: 12px;
            }

            .toolbar-controls {
                width: 100%;
                justify-content: space-between;
            }

            .spotlight-thumb-wrap {
                min-height: 200px;
            }

            .spotlight-body {
                padding: 18px;
            }
        }
    </style>

    @php
        $sektorMap = collect($sektor ?? [])->pluck('nama_sektor', 'id');
        $selectedSektor = request('sektor');
        $selectedJudul = request('judul');
        $selectedUrut = request('urut', 'Terbaru');
        $selectedRecord = (int) request('record', 20);
        $hasActiveFilter = request()->filled('judul') || request()->filled('sektor');
        $isFirstPage = method_exists($artikel, 'currentPage') ? $artikel->currentPage() === 1 : true;
        $showSpotlight = $isFirstPage && !$hasActiveFilter && $artikel->count() >= 4;
        $spotlightItem = $showSpotlight ? $artikel->first() : null;
        $gridItems = $showSpotlight ? $artikel->slice(1) : $artikel;

        $estimateReadTime = function ($item) {
            if (empty($item->isi)) {
                return null;
            }
            $words = str_word_count(strip_tags($item->isi));
            if ($words < 40) {
                return null;
            }
            return max(1, (int) ceil($words / 200));
        };
    @endphp

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Artikel</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li>Informasi</li>
                        <li>Artikel</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="artikel-page-wrapper">
            <div class="container">
                <form role="form" id="form_filter_artikel" method="get" action="{{ route('web-artikel.index') }}">
                    <!-- Editorial Masthead & Pencarian -->
                    <div class="artikel-masthead">
                        <div class="artikel-masthead-inner">
                            <div class="row g-4 align-items-center">
                                <div class="col-lg-6">
                                    <span class="artikel-eyebrow">Informasi & Publikasi</span>
                                    <h1 class="artikel-page-title">
                                        Artikel & Analisis Data
                                        <span class="artikel-count-pill">
                                            <i class="bi bi-journal-richtext text-primary"></i>
                                            {{ number_format($artikel->total()) }} artikel
                                        </span>
                                    </h1>
                                    <p class="artikel-page-subtitle">
                                        Wawasan, kajian ringkas, dan literasi data pembangunan Provinsi Jambi yang
                                        terverifikasi oleh Walidata Daerah.
                                    </p>
                                </div>

                                <div class="col-lg-6">
                                    <div class="artikel-search-group">
                                        <i class="bi bi-search text-muted"></i>
                                        <input type="search" class="form-control" name="judul"
                                            value="{{ $selectedJudul }}" placeholder="Cari judul atau topik artikel..."
                                            aria-label="Cari judul atau topik artikel">
                                        <button type="submit" class="artikel-search-btn">
                                            <i class="bi bi-search"></i> Cari
                                        </button>
                                    </div>

                                    @if ($hasActiveFilter)
                                        <div class="active-filter-bar">
                                            <span class="text-muted">Filter aktif:</span>
                                            @if (request()->filled('judul'))
                                                <a href="{{ route('web-artikel.index', request()->except(['judul', 'page'])) }}"
                                                    class="filter-chip" title="Hapus filter kata kunci">
                                                    <span>“{{ $selectedJudul }}”</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            @if (request()->filled('sektor') && isset($sektorMap[$selectedSektor]))
                                                <a href="{{ route('web-artikel.index', request()->except(['sektor', 'page'])) }}"
                                                    class="filter-chip" title="Hapus filter sektor">
                                                    <span>{{ $sektorMap[$selectedSektor] }}</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('web-artikel.index') }}" class="filter-chip-reset">
                                                Reset semua
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Konten Utama: Sidebar Sektor + Toolbar & Daftar Artikel -->
                    <div class="row g-4 align-items-start">
                        <!-- Sidebar Filter Sektor -->
                        <aside class="col-lg-3">
                            <div class="filter-sidebar">
                                <!-- Tombol Collapse khusus Mobile/Tablet -->
                                <button class="filter-mobile-toggle d-lg-none" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#sektorFilterCollapse"
                                    aria-expanded="{{ request()->filled('sektor') ? 'true' : 'false' }}"
                                    aria-controls="sektorFilterCollapse">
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
                                    id="sektorFilterCollapse">
                                    <div class="filter-card">
                                        <div class="filter-card-header">
                                            <h2 class="filter-card-title">
                                                <i class="bi bi-funnel-fill"></i>
                                                Topik / Sektor
                                            </h2>
                                            @if (request()->filled('sektor'))
                                                <a href="{{ route('web-artikel.index', request()->except(['sektor', 'page'])) }}"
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

                        <!-- Kolom Utama: Toolbar + Spotlight + Grid Artikel -->
                        <div class="col-lg-9">
                            <!-- Toolbar Ringkasan & Pengaturan Urutan -->
                            <div class="artikel-toolbar">
                                <div class="toolbar-info">
                                    @if ($artikel->total() > 0)
                                        Menampilkan
                                        <strong>{{ $artikel->firstItem() ?? 1 }}–{{ $artikel->lastItem() ?? $artikel->count() }}</strong>
                                        dari <strong>{{ number_format($artikel->total()) }}</strong> artikel
                                    @else
                                        Tidak ada artikel yang cocok
                                    @endif
                                </div>

                                <div class="toolbar-controls">
                                    <div class="toolbar-select-wrap">
                                        <label for="urut" class="mb-0">Urutkan:</label>
                                        <select name="urut" id="urut" class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            <option value="Terbaru" {{ $selectedUrut == 'Terbaru' ? 'selected' : '' }}>
                                                Terbaru</option>
                                            <option value="Abjad" {{ $selectedUrut == 'Abjad' ? 'selected' : '' }}>Abjad
                                                (A–Z)</option>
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

                            <!-- Spotlight Artikel Utama (Halaman 1 tanpa filter) -->
                            @if ($spotlightItem)
                                @php
                                    $spotlightSektor =
                                        $sektorMap[$spotlightItem->id_sektor] ??
                                        App\Http\Controllers\WebController\HomeController::getSektor(
                                            $spotlightItem->id_sektor,
                                        );
                                    $spotlightReadTime = $estimateReadTime($spotlightItem);
                                    $spotlightExcerpt = !empty($spotlightItem->isi)
                                        ? \Illuminate\Support\Str::limit(
                                            trim(preg_replace('/\s+/', ' ', strip_tags($spotlightItem->isi))),
                                            190,
                                            '...',
                                        )
                                        : 'Simak ulasan dan analisis data terbaru dari Portal Satu Data Provinsi Jambi selengkapnya.';
                                @endphp
                                <article class="spotlight-card">
                                    <div class="row g-0 align-items-stretch">
                                        <div class="col-md-6">
                                            <a href="{{ route('web-artikel.show', ['id' => $spotlightItem->id, 'slug' => $spotlightItem->slug]) }}"
                                                class="d-block h-100">
                                                <div class="spotlight-thumb-wrap">
                                                    <img src="{{ asset('assets/artikel-thumbnail/' . $spotlightItem->gambar) }}"
                                                        alt="{{ $spotlightItem->judul }}" fetchpriority="high"
                                                        decoding="async"
                                                        onerror="this.src='{{ asset('assets/img/hero-img.png') }}'; this.style.objectFit='contain'; this.style.padding='24px';">
                                                    <span class="spotlight-label-float">
                                                        <i class="bi bi-stars me-1"></i>Pilihan Terbaru
                                                    </span>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="spotlight-body">
                                                <div>
                                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                                        <span
                                                            class="article-sektor-badge mb-0">{{ $spotlightSektor }}</span>
                                                        @if ($spotlightReadTime)
                                                            <span class="text-muted small">
                                                                • ~{{ $spotlightReadTime }} mnt baca
                                                            </span>
                                                        @endif
                                                    </div>

                                                    <h2 class="spotlight-title">
                                                        <a
                                                            href="{{ route('web-artikel.show', ['id' => $spotlightItem->id, 'slug' => $spotlightItem->slug]) }}">
                                                            {{ $spotlightItem->judul }}
                                                        </a>
                                                    </h2>

                                                    <p class="spotlight-excerpt">{{ $spotlightExcerpt }}</p>
                                                </div>

                                                <div
                                                    class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 border-top border-light-subtle">
                                                    <span class="article-date-text small">
                                                        <i class="bi bi-calendar3 me-1"></i>
                                                        {{ optional($spotlightItem->created_at)->format('d M Y') }}
                                                    </span>
                                                    <a href="{{ route('web-artikel.show', ['id' => $spotlightItem->id, 'slug' => $spotlightItem->slug]) }}"
                                                        class="spotlight-cta">
                                                        Baca Artikel <i class="bi bi-arrow-right"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            @endif

                            <!-- Grid Kartu Artikel -->
                            <div class="row g-4">
                                @forelse ($gridItems as $item)
                                    @php
                                        $namaSektor =
                                            $sektorMap[$item->id_sektor] ??
                                            App\Http\Controllers\WebController\HomeController::getSektor(
                                                $item->id_sektor,
                                            );
                                        $readTime = $estimateReadTime($item);
                                    @endphp
                                    <div class="col-12 col-sm-6 col-xl-4 d-flex">
                                        <article class="article-grid-card w-100">
                                            <div class="article-thumb-wrap">
                                                <a
                                                    href="{{ route('web-artikel.show', ['id' => $item->id, 'slug' => $item->slug]) }}">
                                                    <img src="{{ asset('assets/artikel-thumbnail/' . $item->gambar) }}"
                                                        alt="{{ $item->judul }}" loading="lazy" decoding="async"
                                                        onerror="this.src='{{ asset('assets/img/hero-img.png') }}'; this.style.objectFit='contain'; this.style.padding='16px';">
                                                    <div class="article-thumb-scrim"></div>
                                                </a>
                                                @if ($readTime)
                                                    <span class="article-readtime-float">
                                                        ~{{ $readTime }} mnt baca
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="article-card-body">
                                                <div>
                                                    <span class="article-sektor-badge">{{ $namaSektor }}</span>
                                                    <h3 class="article-card-title">
                                                        <a
                                                            href="{{ route('web-artikel.show', ['id' => $item->id, 'slug' => $item->slug]) }}">
                                                            {{ \Illuminate\Support\Str::limit($item->judul, 82, '...') }}
                                                        </a>
                                                    </h3>
                                                </div>

                                                <div class="article-card-footer">
                                                    <span class="article-date-text">
                                                        <i class="bi bi-calendar3 me-1"></i>
                                                        {{ optional($item->created_at)->format('d M Y') }}
                                                    </span>
                                                    <a href="{{ route('web-artikel.show', ['id' => $item->id, 'slug' => $item->slug]) }}"
                                                        class="article-more-link">
                                                        Baca <i class="bi bi-arrow-right"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                @empty
                                    @if (!$spotlightItem)
                                        <div class="col-12">
                                            <div class="empty-state-card">
                                                <div class="empty-state-icon">
                                                    <i class="bi bi-journal-x"></i>
                                                </div>
                                                <h5 class="fw-bold text-dark mb-1">Artikel tidak ditemukan</h5>
                                                <p class="text-muted small mb-4">
                                                    Tidak ada artikel yang sesuai dengan pencarian atau sektor yang dipilih.
                                                    Coba kata kunci yang lebih umum.
                                                </p>
                                                <a href="{{ route('web-artikel.index') }}"
                                                    class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-semibold"
                                                    style="background: linear-gradient(135deg, #071952, #1a42a9); border: none;">
                                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Tampilkan Semua
                                                    Artikel
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                @endforelse
                            </div>

                            <!-- Pagination -->
                            @if ($artikel->hasPages())
                                <div class="artikel-pagination-bar mt-5">
                                    <div class="artikel-pagination-info">
                                        Menampilkan
                                        <strong>{{ $artikel->firstItem() }}–{{ $artikel->lastItem() }}</strong>
                                        dari <strong>{{ number_format($artikel->total()) }}</strong> artikel
                                    </div>
                                    <div class="artikel-pagination">
                                        {{ $artikel->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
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
            // Pencarian cepat khusus daftar sektor di sidebar (client-side, tanpa reload)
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
