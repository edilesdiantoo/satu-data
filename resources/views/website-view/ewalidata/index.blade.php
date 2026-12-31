@extends('website-view.layout.layout')
@section('title', 'Walidata')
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

        .ew-page-wrapper {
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
        .ew-masthead {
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

        .ew-masthead::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #071952 0%, #1a42a9 62%, #f59e0b 100%);
        }

        .ew-masthead::after {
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

        .ew-masthead-inner {
            position: relative;
            z-index: 1;
        }

        .ew-eyebrow {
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

        .ew-eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: var(--jdac-gold, #f59e0b);
        }

        .ew-page-title {
            font-size: clamp(1.45rem, 2.4vw, 1.9rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 8px;
            line-height: 1.25;
        }

        .ew-page-subtitle {
            color: var(--jdac-muted, #475569);
            font-size: 14px;
            line-height: 1.6;
            max-width: 560px;
            margin-bottom: 14px;
        }

        .ew-kpi-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .ew-kpi-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 50px;
            font-variant-numeric: tabular-nums;
            text-transform: none !important;
        }

        .ew-kpi-blue {
            background: #eef4ff;
            border: 1px solid #dbe6ff;
            color: var(--jdac-navy, #071952);
        }

        .ew-kpi-green {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .ew-kpi-gold {
            background: #fef3c7;
            border: 1px solid #fde68a;
            color: #92400e;
        }

        .ew-search-group {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 50px;
            padding: 5px 6px 5px 18px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .ew-search-group:focus-within {
            border-color: var(--jdac-blue, #1a42a9);
            box-shadow: 0 0 0 4px rgba(26, 66, 169, 0.1);
            background: #ffffff;
        }

        .ew-search-group input {
            border: none;
            background: transparent;
            box-shadow: none !important;
            font-size: 14px;
            color: var(--jdac-text, #0f172a);
            padding: 9px 10px;
        }

        .ew-search-group input::placeholder {
            color: #94a3b8;
        }

        .ew-search-btn {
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

        .ew-search-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(26, 66, 169, 0.28);
            color: #ffffff;
        }

        /* Active Filter Chips */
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
               SIDEBAR FILTER BIDANG URUSAN (Sticky & Quick Search)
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

        .bidang-quick-search {
            position: relative;
            margin-bottom: 10px;
        }

        .bidang-quick-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 12.5px;
            pointer-events: none;
        }

        .bidang-quick-search input {
            width: 100%;
            padding: 7px 12px 7px 32px;
            font-size: 12.5px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            color: var(--jdac-text, #0f172a);
        }

        .bidang-quick-search input:focus {
            outline: none;
            border-color: var(--jdac-blue, #1a42a9);
            background: #ffffff;
        }

        .filter-bidang-list {
            display: flex;
            flex-direction: column;
            gap: 2px;
            max-height: 460px;
            overflow-y: auto;
            padding-right: 4px;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        .filter-bidang-list::-webkit-scrollbar {
            width: 5px;
        }

        .filter-bidang-list::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 10px;
        }

        .filter-bidang-item {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 12.5px;
            color: #334155;
            border: 1px solid transparent;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
            margin: 0;
        }

        .filter-bidang-item:hover {
            background-color: #f1f5f9;
            color: var(--jdac-navy, #071952);
        }

        .filter-bidang-item.active {
            background: linear-gradient(90deg, #eef4ff 0%, #f5f8ff 100%);
            border-color: #cfe0ff;
            color: var(--jdac-blue, #1a42a9);
            font-weight: 700;
        }

        .filter-bidang-item input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .filter-bidang-name {
            flex: 1;
            line-height: 1.35;
        }

        .filter-bidang-count {
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 50px;
            background: #f1f5f9;
            color: #64748b;
            font-variant-numeric: tabular-nums;
            flex-shrink: 0;
        }

        .filter-bidang-item.active .filter-bidang-count {
            background: #dbe6ff;
            color: var(--jdac-blue, #1a42a9);
        }

        .filter-empty-note {
            font-size: 12px;
            color: #94a3b8;
            text-align: center;
            padding: 16px 8px;
            display: none;
        }

        /* =========================================================
               TOOLBAR FILTER TAHUN, OPD & EKSPOR
               ========================================================= */
        .ew-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 16px;
            padding: 12px 16px;
            margin-bottom: 18px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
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

        .toolbar-opd-select {
            max-width: 210px;
        }

        .btn-ew-export {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: #065f46;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 10px;
            padding: 6px 13px;
            text-decoration: none;
            white-space: nowrap;
            text-transform: none !important;
            transition: all 0.18s ease;
        }

        .btn-ew-export:hover {
            background: #059669;
            border-color: #059669;
            color: #ffffff;
        }

        /* =========================================================
               KARTU INDIKATOR WALIDATA (Horizontal Catalog)
               ========================================================= */
        .ew-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .ew-card {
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

        .ew-card::before {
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

        .ew-card:hover {
            transform: translateY(-2px);
            border-color: #cbd5e1;
            box-shadow: 0 14px 28px -18px rgba(7, 25, 82, 0.22);
        }

        .ew-card:hover::before {
            transform: scaleY(1);
        }

        .ew-icon-box {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            background: linear-gradient(135deg, #f8fafc 0%, #eef4ff 100%);
            border: 1px solid #dbe6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--jdac-blue, #1a42a9);
            font-size: 1.55rem;
            text-decoration: none;
            transition: transform 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }

        .ew-card:hover .ew-icon-box {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #fbbf24;
            transform: scale(1.04);
        }

        .ew-body {
            flex: 1;
            min-width: 0;
        }

        .ew-badge-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            margin-bottom: 6px;
        }

        .ew-code-badge {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 6px;
            background: #071952;
            color: #fbbf24;
            letter-spacing: 0.3px;
        }

        .ew-bidang-badge {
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

        .ew-verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 50px;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            text-transform: none !important;
        }

        .ew-card-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15.5px;
            font-weight: 700;
            line-height: 1.42;
            letter-spacing: -0.01em;
            color: var(--jdac-navy, #071952);
            margin: 0 0 8px 0;
            word-break: break-word;
        }

        .ew-card-title a {
            color: inherit;
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .ew-card-title a:hover {
            color: var(--jdac-blue, #1a42a9);
        }

        .ew-meta-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            font-size: 12.5px;
            color: #475569;
        }

        .ew-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-variant-numeric: tabular-nums;
        }

        .ew-meta-item i.icon-gold {
            color: #d97706;
        }

        /* Kolom Kanan: Nilai Capaian & Tombol Detail */
        .ew-value-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
            gap: 8px;
            padding-left: 18px;
            border-left: 1px solid #eef2f6;
            flex-shrink: 0;
            min-width: 165px;
            text-align: right;
        }

        .ew-value-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 7px 12px;
            min-width: 130px;
        }

        .ew-value-number {
            font-size: 16px;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            line-height: 1.2;
            font-variant-numeric: tabular-nums;
        }

        .ew-value-unit {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            margin-top: 2px;
        }

        .btn-ew-detail {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 700;
            color: var(--jdac-blue, #1a42a9);
            background: #ffffff;
            border: 1px solid #dbe6ff;
            border-radius: 50px;
            padding: 5px 14px;
            text-decoration: none;
            white-space: nowrap;
            text-transform: none !important;
            transition: all 0.18s ease;
        }

        .btn-ew-detail i {
            transition: transform 0.18s ease;
        }

        .ew-card:hover .btn-ew-detail,
        .btn-ew-detail:hover {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            border-color: #071952;
            color: #ffffff;
        }

        .ew-card:hover .btn-ew-detail i {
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

        .ew-pagination-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .ew-pagination-info {
            font-size: 13px;
            color: #64748b;
            font-variant-numeric: tabular-nums;
        }

        .ew-pagination-info strong {
            color: var(--jdac-navy, #071952);
        }

        .ew-pagination p.small.text-muted,
        .ew-pagination .d-none.d-sm-flex>div:first-child {
            display: none !important;
        }

        .ew-pagination nav,
        .ew-pagination .d-none.d-sm-flex {
            justify-content: flex-end !important;
            width: auto !important;
        }

        .ew-pagination .pagination {
            gap: 6px;
            margin-bottom: 0;
        }

        .ew-pagination .page-link {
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

        .ew-pagination .page-link:hover {
            background: var(--jdac-blue-light, #eef4ff);
            border-color: #bfdbfe;
            color: var(--jdac-blue, #1a42a9);
        }

        .ew-pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            border-color: #071952;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(26, 66, 169, 0.25);
        }

        .ew-pagination .page-item.disabled .page-link {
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

            .filter-bidang-list {
                max-height: 260px;
            }
        }

        @media (max-width: 767.98px) {
            .ew-card {
                flex-wrap: wrap;
                padding: 16px;
                gap: 14px;
            }

            .ew-icon-box {
                width: 48px;
                height: 48px;
                font-size: 1.25rem;
            }

            .ew-value-col {
                width: 100%;
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding-left: 0;
                padding-top: 12px;
                border-left: none;
                border-top: 1px solid #f1f5f9;
                min-width: 0;
                text-align: left;
            }
        }

        @media (max-width: 575.98px) {
            .ew-page-wrapper {
                padding: 20px 0 48px;
            }

            .ew-masthead {
                padding: 22px 18px;
                border-radius: 18px;
                margin-bottom: 20px;
            }

            .ew-masthead::after {
                display: none;
            }

            .ew-search-group {
                border-radius: 14px;
                padding: 8px;
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .ew-search-group .bi-search {
                display: none;
            }

            .ew-search-group input {
                padding: 6px 8px;
            }

            .ew-search-btn {
                width: 100%;
                justify-content: center;
                border-radius: 10px;
            }

            .toolbar-opd-select {
                max-width: 100%;
                width: 100%;
            }

            .ew-card-title {
                font-size: 14px;
            }

            .ew-meta-row {
                gap: 10px;
                font-size: 12px;
            }

            .ew-pagination-bar {
                flex-direction: column;
                justify-content: center;
                text-align: center;
                gap: 12px;
            }
        }
    </style>

    @php
        $selectedJudul = request('judul');
        $selectedBidang = request('bidang');
        $selectedOpd = request('opd');
        $selectedUrut = request('urut', 'kode');
        $selectedRecord = (int) request('record', 20);
        $hasActiveFilter = request()->filled('judul') || request()->filled('bidang') || request()->filled('opd');
        $bidangMap = $bidangList->pluck('nama', 'kode');
    @endphp

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h2>Walidata</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li>Datasets</li>
                        <li>Walidata</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="ew-page-wrapper">
            <div class="container">
                @if (!empty($apiError))
                    <div class="alert alert-warning border-0 rounded-4 shadow-sm d-flex align-items-center gap-3 mb-4"
                        role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-4 text-warning"></i>
                        <div class="flex-grow-1 small">{{ $apiError }}</div>
                        <a href="{{ route('web-ewalidata.index', array_merge(request()->query(), ['refresh' => 1])) }}"
                            class="btn btn-sm btn-outline-dark rounded-pill fw-semibold">
                            <i class="bi bi-arrow-clockwise me-1"></i> Muat Ulang
                        </a>
                    </div>
                @endif

                <form id="form_filter_ewalidata" method="get" action="{{ route('web-ewalidata.index') }}">
                    <!-- Editorial Masthead & Pencarian -->
                    <div class="ew-masthead">
                        <div class="ew-masthead-inner">
                            <div class="row g-4 align-items-center">
                                <div class="col-lg-6">
                                    <span class="ew-eyebrow">Integrasi e-Walidata SIPD RI • Kemendagri</span>
                                    <h1 class="ew-page-title">Data Walidata Daerah</h1>
                                    <p class="ew-page-subtitle">
                                        Data Statistik Sektoral Daerah (DSSD) final Provinsi Jambi yang telah melalui proses
                                        verifikasi Walidata Daerah dan terintegrasi langsung dengan Sistem Informasi
                                        Pemerintahan Daerah (SIPD RI).
                                    </p>
                                    <div class="ew-kpi-row">
                                        <span class="ew-kpi-pill ew-kpi-blue">
                                            <i class="bi bi-database-check text-primary"></i>
                                            {{ number_format($totalAll) }} Indikator ({{ $tahun }})
                                        </span>
                                        <span class="ew-kpi-pill ew-kpi-green">
                                            <i class="bi bi-patch-check-fill"></i>
                                            {{ number_format($totalVerified) }} Terverifikasi
                                        </span>
                                        <span class="ew-kpi-pill ew-kpi-gold">
                                            <i class="bi bi-buildings"></i>
                                            {{ number_format($totalOpd) }} Produsen Data
                                        </span>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="ew-search-group">
                                        <i class="bi bi-search text-muted"></i>
                                        <input type="search" class="form-control" name="judul"
                                            value="{{ $selectedJudul }}"
                                            placeholder="Cari uraian indikator, kode SSD, atau nama OPD..."
                                            aria-label="Cari data Walidata SIPD RI">
                                        <button type="submit" class="ew-search-btn">
                                            <i class="bi bi-search"></i> Cari
                                        </button>
                                    </div>

                                    @if ($hasActiveFilter)
                                        <div class="active-filter-bar">
                                            <span class="text-muted">Filter aktif:</span>
                                            @if (request()->filled('judul'))
                                                <a href="{{ route('web-ewalidata.index', request()->except(['judul', 'page'])) }}"
                                                    class="filter-chip" title="Hapus kata kunci">
                                                    <span>“{{ $selectedJudul }}”</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            @if (request()->filled('bidang') && $bidangMap->has($selectedBidang))
                                                <a href="{{ route('web-ewalidata.index', request()->except(['bidang', 'page'])) }}"
                                                    class="filter-chip" title="Hapus filter bidang">
                                                    <span>{{ \Illuminate\Support\Str::limit($bidangMap->get($selectedBidang), 32, '...') }}</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            @if (request()->filled('opd'))
                                                <a href="{{ route('web-ewalidata.index', request()->except(['opd', 'page'])) }}"
                                                    class="filter-chip" title="Hapus filter OPD">
                                                    <span><i
                                                            class="bi bi-buildings me-1"></i>{{ \Illuminate\Support\Str::limit($selectedOpd, 28, '...') }}</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('web-ewalidata.index', ['tahun' => $tahun]) }}"
                                                class="filter-chip-reset">
                                                Reset semua
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Konten Utama: Sidebar Bidang Urusan + Toolbar & Daftar Indikator -->
                    <div class="row g-4 align-items-start">
                        <!-- Sidebar Filter Urusan / Bidang Pemerintahan -->
                        <aside class="col-lg-3">
                            <div class="filter-sidebar">
                                <button class="filter-mobile-toggle d-lg-none" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#ewBidangCollapse"
                                    aria-expanded="{{ request()->filled('bidang') ? 'true' : 'false' }}"
                                    aria-controls="ewBidangCollapse">
                                    <span>
                                        <i class="bi bi-funnel-fill text-warning me-2"></i>
                                        Filter Urusan / Bidang
                                        @if (request()->filled('bidang'))
                                            <span class="badge bg-primary ms-1">1</span>
                                        @endif
                                    </span>
                                    <i class="bi bi-chevron-down"></i>
                                </button>

                                <div class="collapse d-lg-block {{ request()->filled('bidang') ? 'show' : '' }}"
                                    id="ewBidangCollapse">
                                    <div class="filter-card">
                                        <div class="filter-card-header">
                                            <h2 class="filter-card-title">
                                                <i class="bi bi-funnel-fill"></i>
                                                Urusan / Bidang
                                            </h2>
                                            @if (request()->filled('bidang'))
                                                <a href="{{ route('web-ewalidata.index', request()->except(['bidang', 'page'])) }}"
                                                    class="small text-danger text-decoration-none fw-semibold">
                                                    Reset
                                                </a>
                                            @endif
                                        </div>

                                        <div class="filter-card-body">
                                            <div class="bidang-quick-search">
                                                <i class="bi bi-search"></i>
                                                <input type="text" id="bidangQuickInput"
                                                    placeholder="Saring urusan pemerintahan..."
                                                    aria-label="Saring urusan pemerintahan" autocomplete="off">
                                            </div>

                                            <div class="filter-bidang-list" id="bidangFilterList">
                                                <label
                                                    class="filter-bidang-item {{ empty($selectedBidang) ? 'active' : '' }}"
                                                    for="bidang_all" data-name="semua urusan bidang">
                                                    <input id="bidang_all" name="bidang" value="" type="radio"
                                                        onchange="this.form.submit()"
                                                        {{ empty($selectedBidang) ? 'checked' : '' }}>
                                                    <span class="filter-bidang-name">Semua Urusan</span>
                                                    <span
                                                        class="filter-bidang-count">{{ number_format($totalAll) }}</span>
                                                </label>

                                                @foreach ($bidangList as $bid)
                                                    @php
                                                        $isActive = (string) $selectedBidang === (string) $bid['kode'];
                                                    @endphp
                                                    <label class="filter-bidang-item {{ $isActive ? 'active' : '' }}"
                                                        for="bidang_{{ md5($bid['kode']) }}"
                                                        data-name="{{ mb_strtolower($bid['kode'] . ' ' . $bid['nama']) }}">
                                                        <input id="bidang_{{ md5($bid['kode']) }}" name="bidang"
                                                            value="{{ $bid['kode'] }}" type="radio"
                                                            onchange="this.form.submit()"
                                                            {{ $isActive ? 'checked' : '' }}>
                                                        <span class="filter-bidang-name">
                                                            <strong>{{ $bid['kode'] }}</strong> —
                                                            {{ \Illuminate\Support\Str::title(mb_strtolower(str_replace('URUSAN PEMERINTAHAN BIDANG ', '', $bid['nama']))) }}
                                                        </span>
                                                        <span class="filter-bidang-count">{{ $bid['total'] }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                            <div class="filter-empty-note" id="bidangEmptyNote">
                                                Urusan / bidang tidak ditemukan.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </aside>

                        <!-- Kolom Utama: Toolbar & Daftar Indikator -->
                        <div class="col-lg-9">
                            <div class="ew-toolbar">
                                <div class="toolbar-controls">
                                    <div class="toolbar-select-wrap">
                                        <label for="tahun" class="mb-0">Tahun:</label>
                                        <select name="tahun" id="tahun" class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            @foreach ($availableYears as $yr)
                                                <option value="{{ $yr }}"
                                                    {{ (string) $tahun === (string) $yr ? 'selected' : '' }}>
                                                    {{ $yr }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="toolbar-select-wrap">
                                        <label for="opd" class="mb-0">OPD:</label>
                                        <select name="opd" id="opd"
                                            class="form-select form-select-sm toolbar-opd-select"
                                            onchange="this.form.submit()">
                                            <option value="">Semua Produsen Data</option>
                                            @foreach ($opdList as $opdName)
                                                <option value="{{ $opdName }}"
                                                    {{ $selectedOpd === $opdName ? 'selected' : '' }}>
                                                    {{ $opdName }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="toolbar-select-wrap">
                                        <label for="urut" class="mb-0">Urut:</label>
                                        <select name="urut" id="urut" class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            <option value="kode" {{ $selectedUrut === 'kode' ? 'selected' : '' }}>Kode
                                                SSD</option>
                                            <option value="abjad" {{ $selectedUrut === 'abjad' ? 'selected' : '' }}>Abjad
                                                (A–Z)</option>
                                            <option value="terbaru" {{ $selectedUrut === 'terbaru' ? 'selected' : '' }}>
                                                Verifikasi Terbaru</option>
                                        </select>
                                    </div>

                                    <div class="toolbar-select-wrap">
                                        <label for="record" class="mb-0">Tampil:</label>
                                        <select name="record" id="record" class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            @foreach ([20, 30, 50, 100] as $limit)
                                                <option value="{{ $limit }}"
                                                    {{ $selectedRecord === $limit ? 'selected' : '' }}>
                                                    {{ $limit }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                @if ($datasets->total() > 0)
                                    <a href="{{ route('web-ewalidata.export', request()->only(['tahun', 'judul', 'bidang', 'opd'])) }}"
                                        class="btn-ew-export" title="Unduh hasil filter ke CSV/Excel">
                                        <i class="bi bi-file-earmark-spreadsheet"></i>
                                        Unduh CSV
                                    </a>
                                @endif
                            </div>

                            <!-- Daftar Kartu Indikator Walidata -->
                            <div class="ew-list">
                                @forelse ($datasets as $item)
                                    @php
                                        $kodeIndikator = (string) ($item['kodeindikator'] ?? '');
                                        $detailUrl =
                                            $kodeIndikator !== '' ? route('web-ewalidata.show', $kodeIndikator) : '#';
                                        $uraian = $item['uraian_indikator'] ?? '-';
                                        $satuan = $item['satuan'] ?? '-';
                                        $nilaiRaw = $item['data'] ?? null;
                                        $nilaiFormatted =
                                            $nilaiRaw !== null && $nilaiRaw !== '' && is_numeric($nilaiRaw)
                                                ? number_format(
                                                    (float) $nilaiRaw,
                                                    fmod((float) $nilaiRaw, 1) !== 0.0 ? 2 : 0,
                                                    ',',
                                                    '.',
                                                )
                                                : ($nilaiRaw ?:
                                                '-');
                                        $produsen = $item['produsendata'] ?? 'Perangkat Daerah Provinsi Jambi';
                                        $bidangNama = $item['uraibidang'] ?? '-';
                                        $tglVerifRaw = $item['tanggal_verifikasi_walidata'] ?? null;
                                        $tglVerif = $tglVerifRaw
                                            ? \Carbon\Carbon::parse($tglVerifRaw)->translatedFormat('d M Y')
                                            : 'Belum tercatat';
                                        $isVerified = !empty($tglVerifRaw);
                                    @endphp
                                    <article class="ew-card">
                                        <a href="{{ $detailUrl }}" class="ew-icon-box"
                                            aria-label="Buka detail indikator {{ $uraian }}">
                                            <i class="bi bi-file-earmark-bar-graph"></i>
                                        </a>

                                        <div class="ew-body">
                                            <div class="ew-badge-row">
                                                <span class="ew-code-badge">{{ $kodeIndikator ?: '-' }}</span>
                                                <span class="ew-bidang-badge">
                                                    {{ \Illuminate\Support\Str::limit(\Illuminate\Support\Str::title(mb_strtolower(str_replace('URUSAN PEMERINTAHAN BIDANG ', '', $bidangNama))), 38, '...') }}
                                                </span>
                                                @if ($isVerified)
                                                    <span class="ew-verified-badge">
                                                        <i class="bi bi-patch-check-fill"></i> Final Walidata
                                                    </span>
                                                @endif
                                            </div>

                                            <h3 class="ew-card-title">
                                                <a href="{{ $detailUrl }}">{{ $uraian }}</a>
                                            </h3>

                                            <div class="ew-meta-row">
                                                <span class="ew-meta-item">
                                                    <i class="bi bi-buildings icon-gold"></i>
                                                    {{ $produsen }}
                                                </span>
                                                <span class="ew-meta-item">
                                                    <i class="bi bi-clock-history text-muted"></i>
                                                    Verifikasi: {{ $tglVerif }}
                                                </span>
                                            </div>
                                        </div>

                                        <div class="ew-value-col">
                                            <div class="ew-value-box">
                                                <div class="ew-value-number">{{ $nilaiFormatted }}</div>
                                                <div class="ew-value-unit">{{ $satuan }}</div>
                                            </div>
                                            <a href="{{ $detailUrl }}" class="btn-ew-detail">
                                                Detail <i class="bi bi-arrow-right"></i>
                                            </a>
                                        </div>
                                    </article>
                                @empty
                                    <div class="empty-state-card">
                                        <div class="empty-state-icon">
                                            <i class="bi bi-database-x"></i>
                                        </div>
                                        <h5 class="fw-bold text-dark mb-1">Indikator Walidata tidak ditemukan</h5>
                                        <p class="text-muted small mb-4">
                                            Tidak ada data DSSD final tahun {{ $tahun }} yang sesuai dengan kata
                                            kunci, bidang urusan, atau OPD yang dipilih.
                                        </p>
                                        <a href="{{ route('web-ewalidata.index', ['tahun' => $tahun]) }}"
                                            class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-semibold"
                                            style="background: linear-gradient(135deg, #071952, #1a42a9); border: none; text-transform: none !important;">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Tampilkan Semua Indikator
                                        </a>
                                    </div>
                                @endforelse
                            </div>

                            <!-- Pagination -->
                            @if ($datasets->hasPages())
                                <div class="ew-pagination-bar mt-5">
                                    <div class="ew-pagination-info">
                                        Menampilkan
                                        <strong>{{ $datasets->firstItem() }}–{{ $datasets->lastItem() }}</strong>
                                        dari <strong>{{ number_format($datasets->total()) }}</strong> indikator
                                    </div>
                                    <div class="ew-pagination">
                                        {{ $datasets->links('vendor.pagination.bootstrap-5') }}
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
            // Saring cepat Urusan/Bidang di sidebar (client-side)
            const quickInput = document.getElementById('bidangQuickInput');
            const items = document.querySelectorAll('#bidangFilterList .filter-bidang-item');
            const emptyNote = document.getElementById('bidangEmptyNote');

            if (quickInput && items.length) {
                quickInput.addEventListener('input', function() {
                    const q = this.value.trim().toLowerCase();
                    let visibleCount = 0;

                    items.forEach(item => {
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
