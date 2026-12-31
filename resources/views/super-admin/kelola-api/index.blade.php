@extends('super-admin/layout/layout')
@section('title', 'Kelola API Dataset')
@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Kelola API Dataset</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Datasets</a></div>
                    <div class="breadcrumb-item">Kelola API Dataset</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Daftar API Dataset</h2>
                <p class="section-lead">
                    Kelola konfigurasi endpoint REST API JSON serta pantau OPD yang sedang menggunakan layanan data.
                </p>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible show fade">
                        <div class="alert-body">
                            <button class="close" data-dismiss="alert"><span>×</span></button>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Daftar API Dataset Terdaftar</h4>
                        <a href="{{ route('kelola-api.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus mr-1"></i> Buat API Dataset Baru
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="table-1">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>Judul Dataset</th>
                                        <th>Nama OPD</th>
                                        <th>Sifat Akses</th>
                                        <th>Digunakan Oleh</th>
                                        <th>Endpoint JSON</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($apis as $item)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $item->judul }}</td>
                                            <td>{{ $item->opd->nama_opd ?? ($item->dataset->nama_opd ?? '-') }}</td>
                                            <td>
                                                @if ($item->sifat_datasets == 'PUBLIK')
                                                    <span class="badge badge-success">PUBLIK</span>
                                                @else
                                                    <span class="badge badge-warning">PRIVATE</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->opd_usages->count() > 0)
                                                    <button type="button" class="btn btn-outline-info btn-sm"
                                                        data-toggle="modal" data-target="#modalUsage-{{ $item->id }}">
                                                        <i class="fas fa-building mr-1"></i>
                                                        Digunakan oleh {{ $item->opd_usages->count() }} OPD
                                                    </button>
                                                @else
                                                    <span class="text-muted small">Belum digunakan</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center" style="gap: 6px;">
                                                    <a href="{{ $item->endpoint_url }}" target="_blank" class="small">
                                                        {{ $item->endpoint_url }}
                                                    </a>
                                                    <button type="button"
                                                        class="btn btn-outline-secondary btn-sm py-0 px-1"
                                                        onclick="navigator.clipboard.writeText('{{ $item->endpoint_url }}'); alert('Endpoint disalin!');"
                                                        title="Salin URL">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                </div>
                                            </td>
                                            <td>
                                                @if ($item->is_active)
                                                    <span class="badge badge-primary">Aktif (Tombol JSON Tampil)</span>
                                                @else
                                                    <span class="badge badge-secondary">Nonaktif</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex" style="gap: 4px;">
                                                    <a href="{{ route('kelola-api.edit', $item->id) }}"
                                                        class="btn btn-warning btn-sm" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('kelola-api.destroy', $item->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Hapus konfigurasi API dataset ini? Tombol JSON pada portal web akan otomatis disembunyikan.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Modal Daftar OPD Pengguna per API --}}
    @foreach ($apis as $item)
        @if ($item->opd_usages->count() > 0)
            <div class="modal fade" id="modalUsage-{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div>
                                <h5 class="modal-title mb-1">OPD Pengguna API</h5>
                                <small class="text-muted">{{ $item->judul }}</small>
                            </div>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="border-top-0">Instansi / OPD Pengguna</th>
                                            <th class="border-top-0 text-center">Total Akses</th>
                                            <th class="border-top-0">Terakhir Akses</th>
                                            <th class="border-top-0 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($item->opd_usages as $usage)
                                            @php
                                                $detailUrl = route('kelola-api.logs', [$item->id, $usage->id_opd]);
                                            @endphp
                                            <tr style="cursor: pointer;" onclick="window.location='{{ $detailUrl }}'">
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="mr-2"
                                                            style="width: 9px; height: 9px; border-radius: 50%; display: inline-block; background-color: {{ $usage->is_active_7d ? '#28a745' : '#adb5bd' }};"
                                                            title="{{ $usage->is_active_7d ? 'Aktif dalam 7 hari terakhir' : 'Tidak aktif > 7 hari' }}"></span>
                                                        <div>
                                                            <div class="font-weight-bold text-dark">{{ $usage->nama_opd }}
                                                            </div>
                                                            <small class="text-muted">
                                                                @if ($usage->system_hits > 0)
                                                                    <span
                                                                        class="text-success font-weight-semibold">Integrasi
                                                                        Aplikasi ({{ $usage->system_hits }}x)</span>
                                                                @else
                                                                    <span>Uji Coba Browser</span>
                                                                @endif
                                                                @if ($usage->last_ip)
                                                                    • IP: {{ $usage->last_ip }}
                                                                @endif
                                                            </small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <span class="badge badge-primary">{{ $usage->total_hits }}x</span>
                                                </td>
                                                <td class="align-middle small text-muted">
                                                    {{ \Carbon\Carbon::parse($usage->last_accessed)->diffForHumans() }}
                                                </td>
                                                <td class="text-right align-middle">
                                                    <a href="{{ $detailUrl }}" class="btn btn-sm btn-outline-primary">
                                                        Detail <i class="fas fa-chevron-right ml-1"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer bg-light py-2 d-flex justify-content-between">
                            <small class="text-muted">
                                <span
                                    style="width: 8px; height: 8px; border-radius: 50%; display: inline-block; background-color: #28a745;"></span>
                                Aktif (≤ 7 hari)
                                
                                <span
                                    style="width: 8px; height: 8px; border-radius: 50%; display: inline-block; background-color: #adb5bd;"></span>
                                Idle (> 7 hari)
                            </small>
                            <a href="{{ route('kelola-api.logs', $item->id) }}" class="btn btn-sm btn-secondary">
                                Lihat Semua Log
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endsection
