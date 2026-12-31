@extends('super-admin/layout/layout')
@section('title', 'Detail Riwayat Penggunaan API')
@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Detail Penggunaan API</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ route('kelola-api.index') }}">Kelola API Dataset</a></div>
                    <div class="breadcrumb-item active">Riwayat Akses</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">{{ $api->judul }}</h2>
                <p class="section-lead">
                    @if ($selectedOpd)
                        Menampilkan riwayat penarikan data oleh <strong>{{ $selectedOpd->nama_opd }}</strong>
                    @else
                        Menampilkan seluruh riwayat penarikan data dari semua OPD
                    @endif
                </p>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Log Aktivitas Penarikan JSON</h4>
                        <div>
                            @if ($selectedOpd)
                                <a href="{{ route('kelola-api.logs', $api->id) }}" class="btn btn-outline-info btn-sm mr-1">
                                    Tampilkan Semua OPD
                                </a>
                            @endif
                            <a href="{{ route('kelola-api.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Waktu Akses</th>
                                        <th>OPD & Akun Pengakses</th>
                                        <th>Jenis Klien</th>
                                        <th>IP & Asal Request</th>
                                        <th>User Agent</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($logs as $log)
                                        <tr>
                                            <td>
                                                <div>{{ $log->created_at->format('d M Y, H:i:s') }}</div>
                                                <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                                            </td>
                                            <td>
                                                <strong>{{ $log->opd->nama_opd ?? '-' }}</strong>
                                                <div class="small text-muted">{{ $log->user->name ?? 'Token Dataset' }}
                                                    ({{ $log->auth_method }})</div>
                                            </td>
                                            <td>
                                                @if ($log->is_system_call)
                                                    <span class="badge badge-success">Integrasi Aplikasi</span>
                                                @else
                                                    <span class="badge badge-secondary">Browser Manual</span>
                                                @endif
                                            </td>
                                            <td>
                                                <code>{{ $log->ip_address }}</code>
                                                @if ($log->origin_host)
                                                    <div class="small text-muted">{{ $log->origin_host }}</div>
                                                @endif
                                            </td>
                                            <td class="small text-muted" style="max-width: 240px;">
                                                {{ \Illuminate\Support\Str::limit($log->user_agent, 80) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                Belum ada data riwayat akses.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $logs->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
