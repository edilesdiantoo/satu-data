@extends('website-view.layout.layout')
@section('title', $berita->judul)
@section('main')
    <style>
        .berita-detail-wrapper {
            background-color: var(--jdac-bg-soft, #f8fafc);
            padding: 36px 0 64px;
        }

        /* Kartu Artikel Utama */
        .article-card {
            background: #ffffff;
            border: 1px solid var(--jdac-border, #e2e8f0);
            border-radius: 18px;
            padding: 32px;
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.04);
        }

        .article-category-tag {
            display: inline-block;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--jdac-blue, #1a42a9);
            background: var(--jdac-blue-light, #eef4ff);
            padding: 4px 12px;
            border-radius: 50px;
            margin-bottom: 12px;
        }

        .article-title {
            font-size: clamp(1.4rem, 2.5vw, 1.95rem);
            font-weight: 800;
            line-height: 1.32;
            color: var(--jdac-navy, #071952);
            margin-bottom: 16px;
        }

        .article-meta-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 0;
            margin-bottom: 22px;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
            color: var(--jdac-muted, #475569);
        }

        .share-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .share-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 50px;
            text-decoration: none;
            border: 1px solid transparent;
            transition: transform 0.2s ease, opacity 0.2s ease, background-color 0.2s ease;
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

        .share-btn-copy {
            background: #f1f5f9;
            color: var(--jdac-navy, #071952);
            border-color: #cbd5e1;
        }

        /* Gambar Utama Berita */
        .article-cover-wrap {
            width: 100%;
            border-radius: 14px;
            overflow: hidden;
            background: #e2e8f0;
            margin-bottom: 26px;
            aspect-ratio: 16 / 9;
        }

        .article-cover-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            display: block;
        }

        /* Tipografi Isi Berita */
        .article-content {
            font-size: 15.5px;
            line-height: 1.85;
            color: #1e293b;
        }

        .article-content p {
            margin-bottom: 1.15rem;
        }

        .article-content h2,
        .article-content h3,
        .article-content h4 {
            color: var(--jdac-navy, #071952);
            font-weight: 700;
            margin-top: 1.6rem;
            margin-bottom: 0.75rem;
        }

        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            margin: 14px 0;
        }

        .article-content ul,
        .article-content ol {
            padding-left: 1.4rem;
            margin-bottom: 1.15rem;
        }

        .article-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 18px 0;
            font-size: 14px;
        }

        .article-content table th,
        .article-content table td {
            border: 1px solid #cbd5e1;
            padding: 8px 12px;
        }

        .article-content blockquote {
            background: var(--jdac-blue-light, #eef4ff);
            color: var(--jdac-navy, #071952);
            font-size: 16px;
            font-style: italic;
            border-left: 4px solid var(--jdac-blue, #1a42a9);
            border-radius: 0 12px 12px 0;
            padding: 20px 22px;
            margin: 22px 0;
            clear: both;
        }

        .article-content blockquote p:last-child {
            margin-bottom: 0;
        }

        .article-footer-nav {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        /* Sidebar Kanan */
        .sidebar-sticky {
            position: sticky;
            top: 96px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .sidebar-card {
            background: #ffffff;
            border: 1px solid var(--jdac-border, #e2e8f0);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .sidebar-heading {
            font-size: 1rem;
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
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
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
            background: var(--jdac-blue, #1a42a9);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 7px 16px;
            font-size: 12.5px;
            font-weight: 700;
            white-space: nowrap;
        }

        .sidebar-search-btn:hover {
            background: var(--jdac-navy, #071952);
        }

        .latest-news-item {
            display: flex;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            align-items: flex-start;
            transition: transform 0.15s ease;
        }

        .latest-news-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .latest-news-item:hover {
            transform: translateX(3px);
        }

        .latest-news-thumb {
            width: 84px;
            height: 62px;
            border-radius: 10px;
            object-fit: cover;
            object-position: center 20%;
            flex-shrink: 0;
            background: #e2e8f0;
        }

        .latest-news-title {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.4;
            color: var(--jdac-text, #0f172a);
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .latest-news-item:hover .latest-news-title {
            color: var(--jdac-blue, #1a42a9);
        }

        .latest-news-date {
            font-size: 11px;
            color: var(--jdac-muted, #475569);
        }

        .weather-widget-box {
            overflow: hidden;
            border-radius: 12px;
            text-align: center;
        }

        /* Responsive Mobile */
        @media (max-width: 767.98px) {
            .berita-detail-wrapper {
                padding: 20px 0 44px;
            }

            .article-card {
                padding: 20px 18px;
                border-radius: 14px;
            }

            .article-content {
                font-size: 14.5px;
                line-height: 1.75;
            }

            .sidebar-sticky {
                position: static;
            }
        }

        /* Rampingkan bar breadcrumbs agar tidak terlalu tinggi */
        .breadcrumbs {
            padding: 16px 0 !important;
            min-height: auto !important;
        }

        .breadcrumbs h2 {
            margin-bottom: 0 !important;
        }

        .breadcrumbs ol {
            margin-bottom: 0 !important;
        }

        /* Sejajarkan tepi atas kartu berita kiri & sidebar kanan */
        .berita-detail-wrapper .row {
            align-items: flex-start;
        }

        .berita-detail-wrapper .col-lg-8,
        .berita-detail-wrapper aside.col-lg-4,
        .sidebar-sticky {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }
    </style>

    @php
        $shareUrl = url()->current();
        $shareText = $berita->judul;
    @endphp

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Berita</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('web-berita.index') }}">Berita</a></li>
                        <li>Detail</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="berita-detail-wrapper">
            <div class="container">
                <div class="row g-4">
                    <!-- Kolom Kiri: Konten Berita -->
                    <div class="col-lg-8">
                        <article class="article-card">
                            <span class="article-category-tag">Berita Resmi</span>
                            <h1 class="article-title">{{ $berita->judul }}</h1>

                            <div class="article-meta-bar">
                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <span>
                                        <i class="bi bi-calendar3 text-primary me-1"></i>
                                        {{ optional($berita->created_at)->format('d M Y, H:i') }} WIB
                                    </span>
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
                                    <button type="button" class="share-btn share-btn-copy" id="copyArticleLinkBtn"
                                        data-url="{{ $shareUrl }}" title="Salin tautan berita">
                                        <i class="bi bi-link-45deg"></i> <span>Salin</span>
                                    </button>
                                </div>
                            </div>

                            <div class="article-cover-wrap">
                                <img src="{{ asset('assets/berita-thumbnail/' . $berita->gambar) }}"
                                    alt="{{ $berita->judul }}" fetchpriority="high" decoding="async">
                            </div>

                            <div class="article-content">
                                {!! $berita->isi !!}
                            </div>

                            <div class="article-footer-nav">
                                <a href="{{ route('web-berita.index') }}"
                                    class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Berita
                                </a>
                                <span class="text-muted small">
                                    Sumber: <strong>Open Data Provinsi Jambi (JDAC)</strong>
                                </span>
                            </div>
                        </article>
                    </div>

                    <!-- Kolom Kanan: Sidebar -->
                    <aside class="col-lg-4">
                        <div class="sidebar-sticky">
                            <!-- Pencarian -->
                            <div class="sidebar-card">
                                <h2 class="sidebar-heading">Pencarian Berita</h2>
                                <form method="get" action="{{ route('web-berita.index') }}" id="form">
                                    <div class="sidebar-search-group">
                                        <i class="bi bi-search text-muted"></i>
                                        <input type="search" name="judul" value="{{ request('judul') }}"
                                            class="form-control" placeholder="Cari judul berita..."
                                            aria-label="Cari judul berita">
                                        <button type="submit" class="sidebar-search-btn">Cari</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Berita Terbaru -->
                            <div class="sidebar-card">
                                <h2 class="sidebar-heading">Berita Terbaru</h2>
                                <div>
                                    @foreach ($list as $item)
                                        <a href="{{ route('web-berita.show', ['id' => $item->id, 'slug' => $item->slug]) }}"
                                            class="latest-news-item">
                                            <img src="{{ asset('assets/berita-thumbnail/' . $item->gambar) }}"
                                                class="latest-news-thumb" alt="{{ $item->judul }}" loading="lazy"
                                                decoding="async">
                                            <div>
                                                <div class="latest-news-title">
                                                    {{ \Illuminate\Support\Str::limit($item->judul, 65, '...') }}
                                                </div>
                                                <span class="latest-news-date">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    {{ optional($item->created_at)->format('d M Y') }}
                                                </span>
                                            </div>
                                        </a>
                                    @endforeach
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

            copyBtn.addEventListener('click', function() {
                const url = this.getAttribute('data-url');
                const label = this.querySelector('span');
                const originalText = label ? label.textContent : 'Salin';

                navigator.clipboard.writeText(url).then(() => {
                    if (label) label.textContent = 'Tersalin!';
                    this.classList.add('text-success');
                    setTimeout(() => {
                        if (label) label.textContent = originalText;
                        this.classList.remove('text-success');
                    }, 2000);
                }).catch(() => {});
            });
        });
    </script>
@endsection
