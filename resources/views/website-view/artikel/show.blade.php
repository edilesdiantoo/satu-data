@extends('website-view.layout.layout')
@section('title', $artikel->judul)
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

        .artikel-detail-wrapper {
            background:
                radial-gradient(circle at 92% 4%, rgba(26, 66, 169, 0.045) 0%, transparent 38%),
                radial-gradient(circle at 8% 18%, rgba(245, 158, 11, 0.04) 0%, transparent 32%),
                var(--jdac-bg-soft, #f6f8fc);
            padding: 32px 0 72px;
            min-height: 70vh;
        }

        /* =========================================================
                   KARTU ARTIKEL UTAMA
                   ========================================================= */
        .article-card {
            position: relative;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 22px;
            padding: 34px;
            overflow: hidden;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 12px 32px -18px rgba(7, 25, 82, 0.14);
        }

        .article-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #071952 0%, #1a42a9 62%, #f59e0b 100%);
        }

        .article-header-badges {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .article-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.25px;
            color: var(--jdac-blue, #1a42a9);
        }

        .article-eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: var(--jdac-gold, #f59e0b);
        }

        .article-sektor-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 11px;
            border-radius: 50px;
            background: #fef3c7;
            color: #92400e;
        }

        .article-sektor-pill::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #d97706;
        }

        .article-title {
            font-size: clamp(1.42rem, 2.5vw, 2rem);
            font-weight: 800;
            line-height: 1.3;
            letter-spacing: -0.02em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 18px;
            text-wrap: balance;
        }

        /* Bar Metadata & Berbagi */
        .article-meta-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 0;
            margin-bottom: 24px;
            border-top: 1px solid #eef2f6;
            border-bottom: 1px solid #eef2f6;
            font-size: 13px;
            color: var(--jdac-muted, #475569);
        }

        .article-meta-list {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            font-variant-numeric: tabular-nums;
        }

        .share-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
        }

        .share-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 50px;
            text-decoration: none;
            border: 1px solid transparent;
            transition: transform 0.18s ease, opacity 0.18s ease, background-color 0.18s ease;
            cursor: pointer;
        }

        .share-btn:hover {
            transform: translateY(-1px);
            opacity: 0.92;
        }

        .share-btn-fb {
            background: #1877f2;
            color: #ffffff;
        }

        .share-btn-tw {
            background: #0f172a;
            color: #ffffff;
        }

        .share-btn-wa {
            background: #16a34a;
            color: #ffffff;
        }

        .share-btn-li {
            background: #0a66c2;
            color: #ffffff;
            padding: 6px 10px;
        }

        .share-btn-copy {
            background: #f1f5f9;
            color: var(--jdac-navy, #071952);
            border-color: #cbd5e1;
        }

        /* =========================================================
                   GAMBAR UTAMA ARTIKEL
                   ========================================================= */
        .article-cover-wrap {
            width: 100%;
            border-radius: 16px;
            overflow: hidden;
            background: linear-gradient(135deg, #e2e8f0, #f1f5f9);
            margin-bottom: 28px;
            aspect-ratio: 16 / 9;
            box-shadow: 0 12px 26px -18px rgba(7, 25, 82, 0.25);
        }

        .article-cover-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            display: block;
        }

        /* =========================================================
                   TIPOGRAFI ISI ARTIKEL (TERISOLASI)
                   ========================================================= */
        .article-content {
            font-size: 15.5px;
            line-height: 1.88;
            color: #1e293b;
            overflow-wrap: break-word;
            word-break: break-word;
        }

        .article-content p {
            margin-bottom: 1.2rem;
        }

        .article-content a {
            color: var(--jdac-blue, #1a42a9);
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .article-content a:hover {
            color: var(--jdac-navy, #071952);
        }

        .article-content h2,
        .article-content h3,
        .article-content h4 {
            color: var(--jdac-navy, #071952);
            font-weight: 800;
            letter-spacing: -0.015em;
            margin-top: 1.8rem;
            margin-bottom: 0.75rem;
            line-height: 1.35;
        }

        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            margin: 16px 0;
        }

        .article-content figure {
            margin: 20px 0;
        }

        .article-content figcaption {
            font-size: 12.5px;
            color: #64748b;
            text-align: center;
            margin-top: 6px;
        }

        .article-content ul,
        .article-content ol {
            padding-left: 1.45rem;
            margin-bottom: 1.2rem;
        }

        .article-content li {
            margin-bottom: 0.45rem;
        }

        .article-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 14px;
            display: block;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .article-content table th,
        .article-content table td {
            border: 1px solid #cbd5e1;
            padding: 9px 13px;
            white-space: nowrap;
        }

        .article-content table th {
            background: #f1f5f9;
            color: var(--jdac-navy, #071952);
            font-weight: 700;
        }

        .article-content blockquote {
            position: relative;
            background: linear-gradient(135deg, #f5f8ff 0%, #eef4ff 100%);
            color: var(--jdac-navy, #071952);
            font-size: 16px;
            font-style: italic;
            line-height: 1.75;
            border-left: 4px solid var(--jdac-blue, #1a42a9);
            border-radius: 0 14px 14px 0;
            padding: 20px 24px 20px 28px;
            margin: 24px 0;
            clear: both;
        }

        .article-content blockquote::before {
            content: "\201C";
            font-family: Georgia, serif;
            color: rgba(26, 66, 169, 0.35);
            font-size: 2.8rem;
            line-height: 1;
            position: absolute;
            top: 8px;
            left: 10px;
        }

        .article-content blockquote p:last-child {
            margin-bottom: 0;
        }

        .article-content pre,
        .article-content code {
            font-size: 13.5px;
            border-radius: 6px;
        }

        .article-content pre {
            background: #0f172a;
            color: #e2e8f0;
            padding: 14px 16px;
            overflow-x: auto;
        }

        .article-content iframe {
            max-width: 100%;
            border-radius: 12px;
        }

        .article-footer-nav {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eef2f6;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        /* =========================================================
                   SIDEBAR KANAN (STICKY)
                   ========================================================= */
        .sidebar-sticky {
            position: sticky;
            top: 92px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .sidebar-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 18px;
            padding: 20px;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 10px 26px -18px rgba(7, 25, 82, 0.14);
        }

        .sidebar-heading {
            font-size: 0.98rem;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sidebar-heading::before {
            content: "";
            width: 4px;
            height: 18px;
            border-radius: 4px;
            background: var(--jdac-gold, #f59e0b);
            display: inline-block;
        }

        .sidebar-search-group {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 50px;
            padding: 4px 5px 4px 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .sidebar-search-group:focus-within {
            border-color: var(--jdac-blue, #1a42a9);
            box-shadow: 0 0 0 3px rgba(26, 66, 169, 0.12);
            background: #ffffff;
        }

        .sidebar-search-group input {
            border: none;
            background: transparent;
            box-shadow: none !important;
            font-size: 13.5px;
            padding: 6px 8px;
        }

        .sidebar-search-btn {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 7px 16px;
            font-size: 12.5px;
            font-weight: 700;
            white-space: nowrap;
            transition: opacity 0.18s ease;
        }

        .sidebar-search-btn:hover {
            opacity: 0.92;
        }

        .popular-article-item {
            display: flex;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            align-items: flex-start;
            transition: transform 0.15s ease;
        }

        .popular-article-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .popular-article-item:hover {
            transform: translateX(3px);
        }

        .popular-article-thumb-wrap {
            width: 86px;
            height: 62px;
            border-radius: 10px;
            overflow: hidden;
            flex-shrink: 0;
            background: #eef4ff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .popular-article-thumb-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            display: block;
        }

        .popular-article-title {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.4;
            color: var(--jdac-navy, #071952);
            margin-bottom: 5px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .popular-article-item:hover .popular-article-title {
            color: var(--jdac-blue, #1a42a9);
        }

        .popular-article-date {
            font-size: 11px;
            color: #64748b;
            font-variant-numeric: tabular-nums;
        }

        .weather-widget-box {
            overflow-x: auto;
            border-radius: 12px;
            text-align: center;
            max-width: 100%;
        }

        /* =========================================================
                   RESPONSIVE TABLET & MOBILE
                   ========================================================= */
        @media (max-width: 991.98px) {
            .sidebar-sticky {
                position: static;
            }
        }

        @media (max-width: 575.98px) {
            .artikel-detail-wrapper {
                padding: 20px 0 48px;
            }

            .article-card {
                padding: 22px 18px;
                border-radius: 16px;
            }

            .article-cover-wrap {
                margin-bottom: 20px;
                border-radius: 12px;
            }

            .article-content {
                font-size: 14.5px;
                line-height: 1.78;
            }

            .article-content blockquote {
                font-size: 14.5px;
                padding: 16px 18px 16px 24px;
            }

            .article-footer-nav {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    @php
        $shareUrl = url()->current();
        $shareText = $artikel->judul;
        $namaSektor = !empty($artikel->id_sektor)
            ? \App\Http\Controllers\WebController\HomeController::getSektor($artikel->id_sektor)
            : null;
        $wordCount = !empty($artikel->isi) ? str_word_count(strip_tags($artikel->isi)) : 0;
        $readMinutes = $wordCount >= 40 ? max(1, (int) ceil($wordCount / 200)) : null;
    @endphp

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Artikel</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('web-artikel.index') }}">Artikel</a></li>
                        <li>Detail</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="artikel-detail-wrapper">
            <div class="container">
                <div class="row g-4 align-items-start">
                    <!-- Kolom Kiri: Konten Artikel -->
                    <div class="col-lg-8">
                        <article class="article-card">
                            <div class="article-header-badges">
                                <span class="article-eyebrow">Artikel & Analisis</span>
                                @if (!empty($namaSektor))
                                    <span class="article-sektor-pill">{{ $namaSektor }}</span>
                                @endif
                            </div>

                            <h1 class="article-title">{{ $artikel->judul }}</h1>

                            <div class="article-meta-bar">
                                <div class="article-meta-list">
                                    <span>
                                        <i class="bi bi-calendar3 text-primary me-1"></i>
                                        {{ optional($artikel->created_at)->format('d M Y, H:i') }} WIB
                                    </span>
                                    @if ($readMinutes)
                                        <span>
                                            <i class="bi bi-clock text-primary me-1"></i>
                                            ~{{ $readMinutes }} mnt baca
                                        </span>
                                    @endif
                                    <span>
                                        <i class="bi bi-building text-primary me-1"></i>
                                        Walidata Provinsi Jambi
                                    </span>
                                </div>

                                <div class="share-group">
                                    <a class="share-btn share-btn-fb"
                                        href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}"
                                        target="_blank" rel="noopener noreferrer" title="Bagikan ke Facebook">
                                        <i class="bi bi-facebook"></i> Facebook
                                    </a>
                                    <a class="share-btn share-btn-tw"
                                        href="https://twitter.com/intent/tweet?text={{ urlencode($shareText) }}&url={{ urlencode($shareUrl) }}"
                                        target="_blank" rel="noopener noreferrer" title="Bagikan ke X / Twitter">
                                        <i class="bi bi-twitter-x"></i> Post
                                    </a>
                                    <a class="share-btn share-btn-wa"
                                        href="https://api.whatsapp.com/send?text={{ urlencode($shareText . ' - ' . $shareUrl) }}"
                                        target="_blank" rel="noopener noreferrer" title="Bagikan ke WhatsApp">
                                        <i class="bi bi-whatsapp"></i> WhatsApp
                                    </a>
                                    <a class="share-btn share-btn-li"
                                        href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}"
                                        target="_blank" rel="noopener noreferrer" title="Bagikan ke LinkedIn"
                                        aria-label="Bagikan ke LinkedIn">
                                        <i class="bi bi-linkedin"></i>
                                    </a>
                                    <button type="button" class="share-btn share-btn-copy" id="copyArticleLinkBtn"
                                        data-url="{{ $shareUrl }}" title="Salin tautan artikel">
                                        <i class="bi bi-link-45deg"></i> <span>Salin</span>
                                    </button>
                                </div>
                            </div>

                            @if (!empty($artikel->gambar))
                                <div class="article-cover-wrap">
                                    <img src="{{ asset('assets/artikel-thumbnail/' . $artikel->gambar) }}"
                                        alt="{{ $artikel->judul }}" fetchpriority="high" decoding="async"
                                        onerror="this.parentElement.style.display='none';">
                                </div>
                            @endif

                            <div class="article-content">
                                {!! $artikel->isi !!}
                            </div>

                            <div class="article-footer-nav">
                                <a href="{{ route('web-artikel.index') }}"
                                    class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Artikel
                                </a>
                                <span class="text-muted small">
                                    Sumber: <strong>Open Data Provinsi Jambi (JDAC)</strong>
                                </span>
                            </div>
                        </article>
                    </div>

                    <!-- Kolom Kanan: Sidebar Sticky -->
                    <aside class="col-lg-4">
                        <div class="sidebar-sticky">
                            <!-- Pencarian Artikel -->
                            <div class="sidebar-card">
                                <h2 class="sidebar-heading">Pencarian Artikel</h2>
                                <form method="get" action="{{ route('web-artikel.index') }}" id="form">
                                    <div class="sidebar-search-group">
                                        <i class="bi bi-search text-muted"></i>
                                        <input type="search" name="judul" value="{{ request('judul') }}"
                                            class="form-control" placeholder="Cari judul artikel..."
                                            aria-label="Cari judul artikel">
                                        <button type="submit" class="sidebar-search-btn">Cari</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Artikel Populer -->
                            <div class="sidebar-card">
                                <h2 class="sidebar-heading">Artikel Populer</h2>
                                <div>
                                    @forelse ($list as $item)
                                        <a href="{{ route('web-artikel.show', ['id' => $item->id, 'slug' => $item->slug]) }}"
                                            class="popular-article-item">
                                            <div class="popular-article-thumb-wrap">
                                                @if (!empty($item->gambar))
                                                    <img src="{{ asset('assets/artikel-thumbnail/' . $item->gambar) }}"
                                                        alt="{{ $item->judul }}" loading="lazy" decoding="async"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                                    <i class="bi bi-journal-text text-primary"
                                                        style="display: none; font-size: 1.35rem;" aria-hidden="true"></i>
                                                @else
                                                    <i class="bi bi-journal-text text-primary" style="font-size: 1.35rem;"
                                                        aria-hidden="true"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="popular-article-title">
                                                    {{ \Illuminate\Support\Str::limit($item->judul, 68, '...') }}
                                                </div>
                                                <span class="popular-article-date">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    {{ optional($item->created_at)->format('d M Y') }}
                                                </span>
                                            </div>
                                        </a>
                                    @empty
                                        <p class="text-muted small mb-0">Belum ada artikel populer lainnya.</p>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Laporan Cuaca -->
                            <div class="sidebar-card">
                                <h2 class="sidebar-heading">Laporan Cuaca di Jambi</h2>
                                <div class="weather-widget-box">
                                    <div id="id218ac80a3b6f5"
                                        a='{"t":"a","v":"1.2","lang":"id","locs":[1704],"ssot":"c","sics":"ds","cbkg":"#FFFFFF","cfnt":"#000000","cprb":"#1976D2","cprf":"#FFFFFF","slbr":5,"slmw":400,"sfnt":"a"}'>
                                        Sumber Data Cuaca: <a href="https://cuacalab.id/cuaca_jambi/">prakiraan cuaca</a>
                                    </div>
                                    <script async src="https://static1.cuacalab.id/widgetjs/?id=id218ac80a3b6f5"></script>
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>
    </main><!-- End #main -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const copyBtn = document.getElementById('copyArticleLinkBtn');
            if (!copyBtn) return;

            const showDone = () => {
                const label = copyBtn.querySelector('span');
                const originalText = label ? label.textContent : 'Salin';
                if (label) label.textContent = 'Tersalin!';
                copyBtn.classList.add('text-success');
                setTimeout(() => {
                    if (label) label.textContent = originalText;
                    copyBtn.classList.remove('text-success');
                }, 2000);
            };

            copyBtn.addEventListener('click', function() {
                const url = this.getAttribute('data-url') || window.location.href;
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(url).then(showDone).catch(() => fallbackCopy(url));
                } else {
                    fallbackCopy(url);
                }
            });

            function fallbackCopy(text) {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.focus();
                ta.select();
                try {
                    document.execCommand('copy');
                    showDone();
                } catch (err) {}
                document.body.removeChild(ta);
            }
        });
    </script>
@endsection
