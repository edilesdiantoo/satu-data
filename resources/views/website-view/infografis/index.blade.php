@extends('website-view.layout.layout')
@section('title', 'Infografis Provinsi Jambi')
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

        .info-page-wrapper {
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
        .info-masthead {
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

        .info-masthead::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #071952 0%, #1a42a9 62%, #f59e0b 100%);
        }

        .info-masthead::after {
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

        .info-masthead-inner {
            position: relative;
            z-index: 1;
        }

        .info-eyebrow {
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

        .info-eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: var(--jdac-gold, #f59e0b);
        }

        .info-page-title {
            font-size: clamp(1.45rem, 2.4vw, 1.9rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 6px;
            line-height: 1.25;
        }

        .info-count-pill {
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

        .info-page-subtitle {
            color: var(--jdac-muted, #475569);
            font-size: 14px;
            line-height: 1.6;
            max-width: 540px;
            margin-bottom: 0;
        }

        .info-search-group {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 50px;
            padding: 5px 6px 5px 18px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .info-search-group:focus-within {
            border-color: var(--jdac-blue, #1a42a9);
            box-shadow: 0 0 0 4px rgba(26, 66, 169, 0.1);
            background: #ffffff;
        }

        .info-search-group input {
            border: none;
            background: transparent;
            box-shadow: none !important;
            font-size: 14px;
            color: var(--jdac-text, #0f172a);
            padding: 9px 10px;
        }

        .info-search-group input::placeholder {
            color: #94a3b8;
        }

        .info-search-btn {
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

        .info-search-btn:hover {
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
        .info-toolbar {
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
               KARTU INFOGRAFIS GALERI MODERN
               ========================================================= */
        .infog-card {
            position: relative;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 18px;
            overflow: hidden;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            text-align: left;
            padding: 0;
            cursor: pointer;
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 8px 22px -16px rgba(7, 25, 82, 0.14);
        }

        .infog-card::after {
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

        .infog-card:hover {
            transform: translateY(-5px);
            border-color: #cbd5e1;
            box-shadow: 0 18px 34px -18px rgba(7, 25, 82, 0.22);
        }

        .infog-card:hover::after {
            transform: scaleX(1);
        }

        .infog-thumb-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 3 / 4;
            overflow: hidden;
            background: linear-gradient(135deg, #eef4ff, #e2e8f0);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .infog-thumb-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .infog-card:hover .infog-thumb-wrap img {
            transform: scale(1.05);
        }

        .infog-thumb-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(7, 25, 82, 0.55) 0%, rgba(7, 25, 82, 0.08) 42%, transparent 100%);
            opacity: 0;
            transition: opacity 0.25s ease;
            pointer-events: none;
        }

        .infog-card:hover .infog-thumb-scrim {
            opacity: 1;
        }

        .infog-thumb-fallback {
            font-size: 2.5rem;
            color: var(--jdac-blue, #1a42a9);
            opacity: 0.55;
        }

        .infog-type-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 2;
            background: rgba(7, 25, 82, 0.84);
            backdrop-filter: blur(6px);
            color: var(--jdac-gold-bright, #fbbf24);
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 3px 9px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .infog-zoom-cue {
            position: absolute;
            bottom: 12px;
            right: 12px;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(255, 255, 255, 0.95);
            color: var(--jdac-navy, #071952);
            font-size: 11px;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 50px;
            box-shadow: 0 4px 12px rgba(7, 25, 82, 0.24);
            transform: translateY(6px);
            opacity: 0;
            transition: transform 0.22s ease, opacity 0.22s ease;
        }

        .infog-card:hover .infog-zoom-cue {
            transform: translateY(0);
            opacity: 1;
        }

        .infog-card-body {
            padding: 14px 15px 13px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            width: 100%;
        }

        .infog-sektor-badge {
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
            margin-bottom: 8px;
            max-width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .infog-sektor-badge::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--jdac-blue, #1a42a9);
            flex-shrink: 0;
        }

        .infog-card-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            line-height: 1.45;
            letter-spacing: -0.01em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            word-break: break-word;
            text-wrap: pretty;
        }

        .infog-card:hover .infog-card-title {
            color: var(--jdac-blue, #1a42a9);
        }

        .infog-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
            font-size: 11.5px;
            gap: 8px;
        }

        .infog-meta-text {
            color: #64748b;
            font-weight: 500;
            font-variant-numeric: tabular-nums;
        }

        .infog-view-link {
            font-weight: 700;
            color: var(--jdac-blue, #1a42a9);
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }

        .infog-card:hover .infog-view-link {
            color: var(--jdac-navy, #071952);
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

        .info-pagination-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .info-pagination-info {
            font-size: 13px;
            color: #64748b;
            font-variant-numeric: tabular-nums;
        }

        .info-pagination-info strong {
            color: var(--jdac-navy, #071952);
        }

        .info-pagination p.small.text-muted,
        .info-pagination .d-none.d-sm-flex>div:first-child {
            display: none !important;
        }

        .info-pagination nav,
        .info-pagination .d-none.d-sm-flex {
            justify-content: flex-end !important;
            width: auto !important;
        }

        .info-pagination .pagination {
            gap: 6px;
            margin-bottom: 0;
        }

        .info-pagination .page-link {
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

        .info-pagination .page-link:hover {
            background: var(--jdac-blue-light, #eef4ff);
            border-color: #bfdbfe;
            color: var(--jdac-blue, #1a42a9);
        }

        .info-pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            border-color: #071952;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(26, 66, 169, 0.25);
        }

        .info-pagination .page-item.disabled .page-link {
            color: #94a3b8;
            background: #f8fafc;
            border-color: #e2e8f0;
        }

        /* =========================================================
               MODAL PRATINJAU & MODAL BAGIKAN (TUNGGAL & REUSABLE)
               ========================================================= */
        .infog-modal .modal-content {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(4, 16, 56, 0.28);
        }

        .infog-modal .modal-header {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            border-bottom: 3px solid var(--jdac-gold, #f59e0b);
            padding: 16px 22px;
        }

        .infog-modal .modal-header .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
            opacity: 0.85;
        }

        .infog-modal .modal-header .btn-close:hover {
            opacity: 1;
        }

        .infog-modal-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-top: 6px;
        }

        .infog-modal-stage {
            background: #f1f5f9;
            padding: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 280px;
        }

        .infog-modal-stage img {
            max-width: 100%;
            max-height: 70vh;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 10px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.16);
            background: #ffffff;
        }

        .infog-modal-footer {
            background: #ffffff;
            border-top: 1px solid #eef2f6;
            padding: 14px 22px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .btn-modal-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 9px 20px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .btn-modal-primary:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(26, 66, 169, 0.3);
        }

        .btn-modal-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #ffffff;
            color: var(--jdac-navy, #071952);
            border: 1px solid #cbd5e1;
            border-radius: 50px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.18s ease;
        }

        .btn-modal-outline:hover {
            border-color: var(--jdac-blue, #1a42a9);
            color: var(--jdac-blue, #1a42a9);
            background: var(--jdac-blue-light, #eef4ff);
        }

        /* Share Modal berada di atas Preview Modal */
        #share_modal {
            z-index: 1065;
        }

        .citation-box {
            background: #f8fafc;
            border: 1px solid #dbe6ff;
            border-left: 4px solid var(--jdac-blue, #1a42a9);
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 13px;
            line-height: 1.6;
            color: #1e293b;
            word-break: break-word;
        }

        .social-share-row {
            display: flex;
            justify-content: center;
            gap: 18px;
            padding-top: 6px;
        }

        .social-share-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            color: #475569;
            font-size: 11.5px;
            font-weight: 600;
            transition: transform 0.18s ease;
        }

        .social-share-item:hover {
            transform: translateY(-2px);
            color: var(--jdac-navy, #071952);
        }

        .social-icon-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.2rem;
            box-shadow: 0 6px 14px -4px rgba(15, 23, 42, 0.25);
        }

        .social-fb {
            background: #1877f2;
        }

        .social-x {
            background: #0f172a;
        }

        .social-wa {
            background: #16a34a;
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
            .info-page-wrapper {
                padding: 20px 0 48px;
            }

            .info-masthead {
                padding: 22px 18px;
                border-radius: 18px;
                margin-bottom: 20px;
            }

            .info-masthead::after {
                display: none;
            }

            .info-count-pill {
                margin-left: 0;
                margin-top: 8px;
            }

            .info-search-group {
                border-radius: 14px;
                padding: 8px;
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .info-search-group .bi-search {
                display: none;
            }

            .info-search-group input {
                padding: 6px 8px;
            }

            .info-search-btn {
                width: 100%;
                justify-content: center;
                border-radius: 10px;
            }

            .info-toolbar {
                padding: 12px;
            }

            .toolbar-controls {
                width: 100%;
                justify-content: space-between;
            }

            .infog-card {
                border-radius: 14px;
            }

            .infog-card-body {
                padding: 11px 12px;
            }

            .infog-card-title {
                font-size: 12.5px;
                margin-bottom: 8px;
            }

            .infog-sektor-badge {
                font-size: 9.5px;
                padding: 2px 8px;
            }

            .infog-meta-text {
                display: none;
            }

            .infog-modal-footer {
                flex-direction: column;
                align-items: stretch;
            }

            .infog-modal-footer .d-flex {
                flex-direction: column;
                width: 100%;
            }

            .infog-modal-footer .btn-modal-primary,
            .infog-modal-footer .btn-modal-outline {
                width: 100%;
            }

            .info-pagination-bar {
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
        $defaultRecord = method_exists($infografis, 'perPage') ? (int) $infografis->perPage() : 20;
        $selectedRecord = (int) request('record', $defaultRecord);
        $totalInfografis = method_exists($infografis, 'total') ? $infografis->total() : $infografis->count();
        $hasActiveFilter = request()->filled('judul') || request()->filled('sektor');

        $selectedPayload = null;
        if (!empty($selectedInfographic)) {
            $selExt = pathinfo($selectedInfographic->gambar ?? '', PATHINFO_EXTENSION) ?: 'jpg';
            $selectedPayload = [
                'id' => $selectedInfographic->id,
                'judul' => $selectedInfographic->judul,
                'sektor' =>
                    $sektorMap[$selectedInfographic->id_sektor] ??
                    \App\Http\Controllers\WebController\HomeController::getSektor($selectedInfographic->id_sektor),
                'img' => asset('assets/infografis/' . $selectedInfographic->gambar),
                'filename' =>
                    \Illuminate\Support\Str::slug(
                        $selectedInfographic->judul ?: 'infografis-' . $selectedInfographic->id,
                    ) .
                    '.' .
                    $selExt,
                'updatedAt' => optional($selectedInfographic->updated_at)->toIso8601String() ?? '',
                'updatedLabel' => optional($selectedInfographic->updated_at)->format('d M Y') ?? '',
                'shareUrl' => route('web-infografis.index', ['id' => $selectedInfographic->id]),
            ];
        }
    @endphp

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Infografis</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li>Informasi</li>
                        <li>Infografis</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="info-page-wrapper">
            <div class="container">
                <form role="form" id="form_filter_infografis" method="get" action="{{ route('web-infografis.index') }}">
                    <!-- Editorial Masthead & Pencarian -->
                    <div class="info-masthead">
                        <div class="info-masthead-inner">
                            <div class="row g-4 align-items-center">
                                <div class="col-lg-6">
                                    <span class="info-eyebrow">Informasi & Publikasi</span>
                                    <h1 class="info-page-title">
                                        Galeri Infografis
                                        <span class="info-count-pill">
                                            <i class="bi bi-images text-primary"></i>
                                            {{ number_format($totalInfografis) }} infografis
                                        </span>
                                    </h1>
                                    <p class="info-page-subtitle">
                                        Sajian ringkasan data dan indikator pembangunan Provinsi Jambi dalam format visual
                                        yang ringkas, jelas, dan mudah dibagikan.
                                    </p>
                                </div>

                                <div class="col-lg-6">
                                    <div class="info-search-group">
                                        <i class="bi bi-search text-muted"></i>
                                        <input type="search" class="form-control" name="judul"
                                            value="{{ $selectedJudul }}" placeholder="Cari judul atau topik infografis..."
                                            aria-label="Cari judul atau topik infografis">
                                        <button type="submit" class="info-search-btn">
                                            <i class="bi bi-search"></i> Cari
                                        </button>
                                    </div>

                                    @if ($hasActiveFilter)
                                        <div class="active-filter-bar">
                                            <span class="text-muted">Filter aktif:</span>
                                            @if (request()->filled('judul'))
                                                <a href="{{ route('web-infografis.index', request()->except(['judul', 'page', 'id'])) }}"
                                                    class="filter-chip" title="Hapus filter kata kunci">
                                                    <span>“{{ $selectedJudul }}”</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            @if (request()->filled('sektor') && isset($sektorMap[$selectedSektor]))
                                                <a href="{{ route('web-infografis.index', request()->except(['sektor', 'page', 'id'])) }}"
                                                    class="filter-chip" title="Hapus filter sektor">
                                                    <span>{{ $sektorMap[$selectedSektor] }}</span>
                                                    <i class="bi bi-x-lg" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('web-infografis.index') }}" class="filter-chip-reset">
                                                Reset semua
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Konten Utama: Sidebar Sektor + Toolbar & Galeri Infografis -->
                    <div class="row g-4 align-items-start">
                        <!-- Sidebar Filter Sektor -->
                        <aside class="col-lg-3">
                            <div class="filter-sidebar">
                                <!-- Tombol Collapse khusus Mobile/Tablet -->
                                <button class="filter-mobile-toggle d-lg-none" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#infoFilterCollapse"
                                    aria-expanded="{{ request()->filled('sektor') ? 'true' : 'false' }}"
                                    aria-controls="infoFilterCollapse">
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
                                    id="infoFilterCollapse">
                                    <div class="filter-card">
                                        <div class="filter-card-header">
                                            <h2 class="filter-card-title">
                                                <i class="bi bi-funnel-fill"></i>
                                                Topik / Sektor
                                            </h2>
                                            @if (request()->filled('sektor'))
                                                <a href="{{ route('web-infografis.index', request()->except(['sektor', 'page', 'id'])) }}"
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

                        <!-- Kolom Utama: Toolbar & Galeri Kartu Infografis -->
                        <div class="col-lg-9">
                            <div class="info-toolbar">
                                <div class="toolbar-info">
                                    @if ($totalInfografis > 0)
                                        Menampilkan
                                        @if (method_exists($infografis, 'firstItem'))
                                            <strong>{{ $infografis->firstItem() ?? 1 }}–{{ $infografis->lastItem() ?? $infografis->count() }}</strong>
                                            dari
                                        @endif
                                        <strong>{{ number_format($totalInfografis) }}</strong> infografis
                                    @else
                                        Tidak ada infografis yang cocok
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

                            <!-- Grid Galeri Infografis (2 kolom mobile, 3 tablet, 4 desktop = genap untuk 20) -->
                            <div class="row g-3 g-md-4">
                                @forelse ($infografis as $item)
                                    @php
                                        $namaSektor =
                                            $sektorMap[$item->id_sektor] ??
                                            \App\Http\Controllers\WebController\HomeController::getSektor(
                                                $item->id_sektor,
                                            );
                                        $imgUrl = asset('assets/infografis/' . $item->gambar);
                                        $ext = pathinfo($item->gambar ?? '', PATHINFO_EXTENSION) ?: 'jpg';
                                        $downloadName =
                                            \Illuminate\Support\Str::slug($item->judul ?: 'infografis-' . $item->id) .
                                            '.' .
                                            $ext;
                                        $shareUrl = route('web-infografis.index', ['id' => $item->id]);
                                    @endphp
                                    <div class="col-6 col-md-4 col-xl-3 d-flex">
                                        <button type="button" class="infog-card" data-id="{{ $item->id }}"
                                            data-judul="{{ $item->judul }}" data-sektor="{{ $namaSektor }}"
                                            data-img="{{ $imgUrl }}" data-filename="{{ $downloadName }}"
                                            data-updated-at="{{ optional($item->updated_at)->toIso8601String() ?? '' }}"
                                            data-updated-label="{{ optional($item->updated_at)->format('d M Y') ?? '' }}"
                                            data-url="{{ $shareUrl }}"
                                            aria-label="Lihat infografis {{ $item->judul }}">
                                            <div class="infog-thumb-wrap">
                                                @if (!empty($item->gambar))
                                                    <img src="{{ $imgUrl }}" alt="{{ $item->judul }}"
                                                        loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}"
                                                        decoding="async"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                                    <i class="bi bi-image infog-thumb-fallback" style="display: none;"
                                                        aria-hidden="true"></i>
                                                @else
                                                    <i class="bi bi-image infog-thumb-fallback" aria-hidden="true"></i>
                                                @endif
                                                <div class="infog-thumb-scrim"></div>
                                                <span class="infog-type-badge">
                                                    <i class="bi bi-image me-1"></i>Infografis
                                                </span>
                                                <span class="infog-zoom-cue" aria-hidden="true">
                                                    <i class="bi bi-arrows-fullscreen"></i> Lihat
                                                </span>
                                            </div>

                                            <div class="infog-card-body">
                                                <div>
                                                    <span class="infog-sektor-badge"
                                                        title="{{ $namaSektor }}">{{ $namaSektor }}</span>
                                                    <h3 class="infog-card-title">{{ $item->judul }}</h3>
                                                </div>

                                                <div class="infog-card-footer">
                                                    <span class="infog-meta-text">
                                                        @if (!empty($item->updated_at))
                                                            <i
                                                                class="bi bi-calendar3 me-1"></i>{{ $item->updated_at->format('d M Y') }}
                                                        @else
                                                            JDAC
                                                        @endif
                                                    </span>
                                                    <span class="infog-view-link">
                                                        Buka <i class="bi bi-zoom-in"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </button>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="empty-state-card">
                                            <div class="empty-state-icon">
                                                <i class="bi bi-images"></i>
                                            </div>
                                            <h5 class="fw-bold text-dark mb-1">Infografis tidak ditemukan</h5>
                                            <p class="text-muted small mb-4">
                                                Tidak ada infografis yang sesuai dengan kata kunci atau sektor yang dipilih.
                                                Coba gunakan kata kunci yang lebih umum.
                                            </p>
                                            <a href="{{ route('web-infografis.index') }}"
                                                class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-semibold"
                                                style="background: linear-gradient(135deg, #071952, #1a42a9); border: none;">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Tampilkan Semua
                                                Infografis
                                            </a>
                                        </div>
                                    </div>
                                @endforelse
                            </div>

                            <!-- Pagination Rapi & Sejajar -->
                            @if (method_exists($infografis, 'hasPages') && $infografis->hasPages())
                                <div class="info-pagination-bar mt-5">
                                    <div class="info-pagination-info">
                                        Menampilkan
                                        <strong>{{ $infografis->firstItem() }}–{{ $infografis->lastItem() }}</strong>
                                        dari <strong>{{ number_format($infografis->total()) }}</strong> infografis
                                    </div>
                                    <div class="info-pagination">
                                        {{ $infografis->appends(request()->except('id'))->links('vendor.pagination.bootstrap-5') }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main><!-- End #main -->

    <!-- ======= Modal Pratinjau Infografis (Tunggal & Reusable) ======= -->
    <div class="modal fade infog-modal" id="infografisPreviewModal" tabindex="-1" aria-labelledby="previewModalTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header align-items-start">
                    <div class="pe-3">
                        <h5 class="modal-title fw-bold mb-0" id="previewModalTitle">Judul Infografis</h5>
                        <div class="infog-modal-meta">
                            <span class="badge bg-warning text-dark fw-semibold" id="previewModalSektor"></span>
                            <span class="text-white-50 small" id="previewModalDate"></span>
                        </div>
                    </div>
                    <button type="button" class="btn-close mt-1" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="infog-modal-stage">
                    <img src="" id="previewModalImage" alt="Pratinjau Infografis">
                </div>

                <div class="infog-modal-footer">
                    <a href="#" id="previewModalFullBtn" target="_blank" rel="noopener noreferrer"
                        class="btn-modal-outline">
                        <i class="bi bi-box-arrow-up-right"></i> Buka Ukuran Penuh
                    </a>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn-modal-outline" id="openShareModalBtn">
                            <i class="bi bi-share"></i> Bagikan & Kutipan
                        </button>
                        <a href="#" id="previewModalDownloadBtn" download="" class="btn-modal-primary">
                            <i class="bi bi-download"></i> Unduh Gambar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ======= Modal Bagikan & Kutipan (Tunggal & Reusable) ======= -->
    <div class="modal fade infog-modal" id="share_modal" tabindex="-1" aria-labelledby="share_modalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold mb-0" id="share_modalLabel">
                        <i class="bi bi-share me-2 text-warning"></i>Bagikan Infografis
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- Tautan Langsung -->
                    <div class="mb-4">
                        <label for="share-url" class="form-label fw-bold small text-uppercase text-muted">Tautan</label>
                        <div class="input-group">
                            <input type="text" class="form-control form-control-sm bg-light" id="share-url" readonly>
                            <button class="btn btn-sm fw-semibold text-white px-3" type="button" id="copy-url-btn"
                                style="background: linear-gradient(135deg, #071952 0%, #1a42a9 100%); border: none;">
                                <i class="bi bi-clipboard me-1"></i><span>Salin</span>
                            </button>
                        </div>
                        <div class="form-text text-success fw-semibold mt-1 d-none" id="copy-success">
                            <i class="bi bi-check-circle me-1"></i>Tautan berhasil disalin
                        </div>
                    </div>

                    <!-- Kutipan Otomatis -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="citation-format"
                                class="form-label fw-bold small text-uppercase text-muted mb-0">Kutipan Sumber</label>
                            <select class="form-select form-select-sm w-auto" id="citation-format">
                                <option value="apa">APA</option>
                                <option value="mla">MLA</option>
                                <option value="harvard">Harvard</option>
                            </select>
                        </div>
                        <div class="citation-box" id="citation-text"></div>
                        <button class="btn btn-sm btn-outline-primary rounded-pill w-100 mt-2 fw-semibold" type="button"
                            id="copy-cite-btn">
                            <i class="bi bi-quote me-1"></i><span>Salin Kutipan</span>
                        </button>
                        <div class="form-text text-success fw-semibold mt-1 d-none" id="copy-success-citation">
                            <i class="bi bi-check-circle me-1"></i>Kutipan berhasil disalin
                        </div>
                    </div>

                    <!-- Bagikan ke Media Sosial -->
                    <div>
                        <div class="text-center small fw-bold text-uppercase text-muted mb-2">Kirim ke Media Sosial</div>
                        <div class="social-share-row">
                            <a href="#" id="facebook-share" target="_blank" rel="noopener noreferrer"
                                class="social-share-item">
                                <span class="social-icon-circle social-fb"><i class="bi bi-facebook"></i></span>
                                <span>Facebook</span>
                            </a>
                            <a href="#" id="twitter-share" target="_blank" rel="noopener noreferrer"
                                class="social-share-item">
                                <span class="social-icon-circle social-x"><i class="bi bi-twitter-x"></i></span>
                                <span>X / Twitter</span>
                            </a>
                            <a href="#" id="whatsapp-share" target="_blank" rel="noopener noreferrer"
                                class="social-share-item">
                                <span class="social-icon-circle social-wa"><i class="bi bi-whatsapp"></i></span>
                                <span>WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Saring cepat daftar sektor di sidebar (client-side, tanpa reload)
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

            // 2. State & Referensi Modal Tunggal
            const previewModalEl = document.getElementById('infografisPreviewModal');
            const shareModalEl = document.getElementById('share_modal');
            if (!previewModalEl || !shareModalEl || typeof bootstrap === 'undefined') return;

            const previewModal = bootstrap.Modal.getOrCreateInstance(previewModalEl);
            const shareModal = bootstrap.Modal.getOrCreateInstance(shareModalEl);

            const previewTitle = document.getElementById('previewModalTitle');
            const previewSektor = document.getElementById('previewModalSektor');
            const previewDate = document.getElementById('previewModalDate');
            const previewImg = document.getElementById('previewModalImage');
            const previewFullBtn = document.getElementById('previewModalFullBtn');
            const previewDownloadBtn = document.getElementById('previewModalDownloadBtn');

            const shareUrlInput = document.getElementById('share-url');
            const citationFormat = document.getElementById('citation-format');
            const citationText = document.getElementById('citation-text');
            const fbShare = document.getElementById('facebook-share');
            const twShare = document.getElementById('twitter-share');
            const waShare = document.getElementById('whatsapp-share');

            let activeInfographic = null;

            function copyTextSafely(text, onDone) {
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(text).then(onDone).catch(() => fallbackCopy(text, onDone));
                } else {
                    fallbackCopy(text, onDone);
                }
            }

            function fallbackCopy(text, onDone) {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.focus();
                ta.select();
                try {
                    document.execCommand('copy');
                    onDone();
                } catch (err) {}
                document.body.removeChild(ta);
            }

            function showCopyFeedback(btnId, noticeId, tempLabel, defaultLabel) {
                const btn = document.getElementById(btnId);
                const notice = document.getElementById(noticeId);
                const span = btn ? btn.querySelector('span') : null;
                if (span) span.textContent = tempLabel;
                if (notice) notice.classList.remove('d-none');

                setTimeout(() => {
                    if (span) span.textContent = defaultLabel;
                    if (notice) notice.classList.add('d-none');
                }, 2000);
            }

            function renderCitation(format, data) {
                if (!data || !citationText) return;

                const parsed = data.updatedAt ? new Date(data.updatedAt) : null;
                const validDate = parsed && !isNaN(parsed.getTime()) ? parsed : new Date();

                const longDate = validDate.toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });
                const yearOnly = validDate.toLocaleDateString('id-ID', {
                    year: 'numeric'
                });
                const accessLong = new Date().toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });
                const accessShort = new Date().toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric'
                });

                // Render lewat node DOM agar karakter khusus di judul tetap aman
                citationText.textContent = '';
                const italicTitle = document.createElement('i');
                italicTitle.textContent = data.judul || 'Infografis Provinsi Jambi';

                if (format === 'mla') {
                    citationText.append(`Jambi Data Analytic Center. (${longDate}). `);
                    citationText.append(italicTitle);
                    citationText.append(`. ${accessShort}: ${data.shareUrl}.`);
                } else if (format === 'harvard') {
                    citationText.append(`Jambi Data Analytic Center. (${yearOnly}). `);
                    citationText.append(italicTitle);
                    citationText.append(` [Online]. Tersedia di: ${data.shareUrl}.`);
                } else {
                    citationText.append(`Jambi Data Analytic Center. (${longDate}). `);
                    citationText.append(italicTitle);
                    citationText.append(`. Diakses pada ${accessLong}, dari ${data.shareUrl}`);
                }
            }

            function openPreview(data) {
                activeInfographic = data;
                previewTitle.textContent = data.judul || 'Infografis Provinsi Jambi';
                previewSektor.textContent = data.sektor || '';
                previewSektor.style.display = data.sektor ? 'inline-block' : 'none';
                previewDate.textContent = data.updatedLabel ? `Diperbarui ${data.updatedLabel}` : '';
                previewImg.src = data.img;
                previewImg.alt = data.judul || 'Infografis';
                previewFullBtn.href = data.img;
                previewDownloadBtn.href = data.img;
                previewDownloadBtn.setAttribute('download', data.filename || 'infografis.jpg');
                previewModal.show();
            }

            // Buka modal saat kartu diklik
            document.querySelectorAll('.infog-card').forEach(card => {
                card.addEventListener('click', function() {
                    openPreview({
                        id: this.dataset.id,
                        judul: this.dataset.judul,
                        sektor: this.dataset.sektor,
                        img: this.dataset.img,
                        filename: this.dataset.filename,
                        updatedAt: this.dataset.updatedAt,
                        updatedLabel: this.dataset.updatedLabel,
                        shareUrl: this.dataset.url
                    });
                });
            });

            // Bersihkan parameter ?id= di URL saat modal pratinjau ditutup (filter lain tetap utuh)
            previewModalEl.addEventListener('hidden.bs.modal', function() {
                const url = new URL(window.location.href);
                if (url.searchParams.has('id')) {
                    url.searchParams.delete('id');
                    window.history.replaceState({},
                        document.title,
                        url.pathname + (url.search ? url.search : '') + url.hash
                    );
                }
            });

            // Buka modal Bagikan & Kutipan di atas modal Pratinjau
            document.getElementById('openShareModalBtn').addEventListener('click', function() {
                if (!activeInfographic) return;

                const shareUrl = activeInfographic.shareUrl;
                shareUrlInput.value = shareUrl;
                fbShare.href =
                    `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(shareUrl)}`;
                twShare.href =
                    `https://twitter.com/intent/tweet?text=${encodeURIComponent(activeInfographic.judul || '')}&url=${encodeURIComponent(shareUrl)}`;
                waShare.href =
                    `https://api.whatsapp.com/send?text=${encodeURIComponent((activeInfographic.judul ? activeInfographic.judul + ' - ' : '') + shareUrl)}`;

                citationFormat.value = 'apa';
                renderCitation('apa', activeInfographic);
                shareModal.show();
            });

            // Pastikan backdrop modal kedua berada di atas modal pertama
            shareModalEl.addEventListener('shown.bs.modal', function() {
                const backdrops = document.querySelectorAll('.modal-backdrop');
                if (backdrops.length > 1) {
                    backdrops[backdrops.length - 1].style.zIndex = '1060';
                }
            });

            citationFormat.addEventListener('change', function() {
                if (activeInfographic) {
                    renderCitation(this.value, activeInfographic);
                }
            });

            document.getElementById('copy-url-btn').addEventListener('click', function() {
                copyTextSafely(shareUrlInput.value, () => {
                    showCopyFeedback('copy-url-btn', 'copy-success', 'Tersalin!', 'Salin');
                });
            });

            document.getElementById('copy-cite-btn').addEventListener('click', function() {
                copyTextSafely(citationText.innerText, () => {
                    showCopyFeedback('copy-cite-btn', 'copy-success-citation', 'Tersalin!',
                        'Salin Kutipan');
                });
            });

            // Auto-open modal bila diakses dengan parameter ?id=...
            @if ($selectedPayload)
                openPreview(@json($selectedPayload));
            @endif
        });
    </script>
@endsection
