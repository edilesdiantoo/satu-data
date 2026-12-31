<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>OPEN DATA PROVINSI JAMBI - @yield('title')</title>
    <meta name="description"
        content="Portal Resmi Satu Data Provinsi Jambi - Pusat Data Statistik Sektoral dan Statistik Dasar oleh Dinas Komunikasi dan Informatika Provinsi Jambi.">
    <meta name="keywords"
        content="Open Data Jambi, Satu Data Indonesia, JDAC, Statistik Sektoral Jambi, Statistik Dasar BPS Jambi, Diskominfo Provinsi Jambi">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Google Fonts (selaras dengan Home) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Core CSS & Vendor CSS -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets-admin/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('assets-admin/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">

    <!-- Leaflet Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-ajax/2.1.0/leaflet.ajax.min.js"></script>

    <!-- jQuery (diperlukan DataTables & Isotope di halaman dalam) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Template Main CSS Files -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/mycustom.css') }}" rel="stylesheet">

    {!! ReCaptcha::htmlScriptTagJsApi() !!}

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

        /* Header solid navy TANPA backdrop-filter agar .navbar-mobile tidak terjepit */
        #header {
            top: 34px !important;
            background: rgba(7, 25, 82, 0.98) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            box-shadow: 0 4px 20px rgba(4, 16, 56, 0.18);
            z-index: 1030;
            transition: top 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease;
        }

        #header.mobile-nav-open {
            z-index: 9999 !important;
            transform: none !important;
            filter: none !important;
            overflow: visible !important;
        }

        body.scrolled-down .gov-topbar {
            transform: translateY(-100%);
        }

        body.scrolled-down #header,
        #header.header-scrolled {
            top: 0 !important;
        }

        /* Beri ruang atas pada breadcrumbs agar tidak tertutup topbar + header */
        .breadcrumbs {
            margin-top: 104px !important;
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

        @media (max-width: 991.98px) {
            #header .logo img {
                max-height: 36px;
                width: auto;
            }
        }

        @media (max-width: 767.98px) {
            .gov-topbar {
                display: none !important;
            }

            #header {
                top: 0 !important;
                padding: 10px 0;
            }

            #header .logo img {
                max-height: 30px;
                width: auto;
            }

            .breadcrumbs {
                margin-top: 66px !important;
            }
        }

        /* Footer Standar Komdigi & SPBE (Selaras dengan Home) */
        #footer {
            background: var(--jdac-navy-dark);
            color: #cbd5e1;
            font-size: 14px;
            padding: 0;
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

        @media (max-width: 767.98px) {
            #footer .footer-top {
                padding: 40px 0 28px;
            }

            .footer-partner-logos img {
                height: 36px;
            }
        }
    </style>
</head>

<body>
    <a href="#main" class="skip-link">Lewati ke konten utama</a>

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
    <header id="header" class="fixed-top d-flex align-items-center">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="logo">
                <a href="{{ route('home') }}" aria-label="Beranda Open Data Provinsi Jambi">
                    <img src="{{ asset('assets/img/jdac-logo-text.png') }}" alt="Logo Jambi Data & Analytic Center">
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
                            <li><a href="{{ route('web-ewalidata.index') }}">E-Walidata SIPD RI</a></li>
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
            </nav><!-- .navbar -->
        </div>
    </header><!-- End Header -->

    @yield('main')

    <!-- ======= Footer (Standar Komdigi & SPBE - Selaras dengan Home) ======= -->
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
                            <img src="{{ asset('assets/kerjasama/DISKOMINFO.png') }}" alt="Diskominfo Provinsi Jambi"
                                loading="lazy">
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
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"
        aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Vendor JS Files -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets-admin/modules/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('assets-admin/modules/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') }}">
    </script>
    <script src="{{ asset('assets-admin/js/page/modules-datatables.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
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

            // Inisialisasi AOS jika library tersedia
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 600,
                    easing: 'ease-in-out',
                    once: true,
                    mirror: false
                });
            }

            // Log Page View (Non-blocking)
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const token = csrfMeta ? csrfMeta.getAttribute('content') : '';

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
        });

        // Filter Isotope (jika elemen & plugin tersedia)
        if (typeof $ !== 'undefined' && $.fn.isotope && $('.isotope-box').length) {
            var $box = $('.isotope-box').isotope({
                itemSelector: '.isotope-item'
            });
            $('.isotope-toolbar').on('click', 'button', function() {
                var filterValue = $(this).attr('data-type');
                $('.isotope-toolbar-btn').removeClass('active');
                $(this).addClass('active');
                if (filterValue !== '*') {
                    filterValue = '[data-type="' + filterValue + '"]';
                }
                $box.isotope({
                    filter: filterValue
                });
            });
        }
    </script>
</body>

</html>
