<?php

namespace App\Http\Controllers\WebController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WebEwalidataController extends Controller
{
    /**
     * Ambil & cache data DSSD Final untuk 1 tahun dari API SIPD RI.
     */
    private function fetchSipdData(string $tahun, bool $forceRefresh = false): array
    {
        $kodePemda = env('SIPD_EWALIDATA_KODE_PEMDA', '1500');
        $cacheKey = "sipd_ewalidata_dssd_{$kodePemda}_{$tahun}";

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        $cached = Cache::get($cacheKey);
        if (is_array($cached) && ! empty($cached['items'])) {
            return $cached;
        }

        $url = env('SIPD_EWALIDATA_URL', 'https://sipd.go.id/ewalidata/serv/get_dssd_final');
        $token = env('SIPD_EWALIDATA_TOKEN', '');

        try {
            $client = Http::withToken($token)
                ->acceptJson()
                ->timeout(25);

            // Hindari error SSL cURL saat dijalankan di Laragon lokal
            if (app()->isLocal()) {
                $client = $client->withoutVerifying();
            }

            $response = $client->get($url, [
                'kodepemda' => $kodePemda,
                'tahun' => $tahun,
            ]);

            if (! $response->successful()) {
                return [
                    'error' => 'Gagal terhubung ke server SIPD RI (HTTP '.$response->status().').',
                    'items' => [],
                ];
            }

            $json = $response->json();
            $items = is_array($json)
                ? (isset($json['data']) && is_array($json['data']) ? $json['data'] : $json)
                : [];
            $cleanItems = array_values(array_filter($items, 'is_array'));

            $payload = [
                'error' => null,
                'items' => $cleanItems,
            ];

            if (! empty($cleanItems)) {
                Cache::put($cacheKey, $payload, now()->addMinutes(60));
            }

            return $payload;
        } catch (\Throwable $e) {
            return [
                'error' => 'Koneksi ke API e-Walidata SIPD RI sedang mengalami gangguan. Silakan coba beberapa saat lagi.',
                'items' => [],
            ];
        }
    }

    /**
     * Ambil data lintas tahun secara paralel (hanya menembak API untuk tahun yang belum ter-cache).
     */
    private function fetchMultiYearData(array $years): array
    {
        $kodePemda = env('SIPD_EWALIDATA_KODE_PEMDA', '1500');
        $url = env('SIPD_EWALIDATA_URL', 'https://sipd.go.id/ewalidata/serv/get_dssd_final');
        $token = env('SIPD_EWALIDATA_TOKEN', '');
        $isLocal = app()->isLocal();

        $results = [];
        $missingYears = [];

        foreach ($years as $yr) {
            $yrStr = (string) $yr;
            $cached = Cache::get("sipd_ewalidata_dssd_{$kodePemda}_{$yrStr}");
            if (is_array($cached) && ! empty($cached['items'])) {
                $results[$yrStr] = $cached['items'];
            } else {
                $missingYears[] = $yrStr;
            }
        }

        if (! empty($missingYears)) {
            try {
                $responses = Http::pool(function (Pool $pool) use ($missingYears, $url, $token, $kodePemda, $isLocal) {
                    foreach ($missingYears as $yrStr) {
                        $req = $pool->as($yrStr)
                            ->withToken($token)
                            ->acceptJson()
                            ->timeout(25);

                        if ($isLocal) {
                            $req->withoutVerifying();
                        }

                        $req->get($url, [
                            'kodepemda' => $kodePemda,
                            'tahun' => $yrStr,
                        ]);
                    }
                });

                foreach ($missingYears as $yrStr) {
                    $resp = $responses[$yrStr] ?? null;
                    $items = [];
                    if ($resp && ! ($resp instanceof \Throwable) && $resp->successful()) {
                        $json = $resp->json();
                        $raw = is_array($json) ? (isset($json['data']) && is_array($json['data']) ? $json['data'] : $json) : [];
                        $items = array_values(array_filter($raw, 'is_array'));

                        if (! empty($items)) {
                            Cache::put("sipd_ewalidata_dssd_{$kodePemda}_{$yrStr}", [
                                'error' => null,
                                'items' => $items,
                            ], now()->addMinutes(60));
                        }
                    }
                    $results[$yrStr] = $items;
                }
            } catch (\Throwable $e) {
                foreach ($missingYears as $yrStr) {
                    $results[$yrStr] = [];
                }
            }
        }

        return $results;
    }

    /**
     * Ambil & cache referensi DSSD (definisi operasional, tag, subkegiatan) selama 24 jam.
     */
    private function fetchRefDssdByKode(string $kode): ?array
    {
        $kodePemda = env('SIPD_EWALIDATA_KODE_PEMDA', '1500');
        $cacheKey = "sipd_ewalidata_ref_map_{$kodePemda}";

        $map = Cache::get($cacheKey);
        if (! is_array($map) || empty($map)) {
            $url = env('SIPD_EWALIDATA_REF_URL', 'https://sipd.go.id/ewalidata/serv/get_ref_dssd');
            $token = env('SIPD_EWALIDATA_TOKEN', '');
            $map = [];

            try {
                $client = Http::withToken($token)
                    ->acceptJson()
                    ->timeout(30);

                if (app()->isLocal()) {
                    $client = $client->withoutVerifying();
                }

                $response = $client->get($url, ['kodepemda' => $kodePemda]);

                if ($response->successful()) {
                    $json = $response->json();
                    if (is_array($json)) {
                        foreach ($json as $row) {
                            if (! is_array($row) || empty($row['kodeindikator'])) {
                                continue;
                            }

                            $tags = [];
                            if (! empty($row['tag'])) {
                                $decodedTag = is_string($row['tag']) ? json_decode($row['tag'], true) : $row['tag'];
                                if (is_array($decodedTag)) {
                                    $tags = array_values(array_filter(array_map('trim', $decodedTag)));
                                }
                            }

                            $subkegiatan = [];
                            if (! empty($row['mendukung_subkegiatan']) && is_array($row['mendukung_subkegiatan'])) {
                                $seen = [];
                                foreach ($row['mendukung_subkegiatan'] as $sub) {
                                    $kSub = (string) ($sub['kodesubkegiatan'] ?? '');
                                    if ($kSub !== '' && ! isset($seen[$kSub])) {
                                        $seen[$kSub] = true;
                                        $subkegiatan[] = [
                                            'kode' => $kSub,
                                            'uraian' => (string) ($sub['uraisubkegiatan'] ?? '-'),
                                        ];
                                    }
                                }
                            }

                            $map[(string) $row['kodeindikator']] = [
                                'definisi_operasional' => (string) ($row['definisi_operasional'] ?? ''),
                                'tag' => $tags,
                                'bidangurusan' => (string) ($row['bidangurusan'] ?? ''),
                                'mendukung_subkegiatan' => $subkegiatan,
                            ];
                        }

                        if (! empty($map)) {
                            Cache::put($cacheKey, $map, now()->addHours(24));
                        }
                    }
                }
            } catch (\Throwable $e) {
                $map = [];
            }
        }

        return $map[$kode] ?? null;
    }

    /**
     * Terapkan filter pencarian, bidang urusan, dan produsen data (OPD).
     */
    private function applyFilters(Collection $collection, Request $request): Collection
    {
        $judul = trim((string) $request->input('judul', ''));
        $bidang = trim((string) $request->input('bidang', ''));
        $opd = trim((string) $request->input('opd', ''));

        if ($bidang !== '') {
            $collection = $collection->filter(fn ($item) => (string) ($item['kodebidang'] ?? '') === $bidang);
        }

        if ($opd !== '') {
            $collection = $collection->filter(fn ($item) => strcasecmp(trim((string) ($item['produsendata'] ?? '')), $opd) === 0);
        }

        if ($judul !== '') {
            $keyword = mb_strtolower($judul);
            $collection = $collection->filter(function ($item) use ($keyword) {
                $haystack = mb_strtolower(
                    ($item['uraian_indikator'] ?? '').' '.
                    ($item['kodeindikator'] ?? '').' '.
                    ($item['produsendata'] ?? '').' '.
                    ($item['uraibidang'] ?? '')
                );

                return str_contains($haystack, $keyword);
            });
        }

        return $collection->values();
    }

    /**
     * Halaman Katalog Daftar Indikator Walidata.
     */
    public function index(Request $request)
    {
        $currentYear = (int) date('Y');
        $availableYears = range($currentYear, 2020);
        $tahun = (string) $request->input('tahun', $currentYear - 1);
        if (! in_array((int) $tahun, $availableYears, true)) {
            $tahun = (string) ($currentYear - 1);
        }

        $record = (int) $request->input('record', 20);
        if (! in_array($record, [20, 30, 50, 100], true)) {
            $record = 20;
        }

        $result = $this->fetchSipdData($tahun, $request->boolean('refresh'));
        $apiError = $result['error'];
        $allItems = collect($result['items']);

        $bidangList = $allItems
            ->filter(fn ($item) => ! empty($item['kodebidang']))
            ->groupBy('kodebidang')
            ->map(function ($group, $kode) {
                $first = $group->first();

                return [
                    'kode' => (string) $kode,
                    'nama' => (string) ($first['uraibidang'] ?? 'Bidang '.$kode),
                    'total' => $group->count(),
                ];
            })
            ->sortBy('kode')
            ->values();

        $opdList = $allItems
            ->pluck('produsendata')
            ->filter(fn ($v) => ! empty(trim((string) $v)))
            ->map(fn ($v) => trim((string) $v))
            ->unique()
            ->sort()
            ->values();

        $filtered = $this->applyFilters($allItems, $request);

        $urut = $request->input('urut', 'kode');
        if ($urut === 'abjad') {
            $filtered = $filtered->sortBy(fn ($i) => mb_strtolower($i['uraian_indikator'] ?? ''))->values();
        } elseif ($urut === 'terbaru') {
            $filtered = $filtered->sortByDesc(fn ($i) => $i['tanggal_verifikasi_walidata'] ?? '')->values();
        } else {
            $filtered = $filtered->sortBy('kodeindikator')->values();
        }

        $page = max(1, (int) $request->input('page', 1));
        $pagedItems = $filtered->slice(($page - 1) * $record, $record)->values();

        $datasets = new LengthAwarePaginator(
            $pagedItems,
            $filtered->count(),
            $record,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->except(['page', 'refresh']),
            ]
        );

        $totalAll = $allItems->count();
        $totalVerified = $allItems->filter(fn ($i) => ! empty($i['tanggal_verifikasi_walidata']))->count();
        $totalOpd = $opdList->count();

        return view('website-view.ewalidata.index', compact(
            'datasets',
            'bidangList',
            'opdList',
            'availableYears',
            'tahun',
            'apiError',
            'totalAll',
            'totalVerified',
            'totalOpd'
        ));
    }

    /**
     * Endpoint JSON ringan untuk section Sorotan Data Walidata di halaman Home.
     */
    public function highlight(Request $request)
    {
        $currentYear = (int) date('Y');
        $availableYears = range($currentYear, 2020);
        $tahun = (string) $request->input('tahun', $currentYear - 1);

        if (! in_array((int) $tahun, $availableYears, true)) {
            $tahun = (string) ($currentYear - 1);
        }

        $result = $this->fetchSipdData($tahun);
        $allItems = collect($result['items'] ?? []);

        if (! empty($result['error']) && $allItems->isEmpty()) {
            return response()->json([
                'ok' => false,
                'tahun' => $tahun,
                'message' => $result['error'],
                'stats' => [
                    'total_indikator' => 0,
                    'total_verified' => 0,
                    'total_opd' => 0,
                ],
                'items' => [],
            ]);
        }

        $totalAll = $allItems->count();
        $totalVerified = $allItems->filter(fn ($i) => ! empty($i['tanggal_verifikasi_walidata']))->count();
        $totalOpd = $allItems
            ->pluck('produsendata')
            ->filter(fn ($v) => ! empty(trim((string) $v)))
            ->map(fn ($v) => trim((string) $v))
            ->unique()
            ->count();

        $featured = $allItems
            ->sortByDesc(function ($item) {
                $val = $item['data'] ?? null;
                $hasNonZero = ($val !== null && $val !== '' && (! is_numeric($val) || (float) $val > 0)) ? 1 : 0;
                $hasVerif = ! empty($item['tanggal_verifikasi_walidata']) ? 1 : 0;
                $tgl = (string) ($item['tanggal_verifikasi_walidata'] ?? '');

                return sprintf('%d-%d-%s', $hasNonZero, $hasVerif, $tgl);
            })
            ->take(6)
            ->map(function ($item) use ($tahun) {
                $kode = (string) ($item['kodeindikator'] ?? '');
                $nilaiRaw = $item['data'] ?? null;
                $nilaiFormatted = ($nilaiRaw !== null && $nilaiRaw !== '' && is_numeric($nilaiRaw))
                    ? number_format((float) $nilaiRaw, fmod((float) $nilaiRaw, 1) !== 0.0 ? 2 : 0, ',', '.')
                    : ($nilaiRaw ?: '-');

                $bidangClean = trim(str_replace('URUSAN PEMERINTAHAN BIDANG ', '', (string) ($item['uraibidang'] ?? '-')));
                $bidangClean = \Illuminate\Support\Str::title(mb_strtolower($bidangClean));

                $tglVerif = '-';
                if (! empty($item['tanggal_verifikasi_walidata'])) {
                    try {
                        $tglVerif = \Carbon\Carbon::parse($item['tanggal_verifikasi_walidata'])->translatedFormat('d M Y');
                    } catch (\Throwable $e) {
                        $tglVerif = '-';
                    }
                }

                return [
                    'kode' => $kode ?: '-',
                    'uraian' => (string) ($item['uraian_indikator'] ?? '-'),
                    'data' => $nilaiFormatted,
                    'satuan' => (string) ($item['satuan'] ?? '-'),
                    'tahun' => (string) ($item['tahun'] ?? $tahun),
                    'bidang' => $bidangClean !== '' ? $bidangClean : '-',
                    'opd' => (string) ($item['produsendata'] ?? 'Perangkat Daerah Provinsi Jambi'),
                    'tgl_verif' => $tglVerif,
                    'verified' => ! empty($item['tanggal_verifikasi_walidata']),
                    'url' => $kode !== '' ? route('web-ewalidata.show', $kode) : route('web-ewalidata.index'),
                ];
            })
            ->values();

        return response()->json([
            'ok' => true,
            'tahun' => $tahun,
            'stats' => [
                'total_indikator' => $totalAll,
                'total_verified' => $totalVerified,
                'total_opd' => $totalOpd,
            ],
            'items' => $featured,
        ]);
    }

    /**
     * Halaman Detail Indikator Walidata (Deskripsi, Metadata, Filter Rentang Tahun, Tabel & Grafik).
     */
    public function show(Request $request, string $kode)
    {
        $currentYear = (int) date('Y');
        $availableYears = range(2020, $currentYear);

        $tahunAwal = (int) $request->input('tahun_awal', max(2020, $currentYear - 4));
        $tahunAkhir = (int) $request->input('tahun_akhir', $currentYear);

        if (! in_array($tahunAwal, $availableYears, true)) {
            $tahunAwal = max(2020, $currentYear - 4);
        }
        if (! in_array($tahunAkhir, $availableYears, true)) {
            $tahunAkhir = $currentYear;
        }
        if ($tahunAwal > $tahunAkhir) {
            [$tahunAwal, $tahunAkhir] = [$tahunAkhir, $tahunAwal];
        }

        $selectedYears = range($tahunAwal, $tahunAkhir);
        $multiYearData = $this->fetchMultiYearData($selectedYears);

        $series = [];
        $indicatorMeta = null;

        foreach ($selectedYears as $yr) {
            $yrStr = (string) $yr;
            $found = collect($multiYearData[$yrStr] ?? [])
                ->first(fn ($row) => (string) ($row['kodeindikator'] ?? '') === $kode);

            if ($found) {
                $indicatorMeta = $found;
            }

            $series[] = [
                'tahun' => $yrStr,
                'data' => $found['data'] ?? null,
                'satuan' => $found['satuan'] ?? ($indicatorMeta['satuan'] ?? '-'),
                'tanggal_verifikasi_walidata' => $found['tanggal_verifikasi_walidata'] ?? null,
                'verifikator_walidata' => $found['verifikator_walidata'] ?? null,
                'catatan_verifikasi_walidata' => $found['catatan_verifikasi_walidata'] ?? null,
                'tanggal_verifikasi_pembinadata' => $found['tanggal_verifikasi_pembinadata'] ?? null,
                'verifikator_pembinadata' => $found['verifikator_pembinadata'] ?? null,
                'tersedia' => $found !== null,
            ];
        }

        $refInfo = $this->fetchRefDssdByKode($kode);

        if (! $indicatorMeta && ! $refInfo) {
            abort(404, 'Indikator Walidata tidak ditemukan.');
        }

        return view('website-view.ewalidata.show', compact(
            'kode',
            'indicatorMeta',
            'refInfo',
            'series',
            'availableYears',
            'tahunAwal',
            'tahunAkhir'
        ));
    }

    /**
     * Unduh CSV hasil filter halaman katalog.
     */
    public function exportCsv(Request $request)
    {
        $tahun = (string) $request->input('tahun', date('Y') - 1);
        $result = $this->fetchSipdData($tahun);
        $filtered = $this->applyFilters(collect($result['items']), $request);

        $filename = 'walidata-sipd-jambi-'.preg_replace('/[^0-9]/', '', $tahun).'.csv';

        return response()->streamDownload(function () use ($filtered) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'Kode Indikator',
                'Uraian Indikator',
                'Data',
                'Satuan',
                'Tahun',
                'Kode Bidang',
                'Urusan / Bidang',
                'Produsen Data (OPD)',
                'Tanggal Verifikasi Walidata',
                'Verifikator Walidata',
            ]);

            foreach ($filtered as $item) {
                fputcsv($handle, [
                    $item['kodeindikator'] ?? '-',
                    $item['uraian_indikator'] ?? '-',
                    $item['data'] ?? '-',
                    $item['satuan'] ?? '-',
                    $item['tahun'] ?? '-',
                    $item['kodebidang'] ?? '-',
                    $item['uraibidang'] ?? '-',
                    $item['produsendata'] ?? '-',
                    $item['tanggal_verifikasi_walidata'] ?? '-',
                    $item['verifikator_walidata'] ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Unduh CSV data lintas tahun untuk 1 indikator pada halaman detail.
     */
    public function exportDetailCsv(Request $request, string $kode)
    {
        $currentYear = (int) date('Y');
        $tahunAwal = (int) $request->input('tahun_awal', max(2020, $currentYear - 4));
        $tahunAkhir = (int) $request->input('tahun_akhir', $currentYear);
        if ($tahunAwal > $tahunAkhir) {
            [$tahunAwal, $tahunAkhir] = [$tahunAkhir, $tahunAwal];
        }

        $years = range($tahunAwal, $tahunAkhir);
        $multiYearData = $this->fetchMultiYearData($years);
        $safeKode = preg_replace('/[^A-Za-z0-9\-_]/', '-', $kode);
        $filename = "walidata-{$safeKode}-{$tahunAwal}-{$tahunAkhir}.csv";

        return response()->streamDownload(function () use ($years, $multiYearData, $kode) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'Kode Indikator',
                'Uraian Indikator',
                'Tahun',
                'Nilai Data',
                'Satuan',
                'Produsen Data',
                'Tanggal Verifikasi Walidata',
                'Verifikator Walidata',
            ]);

            foreach ($years as $yr) {
                $yrStr = (string) $yr;
                $found = collect($multiYearData[$yrStr] ?? [])
                    ->first(fn ($row) => (string) ($row['kodeindikator'] ?? '') === $kode);

                fputcsv($handle, [
                    $kode,
                    $found['uraian_indikator'] ?? '-',
                    $yrStr,
                    $found['data'] ?? '-',
                    $found['satuan'] ?? '-',
                    $found['produsendata'] ?? '-',
                    $found['tanggal_verifikasi_walidata'] ?? '-',
                    $found['verifikator_walidata'] ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
