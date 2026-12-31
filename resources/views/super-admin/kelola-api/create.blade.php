@extends('super-admin/layout/layout')
@section('title', 'Buat API Dataset Baru')
@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Buat API Dataset</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ route('kelola-api.index') }}">Kelola API Dataset</a></div>
                    <div class="breadcrumb-item active">Buat Baru</div>
                </div>
            </div>

            <div class="section-body">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible show fade">
                        <div class="alert-body">
                            <button class="close" data-dismiss="alert"><span>×</span></button>
                            <ul class="mb-0 pl-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h4>Form Konfigurasi API Dataset</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('kelola-api.store') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label>1. Pilih Organisasi Perangkat Daerah (OPD) <span class="text-danger">*</span></label>
                                <select name="id_opd" id="select-opd" class="form-control select2" required>
                                    <option value="">-- Pilih OPD --</option>
                                    @foreach ($opds as $opd)
                                        <option value="{{ $opd->id }}">{{ $opd->nama_opd }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>2. Pilih Dataset Terverifikasi <span class="text-danger">*</span></label>
                                <select name="datasets_id" id="select-dataset" class="form-control select2" required
                                    disabled>
                                    <option value="">-- Pilih OPD terlebih dahulu --</option>
                                </select>
                                <small class="text-muted">
                                    Hanya menampilkan dataset milik OPD terpilih yang sudah berstatus <strong>Terverifikasi
                                        (APPROVED)</strong> dan belum dibuatkan API.
                                </small>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>3. Status / Sifat Akses API <span class="text-danger">*</span></label>
                                        <select name="sifat_datasets" id="select-sifat" class="form-control" required>
                                            <option value="PUBLIK">PUBLIK (Terbuka & Muncul Tombol JSON)</option>
                                            <option value="PRIVATE">PRIVATE (Hanya OPD Pemilik / Token)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Endpoint JSON Otomatis</label>
                                        <input type="text" id="input-endpoint" class="form-control" readonly
                                            placeholder="Otomatis terisi setelah memilih dataset...">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Bearer Token Akses (Untuk Sifat PRIVATE / Integrasi Sistem)</label>
                                <div class="input-group">
                                    <input type="text" name="api_token" id="input-token" class="form-control"
                                        value="{{ $defaultToken }}" readonly>
                                    <div class="input-group-append">
                                        <button type="button" id="btn-copy-token" class="btn btn-outline-secondary">
                                            <i class="fas fa-copy mr-1"></i> Salin
                                        </button>
                                        <button type="button" id="btn-regen-token" class="btn btn-outline-primary">
                                            <i class="fas fa-sync-alt mr-1"></i> Generate Ulang
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="is_active" class="custom-control-input" id="check-active"
                                        checked>
                                    <label class="custom-control-label" for="check-active">
                                        Aktifkan Layanan API (Tampilkan tombol <strong></> JSON</strong> di halaman detail
                                        dataset)
                                    </label>
                                </div>
                            </div>

                            <div class="mt-4">
                                <a href="{{ route('kelola-api.index') }}" class="btn btn-secondary mr-1">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Simpan & Aktifkan API
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        $(document).ready(function() {
            var datasetMap = {};

            $('#select-opd').on('change', function() {
                var opdId = $(this).val();
                var $dsSelect = $('#select-dataset');

                $('#input-endpoint').val('');
                datasetMap = {};

                if (!opdId) {
                    $dsSelect.html('<option value="">-- Pilih OPD terlebih dahulu --</option>').prop(
                        'disabled', true);
                    return;
                }

                $dsSelect.html('<option value="">Memuat daftar dataset...</option>').prop('disabled', true);

                $.get("{{ url('/kelola-api-dataset/get-datasets-by-opd') }}/" + opdId, function(data) {
                    var options = '<option value="">-- Pilih Dataset --</option>';
                    if (data.length === 0) {
                        options =
                            '<option value="">Tidak ada dataset terverifikasi yang tersedia</option>';
                    } else {
                        data.forEach(function(item) {
                            datasetMap[item.id] = item;
                            options += `<option value="${item.id}">${item.judul}</option>`;
                        });
                        $dsSelect.prop('disabled', false);
                    }
                    $dsSelect.html(options);
                }).fail(function() {
                    $dsSelect.html('<option value="">Gagal memuat data dataset</option>');
                });
            });

            $('#select-dataset').on('change', function() {
                var selected = datasetMap[$(this).val()];
                if (selected) {
                    $('#input-endpoint').val(selected.endpoint_preview);
                    $('#select-sifat').val(selected.sifat_datasets || 'PUBLIK');
                } else {
                    $('#input-endpoint').val('');
                }
            });

            $('#btn-copy-token').on('click', function() {
                navigator.clipboard.writeText($('#input-token').val());
                alert('Bearer token berhasil disalin!');
            });

            $('#btn-regen-token').on('click', function() {
                var chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                var token = 'jdac_';
                for (var i = 0; i < 40; i++) {
                    token += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                $('#input-token').val(token);
            });
        });
    </script>
@endsection
