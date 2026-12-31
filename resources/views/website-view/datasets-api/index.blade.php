@extends('website-view.layout.layout')
@section('title', 'Statistik API Sektoral')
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

        .api-page-wrapper {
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
        .api-masthead {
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

        .api-masthead::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #071952 0%, #1a42a9 62%, #f59e0b 100%);
        }

        .api-masthead::after {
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

        .api-masthead-inner {
            position: relative;
            z-index: 1;
        }

        .api-eyebrow {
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

        .api-eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: var(--jdac-gold, #f59e0b);
        }

        .api-page-title {
            font-size: clamp(1.45rem, 2.4vw, 1.9rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 6px;
            line-height: 1.25;
        }

        .api-count-pill {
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

        .api-page-subtitle {
            color: var(--jdac-muted, #475569);
            font-size: 14px;
            line-height: 1.6;
            max-width: 540px;
            margin-bottom: 0;
        }

        .api-search-group {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 50px;
            padding: 5px 6px 5px 18px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .api-search-group:focus-within {
            border-color: var(--jdac-blue, #1a42a9);
            box-shadow: 0 0 0 4px rgba(26, 66, 169, 0.1);
            background: #ffffff;
        }

        .api-search-group input {
            border: none;
            background: transparent;
            box-shadow: none !important;
            font-size: 14px;
            color: var(--jdac-text, #0f172a);
            padding: 9px 10px;
        }

        .api-search-group input::placeholder {
            color: #94a3b8;
        }

        .api-search-btn {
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

        .api-search-btn:hover {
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
            text-transform: none !important;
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
            max-height: 440px;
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
        .api-toolbar {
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
               KARTU LAYANAN REST API (Horizontal Catalog)
               ========================================================= */
        .api-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .api-card {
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

        .api-card::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 4px;
            background: linear-gradient(180deg, #1a42a9 0%, #f59e0b 100%);
            transform: scaleY(0);
            transform-origin: top;
            transition: transform 0.24s ease;
        }

        .api-card:hover {
            transform: translateY(-2px);
            border-color: #cbd5e1;
            box-shadow: 0 14px 28px -18px rgba(7, 25, 82, 0.22);
        }

        .api-card:hover::before {
            transform: scaleY(1);
        }

        .api-icon-box {
            width: 66px;
            height: 66px;
            border-radius: 16px;
            background: linear-gradient(135deg, #f8fafc 0%, #eef4ff 100%);
            border: 1px solid #dbe6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            flex-shrink: 0;
            transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }

        .api-card:hover .api-icon-box {
            background: #eef4ff;
            border-color: #bfdbfe;
            transform: scale(1.04);
        }

        .api-icon-box img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }

        .api-icon-fallback {
            font-size: 1.75rem;
            color: var(--jdac-blue, #1a42a9);
        }

        .api-body {
            flex: 1;
            min-width: 0;
        }

        .api-badge-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 7px;
        }

        .api-method-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.4px;
            padding: 3px 10px;
            border-radius: 50px;
            background: #071952;
            color: #fbbf24;
            text-transform: uppercase !important;
        }

        .api-access-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.3px;
            padding: 3px 10px;
            border-radius: 50px;
            text-transform: uppercase !important;
        }

        .api-access-public {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .api-access-private {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }

        .api-sektor-badge {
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

        .api-sektor-badge::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--jdac-blue, #1a42a9);
        }

        .api-card-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15.5px;
            font-weight: 700;
            line-height: 1.42;
            letter-spacing: -0.01em;
            color: var(--jdac-navy, #071952);
            margin: 0 0 9px 0;
            word-break: break-word;
            text-wrap: pretty;
        }

        .api-card-title a {
            color: inherit;
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .api-card-title a:hover {
            color: var(--jdac-blue, #1a42a9);
        }

        .api-meta-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            font-size: 12.5px;
            color: #475569;
        }

        .api-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .api-meta-item i.icon-gold {
            color: #d97706;
        }

        .api-meta-item i.icon-muted {
            color: #94a3b8;
        }

        /* Kolom Kanan: Tanggal & Tombol Dokumentasi API */
        .api-action-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
            gap: 10px;
            padding-left: 18px;
            border-left: 1px solid #eef2f6;
            flex-shrink: 0;
            min-width: 178px;
        }

        .api-date-label {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .btn-api-docs {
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

        .btn-api-docs i {
            transition: transform 0.18s ease;
        }

        .api-card:hover .btn-api-docs,
        .btn-api-docs:hover {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            border-color: #071952;
            color: #ffffff;
        }

        .api-card:hover .btn-api-docs i {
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
            background: var(--jdac-blue-light, #eef4ff);
            color: var(--jdac-blue, #1a42a9);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.9rem;
            margin-bottom: 16px;
        }

        .api-pagination-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .api-pagination-info {
            font-size: 13px;
            color: #64748b;
            font-variant-numeric: tabular-nums;
        }

        .api-pagination-info strong {
            color: var(--jdac-navy, #071952);
        }

        .api-pagination p.small.text-muted,
        .api-pagination .d-none.d-sm-flex>div:first-child {
            display: none !important;
        }

        .api-pagination nav,
        .api-pagination .d-none.d-sm-flex {
            justify-content: flex-end !important;
            width: auto !important;
        }

        .api-pagination .pagination {
            gap: 6px;
            margin-bottom: 0;
        }

        .api-pagination .page-link {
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

        .api-pagination .page-link:hover {
            background: var(--jdac-blue-light, #eef4ff);
            border-color: #bfdbfe;
            color: var(--jdac-blue, #1a42a9);
        }

        .api-pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            border-color: #071952;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(26, 66, 169, 0.25);
        }

        .api-pagination .page-item.disabled .page-link {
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

        @media (max-width: 767.98px) {
            .api-card {
                flex-wrap: wrap;
                padding: 16px;
                gap: 14px;
            }

            .api-icon-box {
                width: 54px;
                height: 54px;
                border-radius: 12px;
                padding: 8px;
            }

            .api-action-col {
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
            .api-page-wrapper {
                padding: 20px 0 48px;
            }

            .api-masthead {
                padding: 22px 18px;
                border-radius: 18px;
                margin-bottom: 20px;
            }

            .api-masthead::after {
                display: none;
            }

            .api-count-pill {
                margin-left: 0;
                margin-top: 8px;
            }

            .api-search-group {
                border-radius: 14px;
                padding: 8px;
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .api-search-group .bi-search {
                display: none;
            }

            .api-search-group input {
                padding: 6px 8px;
            }

            .api-search-btn {
                width: 100%;
                justify-content: center;
                border-radius: 10px;
            }

            .api-toolbar {
                padding: 12px;
            }

            .toolbar-controls {
                width: 100%;
                justify-content: space-between;
            }

            .api-card-title {
                font-size: 14px;
            }

            .api-meta-row {
                gap: 10px;
                font-size: 12px;
            }

            .api-pagination-bar {
                flex-direction: column;
                justify-content: center;
                text-align: center;
                gap: 12px;
            }
        }
    </style>

    @php
        $resolvedSektorMap = isset($sektorMap)
            ? collect($sektorMap)
            : collect($sektor ?? [])->pluck('nama_sektor', 'id');

        $selectedJudul = request('judul');
        $selectedSektor = request('sektor');
        $selectedUrut = request('urut', 'terbaru');
        $selectedRecord = (int) request('record', 20);
        $hasActiveFilter = request()->filled('judul') || request()->filled('sektor');
    @endphp

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Statistik API Sektoral</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li>Datasets</li>
                        <li>API Statistik Sektoral</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="api-page-wrapper">
            <div class="container">
                <form role="form" id="form_filter_api" method="get" action="{{ route('web-datasets-api.index') }}">
                    <!-- Editorial Masthead & Pencarian -->
                    <div class="api-masthead">
                        <div class="api-masthead-inner">
                            <div class="row g-4 align-items-center">
                                <div class="col-lg-6">
                                    <span class="api-eyebrow">Integrasi Data Terbuka</span>
                                    <h1 class="api-page-title">
                                        Statistik API Sektoral
                                        <span class="api-count-pill">
                                            <i class="bi bi-code-slash text-primary"></i>
                                            {{ number_format($datasets->total()) }} endpoint
                                        </span>
                                    </h1>
                                    <p class="api-page-subtitle">
                                        Katalog layanan REST API berformat JSON dari Perangkat Daerah Provinsi Jambi untuk
                                        mendukung integrasi sistem antarinstansi dan pengembangan aplikasi berbasis data.
                                    </p>
                                </div>

                                <div class="col-lg-6">
                                    <div class="api-search-group">
                                        <i class="bi bi-search text-muted"></i>
                                        <input type="search" class="form-control" name="judul"
                                            value="{{ $selectedJudul }}"
                                            placeholder="Cari nama dataset API atau nama OPD..."
                                            aria-label="Cari statistik API sektoral atau nama OPD">
                                        <button type="submit" class="api-search-btn">
                                            <i class="bi bi-search"></i> Cari
                                        </button>
                                    </div>

                                    @if ($hasActiveFilter)
                                        <div class="active-filter-bar">
                                            <span class="text-muted">Filter aktif:</span>
                                            @if (request()->filled('judul'))
                                                <a href="{{ route('web-datasets-api.index', request()->except(['judul', 'page'])) }}"
                                                    class="filter-chip" title="Hapus filter kata kunci">
                                                    <span>“{{ $selectedJudul }}”</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            @if (request()->filled('sektor') && $resolvedSektorMap->has($selectedSektor))
                                                <a href="{{ route('web-datasets-api.index', request()->except(['sektor', 'page'])) }}"
                                                    class="filter-chip" title="Hapus filter sektor">
                                                    <span>{{ $resolvedSektorMap->get($selectedSektor) }}</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('web-datasets-api.index') }}" class="filter-chip-reset">
                                                Reset semua
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Konten Utama: Sidebar Sektor + Toolbar & Daftar API -->
                    <div class="row g-4 align-items-start">
                        <!-- Sidebar Filter Sektor -->
                        <aside class="col-lg-3">
                            <div class="filter-sidebar">
                                <!-- Tombol Collapse khusus Mobile/Tablet -->
                                <button class="filter-mobile-toggle d-lg-none" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#apiFilterCollapse"
                                    aria-expanded="{{ request()->filled('sektor') ? 'true' : 'false' }}"
                                    aria-controls="apiFilterCollapse">
                                    <span>
                                        <i class="bi bi-funnel-fill text-warning me-2"></i>
                                        Filter Sektor
                                        @if (request()->filled('sektor') && $resolvedSektorMap->has($selectedSektor))
                                            <span class="badge bg-primary ms-1">1</span>
                                        @endif
                                    </span>
                                    <i class="bi bi-chevron-down"></i>
                                </button>

                                <div class="collapse d-lg-block {{ request()->filled('sektor') ? 'show' : '' }}"
                                    id="apiFilterCollapse">
                                    <div class="filter-card">
                                        <div class="filter-card-header">
                                            <h2 class="filter-card-title">
                                                <i class="bi bi-funnel-fill"></i>
                                                Filter Sektor
                                            </h2>
                                            @if (request()->filled('sektor'))
                                                <a href="{{ route('web-datasets-api.index', request()->except(['sektor', 'page'])) }}"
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

                        <!-- Kolom Utama: Toolbar & Daftar Kartu API -->
                        <div class="col-lg-9">
                            <div class="api-toolbar">
                                <div class="toolbar-info">
                                    @if ($datasets->total() > 0)
                                        Menampilkan
                                        <strong>{{ $datasets->firstItem() ?? 1 }}–{{ $datasets->lastItem() ?? $datasets->count() }}</strong>
                                        dari <strong>{{ number_format($datasets->total()) }}</strong> layanan API
                                    @else
                                        Tidak ada layanan API yang cocok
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
                                            <option value="terpopuler"
                                                {{ $selectedUrut == 'terpopuler' ? 'selected' : '' }}>Terpopuler</option>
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

                            <!-- Daftar Endpoint REST API -->
                            <div class="api-list">
                                @forelse ($datasets as $item)
                                    @php
                                        $slug = \Illuminate\Support\Str::slug($item->judul);
                                        $detailUrl = route('web-datasets-api.show', [$item->id, $slug]);
                                        $opdName = $item->opd->nama_opd ?? ($item->dataset->nama_opd ?? '-');
                                        $isPublic = $item->sifat_datasets === 'PUBLIK';
                                        $updatedLabel = !empty($item->updated_at)
                                            ? \Carbon\Carbon::parse($item->updated_at)->format('d M Y')
                                            : '-';

                                        $namaSektor = null;
                                        if (is_object($item->sektor) && !empty($item->sektor->nama_sektor)) {
                                            $namaSektor = $item->sektor->nama_sektor;
                                        } elseif (!empty($item->id_sektor)) {
                                            $namaSektor =
                                                $resolvedSektorMap->get($item->id_sektor) ??
                                                \App\Http\Controllers\WebController\WebDatasetsController::getSektor(
                                                    $item->id_sektor,
                                                );
                                        } elseif (is_string($item->sektor) && $item->sektor !== '') {
                                            $namaSektor = $resolvedSektorMap->get($item->sektor, $item->sektor);
                                        }
                                    @endphp
                                    <article class="api-card">
                                        <a href="{{ $detailUrl }}" class="api-icon-box"
                                            aria-label="Buka dokumentasi API {{ $item->judul }}">
                                            <img src="{{ asset('assets/dataicon.png') }}"
                                                alt="API Dataset {{ $item->judul }}" loading="lazy" decoding="async"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                            <i class="bi bi-braces api-icon-fallback" style="display: none;"
                                                aria-hidden="true"></i>
                                        </a>

                                        <div class="api-body">
                                            <div class="api-badge-row">
                                                <span class="api-method-badge">
                                                    <i class="bi bi-code-slash"></i>
                                                    GET JSON
                                                </span>

                                                @if ($isPublic)
                                                    <span class="api-access-badge api-access-public">
                                                        <i class="bi bi-globe2"></i>
                                                        PUBLIK
                                                    </span>
                                                @else
                                                    <span class="api-access-badge api-access-private">
                                                        <i class="bi bi-lock-fill"></i>
                                                        PRIVATE
                                                    </span>
                                                @endif

                                                @if (!empty($namaSektor) && $namaSektor !== '-')
                                                    <span class="api-sektor-badge">{{ $namaSektor }}</span>
                                                @endif
                                            </div>

                                            <h3 class="api-card-title">
                                                <a href="{{ $detailUrl }}">{{ $item->judul }}</a>
                                            </h3>

                                            <div class="api-meta-row">
                                                <span class="api-meta-item">
                                                    <i class="bi bi-buildings icon-gold"></i>
                                                    {{ $opdName }}
                                                </span>
                                                <span class="api-meta-item">
                                                    <i class="bi bi-filetype-json icon-muted"></i>
                                                    Format JSON
                                                </span>
                                            </div>
                                        </div>

                                        <div class="api-action-col">
                                            <span class="api-date-label" title="Tanggal pembaruan">
                                                <i class="bi bi-clock-history"></i>
                                                {{ $updatedLabel }}
                                            </span>
                                            <a href="{{ $detailUrl }}" class="btn-api-docs">
                                                Dokumentasi API <i class="bi bi-arrow-right"></i>
                                            </a>
                                        </div>
                                    </article>
                                @empty
                                    <div class="empty-state-card">
                                        <div class="empty-state-icon">
                                            <i class="bi bi-braces"></i>
                                        </div>
                                        <h5 class="fw-bold text-dark mb-1">
                                            {{ $hasActiveFilter ? 'Layanan API tidak ditemukan' : 'Belum ada layanan REST API dataset yang tersedia' }}
                                        </h5>
                                        <p class="text-muted small mb-4">
                                            {{ $hasActiveFilter ? 'Tidak ada endpoint API yang sesuai dengan kata kunci atau sektor yang dipilih.' : 'Silakan periksa kembali secara berkala untuk pembaruan endpoint terbaru.' }}
                                        </p>
                                        @if ($hasActiveFilter)
                                            <a href="{{ route('web-datasets-api.index') }}"
                                                class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-semibold"
                                                style="background: linear-gradient(135deg, #071952, #1a42a9); border: none; text-transform: none !important;">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Tampilkan Semua API
                                            </a>
                                        @endif
                                    </div>
                                @endforelse
                            </div>

                            <!-- Pagination Rapi & Sejajar -->
                            @if ($datasets->hasPages())
                                <div class="api-pagination-bar mt-5">
                                    <div class="api-pagination-info">
                                        Menampilkan
                                        <strong>{{ $datasets->firstItem() }}–{{ $datasets->lastItem() }}</strong>
                                        dari <strong>{{ number_format($datasets->total()) }}</strong> layanan API
                                    </div>
                                    <div class="api-pagination">
                                        {{ $datasets->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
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
