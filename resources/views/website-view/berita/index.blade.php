@extends('website-view.layout.layout')
@section('title', 'Berita Provinsi Jambi')
@section('main')
    <style>
        .berita-page-wrapper {
            background-color: var(--jdac-bg-soft, #f8fafc);
            padding: 36px 0 64px;
        }

        .berita-header-card {
            background: #ffffff;
            border: 1px solid var(--jdac-border, #e2e8f0);
            border-radius: 18px;
            padding: 24px 28px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
            margin-bottom: 32px;
        }

        .berita-tag {
            display: inline-block;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.1px;
            color: var(--jdac-blue, #1a42a9);
            background: var(--jdac-blue-light, #eef4ff);
            padding: 4px 12px;
            border-radius: 50px;
            margin-bottom: 8px;
        }

        .berita-page-title {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            margin-bottom: 4px;
        }

        .berita-search-group {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 50px;
            padding: 5px 6px 5px 16px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .berita-search-group:focus-within {
            border-color: var(--jdac-blue, #1a42a9);
            box-shadow: 0 0 0 3px rgba(26, 66, 169, 0.12);
            background: #ffffff;
        }

        .berita-search-group input {
            border: none;
            background: transparent;
            box-shadow: none !important;
            font-size: 14px;
            padding: 8px 10px;
        }

        .berita-search-btn {
            background: var(--jdac-blue, #1a42a9);
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 9px 22px;
            font-size: 13.5px;
            font-weight: 700;
            white-space: nowrap;
            transition: background-color 0.2s ease;
        }

        .berita-search-btn:hover {
            background: var(--jdac-navy, #071952);
            color: #ffffff;
        }

        .berita-section-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--jdac-navy, #071952);
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .berita-section-title::before {
            content: "";
            width: 5px;
            height: 22px;
            border-radius: 4px;
            background: var(--jdac-gold, #f59e0b);
            display: inline-block;
        }

        /* Editorial Bento Grid untuk Highlight Berita */
        .highlight-bento {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 42px;
        }

        .highlight-card {
            position: relative;
            display: block;
            border-radius: 16px;
            overflow: hidden;
            background: var(--jdac-navy, #071952);
            min-height: 210px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08);
            text-decoration: none;
        }

        .highlight-card:first-child {
            grid-column: span 2;
            grid-row: span 2;
            min-height: 436px;
        }

        .highlight-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            transition: transform 0.5s ease;
            display: block;
        }

        .highlight-card:hover img {
            transform: scale(1.05);
        }

        .highlight-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top,
                    rgba(4, 16, 56, 0.94) 0%,
                    rgba(4, 16, 56, 0.55) 48%,
                    transparent 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 18px;
        }

        .highlight-card:first-child .highlight-overlay {
            padding: 26px;
        }

        .highlight-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 0.92rem;
            line-height: 1.4;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .highlight-card:first-child .highlight-title {
            font-size: 1.35rem;
            font-weight: 800;
        }

        .highlight-card:hover .highlight-title {
            color: var(--jdac-gold-bright, #fbbf24);
        }

        /* Kartu Daftar Berita */
        .news-list-card {
            background: #ffffff;
            border: 1px solid var(--jdac-border, #e2e8f0);
            border-radius: 16px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
        }

        .news-list-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.1);
            border-color: #cbd5e1;
        }

        .news-thumb-wrap {
            position: relative;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: #e2e8f0;
        }

        .news-thumb-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            transition: transform 0.4s ease;
            display: block;
        }

        .news-list-card:hover .news-thumb-wrap img {
            transform: scale(1.05);
        }

        .news-date-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(7, 25, 82, 0.9);
            color: #ffffff;
            border-radius: 10px;
            padding: 5px 9px;
            text-align: center;
            line-height: 1.15;
            backdrop-filter: blur(4px);
        }

        .news-date-badge .day {
            display: block;
            font-size: 14px;
            font-weight: 800;
            color: var(--jdac-gold-bright, #fbbf24);
        }

        .news-date-badge .month-year {
            display: block;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .news-card-body {
            padding: 16px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .news-card-title {
            font-size: 14.5px;
            font-weight: 700;
            line-height: 1.45;
            color: var(--jdac-text, #0f172a);
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .news-card-title a {
            color: inherit;
            text-decoration: none;
        }

        .news-card-title a:hover {
            color: var(--jdac-blue, #1a42a9);
        }

        .news-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
            font-size: 12px;
        }

        .news-more-link {
            font-weight: 700;
            color: var(--jdac-blue, #1a42a9);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .news-more-link:hover {
            color: var(--jdac-navy, #071952);
        }

        /* Responsive Tablet & Mobile */
        @media (max-width: 991.98px) {
            .highlight-bento {
                grid-template-columns: repeat(2, 1fr);
            }

            .highlight-card:first-child {
                grid-column: span 2;
                grid-row: span 1;
                min-height: 300px;
            }
        }

        @media (max-width: 575.98px) {
            .berita-header-card {
                padding: 18px 16px;
            }

            .berita-page-title {
                font-size: 1.35rem;
            }

            .berita-search-group {
                border-radius: 14px;
                padding: 6px 8px;
                flex-wrap: wrap;
                gap: 6px;
            }

            .berita-search-btn {
                width: 100%;
                border-radius: 10px;
            }

            .highlight-bento {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .highlight-card:first-child {
                grid-column: span 1;
                min-height: 240px;
            }

            .highlight-card {
                min-height: 190px;
            }

            .highlight-card:first-child .highlight-title {
                font-size: 1.08rem;
            }
        }
    </style>

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Berita</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li>Informasi</li>
                        <li>Berita</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="berita-page-wrapper">
            <div class="container">
                <!-- Header & Pencarian -->
                <div class="berita-header-card">
                    <div class="row g-3 align-items-center">
                        <div class="col-lg-6">
                            <span class="berita-tag">Informasi & Publikasi</span>
                            <h1 class="berita-page-title">{{ number_format($berita->total()) }} Berita Ditemukan</h1>
                            <p class="text-muted small mb-0">
                                Kabar dan informasi resmi seputar Satu Data dan pembangunan Provinsi Jambi
                            </p>
                        </div>
                        <div class="col-lg-6">
                            <form method="get" action="{{ route('web-berita.index') }}" id="form">
                                <div class="berita-search-group">
                                    <i class="bi bi-search text-muted"></i>
                                    <input type="search" class="form-control" name="judul" value="{{ request('judul') }}"
                                        placeholder="Cari judul berita..." aria-label="Cari judul berita">
                                    <button type="submit" class="berita-search-btn">Cari</button>
                                </div>
                                @if (request()->filled('judul'))
                                    <div class="mt-2 small d-flex align-items-center gap-2">
                                        <span class="text-muted">Filter aktif:</span>
                                        <span class="badge bg-warning text-dark">"{{ request('judul') }}"</span>
                                        <a href="{{ route('web-berita.index') }}"
                                            class="text-danger text-decoration-none fw-semibold">
                                            <i class="bi bi-x-circle me-1"></i>Reset Filter
                                        </a>
                                    </div>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Highlight Berita Terkini -->
                @if (!request()->filled('judul') && isset($random_berita) && $random_berita->count() > 0)
                    <h2 class="berita-section-title">Highlight Berita Terkini</h2>
                    <div class="highlight-bento">
                        @foreach ($random_berita->take(5) as $item)
                            <a href="{{ route('web-berita.show', ['id' => $item->id, 'slug' => $item->slug]) }}"
                                class="highlight-card">
                                <img src="{{ asset('assets/berita-thumbnail/' . $item->gambar) }}" alt="{{ $item->judul }}"
                                    loading="{{ $loop->first ? 'eager' : 'lazy' }}" decoding="async">
                                <div class="highlight-overlay">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="badge bg-warning text-dark fw-bold"
                                            style="font-size: 10.5px;">Berita</span>
                                        @if ($item->created_at)
                                            <span class="text-white-50" style="font-size: 11.5px;">
                                                <i
                                                    class="bi bi-calendar3 me-1"></i>{{ $item->created_at->format('d M Y') }}
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="highlight-title">
                                        {{ \Illuminate\Support\Str::limit($item->judul, 95, '...') }}</h3>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

                <!-- Daftar Berita Provinsi Jambi -->
                <h2 class="berita-section-title">Daftar Berita Provinsi Jambi</h2>
                <div class="row g-4">
                    @forelse ($berita as $item)
                        <div class="col-12 col-sm-6 col-lg-3 d-flex">
                            <article class="news-list-card w-100">
                                <div class="news-thumb-wrap">
                                    <a href="{{ route('web-berita.show', ['id' => $item->id, 'slug' => $item->slug]) }}">
                                        <img src="{{ asset('assets/berita-thumbnail/' . $item->gambar) }}"
                                            alt="{{ $item->judul }}" loading="lazy" decoding="async">
                                    </a>
                                    @if ($item->created_at)
                                        <div class="news-date-badge">
                                            <span class="day">{{ $item->created_at->format('d') }}</span>
                                            <span class="month-year">{{ $item->created_at->format('M Y') }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="news-card-body">
                                    <h3 class="news-card-title">
                                        <a
                                            href="{{ route('web-berita.show', ['id' => $item->id, 'slug' => $item->slug]) }}">
                                            {{ \Illuminate\Support\Str::limit($item->judul, 85, '...') }}
                                        </a>
                                    </h3>

                                    <div class="news-card-footer">
                                        <span class="text-muted">
                                            <i
                                                class="bi bi-clock me-1"></i>{{ optional($item->created_at)->format('d M Y') }}
                                        </span>
                                        <a href="{{ route('web-berita.show', ['id' => $item->id, 'slug' => $item->slug]) }}"
                                            class="news-more-link">
                                            Baca <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="bg-white border rounded-4 p-5 text-center">
                                <i class="bi bi-newspaper text-muted" style="font-size: 2.5rem;"></i>
                                <h5 class="fw-bold mt-3 mb-1">Berita tidak ditemukan</h5>
                                <p class="text-muted small mb-3">Coba gunakan kata kunci pencarian yang lain atau reset
                                    filter.</p>
                                <a href="{{ route('web-berita.index') }}" class="btn btn-primary btn-sm rounded-pill px-4"
                                    style="background-color: #1a42a9;">
                                    Tampilkan Semua Berita
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="mt-4 d-flex justify-content-center">
                    {{ $berita->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </section>
    </main><!-- End #main -->
@endsection
