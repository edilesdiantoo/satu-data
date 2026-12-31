@extends('website-view.layout.layout')
@section('title', ($indicatorMeta['uraian_indikator'] ?? $kode) . ' - Walidata')
@section('main')
    <style>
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

        .ewd-page-wrapper {
            background:
                radial-gradient(circle at 92% 4%, rgba(26, 66, 169, 0.045) 0%, transparent 38%),
                radial-gradient(circle at 8% 18%, rgba(245, 158, 11, 0.04) 0%, transparent 32%),
                var(--jdac-bg-soft, #f6f8fc);
            padding: 32px 0 72px;
            min-height: 70vh;
        }

        /* Masthead Detail */
        .ewd-masthead {
            position: relative;
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            border-radius: 22px;
            padding: 30px 32px;
            margin-bottom: 24px;
            color: #ffffff;
            overflow: hidden;
            box-shadow: 0 16px 36px -18px rgba(7, 25, 82, 0.45);
        }

        .ewd-masthead::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 260px;
            height: 100%;
            background-image: radial-gradient(rgba(255, 255, 255, 0.14) 1px, transparent 1px);
            background-size: 18px 18px;
            mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.7), transparent);
            -webkit-mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.7), transparent);
            pointer-events: none;
        }

        .ewd-masthead-inner {
            position: relative;
            z-index: 1;
        }

        .ewd-code-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11.5px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 50px;
            background: rgba(251, 191, 36, 0.18);
            border: 1px solid rgba(251, 191, 36, 0.45);
            color: #fbbf24;
        }

        .ewd-source-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }

        .ewd-title {
            font-size: clamp(1.35rem, 2.3vw, 1.85rem);
            font-weight: 800;
            line-height: 1.32;
            color: #ffffff;
            margin: 12px 0 14px;
        }

        .ewd-opd-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px 22px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.88);
        }

        /* Section Accordion Cards (Deskripsi & Metadata) */
        .ewd-section-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 18px;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.03),
                0 10px 26px -18px rgba(7, 25, 82, 0.14);
        }

        .ewd-section-toggle {
            width: 100%;
            background: #f8fafc;
            border: none;
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13.5px;
            font-weight: 800;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: var(--jdac-blue, #1a42a9);
            cursor: pointer;
        }

        .ewd-section-toggle i.bi-chevron-up {
            transition: transform 0.2s ease;
        }

        .ewd-section-toggle.collapsed i.bi-chevron-up {
            transform: rotate(180deg);
        }

        .ewd-section-body {
            padding: 20px 24px;
        }

        /* Metadata Grid 2 Kolom */
        .ewd-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px 28px;
        }

        .ewd-meta-item {
            display: grid;
            grid-template-columns: 185px 1fr;
            gap: 10px;
            align-items: center;
            padding: 6px 0;
        }

        .ewd-meta-label {
            background: #eef4ff;
            color: var(--jdac-blue, #1a42a9);
            font-size: 12.5px;
            font-weight: 700;
            padding: 7px 12px;
            border-radius: 8px;
        }

        .ewd-meta-value {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--jdac-navy, #071952);
            word-break: break-word;
        }

        /* Filter Bar Rentang Tahun + Unduh Data */
        .ewd-filter-bar {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 16px;
            padding: 14px 18px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 4px 14px -10px rgba(7, 25, 82, 0.12);
        }

        .ewd-filter-form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            flex: 1;
        }

        .ewd-year-select {
            min-width: 120px;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--jdac-navy, #071952);
            border-radius: 10px;
            border-color: #cbd5e1;
            background-color: #f8fafc;
        }

        .btn-ewd-filter {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 8px 20px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-transform: none !important;
        }

        .btn-ewd-filter:hover {
            color: #ffffff;
            opacity: 0.93;
        }

        .btn-ewd-download {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            text-transform: none !important;
        }

        .btn-ewd-download:hover {
            color: #ffffff;
            opacity: 0.93;
        }

        /* Tabs & Tabel Lintas Tahun */
        .ewd-nav-pills .nav-link {
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            text-transform: none !important;
        }

        .ewd-nav-pills .nav-link.active {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
            color: #ffffff;
        }

        .ewd-table-wrap {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow-x: auto;
        }

        .ewd-table {
            margin: 0;
            width: 100%;
        }

        .ewd-table thead {
            background: linear-gradient(135deg, #071952 0%, #1a42a9 100%);
        }

        .ewd-table thead th {
            background: transparent !important;
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 700;
            padding: 12px 16px;
            border: none;
            white-space: nowrap;
        }

        .ewd-table tbody td {
            padding: 12px 16px;
            font-size: 13.5px;
            color: #1e293b;
            border-color: #eef2f6;
            vertical-align: middle;
            font-variant-numeric: tabular-nums;
        }

        .ewd-table tbody tr:hover td {
            background: #eef4ff;
        }

        .ewd-tag-chip {
            display: inline-flex;
            align-items: center;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 50px;
            background: #fef3c7;
            color: #92400e;
        }

        @media (max-width: 991.98px) {
            .ewd-meta-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 767.98px) {
            .ewd-page-wrapper {
                padding: 20px 0 48px;
            }

            .ewd-masthead {
                padding: 22px 18px;
                border-radius: 18px;
            }

            .ewd-section-body {
                padding: 16px;
            }

            .ewd-meta-item {
                grid-template-columns: 1fr;
                gap: 4px;
            }
        }
    </style>

    @php
        $uraian = $indicatorMeta['uraian_indikator'] ?? ($refInfo['definisi_operasional'] ?: $kode);
        $deskripsi = !empty($refInfo['definisi_operasional']) ? $refInfo['definisi_operasional'] : $uraian;
        $produsen = $indicatorMeta['produsendata'] ?? 'Perangkat Daerah Provinsi Jambi';
        $satuan = $indicatorMeta['satuan'] ?? '-';
        $bidang = $indicatorMeta['uraibidang'] ?? ($refInfo['bidangurusan'] ?? '-');
        $verifikator = $indicatorMeta['verifikator_walidata'] ?? '-';
        $tglUpdateRaw = $indicatorMeta['tanggal_verifikasi_walidata'] ?? null;
        $tglUpdate = $tglUpdateRaw ? \Carbon\Carbon::parse($tglUpdateRaw)->translatedFormat('d F Y') : '-';
        $tags = $refInfo['tag'] ?? [];
        $subkegiatan = $refInfo['mendukung_subkegiatan'] ?? [];

        // Data untuk grafik Chart.js
        $chartLabels = collect($series)->pluck('tahun')->values();
        $chartValues = collect($series)->map(fn($r) => is_numeric($r['data']) ? (float) $r['data'] : null)->values();
    @endphp

    <main id="main">
        <!-- Breadcrumbs -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h2>Detail Walidata</h2>
                    <ol>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('web-ewalidata.index') }}">Walidata</a></li>
                        <li>{{ $kode }}</li>
                    </ol>
                </div>
            </div>
        </section>

        <section class="ewd-page-wrapper">
            <div class="container">
                <!-- 1. Masthead Header -->
                <div class="ewd-masthead">
                    <div class="ewd-masthead-inner">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="ewd-code-pill">
                                    <i class="bi bi-hash"></i> {{ $kode }}
                                </span>
                                <span class="ewd-source-pill">
                                    <i class="bi bi-shield-check text-warning"></i> API e-Walidata SIPD Kemendagri
                                </span>
                            </div>
                            <a href="{{ route('web-ewalidata.index') }}"
                                class="btn btn-sm btn-outline-light rounded-pill px-3 fw-semibold">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                            </a>
                        </div>

                        <h1 class="ewd-title">{{ $uraian }}</h1>

                        <div class="ewd-opd-row">
                            <span>
                                <i class="bi bi-buildings text-warning me-1"></i>
                                <strong>{{ $produsen }}</strong>
                            </span>
                            <span>
                                <i class="bi bi-clock-history text-warning me-1"></i>
                                Sinkronisasi / Verifikasi: {{ $tglUpdate }}
                            </span>
                            <span>
                                <i class="bi bi-rulers text-warning me-1"></i>
                                Satuan: {{ $satuan }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- 2. Kartu Deskripsi / Definisi Operasional -->
                <div class="ewd-section-card">
                    <button class="ewd-section-toggle" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseDeskripsi" aria-expanded="true" aria-controls="collapseDeskripsi">
                        <span><i class="bi bi-file-text me-2"></i>Deskripsi & Definisi Operasional</span>
                        <i class="bi bi-chevron-up"></i>
                    </button>
                    <div class="collapse show" id="collapseDeskripsi">
                        <div class="ewd-section-body">
                            <p class="mb-0 text-secondary" style="line-height: 1.75; font-size: 14.5px;">
                                {{ $deskripsi }}
                            </p>

                            @if (!empty($tags))
                                <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
                                    @foreach ($tags as $tag)
                                        <span class="ewd-tag-chip">#{{ $tag }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 3. Kartu Metadata 2 Kolom -->
                <div class="ewd-section-card">
                    <button class="ewd-section-toggle" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseMetadata" aria-expanded="true" aria-controls="collapseMetadata">
                        <span><i class="bi bi-clipboard-data me-2"></i>Metadata Indikator</span>
                        <i class="bi bi-chevron-up"></i>
                    </button>
                    <div class="collapse show" id="collapseMetadata">
                        <div class="ewd-section-body">
                            <div class="ewd-meta-grid">
                                <div class="ewd-meta-item">
                                    <div class="ewd-meta-label">Data Diperbarui</div>
                                    <div class="ewd-meta-value">{{ $tglUpdate }}</div>
                                </div>
                                <div class="ewd-meta-item">
                                    <div class="ewd-meta-label">Produsen Data</div>
                                    <div class="ewd-meta-value">{{ $produsen }}</div>
                                </div>
                                <div class="ewd-meta-item">
                                    <div class="ewd-meta-label">Kode Indikator SSD</div>
                                    <div class="ewd-meta-value"><code>{{ $kode }}</code></div>
                                </div>
                                <div class="ewd-meta-item">
                                    <div class="ewd-meta-label">Sumber Penarikan Data</div>
                                    <div class="ewd-meta-value">API e-Walidata SIPD Kemendagri</div>
                                </div>
                                <div class="ewd-meta-item">
                                    <div class="ewd-meta-label">Satuan Data</div>
                                    <div class="ewd-meta-value">{{ $satuan }}</div>
                                </div>
                                <div class="ewd-meta-item">
                                    <div class="ewd-meta-label">Urusan / Bidang</div>
                                    <div class="ewd-meta-value">{{ $bidang }}</div>
                                </div>
                                <div class="ewd-meta-item">
                                    <div class="ewd-meta-label">Frekuensi Data</div>
                                    <div class="ewd-meta-value">Tahunan</div>
                                </div>
                                <div class="ewd-meta-item">
                                    <div class="ewd-meta-label">Verifikator Walidata</div>
                                    <div class="ewd-meta-value">{{ $verifikator }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Filter Rentang Tahun & Tombol Unduh Data -->
                <div class="ewd-filter-bar">
                    <form method="get" action="{{ route('web-ewalidata.show', $kode) }}" class="ewd-filter-form">
                        <div class="d-flex align-items-center gap-2">
                            <label for="tahun_awal" class="small fw-bold text-muted mb-0">Dari Tahun</label>
                            <select name="tahun_awal" id="tahun_awal" class="form-select form-select-sm ewd-year-select">
                                @foreach ($availableYears as $yr)
                                    <option value="{{ $yr }}"
                                        {{ (int) $tahunAwal === (int) $yr ? 'selected' : '' }}>
                                        {{ $yr }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <label for="tahun_akhir" class="small fw-bold text-muted mb-0">Sampai Tahun</label>
                            <select name="tahun_akhir" id="tahun_akhir" class="form-select form-select-sm ewd-year-select">
                                @foreach ($availableYears as $yr)
                                    <option value="{{ $yr }}"
                                        {{ (int) $tahunAkhir === (int) $yr ? 'selected' : '' }}>
                                        {{ $yr }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn-ewd-filter">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                    </form>

                    <a href="{{ route('web-ewalidata.export-detail', ['kode' => $kode, 'tahun_awal' => $tahunAwal, 'tahun_akhir' => $tahunAkhir]) }}"
                        class="btn-ewd-download">
                        <i class="bi bi-download"></i> Unduh Data (CSV)
                    </a>
                </div>

                <!-- 5. Workspace Data: Tab Tabel, Grafik Tren & Subkegiatan Pendukung -->
                <div class="ewd-section-card mb-0">
                    <div class="bg-light border-bottom px-4 py-3">
                        <ul class="nav nav-pills ewd-nav-pills gap-2" id="ewdTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#pane-tabel"
                                    type="button" role="tab">
                                    <i class="bi bi-table me-1"></i> Tabel Data ({{ $tahunAwal }}–{{ $tahunAkhir }})
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pane-grafik"
                                    type="button" role="tab">
                                    <i class="bi bi-bar-chart-line me-1"></i> Grafik Tren
                                </button>
                            </li>
                            @if (!empty($subkegiatan))
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pane-subkegiatan"
                                        type="button" role="tab">
                                        <i class="bi bi-diagram-3 me-1"></i> Subkegiatan Pendukung
                                        ({{ count($subkegiatan) }})
                                    </button>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <div class="ewd-section-body">
                        <div class="tab-content">
                            <!-- Tab 1: Tabel Data -->
                            <div class="tab-pane fade show active" id="pane-tabel" role="tabpanel">
                                <div class="ewd-table-wrap">
                                    <table class="table table-striped table-hover ewd-table">
                                        <thead>
                                            <tr>
                                                <th style="width: 110px;">Tahun</th>
                                                <th class="text-end">Nilai Capaian</th>
                                                <th>Satuan</th>
                                                <th>Status Verifikasi</th>
                                                <th>Tanggal Verifikasi Walidata</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($series as $row)
                                                @php
                                                    $val = $row['data'];
                                                    $valDisplay =
                                                        $val !== null && $val !== '' && is_numeric($val)
                                                            ? number_format(
                                                                (float) $val,
                                                                fmod((float) $val, 1) !== 0.0 ? 2 : 0,
                                                                ',',
                                                                '.',
                                                            )
                                                            : ($val ?:
                                                            '-');
                                                    $verifDate = !empty($row['tanggal_verifikasi_walidata'])
                                                        ? \Carbon\Carbon::parse(
                                                            $row['tanggal_verifikasi_walidata'],
                                                        )->translatedFormat('d M Y')
                                                        : '-';
                                                @endphp
                                                <tr>
                                                    <td class="fw-bold">{{ $row['tahun'] }}</td>
                                                    <td class="text-end fw-bold" style="color: #071952;">
                                                        {{ $valDisplay }}</td>
                                                    <td>{{ $row['satuan'] }}</td>
                                                    <td>
                                                        @if ($row['tersedia'] && !empty($row['tanggal_verifikasi_walidata']))
                                                            <span
                                                                class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1">
                                                                <i class="bi bi-patch-check-fill me-1"></i>Final Walidata
                                                            </span>
                                                        @elseif ($row['tersedia'])
                                                            <span
                                                                class="badge bg-warning bg-opacity-25 text-dark rounded-pill px-3 py-1">
                                                                Tersedia
                                                            </span>
                                                        @else
                                                            <span
                                                                class="badge bg-light text-muted border rounded-pill px-3 py-1">
                                                                Belum ada data
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $verifDate }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Tab 2: Grafik Tren -->
                            <div class="tab-pane fade" id="pane-grafik" role="tabpanel">
                                <div style="position: relative; height: 360px; width: 100%;">
                                    <canvas id="ewalidataTrendChart"></canvas>
                                </div>
                            </div>

                            <!-- Tab 3: Subkegiatan Pendukung (dari get_ref_dssd) -->
                            @if (!empty($subkegiatan))
                                <div class="tab-pane fade" id="pane-subkegiatan" role="tabpanel">
                                    <div class="ewd-table-wrap">
                                        <table class="table table-striped table-hover ewd-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 60px;">No</th>
                                                    <th style="width: 180px;">Kode Subkegiatan</th>
                                                    <th>Uraian Subkegiatan Pendukung</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($subkegiatan as $sub)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td><code>{{ $sub['kode'] }}</code></td>
                                                        <td>{{ $sub['uraian'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Chart.js untuk Grafik Tren Lintas Tahun -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('ewalidataTrendChart');
            if (!canvas || typeof Chart === 'undefined') return;

            const labels = @json($chartLabels);
            const values = @json($chartValues);
            const satuan = @json($satuan);

            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Nilai Capaian (' + satuan + ')',
                        data: values,
                        backgroundColor: 'rgba(26, 66, 169, 0.85)',
                        borderColor: '#071952',
                        borderWidth: 1,
                        borderRadius: 8,
                        maxBarThickness: 56
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    const val = ctx.parsed.y;
                                    return val !== null ?
                                        `${val.toLocaleString('id-ID')} ${satuan}` :
                                        'Data tidak tersedia';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#eef2f6'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
