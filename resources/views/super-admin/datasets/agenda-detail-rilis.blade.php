@extends('super-admin/layout/layout')
@section('title', 'Detail & Verifikasi Rilis Datasets')
@section('main')
    <style>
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

        #dynamic_table thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #f8fafc;
            border-bottom: 2px solid #cbd5e1;
            padding: 12px;
        }

        #dynamic_table th,
        #dynamic_table td {
            min-width: 180px;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
        }

        .col-action {
            min-width: 90px !important;
            width: 90px;
            text-align: center;
        }

        .form-table {
            display: block;
            width: 100%;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            color: #1e293b;
            background-color: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        .form-table[readonly] {
            background-color: #f8fafc;
            border-color: transparent;
            cursor: default;
        }
    </style>

    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1 id="page-heading">{{ $isEditMode ? 'Edit Data Rilis' : 'Detail & Verifikasi Rilis' }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('datasets.agendaList') }}">Agenda Rilis</a></div>
                    <div class="breadcrumb-item" id="breadcrumb-mode">{{ $isEditMode ? 'Edit Rilis' : 'View & Verifikasi' }}
                    </div>
                </div>
            </div>

            <div class="section-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                    <div>
                        <h2 class="section-title mb-2">
                            Jadwal Terbit: {{ $agenda->tanggal }} {{ $agenda->bulan }} {{ $agenda->tahun }}
                        </h2>
                        <div class="section-lead mt-0 mb-0" style="margin-left: 0;">
                            Status Rilis: <span class="badge badge-success mr-2">Sudah Terbit</span>
                            Verifikasi JDAC:
                            @php $verif = $agenda->status_verifikasi ?? 'PENDING'; @endphp
                            @if ($verif == 'APPROVED')
                                <span class="badge badge-success">Terverifikasi</span>
                            @elseif ($verif == 'REPAIR')
                                <span class="badge badge-warning">Perlu Perbaikan</span>
                            @elseif ($verif == 'REJECTED')
                                <span class="badge badge-danger">Ditolak</span>
                            @else
                                <span class="badge badge-primary">Dalam Proses Verifikasi</span>
                            @endif
                        </div>
                    </div>
                    <div class="mt-2 mt-md-0">
                        <a href="{{ route('datasets.agendaList') }}" class="btn btn-secondary mr-1">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button type="button" id="btn-enable-edit" class="btn btn-warning"
                            style="{{ $isEditMode ? 'display:none;' : '' }}">
                            <i class="fas fa-edit mr-1"></i> Edit Data Rilis
                        </button>
                        <button type="button" id="btn-cancel-edit" class="btn btn-outline-danger"
                            style="{{ $isEditMode ? '' : 'display:none;' }}">
                            <i class="fas fa-times mr-1"></i> Batal Edit
                        </button>
                    </div>
                </div>

                <!-- Panel Verifikasi Tim JDAC -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h4><i class="fas fa-check-circle mr-2"></i>Verifikasi Rilis Bulanan (Tim JDAC)</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('datasets.agenda-verifikasi', $agenda->id) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Status Verifikasi</label>
                                        <select name="status_verifikasi" id="select-verifikasi" class="form-control">
                                            <option value="PENDING" {{ $verif == 'PENDING' ? 'selected' : '' }}>Dalam
                                                Proses</option>
                                            <option value="APPROVED" {{ $verif == 'APPROVED' ? 'selected' : '' }}>
                                                Terverifikasi (Setujui)</option>
                                            <option value="REPAIR" {{ $verif == 'REPAIR' ? 'selected' : '' }}>Perlu
                                                Perbaikan (Revisi OPD)</option>
                                            <option value="REJECTED" {{ $verif == 'REJECTED' ? 'selected' : '' }}>Ditolak
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-8" id="box-alasan"
                                    style="{{ in_array($verif, ['REPAIR', 'REJECTED']) ? '' : 'display:none;' }}">
                                    <div class="form-group">
                                        <label>Catatan / Alasan untuk OPD <span class="text-danger">*</span></label>
                                        <textarea name="alasan" class="form-control @error('alasan') is-invalid @enderror" rows="2"
                                            placeholder="Tuliskan bagian data atau metadata yang perlu diperbaiki oleh OPD...">{{ old('alasan', $agenda->alasan) }}</textarea>
                                        @error('alasan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-save mr-1"></i> Simpan Status Verifikasi
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Form View & Edit Data Rilis -->
                <div class="row">
                    <div class="col-12">
                        <form action="{{ route('datasets.agenda-update', $agenda->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="card">
                                <div class="card-header">
                                    <h4>Informasi Rilis Datasets</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Judul Rilis</label>
                                        <input type="text" class="form-control"
                                            value="{{ $agenda->judul_rilis ?? $datasets->judul }}" readonly>
                                    </div>

                                    <div class="form-group">
                                        <label>Nama OPD</label>
                                        <input type="text" class="form-control" value="{{ $datasets->nama_opd }}"
                                            readonly>
                                    </div>

                                    <div class="form-group">
                                        <label>Tahun Datasets</label>
                                        <input type="text" class="form-control" value="{{ $datasets->tahun_datasets }}"
                                            readonly>
                                    </div>

                                    <div class="form-group">
                                        <label>Kategori Datasets</label>
                                        <select disabled class="form-control select2">
                                            @foreach ($main_sektor as $item_main)
                                                <optgroup label="{{ $item_main->main_sektor }}">
                                                    @foreach ($sektor as $item)
                                                        @if ($item_main->id == $item->id_main_sektor)
                                                            <option value="{{ $item->id }}"
                                                                {{ $datasets->sektor == $item->id ? 'selected' : '' }}>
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
                                        <textarea name="deskripsi" class="form-control editable-field" rows="4" {{ $isEditMode ? '' : 'readonly' }}>{{ old('deskripsi', $agenda->deskripsi ?? $datasets->deskripsi) }}</textarea>
                                    </div>

                                    <div class="form-group mt-4">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                                            <label class="font-weight-bold mb-0" style="font-size: 1.2rem;">
                                                <i class="fas fa-table text-primary mr-2"></i>Data Rilis
                                                ({{ count($rows) }} Baris)
                                            </label>
                                            <div class="d-flex flex-wrap" style="gap: 6px;">
                                                <button type="button" id="btn-export-excel" class="btn btn-success btn-sm">
                                                    <i class="fas fa-file-excel mr-1"></i> Unduh Excel (.xlsx)
                                                </button>
                                                <button type="button" id="btn-export-csv" class="btn btn-info btn-sm">
                                                    <i class="fas fa-file-csv mr-1"></i> Unduh CSV
                                                </button>
                                                <button type="button"
                                                    class="btn btn-primary btn-sm add-row edit-only-control"
                                                    style="{{ $isEditMode ? '' : 'display:none;' }}">
                                                    <i class="fa fa-plus-circle"></i> Tambah Baris
                                                </button>
                                            </div>
                                        </div>

                                        <div class="p-3 mb-3 border rounded bg-light text-center edit-only-control"
                                            style="{{ $isEditMode ? '' : 'display:none;' }}">
                                            <span class="mr-2 font-weight-bold">Insert / Ganti dari File Excel atau
                                                CSV:</span>
                                            <input type="file" id="upload_file" class="d-inline-block"
                                                accept=".csv, .xlsx, .xls">
                                        </div>

                                        <div class="table-container">
                                            <table class="table mb-0" id="dynamic_table">
                                                <thead>
                                                    <tr id="header_row">
                                                        @foreach ($columns as $col)
                                                            <th>
                                                                <div class="d-flex align-items-center" style="gap: 4px;">
                                                                    <input type="text" name="nama_kolom[]"
                                                                        value="{{ $col }}"
                                                                        class="form-table font-weight-bold editable-cell"
                                                                        style="text-transform: lowercase; background: #f1f5f9;"
                                                                        {{ $isEditMode ? '' : 'readonly' }}>
                                                                    <button type="button"
                                                                        class="btn btn-outline-danger btn-sm remove-column edit-only-control"
                                                                        style="{{ $isEditMode ? '' : 'display:none;' }}">
                                                                        <i class="fa fa-times"></i>
                                                                    </button>
                                                                </div>
                                                            </th>
                                                        @endforeach
                                                        <th class="col-action edit-only-control"
                                                            style="{{ $isEditMode ? '' : 'display:none;' }}">
                                                            <button type="button"
                                                                class="btn btn-success btn-sm btn-block add-column">
                                                                <i class="fa fa-plus"></i> Kolom
                                                            </button>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody id="data_body">
                                                    @forelse ($rows as $rowIndex => $row)
                                                        <tr class="data-row">
                                                            @foreach ($columns as $col)
                                                                <td>
                                                                    <input type="text"
                                                                        name="isi_kolom[{{ $rowIndex }}][]"
                                                                        value="{{ $row->$col ?? '' }}"
                                                                        class="form-table editable-cell"
                                                                        {{ $isEditMode ? '' : 'readonly' }}>
                                                                </td>
                                                            @endforeach
                                                            <td class="col-action text-center edit-only-control"
                                                                style="{{ $isEditMode ? '' : 'display:none;' }}">
                                                                <button type="button"
                                                                    class="btn btn-outline-danger btn-sm remove-row">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr id="empty-row-placeholder">
                                                            <td colspan="{{ max(count($columns), 1) }}"
                                                                class="text-center text-muted py-4">
                                                                Belum ada baris data tersimpan pada rilis ini.
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h4>Metadata Rilis</h4>
                                </div>
                                <div class="card-body">
                                    @php
                                        $metaFields = [
                                            'pengukuran_datasets' => 'Pengukuran Datasets',
                                            'tingkat_penyajian_datasets' => 'Tingkat Penyajian Datasets',
                                            'cakupan_datasets' => 'Cakupan Datasets',
                                            'bidang' => 'Bidang',
                                            'penanggung_jawab' => 'Penanggung Jawab',
                                            'kontak_produsen' => 'Kontak Produsen',
                                            'kode_indikator' => 'Kode Indikator',
                                            'bidang_urusan' => 'Bidang Urusan',
                                            'satuan_datasets' => 'Satuan Datasets',
                                            'frekuensi_datasets' => 'Frekuensi Datasets',
                                            'dimensi_datasets' => 'Dimensi Datasets',
                                        ];
                                    @endphp

                                    @foreach ($metaFields as $field => $label)
                                        <div class="form-group">
                                            <label>{{ $label }}</label>
                                            <input type="text" name="{{ $field }}"
                                                class="form-control editable-field"
                                                value="{{ old($field, $metadata->$field ?? '') }}"
                                                {{ $isEditMode ? '' : 'readonly' }}>
                                        </div>
                                    @endforeach

                                    <div class="form-group">
                                        <label class="form-label">Dokumen Metadata (PDF)</label>
                                        @php $pdfFile = $agenda->metadata ?? $datasets->metadata; @endphp
                                        @if (!empty($pdfFile))
                                            <div class="mb-2">
                                                <a href="{{ asset('assets/metadata/' . $pdfFile) }}" target="_blank"
                                                    class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-file-pdf mr-1"></i> Lihat / Unduh PDF Metadata
                                                </a>
                                            </div>
                                        @else
                                            <p class="text-muted small mb-2">Belum ada file PDF metadata terlampir.</p>
                                        @endif

                                        <div class="edit-only-control" style="{{ $isEditMode ? '' : 'display:none;' }}">
                                            <input type="file" name="metadata" class="form-control"
                                                accept="application/pdf">
                                        </div>
                                    </div>

                                    <div class="mt-4 edit-only-control" style="{{ $isEditMode ? '' : 'display:none;' }}">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-save mr-1"></i> Simpan Perubahan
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
            // Tampilkan/sembunyikan kolom alasan verifikasi
            $('#select-verifikasi').on('change', function() {
                if ($(this).val() === 'REPAIR' || $(this).val() === 'REJECTED') {
                    $('#box-alasan').show();
                } else {
                    $('#box-alasan').hide();
                }
            });

            // Mode Edit
            $('#btn-enable-edit').on('click', function() {
                $('.editable-field, .editable-cell').removeAttr('readonly');
                $('.edit-only-control').show();
                $('#btn-enable-edit').hide();
                $('#btn-cancel-edit').show();
                $('#page-heading').text('Edit Data Rilis');
                $('#breadcrumb-mode').text('Edit Rilis');
            });

            $('#btn-cancel-edit').on('click', function() {
                window.location.href = "{{ route('datasets.agenda-detail', $agenda->id) }}";
            });

            function reindexTableInputs() {
                $('#data_body tr.data-row').each(function(rowIdx) {
                    $(this).find('td').not('.col-action').each(function() {
                        $(this).find('input').attr('name', `isi_kolom[${rowIdx}][]`);
                    });
                });
            }

            function getTableMatrix() {
                var headers = [];
                $('#header_row th').not('.col-action').each(function() {
                    headers.push($(this).find('input').val() || '');
                });
                var matrix = [headers];
                $('#data_body tr.data-row').each(function() {
                    var row = [];
                    $(this).find('td').not('.col-action').each(function() {
                        row.push($(this).find('input').val() || '');
                    });
                    matrix.push(row);
                });
                return matrix;
            }

            $('#btn-export-excel').on('click', function() {
                var ws = XLSX.utils.aoa_to_sheet(getTableMatrix());
                var wb = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(wb, ws, "Data Rilis");
                XLSX.writeFile(wb,
                    "{{ Str::slug($agenda->judul_rilis ?? $datasets->judul) }}-{{ strtolower($agenda->bulan) }}-{{ $agenda->tahun }}.xlsx"
                    );
            });

            $('#btn-export-csv').on('click', function() {
                var ws = XLSX.utils.aoa_to_sheet(getTableMatrix());
                var blob = new Blob([XLSX.utils.sheet_to_csv(ws)], {
                    type: 'text/csv;charset=utf-8;'
                });
                var link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download =
                    "{{ Str::slug($agenda->judul_rilis ?? $datasets->judul) }}-{{ strtolower($agenda->bulan) }}-{{ $agenda->tahun }}.csv";
                link.click();
            });

            $('#upload_file').on('change', function(e) {
                var file = e.target.files[0];
                if (!file) return;
                var reader = new FileReader();
                reader.onload = function(e) {
                    var workbook = XLSX.read(new Uint8Array(e.target.result), {
                        type: 'array'
                    });
                    var jsonData = XLSX.utils.sheet_to_json(workbook.Sheets[workbook.SheetNames[0]], {
                        header: 1
                    });
                    if (jsonData.length > 0) {
                        var headers = jsonData[0],
                            rows = jsonData.slice(1);
                        var validHeaders = [],
                            seen = new Set(),
                            errors = [];
                        headers.forEach(function(h) {
                            var name = String(h || "").trim();
                            if (name === "") return;
                            if (/\s/.test(name)) errors.push("Kolom '" + name +
                                "' tidak boleh mengandung spasi.");
                            var low = name.toLowerCase();
                            if (seen.has(low)) errors.push("Kolom '" + name + "' duplikat.");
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
                    '<th class="col-action edit-only-control"><button type="button" class="btn btn-success btn-sm btn-block add-column"><i class="fa fa-plus"></i> Kolom</button></th>'
                    );
                headers.forEach(function(h) {
                    $(`<th><div class="d-flex align-items-center" style="gap: 4px;"><input type="text" name="nama_kolom[]" value="${h}" class="form-table font-weight-bold editable-cell" style="text-transform: lowercase; background: #f1f5f9;"><button type="button" class="btn btn-outline-danger btn-sm remove-column edit-only-control"><i class="fa fa-times"></i></button></div></th>`)
                        .insertBefore("#header_row th:last");
                });
                var body = $("#data_body").empty();
                var fragment = document.createDocumentFragment();
                rows.forEach(function(rowData, rowIndex) {
                    if (rowData.every(item => item === null || item === "")) return;
                    var tr = document.createElement('tr');
                    tr.className = "data-row";
                    var rowHtml = '';
                    headers.forEach(function(_, colIndex) {
                        rowHtml +=
                            `<td><input type="text" name="isi_kolom[${rowIndex}][]" value="${rowData[colIndex] ?? ""}" class="form-table editable-cell"></td>`;
                    });
                    rowHtml +=
                        `<td class="col-action text-center edit-only-control"><button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="fa fa-trash"></i></button></td>`;
                    tr.innerHTML = rowHtml;
                    fragment.appendChild(tr);
                });
                body[0].appendChild(fragment);
            }

            $(document).on("click", ".add-column", function() {
                $('#empty-row-placeholder').remove();
                $(`<th><div class="d-flex align-items-center" style="gap: 4px;"><input type="text" name="nama_kolom[]" class="form-table editable-cell" placeholder="kolom_baru" style="text-transform: lowercase; background: #f1f5f9;"><button type="button" class="btn btn-outline-danger btn-sm remove-column edit-only-control"><i class="fa fa-times"></i></button></div></th>`)
                    .insertBefore("#header_row th:last");
                $("#data_body tr.data-row").each(function(i) {
                    $(this).find("td:last").before(
                        `<td><input type="text" name="isi_kolom[${i}][]" class="form-table editable-cell"></td>`
                        );
                });
            });

            $(document).on("click", ".remove-column", function() {
                if ($("#header_row th").not('.col-action').length <= 1) {
                    alert("Minimal harus ada 1 kolom.");
                    return;
                }
                var th = $(this).closest("th"),
                    colIndex = th.index();
                th.remove();
                $("#data_body tr.data-row").each(function() {
                    $(this).find("td").eq(colIndex).remove();
                });
                reindexTableInputs();
            });

            $(document).on("click", ".add-row", function() {
                $('#empty-row-placeholder').remove();
                var rowIndex = $("#data_body tr.data-row").length,
                    colCount = $("#header_row th").not('.col-action').length;
                var row = `<tr class="data-row">`;
                for (var i = 0; i < colCount; i++) row +=
                    `<td><input type="text" name="isi_kolom[${rowIndex}][]" class="form-table editable-cell"></td>`;
                row +=
                    `<td class="col-action text-center edit-only-control"><button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="fa fa-trash"></i></button></td></tr>`;
                $("#data_body").append(row);
            });

            $(document).on("click", ".remove-row", function() {
                $(this).closest("tr").remove();
                reindexTableInputs();
            });
        });
    </script>
@endsection
