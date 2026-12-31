@extends('website-view.layout.layout')
@section('title', 'Rencana Terbit Dataset')
@section('main')
    <style>
        /* Styling Modern Rencana Terbit */
        .release-card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(18, 38, 63, 0.06);
        }

        .release-tabs {
            border-bottom: 2px solid #edf2f9;
            gap: 6px;
        }

        .release-tabs .nav-link {
            border: 0;
            border-bottom: 3px solid transparent;
            color: #6e84a3;
            font-weight: 600;
            padding: 12px 18px;
            border-radius: 8px 8px 0 0;
            transition: all 0.2s ease;
        }

        .release-tabs .nav-link:hover {
            color: #1a42a9;
            background-color: #f4f7fc;
        }

        .release-tabs .nav-link.active {
            color: #1a42a9;
            background-color: #f0f4ff;
            border-bottom: 3px solid #1a42a9;
        }

        /* FullCalendar Customization */
        .fc .fc-toolbar-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1b3687;
            text-transform: capitalize;
        }

        .fc .fc-button-primary {
            background-color: #1a42a9;
            border-color: #1a42a9;
            border-radius: 8px;
            font-size: 0.85rem;
            padding: 6px 14px;
        }

        .fc .fc-button-primary:hover,
        .fc .fc-button-primary:not(:disabled).fc-button-active {
            background-color: #122e7a;
            border-color: #122e7a;
        }

        .fc-event {
            border-radius: 6px !important;
            padding: 3px 6px !important;
            font-size: 0.78rem !important;
            font-weight: 600 !important;
            cursor: pointer;
            border: none !important;
            box-shadow: 0 2px 4px rgba(0, 84, 230, 0.2);
        }

        .fc-daygrid-day-number {
            color: #344767;
            font-weight: 600;
            text-decoration: none;
        }

        .fc-col-header-cell-cushion {
            color: #1a42a9;
            font-weight: 700;
            text-decoration: none;
            padding: 8px 0 !important;
        }

        /* Tabel Modern & Sticky Column untuk Matriks Tahunan */
        .table-jdac thead th {
            background-color: #1a42a9 !important;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            vertical-align: middle;
            border-color: #2952bd;
            white-space: nowrap;
        }

        .table-jdac tbody td {
            font-size: 13.5px;
            vertical-align: middle;
        }

        .sticky-col-no {
            position: sticky;
            left: 0;
            z-index: 2;
            background-color: #ffffff !important;
            min-width: 50px;
        }

        .sticky-col-title {
            position: sticky;
            left: 50px;
            z-index: 2;
            background-color: #ffffff !important;
            min-width: 250px;
            max-width: 300px;
            box-shadow: 4px 0 8px -4px rgba(0, 0, 0, 0.12);
        }

        .table-jdac thead th.sticky-col-no,
        .table-jdac thead th.sticky-col-title {
            background-color: #1a42a9 !important;
            z-index: 3;
        }

        /* Pill Tanggal Rilis di Matriks */
        .date-pill-released {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 30px;
            padding: 0 8px;
            border-radius: 8px;
            background-color: #1a42a9;
            color: #ffffff !important;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            transition: transform 0.15s ease, background-color 0.15s ease;
        }

        .date-pill-released:hover {
            background-color: #102a71;
            transform: scale(1.08);
            color: #ffffff !important;
        }

        .date-pill-scheduled {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 30px;
            padding: 0 8px;
            border-radius: 8px;
            background-color: #eef2f8;
            color: #495057;
            font-weight: 600;
            font-size: 13px;
            border: 1px dashed #cbd5e1;
        }

        /* Modal Event List */
        .event-modal-item {
            border-left: 4px solid #1a42a9;
            background-color: #f8faff;
            border-radius: 8px;
            padding: 14px 16px;
            margin-bottom: 12px;
            transition: all 0.2s ease;
        }

        .event-modal-item:hover {
            background-color: #eef4ff;
        }

        .year-switcher-box {
            background: #f8fafd;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 16px;
        }
    </style>

    <main id="main">
        <!-- ======= Breadcrumbs Section ======= -->
        <section class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Rencana Terbit Dataset</h2>
                    <ol>
                        <li><a href="/">Home</a></li>
                        <li>Informasi</li>
                        <li>Rencana Terbit Dataset</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs Section -->

        <section class="inner-page pt-4">
            <div class="container">
                {{-- Header Ringkasan --}}
                <div class="row align-items-center mb-4">
                    <div class="col-lg-7">
                        <div class="section-title pb-0">
                            <h2>Rencana Terbit Dataset</h2>
                            <p class="mb-1">{{ number_format($datasetCount) }} Jadwal Rilis Terdaftar</p>
                        </div>
                        <small class="text-muted">
                            Jadwal publikasi dataset sektoral resmi oleh Perangkat Daerah Provinsi Jambi.
                        </small>
                    </div>
                    <div class="col-lg-5 mt-3 mt-lg-0">
                        <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                            <span class="badge rounded-pill px-3 py-2" style="background-color: #1a42a9;">
                                <i class="bi bi-check-circle-fill me-1"></i> Sudah Rilis (Dapat Diakses)
                            </span>
                            <span class="badge rounded-pill bg-light text-dark border px-3 py-2">
                                <i class="bi bi-clock me-1 text-warning"></i> Terjadwal / Verifikasi
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Card Utama dengan 3 Tab --}}
                <div class="card release-card">
                    <div class="card-body p-3 p-md-4">
                        <nav>
                            <div class="nav nav-tabs release-tabs" id="nav-tab" role="tablist">
                                <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home"
                                    aria-selected="true">
                                    <i class="bi bi-calendar3 me-1"></i> Kalender Rilis
                                </button>
                                <button class="nav-link" id="nav-list-tab" data-bs-toggle="tab" data-bs-target="#nav-list"
                                    type="button" role="tab" aria-controls="nav-list" aria-selected="false">
                                    <i class="bi bi-grid-3x3-gap me-1"></i> Matriks Tahunan
                                </button>
                                <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile"
                                    aria-selected="false">
                                    <i class="bi bi-list-ul me-1"></i> Daftar Rilis ({{ $year }})
                                </button>
                            </div>
                        </nav>

                        <div class="tab-content pt-4">
                            <!-- TAB 1: KALENDER BULANAN -->
                            <div class="tab-pane fade show active" id="nav-home" role="tabpanel"
                                aria-labelledby="nav-home-tab" tabindex="0">
                                <div class="alert alert-light border small py-2 mb-3 d-flex align-items-center gap-2">
                                    <i class="bi bi-info-circle-fill text-primary"></i>
                                    <span>Klik pada label <strong>Rilis Data</strong> di tanggal kalender untuk melihat
                                        rincian dataset yang dijadwalkan atau telah diterbitkan.</span>
                                </div>
                                <div id="calendar"></div>
                            </div>

                            <!-- TAB 2: MATRIKS TAHUNAN (JAN - DES) -->
                            <div class="tab-pane fade" id="nav-list" role="tabpanel" aria-labelledby="nav-list-tab"
                                tabindex="0">
                                <div
                                    class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                                    <div>
                                        <h5 class="fw-bold mb-1" style="color: #1b3687;">Matriks Jadwal Rilis Tahunan</h5>
                                        <p class="text-muted small mb-0">
                                            Angka menunjukkan tanggal rilis pada bulan terkait. Klik tanggal berwarna biru
                                            untuk membuka data.
                                        </p>
                                    </div>
                                    <div style="min-width: 260px;">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                                            <input type="text" id="matrixSearchInput" class="form-control"
                                                placeholder="Cari judul dataset di matriks...">
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive border rounded">
                                    <table class="table table-hover table-bordered table-jdac mb-0" id="table-2">
                                        <thead>
                                            <tr>
                                                <th class="text-center sticky-col-no">No</th>
                                                <th class="sticky-col-title">Judul Dataset</th>
                                                <th class="text-center">Jan</th>
                                                <th class="text-center">Feb</th>
                                                <th class="text-center">Mar</th>
                                                <th class="text-center">Apr</th>
                                                <th class="text-center">Mei</th>
                                                <th class="text-center">Jun</th>
                                                <th class="text-center">Jul</th>
                                                <th class="text-center">Agu</th>
                                                <th class="text-center">Sep</th>
                                                <th class="text-center">Okt</th>
                                                <th class="text-center">Nov</th>
                                                <th class="text-center">Des</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($jadwal_rilis as $no => $ds)
                                                <tr>
                                                    <td class="text-center sticky-col-no fw-semibold text-muted">
                                                        {{ $no + 1 }}
                                                    </td>
                                                    <td class="sticky-col-title fw-medium text-dark">
                                                        {{ $ds->judul }}
                                                    </td>

                                                    @for ($m = 1; $m <= 12; $m++)
                                                        @php
                                                            $namaBulan = [
                                                                1 => 'Januari',
                                                                2 => 'Februari',
                                                                3 => 'Maret',
                                                                4 => 'April',
                                                                5 => 'Mei',
                                                                6 => 'Juni',
                                                                7 => 'Juli',
                                                                8 => 'Agustus',
                                                                9 => 'September',
                                                                10 => 'Oktober',
                                                                11 => 'November',
                                                                12 => 'Desember',
                                                            ][$m];

                                                            $dataBulan = null;
                                                            if (isset($detail_agenda[$ds->id])) {
                                                                $dataBulan = $detail_agenda[$ds->id]->firstWhere(
                                                                    'bulan',
                                                                    $namaBulan,
                                                                );
                                                            }
                                                        @endphp
                                                        <td class="text-center">
                                                            @if ($dataBulan)
                                                                @if ($dataBulan->status == 1 && ($dataBulan->status_verifikasi ?? '') == 'APPROVED')
                                                                    <a href="{{ url('web-agenda/' . $dataBulan->id . '/' . Str::slug($ds->judul)) }}"
                                                                        class="date-pill-released"
                                                                        title="Sudah Rilis ({{ $dataBulan->tanggal }} {{ $namaBulan }}) - Klik untuk lihat">
                                                                        {{ $dataBulan->tanggal }}
                                                                    </a>
                                                                @else
                                                                    <span class="date-pill-scheduled"
                                                                        title="{{ $dataBulan->status == 1 ? 'Menunggu verifikasi Tim JDAC' : 'Jadwal rencana terbit: ' . $dataBulan->tanggal . ' ' . $namaBulan }}">
                                                                        {{ $dataBulan->tanggal }}
                                                                    </span>
                                                                @endif
                                                            @else
                                                                <span class="text-muted opacity-25">•</span>
                                                            @endif
                                                        </td>
                                                    @endfor
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="14" class="text-center py-4 text-muted">
                                                        Belum ada jadwal rilis tahunan yang tersedia.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- TAB 3: DAFTAR RILIS PER TAHUN -->
                            <div class="tab-pane fade" id="nav-profile" role="tabpanel"
                                aria-labelledby="nav-profile-tab" tabindex="0">
                                <div class="d-flex justify-content-between align-items-center year-switcher-box mb-3">
                                    <button id="prevYear" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="bi bi-chevron-left"></i> Tahun Sebelumnya
                                    </button>
                                    <div class="text-center">
                                        <small class="text-muted d-block" style="font-size: 11px;">TAHUN RENCANA
                                            TERBIT</small>
                                        <h4 id="yearLabel" class="fw-bold mb-0" style="color: #1b3687;">
                                            {{ $year }}</h4>
                                    </div>
                                    <button id="nextYear" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        Tahun Berikutnya <i class="bi bi-chevron-right"></i>
                                    </button>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover table-striped table-jdac" id="table-1">
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width: 55px;">No</th>
                                                <th>Judul Dataset</th>
                                                <th>Perangkat Daerah (OPD)</th>
                                                <th>Tanggal Rilis</th>
                                                <th class="text-center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($getMonth as $event)
                                                @php
                                                    $isTerbit =
                                                        $event->status == 1 &&
                                                        ($event->status_verifikasi ?? '') === 'APPROVED';
                                                    $linkRilis = url(
                                                        'web-agenda/' . $event->id . '/' . Str::slug($event->judul),
                                                    );
                                                @endphp
                                                <tr
                                                    @if ($isTerbit) onclick="window.location.href='{{ $linkRilis }}';" style="cursor: pointer;" @endif>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td class="fw-semibold text-dark">{{ $event->judul }}</td>
                                                    <td>{{ $event->nama_opd }}</td>
                                                    <td>
                                                        <i class="bi bi-calendar-event text-primary me-1"></i>
                                                        {{ $event->tanggal }} {{ $event->bulan }} {{ $event->tahun }}
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($isTerbit)
                                                            <a href="{{ $linkRilis }}"
                                                                class="badge bg-success text-decoration-none px-3 py-2">
                                                                Rilis <i class="bi bi-box-arrow-up-right ms-1"></i>
                                                            </a>
                                                        @else
                                                            <span
                                                                class="badge bg-secondary bg-opacity-25 text-dark px-3 py-2">
                                                                Belum Rilis
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center py-4 text-muted">
                                                        Belum ada data rencana terbit untuk tahun ini.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Modal Detail Rilis Kalender -->
    <div id="calendarModal" class="modal fade" tabindex="-1" aria-labelledby="modalDate" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow">
                <div class="modal-header text-white" style="background-color: #1a42a9;">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalDate">Tanggal Rilis</h5>
                        <small class="opacity-75">Ditemukan <span id="modaltitle" class="fw-bold">0 Rilis
                                Data</span></small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div id="modalBody" class="modal-body p-4">
                    <div id="eventList"></div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.19/index.global.min.js'></script>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        // Pencarian cepat pada tabel matriks tahunan
        const matrixSearch = document.getElementById('matrixSearchInput');
        if (matrixSearch) {
            matrixSearch.addEventListener('keyup', function() {
                const keyword = this.value.toLowerCase();
                const rows = document.querySelectorAll('#table-2 tbody tr');
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(keyword) ? '' : 'none';
                });
            });
        }

        // Inisialisasi FullCalendar
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            locale: 'id',
            initialView: 'dayGridMonth',
            timeZone: 'local',
            navLinks: false,
            selectable: true,
            dayMaxEvents: true,

            eventSources: [{
                events: @json($events),
                textColor: '#fff',
                color: '#1a42a9',
                eventDataTransform: function(eventData) {
                    const count = eventData.title.split(' ')[0];
                    return {
                        ...eventData,
                        title: count + ' Rilis Data'
                    };
                },
            }],

            eventClick: function(arg) {
                var dateObj = arg.event.start;
                var year = dateObj.getFullYear();
                var month = ('0' + (dateObj.getMonth() + 1)).slice(-2);
                var day = ('0' + dateObj.getDate()).slice(-2);

                var dateClicked = year + '-' + month + '-' + day;
                var dateClickedJudul = day + '/' + month + '/' + year;

                $.ajax({
                    url: '{{ route('getEventDetails') }}',
                    type: 'GET',
                    data: {
                        date: dateClicked
                    },
                    success: function(response) {
                        $('#modalDate').text('Jadwal Rilis: ' + dateClickedJudul);
                        $('#modaltitle').text(response.length + ' Rilis Data');
                        $('#eventList').empty();

                        response.forEach(function(event, index) {
                            let displayJudul = event.display_judul || '-';
                            let displayStatus = event.display_status || '-';

                            let cleanSlug = displayJudul.toLowerCase()
                                .replace(/[^a-z0-9]/g, '-')
                                .replace(/-+/g, '-')
                                .replace(/^-|-$/g, '');
                            let urlFriendlyText = encodeURIComponent(cleanSlug);

                            let finalUrl = "#";
                            let isLink = false;

                            if (displayStatus === 'PUBLIK' || displayStatus ===
                                'APPROVED') {
                                isLink = true;
                                if (parseInt(event.is_agenda) === 1) {
                                    finalUrl = "{{ url('web-agenda') }}/" +
                                        event.agenda_id + "/" + urlFriendlyText;
                                } else {
                                    finalUrl = "{{ url('web-datasets') }}/" +
                                        event.id + "/" + urlFriendlyText;
                                }
                            }

                            let judulTemplate = isLink ?
                                `<a class="fw-bold text-decoration-none" style="color: #1a42a9; font-size: 15px;" href="${finalUrl}">${displayJudul}</a>` :
                                `<span class="fw-bold text-dark" style="font-size: 15px;">${displayJudul}</span>`;

                            let badgeClass = isLink ? 'bg-success' :
                                'bg-secondary';
                            let actionBtn = isLink ?
                                `<a href="${finalUrl}" class="btn btn-sm btn-primary py-1 px-3">Lihat Data <i class="bi bi-arrow-right"></i></a>` :
                                `<span class="badge bg-light text-muted border">Belum Rilis</span>`;

                            $('#eventList').append(`
                                <div class="event-modal-item">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <span class="badge bg-primary bg-opacity-10 text-primary">
                                            ${index + 1}. ${parseInt(event.is_agenda) === 1 ? 'Agenda Rilis' : 'Update Dataset'}
                                        </span>
                                        <span class="badge ${badgeClass}">${displayStatus}</span>
                                    </div>
                                    <div class="mb-2">${judulTemplate}</div>
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top">
                                        <small class="text-muted">
                                            <i class="bi bi-building text-warning me-1"></i>${event.nama_opd || '-'}
                                        </small>
                                        ${actionBtn}
                                    </div>
                                </div>
                            `);
                        });
                        $('#calendarModal').modal('show');
                    }
                });
            },
            views: {
                dayGridMonth: {
                    dayHeaderFormat: {
                        weekday: 'long'
                    }
                }
            }
        });

        calendar.render();

        calendar.on('datesSet', function(info) {
            var currentMonth = info.view.currentStart.getMonth() + 1;
            var currentYear = info.view.currentStart.getFullYear();

            $.ajax({
                url: '{{ route('getEventsByMonth') }}',
                type: 'GET',
                data: {
                    month: currentMonth,
                    year: currentYear
                },
                success: function(data) {
                    calendar.getEventSources().forEach(source => source.remove());
                    calendar.addEventSource({
                        events: data.map(event => ({
                            ...event,
                            title: event.total + ' Rilis Data'
                        })),
                        textColor: '#fff',
                        color: '#1a42a9',
                    });
                }
            });
        });
    });

    $(document).ready(function() {
        var currentYear = {{ $year }};

        function updateYearDisplay() {
            $('#yearLabel').text(currentYear);
        }

        function fetchAgenda(year) {
            $.ajax({
                url: '/publikasi/agenda',
                method: 'GET',
                data: {
                    year: year
                },
                success: function(response) {
                    if ($.fn.dataTable.isDataTable('#table-1')) {
                        $('#table-1').DataTable().clear().destroy();
                    }

                    let tableData = '';
                    let i = 1;
                    (response.data || []).forEach(function(ev) {
                        let text = (ev.judul || '')
                            .replace(/[^a-zA-Z0-9]+/g, '-')
                            .replace(/-+/g, '-')
                            .toLowerCase();
                        let urlFriendlyText = encodeURIComponent(text);
                        let url = "{{ url('web-datasets') }}/" + ev.id + "/" +
                            urlFriendlyText;

                        tableData +=
                            `<tr onclick="window.location.href='${url}';" style="cursor: pointer;">`;
                        tableData += `<td class="text-center">${i++}</td>`;
                        tableData +=
                            `<td class="fw-semibold text-dark">${ev.judul || ''}</td>`;
                        tableData += `<td>${ev.nama_opd || ''}</td>`;
                        tableData += `<td>${ev.created_at || ''}</td>`;
                        tableData +=
                            `<td class="text-center"><span class="badge bg-primary">${ev.status || ''}</span></td>`;
                        tableData += `</tr>`;
                    });

                    $('#table-1 tbody').html(tableData);
                    $('#yearLabel').html(year);

                    $('#table-1').DataTable({
                        paging: true,
                        searching: true,
                        ordering: true,
                        info: true
                    });
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }

        $('#prevYear').click(function() {
            currentYear--;
            fetchAgenda(currentYear);
        });

        $('#nextYear').click(function() {
            currentYear++;
            fetchAgenda(currentYear);
        });

        updateYearDisplay();
    });
</script>
