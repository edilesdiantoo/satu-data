@extends('website-view.layout.layout')
@section('title', ($agenda->judul_rilis ?? $datasets->judul) . ' - Rilis Dataset')
@section('main')

    <div class="njs-sticky-side body-append image_button_cover placement-right now-show">
        <a href="#" target="blank_" rel="noopener noreferrer" data-bs-toggle="modal"
            data-bs-target="#feedback_modal">Feedback <i class="bi bi-envelope-paper-fill"></i>
        </a>
    </div>

    <main id="main">
        @php
            $text = \Illuminate\Support\Str::slug($datasets->judul);
        @endphp

        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Rilis Dataset</h2>
                    <ol>
                        <li><a href="/">Home</a></li>
                        <li><a href="{{ url('/publikasi/agenda') }}">Rencana Terbit</a></li>
                        <li>{{ $datasets->nama_opd }}</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="inner-page pt-4">
            <div class="container">
                @if (\Session::has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {!! \Session::get('success') !!}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @elseif(\Session::has('danger'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {!! \Session::get('danger') !!}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Banner Status Rilis Resmi --}}
                <div class="alert border-0 shadow-sm mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2"
                    style="background: linear-gradient(135deg, #eef4ff 0%, #f8faff 100%); border-left: 4px solid #1a42a9 !important;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success px-3 py-2">
                            <i class="bi bi-check-circle-fill me-1"></i> RILIS TERVERIFIKASI
                        </span>
                        <span class="small text-dark">
                            <strong>Jadwal Rilis:</strong>
                            {{ $agenda->tanggal ?? '' }} {{ $agenda->bulan ?? '' }} {{ $agenda->tahun ?? '' }}
                        </span>
                    </div>
                    <small class="text-muted">
                        Walidata: Dinas Komunikasi dan Informatika Provinsi Jambi
                    </small>
                </div>

                <div class="col-md-12">
                    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-4 text-center border-end-md">
                                    <div class="mt-2">
                                        @if ($opd->gambar ?? null)
                                            <img src="{{ asset('assets/opd/' . $opd->gambar) }}" class="img-thumbnail"
                                                alt="logo" style="max-width: 240px; border: 0;">
                                        @else
                                            <img src="{{ asset('assets/opd/default.jpg') }}" class="img-thumbnail"
                                                alt="logo" style="max-width: 240px;">
                                        @endif
                                        <div class="mt-2">
                                            <a href="{{ route('organisasi.informasi') }}?judul={{ $datasets->nama_opd }}"
                                                class="text-uppercase fw-bolder text-dark text-decoration-none">
                                                {{ $datasets->nama_opd }}
                                            </a>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-center gap-3 my-3 text-muted small">
                                        <span>
                                            <i class='bx bx-calendar text-primary'></i>
                                            {{ optional($datasets->created_at)->format('d M Y') ?? '-' }}
                                        </span>
                                        <span>
                                            <i class="bx bx-download text-success"></i>
                                            {{ $datasets->jumlah_unduhan }} Unduh
                                        </span>
                                        <span>
                                            <i class="bx bx-show text-warning"></i>
                                            {{ $viewer }} Lihat
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-center flex-wrap gap-2">
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-success btn-sm dropdown-toggle px-3"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-download me-1"></i> Unduh Datasets
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('web-agenda.download', [$agenda->id, Str::slug($agenda->judul_rilis)]) }}">
                                                        <i class="bi bi-file-earmark-excel text-success me-1"></i> Excel
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('web-agenda.downloadCsv', [$agenda->id, Str::slug($agenda->judul_rilis)]) }}">
                                                        <i class="bi bi-filetype-csv text-primary me-1"></i> CSV
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>

                                        <button type="button" class="btn btn-outline-secondary btn-sm px-3"
                                            data-bs-toggle="modal" data-bs-target="#share_modal">
                                            <i class="bi bi-share me-1"></i> Bagikan
                                        </button>
                                    </div>
                                </div>

                                <div class="col-md-8 mt-4 mt-md-0 ps-md-4">
                                    @if (!empty($agenda->judul_rilis) && $agenda->judul_rilis !== $datasets->judul)
                                        <span class="badge bg-primary bg-opacity-10 text-primary mb-2">
                                            Agenda: {{ $agenda->judul_rilis }}
                                        </span>
                                    @endif

                                    <h3 class="fw-bold mb-3" style="color: #1b3687;">{{ $datasets->judul }}</h3>

                                    <div class="text-secondary mb-3" style="line-height: 1.7;">
                                        {!! $datasets->deskripsi !!}
                                    </div>

                                    <p class="small text-muted fst-italic mb-3">
                                        (Sumber: {{ $datasets->nama_opd }}, {{ $datasets->tahun_datasets }})
                                    </p>

                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach ($tags as $tag)
                                            @if (trim($tag) !== '')
                                                <span class="badge rounded-pill text-bg-light border text-secondary">
                                                    #{{ trim($tag) }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-md-12 mt-4">
                                    <nav>
                                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                            <button
                                                class="nav-link fw-bolder @if (!app('request')->input('grafik') && !app('request')->input('peta')) active @endif"
                                                id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home"
                                                type="button" role="tab" aria-controls="nav-home" aria-selected="true">
                                                <i class="bi bi-table me-1"></i> Tabel
                                            </button>
                                            <button class="nav-link fw-bolder" id="nav-profile-tab" data-bs-toggle="tab"
                                                data-bs-target="#nav-profile" type="button" role="tab"
                                                aria-controls="nav-profile" aria-selected="false">
                                                <i class="bi bi-clipboard-check me-1"></i> Metadata
                                            </button>
                                            <button
                                                class="nav-link fw-bolder @if (app('request')->input('grafik')) active @endif"
                                                id="nav-grafik-tab" data-bs-toggle="tab" data-bs-target="#nav-grafik"
                                                type="button" role="tab" aria-controls="nav-grafik"
                                                aria-selected="false">
                                                <i class="bi bi-clipboard-data me-1"></i> Grafik
                                            </button>
                                            <button
                                                class="nav-link fw-bolder @if (app('request')->input('peta')) active @endif"
                                                id="nav-peta-tab" data-bs-toggle="tab" data-bs-target="#nav-peta"
                                                type="button" role="tab" aria-controls="nav-peta"
                                                aria-selected="false">
                                                <i class="bi bi-map me-1"></i> Peta
                                            </button>
                                        </div>
                                    </nav>

                                    <style>
                                        html .njs-sticky-side.image_button_cover.placement-right {
                                            right: 0;
                                        }

                                        html .njs-sticky-side.image_button_cover {
                                            position: fixed;
                                            top: 50%;
                                            box-shadow: none;
                                            z-index: 99999;
                                            transition: transform .3s cubic-bezier(0, 0, 0, 1);
                                        }

                                        html .njs-sticky-side.image_button_cover.placement-right.now-show a {
                                            transform: translate3d(4px, 0, 0) rotate(-90deg);
                                        }

                                        html .njs-sticky-side.image_button_cover.placement-right a {
                                            border-radius: 3px 3px 0 0;
                                            transform: translate3d(200%, 0, 0) rotate(-90deg);
                                            transform-origin: 100% 100%;
                                        }

                                        html .njs-sticky-side.image_button_cover a {
                                            padding: 6px 15px 12px;
                                            font-size: 18px;
                                            display: inline-block;
                                            position: relative;
                                            transition: transform .3s;
                                            background-color: #FF7602;
                                            color: white;
                                            font-weight: 100;
                                            top: -106.5px;
                                            box-shadow: 10px 10px rgb(75, 78, 79);
                                            font-family: 'Arial';
                                        }

                                        html .njs-sticky-side.image_button_cover a:hover {
                                            background-color: white;
                                            color: black;
                                            border: 2px solid #acacac;
                                        }
                                    </style>

                                    <div class="tab-content" id="nav-tabContent">
                                        <!-- TAB TABEL -->
                                        <div class="tab-pane fade @if (!app('request')->input('grafik') && !app('request')->input('peta')) show active @endif"
                                            id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab"
                                            tabindex="0">
                                            <div class="table-responsive mt-3">
                                                <table class="table table-striped table-bordered" id="table-5">
                                                    <thead class="text-white text-lowercase"
                                                        style="background-color: #1a42a9; font-size:14px">
                                                        <tr>
                                                            <th>No</th>
                                                            @foreach ($table as $column)
                                                                @if ($column == 'id')
                                                                    @continue
                                                                @endif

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

                                        <!-- TAB METADATA -->
                                        <div class="tab-pane fade" id="nav-profile" role="tabpanel"
                                            aria-labelledby="nav-profile-tab" tabindex="0">
                                            <h5 class="card-title mt-3 mb-3 fw-bold">Meta Datasets</h5>
                                            <div class="table-responsive">
                                                <table class="table table-striped">
                                                    <tbody>
                                                        <tr>
                                                            <th scope="row" style="width: 30%;">Datasets Diperbarui
                                                            </th>
                                                            <td style="width: 2%;">:</td>
                                                            <td>{{ optional($datasets->updated_at)->format('d F Y') ?? '-' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Datasets Dibuat</th>
                                                            <td>:</td>
                                                            <td>{{ optional($datasets->created_at)->format('d F Y') ?? '-' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Walidata</th>
                                                            <td>:</td>
                                                            <td>Dinas Komunikasi dan Informatika Provinsi Jambi</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Pengukuran Datasets</th>
                                                            <td>:</td>
                                                            <td>{{ $metadata->pengukuran_datasets ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Tingkat Penyajian Datasets</th>
                                                            <td>:</td>
                                                            <td>{{ $metadata->tingkat_penyajian_datasets ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Cakupan Datasets</th>
                                                            <td>:</td>
                                                            <td>{{ $metadata->cakupan_datasets ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Bidang</th>
                                                            <td>:</td>
                                                            <td>{{ $metadata->bidang ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Penanggung Jawab</th>
                                                            <td>:</td>
                                                            <td>{{ $metadata->penanggung_jawab ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Kontak Produsen</th>
                                                            <td>:</td>
                                                            <td>{{ $metadata->kontak_produsen ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Kode Indikator</th>
                                                            <td>:</td>
                                                            <td>{{ $metadata->kode_indikator ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Bidang Urusan</th>
                                                            <td>:</td>
                                                            <td>{{ $metadata->bidang_urusan ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Satuan Dataset</th>
                                                            <td>:</td>
                                                            <td>{{ $metadata->satuan_datasets ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Frekuensi Datasets</th>
                                                            <td>:</td>
                                                            <td>{{ $metadata->frekuensi_datasets ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Dimensi Dataset</th>
                                                            <td>:</td>
                                                            <td>{{ $metadata->dimensi_datasets ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Produsen Data</th>
                                                            <td>:</td>
                                                            <td>{{ $datasets->nama_opd }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Judul Kegiatan</th>
                                                            <td>:</td>
                                                            <td>{{ $datasets->judul }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Dataset Diupload</th>
                                                            <td>:</td>
                                                            <td>{{ optional($datasets->created_at)->format('d M Y') ?? '-' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Diupload Oleh</th>
                                                            <td>:</td>
                                                            <td>{{ $user->name ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Tahun Datasets</th>
                                                            <td>:</td>
                                                            <td>{{ $datasets->tahun_datasets }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Metadata (Ms-Kegiatan, Ms-Variabel dan Ms-indikator)</th>
                                                            <td>:</td>
                                                            <td>
                                                                <a href="{{ route('download_metadata', $datasets->id) }}">
                                                                    Download Metadata
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <!-- TAB GRAFIK -->
                                        <div class="tab-pane fade @if (app('request')->input('grafik')) show active @endif"
                                            id="nav-grafik" role="tabpanel" aria-labelledby="nav-grafik-tab"
                                            tabindex="0">
                                            <h5 class="card-title mt-3 mb-3 fw-bold">Grafik Datasets</h5>
                                            <div class="row">
                                                <div class="col-md-8">
                                                    {!! $chart->container() !!}
                                                </div>
                                                <div class="col-md-4">
                                                    <h6 class="fw-bold">Sesuaikan Tampilan Grafik</h6>
                                                    <form action="{{ url()->current() }}">
                                                        <div class="mb-3">
                                                            <label for="gayaGrafik" class="form-label">Gaya Grafik</label>
                                                            <select class="form-select" name="grafik">
                                                                <option value="bar"
                                                                    {{ app('request')->input('grafik') == 'bar' ? 'selected' : '' }}>
                                                                    Bar</option>
                                                                <option value="line"
                                                                    {{ app('request')->input('grafik') == 'line' ? 'selected' : '' }}>
                                                                    Line</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="grupKolomX" class="form-label">Grup Kolom
                                                                X</label>
                                                            <select class="form-select" name="index_x">
                                                                @for ($i = 0; $i < count($table); $i++)
                                                                    <option value="{{ $i }}"
                                                                        {{ app('request')->input('index_x') == $i ? 'selected' : '' }}>
                                                                        {{ $table[$i] }}
                                                                    </option>
                                                                @endfor
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="grupKolomY" class="form-label">Grup Kolom
                                                                Y</label>
                                                            <select class="form-select" name="index_y">
                                                                @for ($i = 0; $i < count($table); $i++)
                                                                    <option value="{{ $i }}"
                                                                        {{ app('request')->input('index_y') == $i ? 'selected' : '' }}>
                                                                        {{ $table[$i] }}
                                                                    </option>
                                                                @endfor
                                                            </select>
                                                        </div>
                                                        <div class="d-grid gap-2">
                                                            <button type="submit" class="btn btn-primary d-block">
                                                                Pratinjau <i class="bi bi-eye"></i>
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- TAB PETA -->
                                        <div class="tab-pane fade @if (app('request')->input('peta')) show active @endif"
                                            id="nav-peta" role="tabpanel" aria-labelledby="nav-peta-tab"
                                            tabindex="0">
                                            <div class="row">
                                                <div class="col-md-8 mt-3">
                                                    <div id="map" style="height: 400px; border-radius: 10px;"></div>
                                                </div>
                                                <div class="col-md-4 mt-3">
                                                    <h6 class="fw-bold">Sesuaikan Tampilan Peta</h6>
                                                    <form action="{{ url()->current() }}">
                                                        <div class="mb-3">
                                                            <label for="gayaPeta" class="form-label">Spasial Peta</label>
                                                            <select class="form-select" id="gayaPeta" disabled>
                                                                <option value="kode_kabupaten_kota" selected>
                                                                    kode_kabupaten_kota
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <input type="hidden" name="peta" value="kode_kabupaten_kota">
                                                        <div class="mb-3">
                                                            <label for="grupValue" class="form-label">Value</label>
                                                            <select class="form-select" name="value_peta">
                                                                @for ($i = 0; $i < count($table); $i++)
                                                                    <option value="{{ $table[$i] }}"
                                                                        {{ app('request')->input('value_peta') == $table[$i] ? 'selected' : '' }}>
                                                                        {{ $table[$i] }}
                                                                    </option>
                                                                @endfor
                                                            </select>
                                                        </div>
                                                        <div class="d-grid gap-2">
                                                            <button type="submit" class="btn btn-primary d-block">
                                                                Pratinjau <i class="bi bi-eye"></i>
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <style>
        .popup-card {
            background-color: white;
            border-radius: 8px;
            width: fit-content;
            height: fit-content;
        }

        .popup-card .line {
            margin-top: 8px;
            margin-bottom: 16px;
            width: 100%;
            height: 2px;
            border-radius: 999px;
            background-image: linear-gradient(to right, rgb(0, 80, 150), rgb(91, 176, 255));
        }

        .popup-card .text-wrapper {
            margin-bottom: 16px;
        }
    </style>

    <script>
        var rawMapsData = @json($maps_data);
        var dataArray = Array.isArray(rawMapsData) ? rawMapsData : (Array.isArray(rawMapsData.original) ? rawMapsData
            .original : []);
        var mapInitialized = false;
        var map;

        function initJambiMap() {
            if (mapInitialized) {
                map.invalidateSize();
                return;
            }
            mapInitialized = true;

            map = L.map('map').setView([-1.603010, 103.583527], 7);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);

            function popUp(feature, layer) {
                let info = dataArray.find(item =>
                    item.nama_kabupaten && feature.properties.KAB_KOTA &&
                    item.nama_kabupaten.toUpperCase() === feature.properties.KAB_KOTA.toUpperCase()
                );

                if (feature.properties && feature.properties.KAB_KOTA) {
                    let labelValue = @json(app('request')->input('value_peta') ?? 'Data');
                    let displayValue = info ? info.value : 'Data tidak tersedia';

                    let popupContent = `
                    <div class="popup-card">
                        <h5 class="text-center">${feature.properties.KAB_KOTA}</h5>
                        <div class="line"></div>
                        <div class="text-wrapper">
                            <p>
                                Data yang terdapat di Kota/Kabupaten ini: <br>
                                <b>${labelValue} : ${displayValue}</b>
                            </p>
                        </div>
                    </div>`;
                    layer.bindPopup(popupContent);
                }
            }

            var mapsJson = new L.GeoJSON.AJAX(["{{ asset('assets/geojson/Kab.Jambi.geojson') }}"], {
                onEachFeature: function(feature, layer) {
                    popUp(feature, layer);
                },
                style: function(feature) {
                    return {
                        weight: 2,
                        opacity: 1,
                        color: 'white',
                        fillOpacity: 0.7,
                        fillColor: '#1a42a9'
                    };
                }
            });

            mapsJson.addTo(map);
        }

        document.getElementById('nav-peta-tab').addEventListener('shown.bs.tab', function() {
            initJambiMap();
        });

        @if (app('request')->input('peta'))
            document.addEventListener('DOMContentLoaded', initJambiMap);
        @endif
    </script>

    @if (isset($chart))
        <script src="{{ $chart->cdn() }}"></script>
        {{ $chart->script() }}
    @endif

    <!-- FeedBack Modal -->
    <div class="modal fade" id="feedback_modal" tabindex="-1" aria-labelledby="feedback_modalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="feedback_modalLabel">Feedback Form</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('web-datasets.ulasan', $datasets->id) }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Seberapa besar Anda ingin merekomendasikan Open Data
                                Provinsi Jambi kepada orang lain?</label>
                            <select class="form-select" name="question1" required>
                                <option value="" selected>== Pilih Salah Satu ==</option>
                                <option value="Sangat Merekomendasikan">Sangat Merekomendasikan</option>
                                <option value="Cukup Merekomendasikan">Cukup Merekomendasikan</option>
                                <option value="Tidak Merekomendasikan">Tidak Merekomendasikan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Apakah datasets ini sangat membantu?</label>
                            <select class="form-select" name="question2" required>
                                <option value="" selected>== Pilih Salah Satu ==</option>
                                <option value="Sangat Membantu">Sangat Membantu</option>
                                <option value="Cukup Membantu">Cukup Membantu</option>
                                <option value="Tidak Membantu">Tidak Membantu</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Berikan saran dan masukan Anda untuk Open Data Provinsi Jambi
                                agar kami dapat memberikan layanan lebih baik lagi</label>
                            <textarea name="saran" class="form-control" cols="30" rows="5"></textarea>
                        </div>
                        <div class="mb-3">
                            {!! htmlFormSnippet() !!}
                        </div>
                        <div class="d-grid gap-2">
                            <button class="btn btn-success" type="submit">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Share Modal -->
    <div class="modal fade" id="share_modal" tabindex="-1" aria-labelledby="share_modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="share_modalLabel">Bagikan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="share-url" class="form-label"><strong>Tautan</strong></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="share-url" style="font-size: 12px;"
                                value="" readonly>
                            <button class="btn" type="button" id="copy-url-btn"
                                style="font-size: 12px; background-color: rgba(26,29,148,255); color: white; border: none;">Salin</button>
                        </div>
                        <div class="form-text text-success mt-1 d-none" id="copy-success">Tautan berhasil disalin</div>
                    </div>

                    <div class="mb-3">
                        <div class="mb-2 d-flex align-items-center">
                            <label for="citation-format" class="form-label me-2"><strong>Kutipan</strong></label>
                            <select class="form-select" id="citation-format" style="width: 25%; font-size: 11px;">
                                <option value="apa">APA</option>
                                <option value="mla">MLA</option>
                                <option value="harvard">Harvard</option>
                            </select>
                        </div>
                        <div class="mt-2 p-2 border rounded">
                            <p id="citation-text" class="mb-0" style="font-size: 14px"></p>
                        </div>
                        <button class="btn mt-2 w-100 ms-0" type="button" id="copy-cite-btn"
                            style="font-size: 12px; background-color: rgba(26,29,148,255); color: white; border: none;">Salin
                            Kutipan</button>
                        <div class="form-text text-success mt-1 d-none" id="copy-success-citation">Kutipan berhasil
                            disalin</div>
                    </div>

                    <div class="d-flex justify-content-center">
                        <a href="#" id="facebook-share" target="_blank"
                            style="text-align: center; text-decoration: none; width: 50px;" class="me-2">
                            <img src="{{ asset('assets/img/socials/facebook.svg') }}" alt="Facebook"
                                style="width: 48px; height: 48px;">
                            <span style="font-size: 8px; color: black;">Facebook</span>
                        </a>
                        <a href="#" id="twitter-share" target="_blank"
                            style="text-align: center; text-decoration: none; width: 50px;" class="me-2">
                            <img src="{{ asset('assets/img/socials/twitter.svg') }}" alt="Twitter"
                                style="width: 48px; height: 48px;">
                            <span style="font-size: 8px; color: black;">Twitter</span>
                        </a>
                        <a href="#" id="whatsapp-share" target="_blank"
                            style="text-align: center; text-decoration: none; width: 50px;" class="me-2">
                            <img src="{{ asset('assets/img/socials/whatsapp.svg') }}" alt="WhatsApp"
                                style="width: 48px; height: 48px;">
                            <span style="font-size: 8px; color: black;">WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#table-5').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('web-agenda.fetch', ['id' => $agenda->id, 'bearer' => config('app.bearer_token') ?? env('BEARER_TOKEN')]) }}",
                    type: 'GET'
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },
                    @foreach ($table as $column)
                        @if ($column == 'id' || $column == 'created_at' || $column == 'updated_at')
                            @continue
                        @endif

                        @if ($column == 'kode_kabupaten_kota')
                            {
                                data: 'kode_kabupaten_kota',
                                name: 'kode_kabupaten_kota'
                            }, {
                                data: 'nama_kabupaten_kota',
                                name: 'nama_kabupaten_kota',
                                searchable: false,
                                orderable: false,
                                defaultContent: '-'
                            },
                        @elseif ($column == 'kode_kecamatan') {
                                data: 'kode_kecamatan',
                                name: 'kode_kecamatan'
                            }, {
                                data: 'nama_kecamatan',
                                name: 'nama_kecamatan',
                                searchable: false,
                                orderable: false,
                                defaultContent: '-'
                            },
                        @elseif ($column == 'kode_kelurahan_desa') {
                                data: 'kode_kelurahan_desa',
                                name: 'kode_kelurahan_desa'
                            }, {
                                data: 'nama_kelurahan_desa',
                                name: 'nama_kelurahan_desa',
                                searchable: false,
                                orderable: false,
                                defaultContent: '-'
                            },
                        @else
                            {
                                data: '{{ $column }}',
                                name: '{{ $column }}',
                                defaultContent: '-'
                            },
                        @endif
                    @endforeach
                ],
                order: []
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const shareUrlInput = document.getElementById('share-url');
            shareUrlInput.value = window.location.href;

            document.getElementById('copy-url-btn').addEventListener('click', function() {
                navigator.clipboard.writeText(shareUrlInput.value);
                document.getElementById('copy-success').classList.remove('d-none');
                setTimeout(() => {
                    document.getElementById('copy-success').classList.add('d-none');
                }, 2000);
            });

            const citationText = document.getElementById('citation-text');
            const citationFormat = document.getElementById('citation-format');
            const currentDate = new Date().toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            const currentDate2 = new Date().toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });

            const updatedAt = @json((string) $datasets->updated_at);
            const updatedAtDate = updatedAt ? new Date(updatedAt) : new Date();
            const formattedDate = updatedAtDate.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            const formattedDate2 = updatedAtDate.toLocaleDateString('id-ID', {
                year: 'numeric'
            });

            const title = @json($datasets->judul);
            const url = window.location.href;

            function updateCitation(format) {
                let citation = '';
                switch (format) {
                    case 'apa':
                        citation =
                            `Jambi Data Analytic Center. (${formattedDate}). <i>${title}</i>. Diakses Pada ${currentDate}, dari ${url}`;
                        break;
                    case 'mla':
                        citation =
                            `Jambi Data Analytic Center. (${formattedDate}). <i>${title}</i>. ${currentDate2}: ${url}.`;
                        break;
                    case 'harvard':
                        citation =
                            `Jambi Data Analytic Center. (${formattedDate2}). <i>${title}</i> [Online]. Tersedia di: ${url}.`;
                        break;
                    default:
                        citation =
                            `Jambi Data Analytic Center. (${formattedDate}). <i>${title}</i>. Retrieved from ${url}`;
                }
                citationText.innerHTML = citation;
            }

            updateCitation('apa');
            citationFormat.addEventListener('change', function() {
                updateCitation(this.value);
            });

            document.getElementById('copy-cite-btn').addEventListener('click', function() {
                navigator.clipboard.writeText(citationText.innerText);
                const copySuccessCitation = document.getElementById('copy-success-citation');
                copySuccessCitation.classList.remove('d-none');
                setTimeout(() => {
                    copySuccessCitation.classList.add('d-none');
                }, 2000);
            });

            const currentUrl = window.location.href;
            document.getElementById('facebook-share').href =
                `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(currentUrl)}`;
            document.getElementById('twitter-share').href =
                `https://twitter.com/intent/tweet?url=${encodeURIComponent(currentUrl)}`;
            document.getElementById('whatsapp-share').href =
                `https://api.whatsapp.com/send?text=${encodeURIComponent(currentUrl)}`;
        });
    </script>
@endsection
