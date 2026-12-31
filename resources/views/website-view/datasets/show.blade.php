@extends('website-view.layout.layout')
@section('title', $datasets->judul ?? 'Detail Dataset')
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

        .dsd-page-wrapper {
            background:
                radial-gradient(circle at 92% 4%, rgba(26, 66, 169, 0.045) 0%, transparent 38%),
                radial-gradient(circle at 8% 18%, rgba(245, 158, 11, 0.04) 0%, transparent 32%),
                var(--jdac-bg-soft, #f6f8fc);
            padding: 32px 0 76px;
            min-height: 70vh;
        }

        /* =========================================================
                   FLOATING FEEDBACK BUTTON (Modern & Non-Intrusive)
                   ========================================================= */
        .floating-feedback-btn {
            position: fixed;
            right: 0;
            top: 52%;
            transform: translateY(-50%) rotate(180deg);
            writing-mode: vertical-rl;
            z-index: 1020;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(180deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
            border: none;
            border-radius: 0 12px 12px 0;
            padding: 14px 10px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.4px;
            box-shadow: -4px 6px 20px rgba(7, 25, 82, 0.2);
            cursor: pointer;
            transition: background 0.2s ease, padding 0.2s ease, box-shadow 0.2s ease;
        }

        .floating-feedback-btn:hover {
            background: linear-gradient(180deg, #071952 0%, #1a42a9 100%);
            padding-right: 14px;
            color: #fbbf24;
            box-shadow: -6px 8px 24px rgba(7, 25, 82, 0.28);
        }

        .floating-feedback-btn i {
            transform: rotate(90deg);
            font-size: 14px;
        }

        /* =========================================================
                   FLASH ALERTS
                   ========================================================= */
        .dsd-alert {
            border: none;
            border-radius: 14px;
            padding: 14px 18px;
            font-size: 14px;
            box-shadow: 0 6px 18px -12px rgba(7, 25, 82, 0.2);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dsd-alert-success {
            background: #ecfdf5;
            border-left: 4px solid #10b981;
            color: #065f46;
        }

        .dsd-alert-danger {
            background: #fef2f2;
            border-left: 4px solid #ef4444;
            color: #991b1b;
        }

        /* =========================================================
                   MASTHEAD / HERO RINGKASAN DATASET
                   ========================================================= */
        .dsd-masthead {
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

        .dsd-masthead::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #071952 0%, #1a42a9 62%, #f59e0b 100%);
        }

        .dsd-masthead::after {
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

        .dsd-masthead-inner {
            position: relative;
            z-index: 1;
        }

        .dsd-badges-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .dsd-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.25px;
            color: var(--jdac-blue, #1a42a9);
        }

        .dsd-eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: var(--jdac-gold, #f59e0b);
        }

        .dsd-year-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 50px;
            background: #fef3c7;
            color: #92400e;
            font-variant-numeric: tabular-nums;
        }

        .dsd-api-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 50px;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .dsd-title {
            font-size: clamp(1.38rem, 2.3vw, 1.88rem);
            font-weight: 800;
            line-height: 1.3;
            letter-spacing: -0.02em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 14px;
            text-wrap: balance;
        }

        .dsd-description {
            font-size: 14.5px;
            line-height: 1.78;
            color: #334155;
            margin-bottom: 14px;
            overflow-wrap: break-word;
        }

        .dsd-description p:last-child {
            margin-bottom: 0;
        }

        .dsd-source-line {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            color: #475569;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 7px 12px;
            margin-bottom: 16px;
        }

        .dsd-tags-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .dsd-tag-chip {
            display: inline-flex;
            align-items: center;
            font-size: 11.5px;
            font-weight: 600;
            color: #475569;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 4px 11px;
            border-radius: 50px;
        }

        /* Panel Kanan: Produsen Data, Metrik & Tombol Aksi */
        .dsd-publisher-panel {
            background: linear-gradient(180deg, #f8fafc 0%, #eef4ff 100%);
            border: 1px solid #dbe6ff;
            border-radius: 18px;
            padding: 20px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 16px;
        }

        .dsd-opd-head {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .dsd-opd-logo-box {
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

        .dsd-opd-logo-box img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }

        .dsd-opd-logo-fallback {
            font-size: 1.8rem;
            color: var(--jdac-blue, #1a42a9);
            opacity: 0.7;
        }

        .dsd-opd-label {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            margin-bottom: 2px;
        }

        .dsd-opd-name {
            font-size: 13px;
            font-weight: 800;
            line-height: 1.35;
            color: var(--jdac-navy, #071952);
            text-decoration: none;
            display: block;
        }

        .dsd-opd-name:hover {
            color: var(--jdac-blue, #1a42a9);
        }

        .dsd-metrics-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .dsd-metric-tile {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 8px;
            text-align: center;
        }

        .dsd-metric-tile i {
            font-size: 14px;
            color: var(--jdac-blue, #1a42a9);
            display: block;
            margin-bottom: 3px;
        }

        .dsd-metric-val {
            font-size: 12.5px;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            line-height: 1.2;
            font-variant-numeric: tabular-nums;
        }

        .dsd-metric-lbl {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
        }

        .dsd-action-stack {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .btn-dsd-download {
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
            box-shadow: 0 8px 18px -8px rgba(26, 66, 169, 0.5);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .btn-dsd-download:hover,
        .btn-dsd-download:focus {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 12px 22px -8px rgba(26, 66, 169, 0.6);
        }

        .dsd-download-menu {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 6px;
            box-shadow: 0 14px 30px -10px rgba(7, 25, 82, 0.2);
            width: 100%;
        }

        .dsd-download-menu .dropdown-item {
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dsd-download-menu .dropdown-item:hover {
            background: var(--jdac-blue-light, #eef4ff);
            color: var(--jdac-navy, #071952);
        }

        .dsd-secondary-actions {
            display: flex;
            gap: 8px;
        }

        .btn-dsd-api {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
            border-radius: 12px;
            padding: 8px 12px;
            font-size: 12.5px;
            font-weight: 700;
            transition: all 0.18s ease;
        }

        .btn-dsd-api:hover {
            background: #f59e0b;
            border-color: #d97706;
            color: #ffffff;
        }

        .btn-dsd-outline {
            flex: 1;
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
            transition: all 0.18s ease;
        }

        .btn-dsd-outline:hover {
            border-color: var(--jdac-blue, #1a42a9);
            color: var(--jdac-blue, #1a42a9);
            background: #f8fafc;
        }

        /* =========================================================
                   WORKSPACE CARD & SEGMENTED TABS
                   ========================================================= */
        .dsd-workspace-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 22px;
            overflow: hidden;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 12px 32px -18px rgba(7, 25, 82, 0.14);
        }

        .dsd-tabs-bar {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 10px 16px;
        }

        .dsd-nav-pills {
            display: flex;
            flex-wrap: nowrap;
            gap: 8px;
            overflow-x: auto;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
        }

        .dsd-nav-pills::-webkit-scrollbar {
            display: none;
        }

        .dsd-nav-pills .nav-link {
            border: 1px solid transparent;
            border-radius: 12px;
            padding: 10px 18px;
            font-size: 13.5px;
            font-weight: 700;
            color: #475569;
            background: transparent;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .dsd-nav-pills .nav-link:hover {
            background: #eef2f6;
            color: var(--jdac-navy, #071952);
        }

        .dsd-nav-pills .nav-link.active {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            box-shadow: 0 6px 14px -6px rgba(26, 66, 169, 0.45);
        }

        .dsd-tab-body {
            padding: 24px 28px;
        }

        .dsd-pane-title {
            font-size: 1.08rem;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .dsd-pane-title::before {
            content: "";
            width: 4px;
            height: 20px;
            border-radius: 4px;
            background: var(--jdac-gold, #f59e0b);
            display: inline-block;
        }

        .dsd-pane-sub {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 18px;
        }

        /* =========================================================
                   TAB 1: TABEL DATATABLES POLISH
                   ========================================================= */
        .dsd-table-wrap .dataTables_wrapper .dataTables_length,
        .dsd-table-wrap .dataTables_wrapper .dataTables_filter {
            margin-bottom: 14px;
            font-size: 13px;
            color: #475569;
        }

        .dsd-table-wrap .dataTables_wrapper .dataTables_length select,
        .dsd-table-wrap .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 5px 10px;
            font-size: 13px;
            background: #f8fafc;
            color: var(--jdac-navy, #071952);
            outline: none;
            margin-left: 6px;
        }

        .dsd-table-wrap .dataTables_wrapper .dataTables_filter input:focus,
        .dsd-table-wrap .dataTables_wrapper .dataTables_length select:focus {
            border-color: var(--jdac-blue, #1a42a9);
            box-shadow: 0 0 0 3px rgba(26, 66, 169, 0.12);
            background: #ffffff;
        }

        .dsd-table-scroll {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        #table-5 {
            margin-bottom: 0 !important;
            border-collapse: collapse;
            width: 100% !important;
        }

        #table-5 thead th {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 700;
            padding: 13px 14px;
            border: none;
            white-space: nowrap;
            vertical-align: middle;
        }

        #table-5 tbody td {
            font-size: 13px;
            color: #1e293b;
            padding: 11px 14px;
            border-color: #eef2f6;
            vertical-align: middle;
            font-variant-numeric: tabular-nums;
        }

        #table-5 tbody tr:hover td {
            background: #eef4ff;
        }

        .dsd-table-wrap .dataTables_info {
            font-size: 12.5px;
            color: #64748b;
            padding-top: 14px !important;
            font-variant-numeric: tabular-nums;
        }

        .dsd-table-wrap .dataTables_paginate {
            padding-top: 10px !important;
        }

        .dsd-table-wrap .pagination {
            gap: 4px;
            margin-bottom: 0;
        }

        .dsd-table-wrap .page-item .page-link {
            border-radius: 8px !important;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--jdac-navy, #071952);
            border: 1px solid #e2e8f0;
            padding: 6px 12px;
        }

        .dsd-table-wrap .page-item.active .page-link {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            border-color: #071952;
            color: #ffffff;
        }

        /* =========================================================
                   TAB 2: METADATA TERSTRUKTUR
                   ========================================================= */
        .meta-section-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px 20px;
            height: 100%;
        }

        .meta-group-title {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--jdac-blue, #1a42a9);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .meta-dl-row {
            display: grid;
            grid-template-columns: 175px 1fr;
            gap: 8px 14px;
            padding: 9px 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
            align-items: baseline;
        }

        .meta-dl-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .meta-dl-key {
            font-weight: 700;
            color: #475569;
        }

        .meta-dl-val {
            color: var(--jdac-navy, #071952);
            font-weight: 500;
            word-break: break-word;
        }

        .meta-download-banner {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            border-radius: 16px;
            padding: 18px 22px;
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            color: #ffffff;
        }

        .btn-meta-dl {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #041038;
            font-weight: 800;
            font-size: 13px;
            border: none;
            border-radius: 50px;
            padding: 9px 20px;
            text-decoration: none;
            white-space: nowrap;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .btn-meta-dl:hover {
            color: #041038;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(245, 158, 11, 0.35);
        }

        /* =========================================================
                   TAB 3 & 4: GRAFIK & PETA PANEL
                   ========================================================= */
        .viz-canvas-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
            min-height: 360px;
            overflow: hidden;
        }

        .viz-control-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
        }

        .viz-control-title {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .viz-control-title i {
            color: var(--jdac-gold, #f59e0b);
        }

        #map {
            height: 460px;
            width: 100%;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            z-index: 1;
        }

        .popup-card {
            min-width: 190px;
            padding: 4px 2px;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .popup-card h5 {
            font-size: 13.5px;
            font-weight: 800;
            color: #071952;
            margin: 0;
            text-align: center;
        }

        .popup-card .line {
            margin: 8px 0 10px;
            width: 100%;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(90deg, #071952 0%, #1a42a9 65%, #f59e0b 100%);
        }

        .popup-card .text-wrapper p {
            margin: 0;
            font-size: 12px;
            color: #475569;
            line-height: 1.5;
        }

        .popup-val-badge {
            display: inline-block;
            margin-top: 6px;
            background: #eef4ff;
            color: #071952;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
        }

        /* =========================================================
                   MODALS (API, FEEDBACK, SHARE)
                   ========================================================= */
        .jdac-modal .modal-content {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(4, 16, 56, 0.28);
        }

        .jdac-modal .modal-header {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            border-bottom: 3px solid var(--jdac-gold, #f59e0b);
            padding: 16px 22px;
        }

        .jdac-modal .modal-header .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
            opacity: 0.85;
        }

        .jdac-modal .modal-header .btn-close:hover {
            opacity: 1;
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
        @media (max-width: 767.98px) {
            .floating-feedback-btn {
                top: auto;
                right: auto;
                left: 14px;
                bottom: 16px;
                writing-mode: horizontal-tb;
                transform: none;
                border-radius: 50px;
                padding: 9px 15px;
                font-size: 12px;
                box-shadow: 0 8px 20px rgba(7, 25, 82, 0.26);
            }

            .floating-feedback-btn i {
                transform: none;
            }

            .dsd-page-wrapper {
                padding: 20px 0 68px;
            }

            .dsd-masthead {
                padding: 22px 18px;
                border-radius: 18px;
            }

            .dsd-masthead::after {
                display: none;
            }

            .dsd-tab-body {
                padding: 18px 16px;
            }

            .meta-dl-row {
                grid-template-columns: 1fr;
                gap: 2px;
            }

            #map {
                height: 360px;
            }
        }

        @media (max-width: 575.98px) {
            .dsd-metrics-grid {
                gap: 6px;
            }

            .dsd-metric-val {
                font-size: 11.5px;
            }

            .dsd-secondary-actions {
                flex-wrap: wrap;
            }
        }

        /* 1. Rapatkan panel kanan agar tidak ada ruang kosong & tombol aksi langsung terlihat */
        .dsd-masthead .row {
            align-items: flex-start !important;
        }

        .dsd-publisher-panel {
            height: auto !important;
            justify-content: flex-start !important;
            gap: 16px;
        }

        /* 2. Cegah tombol JSON API patah 2 baris (tetap rapi saat dataset tanpa API) */
        .dsd-secondary-actions {
            display: flex !important;
            flex-wrap: wrap;
            gap: 6px;
        }

        .dsd-secondary-actions>button {
            flex: 1 1 auto !important;
            white-space: nowrap !important;
            padding: 8px 10px !important;
            font-size: 12px !important;
        }

        /* Opsional: kembalikan ke huruf normal (hapus blok ini jika lebih suka kapital) */
        .btn-dsd-download,
        .dsd-secondary-actions>button,
        .dsd-nav-pills .nav-link,
        .dsd-tag-chip {
            text-transform: none !important;
        }

        /* 3. Satukan gradasi header tabel & beri ruang kanan agar panah sort tidak menimpa "id" */
        #table-5 thead {
            background-color: #071952 !important;
        }

        #table-5 thead tr {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%) !important;
        }

        #table-5 thead th {
            background: transparent !important;
            padding: 13px 28px 13px 14px !important;
            white-space: nowrap;
        }

        /* Opsional: rapikan kotak dropdown "Tampilkan 10 baris" */
        .dsd-table-wrap .dataTables_length select {
            padding: 5px 26px 5px 10px !important;
            appearance: auto;
        }
    </style>

    @php
        $text = \Illuminate\Support\Str::slug($datasets->judul ?? 'dataset');
        $hasApi = isset($datasetApi) && $datasetApi;
        $activeTab = request()->filled('peta') ? 'peta' : (request()->filled('grafik') ? 'grafik' : 'tabel');

        $cleanTags = collect(is_iterable($tags ?? null) ? $tags : [])
            ->map(fn($t) => trim((string) $t))
            ->filter()
            ->values();

        $createdLabel = optional($datasets->created_at)->format('d M Y') ?? '-';
        $createdFull = optional($datasets->created_at)->format('d F Y') ?? '-';
        $updatedFull = optional($datasets->updated_at)->format('d F Y') ?? '-';
    @endphp

    <!-- Tombol Feedback Mengambang -->
    <button type="button" class="floating-feedback-btn" data-bs-toggle="modal" data-bs-target="#feedback_modal"
        aria-label="Kirim Feedback Dataset">
        <i class="bi bi-envelope-paper-fill"></i>
        <span>Feedback</span>
    </button>

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h2>Detail Dataset</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('web-datasets.index') }}">Statistik Sektoral</a></li>
                        <li title="{{ $datasets->nama_opd }}">
                            {{ \Illuminate\Support\Str::limit($datasets->nama_opd, 36, '...') }}
                        </li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="dsd-page-wrapper">
            <div class="container">
                <!-- Flash Messages -->
                @if (\Session::has('success'))
                    <div class="alert dsd-alert dsd-alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <div class="flex-grow-1">{!! \Session::get('success') !!}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @elseif (\Session::has('danger'))
                    <div class="alert dsd-alert dsd-alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <div class="flex-grow-1">{!! \Session::get('danger') !!}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                <!-- Masthead: Informasi Utama & Panel Aksi Produsen Data -->
                <div class="dsd-masthead">
                    <div class="dsd-masthead-inner">
                        <div class="row g-4 align-items-stretch">
                            <!-- Kolom Kiri: Judul, Deskripsi & Tag -->
                            <div class="col-lg-8 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="dsd-badges-row">
                                        <span class="dsd-eyebrow">Statistik Sektoral</span>
                                        @if (!empty($datasets->tahun_datasets))
                                            <span class="dsd-year-pill">
                                                <i class="bi bi-calendar3"></i>
                                                Tahun {{ $datasets->tahun_datasets }}
                                            </span>
                                        @endif
                                        @if ($hasApi)
                                            <span class="dsd-api-pill">
                                                <i class="bi bi-code-slash"></i>
                                                REST API Tersedia
                                            </span>
                                        @endif
                                    </div>

                                    <h1 class="dsd-title">{{ $datasets->judul }}</h1>

                                    @if (!empty($datasets->deskripsi))
                                        <div class="dsd-description">
                                            {!! $datasets->deskripsi !!}
                                        </div>
                                    @endif
                                </div>

                                <div>
                                    <div class="dsd-source-line">
                                        <i class="bi bi-shield-check text-primary"></i>
                                        <span>
                                            <strong>Sumber:</strong> {{ $datasets->nama_opd }}
                                            @if (!empty($datasets->tahun_datasets))
                                                ({{ $datasets->tahun_datasets }})
                                            @endif
                                        </span>
                                    </div>

                                    @if ($cleanTags->count() > 0)
                                        <div class="dsd-tags-wrap">
                                            @foreach ($cleanTags as $tag)
                                                <span class="dsd-tag-chip">#{{ $tag }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Kolom Kanan: Produsen Data, Statistik & Unduhan -->
                            <div class="col-lg-4">
                                <div class="dsd-publisher-panel">
                                    <div>
                                        <div class="dsd-opd-head mb-3">
                                            <div class="dsd-opd-logo-box">
                                                @if (!empty($opd->gambar))
                                                    <img src="{{ asset('assets/opd/' . $opd->gambar) }}"
                                                        alt="Logo {{ $datasets->nama_opd }}"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                                    <i class="bi bi-buildings dsd-opd-logo-fallback" style="display: none;"
                                                        aria-hidden="true"></i>
                                                @else
                                                    <i class="bi bi-buildings dsd-opd-logo-fallback" aria-hidden="true"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="dsd-opd-label">Produsen Data</div>
                                                <a href="{{ route('organisasi.informasi', ['judul' => $datasets->nama_opd]) }}"
                                                    class="dsd-opd-name">
                                                    {{ $datasets->nama_opd }}
                                                </a>
                                            </div>
                                        </div>

                                        <div class="dsd-metrics-grid">
                                            <div class="dsd-metric-tile">
                                                <i class="bi bi-calendar3"></i>
                                                <div class="dsd-metric-val">{{ $createdLabel }}</div>
                                                <div class="dsd-metric-lbl">Dirilis</div>
                                            </div>
                                            <div class="dsd-metric-tile">
                                                <i class="bi bi-download"></i>
                                                <div class="dsd-metric-val">
                                                    {{ number_format((int) ($datasets->jumlah_unduhan ?? 0)) }}</div>
                                                <div class="dsd-metric-lbl">Unduhan</div>
                                            </div>
                                            <div class="dsd-metric-tile">
                                                <i class="bi bi-eye"></i>
                                                <div class="dsd-metric-val">{{ number_format((int) ($viewer ?? 0)) }}</div>
                                                <div class="dsd-metric-lbl">Dilihat</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="dsd-action-stack">
                                        <div class="dropdown">
                                            <button type="button" class="btn-dsd-download dropdown-toggle"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-download"></i>
                                                Unduh Dataset
                                            </button>
                                            <ul class="dropdown-menu dsd-download-menu">
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('web-datasets.download', [$datasets->id, $text]) }}">
                                                        <i class="bi bi-file-earmark-excel text-success fs-5"></i>
                                                        <span>Unduh Excel (.xlsx)</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('web-datasets.downloadCsv', [$datasets->id, $text]) }}">
                                                        <i class="bi bi-filetype-csv text-primary fs-5"></i>
                                                        <span>Unduh CSV (.csv)</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="dsd-secondary-actions">
                                            @if ($hasApi)
                                                <button type="button" class="btn-dsd-api" data-bs-toggle="modal"
                                                    data-bs-target="#modalApiJson">
                                                    <i class="bi bi-code-slash"></i> JSON API
                                                </button>
                                            @endif
                                            <button type="button" class="btn-dsd-outline" data-bs-toggle="modal"
                                                data-bs-target="#share_modal">
                                                <i class="bi bi-share"></i> Bagikan
                                            </button>
                                            <button type="button" class="btn-dsd-outline" data-bs-toggle="modal"
                                                data-bs-target="#feedback_modal" title="Beri Masukan">
                                                <i class="bi bi-chat-dots"></i> Masukan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Workspace Utama: Tab Tabel, Metadata, Grafik, Peta -->
                <div class="dsd-workspace-card">
                    <div class="dsd-tabs-bar">
                        <nav aria-label="Tampilan Dataset">
                            <div class="nav nav-pills dsd-nav-pills" id="nav-tab" role="tablist">
                                <button class="nav-link {{ $activeTab === 'tabel' ? 'active' : '' }}" id="nav-home-tab"
                                    data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab"
                                    aria-controls="nav-home"
                                    aria-selected="{{ $activeTab === 'tabel' ? 'true' : 'false' }}">
                                    <i class="bi bi-table"></i>
                                    <span>Tabel Data</span>
                                </button>
                                <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-profile" type="button" role="tab"
                                    aria-controls="nav-profile" aria-selected="false">
                                    <i class="bi bi-clipboard-check"></i>
                                    <span>Metadata</span>
                                </button>
                                <button class="nav-link {{ $activeTab === 'grafik' ? 'active' : '' }}"
                                    id="nav-grafik-tab" data-bs-toggle="tab" data-bs-target="#nav-grafik" type="button"
                                    role="tab" aria-controls="nav-grafik"
                                    aria-selected="{{ $activeTab === 'grafik' ? 'true' : 'false' }}">
                                    <i class="bi bi-bar-chart-line"></i>
                                    <span>Grafik</span>
                                </button>
                                <button class="nav-link {{ $activeTab === 'peta' ? 'active' : '' }}" id="nav-peta-tab"
                                    data-bs-toggle="tab" data-bs-target="#nav-peta" type="button" role="tab"
                                    aria-controls="nav-peta"
                                    aria-selected="{{ $activeTab === 'peta' ? 'true' : 'false' }}">
                                    <i class="bi bi-map"></i>
                                    <span>Peta</span>
                                </button>
                            </div>
                        </nav>
                    </div>

                    <div class="dsd-tab-body">
                        <div class="tab-content" id="nav-tabContent">
                            <!-- TAB 1: TABEL DATA -->
                            <div class="tab-pane fade {{ $activeTab === 'tabel' ? 'show active' : '' }}" id="nav-home"
                                role="tabpanel" aria-labelledby="nav-home-tab" tabindex="0">
                                <h2 class="dsd-pane-title">Tabel Data Sektoral</h2>
                                <p class="dsd-pane-sub">Gunakan kotak pencarian untuk menyaring baris data atau atur jumlah
                                    baris per halaman.</p>

                                <div class="dsd-table-wrap">
                                    <div class="dsd-table-scroll">
                                        <table class="table table-striped table-hover align-middle" id="table-5">
                                            <thead>
                                                <tr>
                                                    @foreach ($table as $column)
                                                        @if ($column == 'kode_kabupaten_kota')
                                                            <th>kode_kabupaten_kota</th>
                                                            <th>nama_kabupaten_kota</th>
                                                        @elseif ($column == 'kode_kecamatan')
                                                            <th>kode_kecamatan</th>
                                                            <th>nama_kecamatan</th>
                                                        @elseif ($column == 'kode_kelurahan_desa')
                                                            <th>kode_kelurahan_desa</th>
                                                            <th>nama_kelurahan_desa</th>
                                                        @else
                                                            <th>{{ $column }}</th>
                                                        @endif
                                                    @endforeach
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 2: METADATA -->
                            <div class="tab-pane fade" id="nav-profile" role="tabpanel"
                                aria-labelledby="nav-profile-tab" tabindex="0">
                                <h2 class="dsd-pane-title">Meta Datasets</h2>
                                <p class="dsd-pane-sub">Rincian identitas, cakupan, dan atribusi teknis dataset sesuai
                                    kaidah Satu Data Indonesia.</p>

                                <div class="row g-4">
                                    <!-- Grup 1: Informasi Umum & Publikasi -->
                                    <div class="col-lg-6">
                                        <div class="meta-section-card">
                                            <div class="meta-group-title">
                                                <i class="bi bi-info-circle-fill text-warning"></i>
                                                Informasi Umum & Publikasi
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Judul Kegiatan</div>
                                                <div class="meta-dl-val">{{ $datasets->judul }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Produsen Data</div>
                                                <div class="meta-dl-val">{{ $datasets->nama_opd }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Walidata</div>
                                                <div class="meta-dl-val">Dinas Komunikasi dan Informatika Provinsi Jambi
                                                </div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Tahun Datasets</div>
                                                <div class="meta-dl-val">{{ $datasets->tahun_datasets }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Datasets Dibuat</div>
                                                <div class="meta-dl-val">{{ $createdFull }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Datasets Diperbarui</div>
                                                <div class="meta-dl-val">{{ $updatedFull }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Dataset Diupload</div>
                                                <div class="meta-dl-val">{{ $createdLabel }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Diupload Oleh</div>
                                                <div class="meta-dl-val">{{ $user->name ?? '-' }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Penanggung Jawab</div>
                                                <div class="meta-dl-val">{{ $metadata->penanggung_jawab ?? '-' }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Kontak Produsen</div>
                                                <div class="meta-dl-val">{{ $metadata->kontak_produsen ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Grup 2: Atribut & Cakupan Statistik -->
                                    <div class="col-lg-6">
                                        <div class="meta-section-card">
                                            <div class="meta-group-title">
                                                <i class="bi bi-sliders2 text-warning"></i>
                                                Atribut & Cakupan Statistik
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Kode Indikator</div>
                                                <div class="meta-dl-val">{{ $metadata->kode_indikator ?? '-' }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Bidang</div>
                                                <div class="meta-dl-val">{{ $metadata->bidang ?? '-' }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Bidang Urusan</div>
                                                <div class="meta-dl-val">{{ $metadata->bidang_urusan ?? '-' }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Pengukuran Datasets</div>
                                                <div class="meta-dl-val">{{ $metadata->pengukuran_datasets ?? '-' }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Tingkat Penyajian Datasets</div>
                                                <div class="meta-dl-val">
                                                    {{ $metadata->tingkat_penyajian_datasets ?? '-' }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Cakupan Datasets</div>
                                                <div class="meta-dl-val">{{ $metadata->cakupan_datasets ?? '-' }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Satuan Dataset</div>
                                                <div class="meta-dl-val">{{ $metadata->satuan_datasets ?? '-' }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Frekuensi Datasets</div>
                                                <div class="meta-dl-val">{{ $metadata->frekuensi_datasets ?? '-' }}</div>
                                            </div>
                                            <div class="meta-dl-row">
                                                <div class="meta-dl-key">Dimensi Dataset</div>
                                                <div class="meta-dl-val">{{ $metadata->dimensi_datasets ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="meta-download-banner">
                                    <div>
                                        <div class="fw-bold mb-1">
                                            <i class="bi bi-file-earmark-text text-warning me-2"></i>
                                            Metadata (Ms-Kegiatan, Ms-Variabel dan Ms-Indikator)
                                        </div>
                                        <div class="small text-white-50">
                                            Unduh dokumen metadata lengkap untuk kebutuhan dokumentasi dan integrasi
                                            statistik sektoral.
                                        </div>
                                    </div>
                                    <a href="{{ route('download_metadata', $datasets->id) }}" class="btn-meta-dl">
                                        <i class="bi bi-download"></i> Download Metadata
                                    </a>
                                </div>
                            </div>

                            <!-- TAB 3: GRAFIK -->
                            <div class="tab-pane fade {{ $activeTab === 'grafik' ? 'show active' : '' }}" id="nav-grafik"
                                role="tabpanel" aria-labelledby="nav-grafik-tab" tabindex="0">
                                <h2 class="dsd-pane-title">Grafik Datasets</h2>
                                <p class="dsd-pane-sub">Pilih jenis grafik serta kolom sumbu X dan Y untuk menampilkan
                                    visualisasi yang dibutuhkan.</p>

                                <div class="row g-4 align-items-start">
                                    <div class="col-lg-8">
                                        <div class="viz-canvas-card">
                                            @if (isset($chart))
                                                {!! $chart->container() !!}
                                            @else
                                                <div class="text-center text-muted py-5">
                                                    <i class="bi bi-bar-chart-line fs-1 d-block mb-2"></i>
                                                    Grafik belum tersedia untuk dataset ini.
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="viz-control-card">
                                            <h3 class="viz-control-title">
                                                <i class="bi bi-sliders"></i>
                                                Sesuaikan Tampilan Grafik
                                            </h3>
                                            <form action="{{ route('web-datasets.show', [$datasets->id, $text]) }}"
                                                method="get">
                                                <div class="mb-3">
                                                    <label for="gayaGrafik"
                                                        class="form-label small fw-bold text-secondary">Gaya Grafik</label>
                                                    <select class="form-select" id="gayaGrafik" name="grafik">
                                                        <option value="bar"
                                                            {{ request('grafik', 'bar') == 'bar' ? 'selected' : '' }}>Bar
                                                            Chart</option>
                                                        <option value="line"
                                                            {{ request('grafik') == 'line' ? 'selected' : '' }}>Line Chart
                                                        </option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="grupKolomX"
                                                        class="form-label small fw-bold text-secondary">Grup Kolom
                                                        X</label>
                                                    <select class="form-select" id="grupKolomX" name="index_x">
                                                        @for ($i = 0; $i < count($table); $i++)
                                                            <option value="{{ $i }}"
                                                                {{ request()->filled('index_x') && (string) request('index_x') === (string) $i ? 'selected' : '' }}>
                                                                {{ $table[$i] }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="grupKolomY"
                                                        class="form-label small fw-bold text-secondary">Grup Kolom
                                                        Y</label>
                                                    <select class="form-select" id="grupKolomY" name="index_y">
                                                        @for ($i = 0; $i < count($table); $i++)
                                                            <option value="{{ $i }}"
                                                                {{ request()->filled('index_y') && (string) request('index_y') === (string) $i ? 'selected' : '' }}>
                                                                {{ $table[$i] }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <button type="submit" class="btn-dsd-download rounded-pill">
                                                    <i class="bi bi-eye"></i> Pratinjau Grafik
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 4: PETA -->
                            <div class="tab-pane fade {{ $activeTab === 'peta' ? 'show active' : '' }}" id="nav-peta"
                                role="tabpanel" aria-labelledby="nav-peta-tab" tabindex="0">
                                <h2 class="dsd-pane-title">Peta Sebaran Kabupaten/Kota</h2>
                                <p class="dsd-pane-sub">Arahkan kursor atau klik wilayah Kabupaten/Kota di Provinsi Jambi
                                    untuk melihat rincian nilainya.</p>

                                <div class="row g-4 align-items-start">
                                    <div class="col-lg-8">
                                        <div class="viz-canvas-card p-2">
                                            <div id="map"></div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="viz-control-card">
                                            <h3 class="viz-control-title">
                                                <i class="bi bi-geo-alt-fill"></i>
                                                Sesuaikan Tampilan Peta
                                            </h3>
                                            <form action="{{ route('web-datasets.show', [$datasets->id, $text]) }}"
                                                method="get">
                                                <div class="mb-3">
                                                    <label for="gayaPeta"
                                                        class="form-label small fw-bold text-secondary">Spasial
                                                        Peta</label>
                                                    <select class="form-select" id="gayaPeta" disabled>
                                                        <option value="kode_kabupaten_kota" selected>kode_kabupaten_kota
                                                        </option>
                                                    </select>
                                                    <input type="hidden" name="peta" value="kode_kabupaten_kota">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="grupValue"
                                                        class="form-label small fw-bold text-secondary">Kolom Nilai
                                                        (Value)</label>
                                                    <select class="form-select" id="grupValue" name="value_peta">
                                                        @for ($i = 0; $i < count($table); $i++)
                                                            <option value="{{ $table[$i] }}"
                                                                {{ request('value_peta') == $table[$i] ? 'selected' : '' }}>
                                                                {{ $table[$i] }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <button type="submit" class="btn-dsd-download rounded-pill">
                                                    <i class="bi bi-eye"></i> Pratinjau Peta
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main><!-- End #main -->

    <!-- ======= Modal REST API JSON ======= -->
    @if ($hasApi)
        <div class="modal fade jdac-modal" id="modalApiJson" tabindex="-1" aria-labelledby="modalApiJsonLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold mb-0" id="modalApiJsonLabel">
                            <i class="bi bi-code-slash text-warning me-2"></i>Endpoint REST API (JSON)
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-4">
                        @auth
                            @php
                                $currentUser = Auth::user();
                                if (empty($currentUser->api_token)) {
                                    $currentUser->api_token = 'opd_' . \Illuminate\Support\Str::random(40);
                                    $currentUser->save();
                                }
                                $endpointWithToken = $datasetApi->endpoint_url . '?token=' . $currentUser->api_token;
                            @endphp

                            <div class="alert alert-primary border-0 small d-flex align-items-center gap-2 mb-3"
                                style="background: #eef4ff; color: #071952; border-radius: 12px;">
                                <i class="bi bi-person-check-fill text-primary fs-5"></i>
                                <div>
                                    Login sebagai <strong>{{ $currentUser->name }}</strong>. Gunakan URL di bawah ini untuk
                                    melihat data JSON atau mengintegrasikannya ke aplikasi OPD Anda.
                                </div>
                            </div>

                            <label for="api-endpoint-copy" class="form-label fw-bold small text-uppercase text-muted">
                                URL Endpoint REST API (GET)
                            </label>
                            <div class="input-group mb-2">
                                <input type="text" id="api-endpoint-copy" class="form-control bg-light small"
                                    value="{{ $endpointWithToken }}" readonly>
                                <button type="button" class="btn text-white fw-semibold px-3" id="copy-api-btn"
                                    style="background: linear-gradient(135deg, #071952 0%, #1a42a9 100%); border: none;">
                                    <i class="bi bi-clipboard me-1"></i><span>Salin URL</span>
                                </button>
                                <a href="{{ $endpointWithToken }}" target="_blank" rel="noopener noreferrer"
                                    class="btn btn-success fw-semibold px-3">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Buka JSON
                                </a>
                            </div>
                            <div class="form-text text-success fw-semibold mb-3 d-none" id="copy-api-success">
                                <i class="bi bi-check-circle me-1"></i>URL Endpoint berhasil disalin
                            </div>

                            <div class="p-3 bg-light border rounded-3 small text-muted">
                                <strong class="text-dark">Catatan developer:</strong> URL tanpa parameter token
                                (<code>{{ $datasetApi->endpoint_url }}</code>)
                                juga dapat diakses dengan mengirimkan header
                                <code>Authorization: Bearer {{ $currentUser->api_token }}</code>.
                            </div>
                        @else
                            <div class="text-center py-4 px-2">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                                    style="width: 64px; height: 64px; background: #eef4ff; color: #1a42a9; font-size: 1.75rem;">
                                    <i class="bi bi-shield-lock"></i>
                                </div>
                                <h5 class="fw-bold mb-2" style="color: #071952;">Akses Khusus Akun Terdaftar</h5>
                                <p class="text-muted small mx-auto mb-4" style="max-width: 440px;">
                                    Layanan <strong>REST API JSON</strong> khusus diperuntukkan bagi akun <strong>OPD
                                        terdaftar</strong> di Jambi Data & Analytic Center.
                                </p>
                                <a href="{{ route('login') }}"
                                    class="btn btn-dsd-download rounded-pill d-inline-flex w-auto px-4">
                                    <i class="bi bi-box-arrow-in-right"></i> Login Akun OPD untuk Mengakses API
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ======= Modal Feedback ======= -->
    <div class="modal fade jdac-modal" id="feedback_modal" tabindex="-1" aria-labelledby="feedback_modalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold mb-0" id="feedback_modalLabel">
                        <i class="bi bi-envelope-paper-fill text-warning me-2"></i>Formulir Masukan Dataset
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('web-datasets.ulasan', $datasets->id) }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label for="fb_question1" class="form-label fw-bold small">
                                Seberapa besar Anda ingin merekomendasikan Open Data Provinsi Jambi kepada orang lain?
                            </label>
                            <select class="form-select" id="fb_question1" name="question1" required>
                                <option value="" selected>-- Pilih Salah Satu --</option>
                                <option value="Sangat Merekomendasikan">Sangat Merekomendasikan</option>
                                <option value="Cukup Merekomendasikan">Cukup Merekomendasikan</option>
                                <option value="Tidak Merekomendasikan">Tidak Merekomendasikan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="fb_question2" class="form-label fw-bold small">
                                Apakah dataset ini sangat membantu?
                            </label>
                            <select class="form-select" id="fb_question2" name="question2" required>
                                <option value="" selected>-- Pilih Salah Satu --</option>
                                <option value="Sangat Membantu">Sangat Membantu</option>
                                <option value="Cukup Membantu">Cukup Membantu</option>
                                <option value="Tidak Membantu">Tidak Membantu</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="fb_saran" class="form-label fw-bold small">
                                Berikan saran dan masukan Anda untuk Open Data Provinsi Jambi agar kami dapat memberikan
                                layanan lebih baik lagi
                            </label>
                            <textarea name="saran" class="form-control" id="fb_saran" rows="4"
                                placeholder="Tuliskan saran atau catatan terkait dataset ini..."></textarea>
                        </div>
                        <div class="mb-3 d-flex justify-content-center">
                            {!! htmlFormSnippet() !!}
                        </div>
                        <button class="btn-dsd-download rounded-pill" type="submit">
                            <i class="bi bi-send"></i> Kirim Masukan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ======= Modal Bagikan & Kutipan ======= -->
    <div class="modal fade jdac-modal" id="share_modal" tabindex="-1" aria-labelledby="share_modalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold mb-0" id="share_modalLabel">
                        <i class="bi bi-share text-warning me-2"></i>Bagikan Dataset
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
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

                    <div class="mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="citation-format" class="form-label fw-bold small text-uppercase text-muted mb-0">
                                Kutipan Sumber
                            </label>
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

    @if (isset($chart))
        <script src="{{ $chart->cdn() }}"></script>
        {{ $chart->script() }}
    @endif

    <script>
        $(document).ready(function() {
            const dt = $('#table-5').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('web-datasets.fetch', ['id' => $datasets->id, 'bearer' => '3bd2f3f9059ff21e2ff85bb7b803728f']) }}",
                    type: 'GET',
                    dataSrc: function(json) {
                        return json.data || [];
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.message) {
                            alert("Peringatan Gagal Memuat Tabel:\n" + xhr.responseJSON.message);
                        } else {
                            alert("Terjadi kesalahan sistem saat memuat data tabel.");
                        }
                        if (typeof dt.processing === 'function') {
                            dt.processing(false);
                        } else {
                            $('#table-5_processing').hide();
                        }
                    }
                },
                columns: [
                    @foreach ($table as $column)
                        @if ($column == 'kode_kabupaten_kota')
                            {
                                data: 'kode_kabupaten_kota',
                                name: 'kode_kabupaten_kota',
                                searchable: true
                            }, {
                                data: 'nama_kabupaten_kota',
                                name: 'nama_kabupaten_kota',
                                searchable: true
                            },
                        @elseif ($column == 'kode_kecamatan') {
                                data: 'kode_kecamatan',
                                name: 'kode_kecamatan',
                                searchable: true
                            }, {
                                data: 'nama_kecamatan',
                                name: 'nama_kecamatan',
                                searchable: true
                            },
                        @elseif ($column == 'kode_kelurahan_desa') {
                                data: 'kode_kelurahan_desa',
                                name: 'kode_kelurahan_desa',
                                searchable: true
                            }, {
                                data: 'nama_kelurahan_desa',
                                name: 'nama_kelurahan_desa',
                                searchable: true
                            },
                        @else
                            {
                                data: @json($column),
                                name: @json($column),
                                searchable: true
                            },
                        @endif
                    @endforeach
                ],
                columnDefs: [{
                    targets: 0,
                    render: function(data, type, row, meta) {
                        return meta.row + 1 + meta.settings._iDisplayStart;
                    }
                }],
                paging: true,
                pageLength: 10,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ baris",
                    info: "Menampilkan _START_–_END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 data",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    zeroRecords: "Tidak ada data yang cocok",
                    emptyTable: "Belum ada data pada tabel ini",
                    processing: "Memuat data...",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    }
                }
            });

            // Rapikan ulang lebar kolom tabel saat berpindah kembali ke tab Tabel
            $('#nav-home-tab').on('shown.bs.tab', function() {
                dt.columns.adjust();
            });

            // Picu reflow grafik saat tab Grafik ditampilkan
            $('#nav-grafik-tab').on('shown.bs.tab', function() {
                window.dispatchEvent(new Event('resize'));
            });
        });
    </script>

    <script>
        (function() {
                const rawMapsData = @json($maps_data ?? []);
                const dataArray = Array.isArray(rawMapsData) ?
                    rawMapsData :
                    (rawMapsData && Array.isArray(rawMapsData.original) ? rawMapsData.original : []);
                const valuePetaLabel = @json(request('value_peta') ?? 'id');

                let mapInitialized = false;
                let map = null;
                let mapsJson = null;

                function escapeHtml(value) {
                    return String(value ?? '')
                        .replace(/&/g, '&')
                        .replace(/</g, '<')
                        .replace(/>/g, '>')
                        .replace(/"/g, '"')
                        .replace(/'/g, ''
                            ');
                        }

                    function initJambiMap() {
                        if (typeof L === 'undefined') return;

                        if (mapInitialized && map) {
                            setTimeout(() => map.invalidateSize(), 120);
                            return;
                        }

                        const mapEl = document.getElementById('map');
                        if (!mapEl) return;

                        mapInitialized = true;
                        map = L.map('map').setView([-1.603010, 103.583527], 7);

                        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                            maxZoom: 19,
                            attribution: '© <a href="http://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a>'
                        }).addTo(map);

                        function bindFeaturePopup(feature, layer) {
                            if (!feature.properties || !feature.properties.KAB_KOTA) return;

                            const kabName = feature.properties.KAB_KOTA;
                            const info = dataArray.find(item => item.nama_kabupaten === kabName);
                            const valText = info ? info.value : 'Data tidak tersedia';

                            const popupContent = `
                        <div class="popup-card">
                            <h5>${escapeHtml(kabName)}</h5>
                            <div class="line"></div>
                            <div class="text-wrapper">
                                <p>Data pada wilayah ini:</p>
                                <span class="popup-val-badge">${escapeHtml(valuePetaLabel)}: ${escapeHtml(valText)}</span>
                            </div>
                        </div>`;
                            layer.bindPopup(popupContent);
                        }

                        mapsJson = new L.GeoJSON.AJAX(["{{ asset('assets/geojson/Kab.Jambi.geojson') }}"], {
                            style: function() {
                                return {
                                    color: '#1a42a9',
                                    weight: 1.5,
                                    fillColor: '#3b82f6',
                                    fillOpacity: 0.22
                                };
                            },
                            onEachFeature: function(feature, layer) {
                                layer.on({
                                    mouseover: function(e) {
                                        e.target.setStyle({
                                            weight: 2.5,
                                            color: '#071952',
                                            fillColor: '#f59e0b',
                                            fillOpacity: 0.35
                                        });
                                    },
                                    mouseout: function(e) {
                                        if (mapsJson) mapsJson.resetStyle(e.target);
                                    }
                                });
                                bindFeaturePopup(feature, layer);
                            }
                        });

                        mapsJson.addTo(map);
                        setTimeout(() => map.invalidateSize(), 160);
                    }

                    const petaTabBtn = document.getElementById('nav-peta-tab');
                    if (petaTabBtn) {
                        petaTabBtn.addEventListener('shown.bs.tab', initJambiMap);
                    }

                    @if ($activeTab === 'peta')
                        document.addEventListener('DOMContentLoaded', initJambiMap);
                    @endif
                })();
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = window.location.href;
            const datasetTitle = @json($datasets->judul ?? 'Dataset Provinsi Jambi');
            const updatedAtRaw = @json((string) ($datasets->updated_at ?? ''));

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

            function flashCopied(btnId, noticeId, tempLabel, defaultLabel) {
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

            // Share URL & Social Links
            const shareUrlInput = document.getElementById('share-url');
            if (shareUrlInput) shareUrlInput.value = currentUrl;

            const fbEl = document.getElementById('facebook-share');
            const twEl = document.getElementById('twitter-share');
            const waEl = document.getElementById('whatsapp-share');

            if (fbEl) fbEl.href = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(currentUrl)}`;
            if (twEl) twEl.href =
                `https://twitter.com/intent/tweet?text=${encodeURIComponent(datasetTitle)}&url=${encodeURIComponent(currentUrl)}`;
            if (waEl) waEl.href =
                `https://api.whatsapp.com/send?text=${encodeURIComponent(datasetTitle + ' - ' + currentUrl)}`;

            const copyUrlBtn = document.getElementById('copy-url-btn');
            if (copyUrlBtn && shareUrlInput) {
                copyUrlBtn.addEventListener('click', () => {
                    copyTextSafely(shareUrlInput.value, () => {
                        flashCopied('copy-url-btn', 'copy-success', 'Tersalin!', 'Salin');
                    });
                });
            }

            // API Endpoint Copy Button (jika modal API tersedia)
            const copyApiBtn = document.getElementById('copy-api-btn');
            const apiInput = document.getElementById('api-endpoint-copy');
            if (copyApiBtn && apiInput) {
                copyApiBtn.addEventListener('click', () => {
                    copyTextSafely(apiInput.value, () => {
                        flashCopied('copy-api-btn', 'copy-api-success', 'Tersalin!', 'Salin URL');
                    });
                });
            }

            // Generator Kutipan Otomatis (aman via DOM node)
            const citationText = document.getElementById('citation-text');
            const citationFormat = document.getElementById('citation-format');

            function renderCitation(format) {
                if (!citationText) return;
                const parsed = updatedAtRaw ? new Date(updatedAtRaw) : null;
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

                citationText.textContent = '';
                const italicTitle = document.createElement('i');
                italicTitle.textContent = datasetTitle;

                if (format === 'mla') {
                    citationText.append(`Jambi Data Analytic Center. (${longDate}). `);
                    citationText.append(italicTitle);
                    citationText.append(`. ${accessShort}: ${currentUrl}.`);
                } else if (format === 'harvard') {
                    citationText.append(`Jambi Data Analytic Center. (${yearOnly}). `);
                    citationText.append(italicTitle);
                    citationText.append(` [Online]. Tersedia di: ${currentUrl}.`);
                } else {
                    citationText.append(`Jambi Data Analytic Center. (${longDate}). `);
                    citationText.append(italicTitle);
                    citationText.append(`. Diakses pada ${accessLong}, dari ${currentUrl}`);
                }
            }

            renderCitation('apa');

            if (citationFormat) {
                citationFormat.addEventListener('change', function() {
                    renderCitation(this.value);
                });
            }

            const copyCiteBtn = document.getElementById('copy-cite-btn');
            if (copyCiteBtn && citationText) {
                copyCiteBtn.addEventListener('click', () => {
                    copyTextSafely(citationText.innerText, () => {
                        flashCopied('copy-cite-btn', 'copy-success-citation', 'Tersalin!',
                            'Salin Kutipan');
                    });
                });
            }
        });
    </script>
@endsection
