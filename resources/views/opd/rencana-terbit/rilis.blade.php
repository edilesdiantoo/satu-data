@extends('opd/layout/layout')
@section('title', 'Rilis Rencana Terbit Datasets')
@section('main')
    <style>
        /* Kontainer utama tabel dengan scrollbar */
        .table-container {
            position: relative;
            max-height: 600px;
            overflow: auto;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            background: white;
        }

        #dynamic_table {
            width: max-content;
            min-width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        /* Sticky Header agar judul kolom tidak hilang saat scroll ke bawah */
        #dynamic_table thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #f8fafc;
            border-bottom: 2px solid #cbd5e1;
            padding: 12px;
        }

        /* Pengaturan lebar kolom */
        #dynamic_table th,
        #dynamic_table td {
            min-width: 180px;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
        }

        /* Kolom Aksi (Hapus) tetap kecil */
        .col-action {
            min-width: 80px !important;
            width: 80px;
            text-align: center;
        }

        /* Input Styling */
        .form-table {
            display: block;
            width: 100%;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            line-height: 1.5;
            color: #1e293b;
            background-color: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-table:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
        }

        /* Custom Scrollbar */
        .table-container::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .table-container::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .table-container::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
    </style>

    <!-- Main Content -->
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Rilis Rencana Terbit</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('opdrencana-terbit.index') }}">Rencana Terbit</a>
                    </div>
                    <div class="breadcrumb-item">Form Rilis Datasets</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Form Rilis Datasets</h2>
                <p class="section-lead">
                    Unggah data rilis untuk jadwal <strong>{{ $agenda->tanggal }} {{ $agenda->bulan }}
                        {{ $agenda->tahun }}</strong>.
                </p>

                <div class="row">
                    @if ($datasets->status == 'REPAIR')
                        <div class="col-md-12">
                            <div class="alert alert-warning alert-has-icon">
                                <div class="alert-icon"><i class="fa fa-info-circle"></i></div>
                                <div class="alert-body">
                                    <div class="alert-title">Alasan Datasets Butuh Perbaikan</div>
                                    {{ $datasets->alasan }}
                                </div>
                            </div>
                        </div>
                    @elseif($datasets->status == 'REJECTED')
                        <div class="col-md-12">
                            <div class="alert alert-danger alert-has-icon">
                                <div class="alert-icon"><i class="fa fa-info-circle"></i></div>
                                <div class="alert-body">
                                    <div class="alert-title">Alasan Datasets Ditolak</div>
                                    {{ $datasets->alasan }}
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="col-12 col-md-12 col-lg-12">
                        <form action="{{ route('opdrencana-terbit.proses-rilis', $agenda_id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="agenda_id" value="{{ $agenda_id }}">

                            <div class="card">
                                <div class="card-header">
                                    <h4>Informasi Rilis Datasets</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Judul Rilis <span class="text-danger">*</span></label>
                                        <input type="text" name="judul_rilis"
                                            class="form-control @error('judul_rilis') is-invalid @enderror"
                                            value="{{ old('judul_rilis', $datasets->judul . ' - ' . $agenda->bulan . ' ' . $agenda->tahun) }}"
                                            required>
                                        @error('judul_rilis')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Nama OPD</label>
                                        <select name="nama_opd" disabled class="form-control select2">
                                            @foreach ($opd as $item)
                                                <option value="{{ $item->nama_opd }}"
                                                    {{ $datasets->nama_opd == $item->nama_opd ? 'selected' : '' }}>
                                                    {{ $item->nama_opd }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Diupload Oleh</label>
                                        <input type="text" name="diupload_oleh" class="form-control"
                                            value="{{ Auth::user()->name }}" readonly>
                                    </div>

                                    <div class="form-group">
                                        <label>Tahun Datasets</label>
                                        <select name="tahun_datasets" disabled class="form-control select2">
                                            @for ($i = 1980; $i <= date('Y') + 5; $i++)
                                                <option value="{{ $i }}"
                                                    {{ $datasets->tahun_datasets == $i ? 'selected' : '' }}>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Kategori Datasets</label>
                                        <select name="sektor" disabled class="form-control select2">
                                            <option selected disabled>=== Pilih Salah Satu ===</option>
                                            @foreach ($main_sektor as $item_main)
                                                <optgroup label="{{ $item_main->main_sektor }}">
                                                    @foreach ($sektor as $item)
                                                        @if ($item_main->id == $item->id_main_sektor)
                                                            <option value="{{ $item->id }}"
                                                                {{ old('sektor', $datasets->sektor) == $item->id ? 'selected' : '' }}>
                                                                {{ $item->nama_sektor }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </optgroup>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Deskripsi</label>
                                        <textarea class="summernote form-control @error('deskripsi') is-invalid @enderror" name="deskripsi"
                                            style="height: 127px;">{{ old('deskripsi', $datasets->deskripsi) }}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Tag</label>
                                        <input class="form-control" disabled type="text" data-role="tagsinput"
                                            name="tags" value="{{ $datasets->tags }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Sifat Datasets</label>
                                        <select name="sifat_datasets" disabled class="form-control select2">
                                            <option value="PUBLIK"
                                                {{ $datasets->sifat_datasets == 'PUBLIK' ? 'selected' : '' }}>Publik
                                            </option>
                                            <option value="RAHASIA"
                                                {{ $datasets->sifat_datasets == 'RAHASIA' ? 'selected' : '' }}>Private
                                            </option>
                                            <option value="DIBAGIKAN"
                                                {{ in_array($datasets->sifat_datasets, ['DIBAGIKAN', 'KECUALI']) ? 'selected' : '' }}>
                                                Dibagikan
                                            </option>
                                        </select>
                                    </div>

                                    @if (in_array($datasets->sifat_datasets, ['DIBAGIKAN', 'KECUALI']))
                                        @php
                                            $privateRecord = DB::table('tbl_datasets_private')
                                                ->where('id_datasets', $datasets->id)
                                                ->first();
                                            $selectedInstansi = $privateRecord
                                                ? json_decode($privateRecord->id_instansi, true) ?? []
                                                : [];
                                        @endphp
                                        <div class="form-group">
                                            <label>Instansi Penerima Akses</label>
                                            <div class="row mb-3 container">
                                                @foreach ($opd as $item)
                                                    @if (in_array($item->id, $selectedInstansi))
                                                        <div class="col-md-4">
                                                            <input type="checkbox" class="form-check-input" checked
                                                                disabled>
                                                            {{ $item->nama_opd }}<br>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Konfigurasi Dataset (Import Excel / CSV atau Input Manual) -->
                                    <div class="form-group mt-4">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <label class="font-weight-bold mb-0" style="font-size: 1.2rem;">
                                                <i class="fas fa-database text-primary mr-2"></i>Konfigurasi Dataset
                                            </label>
                                            <div>
                                                <button type="button" class="btn btn-primary btn-sm add-row">
                                                    <i class="fa fa-plus-circle"></i> Tambah Baris
                                                </button>
                                            </div>
                                        </div>

                                        <div class="p-3 mb-3 border rounded bg-light text-center">
                                            <span class="mr-2 font-weight-bold">Import dari File (CSV / Excel):</span>
                                            <input type="file" id="upload_file" class="d-inline-block"
                                                accept=".csv, .xlsx, .xls">
                                            <div class="small text-muted mt-1">
                                                Pastikan baris pertama file adalah nama kolom tanpa spasi (gunakan garis
                                                bawah <code>_</code>).
                                            </div>
                                        </div>

                                        <div class="table-container">
                                            <table class="table mb-0" id="dynamic_table">
                                                <thead>
                                                    <tr id="header_row">
                                                        <th class="col-action">
                                                            <button type="button"
                                                                class="btn btn-success btn-sm btn-block add-column">
                                                                <i class="fa fa-plus"></i> Kolom
                                                            </button>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody id="data_body">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h4>Input Metadata Rilis</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Pengukuran Datasets</label>
                                        <input type="text" name="pengukuran_datasets"
                                            class="form-control @error('pengukuran_datasets') is-invalid @enderror"
                                            value="{{ old('pengukuran_datasets', $metadata->pengukuran_datasets ?? '') }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Tingkat Penyajian Datasets</label>
                                        <input type="text" name="tingkat_penyajian_datasets"
                                            class="form-control @error('tingkat_penyajian_datasets') is-invalid @enderror"
                                            value="{{ old('tingkat_penyajian_datasets', $metadata->tingkat_penyajian_datasets ?? '') }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Cakupan Datasets</label>
                                        <input type="text" name="cakupan_datasets"
                                            class="form-control @error('cakupan_datasets') is-invalid @enderror"
                                            value="{{ old('cakupan_datasets', $metadata->cakupan_datasets ?? '') }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Bidang</label>
                                        <input type="text" name="bidang"
                                            class="form-control @error('bidang') is-invalid @enderror"
                                            value="{{ old('bidang', $metadata->bidang ?? '') }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Penanggung Jawab</label>
                                        <input type="text" name="penanggung_jawab"
                                            class="form-control @error('penanggung_jawab') is-invalid @enderror"
                                            value="{{ old('penanggung_jawab', $metadata->penanggung_jawab ?? '') }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Kontak Produsen</label>
                                        <input type="text" name="kontak_produsen"
                                            class="form-control @error('kontak_produsen') is-invalid @enderror"
                                            value="{{ old('kontak_produsen', $metadata->kontak_produsen ?? '') }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Kode Indikator</label>
                                        <input type="text" name="kode_indikator"
                                            class="form-control @error('kode_indikator') is-invalid @enderror"
                                            value="{{ old('kode_indikator', $metadata->kode_indikator ?? '') }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Bidang Urusan</label>
                                        <input type="text" name="bidang_urusan"
                                            class="form-control @error('bidang_urusan') is-invalid @enderror"
                                            value="{{ old('bidang_urusan', $metadata->bidang_urusan ?? '') }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Satuan Datasets</label>
                                        <input type="text" name="satuan_datasets"
                                            class="form-control @error('satuan_datasets') is-invalid @enderror"
                                            value="{{ old('satuan_datasets', $metadata->satuan_datasets ?? '') }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Frekuensi Datasets</label>
                                        <input type="text" name="frekuensi_datasets"
                                            class="form-control @error('frekuensi_datasets') is-invalid @enderror"
                                            value="{{ old('frekuensi_datasets', $metadata->frekuensi_datasets ?? '') }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Dimensi Datasets</label>
                                        <input type="text" name="dimensi_datasets"
                                            class="form-control @error('dimensi_datasets') is-invalid @enderror"
                                            value="{{ old('dimensi_datasets', $metadata->dimensi_datasets ?? '') }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="metadata" class="form-label">Metadata (PDF)</label>
                                        <input type="file" name="metadata" class="form-control" id="metadata"
                                            aria-describedby="metadatahelp" accept="application/pdf">
                                        <div id="metadatahelp" class="form-text">
                                            Upload Pdf: Ms-Kegiatan, Ms-Variabel dan Ms Indikator (dalam 1 file .Pdf).
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <a href="{{ route('opdrencana-terbit.index') }}" class="btn btn-secondary mr-2">
                                            Kembali
                                        </a>
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-paper-plane mr-1"></i> Rilis Data Sekarang
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#upload_file').on('change', function(e) {
                var file = e.target.files[0];
                if (!file) return;

                var reader = new FileReader();
                reader.onload = function(e) {
                    var data = new Uint8Array(e.target.result);
                    var workbook = XLSX.read(data, {
                        type: 'array'
                    });
                    var worksheet = workbook.Sheets[workbook.SheetNames[0]];
                    var jsonData = XLSX.utils.sheet_to_json(worksheet, {
                        header: 1
                    });

                    if (jsonData.length > 0) {
                        var headers = jsonData[0];
                        var rows = jsonData.slice(1);
                        var validHeaders = [];
                        var seen = new Set();
                        var errors = [];

                        headers.forEach(function(h) {
                            var name = String(h || "").trim();
                            if (name === "") return;
                            if (/\s/.test(name)) {
                                errors.push("Kolom '" + name +
                                    "' tidak boleh mengandung spasi.");
                            }
                            var low = name.toLowerCase();
                            if (seen.has(low)) {
                                errors.push("Kolom '" + name + "' duplikat.");
                            }
                            seen.add(low);
                            validHeaders.push(low);
                        });

                        if (errors.length > 0) {
                            alert("Validasi Gagal:\n" + errors.join("\n"));
                            return;
                        }

                        renderTable(validHeaders, rows);
                    }
                };
                reader.readAsArrayBuffer(file);
            });

            function renderTable(headers, rows) {
                $("#header_row").html(
                    '<th class="col-action"><button type="button" class="btn btn-success btn-sm btn-block add-column"><i class="fa fa-plus"></i></button></th>'
                );

                headers.forEach(function(h) {
                    var th =
                        `<th><input type="text" name="nama_kolom[]" value="${h}" class="form-table font-weight-bold" style="text-transform: lowercase; background: #f1f5f9;"></th>`;
                    $(th).insertBefore("#header_row th:last");
                });

                var body = $("#data_body");
                body.empty();

                var fragment = document.createDocumentFragment();

                rows.forEach(function(rowData, rowIndex) {
                    if (rowData.every(item => item === null || item === "")) return;

                    var tr = document.createElement('tr');
                    tr.className = "data-row";

                    var rowHtml = '';
                    headers.forEach(function(_, colIndex) {
                        var val = rowData[colIndex] ?? "";
                        rowHtml +=
                            `<td><input type="text" name="isi_kolom[${rowIndex}][]" value="${val}" class="form-table"></td>`;
                    });
                    rowHtml +=
                        `<td class="col-action text-center"><button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="fa fa-trash"></i></button></td>`;

                    tr.innerHTML = rowHtml;
                    fragment.appendChild(tr);
                });

                body[0].appendChild(fragment);
            }

            // Tambah Kolom Manual
            $(document).on("click", ".add-column", function() {
                var th =
                    `<th><input type="text" name="nama_kolom[]" class="form-table" placeholder="kolom_baru" style="text-transform: lowercase; background: #f1f5f9;"></th>`;
                $(th).insertBefore("#header_row th:last");
                $("#data_body tr").each(function(i) {
                    $(this).find("td:last").before(
                        `<td><input type="text" name="isi_kolom[${i}][]" class="form-table"></td>`
                    );
                });
            });

            // Tambah Baris Manual
            $(document).on("click", ".add-row", function() {
                var rowIndex = $("#data_body tr").length;
                var colCount = $("#header_row th").length - 1;
                var row = `<tr class="data-row">`;
                for (var i = 0; i < colCount; i++) {
                    row +=
                    `<td><input type="text" name="isi_kolom[${rowIndex}][]" class="form-table"></td>`;
                }
                row +=
                    `<td class="col-action text-center"><button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="fa fa-trash"></i></button></td></tr>`;
                $("#data_body").append(row);
            });

            // Hapus Baris
            $(document).on("click", ".remove-row", function() {
                $(this).closest("tr").remove();
            });
        });
    </script>
@endsection
