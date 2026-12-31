@extends('website-view.layout.layout')
@section('title', $publikasi->judul)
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

        .pub-detail-wrapper {
            background:
                radial-gradient(circle at 92% 4%, rgba(26, 66, 169, 0.045) 0%, transparent 38%),
                radial-gradient(circle at 8% 18%, rgba(245, 158, 11, 0.04) 0%, transparent 32%),
                var(--jdac-bg-soft, #f6f8fc);
            padding: 32px 0 72px;
            min-height: 70vh;
        }

        /* =========================================================
               KARTU UTAMA PRODUK STATISTIK
               ========================================================= */
        .pub-card {
            position: relative;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 22px;
            padding: 32px;
            overflow: hidden;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 12px 32px -18px rgba(7, 25, 82, 0.14);
        }

        .pub-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #071952 0%, #1a42a9 62%, #f59e0b 100%);
        }

        .pub-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.25px;
            color: var(--jdac-blue, #1a42a9);
            margin-bottom: 10px;
        }

        .pub-eyebrow::before {
            content: "";
            width: 22px;
            height: 2px;
            border-radius: 2px;
            background: var(--jdac-gold, #f59e0b);
        }

        .pub-title {
            font-size: clamp(1.38rem, 2.4vw, 1.9rem);
            font-weight: 800;
            line-height: 1.3;
            letter-spacing: -0.02em;
            color: var(--jdac-navy, #071952);
            margin-bottom: 16px;
            text-wrap: balance;
        }

        /* Bar Metadata & Berbagi */
        .pub-meta-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 0;
            margin-bottom: 24px;
            border-top: 1px solid #eef2f6;
            border-bottom: 1px solid #eef2f6;
            font-size: 13px;
            color: var(--jdac-muted, #475569);
        }

        .pub-meta-list {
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

        .share-btn-copy {
            background: #f1f5f9;
            color: var(--jdac-navy, #071952);
            border-color: #cbd5e1;
        }

        /* =========================================================
               SHOWCASE SAMPUL & PANEL UNDUHAN
               ========================================================= */
        .pub-hero-panel {
            background: linear-gradient(135deg, #f8fafc 0%, #eef4ff 100%);
            border: 1px solid #dbe6ff;
            border-radius: 18px;
            padding: 22px;
            margin-bottom: 26px;
        }

        .pub-cover-frame {
            position: relative;
            width: 100%;
            max-width: 210px;
            aspect-ratio: 3 / 4;
            border-radius: 4px 10px 10px 4px;
            overflow: hidden;
            background: #e2e8f0;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow:
                -3px 4px 10px rgba(7, 25, 82, 0.12),
                8px 14px 24px -10px rgba(7, 25, 82, 0.34);
        }

        .pub-cover-frame::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 10px;
            background: linear-gradient(to right,
                    rgba(4, 16, 56, 0.26) 0%,
                    rgba(255, 255, 255, 0.22) 38%,
                    rgba(4, 16, 56, 0.08) 65%,
                    transparent 100%);
            z-index: 2;
            pointer-events: none;
        }

        .pub-cover-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
        }

        .pub-cover-fallback {
            font-size: 3rem;
            color: var(--jdac-blue, #1a42a9);
            opacity: 0.6;
        }

        .pub-download-title {
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            margin-bottom: 10px;
        }

        .pub-spec-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }

        .pub-spec-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 600;
            color: var(--jdac-navy, #071952);
            font-variant-numeric: tabular-nums;
        }

        .pub-spec-chip i {
            color: var(--jdac-gold, #f59e0b);
        }

        .pub-action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-pub-download {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 11px 22px;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 8px 18px -8px rgba(26, 66, 169, 0.5);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .btn-pub-download:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 12px 22px -8px rgba(26, 66, 169, 0.6);
        }

        .btn-pub-preview {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #ffffff;
            color: var(--jdac-navy, #071952);
            border: 1px solid #cbd5e1;
            border-radius: 50px;
            padding: 10px 18px;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.18s ease;
        }

        .btn-pub-preview:hover {
            border-color: var(--jdac-blue, #1a42a9);
            color: var(--jdac-blue, #1a42a9);
            background: #f8fafc;
        }

        .pub-note-text {
            font-size: 12.5px;
            color: #475569;
            margin-top: 14px;
            margin-bottom: 0;
            line-height: 1.55;
        }

        /* =========================================================
               DESKRIPSI & TIPOGRAFI
               ========================================================= */
        .pub-section-label {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .pub-section-label::before {
            content: "";
            width: 4px;
            height: 20px;
            border-radius: 4px;
            background: var(--jdac-gold, #f59e0b);
            display: inline-block;
        }

        .pub-description {
            font-size: 15px;
            line-height: 1.85;
            color: #1e293b;
        }

        .pub-description p {
            margin-bottom: 1.1rem;
        }

        .pub-description h2,
        .pub-description h3,
        .pub-description h4 {
            color: var(--jdac-navy, #071952);
            font-weight: 700;
            margin-top: 1.5rem;
            margin-bottom: 0.7rem;
        }

        .pub-description img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            margin: 14px 0;
        }

        .pub-description ul,
        .pub-description ol {
            padding-left: 1.4rem;
            margin-bottom: 1.1rem;
        }

        .pub-description table {
            width: 100%;
            border-collapse: collapse;
            margin: 16px 0;
            font-size: 14px;
        }

        .pub-description table th,
        .pub-description table td {
            border: 1px solid #cbd5e1;
            padding: 8px 12px;
        }

        .pub-description blockquote {
            background: var(--jdac-blue-light, #eef4ff);
            color: var(--jdac-navy, #071952);
            font-size: 15.5px;
            font-style: italic;
            border-left: 4px solid var(--jdac-blue, #1a42a9);
            border-radius: 0 12px 12px 0;
            padding: 18px 22px;
            margin: 20px 0;
            clear: both;
        }

        .pub-description blockquote p:last-child {
            margin-bottom: 0;
        }

        .pub-footer-nav {
            margin-top: 28px;
            padding-top: 18px;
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

        .other-pub-item {
            display: flex;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            align-items: flex-start;
            transition: transform 0.15s ease;
        }

        .other-pub-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .other-pub-item:hover {
            transform: translateX(3px);
        }

        .other-pub-thumb {
            width: 60px;
            height: 80px;
            border-radius: 4px 7px 7px 4px;
            overflow: hidden;
            background: #eef4ff;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 2px 4px 10px rgba(7, 25, 82, 0.14);
        }

        .other-pub-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
        }

        .other-pub-title {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.4;
            color: var(--jdac-navy, #071952);
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .other-pub-item:hover .other-pub-title {
            color: var(--jdac-blue, #1a42a9);
        }

        .other-pub-date {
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
            .pub-detail-wrapper {
                padding: 20px 0 48px;
            }

            .pub-card {
                padding: 20px 18px;
                border-radius: 16px;
            }

            .pub-hero-panel {
                padding: 18px 16px;
            }

            .pub-cover-frame {
                max-width: 180px;
                margin-bottom: 6px;
            }

            .pub-action-buttons {
                flex-direction: column;
            }

            .btn-pub-download,
            .btn-pub-preview {
                width: 100%;
            }

            .pub-description {
                font-size: 14.5px;
                line-height: 1.75;
            }
        }
    </style>

    @php
        $shareUrl = url()->current();
        $shareText = $publikasi->judul;
        $hasFile = !empty($publikasi->file);
        $fileUrl = $hasFile ? asset('assets/publikasi/' . $publikasi->file) : null;
        $fileExt = $hasFile ? strtoupper(pathinfo($publikasi->file, PATHINFO_EXTENSION)) : null;
        $isPdf = $fileExt === 'PDF';
        $fileSizeLabel = null;

        if ($hasFile) {
            $fullPath = public_path('assets/publikasi/' . $publikasi->file);
            if (is_file($fullPath)) {
                $bytes = filesize($fullPath);
                if ($bytes !== false && $bytes > 0) {
                    $fileSizeLabel =
                        $bytes >= 1048576
                            ? number_format($bytes / 1048576, 2) . ' MB'
                            : number_format($bytes / 1024, 0) . ' KB';
                }
            }
        }
    @endphp

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Produk Statistik</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('publikasi-informasi.index') }}">Produk Statistik</a></li>
                        <li>Detail</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="pub-detail-wrapper">
            <div class="container">
                <div class="row g-4 align-items-start">
                    <!-- Kolom Kiri: Detail Produk Statistik -->
                    <div class="col-lg-8">
                        <article class="pub-card">
                            <span class="pub-eyebrow">Produk Statistik Resmi</span>
                            <h1 class="pub-title">{{ $publikasi->judul }}</h1>

                            <div class="pub-meta-bar">
                                <div class="pub-meta-list">
                                    <span>
                                        <i class="bi bi-calendar3 text-primary me-1"></i>
                                        {{ optional($publikasi->created_at)->format('d M Y, H:i') }} WIB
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
                                    <button type="button" class="share-btn share-btn-copy" id="copyPubLinkBtn"
                                        data-url="{{ $shareUrl }}" title="Salin tautan publikasi">
                                        <i class="bi bi-link-45deg"></i> <span>Salin</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Panel Sampul & Tombol Unduh -->
                            <div class="pub-hero-panel">
                                <div class="row g-4 align-items-center">
                                    <div class="col-sm-4">
                                        <div class="pub-cover-frame">
                                            @if (!empty($publikasi->cover))
                                                <img src="{{ asset('assets/cover-publikasi/' . $publikasi->cover) }}"
                                                    alt="Sampul {{ $publikasi->judul }}" fetchpriority="high"
                                                    decoding="async"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                                <i class="bi bi-file-earmark-bar-graph pub-cover-fallback"
                                                    style="display: none;" aria-hidden="true"></i>
                                            @else
                                                <i class="bi bi-file-earmark-bar-graph pub-cover-fallback"
                                                    aria-hidden="true"></i>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-sm-8">
                                        <h2 class="pub-download-title">Akses Dokumen Publikasi</h2>

                                        <div class="pub-spec-chips">
                                            @if ($fileExt)
                                                <span class="pub-spec-chip">
                                                    <i class="bi bi-file-earmark-text"></i>
                                                    Format: {{ $fileExt }}
                                                </span>
                                            @endif
                                            @if ($fileSizeLabel)
                                                <span class="pub-spec-chip">
                                                    <i class="bi bi-hdd"></i>
                                                    Ukuran: {{ $fileSizeLabel }}
                                                </span>
                                            @endif
                                            @if ($publikasi->created_at)
                                                <span class="pub-spec-chip">
                                                    <i class="bi bi-clock-history"></i>
                                                    Rilis {{ $publikasi->created_at->format('Y') }}
                                                </span>
                                            @endif
                                        </div>

                                        @if ($hasFile)
                                            <div class="pub-action-buttons">
                                                <a class="btn-pub-download" href="{{ $fileUrl }}" download>
                                                    <i class="bi bi-download"></i>
                                                    Unduh Dokumen
                                                </a>
                                                @if ($isPdf)
                                                    <a class="btn-pub-preview" href="{{ $fileUrl }}" target="_blank"
                                                        rel="noopener noreferrer">
                                                        <i class="bi bi-eye"></i>
                                                        Pratinjau PDF
                                                    </a>
                                                @endif
                                            </div>
                                            <p class="pub-note-text">
                                                Dokumen publikasi statistik resmi Pemerintah Provinsi Jambi yang dapat
                                                diunduh dan dimanfaatkan secara terbuka dengan mencantumkan sumber.
                                            </p>
                                        @else
                                            <div class="alert alert-light border small mb-0">
                                                <i class="bi bi-info-circle text-primary me-1"></i>
                                                Berkas dokumen belum tersedia untuk diunduh saat ini.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Deskripsi Publikasi -->
                            <h2 class="pub-section-label">Ringkasan & Deskripsi</h2>
                            <div class="pub-description">
                                {!! $publikasi->deskripsi !!}
                            </div>

                            <div class="pub-footer-nav">
                                <a href="{{ route('publikasi-informasi.index') }}"
                                    class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Produk Statistik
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
                                <h2 class="sidebar-heading">Pencarian Publikasi</h2>
                                <form method="get" action="{{ route('publikasi-informasi.index') }}" id="form">
                                    <div class="sidebar-search-group">
                                        <i class="bi bi-search text-muted"></i>
                                        <input type="search" name="judul" value="{{ request('judul') }}"
                                            class="form-control" placeholder="Cari judul produk statistik..."
                                            aria-label="Cari judul produk statistik">
                                        <button type="submit" class="sidebar-search-btn">Cari</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Produk Statistik Lainnya -->
                            <div class="sidebar-card">
                                <h2 class="sidebar-heading">Produk Statistik Lainnya</h2>
                                <div>
                                    @forelse ($list as $item)
                                        <a href="{{ route('publikasi-informasi.show', ['id' => $item->id]) }}"
                                            class="other-pub-item">
                                            <div class="other-pub-thumb">
                                                @if (!empty($item->cover))
                                                    <img src="{{ asset('assets/cover-publikasi/' . $item->cover) }}"
                                                        alt="Sampul {{ $item->judul }}" loading="lazy" decoding="async"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                                    <i class="bi bi-file-earmark-bar-graph text-primary"
                                                        style="display: none; font-size: 1.4rem;" aria-hidden="true"></i>
                                                @else
                                                    <i class="bi bi-file-earmark-bar-graph text-primary"
                                                        style="font-size: 1.4rem;" aria-hidden="true"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="other-pub-title">
                                                    {{ \Illuminate\Support\Str::limit($item->judul, 68, '...') }}
                                                </div>
                                                <span class="other-pub-date">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    {{ optional($item->created_at)->format('d M Y') }}
                                                </span>
                                            </div>
                                        </a>
                                    @empty
                                        <p class="text-muted small mb-0">Belum ada produk statistik lainnya.</p>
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
            const copyBtn = document.getElementById('copyPubLinkBtn');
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
