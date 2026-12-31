@extends('opd/layout/layout')
@section('title', 'Rencana Terbit Datasets')
@section('main')
    <!-- Main Content -->
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Rencana Terbit</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Datasets</a></div>
                    <div class="breadcrumb-item">Tabel Rencana Terbit Datasets</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Rencana Terbit Datasets</h2>
                <p class="section-lead">
                    Ini adalah halaman Rencana Terbit Datasets milik OPD Anda pada Jambi Data dan Analitik Center.
                </p>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                                <h4>Daftar Rencana Terbit Datasets</h4>
                                <div class="d-flex align-items-center">
                                    <form method="GET" action="{{ route('opdrencana-terbit.index') }}"
                                        class="mr-2 d-flex">
                                        <select name="tahun" class="form-control form-control-sm mr-2"
                                            onchange="this.form.submit()">
                                            <option value="">Semua Tahun</option>
                                            @foreach ($daftarTahun as $th)
                                                <option value="{{ $th }}"
                                                    {{ $tahunFilter == $th ? 'selected' : '' }}>
                                                    {{ $th }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                    <button type="button" class="btn btn-primary"
                                        onclick="window.location.href='{{ url('/akun-opd/opd-datasets/create?from=rencana-terbit') }}'">
                                        Tambah Rencana Terbit <i class="fa fa-plus"></i>
                                    </button>


                                </div>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="table-1">
                                        <thead>
                                            <tr>
                                                <th class="text-center">No</th>
                                                <th>Judul</th>
                                                <th>Nama OPD</th>
                                                <th>Diupload Oleh</th>
                                                <th>Tahun Datasets</th>
                                                <th>Sifat Datasets</th>
                                                <th>DB Datasets</th>
                                                <th>Status</th>
                                                <th>Jumlah Unduhan</th>
                                                <th>Dataset Dibuat</th>
                                                <th>Dataset Diupdate</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($datasets as $item)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td>{{ $item->judul }}</td>
                                                    <td>{{ $item->nama_opd }}</td>
                                                    <td>
                                                        {{ $users->firstWhere('id', $item->diupload_oleh)->name ?? '-' }}
                                                    </td>
                                                    <td>{{ $item->tahun_datasets }}</td>
                                                    <td>{{ $item->sifat_datasets }}</td>
                                                    <td>{{ $item->db_datasets }}</td>
                                                    <td>
                                                        {{-- Status Dataset Induk --}}
                                                        @if ($item->status == 'PENDING')
                                                            <span class="badge badge-primary">Dalam Proses</span>
                                                        @elseif ($item->status == 'APPROVED')
                                                            <span class="badge badge-success">Terverifikasi</span>
                                                        @elseif ($item->status == 'REPAIR')
                                                            <span class="badge badge-warning">Perlu Perbaikan</span>
                                                        @elseif ($item->status == 'REJECTED')
                                                            <span class="badge badge-danger">Ditolak</span>
                                                        @endif

                                                        {{-- Ringkasan Status Verifikasi Rilis Bulanan --}}
                                                        @php
                                                            $rilisSudahUpload = $item->agendas->where('status', 1);
                                                            $jmlPending = $rilisSudahUpload
                                                                ->whereIn('status_verifikasi', ['PENDING', null])
                                                                ->count();
                                                            $jmlApproved = $rilisSudahUpload
                                                                ->where('status_verifikasi', 'APPROVED')
                                                                ->count();
                                                            $jmlRevisi = $rilisSudahUpload
                                                                ->where('status_verifikasi', 'REPAIR')
                                                                ->count();
                                                            $jmlDitolak = $rilisSudahUpload
                                                                ->where('status_verifikasi', 'REJECTED')
                                                                ->count();
                                                        @endphp

                                                        @if ($rilisSudahUpload->count() > 0)
                                                            <div class="mt-1" style="font-size: 11px; line-height: 1.4;">
                                                                @if ($jmlApproved > 0)
                                                                    <div class="text-success font-weight-bold">
                                                                        {{ $jmlApproved }} Rilis Terverifikasi</div>
                                                                @endif
                                                                @if ($jmlPending > 0)
                                                                    <div class="text-primary">{{ $jmlPending }} Rilis
                                                                        Menunggu Verifikasi</div>
                                                                @endif
                                                                @if ($jmlRevisi > 0)
                                                                    <div class="text-warning font-weight-bold">
                                                                        {{ $jmlRevisi }} Rilis Perlu Perbaikan</div>
                                                                @endif
                                                                @if ($jmlDitolak > 0)
                                                                    <div class="text-danger font-weight-bold">
                                                                        {{ $jmlDitolak }} Rilis Ditolak</div>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->jumlah_unduhan }}</td>
                                                    <td>{{ $item->created_at ? $item->created_at->format('d M Y H:i') : '-' }}
                                                    </td>
                                                    <td>{{ $item->updated_at ? $item->updated_at->format('d M Y H:i') : '-' }}
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                                            data-target="#modalList{{ $item->id }}"
                                                            data-backdrop="true">
                                                            Show List
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Modal Matriks Kalender 12 Bulan per Dataset (Mirip Admin) -->
        @foreach ($datasets as $item)
            <div class="modal fade modal-list-agenda" id="modalList{{ $item->id }}" tabindex="-1" role="dialog"
                aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Detail Rencana Terbit: {{ $item->judul }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm calendar-matrix text-center">
                                    <thead class="table-white"
                                        style="background-color: #1a42a9; font-size:14px; text-transform: capitalize; color: #fff !important; vertical-align: middle;">
                                        <tr>
                                            <th>Jan</th>
                                            <th>Feb</th>
                                            <th>Mar</th>
                                            <th>Apr</th>
                                            <th>Mei</th>
                                            <th>Jun</th>
                                            <th>Jul</th>
                                            <th>Agu</th>
                                            <th>Sep</th>
                                            <th>Okt</th>
                                            <th>Nov</th>
                                            <th>Des</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            @php
                                                $listBulan = [
                                                    'Januari',
                                                    'Februari',
                                                    'Maret',
                                                    'April',
                                                    'Mei',
                                                    'Juni',
                                                    'Juli',
                                                    'Agustus',
                                                    'September',
                                                    'Oktober',
                                                    'November',
                                                    'Desember',
                                                ];
                                            @endphp

                                            @foreach ($listBulan as $namaBulan)
                                                <td style="min-width: 58px; vertical-align: middle;">
                                                    @php
                                                        $agendaBulanIni = $item->agendas
                                                            ->where('bulan', $namaBulan)
                                                            ->first();
                                                    @endphp

                                                    @if ($agendaBulanIni)
                                                        <div class="font-weight-bold text-primary">
                                                            {{ $agendaBulanIni->tanggal }}
                                                        </div>
                                                        <div class="text-muted" style="font-size: 10px;">
                                                            {{ $agendaBulanIni->tahun }}
                                                        </div>
                                                        <hr class="my-1">

                                                        <div class="d-flex flex-column align-items-center"
                                                            style="gap: 3px;">
                                                            @if ($agendaBulanIni->status == 1)
                                                                @php
                                                                    $verif =
                                                                        $agendaBulanIni->status_verifikasi ?? 'PENDING';
                                                                @endphp

                                                                @if ($verif == 'APPROVED')
                                                                    <span class="badge badge-success p-0 px-1 w-100"
                                                                        style="font-size: 9px;">Terverifikasi</span>
                                                                @elseif ($verif == 'REPAIR')
                                                                    <span class="badge badge-warning p-0 px-1 w-100"
                                                                        style="font-size: 9px;">Perbaikan</span>
                                                                @elseif ($verif == 'REJECTED')
                                                                    <span class="badge badge-danger p-0 px-1 w-100"
                                                                        style="font-size: 9px;">Ditolak</span>
                                                                @else
                                                                    <span class="badge badge-secondary p-0 px-1 w-100"
                                                                        style="font-size: 9px;">Proses</span>
                                                                @endif

                                                                <a href="{{ route('opdrencana-terbit.detail', $agendaBulanIni->id) }}"
                                                                    class="btn btn-sm btn-success p-0 px-1 w-100"
                                                                    style="font-size: 10px;">View</a>

                                                                <a href="{{ route('opdrencana-terbit.detail', ['agenda_id' => $agendaBulanIni->id, 'mode' => 'edit']) }}"
                                                                    class="btn btn-sm btn-info p-0 px-1 w-100"
                                                                    style="font-size: 10px;">Edit</a>

                                                                <form
                                                                    action="{{ route('opdrencana-terbit.destroy', $agendaBulanIni->id) }}"
                                                                    method="POST" class="w-100 m-0"
                                                                    onsubmit="return confirm('Hapus data rilis bulan {{ $namaBulan }}? Jadwal rilis tetap tersimpan.')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="btn btn-sm btn-danger p-0 px-1 w-100"
                                                                        style="font-size: 10px;">Hapus</button>
                                                                </form>
                                                            @else
                                                                <a href="{{ route('opdrencana-terbit.rilis', ['id' => $item->id, 'agenda_id' => $agendaBulanIni->id]) }}"
                                                                    class="btn btn-sm btn-warning p-0 px-1 w-100"
                                                                    style="font-size: 10px;">Rilis</a>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer bg-whitesmoke br">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Modal Tambah Rencana Terbit -->
        <div class="modal fade" id="modalTambahRencana" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form action="{{ route('opdrencana-terbit.store') }}" method="POST">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Rencana Terbit</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Pilih Dataset</label>
                                <select name="datasets_id" class="form-control" required>
                                    <option value="" selected disabled>=== Pilih Dataset ===</option>
                                    @foreach ($myDatasets as $ds)
                                        <option value="{{ $ds->id }}">{{ $ds->judul }}
                                            ({{ $ds->tahun_datasets }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Tahun</label>
                                <input type="number" name="tahun" class="form-control" value="{{ date('Y') }}"
                                    min="1980" max="{{ date('Y') + 5 }}" required>
                            </div>
                            <div class="form-group">
                                <label>Bulan</label>
                                <select name="bulan" id="tambah-bulan" class="form-control" required>
                                    <option value="" selected disabled>=== Pilih Bulan ===</option>
                                    @foreach ($daftarBulan as $namaBulan => $maxHari)
                                        <option value="{{ $namaBulan }}" data-max="{{ $maxHari }}">
                                            {{ $namaBulan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Rilis</label>
                                <input type="number" name="tanggal" id="tambah-tanggal" class="form-control"
                                    min="1" max="31" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Rencana Terbit -->
        <div class="modal fade" id="modalEditRencana" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form id="form-edit-rencana" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Rencana Terbit</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Judul Dataset</label>
                                <input type="text" id="edit-judul" class="form-control" readonly>
                            </div>
                            <div class="form-group">
                                <label>Tahun</label>
                                <input type="number" name="tahun" id="edit-tahun" class="form-control"
                                    min="1980" max="{{ date('Y') + 5 }}" required>
                            </div>
                            <div class="form-group">
                                <label>Bulan</label>
                                <select name="bulan" id="edit-bulan" class="form-control" required>
                                    @foreach ($daftarBulan as $namaBulan => $maxHari)
                                        <option value="{{ $namaBulan }}" data-max="{{ $maxHari }}">
                                            {{ $namaBulan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Rilis</label>
                                <input type="number" name="tanggal" id="edit-tanggal" class="form-control"
                                    min="1" max="31" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Pindahkan semua modal ke body agar tidak tertutup backdrop Stisla
            $('.modal-list-agenda, #modalTambahRencana, #modalEditRencana').appendTo('body');

            // Sinkronkan batas tanggal maksimal saat bulan dipilih
            $('#tambah-bulan').on('change', function() {
                let maxDay = $(this).find(':selected').data('max') || 31;
                $('#tambah-tanggal').attr('max', maxDay);
                if (parseInt($('#tambah-tanggal').val()) > maxDay) {
                    $('#tambah-tanggal').val(maxDay);
                }
            });

            $('#edit-bulan').on('change', function() {
                let maxDay = $(this).find(':selected').data('max') || 31;
                $('#edit-tanggal').attr('max', maxDay);
                if (parseInt($('#edit-tanggal').val()) > maxDay) {
                    $('#edit-tanggal').val(maxDay);
                }
            });

            // Tutup modal kalender dulu, lalu buka modal Edit Rencana Terbit
            $('.btn-edit-rencana').on('click', function() {
                let id = $(this).data('id');
                let parentModal = $(this).data('parent-modal');
                let url = "{{ url('/akun-opd/rencana-terbit') }}/" + id;

                $('#form-edit-rencana').attr('action', url);
                $('#edit-judul').val($(this).data('judul'));
                $('#edit-tahun').val($(this).data('tahun'));
                $('#edit-bulan').val($(this).data('bulan')).trigger('change');
                $('#edit-tanggal').val($(this).data('tanggal'));

                if (parentModal) {
                    $(parentModal).modal('hide');
                }
                setTimeout(function() {
                    $('#modalEditRencana').modal('show');
                }, 200);
            });
        });
    </script>
@endsection
