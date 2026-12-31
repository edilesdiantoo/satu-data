@extends('super-admin/layout/layout')
@section('title', 'Edit API Dataset')
@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Edit API Dataset</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ route('kelola-api.index') }}">Kelola API Dataset</a></div>
                    <div class="breadcrumb-item active">Edit</div>
                </div>
            </div>

            <div class="section-body">
                <div class="card">
                    <div class="card-header">
                        <h4>Ubah Konfigurasi API Dataset</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('kelola-api.update', $api->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label>Nama OPD</label>
                                <input type="text" class="form-control"
                                    value="{{ $api->opd->nama_opd ?? ($api->dataset->nama_opd ?? '-') }}" readonly>
                            </div>

                            <div class="form-group">
                                <label>Judul Dataset</label>
                                <input type="text" class="form-control" value="{{ $api->judul }}" readonly>
                            </div>

                            <div class="form-group">
                                <label>Endpoint JSON</label>
                                <input type="text" class="form-control" value="{{ $api->endpoint_url }}" readonly>
                            </div>

                            <div class="form-group">
                                <label>Status / Sifat Akses API</label>
                                <select name="sifat_datasets" class="form-control" required>
                                    <option value="PUBLIK" {{ $api->sifat_datasets == 'PUBLIK' ? 'selected' : '' }}>
                                        PUBLIK (Terbuka & Muncul Tombol JSON)
                                    </option>
                                    <option value="PRIVATE" {{ $api->sifat_datasets == 'PRIVATE' ? 'selected' : '' }}>
                                        PRIVATE (Hanya OPD Pemilik / Token)
                                    </option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Bearer Token Akses</label>
                                <div class="input-group">
                                    <input type="text" name="api_token" id="input-token" class="form-control"
                                        value="{{ $api->api_token }}" readonly>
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
                                        {{ $api->is_active ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="check-active">
                                        Aktifkan Layanan API (Tampilkan tombol <strong></> JSON</strong> di web)
                                    </label>
                                </div>
                            </div>

                            <div class="mt-4">
                                <a href="{{ route('kelola-api.index') }}" class="btn btn-secondary mr-1">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Simpan Perubahan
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
