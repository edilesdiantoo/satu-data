<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>OPEN DATA PROVINSI JAMBI - Jambi Data & Analytic Center</title>
    <meta name="description"
        content="Portal Resmi Satu Data Provinsi Jambi - Pusat Data Statistik Sektoral dan Statistik Dasar oleh Dinas Komunikasi dan Informatika Provinsi Jambi.">
    <meta name="keywords"
        content="Open Data Jambi, Satu Data Indonesia, JDAC, Statistik Sektoral Jambi, Statistik Dasar BPS Jambi, Diskominfo Provinsi Jambi">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Preconnect & Google Fonts (display=swap agar teks tampil instan) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Core Critical CSS -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/mycustom.css') }}" rel="stylesheet">

    <!-- Non-Critical Icon & Animation CSS (Dimuat asinkron agar tidak menghambat FCP/LCP) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" media="print" onload="this.media='all'">
    <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet" media="print"
        onload="this.media='all'">
    <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet" media="print"
        onload="this.media='all'">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    </noscript>

    <style>
        :root {
            --jdac-navy: #071952;
            --jdac-navy-dark: #041038;
            --jdac-blue: #1a42a9;
            --jdac-blue-light: #eef4ff;
            --jdac-gold: #f59e0b;
            --jdac-gold-bright: #fbbf24;
            --jdac-text: #0f172a;
            --jdac-muted: #475569;
            --jdac-bg-soft: #f8fafc;
            --jdac-border: #e2e8f0;
        }

        html,
        body {
            overflow-x: clip;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--jdac-text);
            background-color: #ffffff;
        }

        body.mobile-nav-open {
            overflow: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Montserrat', sans-serif;
        }

        /* Skip link standar aksesibilitas portal pemerintah */
        .skip-link {
            position: absolute;
            top: -48px;
            left: 16px;
            background: var(--jdac-gold);
            color: var(--jdac-navy-dark);
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
            z-index: 2000;
            text-decoration: none;
            transition: top 0.2s ease;
        }

        .skip-link:focus {
            top: 12px;
        }

        /* Top Gov Bar (Identitas Resmi Pemerintah Provinsi Jambi) */
        .gov-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 34px;
            background-color: var(--jdac-navy-dark);
            color: rgba(255, 255, 255, 0.92);
            font-size: 12px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            z-index: 1031;
            transition: transform 0.25s ease;
        }

        .gov-topbar a {
            color: var(--jdac-gold-bright);
            text-decoration: none;
            font-weight: 600;
        }

        .gov-topbar a:hover {
            text-decoration: underline;
        }

        /* Header menyatu mulus dengan Topbar (tanpa backdrop-filter agar menu mobile tidak terjepit) */
        #header {
            top: 34px !important;
            z-index: 1030;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            transition: top 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease;
        }

        body.scrolled-down .gov-topbar {
            transform: translateY(-100%);
        }

        body.scrolled-down #header,
        #header.header-scrolled {
            top: 0 !important;
            background: rgba(7, 25, 82, 0.98) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            box-shadow: 0 4px 20px rgba(4, 16, 56, 0.22);
        }

        #header.mobile-nav-open {
            z-index: 9999 !important;
            transform: none !important;
            filter: none !important;
            overflow: visible !important;
        }

        /* =========================================================
           MOBILE NAV OVERLAY (Full Viewport & Rapi)
           ========================================================= */
        #header #navbar.navbar-mobile {
            position: fixed !important;
            inset: 0 !important;
            width: 100vw !important;
            height: 100dvh !important;
            background: rgba(4, 16, 56, 0.88) !important;
            z-index: 9999 !important;
            overflow: hidden !important;
        }

        #header #navbar.navbar-mobile .mobile-nav-toggle {
            position: fixed !important;
            top: 16px !important;
            right: 18px !important;
            color: #ffffff !important;
            font-size: 28px !important;
            z-index: 10001 !important;
            cursor: pointer;
        }

        #header #navbar.navbar-mobile>ul {
            display: block !important;
            position: fixed !important;
            top: 62px !important;
            right: 16px !important;
            bottom: 16px !important;
            left: 16px !important;
            padding: 12px 0 !important;
            margin: 0 !important;
            border-radius: 14px !important;
            background-color: #ffffff !important;
            overflow-y: auto !important;
            z-index: 10000 !important;
            box-shadow: 0 20px 50px rgba(4, 16, 56, 0.35) !important;
        }

        #header #navbar.navbar-mobile>ul>li {
            display: block !important;
            padding: 0 !important;
        }

        #header #navbar.navbar-mobile a,
        #header #navbar.navbar-mobile a:focus {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            padding: 12px 20px !important;
            font-size: 14.5px !important;
            font-weight: 600 !important;
            color: var(--jdac-navy) !important;
        }

        #header #navbar.navbar-mobile a:hover,
        #header #navbar.navbar-mobile .active,
        #header #navbar.navbar-mobile li:hover>a {
            color: var(--jdac-blue) !important;
            background-color: var(--jdac-blue-light);
        }

        #header #navbar.navbar-mobile .dropdown ul {
            position: static !important;
            display: none !important;
            margin: 4px 16px 10px !important;
            padding: 6px 0 !important;
            background: #f8fafc !important;
            border-radius: 10px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: none !important;
            opacity: 1 !important;
            visibility: visible !important;
        }

        #header #navbar.navbar-mobile .dropdown ul a {
            padding: 9px 16px !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
        }

        #header #navbar.navbar-mobile .dropdown>.dropdown-active {
            display: block !important;
        }

        @media (max-width: 768px) {
            .gov-topbar {
                display: none;
            }

            #header {
                top: 0 !important;
            }
        }

        /* =========================================================
           HERO SECTION (Gelombang Presisi & Foto Pimpinan Proporsional)
           ========================================================= */
        #hero {
            width: 100%;
            height: auto !important;
            min-height: auto !important;
            background-color: #051342;
            padding: 96px 0 0 0 !important;
            position: relative;
            overflow: hidden;
        }

        #hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 78% 45%, rgba(251, 191, 36, 0.14) 0%, transparent 48%),
                linear-gradient(125deg, rgba(4, 16, 56, 0.88) 0%, rgba(13, 43, 130, 0.78) 55%, rgba(26, 66, 169, 0.74) 100%);
            z-index: 1;
            pointer-events: none;
        }

        #hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 28px 28px;
            z-index: 2;
            pointer-events: none;
        }

        .hero-left-content {
            align-self: center;
            padding-top: 0;
            padding-bottom: 56px;
        }

        .sdi-pill-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #ffffff;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        #hero h1 {
            font-size: clamp(1.9rem, 3.2vw, 2.8rem);
            font-weight: 800;
            line-height: 1.22;
            color: #ffffff;
            margin-bottom: 14px;
        }

        #hero h1 span {
            color: var(--jdac-gold-bright);
            border-bottom: 3px solid var(--jdac-gold-bright);
            padding-bottom: 2px;
        }

        #hero h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 24px;
            max-width: 600px;
        }

        /* Integrated Search Bar */
        .hero-search-box {
            background: #ffffff;
            padding: 6px;
            border-radius: 50px;
            box-shadow: 0 14px 32px rgba(4, 16, 56, 0.3);
            display: flex;
            align-items: center;
            gap: 6px;
            max-width: 630px;
        }

        .hero-search-select {
            border: none;
            background-color: #f1f5f9;
            color: var(--jdac-navy);
            font-weight: 700;
            font-size: 13px;
            border-radius: 50px;
            padding: 10px 14px;
            max-width: 175px;
            cursor: pointer;
        }

        .hero-search-select:focus {
            outline: none;
            box-shadow: none;
        }

        .hero-search-input {
            border: none !important;
            box-shadow: none !important;
            font-size: 14px;
            padding-left: 10px;
        }

        .hero-search-btn {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 10px 22px;
            font-weight: 700;
            font-size: 13.5px;
            white-space: nowrap;
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .hero-search-btn:hover {
            background: linear-gradient(135deg, #d97706, #b45309);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .hero-populer-tag {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            padding: 5px 12px;
            border-radius: 50px;
            transition: background 0.2s ease;
        }

        .hero-populer-tag:hover {
            background: rgba(251, 191, 36, 0.25);
            border-color: var(--jdac-gold-bright);
            color: #ffffff;
        }

        /* Penempatan Foto Gubernur & Wakil Gubernur (Proporsional & Grounded) */
        #hero .hero-img {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            position: relative;
        }

        #hero .hero-img::before {
            content: "";
            position: absolute;
            width: 430px;
            height: 430px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.24) 0%, rgba(251, 191, 36, 0.1) 45%, transparent 70%);
            border-radius: 50%;
            bottom: 0;
            z-index: 0;
            pointer-events: none;
        }

        #hero .hero-img img {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 510px;
            max-height: none !important;
            height: auto;
            object-fit: contain;
            filter: drop-shadow(0 16px 32px rgba(4, 16, 56, 0.48));
            margin-bottom: -16px;
        }

        /* Gelombang Bawah Menempel Presisi di Dasar Hero */
        #hero .hero-waves {
            display: block !important;
            width: 100%;
            height: 64px;
            margin-top: 0 !important;
            position: relative;
            z-index: 5;
        }

        @media (max-width: 991px) {
            #hero {
                padding-top: 100px !important;
            }

            .hero-left-content {
                padding-bottom: 24px;
            }

            #hero .hero-img img {
                max-width: 390px;
                margin-bottom: 8px;
            }
        }

        @media (max-width: 576px) {
            .hero-search-box {
                flex-direction: column;
                border-radius: 16px;
                padding: 10px;
            }

            .hero-search-select,
            .hero-search-btn {
                width: 100%;
                max-width: 100%;
                border-radius: 10px;
            }
        }

        /* =========================================================
           KPI SUMMARY CARDS
           ========================================================= */
        .kpi-wrapper {
            margin-top: -34px;
            position: relative;
            z-index: 20;
        }

        .kpi-container-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid var(--jdac-border);
            box-shadow: 0 14px 35px rgba(15, 23, 42, 0.08);
            padding: 20px 14px;
        }

        .kpi-item-link {
            display: block;
            text-decoration: none;
            padding: 14px 10px;
            border-radius: 14px;
            transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
            border: 1px solid transparent;
        }

        .kpi-item-link:hover {
            background-color: var(--jdac-blue-light);
            border-color: #cbd5e1;
            transform: translateY(-4px);
        }

        .kpi-icon-circle {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: var(--jdac-blue-light);
            color: var(--jdac-blue);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 10px;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .kpi-item-link:hover .kpi-icon-circle {
            background: var(--jdac-blue);
            color: #ffffff;
        }

        .kpi-number {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--jdac-navy);
            line-height: 1.2;
            margin-bottom: 4px;
        }

        .kpi-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--jdac-muted);
            margin: 0;
        }

        /* =========================================================
           SECTION HEADERS & GENERAL CARDS
           ========================================================= */
        .jdac-section {
            padding: 58px 0;
        }

        .jdac-section-alt {
            background-color: var(--jdac-bg-soft);
        }

        .jdac-heading-tag {
            display: inline-block;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--jdac-blue);
            background: var(--jdac-blue-light);
            padding: 4px 12px;
            border-radius: 50px;
            margin-bottom: 8px;
        }

        .jdac-heading-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: var(--jdac-navy);
            margin-bottom: 6px;
        }

        .jdac-heading-desc {
            color: var(--jdac-muted);
            font-size: 0.95rem;
        }

        /* Sektor / Kategori Cards */
        .sektor-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: #ffffff;
            border: 1px solid var(--jdac-border);
            border-radius: 16px;
            padding: 20px 14px;
            height: 100%;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .sektor-card:hover {
            border-color: var(--jdac-blue);
            box-shadow: 0 10px 24px rgba(26, 66, 169, 0.12);
            transform: translateY(-4px);
        }

        .sektor-icon-wrap {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: var(--jdac-blue-light);
            color: var(--jdac-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.55rem;
            margin-bottom: 12px;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .sektor-card:hover .sektor-icon-wrap {
            background: var(--jdac-blue);
            color: #ffffff;
        }

        .sektor-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--jdac-text);
            margin: 0;
            line-height: 1.4;
        }

        /* =========================================================
           SOROTAN DATA E-WALIDATA SIPD RI (HOME SHOWCASE)
           ========================================================= */
        .ew-home-section {
            position: relative;
            padding: 64px 0;
            background: linear-gradient(135deg, #041038 0%, #071952 52%, #133185 100%);
            overflow: hidden;
        }

        .ew-home-section::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 86% 18%, rgba(251, 191, 36, 0.15) 0%, transparent 42%),
                radial-gradient(circle at 12% 85%, rgba(59, 130, 246, 0.18) 0%, transparent 45%);
            pointer-events: none;
        }

        .ew-home-section::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px);
            background-size: 24px 24px;
            pointer-events: none;
        }

        .ew-home-inner {
            position: relative;
            z-index: 2;
        }

        .ew-home-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.25px;
            color: var(--jdac-gold-bright);
            background: rgba(251, 191, 36, 0.12);
            border: 1px solid rgba(251, 191, 36, 0.3);
            padding: 5px 13px;
            border-radius: 50px;
            margin-bottom: 10px;
        }

        .ew-home-title {
            font-size: clamp(1.45rem, 2.3vw, 1.85rem);
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 6px;
        }

        .ew-home-desc {
            color: rgba(226, 232, 240, 0.85);
            font-size: 0.93rem;
            max-width: 580px;
            margin-bottom: 0;
            line-height: 1.6;
        }

        .ew-home-controls {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .ew-year-box {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 50px;
            padding: 5px 14px;
            color: rgba(255, 255, 255, 0.88);
            font-size: 12.5px;
            font-weight: 600;
        }

        .ew-year-box select {
            background: transparent;
            border: none;
            color: #fbbf24;
            font-weight: 800;
            font-size: 13px;
            cursor: pointer;
            outline: none;
            padding-right: 4px;
        }

        .ew-year-box select option {
            color: #071952;
            background: #ffffff;
        }

        .btn-ew-home-all {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 9px 20px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.28);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-ew-home-all:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(245, 158, 11, 0.38);
        }

        /* Strip Statistik Ringkas */
        .ew-home-stats-strip {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin: 22px 0 24px;
        }

        .ew-home-stat-pill {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 14px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .ew-home-stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: rgba(251, 191, 36, 0.16);
            color: var(--jdac-gold-bright);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .ew-home-stat-val {
            font-size: 1.2rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
            font-variant-numeric: tabular-nums;
        }

        .ew-home-stat-lbl {
            font-size: 11.5px;
            color: rgba(226, 232, 240, 0.78);
            margin-top: 2px;
        }

        /* Kartu Indikator Walidata di Home */
        .ew-home-card {
            position: relative;
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(226, 232, 240, 0.9);
            padding: 18px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-decoration: none;
            overflow: hidden;
            box-shadow: 0 10px 24px -14px rgba(4, 16, 56, 0.45);
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease;
        }

        .ew-home-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #1a42a9 0%, #f59e0b 100%);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.25s ease;
        }

        .ew-home-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 34px -14px rgba(4, 16, 56, 0.6);
        }

        .ew-home-card:hover::before {
            transform: scaleX(1);
        }

        .ew-hc-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
        }

        .ew-hc-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11px;
            font-weight: 700;
            background: #071952;
            color: #fbbf24;
            padding: 3px 9px;
            border-radius: 6px;
        }

        .ew-hc-verified {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 10.5px;
            font-weight: 700;
            color: #065f46;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            padding: 2px 8px;
            border-radius: 50px;
        }

        .ew-hc-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14.5px;
            font-weight: 700;
            line-height: 1.45;
            color: var(--jdac-navy);
            margin: 0 0 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.9em;
        }

        .ew-home-card:hover .ew-hc-title {
            color: var(--jdac-blue);
        }

        .ew-hc-bottom {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
        }

        .ew-hc-meta {
            min-width: 0;
            flex: 1;
        }

        .ew-hc-opd {
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            display: flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ew-hc-bidang {
            font-size: 11px;
            color: #64748b;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ew-hc-metric {
            text-align: right;
            background: #eef4ff;
            border: 1px solid #dbe6ff;
            border-radius: 10px;
            padding: 6px 11px;
            flex-shrink: 0;
            min-width: 82px;
        }

        .ew-hc-val {
            font-size: 15px;
            font-weight: 800;
            color: var(--jdac-navy);
            line-height: 1.15;
            font-variant-numeric: tabular-nums;
        }

        .ew-hc-unit {
            font-size: 10.5px;
            font-weight: 600;
            color: var(--jdac-blue);
            max-width: 110px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Skeleton Loading State */
        .ew-skeleton-card {
            background: rgba(255, 255, 255, 0.96);
            border-radius: 16px;
            padding: 18px;
            height: 166px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .ew-skel-bar {
            border-radius: 8px;
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: ewShimmer 1.3s infinite linear;
        }

        @keyframes ewShimmer {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        /* SDI 4 Pillars Strip */
        .sdi-pillar-card {
            background: #ffffff;
            border: 1px solid var(--jdac-border);
            border-top: 4px solid var(--jdac-blue);
            border-radius: 14px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        /* =========================================================
           NEW EDITORIAL NEWS CAROUSEL (SWIPER - STANDAR KOMDIGI)
           ========================================================= */
        .news-editorial-shell {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            background: #071952;
            border: 1px solid var(--jdac-border);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.09);
            height: 100%;
            min-height: 465px;
            display: flex;
            flex-direction: column;
        }

        .swiper-berita-editorial {
            width: 100%;
            height: 100%;
            flex: 1;
        }

        .news-slide-card {
            position: relative;
            width: 100%;
            height: 100%;
            min-height: 465px;
            overflow: hidden;
        }

        .news-slide-img {
            width: 100%;
            height: 100%;
            min-height: 465px;
            object-fit: cover;
            object-position: center 20%;
            transition: transform 0.6s ease;
        }

        .news-slide-card:hover .news-slide-img {
            transform: scale(1.03);
        }

        .news-slide-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top,
                    rgba(4, 16, 56, 0.96) 0%,
                    rgba(4, 16, 56, 0.72) 38%,
                    rgba(4, 16, 56, 0.12) 72%,
                    transparent 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 26px 28px 66px;
        }

        .news-meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .news-slide-title {
            font-size: clamp(1.1rem, 1.8vw, 1.38rem);
            font-weight: 800;
            line-height: 1.38;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .news-slide-title a {
            color: #ffffff;
            text-decoration: none;
        }

        .news-slide-title a:hover {
            color: var(--jdac-gold-bright);
        }

        .news-read-more {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 700;
            color: var(--jdac-gold-bright);
            text-decoration: none;
        }

        .news-read-more:hover {
            color: #ffffff;
        }

        .news-control-bar {
            position: absolute;
            left: 28px;
            right: 24px;
            bottom: 16px;
            z-index: 15;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid rgba(255, 255, 255, 0.18);
            padding-top: 10px;
        }

        .news-pagination-dots {
            display: flex;
            align-items: center;
            gap: 6px;
            width: auto !important;
            position: static !important;
        }

        .news-pagination-dots .swiper-pagination-bullet {
            width: 8px;
            height: 8px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.45);
            opacity: 1;
            transition: width 0.25s ease, background-color 0.25s ease;
        }

        .news-pagination-dots .swiper-pagination-bullet-active {
            width: 26px;
            background: var(--jdac-gold-bright);
        }

        .news-nav-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .news-slide-counter {
            font-size: 12px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.8);
            margin-right: 4px;
            font-variant-numeric: tabular-nums;
        }

        .news-nav-btn {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.35);
            background: rgba(4, 16, 56, 0.45);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .news-nav-btn:hover {
            background: var(--jdac-gold);
            border-color: var(--jdac-gold);
            color: var(--jdac-navy-dark);
        }

        /* Daftar Artikel Kanan */
        .artikel-item-card {
            border: 1px solid var(--jdac-border);
            border-radius: 14px;
            overflow: hidden;
            background: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .artikel-item-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
            border-color: #cbd5e1;
        }

        .artikel-thumb {
            width: 100%;
            height: 106px;
            object-fit: cover;
            display: block;
        }

        /* =========================================================
           MEDIA, VISUALISASI & CTA
           ========================================================= */
        .media-card {
            background: #ffffff;
            border: 1px solid var(--jdac-border);
            border-radius: 14px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
        }

        .media-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.1);
            border-color: #cbd5e1;
        }

        .media-thumb-box {
            height: 205px;
            overflow: hidden;
            background: #f1f5f9;
        }

        .media-thumb-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .media-card:hover .media-thumb-box img {
            transform: scale(1.05);
        }

        .media-body {
            padding: 14px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .viz-card {
            background: #ffffff;
            border: 1px solid var(--jdac-border);
            border-radius: 14px;
            padding: 18px 14px;
            text-align: center;
            height: 100%;
            display: block;
            text-decoration: none;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .viz-card:hover {
            transform: translateY(-4px);
            border-color: var(--jdac-blue);
            box-shadow: 0 10px 22px rgba(26, 66, 169, 0.1);
        }

        .btn-jdac-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            border-radius: 50px;
            border: 2px solid var(--jdac-blue);
            color: var(--jdac-blue);
            font-weight: 700;
            font-size: 13.5px;
            text-decoration: none;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .btn-jdac-outline:hover {
            background: var(--jdac-blue);
            color: #ffffff;
        }

        /* Dataset Slider Nav */
        .ds-nav-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid var(--jdac-border);
            background: #ffffff;
            color: var(--jdac-navy);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .ds-nav-btn:hover {
            background: var(--jdac-blue);
            border-color: var(--jdac-blue);
            color: #ffffff;
        }

        /* Visitor Widget */
        .visitor-widget {
            position: fixed;
            left: 0;
            top: 56%;
            transform: translateY(-50%);
            background: linear-gradient(to right, rgba(7, 25, 82, 0.88), rgba(26, 66, 169, 0.88));
            padding: 8px;
            border-radius: 0 14px 14px 0;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            z-index: 990;
            display: flex;
            align-items: center;
            transition: opacity 0.25s ease, background 0.25s ease;
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.2);
            opacity: 0.45;
        }

        .visitor-widget:hover,
        .visitor-widget.active {
            opacity: 1;
            background: linear-gradient(to right, #071952, #1a42a9);
        }

        .visitor-widget-header {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 6px;
        }

        .visitor-icon {
            font-size: 1.55rem;
            color: var(--jdac-gold-bright);
        }

        .visitor-detail {
            width: 0;
            overflow: hidden;
            white-space: nowrap;
            transition: width 0.3s ease, opacity 0.3s ease, padding 0.3s ease;
            opacity: 0;
            padding: 0;
        }

        .visitor-widget:hover .visitor-detail,
        .visitor-widget.active .visitor-detail {
            width: 215px;
            opacity: 1;
            padding: 6px 14px;
            margin-left: 8px;
            border-left: 1px solid rgba(255, 255, 255, 0.25);
        }

        .visitor-detail h5 {
            font-size: 0.88rem;
            margin-bottom: 8px;
            color: #ffffff;
            font-weight: 700;
        }

        .visitor-detail ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .visitor-detail li {
            font-size: 0.82rem;
            color: #e2e8f0;
            margin-bottom: 4px;
        }

        .visitor-detail li span {
            font-weight: 700;
            color: #86efac;
        }

        /* Footer Standar Komdigi */
        #footer {
            background: var(--jdac-navy-dark);
            color: #cbd5e1;
            font-size: 14px;
        }

        #footer .footer-top {
            background: var(--jdac-navy);
            padding: 55px 0 35px;
            border-top: 4px solid var(--jdac-gold);
        }

        .footer-partner-logos img {
            height: 44px;
            width: auto;
            background: #ffffff;
            padding: 5px 8px;
            border-radius: 8px;
            object-fit: contain;
        }

        /* =========================================================
           RESPONSIVE: TABLET (768px - 991.98px) & MOBILE (<= 767.98px)
           ========================================================= */
        #buku .book-card {
            width: 100% !important;
            max-width: 240px;
            height: auto !important;
            padding: 12px !important;
            box-sizing: border-box;
            border-radius: 14px;
            border: 1px solid var(--jdac-border);
            background: #ffffff;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        #buku .book-card__cover {
            width: 100% !important;
            height: auto !important;
            padding: 0 !important;
            margin-bottom: 10px;
        }

        #buku .book-card__book,
        #buku .book-card__book-front {
            width: 100% !important;
            height: auto !important;
            position: relative !important;
            transform: none !important;
        }

        #buku .book-card__book-back,
        #buku .book-card__book-side {
            display: none !important;
        }

        #buku .book-card__img {
            width: 100% !important;
            aspect-ratio: 3 / 4;
            height: auto !important;
            object-fit: cover;
            border-radius: 8px;
            display: block;
        }

        /* ---------- TABLET (<= 991.98px) ---------- */
        @media (max-width: 991.98px) {
            .gov-topbar {
                font-size: 11px;
            }

            #header .logo img {
                max-height: 36px;
                width: auto;
            }

            #hero {
                padding-top: 108px !important;
                text-align: center;
            }

            .hero-left-content {
                padding-bottom: 20px;
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            #hero h2 {
                max-width: 100%;
                font-size: 0.96rem;
            }

            #heroSearchForm {
                width: 100%;
                display: flex;
                justify-content: center;
            }

            .hero-search-box {
                width: 100%;
            }

            #hero .hero-img::before {
                width: 320px;
                height: 320px;
            }

            #hero .hero-img img {
                max-width: 370px;
                margin-bottom: -6px;
            }

            #hero .hero-waves {
                height: 48px;
            }

            .kpi-wrapper {
                margin-top: -26px;
            }

            .jdac-section {
                padding: 46px 0;
            }

            .jdac-heading-title {
                font-size: 1.45rem;
            }

            .ew-home-section {
                padding: 50px 0;
            }

            .news-editorial-shell,
            .news-slide-card,
            .news-slide-img {
                min-height: 390px;
            }

            .artikel-thumb {
                height: 112px;
            }

            .media-thumb-box {
                height: 185px;
            }
        }

        /* ---------- MOBILE (<= 767.98px) ---------- */
        @media (max-width: 767.98px) {
            .gov-topbar {
                display: none !important;
            }

            #header {
                top: 0 !important;
                padding: 10px 0;
                background: rgba(7, 25, 82, 0.98) !important;
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
            }

            #header .logo img {
                max-height: 30px;
                width: auto;
            }

            #hero {
                padding-top: 84px !important;
            }

            .sdi-pill-badge {
                font-size: 11.5px;
                padding: 5px 12px;
                margin-bottom: 12px;
            }

            #hero h1 {
                font-size: 1.65rem;
                line-height: 1.25;
            }

            #hero h2 {
                font-size: 0.9rem;
                line-height: 1.55;
                margin-bottom: 18px;
            }

            #hero .hero-img::before {
                width: 240px;
                height: 240px;
            }

            #hero .hero-img img {
                max-width: 300px;
                margin-bottom: -4px;
            }

            #hero .hero-waves {
                height: 38px;
            }

            .kpi-wrapper {
                margin-top: -20px;
            }

            .kpi-container-card {
                padding: 14px 10px;
                border-radius: 16px;
            }

            .kpi-item-link {
                padding: 10px 6px;
            }

            .kpi-icon-circle {
                width: 40px;
                height: 40px;
                font-size: 1.15rem;
                margin-bottom: 6px;
            }

            .kpi-number {
                font-size: 1.22rem;
            }

            .kpi-label {
                font-size: 0.78rem;
            }

            .jdac-section {
                padding: 38px 0;
            }

            .jdac-heading-title {
                font-size: 1.32rem;
            }

            .jdac-heading-desc {
                font-size: 0.88rem;
            }

            .ew-home-section {
                padding: 42px 0;
            }

            .ew-home-stats-strip {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .sektor-card {
                padding: 16px 10px;
                border-radius: 14px;
            }

            .sektor-icon-wrap {
                width: 44px;
                height: 44px;
                font-size: 1.35rem;
                margin-bottom: 8px;
            }

            .sektor-title {
                font-size: 12px;
            }

            .viz-card {
                padding: 14px 10px;
            }

            .news-editorial-shell,
            .news-slide-card,
            .news-slide-img {
                min-height: 330px;
            }

            .news-slide-overlay {
                padding: 20px 18px 60px;
            }

            .news-slide-title {
                font-size: 1.05rem;
                line-height: 1.35;
            }

            .news-control-bar {
                left: 18px;
                right: 16px;
                bottom: 12px;
            }

            .news-nav-btn {
                width: 30px;
                height: 30px;
                font-size: 13px;
            }

            .artikel-thumb {
                height: 96px;
            }

            .media-thumb-box {
                height: 160px;
            }

            .media-body {
                padding: 10px;
            }

            .media-body h6 {
                font-size: 12px !important;
            }

            #buku .book-card {
                padding: 10px !important;
                max-width: 100%;
            }

            #buku .book-card h6 {
                font-size: 12px !important;
                line-height: 1.35;
                word-break: break-word;
            }

            #buku .book-card .badge {
                white-space: normal;
                line-height: 1.3;
                font-size: 9.5px !important;
            }

            .visitor-widget {
                display: none !important;
            }

            #footer .footer-top {
                padding: 40px 0 28px;
            }

            .footer-partner-logos img {
                height: 36px;
            }
        }

        /* ---------- SMALL MOBILE (<= 575.98px) ---------- */
        @media (max-width: 575.98px) {
            .hero-search-box {
                flex-direction: column;
                border-radius: 16px;
                padding: 10px;
                gap: 8px;
            }

            .hero-search-select,
            .hero-search-input,
            .hero-search-btn {
                width: 100%;
                max-width: 100%;
                border-radius: 10px !important;
            }

            .hero-search-input {
                background-color: #f8fafc;
                padding: 10px 12px;
            }

            #hero .hero-img img {
                max-width: 265px;
            }

            .news-editorial-shell,
            .news-slide-card,
            .news-slide-img {
                min-height: 300px;
            }

            .btn-jdac-outline,
            .btn-ew-home-all {
                width: 100%;
                justify-content: center;
            }

            .ew-home-controls {
                width: 100%;
            }

            .ew-year-box {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>

<body>
    <a href="#main" class="skip-link">Lewati ke konten utama</a>

    @php
        $sektorMap = collect($sektor ?? [])->pluck('nama_sektor', 'id');
        $beritaList = collect($berita ?? []);
        $artikelList = collect($artikel ?? [])->take(4);
        $ewDefaultYear = (int) date('Y') - 1;
        $ewYearOptions = range((int) date('Y'), 2021);
    @endphp

    <!-- ======= Top Bar Identitas Resmi Pemerintah Provinsi Jambi (Standar Komdigi) ======= -->
    <div class="gov-topbar">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-shield-check text-warning"></i>
                <span>Portal Resmi <strong>Satu Data Provinsi Jambi</strong> • Walidata: Dinas Komunikasi dan
                    Informatika Provinsi Jambi</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('web-agenda.index') }}"><i class="bi bi-calendar-check me-1"></i>Rencana Terbit</a>
                <a href="{{ route('web-datasets-api.index') }}"><i class="bi bi-code-slash me-1"></i>REST API Data</a>
            </div>
        </div>
    </div>

    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top d-flex align-items-center header-transparent">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="logo">
                <a href="{{ route('home') }}" aria-label="Beranda Open Data Provinsi Jambi">
                    <img src="{{ asset('assets/img/jdac-logo-text.png') }}" alt="Logo Jambi Data & Analytic Center"
                        fetchpriority="high">
                </a>
            </div>

            <nav id="navbar" class="navbar" aria-label="Navigasi Utama">
                <ul>
                    <li>
                        <a class="nav-link scrollto @if (Route::is('home')) active @endif"
                            href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="dropdown">
                        <a class="@if (Route::is('web-berita.*') || Route::is('web-artikel.*') || Route::is('web-agenda.*')) active @endif" href="#">
                            <span>Informasi</span> <i class="bi bi-chevron-down"></i>
                        </a>
                        <ul>
                            <li><a href="{{ route('web-agenda.index') }}">Rencana Terbit</a></li>
                            <li><a href="{{ route('web-berita.index') }}">Berita</a></li>
                            <li><a href="{{ route('web-artikel.index') }}">Artikel</a></li>
                            <li><a href="/#infografis">Infografis</a></li>
                            <li><a href="/#buku">Buku Digital</a></li>
                            <li><a href="/#produk">Produk Statistik</a></li>
                        </ul>
                    </li>
                    <li>
                        <a class="nav-link @if (Route::is('web-datadasar.*')) active @endif"
                            href="{{ route('web-datadasar.index') }}">Statistik Dasar</a>
                    </li>
                    <li class="dropdown">
                        <a class="@if (Route::is('web-datasets.*') ||
                                Route::is('web-datasets-api.*') ||
                                Route::is('web-metadatasets-api.*') ||
                                Route::is('web-ewalidata.*')) active @endif" href="#">
                            <span>Datasets</span> <i class="bi bi-chevron-down"></i>
                        </a>
                        <ul>
                            <li><a href="{{ route('web-datasets.index') }}">Statistik Sektoral</a></li>
                            <li><a href="{{ route('web-metadatasets-api.index') }}">Metadata Sektoral</a></li>
                            <li><a href="{{ route('web-datasets-api.index') }}">API Statistik Sektoral</a></li>
                            <li><a href="{{ route('web-ewalidata.index') }}">Walidata</a></li>
                        </ul>
                    </li>
                    <li>
                        <a class="nav-link @if (Route::is('organisasi.informasi')) active @endif"
                            href="{{ route('organisasi.informasi') }}">Organisasi</a>
                    </li>
                    <li class="dropdown">
                        <a class="@if (Route::is('web-storyboard.*') || Route::is('web-visualisasi.*')) active @endif" href="#">
                            <span>Visualisasi</span> <i class="bi bi-chevron-down"></i>
                        </a>
                        <ul>
                            <li><a href="{{ route('web-storyboard.index') }}">Storyboard</a></li>
                            <li><a href="/#visualisasi">Dashboard</a></li>
                        </ul>
                    </li>
                </ul>
                <i class="bi bi-list mobile-nav-toggle" role="button" aria-label="Buka Menu Navigasi"
                    aria-expanded="false"></i>
            </nav>
        </div>
    </header><!-- End Header -->

    <!-- ======= Visitor Widget ======= -->
    <div id="visitor-widget" class="visitor-widget" role="region" aria-label="Statistik Pengunjung">
        <div class="visitor-widget-header">
            <i class="bi bi-bar-chart-line-fill visitor-icon"></i>
        </div>
        <div id="visitor-detail" class="visitor-detail">
            <h5>Statistik Pengunjung</h5>
            <ul>
                <li>Hari Ini: <span id="today-visitors">-</span></li>
                <li>Bulan Ini: <span id="month-visitors">-</span></li>
                <li>Tahun Ini: <span id="year-visitors">-</span></li>
                <li>Total Kunjungan: <span id="total-visitors">-</span></li>
            </ul>
        </div>
    </div>

    <!-- ======= Hero Section (Tanpa delay AOS agar LCP langsung instan) ======= -->
    <section id="hero">
        <div class="container position-relative" style="z-index: 10;">
            <div class="row justify-content-between align-items-end g-4">
                <div class="col-lg-7 order-2 order-lg-1 hero-left-content">
                    <div class="sdi-pill-badge">
                        <i class="bi bi-database-check text-warning"></i>
                        <span>Jambi Data & Analytic Center (JDAC)</span>
                    </div>
                    <h1>Portal Satu Data <span>Provinsi Jambi</span></h1>
                    <h2>
                        Akses terbuka data <strong>Statistik Sektoral</strong> dari Perangkat Daerah dan
                        <strong>Statistik Dasar</strong> BPS Provinsi Jambi secara akurat, mutakhir, terpadu, dan dapat
                        dipertanggungjawabkan.
                    </h2>

                    <form id="heroSearchForm" action="{{ route('web-datasets.index') }}" method="get"
                        class="mb-3">
                        <div class="hero-search-box">
                            <select id="heroSearchScope" class="hero-search-select" aria-label="Pilih Sumber Data"
                                onchange="document.getElementById('heroSearchForm').action = this.value;">
                                <option value="{{ route('web-datasets.index') }}" selected>Statistik Sektoral</option>
                                <option value="{{ route('web-datadasar.index') }}">Statistik Dasar (BPS)</option>
                                <option value="{{ route('web-ewalidata.index') }}">Walidata (SIPD RI)</option>
                            </select>
                            <input type="search" name="judul"
                                placeholder="Ketik topik atau nama dataset yang Anda cari..."
                                aria-label="Kata kunci pencarian dataset" class="form-control hero-search-input">
                            <button id="button-addon1" type="submit" class="hero-search-btn">
                                <i class="bi bi-search me-1"></i> Cari Data
                            </button>
                        </div>
                    </form>

                    <div class="d-flex flex-wrap align-items-center gap-2 text-white-50 small">
                        <span>Populer:</span>
                        <a href="{{ route('web-datasets.index', ['judul' => 'Penduduk']) }}"
                            class="hero-populer-tag">Kependudukan</a>
                        <a href="{{ route('web-datasets.index', ['judul' => 'Kesehatan']) }}"
                            class="hero-populer-tag">Kesehatan</a>
                        <a href="{{ route('web-datasets.index', ['judul' => 'Pendidikan']) }}"
                            class="hero-populer-tag">Pendidikan</a>
                        <a href="{{ route('web-datadasar.index', ['judul' => 'PDRB']) }}"
                            class="hero-populer-tag">PDRB BPS</a>
                    </div>
                </div>

                <div class="col-lg-5 order-1 order-lg-2 hero-img text-center">
                    <img src="{{ asset('assets/img/hero-img.png') }}" class="img-fluid"
                        alt="Gubernur dan Wakil Gubernur Provinsi Jambi - Portal Open Data" fetchpriority="high"
                        decoding="async">
                </div>
            </div>
        </div>

        <svg class="hero-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
            viewBox="0 24 150 28" preserveAspectRatio="none">
            <defs>
                <path id="wave-path" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
            </defs>
            <g class="wave1">
                <use xlink:href="#wave-path" x="50" y="3" fill="rgba(255,255,255, .15)" />
            </g>
            <g class="wave2">
                <use xlink:href="#wave-path" x="50" y="0" fill="rgba(255,255,255, .3)" />
            </g>
            <g class="wave3">
                <use xlink:href="#wave-path" x="50" y="9" fill="#ffffff" />
            </g>
        </svg>
    </section><!-- End Hero -->

    <!-- ======= KPI Summary Cards ======= -->
    <div class="container kpi-wrapper">
        <div class="kpi-container-card">
            <div class="row text-center g-2">
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('web-datadasar.index') }}" class="kpi-item-link">
                        <div class="kpi-icon-circle"><i class="bi bi-file-earmark-bar-graph"></i></div>
                        <div class="kpi-number">{{ number_format((int) $count_bps) }}</div>
                        <p class="kpi-label">Statistik Dasar</p>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('web-datasets.index') }}" class="kpi-item-link">
                        <div class="kpi-icon-circle"><i class="bi bi-database"></i></div>
                        <div class="kpi-number">{{ number_format((int) $count_datasets) }}</div>
                        <p class="kpi-label">Statistik Sektoral</p>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('web-storyboard.index') }}" class="kpi-item-link">
                        <div class="kpi-icon-circle"><i class="bi bi-file-earmark-richtext"></i></div>
                        <div class="kpi-number">{{ number_format((int) $count_storyboard) }}</div>
                        <p class="kpi-label">Storyboard</p>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('web-infografis.index') }}" class="kpi-item-link">
                        <div class="kpi-icon-circle"><i class="bi bi-grid-1x2"></i></div>
                        <div class="kpi-number">{{ number_format((int) $count_infografis) }}</div>
                        <p class="kpi-label">Infografis</p>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('publikasi-informasi.index') }}" class="kpi-item-link">
                        <div class="kpi-icon-circle"><i class="bi bi-book"></i></div>
                        <div class="kpi-number">{{ number_format((int) $count_publikasi) }}</div>
                        <p class="kpi-label">Produk Statistik</p>
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('organisasi.informasi') }}" class="kpi-item-link">
                        <div class="kpi-icon-circle"><i class="bi bi-buildings"></i></div>
                        <div class="kpi-number">{{ number_format((int) $count_opd) }}</div>
                        <p class="kpi-label">Organisasi (OPD)</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <main id="main">
        <!-- ======= Kategori Data / Sektor ======= -->
        <section id="kategori" class="jdac-section">
            <div class="container">
                <div class="text-center mb-4">
                    <span class="jdac-heading-tag">Topik Data Sektoral</span>
                    <h2 class="jdac-heading-title">Telusuri Berdasarkan Sektor</h2>
                    <p class="jdac-heading-desc">Pilih bidang urusan pemerintahan untuk menemukan dataset terverifikasi
                        dari Perangkat Daerah</p>
                </div>

                <div class="row g-3 justify-content-center">
                    @foreach ($sektor as $item)
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <a href="{{ route('web-datasets.index') }}?sektor={{ $item->id }}"
                                class="sektor-card">
                                <div class="sektor-icon-wrap">
                                    <span class="{{ $item->icon }}" aria-hidden="true"></span>
                                </div>
                                <h3 class="sektor-title">{{ $item->nama_sektor }}</h3>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ======= Highlight Datasets Terbaru ======= -->
        <section id="highlight" class="jdac-section jdac-section-alt counts">
            <div class="container">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
                    <div>
                        <span class="jdac-heading-tag">Pembaruan Terkini</span>
                        <h2 class="jdac-heading-title mb-0">Datasets Sektoral Terbaru</h2>
                    </div>
                    <div class="mt-3 mt-md-0 d-flex align-items-center gap-2">
                        <button type="button" class="ds-nav-btn ds-prev" aria-label="Dataset sebelumnya">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <button type="button" class="ds-nav-btn ds-next" aria-label="Dataset berikutnya">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                        <a href="{{ route('web-datasets.index') }}" class="btn-jdac-outline py-2 px-3 ms-1">
                            Lihat Semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="position-relative">
                    <div class="swiper swiper-testmonials pb-5">
                        <div class="swiper-wrapper">
                            @foreach ($datasets as $item)
                                @php
                                    $slug = \Illuminate\Support\Str::slug($item->judul);
                                    $namaSektor =
                                        $sektorMap[$item->sektor] ??
                                        App\Http\Controllers\WebController\WebDatasetsController::getSektor(
                                            $item->sektor,
                                        );
                                @endphp
                                <div class="swiper-slide h-auto">
                                    <div class="card border-0 shadow-sm h-100"
                                        style="border-radius: 16px; border: 1px solid #e2e8f0 !important;">
                                        <div class="card-body p-3 d-flex align-items-start gap-3">
                                            <img src="{{ asset('assets/dataset-logo.jpg') }}"
                                                class="rounded-3 flex-shrink-0" width="58" height="58"
                                                style="object-fit: cover;" alt="Ikon Dataset" loading="lazy"
                                                decoding="async">
                                            <div class="flex-grow-1">
                                                <a href="{{ route('web-datasets.show', ['id' => $item->id, 'slug' => $slug]) }}"
                                                    class="text-decoration-none">
                                                    <h6 class="fw-bold text-dark mb-2"
                                                        style="font-size: 14px; line-height: 1.4;">
                                                        {{ \Illuminate\Support\Str::limit($item->judul, 58, '...') }}
                                                    </h6>
                                                </a>
                                                <div class="d-flex flex-wrap gap-1">
                                                    <span class="badge bg-warning text-dark"
                                                        style="font-size: 10.5px;">Statistik Sektoral</span>
                                                    <span class="badge bg-primary bg-opacity-10 text-primary"
                                                        style="font-size: 10.5px;">{{ $namaSektor }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ======= Sorotan Data E-Walidata SIPD RI (Async & Cached) ======= -->
        <section id="ewalidata-home" class="ew-home-section">
            <div class="container ew-home-inner">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3">
                    <div>
                        <span class="ew-home-tag">
                            <i class="bi bi-shield-check"></i> Integrasi e-Walidata SIPD RI • Kemendagri
                        </span>
                        <h2 class="ew-home-title">Sorotan Data Walidata Daerah</h2>
                        <p class="ew-home-desc">
                            Ringkasan indikator Data Statistik Sektoral Daerah (DSSD) final Provinsi Jambi yang telah
                            diverifikasi Walidata Daerah secara real-time melalui API SIPD Kemendagri.
                        </p>
                    </div>

                    <div class="ew-home-controls">
                        <div class="ew-year-box">
                            <i class="bi bi-calendar3 text-warning"></i>
                            <label for="ewHomeYearSelect" class="mb-0">Tahun:</label>
                            <select id="ewHomeYearSelect" aria-label="Pilih tahun data Walidata">
                                @foreach ($ewYearOptions as $yr)
                                    <option value="{{ $yr }}"
                                        {{ $yr === $ewDefaultYear ? 'selected' : '' }}>
                                        {{ $yr }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <a href="{{ route('web-ewalidata.index', ['tahun' => $ewDefaultYear]) }}" id="ewHomeViewAll"
                            class="btn-ew-home-all">
                            Jelajahi Semua Walidata <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Strip KPI Ringkas E-Walidata -->
                <div class="ew-home-stats-strip">
                    <div class="ew-home-stat-pill">
                        <div class="ew-home-stat-icon"><i class="bi bi-database-check"></i></div>
                        <div>
                            <div class="ew-home-stat-val" id="ew-stat-total">—</div>
                            <div class="ew-home-stat-lbl">Indikator DSSD (<span
                                    id="ew-stat-year">{{ $ewDefaultYear }}</span>)</div>
                        </div>
                    </div>
                    <div class="ew-home-stat-pill">
                        <div class="ew-home-stat-icon"><i class="bi bi-patch-check-fill"></i></div>
                        <div>
                            <div class="ew-home-stat-val" id="ew-stat-verified">—</div>
                            <div class="ew-home-stat-lbl">Final Terverifikasi Walidata</div>
                        </div>
                    </div>
                    <div class="ew-home-stat-pill">
                        <div class="ew-home-stat-icon"><i class="bi bi-buildings"></i></div>
                        <div>
                            <div class="ew-home-stat-val" id="ew-stat-opd">—</div>
                            <div class="ew-home-stat-lbl">Perangkat Daerah (Produsen Data)</div>
                        </div>
                    </div>
                </div>

                <!-- Grid 6 Kartu Indikator (Awalnya Skeleton, lalu diganti data API) -->
                <div class="row g-3" id="ewHomeGrid">
                    @for ($s = 0; $s < 6; $s++)
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="ew-skeleton-card">
                                <div>
                                    <div class="d-flex justify-content-between mb-3">
                                        <div class="ew-skel-bar" style="width: 90px; height: 22px;"></div>
                                        <div class="ew-skel-bar" style="width: 82px; height: 20px;"></div>
                                    </div>
                                    <div class="ew-skel-bar mb-2" style="width: 92%; height: 16px;"></div>
                                    <div class="ew-skel-bar" style="width: 68%; height: 16px;"></div>
                                </div>
                                <div class="d-flex justify-content-between align-items-end pt-2 border-top">
                                    <div class="ew-skel-bar" style="width: 52%; height: 24px;"></div>
                                    <div class="ew-skel-bar" style="width: 78px; height: 36px;"></div>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </section><!-- End Sorotan Data E-Walidata -->

        <!-- ======= 4 Prinsip Satu Data Indonesia (Perpres 39/2019) ======= -->
        <section class="jdac-section py-5">
            <div class="container">
                <div class="text-center mb-4">
                    <span class="jdac-heading-tag">Tata Kelola Data</span>
                    <h2 class="jdac-heading-title">Prinsip Satu Data Indonesia</h2>
                    <p class="jdac-heading-desc">Mendukung kebijakan tata kelola data pemerintah Provinsi Jambi sesuai
                        Perpres No. 39 Tahun 2019</p>
                </div>
                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <div class="sdi-pillar-card">
                            <div class="text-primary fs-3 mb-2"><i class="bi bi-check2-square"></i></div>
                            <h6 class="fw-bold">1. Standar Data</h6>
                            <p class="text-muted small mb-0">Data yang dipublikasikan memenuhi standar konsep,
                                definisi, klasifikasi, ukuran, dan satuan yang baku.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="sdi-pillar-card" style="border-top-color: #f59e0b;">
                            <div class="text-warning fs-3 mb-2"><i class="bi bi-journal-code"></i></div>
                            <h6 class="fw-bold">2. Metadata Baku</h6>
                            <p class="text-muted small mb-0">Dilengkapi informasi terstruktur (MS-Kegiatan,
                                MS-Variabel, MS-Indikator) untuk memudahkan pemahaman pengguna.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="sdi-pillar-card" style="border-top-color: #10b981;">
                            <div class="text-success fs-3 mb-2"><i class="bi bi-hdd-network"></i></div>
                            <h6 class="fw-bold">3. Interoperabilitas</h6>
                            <p class="text-muted small mb-0">Mendukung pertukaran data antar sistem elektronik melalui
                                unduhan terbuka (CSV/Excel) dan layanan REST API JSON.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="sdi-pillar-card" style="border-top-color: #6366f1;">
                            <div class="fs-3 mb-2" style="color: #6366f1;"><i class="bi bi-geo-alt"></i></div>
                            <h6 class="fw-bold">4. Kode Referensi</h6>
                            <p class="text-muted small mb-0">Menggunakan kode referensi wilayah administrasi
                                Kabupaten/Kota dan Kecamatan Provinsi Jambi yang terintegrasi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ======= Berita dan Artikel Terbaru (Editorial Showcase Baru Standar Komdigi) ======= -->
        <section id="statistik" class="jdac-section jdac-section-alt">
            <div class="container">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
                    <div>
                        <span class="jdac-heading-tag">Publikasi & Kabar</span>
                        <h2 class="jdac-heading-title mb-0">Berita dan Artikel Terbaru</h2>
                    </div>
                    <div class="mt-3 mt-md-0 d-flex gap-2">
                        <a href="{{ route('web-berita.index') }}"
                            class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">Semua Berita</a>
                        <a href="{{ route('web-artikel.index') }}"
                            class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">Semua Artikel</a>
                    </div>
                </div>

                <div class="row g-4 align-items-stretch">
                    <!-- Kolom Kiri: Editorial News Swiper -->
                    <div class="col-lg-7 d-flex">
                        <div class="news-editorial-shell w-100">
                            <div class="swiper swiper-berita-editorial">
                                <div class="swiper-wrapper">
                                    @foreach ($beritaList as $item)
                                        <div class="swiper-slide">
                                            <div class="news-slide-card">
                                                <img src="{{ asset('assets/berita-thumbnail/' . $item->gambar) }}"
                                                    class="news-slide-img" alt="{{ $item->judul }}" loading="lazy"
                                                    decoding="async">
                                                <div class="news-slide-overlay">
                                                    <div class="news-meta-pill">
                                                        <span
                                                            class="badge bg-warning text-dark fw-bold px-2 py-1">Berita
                                                            Utama</span>
                                                        <span class="text-white-50 small">
                                                            <i
                                                                class="bi bi-calendar3 me-1"></i>{{ optional($item->created_at)->format('d M Y') }}
                                                        </span>
                                                    </div>
                                                    <h3 class="news-slide-title">
                                                        <a
                                                            href="{{ route('web-berita.show', ['id' => $item->id, 'slug' => $item->slug]) }}">
                                                            {{ \Illuminate\Support\Str::limit($item->judul, 100, '...') }}
                                                        </a>
                                                    </h3>
                                                    <div>
                                                        <a href="{{ route('web-berita.show', ['id' => $item->id, 'slug' => $item->slug]) }}"
                                                            class="news-read-more">
                                                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Bilah Kontrol Modern di Bawah -->
                            <div class="news-control-bar">
                                <div class="news-pagination-dots"></div>
                                <div class="news-nav-group">
                                    <span class="news-slide-counter" id="beritaCounter">
                                        01 / {{ str_pad((string) max(1, $beritaList->count()), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <button type="button" class="news-nav-btn berita-prev"
                                        aria-label="Berita sebelumnya">
                                        <i class="bi bi-chevron-left"></i>
                                    </button>
                                    <button type="button" class="news-nav-btn berita-next"
                                        aria-label="Berita berikutnya">
                                        <i class="bi bi-chevron-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Daftar 4 Artikel Terbaru -->
                    <div class="col-lg-5 d-flex">
                        <div class="d-flex flex-column justify-content-between gap-3 w-100">
                            @foreach ($artikelList as $item)
                                @php
                                    $sektorArtikel =
                                        $sektorMap[$item->id_sektor] ??
                                        App\Http\Controllers\WebController\HomeController::getSektor($item->id_sektor);
                                @endphp
                                <div class="artikel-item-card">
                                    <div class="row g-0 align-items-center">
                                        <div class="col-4">
                                            <a
                                                href="{{ route('web-artikel.show', ['id' => $item->id, 'slug' => $item->slug]) }}">
                                                <img src="{{ asset('assets/artikel-thumbnail/' . $item->gambar) }}"
                                                    class="artikel-thumb" alt="{{ $item->judul }}" loading="lazy"
                                                    decoding="async">
                                            </a>
                                        </div>
                                        <div class="col-8">
                                            <div class="p-2 px-3">
                                                <div class="mb-1 d-flex flex-wrap gap-1">
                                                    <span class="badge bg-primary"
                                                        style="font-size: 10px;">Artikel</span>
                                                    <span class="badge bg-warning text-dark"
                                                        style="font-size: 10px;">{{ $sektorArtikel }}</span>
                                                </div>
                                                <a href="{{ route('web-artikel.show', ['id' => $item->id, 'slug' => $item->slug]) }}"
                                                    class="text-decoration-none">
                                                    <h6 class="fw-bold text-dark mb-1"
                                                        style="font-size: 13px; line-height: 1.35;">
                                                        {{ \Illuminate\Support\Str::limit($item->judul, 58, '...') }}
                                                    </h6>
                                                </a>
                                                <div class="text-muted" style="font-size: 11px;">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    {{ optional($item->created_at)->format('d F Y') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ======= Visualisasi Data Section ======= -->
        <section id="visualisasi" class="jdac-section">
            <div class="container">
                <div class="text-center mb-4">
                    <span class="jdac-heading-tag">Analitik Interaktif</span>
                    <h2 class="jdac-heading-title">Dashboard Visualisasi Data</h2>
                    <p class="jdac-heading-desc">Eksplorasi data pembangunan Provinsi Jambi dalam bentuk grafik dan
                        indikator visual interaktif</p>
                </div>

                <div class="row g-3 justify-content-center">
                    @foreach ($visualisasi as $item_visualisasi)
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <a href="{{ route('web-visualisasi.show', [$item_visualisasi->id, 'dashboard']) }}"
                                class="viz-card">
                                <img src="{{ asset('assets/visualisasi-thumbnail/' . $item_visualisasi->gambar) }}"
                                    alt="{{ $item_visualisasi->judul }}" class="mb-2"
                                    style="width: 64px; height: 64px; object-fit: contain;" loading="lazy"
                                    decoding="async">
                                <div class="text-muted mb-1" style="font-size: 10.5px;">
                                    <i
                                        class="bi bi-tag-fill text-primary me-1"></i>{{ $sektorMap[$item_visualisasi->sektor] ?? 'Umum' }}
                                </div>
                                <h6 class="fw-bold text-dark mb-0" style="font-size: 13px; line-height: 1.35;">
                                    {{ $item_visualisasi->judul }}
                                </h6>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ======= Storyboard Section ======= -->
        <section id="storyboard" class="jdac-section jdac-section-alt">
            <div class="container">
                <div class="text-center mb-4">
                    <span class="jdac-heading-tag">Cerita Data</span>
                    <h2 class="jdac-heading-title">Storyboard Statistik</h2>
                    <p class="jdac-heading-desc">Sajian narasi berbasis data untuk mendukung pemahaman isu strategis
                        daerah</p>
                </div>

                <div class="row g-3 justify-content-center">
                    @foreach ($storyboard as $item)
                        @php
                            $sektorStory =
                                $sektorMap[$item->sektor] ??
                                App\Http\Controllers\WebController\HomeController::getSektor($item->sektor);
                        @endphp
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="media-card">
                                <div class="media-thumb-box">
                                    <a href="{{ route('web-visualisasi.show', [$item->id, 'storyboard']) }}">
                                        <img src="{{ asset('assets/visualisasi-thumbnail/' . $item->gambar) }}"
                                            alt="{{ $item->judul }}" loading="lazy" decoding="async">
                                    </a>
                                </div>
                                <div class="media-body">
                                    <a href="{{ route('web-visualisasi.show', [$item->id, 'storyboard']) }}"
                                        class="text-decoration-none">
                                        <h6 class="fw-bold text-dark mb-2"
                                            style="font-size: 13px; line-height: 1.35;">
                                            {{ \Illuminate\Support\Str::limit($item->judul, 40, '...') }}
                                        </h6>
                                    </a>
                                    <div>
                                        <span class="badge bg-info text-white"
                                            style="font-size: 10px;">{{ $sektorStory }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-4">
                    <a class="btn-jdac-outline" href="{{ route('web-storyboard.index') }}">
                        Tampilkan Lebih Banyak <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- ======= Infografis Section ======= -->
        <section id="infografis" class="jdac-section">
            <div class="container">
                <div class="text-center mb-4">
                    <span class="jdac-heading-tag">Visual Ringkas</span>
                    <h2 class="jdac-heading-title">Infografis Data</h2>
                    <p class="jdac-heading-desc">Ringkasan informasi statistik dalam format grafis yang mudah dibagikan
                    </p>
                </div>

                <div class="row g-3 justify-content-center">
                    @foreach ($infografis as $item)
                        @php
                            $sektorInfo =
                                $sektorMap[$item->id_sektor] ??
                                App\Http\Controllers\WebController\HomeController::getSektor($item->id_sektor);
                            $infografisUrl = url('/web-infografis?id=' . $item->id);
                        @endphp
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="media-card">
                                <div class="media-thumb-box">
                                    <a href="#" data-bs-toggle="modal"
                                        data-bs-target="#infografisModal-{{ $item->id }}">
                                        <img src="{{ asset('assets/infografis/' . $item->gambar) }}"
                                            alt="{{ $item->judul }}" loading="lazy" decoding="async">
                                    </a>
                                </div>
                                <div class="media-body">
                                    <a href="#" data-bs-toggle="modal"
                                        data-bs-target="#infografisModal-{{ $item->id }}"
                                        class="text-decoration-none">
                                        <h6 class="fw-bold text-dark mb-2"
                                            style="font-size: 13px; line-height: 1.35;">
                                            {{ \Illuminate\Support\Str::limit($item->judul, 40, '...') }}
                                        </h6>
                                    </a>
                                    <div>
                                        <span class="badge bg-primary bg-opacity-10 text-primary"
                                            style="font-size: 10px;">{{ $sektorInfo }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Preview Infografis -->
                        <div class="modal fade" id="infografisModal-{{ $item->id }}" tabindex="-1"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header">
                                        <h5 class="modal-title fs-6 fw-bold">{{ $item->judul }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="{{ asset('assets/infografis/' . $item->gambar) }}"
                                            class="img-fluid rounded" alt="{{ $item->judul }}"
                                            style="max-height: 620px;" loading="lazy">
                                    </div>
                                    <div class="modal-footer justify-content-between">
                                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                            onclick='openShareModal(@json($item->judul), @json(optional($item->updated_at)->toIso8601String()), @json($infografisUrl))'>
                                            <i class="bi bi-share me-1"></i> Bagikan & Kutip
                                        </button>
                                        <a download="{{ \Illuminate\Support\Str::slug($item->judul) }}.jpg"
                                            href="{{ asset('assets/infografis/' . $item->gambar) }}"
                                            class="btn btn-primary btn-sm px-3" style="background-color: #1a42a9;">
                                            <i class="bi bi-download me-1"></i> Unduh Gambar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-4">
                    <a class="btn-jdac-outline" href="{{ route('web-infografis.index') }}">
                        Tampilkan Lebih Banyak <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Single Global Share Modal -->
        <div class="modal fade" id="share_modal" tabindex="-1" aria-labelledby="share_modalLabel"
            aria-hidden="true" style="z-index: 2050;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="share_modalLabel">Bagikan & Sitasi Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="share-url" class="form-label fw-bold small">Tautan Resmi</label>
                            <div class="input-group">
                                <input type="text" class="form-control form-control-sm" id="share-url" readonly>
                                <button class="btn btn-primary btn-sm" type="button" id="copy-url-btn"
                                    style="background-color: #1a42a9;">Salin</button>
                            </div>
                            <div class="form-text text-success mt-1 d-none" id="copy-success">Tautan berhasil disalin!
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="mb-2 d-flex align-items-center justify-content-between">
                                <label for="citation-format" class="form-label fw-bold small mb-0">Format Kutipan
                                    (Sitasi)</label>
                                <select class="form-select form-select-sm" id="citation-format"
                                    style="width: 120px;">
                                    <option value="apa">APA</option>
                                    <option value="mla">MLA</option>
                                    <option value="harvard">Harvard</option>
                                </select>
                            </div>
                            <div class="p-2 border rounded bg-light">
                                <p id="citation-text" class="mb-0 small"></p>
                            </div>
                            <button class="btn btn-primary btn-sm mt-2 w-100" type="button" id="copy-cite-btn"
                                style="background-color: #1a42a9;">
                                Salin Kutipan
                            </button>
                            <div class="form-text text-success mt-1 d-none" id="copy-success-citation">Kutipan
                                berhasil disalin!</div>
                        </div>

                        <div class="d-flex justify-content-center gap-3 pt-2">
                            <a href="#" id="facebook-share" target="_blank" rel="noopener"
                                class="text-center text-decoration-none text-dark">
                                <img src="{{ asset('assets/img/socials/facebook.svg') }}" alt="Facebook"
                                    width="40" height="40" loading="lazy">
                                <div style="font-size: 11px;">Facebook</div>
                            </a>
                            <a href="#" id="twitter-share" target="_blank" rel="noopener"
                                class="text-center text-decoration-none text-dark">
                                <img src="{{ asset('assets/img/socials/twitter.svg') }}" alt="Twitter"
                                    width="40" height="40" loading="lazy">
                                <div style="font-size: 11px;">Twitter/X</div>
                            </a>
                            <a href="#" id="whatsapp-share" target="_blank" rel="noopener"
                                class="text-center text-decoration-none text-dark">
                                <img src="{{ asset('assets/img/socials/whatsapp.svg') }}" alt="WhatsApp"
                                    width="40" height="40" loading="lazy">
                                <div style="font-size: 11px;">WhatsApp</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======= Produk Statistik Section ======= -->
        <section id="produk" class="jdac-section jdac-section-alt counts">
            <div class="container">
                <div class="text-center mb-4">
                    <span class="jdac-heading-tag">Publikasi Resmi</span>
                    <h2 class="jdac-heading-title">Produk Statistik</h2>
                    <p class="jdac-heading-desc">Dokumen publikasi statistik sektoral yang diterbitkan oleh Perangkat
                        Daerah</p>
                </div>

                <div class="row g-3 justify-content-center">
                    @foreach ($publikasi as $item)
                        @php
                            $sektorPub =
                                $sektorMap[$item->id_sektor] ??
                                App\Http\Controllers\WebController\HomeController::getSektor($item->id_sektor);
                        @endphp
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <div class="media-card">
                                <div class="media-thumb-box">
                                    <a target="_blank" href="{{ route('publikasi-informasi.show', $item->id) }}">
                                        <img src="{{ asset('assets/cover-publikasi/' . $item->cover) }}"
                                            alt="{{ $item->judul }}" loading="lazy" decoding="async">
                                    </a>
                                </div>
                                <div class="media-body">
                                    <div>
                                        <span class="badge bg-info text-white mb-1"
                                            style="font-size: 10px;">{{ $sektorPub }}</span>
                                        <h6 class="fw-bold mb-2" style="font-size: 13px; line-height: 1.35;">
                                            <a class="text-dark text-decoration-none"
                                                href="{{ route('publikasi-informasi.show', $item->id) }}">
                                                {{ \Illuminate\Support\Str::limit($item->judul, 45, '...') }}
                                            </a>
                                        </h6>
                                    </div>
                                    <small class="text-muted" style="font-size: 11px;">
                                        <i
                                            class="bi bi-calendar3 me-1"></i>{{ optional($item->created_at)->format('d M Y') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-4">
                    <a class="btn-jdac-outline" href="{{ route('publikasi-informasi.index') }}">
                        Tampilkan Lebih Banyak <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- ======= Buku Digital Section ======= -->
        <section id="buku" class="jdac-section">
            <div class="container">
                <div class="text-center mb-4">
                    <span class="jdac-heading-tag">Literasi Data</span>
                    <h2 class="jdac-heading-title">Buku Digital Statistik</h2>
                    <p class="jdac-heading-desc">Koleksi buku elektronik statistik dan referensi pembangunan Provinsi
                        Jambi</p>
                </div>

                <div class="row g-3 g-md-4 justify-content-center text-center">
                    @foreach ($buku as $item)
                        @php
                            $sektorBuku =
                                $sektorMap[$item->id_sektor] ??
                                App\Http\Controllers\WebController\HomeController::getSektor($item->id_sektor);
                        @endphp
                        <div class="col-6 col-sm-6 col-md-4 col-lg-3 d-flex">
                            <div class="book-card mx-auto w-100">
                                <div class="book-card__cover">
                                    <div class="book-card__book">
                                        <div class="book-card__book-front">
                                            <a href="{{ $item->url }}" target="_blank" rel="noopener">
                                                <img class="book-card__img"
                                                    src="{{ asset('assets/buku/' . $item->cover) }}"
                                                    alt="{{ $item->judul }}" loading="lazy" decoding="async">
                                            </a>
                                        </div>
                                        <div class="book-card__book-back"></div>
                                        <div class="book-card__book-side"></div>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <h6 class="fw-bold text-dark mb-1" style="font-size: 13px;">{{ $item->judul }}
                                    </h6>
                                    <span class="badge bg-info text-white"
                                        style="font-size: 10px;">{{ $sektorBuku }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-4">
                    <a class="btn-jdac-outline" href="{{ route('web-buku-digital.index') }}">
                        Tampilkan Lebih Banyak <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>
    </main><!-- End #main -->

    <!-- ======= Footer (Standar Komdigi & SPBE) ======= -->
    <footer id="footer">
        <div class="footer-top">
            <div class="container">
                <div class="row g-4">
                    <!-- Kolom 1: Identitas Walidata & Kontak Resmi -->
                    <div class="col-lg-5">
                        <h5 class="text-white fw-bold mb-3">Jambi Data & Analytic Center (JDAC)</h5>
                        <p class="small text-white-50 mb-3">
                            Portal Resmi Satu Data Provinsi Jambi yang dikelola oleh <strong>Dinas Komunikasi dan
                                Informatika Provinsi Jambi</strong> selaku Walidata Daerah.
                        </p>
                        <ul class="list-unstyled small mb-3">
                            <li class="mb-2">
                                <i class="bi bi-geo-alt-fill text-warning me-2"></i>
                                Jl. Jend. Ahmad Yani No. 1, Telanaipura, Kota Jambi, Jambi 36128
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-telephone-fill text-warning me-2"></i>
                                (0741) 62264 / Layanan Informasi Publik
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-envelope-fill text-warning me-2"></i>
                                jambidataanalitik@gmail.com
                            </li>
                            <li>
                                <i class="bi bi-clock-fill text-warning me-2"></i>
                                Senin – Jumat: 08.00 – 16.00 WIB
                            </li>
                        </ul>

                        <div class="footer-partner-logos d-flex flex-wrap align-items-center gap-2 mt-3">
                            <img src="{{ asset('assets/kerjasama/DISKOMINFO.png') }}"
                                alt="Diskominfo Provinsi Jambi" loading="lazy">
                            <img src="{{ asset('assets/kerjasama/portal-indonesia.png') }}"
                                alt="Portal Nasional Indonesia" loading="lazy">
                            <img src="{{ asset('assets/kerjasama/satu-data-indonesia.png') }}"
                                alt="Satu Data Indonesia" loading="lazy">
                            <img src="{{ asset('assets/kerjasama/logo-bps-provinsi-jambi.png') }}"
                                alt="BPS Provinsi Jambi" loading="lazy">
                        </div>
                    </div>

                    <!-- Kolom 2: Ekosistem Satu Data -->
                    <div class="col-lg-3 col-md-6">
                        <h6 class="text-white fw-bold mb-3">Ekosistem Satu Data</h6>
                        <ul class="list-unstyled small">
                            <li class="mb-2">
                                <a href="https://data.go.id/" target="_blank" rel="noopener"
                                    class="text-white-50 text-decoration-none">
                                    <i class="bi bi-box-arrow-up-right text-warning me-2"></i>Portal Satu Data
                                    Indonesia
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="https://sadata.jambiprov.go.id/" target="_blank" rel="noopener"
                                    class="text-white-50 text-decoration-none">
                                    <i class="bi bi-box-arrow-up-right text-warning me-2"></i>Sadata Provinsi Jambi
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="https://peta.jambiprov.go.id/" target="_blank" rel="noopener"
                                    class="text-white-50 text-decoration-none">
                                    <i class="bi bi-box-arrow-up-right text-warning me-2"></i>Sapeta Provinsi Jambi
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="https://jambi.bps.go.id/id" target="_blank" rel="noopener"
                                    class="text-white-50 text-decoration-none">
                                    <i class="bi bi-box-arrow-up-right text-warning me-2"></i>BPS Provinsi Jambi
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="{{ route('web-datasets-api.index') }}"
                                    class="text-white-50 text-decoration-none">
                                    <i class="bi bi-code-slash text-warning me-2"></i>Dokumentasi API Terbuka
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Kolom 3: Lokasi Kantor Walidata -->
                    <div class="col-lg-4 col-md-6">
                        <h6 class="text-white fw-bold mb-3">Lokasi Kantor Walidata</h6>
                        <div
                            style="overflow: hidden; width: 100%; height: 220px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.15);">
                            <iframe title="Peta Lokasi Kantor Gubernur Jambi / Diskominfo Provinsi Jambi"
                                style="height: 100%; width: 100%; border: 0;" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                src="https://www.google.com/maps/embed/v1/place?q=Kantor+Gubernur+Jambi,+Jalan+Jendral+Ahmad+Yani,+Telanaipura,+Jambi+City,+Jambi,+Indonesia&key=AIzaSyBFw0Qbyq9zTFTd-tUY6dZWTgaQzuU17R8"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-white-50">
                <div>
                    © {{ date('Y') }} <strong>Pemerintah Provinsi Jambi — Jambi Data & Analytic Center
                        (JDAC)</strong>. Hak Cipta Dilindungi.
                </div>
                <div class="mt-2 mt-md-0">
                    Dikelola oleh <strong>Tim IT JDAC • Dinas Komunikasi dan Informatika Provinsi Jambi</strong>
                </div>
            </div>
        </div>

        <!-- Statistik Pengunjung Versi Mobile & Tablet -->
        <div class="d-md-none mt-4 pt-3 px-3 pb-3 border-top border-white border-opacity-10">
            <div class="d-flex align-items-center gap-2 mb-2 text-white small fw-bold">
                <i class="bi bi-bar-chart-line-fill text-warning"></i>
                <span>Statistik Pengunjung Portal</span>
            </div>
            <div class="row g-2 text-center">
                <div class="col-3">
                    <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.08);">
                        <div class="fw-bold text-warning" id="m-today-visitors">-</div>
                        <div style="font-size: 10px; color: #cbd5e1;">Hari Ini</div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.08);">
                        <div class="fw-bold text-warning" id="m-month-visitors">-</div>
                        <div style="font-size: 10px; color: #cbd5e1;">Bulan Ini</div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.08);">
                        <div class="fw-bold text-warning" id="m-year-visitors">-</div>
                        <div style="font-size: 10px; color: #cbd5e1;">Tahun Ini</div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.08);">
                        <div class="fw-bold text-success" id="m-total-visitors">-</div>
                        <div style="font-size: 10px; color: #cbd5e1;">Total</div>
                    </div>
                </div>
            </div>
        </div>
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"
        aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Minimal Deferred Vendor JS -->
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}" defer></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Sinkronisasi Topbar, Header, Back-to-Top & Navbar Mobile
            const backToTop = document.querySelector('.back-to-top');
            const headerEl = document.getElementById('header');
            const navbarEl = document.getElementById('navbar');
            const mobileToggle = document.querySelector('.mobile-nav-toggle');

            const onScrollUI = () => {
                const scrolled = window.scrollY > 36;
                document.body.classList.toggle('scrolled-down', scrolled);
                if (headerEl) headerEl.classList.toggle('header-scrolled', scrolled);
                if (backToTop) backToTop.classList.toggle('active', window.scrollY > 120);
            };
            onScrollUI();
            window.addEventListener('scroll', onScrollUI, {
                passive: true
            });

            const setMobileMenuState = (open) => {
                if (!navbarEl || !mobileToggle) return;
                navbarEl.classList.toggle('navbar-mobile', open);
                mobileToggle.classList.toggle('bi-list', !open);
                mobileToggle.classList.toggle('bi-x', open);
                mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (headerEl) headerEl.classList.toggle('mobile-nav-open', open);
                document.body.classList.toggle('mobile-nav-open', open);
            };

            if (mobileToggle && navbarEl) {
                mobileToggle.addEventListener('click', function() {
                    setMobileMenuState(!navbarEl.classList.contains('navbar-mobile'));
                });

                navbarEl.addEventListener('click', function(e) {
                    if (e.target === navbarEl && navbarEl.classList.contains('navbar-mobile')) {
                        setMobileMenuState(false);
                    }
                });

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && navbarEl.classList.contains('navbar-mobile')) {
                        setMobileMenuState(false);
                    }
                });
            }

            document.querySelectorAll('#navbar .dropdown > a').forEach(link => {
                link.addEventListener('click', function(e) {
                    if (navbarEl && navbarEl.classList.contains('navbar-mobile')) {
                        e.preventDefault();
                        const submenu = this.nextElementSibling;
                        if (submenu) submenu.classList.toggle('dropdown-active');
                    }
                });
            });

            // 2. Sorotan Data E-Walidata SIPD RI (Async Fetch)
            const ewGrid = document.getElementById('ewHomeGrid');
            const ewYearSelect = document.getElementById('ewHomeYearSelect');
            const ewViewAll = document.getElementById('ewHomeViewAll');

            // Aman dari bug copy-paste HTML entity
            const escapeHtml = (str) => {
                const div = document.createElement('div');
                div.textContent = String(str ?? '');
                return div.innerHTML
                    .replace(/"/g, '&' + 'quot;')
                    .replace(/'/g, '&' + '#39;');
            };

            const renderEwSkeletons = () => {
                if (!ewGrid) return;
                let html = '';
                for (let i = 0; i < 6; i++) {
                    html += `
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="ew-skeleton-card">
                                <div>
                                    <div class="d-flex justify-content-between mb-3">
                                        <div class="ew-skel-bar" style="width: 90px; height: 22px;"></div>
                                        <div class="ew-skel-bar" style="width: 82px; height: 20px;"></div>
                                    </div>
                                    <div class="ew-skel-bar mb-2" style="width: 92%; height: 16px;"></div>
                                    <div class="ew-skel-bar" style="width: 68%; height: 16px;"></div>
                                </div>
                                <div class="d-flex justify-content-between align-items-end pt-2 border-top">
                                    <div class="ew-skel-bar" style="width: 52%; height: 24px;"></div>
                                    <div class="ew-skel-bar" style="width: 78px; height: 36px;"></div>
                                </div>
                            </div>
                        </div>`;
                }
                ewGrid.innerHTML = html;
            };

            const loadEwHighlight = (tahun) => {
                if (!ewGrid) return;
                renderEwSkeletons();

                const yearLabel = document.getElementById('ew-stat-year');
                if (yearLabel) yearLabel.textContent = tahun;
                if (ewViewAll) ewViewAll.href = `/ewalidata-sipd?tahun=${encodeURIComponent(tahun)}`;

                fetch(`/ewalidata-sipd/highlight?tahun=${encodeURIComponent(tahun)}`, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => {
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        return res.json();
                    })
                    .then(payload => {
                        const stats = payload.stats || {};
                        const fmt = (n) => Number(n || 0).toLocaleString('id-ID');

                        const elTotal = document.getElementById('ew-stat-total');
                        const elVerif = document.getElementById('ew-stat-verified');
                        const elOpd = document.getElementById('ew-stat-opd');
                        if (elTotal) elTotal.textContent = fmt(stats.total_indikator);
                        if (elVerif) elVerif.textContent = fmt(stats.total_verified);
                        if (elOpd) elOpd.textContent = fmt(stats.total_opd);

                        const items = Array.isArray(payload.items) ? payload.items : [];
                        if (!items.length) {
                            ewGrid.innerHTML = `
                                <div class="col-12">
                                    <div class="p-4 rounded-4 text-center text-white" style="background: rgba(255,255,255,0.08); border: 1px dashed rgba(255,255,255,0.28);">
                                        <i class="bi bi-database-exclamation fs-2 text-warning d-block mb-2"></i>
                                        <div class="fw-bold mb-1">Data Walidata Tahun ${escapeHtml(tahun)} belum tersedia</div>
                                        <p class="small text-white-50 mb-3">${escapeHtml(payload.message || 'Silakan pilih tahun lain atau buka katalog lengkap Walidata.')}</p>
                                        <a href="/ewalidata-sipd" class="btn btn-sm btn-warning rounded-pill px-4 fw-bold text-dark">Buka Katalog Walidata</a>
                                    </div>
                                </div>`;
                            return;
                        }

                        ewGrid.innerHTML = items.map(item => `
                            <div class="col-12 col-md-6 col-lg-4">
                                <a href="${escapeHtml(item.url)}" class="ew-home-card">
                                    <div>
                                        <div class="ew-hc-top">
                                            <span class="ew-hc-code">${escapeHtml(item.kode)}</span>
                                            ${item.verified ? '<span class="ew-hc-verified"><i class="bi bi-patch-check-fill"></i> Final</span>' : ''}
                                        </div>
                                        <h3 class="ew-hc-title" title="${escapeHtml(item.uraian)}">${escapeHtml(item.uraian)}</h3>
                                    </div>
                                    <div class="ew-hc-bottom">
                                        <div class="ew-hc-meta">
                                            <div class="ew-hc-opd" title="${escapeHtml(item.opd)}">
                                                <i class="bi bi-buildings text-warning flex-shrink-0"></i>
                                                <span class="text-truncate">${escapeHtml(item.opd)}</span>
                                            </div>
                                            <div class="ew-hc-bidang" title="${escapeHtml(item.bidang)}">${escapeHtml(item.bidang)}</div>
                                        </div>
                                        <div class="ew-hc-metric">
                                            <div class="ew-hc-val">${escapeHtml(item.data)}</div>
                                            <div class="ew-hc-unit" title="${escapeHtml(item.satuan)}">${escapeHtml(item.satuan)}</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        `).join('');
                    })
                    .catch(() => {
                        ewGrid.innerHTML = `
                            <div class="col-12">
                                <div class="p-4 rounded-4 text-center text-white" style="background: rgba(255,255,255,0.08); border: 1px dashed rgba(255,255,255,0.28);">
                                    <i class="bi bi-wifi-off fs-2 text-warning d-block mb-2"></i>
                                    <div class="fw-bold mb-1">Gagal memuat sorotan e-Walidata</div>
                                    <p class="small text-white-50 mb-3">Anda tetap dapat mengakses data lengkap melalui halaman Walidata.</p>
                                    <a href="/ewalidata-sipd" class="btn btn-sm btn-warning rounded-pill px-4 fw-bold text-dark">Buka Halaman Walidata</a>
                                </div>
                            </div>`;
                    });
            };

            if (ewYearSelect) {
                loadEwHighlight(ewYearSelect.value);
                ewYearSelect.addEventListener('change', function() {
                    loadEwHighlight(this.value);
                });
            }

            // 3. Visitor Counter & Page View Logger
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const token = csrfMeta ? csrfMeta.getAttribute('content') : '';
            const visitorWidget = document.getElementById('visitor-widget');

            fetch('/log-page-view', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    url_visited: window.location.href,
                    referrer: document.referrer
                })
            }).catch(() => {});

            fetch('/visitor-data')
                .then(res => res.json())
                .then(data => {
                    const setVal = (id, val) => {
                        const el = document.getElementById(id);
                        if (el) el.textContent = val ?? 0;
                    };
                    setVal('today-visitors', data.today);
                    setVal('month-visitors', data.month);
                    setVal('year-visitors', data.year);
                    setVal('total-visitors', data.total);

                    setVal('m-today-visitors', data.today);
                    setVal('m-month-visitors', data.month);
                    setVal('m-year-visitors', data.year);
                    setVal('m-total-visitors', data.total);
                })
                .catch(() => {});

            if (visitorWidget) {
                visitorWidget.addEventListener('click', function(e) {
                    e.stopPropagation();
                    visitorWidget.classList.toggle('active');
                });
                document.body.addEventListener('click', function(e) {
                    if (visitorWidget.classList.contains('active') && !visitorWidget.contains(e.target)) {
                        visitorWidget.classList.remove('active');
                    }
                });
            }

            // 4. Inisialisasi Swiper setelah script defer siap
            if (typeof Swiper !== 'undefined') {
                new Swiper('.swiper-testmonials', {
                    loop: true,
                    spaceBetween: 16,
                    slidesPerView: 1.15,
                    grabCursor: true,
                    autoplay: {
                        delay: 4000,
                        disableOnInteraction: false
                    },
                    navigation: {
                        nextEl: '.ds-next',
                        prevEl: '.ds-prev'
                    },
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true
                    },
                    breakpoints: {
                        576: {
                            slidesPerView: 1.6
                        },
                        768: {
                            slidesPerView: 2.2
                        },
                        1200: {
                            slidesPerView: 3
                        }
                    }
                });

                const counterEl = document.getElementById('beritaCounter');
                const totalSlides = document.querySelectorAll('.swiper-berita-editorial .swiper-slide').length;

                new Swiper('.swiper-berita-editorial', {
                    loop: totalSlides > 1,
                    speed: 550,
                    grabCursor: true,
                    autoplay: totalSlides > 1 ? {
                        delay: 5000,
                        disableOnInteraction: false
                    } : false,
                    navigation: {
                        nextEl: '.berita-next',
                        prevEl: '.berita-prev'
                    },
                    pagination: {
                        el: '.news-pagination-dots',
                        clickable: true
                    },
                    on: {
                        slideChange: function() {
                            if (counterEl && totalSlides > 0) {
                                const cur = String((this.realIndex || 0) + 1).padStart(2, '0');
                                const tot = String(totalSlides).padStart(2, '0');
                                counterEl.textContent = `${cur} / ${tot}`;
                            }
                        }
                    }
                });
            }

            // 5. Citation & Copy Button Handlers
            const copyUrlBtn = document.getElementById('copy-url-btn');
            const copyCiteBtn = document.getElementById('copy-cite-btn');
            const citationFormat = document.getElementById('citation-format');

            if (citationFormat) {
                citationFormat.addEventListener('change', function() {
                    renderCitation(this.value);
                });
            }

            if (copyUrlBtn) {
                copyUrlBtn.addEventListener('click', function() {
                    const urlVal = document.getElementById('share-url').value;
                    copyTextSafely(urlVal, () => {
                        const badge = document.getElementById('copy-success');
                        badge.classList.remove('d-none');
                        setTimeout(() => badge.classList.add('d-none'), 2000);
                    });
                });
            }

            if (copyCiteBtn) {
                copyCiteBtn.addEventListener('click', function() {
                    const citeVal = document.getElementById('citation-text').innerText;
                    copyTextSafely(citeVal, () => {
                        const badge = document.getElementById('copy-success-citation');
                        badge.classList.remove('d-none');
                        setTimeout(() => badge.classList.add('d-none'), 2000);
                    });
                });
            }
        });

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
                if (typeof onDone === 'function') onDone();
            } catch (err) {}
            document.body.removeChild(ta);
        }

        let currentShareState = {
            title: '',
            updatedAt: '',
            url: ''
        };

        function renderCitation(format) {
            const citationText = document.getElementById('citation-text');
            if (!citationText) return;

            const nowStr = new Date().toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            const nowShort = new Date().toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });
            const updDate = currentShareState.updatedAt ? new Date(currentShareState.updatedAt) : new Date();
            const fmtDate = updDate.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            const fmtYear = updDate.toLocaleDateString('id-ID', {
                year: 'numeric'
            });

            let citation = '';
            if (format === 'mla') {
                citation =
                    `Jambi Data Analytic Center. (${fmtDate}). <i>${currentShareState.title}</i>. ${nowShort}: ${currentShareState.url}.`;
            } else if (format === 'harvard') {
                citation =
                    `Jambi Data Analytic Center. (${fmtYear}). <i>${currentShareState.title}</i> [Online]. Tersedia di: ${currentShareState.url}.`;
            } else {
                citation =
                    `Jambi Data Analytic Center. (${fmtDate}). <i>${currentShareState.title}</i>. Diakses pada ${nowStr}, dari ${currentShareState.url}`;
            }
            citationText.innerHTML = citation;
        }

        function openShareModal(title, updatedAt, itemUrl) {
            currentShareState = {
                title: title,
                updatedAt: updatedAt,
                url: itemUrl
            };

            document.getElementById('share-url').value = itemUrl;
            document.getElementById('facebook-share').href =
                `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(itemUrl)}`;
            document.getElementById('twitter-share').href =
                `https://twitter.com/intent/tweet?url=${encodeURIComponent(itemUrl)}`;
            document.getElementById('whatsapp-share').href =
                `https://api.whatsapp.com/send?text=${encodeURIComponent(title + ' - ' + itemUrl)}`;

            const formatSelect = document.getElementById('citation-format');
            formatSelect.value = 'apa';
            renderCitation('apa');

            const shareModalEl = document.getElementById('share_modal');
            const shareModal = bootstrap.Modal.getOrCreateInstance(shareModalEl);
            shareModal.show();
        }
    </script>
</body>

</html>


</body>

</html>
