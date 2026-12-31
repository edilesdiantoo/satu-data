@extends('website-view.layout.layout')
@section('title', 'Informasi Data Stunting')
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

        .stunting-page-wrapper {
            background:
                radial-gradient(circle at 92% 4%, rgba(26, 66, 169, 0.045) 0%, transparent 38%),
                radial-gradient(circle at 8% 16%, rgba(245, 158, 11, 0.04) 0%, transparent 32%),
                var(--jdac-bg-soft, #f6f8fc);
            padding: 32px 0 72px;
            min-height: 70vh;
        }

        /* =========================================================
                       EDITORIAL MASTHEAD
                       ========================================================= */
        .stunting-masthead {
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

        .stunting-masthead::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #071952 0%, #1a42a9 62%, #f59e0b 100%);
        }

        .stunting-masthead::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 260px;
            height: 100%;
            background-image: radial-gradient(rgba(26, 66, 169, 0.09) 1px, transparent 1px);
            background-size: 16px 16px;
            mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.7), transparent);
            -webkit-mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.7), transparent);
            pointer-events: none;
        }

        .stunting-masthead-inner {
            position: relative;
            z-index: 1;
        }

        .stunting-eyebrow {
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

        .stunting-eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: var(--jdac-gold, #f59e0b);
        }

        .stunting-page-title {
            font-size: clamp(1.45rem, 2.5vw, 1.95rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 8px;
            line-height: 1.25;
        }

        .stunting-count-pill {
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

        .stunting-page-subtitle {
            color: var(--jdac-muted, #475569);
            font-size: 14px;
            line-height: 1.6;
            max-width: 600px;
            margin-bottom: 0;
        }

        .masthead-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-stunting-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .btn-stunting-primary:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(26, 66, 169, 0.28);
        }

        .btn-stunting-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            color: var(--jdac-navy, #071952);
            border: 1px solid #cbd5e1;
            border-radius: 50px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.18s ease;
        }

        .btn-stunting-outline:hover {
            border-color: var(--jdac-blue, #1a42a9);
            color: var(--jdac-blue, #1a42a9);
            background: var(--jdac-blue-light, #eef4ff);
        }

        /* =========================================================
                       RINGKASAN EKSEKUTIF (Pengganti Callout Lama)
                       ========================================================= */
        .overview-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 20px;
            padding: 26px 28px;
            margin-bottom: 24px;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 10px 28px -20px rgba(7, 25, 82, 0.15);
        }

        .overview-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .overview-icon-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--jdac-blue-light, #eef4ff);
            color: var(--jdac-blue, #1a42a9);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .overview-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            margin-bottom: 2px;
        }

        .overview-meta {
            font-size: 12.5px;
            color: #64748b;
            margin: 0;
        }

        .overview-text {
            font-size: 14.5px;
            line-height: 1.78;
            color: #334155;
            margin-bottom: 20px;
        }

        .pillar-mini-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-top: 3px solid var(--jdac-blue, #1a42a9);
            border-radius: 14px;
            padding: 16px 18px;
            height: 100%;
            transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        .pillar-mini-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px -12px rgba(7, 25, 82, 0.2);
        }

        .pillar-mini-card.pillar-gold {
            border-top-color: var(--jdac-gold, #f59e0b);
        }

        .pillar-mini-card.pillar-teal {
            border-top-color: #0d9488;
        }

        .pillar-mini-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            margin-bottom: 6px;
        }

        .pillar-mini-card p {
            font-size: 13px;
            line-height: 1.55;
            color: #475569;
            margin: 0;
        }

        /* =========================================================
                       STICKY NAVIGASI TAB KATEGORI DASHBOARD
                       ========================================================= */
        .stunting-tabs-sticky {
            position: sticky;
            top: 82px;
            z-index: 25;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 16px;
            padding: 8px;
            margin-bottom: 24px;
            box-shadow: 0 8px 24px -16px rgba(7, 25, 82, 0.2);
        }

        .stunting-nav-pills {
            display: flex;
            flex-wrap: nowrap;
            gap: 8px;
            overflow-x: auto;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
            padding: 0;
            margin: 0;
            border: 0;
        }

        .stunting-nav-pills::-webkit-scrollbar {
            display: none;
        }

        .stunting-nav-pills .nav-link {
            border: 1px solid transparent;
            border-radius: 12px;
            padding: 11px 18px;
            font-size: 13.5px;
            font-weight: 700;
            color: #475569;
            background: transparent;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex: 1 0 auto;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .stunting-nav-pills .nav-link:hover {
            background: #f1f5f9;
            color: var(--jdac-navy, #071952);
        }

        .stunting-nav-pills .nav-link.active {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            box-shadow: 0 6px 16px -6px rgba(26, 66, 169, 0.48);
        }

        .tab-count-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 50px;
            background: #e2e8f0;
            color: #334155;
            font-variant-numeric: tabular-nums;
        }

        .stunting-nav-pills .nav-link.active .tab-count-badge {
            background: rgba(251, 191, 36, 0.24);
            color: var(--jdac-gold-bright, #fbbf24);
        }

        /* =========================================================
                       HEADER BAGIAN & QUICK JUMP
                       ========================================================= */
        .tab-section-head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
        }

        .tab-section-title {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tab-section-title::before {
            content: "";
            width: 5px;
            height: 22px;
            border-radius: 4px;
            background: var(--jdac-gold, #f59e0b);
            display: inline-block;
        }

        .tab-section-sub {
            font-size: 13.5px;
            color: #64748b;
            margin: 0;
        }

        .quick-jump-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .quick-jump-pill {
            font-size: 12px;
            font-weight: 600;
            color: var(--jdac-navy, #071952);
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 50px;
            padding: 5px 12px;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .quick-jump-pill:hover {
            background: var(--jdac-blue-light, #eef4ff);
            border-color: var(--jdac-blue, #1a42a9);
            color: var(--jdac-blue, #1a42a9);
        }

        /* =========================================================
                       KARTU EMBED TABLEAU & LAZY LOADER
                       ========================================================= */
        .viz-panel-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 18px;
            overflow: hidden;
            margin-bottom: 24px;
            scroll-margin-top: 162px;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 12px 30px -20px rgba(7, 25, 82, 0.16);
        }

        .viz-panel-header {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border-bottom: 1px solid #eef2f6;
            padding: 14px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .viz-panel-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .viz-index-badge {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #fbbf24;
            font-size: 12px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-variant-numeric: tabular-nums;
        }

        .viz-panel-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14.5px;
            font-weight: 700;
            color: var(--jdac-navy, #071952);
            margin: 0;
        }

        .viz-panel-meta {
            font-size: 11.5px;
            color: #64748b;
        }

        .viz-source-link {
            font-size: 12px;
            font-weight: 600;
            color: var(--jdac-blue, #1a42a9);
            background: var(--jdac-blue-light, #eef4ff);
            border: 1px solid #dbe6ff;
            border-radius: 50px;
            padding: 5px 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.15s ease;
        }

        .viz-source-link:hover {
            background: var(--jdac-blue, #1a42a9);
            color: #ffffff;
            border-color: var(--jdac-blue, #1a42a9);
        }

        .viz-panel-body {
            padding: 14px;
            background: #ffffff;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .tableau-lazy-host {
            position: relative;
            width: 100%;
            min-height: 360px;
            border-radius: 12px;
            background: #f8fafc;
            overflow: hidden;
        }

        .tableau-lazy-host .tableauPlaceholder,
        .tableau-lazy-host iframe {
            width: 100% !important;
            max-width: 100%;
            border: 0 !important;
            display: block;
        }

        .tableau-skeleton {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 24px;
            gap: 12px;
            background: linear-gradient(135deg, #f8fafc 0%, #eef4ff 100%);
            z-index: 2;
            transition: opacity 0.28s ease;
        }

        .tableau-skeleton.is-hidden {
            opacity: 0;
            pointer-events: none;
        }

        .tableau-skeleton-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--jdac-navy, #071952);
            margin: 0;
        }

        .tableau-skeleton-sub {
            font-size: 12.5px;
            color: #64748b;
            max-width: 360px;
            margin: 0;
        }

        .tableau-fallback-box {
            padding: 24px;
            text-align: center;
        }

        .tableau-fallback-box img {
            max-width: 100%;
            max-height: 460px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            margin-bottom: 14px;
        }

        /* =========================================================
                       ATTRIBUTION / CATATAN SUMBER
                       ========================================================= */
        .source-note-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid var(--jdac-gold, #f59e0b);
            border-radius: 14px;
            padding: 16px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
            color: #475569;
        }

        /* =========================================================
                       RESPONSIVE TABLET & MOBILE
                       ========================================================= */
        @media (max-width: 991.98px) {
            .masthead-actions {
                justify-content: flex-start;
            }
        }

        @media (max-width: 767.98px) {
            .stunting-page-wrapper {
                padding: 20px 0 48px;
            }

            .stunting-masthead {
                padding: 22px 18px;
                border-radius: 18px;
            }

            .stunting-masthead::after {
                display: none;
            }

            .stunting-count-pill {
                margin-left: 0;
                margin-top: 8px;
            }

            .overview-card {
                padding: 20px 18px;
                border-radius: 16px;
            }

            .overview-text {
                font-size: 13.8px;
            }

            /* Non-sticky di mobile agar ruang pandang chart lebih lega */
            .stunting-tabs-sticky {
                position: static;
            }

            .stunting-nav-pills .nav-link {
                padding: 9px 14px;
                font-size: 12.5px;
                flex: 0 0 auto;
            }

            .viz-panel-card {
                border-radius: 14px;
                scroll-margin-top: 80px;
            }

            .viz-panel-header {
                padding: 12px 14px;
            }

            .viz-panel-body {
                padding: 8px;
            }

            .tableau-lazy-host {
                min-height: 300px;
            }
        }

        @media (max-width: 575.98px) {

            .masthead-actions .btn-stunting-primary,
            .masthead-actions .btn-stunting-outline {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    @php
        $giziDashboards = [
            [
                'id' => 'viz1700294294417',
                'title' => 'Dashboard 1 — Masalah Gizi Pada Balita',
                'label' => 'Visual 1',
                'path' => 'shared/CJ2ZBY78W',
                'static' => 'https://public.tableau.com/static/images/CJ/CJ2ZBY78W/1.png',
                'rss' => 'https://public.tableau.com/static/images/CJ/CJ2ZBY78W/1_rss.png',
                'alt' => 'Dashboard 1',
                'tabs' => 'no',
                'filter' => null,
                'mode' => 'fixed',
                'heightLg' => 800,
                'heightSm' => 727,
            ],
            [
                'id' => 'viz1700294446213',
                'title' => 'Dashboard 1 — Masalah Gizi Pada Balita (Lanjutan)',
                'label' => 'Visual 2',
                'path' => 'shared/FNHPT6T9C',
                'static' => 'https://public.tableau.com/static/images/FN/FNHPT6T9C/1.png',
                'rss' => 'https://public.tableau.com/static/images/FN/FNHPT6T9C/1_rss.png',
                'alt' => 'Dashboard 1',
                'tabs' => 'no',
                'filter' => null,
                'mode' => 'fixed',
                'heightLg' => 800,
                'heightSm' => 727,
            ],
            [
                'id' => 'viz1700294524248',
                'title' => 'Dashboard 1 — Masalah Gizi Pada Balita (Detail)',
                'label' => 'Visual 3',
                'path' => 'shared/63F7N9STS',
                'static' => 'https://public.tableau.com/static/images/63/63F7N9STS/1.png',
                'rss' => 'https://public.tableau.com/static/images/63/63F7N9STS/1_rss.png',
                'alt' => 'Dashboard 1',
                'tabs' => null,
                'filter' => null,
                'mode' => 'fixed',
                'heightLg' => 800,
                'heightSm' => 727,
            ],
            [
                'id' => 'viz1700295018178',
                'title' => 'Dashboard 2 — Indikator Gizi Balita',
                'label' => 'Visual 4',
                'path' => 'shared/YN3JC6PTM',
                'static' => 'https://public.tableau.com/static/images/YN/YN3JC6PTM/1.png',
                'rss' => 'https://public.tableau.com/static/images/YN/YN3JC6PTM/1_rss.png',
                'alt' => 'Dashboard 2',
                'tabs' => 'no',
                'filter' => null,
                'mode' => 'fixed',
                'heightLg' => 800,
                'heightSm' => 727,
            ],
            [
                'id' => 'viz1700295273812',
                'title' => 'Dashboard 2 (2) — Indikator Gizi Balita',
                'label' => 'Visual 5',
                'path' => 'shared/MGKDGRPTT',
                'static' => 'https://public.tableau.com/static/images/MG/MGKDGRPTT/1.png',
                'rss' => 'https://public.tableau.com/static/images/MG/MGKDGRPTT/1_rss.png',
                'alt' => 'Dashboard 2 (2)',
                'tabs' => null,
                'filter' => null,
                'mode' => 'fixed',
                'heightLg' => 795,
                'heightSm' => 727,
            ],
            [
                'id' => 'viz1700295358733',
                'title' => 'Dashboard 3 — Ringkasan Masalah Gizi',
                'label' => 'Visual 6',
                'path' => 'shared/D7BK4X2F5',
                'static' => 'https://public.tableau.com/static/images/D7/D7BK4X2F5/1.png',
                'rss' => 'https://public.tableau.com/static/images/D7/D7BK4X2F5/1_rss.png',
                'alt' => 'Dashboard 3',
                'tabs' => 'no',
                'filter' => null,
                'mode' => 'fixed',
                'heightLg' => 795,
                'heightSm' => 727,
            ],
        ];

        $penyebabDashboards = [
            [
                'id' => 'viz1700298083941',
                'title' => 'DB KAB DIRECT — Penyebab Langsung Stunting',
                'label' => 'Direct',
                'path' => 'shared/YQ7CHD2XW',
                'static' => 'https://public.tableau.com/static/images/YQ/YQ7CHD2XW/1.png',
                'rss' => 'https://public.tableau.com/static/images/YQ/YQ7CHD2XW/1_rss.png',
                'alt' => 'DB KAB DIRECT',
                'tabs' => 'no',
                'filter' => 'publish=yes',
                'mode' => 'ratio',
                'ratio' => 0.75,
            ],
            [
                'id' => 'viz1700298164951',
                'title' => 'DB KAB DIRECT BAR — Grafik Batang Penyebab Langsung',
                'label' => 'Direct Bar',
                'path' => 'shared/NQWFGCNSX',
                'static' => 'https://public.tableau.com/static/images/NQ/NQWFGCNSX/1.png',
                'rss' => 'https://public.tableau.com/static/images/NQ/NQWFGCNSX/1_rss.png',
                'alt' => 'DB KAB DIRECT BAR',
                'tabs' => 'no',
                'filter' => 'publish=yes',
                'mode' => 'ratio',
                'ratio' => 0.75,
            ],
        ];

        $cakupanDashboards = [
            [
                'id' => 'viz1700298351582',
                'title' => 'DB KAB — Cakupan Intervensi Tingkat Kabupaten/Kota',
                'label' => 'Cakupan',
                'path' => 'shared/M9CF82QXY',
                'static' => 'https://public.tableau.com/static/images/M9/M9CF82QXY/1.png',
                'rss' => 'https://public.tableau.com/static/images/M9/M9CF82QXY/1_rss.png',
                'alt' => 'DB KAB',
                'tabs' => 'no',
                'filter' => 'publish=yes',
                'mode' => 'ratio',
                'ratio' => 0.75,
            ],
        ];

        $totalDashboard = count($giziDashboards) + count($penyebabDashboards) + count($cakupanDashboards);
    @endphp

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Publikasi & Informasi</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li>Informasi</li>
                        <li>Stunting</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="stunting-page-wrapper">
            <div class="container">
                <!-- Editorial Masthead -->
                <div class="stunting-masthead">
                    <div class="stunting-masthead-inner">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-7">
                                <span class="stunting-eyebrow">Publikasi & Informasi Tematik</span>
                                <h1 class="stunting-page-title">
                                    Data Stunting Provinsi Jambi
                                    <span class="stunting-count-pill">
                                        <i class="bi bi-bar-chart-line-fill text-primary"></i>
                                        {{ $totalDashboard }} dashboard interaktif
                                    </span>
                                </h1>
                                <p class="stunting-page-subtitle">
                                    Visualisasi masalah gizi balita, penyebab langsung stunting, serta cakupan intervensi
                                    tingkat Kabupaten/Kota yang bersumber dari dashboard resmi nasional.
                                </p>
                            </div>
                            <div class="col-lg-5">
                                <div class="masthead-actions">
                                    <a href="{{ route('web-datasets.index', ['judul' => 'Stunting']) }}"
                                        class="btn-stunting-primary">
                                        <i class="bi bi-database"></i> Dataset Sektoral Stunting
                                    </a>
                                    <a href="https://dashboard.stunting.go.id/" target="_blank" rel="noopener noreferrer"
                                        class="btn-stunting-outline">
                                        Sumber Asli <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan: Stunting dan Penyebabnya -->
                <div class="overview-card">
                    <div class="overview-header">
                        <div class="overview-icon-box">
                            <i class="bi bi-heart-pulse-fill"></i>
                        </div>
                        <div>
                            <h2 class="overview-title">Stunting dan Penyebabnya</h2>
                            <p class="overview-meta">Ringkasan konsep gizi balita & kerangka intervensi pencegahan stunting
                            </p>
                        </div>
                    </div>

                    <p class="overview-text">
                        Masalah gizi pada balita merupakan masalah Kesehatan Masyarakat yang masih tergolong tinggi di
                        Indonesia, baik yang bersifat akut maupun kronis. <strong><em>Stunting</em></strong> atau anak
                        pendek berdasarkan umur merupakan <u>salah satu</u> indikator kondisi gagal tumbuh pada anak berusia
                        di bawah lima tahun (balita) akibat kekurangan asupan gizi kronis dan infeksi berulang terutama pada
                        <strong>periode 1.000 Hari Pertama Kehidupan (HPK), yaitu dari janin hingga anak berusia 23
                            bulan</strong>. Karenanya periode 1.000 HPK ini disebut pula sebagai <strong>periode
                            Emas</strong> untuk melakukan pencegahan atau koreksi masalah stunting dengan berbagai
                        intervensi gizi spesifik dan sensitif. <strong>Intervensi gizi spesifik</strong> terdiri dari
                        berbagai program yang bertujuan untuk <strong>menanggulangi penyebab langsung</strong> masalah
                        stunting, sementara <strong>intervensi gizi sensitif</strong> merupakan kelompok program yang
                        bertujuan untuk <strong>menanggulangi berbagai penyebab tak langsung</strong> dari stunting.
                    </p>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="pillar-mini-card pillar-gold">
                                <div class="pillar-mini-label">
                                    <i class="bi bi-star-fill text-warning"></i>
                                    Periode Emas (1.000 HPK)
                                </div>
                                <p>Rentang kritis mulai dari masa janin hingga anak berusia 23 bulan untuk pencegahan atau
                                    koreksi stunting.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="pillar-mini-card">
                                <div class="pillar-mini-label">
                                    <i class="bi bi-bullseye text-primary"></i>
                                    Intervensi Gizi Spesifik
                                </div>
                                <p>Kelompok program yang bertujuan menanggulangi <strong>penyebab langsung</strong> masalah
                                    stunting pada balita.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="pillar-mini-card pillar-teal">
                                <div class="pillar-mini-label">
                                    <i class="bi bi-shield-check" style="color: #0d9488;"></i>
                                    Intervensi Gizi Sensitif
                                </div>
                                <p>Kelompok program yang bertujuan menanggulangi <strong>penyebab tak langsung</strong> dari
                                    stunting.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sticky Tab Navigasi Kategori Dashboard -->
                <div class="stunting-tabs-sticky" id="stuntingTabsAnchor">
                    <ul class="nav nav-pills stunting-nav-pills" id="stuntingTabNav" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tab-gizi-btn" data-bs-toggle="pill"
                                data-bs-target="#tab-gizi" type="button" role="tab" aria-controls="tab-gizi"
                                aria-selected="true">
                                <i class="bi bi-activity"></i>
                                <span>Masalah Gizi Pada Balita</span>
                                <span class="tab-count-badge">{{ count($giziDashboards) }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-penyebab-btn" data-bs-toggle="pill"
                                data-bs-target="#tab-penyebab" type="button" role="tab" aria-controls="tab-penyebab"
                                aria-selected="false">
                                <i class="bi bi-diagram-3"></i>
                                <span>Penyebab Langsung Stunting</span>
                                <span class="tab-count-badge">{{ count($penyebabDashboards) }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-cakupan-btn" data-bs-toggle="pill"
                                data-bs-target="#tab-cakupan" type="button" role="tab" aria-controls="tab-cakupan"
                                aria-selected="false">
                                <i class="bi bi-pie-chart"></i>
                                <span>Cakupan Intervensi</span>
                                <span class="tab-count-badge">{{ count($cakupanDashboards) }}</span>
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Isi Tab -->
                <div class="tab-content" id="stuntingTabContent">
                    <!-- TAB 1: Masalah Gizi Pada Balita -->
                    <div class="tab-pane fade show active" id="tab-gizi" role="tabpanel" aria-labelledby="tab-gizi-btn"
                        tabindex="0">
                        <div class="tab-section-head">
                            <div>
                                <h2 class="tab-section-title">Masalah Gizi Pada Balita</h2>
                                <p class="tab-section-sub">Tingkat Kabupaten/Kota — Dashboard akan dimuat otomatis saat
                                    digulir agar halaman tetap cepat.</p>
                            </div>
                            <div class="quick-jump-strip">
                                @foreach ($giziDashboards as $idx => $viz)
                                    <a href="#card-{{ $viz['id'] }}" class="quick-jump-pill">
                                        #{{ $idx + 1 }} {{ $viz['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        @foreach ($giziDashboards as $idx => $viz)
                            <article class="viz-panel-card" id="card-{{ $viz['id'] }}">
                                <div class="viz-panel-header">
                                    <div class="viz-panel-title-wrap">
                                        <span
                                            class="viz-index-badge">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                        <div>
                                            <h3 class="viz-panel-title">{{ $viz['title'] }}</h3>
                                            <div class="viz-panel-meta">Tingkat Kabupaten/Kota • Interaktif (Tableau
                                                Public)</div>
                                        </div>
                                    </div>
                                    <a href="https://dashboard.stunting.go.id/" target="_blank" rel="noopener noreferrer"
                                        class="viz-source-link">
                                        Buka Sumber <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                </div>
                                <div class="viz-panel-body">
                                    <div class="tableau-lazy-host" data-viz-id="{{ $viz['id'] }}"
                                        data-viz-path="{{ $viz['path'] }}" data-viz-static="{{ $viz['static'] }}"
                                        data-viz-rss="{{ $viz['rss'] }}" data-viz-alt="{{ $viz['alt'] }}"
                                        data-viz-tabs="{{ $viz['tabs'] ?? '' }}"
                                        data-viz-filter="{{ $viz['filter'] ?? '' }}" data-viz-mode="{{ $viz['mode'] }}"
                                        data-viz-height-lg="{{ $viz['heightLg'] ?? 800 }}"
                                        data-viz-height-sm="{{ $viz['heightSm'] ?? 727 }}"
                                        data-viz-ratio="{{ $viz['ratio'] ?? 0.75 }}">
                                        <div class="tableau-skeleton">
                                            <div class="spinner-border text-primary" style="width: 2rem; height: 2rem;"
                                                role="status">
                                                <span class="visually-hidden">Memuat...</span>
                                            </div>
                                            <p class="tableau-skeleton-title">{{ $viz['title'] }}</p>
                                            <p class="tableau-skeleton-sub">Menyiapkan visualisasi interaktif dari Tableau
                                                Public...</p>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3 tableau-load-now">
                                                Muat Sekarang
                                            </button>
                                        </div>
                                        <noscript>
                                            <div class="tableau-fallback-box">
                                                <a href="https://dashboard.stunting.go.id/" target="_blank"
                                                    rel="noopener noreferrer">
                                                    <img alt="{{ $viz['alt'] }}" src="{{ $viz['rss'] }}">
                                                </a>
                                            </div>
                                        </noscript>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- TAB 2: Penyebab Langsung Stunting -->
                    <div class="tab-pane fade" id="tab-penyebab" role="tabpanel" aria-labelledby="tab-penyebab-btn"
                        tabindex="0">
                        <div class="tab-section-head">
                            <div>
                                <h2 class="tab-section-title">Penyebab Langsung Stunting</h2>
                                <p class="tab-section-sub">Visualisasi indikator faktor penyebab langsung stunting tingkat
                                    Kabupaten/Kota.</p>
                            </div>
                        </div>

                        @foreach ($penyebabDashboards as $idx => $viz)
                            <article class="viz-panel-card" id="card-{{ $viz['id'] }}">
                                <div class="viz-panel-header">
                                    <div class="viz-panel-title-wrap">
                                        <span
                                            class="viz-index-badge">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                        <div>
                                            <h3 class="viz-panel-title">{{ $viz['title'] }}</h3>
                                            <div class="viz-panel-meta">Tingkat Kabupaten/Kota • Interaktif (Tableau
                                                Public)</div>
                                        </div>
                                    </div>
                                    <a href="https://dashboard.stunting.go.id/" target="_blank" rel="noopener noreferrer"
                                        class="viz-source-link">
                                        Buka Sumber <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                </div>
                                <div class="viz-panel-body">
                                    <div class="tableau-lazy-host" data-viz-id="{{ $viz['id'] }}"
                                        data-viz-path="{{ $viz['path'] }}" data-viz-static="{{ $viz['static'] }}"
                                        data-viz-rss="{{ $viz['rss'] }}" data-viz-alt="{{ $viz['alt'] }}"
                                        data-viz-tabs="{{ $viz['tabs'] ?? '' }}"
                                        data-viz-filter="{{ $viz['filter'] ?? '' }}" data-viz-mode="{{ $viz['mode'] }}"
                                        data-viz-ratio="{{ $viz['ratio'] ?? 0.75 }}">
                                        <div class="tableau-skeleton">
                                            <div class="spinner-border text-primary" style="width: 2rem; height: 2rem;"
                                                role="status">
                                                <span class="visually-hidden">Memuat...</span>
                                            </div>
                                            <p class="tableau-skeleton-title">{{ $viz['title'] }}</p>
                                            <p class="tableau-skeleton-sub">Menyiapkan visualisasi interaktif dari Tableau
                                                Public...</p>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3 tableau-load-now">
                                                Muat Sekarang
                                            </button>
                                        </div>
                                        <noscript>
                                            <div class="tableau-fallback-box">
                                                <a href="https://dashboard.stunting.go.id/" target="_blank"
                                                    rel="noopener noreferrer">
                                                    <img alt="{{ $viz['alt'] }}" src="{{ $viz['rss'] }}">
                                                </a>
                                            </div>
                                        </noscript>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- TAB 3: Cakupan Intervensi -->
                    <div class="tab-pane fade" id="tab-cakupan" role="tabpanel" aria-labelledby="tab-cakupan-btn"
                        tabindex="0">
                        <div class="tab-section-head">
                            <div>
                                <h2 class="tab-section-title">Cakupan Intervensi</h2>
                                <p class="tab-section-sub">Gambaran capaian program intervensi gizi tingkat Kabupaten/Kota.
                                </p>
                            </div>
                        </div>

                        @foreach ($cakupanDashboards as $idx => $viz)
                            <article class="viz-panel-card" id="card-{{ $viz['id'] }}">
                                <div class="viz-panel-header">
                                    <div class="viz-panel-title-wrap">
                                        <span
                                            class="viz-index-badge">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                        <div>
                                            <h3 class="viz-panel-title">{{ $viz['title'] }}</h3>
                                            <div class="viz-panel-meta">Tingkat Kabupaten/Kota • Interaktif (Tableau
                                                Public)</div>
                                        </div>
                                    </div>
                                    <a href="https://dashboard.stunting.go.id/" target="_blank" rel="noopener noreferrer"
                                        class="viz-source-link">
                                        Buka Sumber <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                </div>
                                <div class="viz-panel-body">
                                    <div class="tableau-lazy-host" data-viz-id="{{ $viz['id'] }}"
                                        data-viz-path="{{ $viz['path'] }}" data-viz-static="{{ $viz['static'] }}"
                                        data-viz-rss="{{ $viz['rss'] }}" data-viz-alt="{{ $viz['alt'] }}"
                                        data-viz-tabs="{{ $viz['tabs'] ?? '' }}"
                                        data-viz-filter="{{ $viz['filter'] ?? '' }}" data-viz-mode="{{ $viz['mode'] }}"
                                        data-viz-ratio="{{ $viz['ratio'] ?? 0.75 }}">
                                        <div class="tableau-skeleton">
                                            <div class="spinner-border text-primary" style="width: 2rem; height: 2rem;"
                                                role="status">
                                                <span class="visually-hidden">Memuat...</span>
                                            </div>
                                            <p class="tableau-skeleton-title">{{ $viz['title'] }}</p>
                                            <p class="tableau-skeleton-sub">Menyiapkan visualisasi interaktif dari Tableau
                                                Public...</p>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3 tableau-load-now">
                                                Muat Sekarang
                                            </button>
                                        </div>
                                        <noscript>
                                            <div class="tableau-fallback-box">
                                                <a href="https://dashboard.stunting.go.id/" target="_blank"
                                                    rel="noopener noreferrer">
                                                    <img alt="{{ $viz['alt'] }}" src="{{ $viz['rss'] }}">
                                                </a>
                                            </div>
                                        </noscript>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                <!-- Catatan Sumber -->
                <div class="source-note-card mt-2">
                    <div>
                        <i class="bi bi-info-circle-fill text-warning me-2"></i>
                        <strong>Sumber Visualisasi:</strong> Seluruh dashboard interaktif di atas disematkan dari portal
                        resmi
                        <a href="https://dashboard.stunting.go.id/" target="_blank" rel="noopener noreferrer"
                            class="fw-semibold text-decoration-none">dashboard.stunting.go.id</a>
                        melalui Tableau Public. Apabila grafik belum tampil, pastikan koneksi internet aktif atau buka
                        tautan sumber secara langsung.
                    </div>
                    <a href="{{ route('web-datasets.index', ['judul' => 'Stunting']) }}"
                        class="btn-stunting-outline py-1 px-3 small">
                        Cari Dataset Terkait <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>
    </main><!-- End #main -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hosts = document.querySelectorAll('.tableau-lazy-host');
            const TAB_HASH_MAP = {
                '#gizi': 'tab-gizi-btn',
                '#penyebab': 'tab-penyebab-btn',
                '#cakupan': 'tab-cakupan-btn'
            };

            function computeHeight(host) {
                const width = Math.max(host.offsetWidth || 320, 300);
                const mode = host.getAttribute('data-viz-mode');

                if (mode === 'ratio') {
                    const ratio = parseFloat(host.getAttribute('data-viz-ratio') || '0.75');
                    const h = Math.round(width * ratio);
                    return Math.max(420, Math.min(860, h));
                }

                const hLg = parseInt(host.getAttribute('data-viz-height-lg') || '800', 10);
                const hSm = parseInt(host.getAttribute('data-viz-height-sm') || '727', 10);
                return width > 500 ? hLg : hSm;
            }

            function renderFallback(host) {
                const skeleton = host.querySelector('.tableau-skeleton');
                const rss = host.getAttribute('data-viz-rss');
                const alt = host.getAttribute('data-viz-alt') || 'Dashboard Stunting';
                if (!skeleton) return;

                skeleton.classList.remove('is-hidden');
                skeleton.innerHTML = `
                    <div class="tableau-fallback-box">
                        <img src="${rss}" alt="${alt}" loading="lazy">
                        <p class="tableau-skeleton-title mb-1">Visualisasi interaktif gagal dimuat</p>
                        <p class="tableau-skeleton-sub mx-auto mb-3">Tampilan di atas adalah pratinjau statis. Periksa koneksi jaringan atau buka sumber asli.</p>
                        <a href="https://dashboard.stunting.go.id/" target="_blank" rel="noopener noreferrer"
                           class="btn btn-sm btn-primary rounded-pill px-4" style="background-color: #1a42a9;">
                            Buka dashboard.stunting.go.id
                        </a>
                    </div>
                `;
            }

            function loadTableauHost(host) {
                if (!host || host.dataset.loaded === '1') return;

                // Jangan inisialisasi jika tab sedang tersembunyi (offsetWidth == 0)
                if (host.offsetParent === null || host.offsetWidth === 0) return;

                host.dataset.loaded = '1';

                const vizId = host.getAttribute('data-viz-id');
                const path = host.getAttribute('data-viz-path');
                const staticImg = host.getAttribute('data-viz-static');
                const tabs = host.getAttribute('data-viz-tabs');
                const filter = host.getAttribute('data-viz-filter');
                const heightPx = computeHeight(host);

                host.style.minHeight = heightPx + 'px';

                const placeholder = document.createElement('div');
                placeholder.className = 'tableauPlaceholder';
                placeholder.id = vizId;
                placeholder.style.position = 'relative';
                placeholder.style.width = '100%';

                const obj = document.createElement('object');
                obj.className = 'tableauViz';
                obj.style.display = 'none';
                obj.style.width = '100%';
                obj.style.height = heightPx + 'px';

                const params = [
                    ['host_url', 'https%3A%2F%2Fpublic.tableau.com%2F'],
                    ['embed_code_version', '3'],
                    ['path', path],
                    ['toolbar', 'yes'],
                    ['static_image', staticImg],
                    ['animate_transition', 'yes'],
                    ['display_static_image', 'yes'],
                    ['display_spinner', 'yes'],
                    ['display_overlay', 'yes'],
                    ['display_count', 'yes'],
                    ['language', 'en-US']
                ];

                if (tabs) {
                    params.push(['tabs', tabs]);
                }
                if (filter) {
                    params.push(['filter', filter]);
                }

                params.forEach(([name, value]) => {
                    const param = document.createElement('param');
                    param.setAttribute('name', name);
                    param.setAttribute('value', value);
                    obj.appendChild(param);
                });

                placeholder.appendChild(obj);
                host.appendChild(placeholder);

                const scriptEl = document.createElement('script');
                scriptEl.src = 'https://public.tableau.com/javascripts/api/viz_v1.js';
                scriptEl.async = true;

                const hideSkeleton = () => {
                    const sk = host.querySelector('.tableau-skeleton');
                    if (sk) {
                        sk.classList.add('is-hidden');
                        setTimeout(() => sk.remove(), 300);
                    }
                };

                scriptEl.onload = function() {
                    const checkIframe = () => {
                        if (host.querySelector('iframe')) {
                            hideSkeleton();
                            return true;
                        }
                        return false;
                    };
                    if (!checkIframe()) {
                        const mo = new MutationObserver(() => {
                            if (checkIframe()) mo.disconnect();
                        });
                        mo.observe(placeholder, {
                            childList: true,
                            subtree: true
                        });
                        setTimeout(() => {
                            mo.disconnect();
                            hideSkeleton();
                        }, 4000);
                    }
                };

                scriptEl.onerror = function() {
                    renderFallback(host);
                };

                placeholder.insertBefore(scriptEl, obj);
            }

            // Observer untuk lazy-load saat kartu masuk atau mendekati layar
            const observer = ('IntersectionObserver' in window) ?
                new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const host = entry.target;
                            loadTableauHost(host);
                            if (host.dataset.loaded === '1') {
                                observer.unobserve(host);
                            }
                        }
                    });
                }, {
                    rootMargin: '250px 0px'
                }) :
                null;

            hosts.forEach(host => {
                const manualBtn = host.querySelector('.tableau-load-now');
                if (manualBtn) {
                    manualBtn.addEventListener('click', () => loadTableauHost(host));
                }
                if (observer) {
                    observer.observe(host);
                }
            });

            // Saat berpindah tab, muat dashboard pertama di tab aktif & lanjutkan observer
            document.querySelectorAll('#stuntingTabNav button[data-bs-toggle="pill"]').forEach(tabBtn => {
                tabBtn.addEventListener('shown.bs.tab', function(e) {
                    const targetSelector = e.target.getAttribute('data-bs-target');
                    const pane = document.querySelector(targetSelector);
                    if (!pane) return;

                    const paneHosts = pane.querySelectorAll('.tableau-lazy-host');
                    if (paneHosts.length > 0) {
                        loadTableauHost(paneHosts[0]);
                        paneHosts.forEach(h => {
                            if (observer && h.dataset.loaded !== '1') {
                                observer.observe(h);
                            } else if (!observer) {
                                loadTableauHost(h);
                            }
                        });
                    }
                });
            });

            // Quick jump halus di dalam tab 1 sekaligus memicu lazy-load kartu tujuan
            document.querySelectorAll('.quick-jump-pill').forEach(link => {
                link.addEventListener('click', function(e) {
                    const targetId = this.getAttribute('href');
                    const targetEl = document.querySelector(targetId);
                    if (!targetEl) return;
                    e.preventDefault();
                    targetEl.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    const host = targetEl.querySelector('.tableau-lazy-host');
                    if (host) loadTableauHost(host);
                });
            });

            // Dukungan tautan hash langsung (#penyebab / #cakupan)
            const hash = window.location.hash;
            if (hash && TAB_HASH_MAP[hash]) {
                const btn = document.getElementById(TAB_HASH_MAP[hash]);
                if (btn && typeof bootstrap !== 'undefined') {
                    const tab = bootstrap.Tab.getOrCreateInstance(btn);
                    tab.show();
                    setTimeout(() => {
                        const anchor = document.getElementById('stuntingTabsAnchor');
                        if (anchor) anchor.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }, 150);
                }
            } else if (!observer) {
                hosts.forEach(host => loadTableauHost(host));
            }
        });
    </script>
@endsection
