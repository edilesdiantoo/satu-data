<?php

namespace App\Http\Controllers\WebController;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class WebApiBPSController extends Controller
{
    private string $domain = '1500'; // Provinsi Jambi

    private string $apiKey = '5e8e48bcb594103813c4182cce2017ae';

    private function bpsGet(string $url): array
    {
        try {
            $response = Http::withoutVerifying()
                ->timeout(15)
                ->get($url);

            if ($response->successful()) {
                return $response->json() ?? [];
            }
        } catch (\Throwable $e) {
            Log::error('BPS WebAPI Error: '.$e->getMessage().' | URL: '.$url);
        }

        return [];
    }

    /**
     * Ambil daftar kategori & subjek CSA (di-cache 24 jam agar ringan).
     */
    private function getMetadataCategories(): array
    {
        return Cache::remember('bps_jambi_categories_v7', now()->addHours(24), function () {
            $kategori = $this->bpsGet(
                "https://webapi.bps.go.id/v1/api/list/domain/{$this->domain}/model/subcatcsa/key/{$this->apiKey}/"
            );

            $allSubcat = [];
            foreach ([514, 515, 516] as $subcatId) {
                for ($i = 1; $i <= 4; $i++) {
                    $res = $this->bpsGet(
                        "https://webapi.bps.go.id/v1/api/list/domain/{$this->domain}/model/subjectcsa/subcat/{$subcatId}/key/{$this->apiKey}/page/{$i}/"
                    );
                    if (! empty($res['data'][1])) {
                        $allSubcat = array_merge($allSubcat, $res['data'][1]);
                    } else {
                        break;
                    }
                }
            }

            return [
                'kategori' => $kategori,
                'demografi' => array_values(array_filter($allSubcat, fn ($x) => ($x['subcat_id'] ?? null) == 514)),
                'ekonomi' => array_values(array_filter($allSubcat, fn ($x) => ($x['subcat_id'] ?? null) == 515)),
                'lhdanmultidomain' => array_values(array_filter($allSubcat, fn ($x) => ($x['subcat_id'] ?? null) == 516)),
            ];
        });
    }

    /**
     * Pemetaan subjek CSA panel kiri ke kata kunci tabel dinamis (model/var) BPS
     * agar tabel dinamis maupun tabel statis sama-sama tampil saat subjek diklik.
     */
    private function getKeywordsForCsaSubject(string $subjectTitle): array
    {
        $map = [
            'kependudukan dan migrasi' => ['Penduduk', 'Kependudukan'],
            'tenaga kerja' => ['Tenaga Kerja', 'Angkatan Kerja', 'Pengangguran'],
            'pendidikan' => ['Pendidikan', 'Sekolah'],
            'kesehatan' => ['Kesehatan', 'Harapan Hidup'],
            'konsumsi dan pendapatan' => ['Pengeluaran', 'Konsumsi'],
            'perlindungan sosial' => ['Perlindungan Sosial', 'Jaminan'],
            'pemukiman dan perumahan' => ['Perumahan', 'Rumah Tangga'],
            'hukum dan kriminal' => ['Kriminal', 'Hukum'],
            'budaya' => ['Budaya'],
            'aktivitas politik dan komunitas lainnya' => ['Politik', 'Pemilu'],
            'penggunaan waktu' => ['Penggunaan Waktu'],
            'statistik makroekonomi' => ['Tendensi', 'Makroekonomi'],
            'neraca ekonomi' => ['PDRB', 'Produk Domestik'],
            'statistik bisnis' => ['Perusahaan', 'Industri', 'Usaha'],
            'statistik sektoral' => ['Sektoral'],
            'keuangan pemerintah, fiskal dan statistik sektor publik' => ['Keuangan', 'APBD', 'Pajak'],
            'perdagangan internasional dan neraca pembayaran' => ['Ekspor', 'Impor'],
            'harga-harga' => ['Inflasi', 'Indeks Harga', 'Harga'],
            'biaya tenaga kerja' => ['Upah', 'Biaya Tenaga Kerja'],
            'ilmu pengetahuan, teknologi, dan inovasi' => ['Teknologi', 'Inovasi'],
            'pertanian, kehutanan, perikanan' => ['Pertanian', 'Tanaman', 'Perikanan', 'Peternakan'],
            'energi' => ['Energi', 'Listrik', 'Batu Bara'],
            'pertambangan, manufaktur, konstruksi' => ['Pertambangan', 'Konstruksi', 'Manufaktur'],
            'transportasi' => ['Transportasi', 'Angkutan', 'Kendaraan'],
            'pariwisata' => ['Pariwisata', 'Hotel', 'Wisatawan'],
            'perbankan, asuransi dan finansial' => ['Perbankan', 'Kredit', 'Asuransi'],
            'lingkungan' => ['Lingkungan', 'Iklim', 'Curah Hujan'],
            'statistik regional dan statistik area kecil' => ['Regional', 'Kabupaten'],
            'statistik dan indikator multi-domain' => ['Indeks', 'Pembangunan'],
            'buku tahunan dan ringkasan sejenis' => ['Dalam Angka'],
            'kondisi tempat tinggal, kemiskinan, dan permasalahan sosial lintas sektor' => ['Kemiskinan', 'Gini', 'IPM'],
            'gender dan kelompok populasi khusus' => ['Gender', 'Perempuan'],
            'masyarakat informasi' => ['Internet', 'Telepon', 'Komunikasi'],
            'globalisasi' => ['Globalisasi'],
            'indikator milenium' => ['Milenium', 'MDGs'],
            'pembangunan berkelanjutan' => ['Berkelanjutan', 'SDGs'],
            'kewirausahaan' => ['Kewirausahaan', 'UMKM'],
        ];

        $key = mb_strtolower(trim($subjectTitle));
        if (isset($map[$key])) {
            return $map[$key];
        }

        $words = preg_split('/[^a-zA-Z0-9]+/', $subjectTitle, -1, PREG_SPLIT_NO_EMPTY);
        usort($words, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));

        return ! empty($words) ? [$words[0]] : [];
    }

    /**
     * Mengambil gabungan Tabel Statis (subcsa) + Tabel Dinamis terkait untuk satu subjek CSA.
     */
    private function getItemsByCsaSubject(int $subId, string $subTitle, string $parentKategori): array
    {
        return Cache::remember("bps_jambi_subject_items_v3_{$subId}", now()->addHours(6), function () use ($subId, $subTitle, $parentKategori) {
            $combined = [];

            // 1. Ambil Tabel Statis BPS berdasarkan subcsa/{sub_id} (dan fallback subject/{sub_id})
            $staticBaseA = "https://webapi.bps.go.id/v1/api/list/domain/{$this->domain}/model/statictable/subcsa/{$subId}/";
            $firstStatic = $this->bpsGet("{$staticBaseA}page/1/key/{$this->apiKey}/");

            if (empty($firstStatic['data'][1])) {
                $staticBaseA = "https://webapi.bps.go.id/v1/api/list/domain/{$this->domain}/model/statictable/subject/{$subId}/";
                $firstStatic = $this->bpsGet("{$staticBaseA}page/1/key/{$this->apiKey}/");
            }

            $staticPages = min(5, (int) ($firstStatic['data'][0]['pages'] ?? 1));
            $staticRecords = $firstStatic['data'][1] ?? [];

            for ($p = 2; $p <= $staticPages; $p++) {
                $nextStatic = $this->bpsGet("{$staticBaseA}page/{$p}/key/{$this->apiKey}/");
                $staticRecords = array_merge($staticRecords, $nextStatic['data'][1] ?? []);
            }

            foreach ($staticRecords as $row) {
                $tableId = $row['table_id'] ?? null;
                if (! $tableId) {
                    continue;
                }
                $judul = $row['title'] ?? 'Tabel Statistik BPS';
                $combined['static_'.$tableId] = [
                    'id' => 900000 + (int) $tableId,
                    'judul' => $judul,
                    'slug' => Str::slug($judul) ?: 'tabel-bps',
                    'kategori' => $parentKategori,
                    'sub_kategori' => $subTitle,
                    'upd' => $row['upd_date'] ?? $row['cr_date'] ?? null,
                ];
            }

            // 2. Ambil Tabel Dinamis (model/var) yang relevan dengan subjek tersebut
            foreach ($this->getKeywordsForCsaSubject($subTitle) as $kw) {
                $varUrl = "https://webapi.bps.go.id/v1/api/list/domain/{$this->domain}/model/var/keyword/".rawurlencode($kw)."/page/1/key/{$this->apiKey}/";
                $varJson = $this->bpsGet($varUrl);

                foreach ($varJson['data'][1] ?? [] as $row) {
                    $varId = $row['var_id'] ?? null;
                    if (! $varId) {
                        continue;
                    }
                    $judul = $row['title'] ?? 'Statistik BPS';
                    $combined['var_'.$varId] = [
                        'id' => (int) $varId,
                        'judul' => $judul,
                        'slug' => Str::slug($judul) ?: 'dataset-bps',
                        'kategori' => $parentKategori,
                        'sub_kategori' => $subTitle,
                        'upd' => $row['upd'] ?? null,
                    ];
                }
            }

            return array_values($combined);
        });
    }

    public function index(Request $request)
    {
        $meta = $this->getMetadataCategories();
        $keyword = trim((string) $request->input('judul', ''));
        $kategoriReq = trim((string) $request->input('kategori', ''));
        $subKatReq = trim((string) $request->input('sub_kategori', ''));
        $page = max(1, (int) $request->input('page', 1));

        $categoryGroups = [
            'Statistik Demografi dan Sosial' => $meta['demografi'],
            'Statistik Ekonomi' => $meta['ekonomi'],
            'Statistik Lingkungan Hidup dan Multi-domain' => $meta['lhdanmultidomain'],
        ];

        $targetSubId = null;
        $targetSubTitle = null;
        $parentKategori = 'Statistik Dasar';

        if ($subKatReq !== '') {
            foreach ($categoryGroups as $parentName => $subjects) {
                foreach ($subjects as $sub) {
                    if (strcasecmp(trim((string) ($sub['title'] ?? '')), $subKatReq) === 0) {
                        $targetSubId = isset($sub['sub_id']) ? (int) $sub['sub_id'] : null;
                        $targetSubTitle = $sub['title'];
                        $parentKategori = $parentName;
                        break 2;
                    }
                }
            }
        } elseif ($kategoriReq !== '') {
            foreach ($categoryGroups as $parentName => $subjects) {
                if (strcasecmp($parentName, $kategoriReq) === 0 || mb_stripos($parentName, $kategoriReq) !== false) {
                    $parentKategori = $parentName;
                    break;
                }
            }
        }

        // Ambil 1 kata terpanjang (alfanumerik) dari input pencarian untuk dikirim ke API BPS
        $apiKeyword = '';
        if ($keyword !== '') {
            $words = preg_split('/[^a-zA-Z0-9]+/', $keyword, -1, PREG_SPLIT_NO_EMPTY);
            if (! empty($words)) {
                usort($words, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));
                $apiKeyword = $words[0];
            }
        }

        $cacheKey = 'bps_jambi_search_v3_'.md5("{$page}_{$keyword}_{$apiKeyword}_{$targetSubId}_{$subKatReq}_{$kategoriReq}");

        $pageData = Cache::remember($cacheKey, now()->addHours(2), function () use ($page, $keyword, $apiKeyword, $targetSubId, $targetSubTitle, $subKatReq, $kategoriReq, $parentKategori, $categoryGroups) {
            $items = [];
            $total = 0;
            $perPage = 10;

            // JALUR 1: PENCARIAN KATA KUNCI
            if ($keyword !== '' && $apiKeyword !== '') {
                $rawCombined = [];

                $varBase = "https://webapi.bps.go.id/v1/api/list/domain/{$this->domain}/model/var/keyword/".rawurlencode($apiKeyword).'/';
                $firstVar = $this->bpsGet("{$varBase}page/1/key/{$this->apiKey}/");
                $varPages = min(5, (int) ($firstVar['data'][0]['pages'] ?? 1));
                $varRecords = $firstVar['data'][1] ?? [];

                for ($p = 2; $p <= $varPages; $p++) {
                    $nextJson = $this->bpsGet("{$varBase}page/{$p}/key/{$this->apiKey}/");
                    $varRecords = array_merge($varRecords, $nextJson['data'][1] ?? []);
                }

                foreach ($varRecords as $row) {
                    $varId = $row['var_id'] ?? null;
                    if (! $varId) {
                        continue;
                    }
                    $judul = $row['title'] ?? 'Statistik BPS';
                    $rawCombined['var_'.$varId] = [
                        'id' => (int) $varId,
                        'judul' => $judul,
                        'slug' => Str::slug($judul) ?: 'dataset-bps',
                        'kategori' => $parentKategori,
                        'sub_kategori' => $targetSubTitle ?? trim((string) ($row['sub_name'] ?? 'Badan Pusat Statistik')),
                        'upd' => $row['upd'] ?? null,
                    ];
                }

                $staticBase = "https://webapi.bps.go.id/v1/api/list/domain/{$this->domain}/model/statictable/keyword/".rawurlencode($apiKeyword).'/';
                $firstStatic = $this->bpsGet("{$staticBase}page/1/key/{$this->apiKey}/");
                $staticPages = min(3, (int) ($firstStatic['data'][0]['pages'] ?? 1));
                $staticRecords = $firstStatic['data'][1] ?? [];

                for ($p = 2; $p <= $staticPages; $p++) {
                    $nextJson = $this->bpsGet("{$staticBase}page/{$p}/key/{$this->apiKey}/");
                    $staticRecords = array_merge($staticRecords, $nextJson['data'][1] ?? []);
                }

                foreach ($staticRecords as $row) {
                    $tableId = $row['table_id'] ?? null;
                    if (! $tableId) {
                        continue;
                    }
                    $judul = $row['title'] ?? 'Tabel Statistik BPS';
                    $rawCombined['static_'.$tableId] = [
                        'id' => 900000 + (int) $tableId,
                        'judul' => $judul,
                        'slug' => Str::slug($judul) ?: 'tabel-bps',
                        'kategori' => $parentKategori,
                        'sub_kategori' => $targetSubTitle ?? trim((string) ($row['subj'] ?? 'Badan Pusat Statistik')),
                        'upd' => $row['upd_date'] ?? $row['cr_date'] ?? null,
                    ];
                }

                $terms = preg_split('/\s+/', mb_strtolower($keyword), -1, PREG_SPLIT_NO_EMPTY);
                $matched = array_values(array_filter($rawCombined, function ($item) use ($terms) {
                    $haystack = mb_strtolower($item['judul'].' '.$item['sub_kategori']);
                    foreach ($terms as $term) {
                        if (mb_strpos($haystack, $term) === false) {
                            return false;
                        }
                    }

                    return true;
                }));

                $total = count($matched);
                $perPage = 10;
                $items = array_slice($matched, ($page - 1) * $perPage, $perPage);
            }
            // JALUR 2: KLIK SUBJEK DI PANEL KIRI (?sub_kategori=...)
            elseif ($subKatReq !== '') {
                $subjectItems = $targetSubId
                    ? $this->getItemsByCsaSubject($targetSubId, $targetSubTitle ?? $subKatReq, $parentKategori)
                    : [];

                $total = count($subjectItems);
                $perPage = 10;
                $items = array_slice($subjectItems, ($page - 1) * $perPage, $perPage);
            }
            // JALUR 3: PILIH KATEGORI UTAMA DI DROPDOWN (?kategori=...)
            elseif ($kategoriReq !== '') {
                $catSubjects = $categoryGroups[$parentKategori] ?? [];
                $mergedCat = [];

                foreach (array_slice($catSubjects, 0, 8) as $sub) {
                    if (empty($sub['sub_id'])) {
                        continue;
                    }
                    foreach ($this->getItemsByCsaSubject((int) $sub['sub_id'], $sub['title'], $parentKategori) as $it) {
                        $mergedCat[$it['id']] = $it;
                    }
                }

                $allCatItems = array_values($mergedCat);
                $total = count($allCatItems);
                $perPage = 10;
                $items = array_slice($allCatItems, ($page - 1) * $perPage, $perPage);
            }
            // JALUR 4: TAMPILAN DEFAULT TANPA FILTER (tarik 1 halaman cepat)
            else {
                $varUrl = "https://webapi.bps.go.id/v1/api/list/domain/{$this->domain}/model/var/page/{$page}/key/{$this->apiKey}/";
                $varJson = $this->bpsGet($varUrl);
                $varMeta = $varJson['data'][0] ?? ['total' => 0, 'per_page' => 10];
                $varItems = $varJson['data'][1] ?? [];

                foreach ($varItems as $row) {
                    $varId = $row['var_id'] ?? null;
                    if (! $varId) {
                        continue;
                    }
                    $judul = $row['title'] ?? 'Statistik BPS';
                    $items[] = [
                        'id' => (int) $varId,
                        'judul' => $judul,
                        'slug' => Str::slug($judul) ?: 'dataset-bps',
                        'kategori' => $parentKategori,
                        'sub_kategori' => trim((string) ($row['sub_name'] ?? 'Badan Pusat Statistik')),
                        'upd' => $row['upd'] ?? null,
                    ];
                }

                $total = (int) ($varMeta['total'] ?? count($items));
                $perPage = max(1, (int) ($varMeta['per_page'] ?? 10));
            }

            return [
                'items' => $items,
                'total' => $total,
                'per_page' => $perPage,
            ];
        });

        $mappedItems = collect($pageData['items'])->map(function ($row) {
            $updDate = ! empty($row['upd']) ? Carbon::parse($row['upd']) : now();

            return (object) [
                'id' => $row['id'],
                'judul' => $row['judul'],
                'slug' => $row['slug'],
                'kategori' => $row['kategori'],
                'sub_kategori' => $row['sub_kategori'],
                'created_at' => $updDate,
                'updated_at' => $updDate,
            ];
        });

        $bps = new LengthAwarePaginator(
            $mappedItems,
            $pageData['total'],
            $pageData['per_page'],
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('website-view.bps.index', [
            'kategori' => $meta['kategori'],
            'demografi' => $meta['demografi'],
            'ekonomi' => $meta['ekonomi'],
            'lhdanmultidomain' => $meta['lhdanmultidomain'],
            'bps' => $bps,
        ]);
    }

    public function show($id, Request $request)
    {
        $numericId = (int) $id;

        // 1. Jika ID >= 900000 => Tabel Statis BPS
        if ($numericId >= 900000) {
            $staticId = $numericId - 900000;
            $detailUrl = "https://webapi.bps.go.id/v1/api/view/domain/{$this->domain}/model/statictable/lang/ind/id/{$staticId}/key/{$this->apiKey}/";

            $detailJson = Cache::remember("bps_jambi_static_v3_{$staticId}", now()->addHours(12), fn () => $this->bpsGet($detailUrl));
            $staticData = $detailJson['data'] ?? null;

            if (empty($staticData) || empty($staticData['table'])) {
                return redirect()
                    ->route('web-datadasar.index')
                    ->with('danger', "Tabel statistik #{$staticId} tidak tersedia di WebAPI BPS Provinsi Jambi.");
            }

            $updDate = ! empty($staticData['upd_date'])
                ? Carbon::parse($staticData['upd_date'])
                : now();

            $bps = (object) [
                'id' => $numericId,
                'judul' => $staticData['title'] ?? 'Tabel Statistik BPS',
                'sub_kategori' => $staticData['subj'] ?? 'Provinsi Jambi',
                'created_at' => $updDate,
                'updated_at' => $updDate,
            ];

            return view('website-view.bps.show', [
                'isStaticTable' => true,
                'staticData' => $staticData,
                'availableYears' => [],
                'response' => ['var' => [['label' => $staticData['title'] ?? '', 'note' => '']]],
                'id' => $numericId,
                'tahun_data' => $updDate->format('Y'),
                'bps' => $bps,
            ]);
        }

        // 2. Jika ID < 900000 => Tabel Dinamis BPS (model/var)
        $thListUrl = "https://webapi.bps.go.id/v1/api/list/domain/{$this->domain}/model/th/var/{$numericId}/key/{$this->apiKey}/";
        $thJson = Cache::remember("bps_jambi_th_v5_{$numericId}", now()->addHours(12), fn () => $this->bpsGet($thListUrl));
        $thItems = $thJson['data'][1] ?? [];

        if (empty($thItems)) {
            return redirect()
                ->route('web-datadasar.index')
                ->with('danger', "Variabel ID #{$numericId} merupakan arsip yang sudah tidak tersedia di WebAPI BPS Provinsi Jambi.");
        }

        $normalizedTh = [];
        foreach ($thItems as $t) {
            $thVal = $t['val'] ?? $t['th_id'] ?? null;
            $thLabel = $t['label'] ?? $t['th'] ?? '';
            if ($thVal !== null) {
                $normalizedTh[] = [
                    'id' => (int) $thVal,
                    'label' => trim((string) $thLabel),
                ];
            }
        }

        // Urutkan dari tahun terbaru ke terlama
        usort($normalizedTh, fn ($a, $b) => $b['id'] <=> $a['id']);

        $requestedTahun = trim((string) $request->input('tahun', ''));
        $selectedTh = null;

        if ($requestedTahun !== '') {
            foreach ($normalizedTh as $t) {
                if ($t['label'] === $requestedTahun) {
                    $selectedTh = $t;
                    break;
                }
            }
        }

        // Default: ambil 1 tahun terbaru saja agar pemuatan halaman sangat cepat
        if (! $selectedTh) {
            $selectedTh = $normalizedTh[0];
        }

        $tahun_data = $selectedTh['label'];
        $url = "https://webapi.bps.go.id/v1/api/list/model/data/lang/ind/domain/{$this->domain}/var/{$numericId}/th/{$selectedTh['id']}/key/{$this->apiKey}/";
        $cacheKey = "bps_jambi_detail_v11_{$numericId}_{$selectedTh['id']}";
        $responseData = Cache::get($cacheKey);

        if (empty($responseData['var'][0])) {
            $responseData = $this->bpsGet($url);
            if (! empty($responseData['var'][0])) {
                Cache::put($cacheKey, $responseData, now()->addHours(6));
            }
        }

        if (empty($responseData['var'][0])) {
            return redirect()
                ->route('web-datadasar.index')
                ->with('danger', "Data statistik untuk variabel ID #{$numericId} belum tersedia di WebAPI BPS Provinsi Jambi.");
        }

        $lastUpdate = ! empty($responseData['last_update'])
            ? Carbon::parse($responseData['last_update'])
            : now();

        $bps = (object) [
            'id' => $numericId,
            'judul' => $responseData['var'][0]['label'] ?? 'Statistik Dasar BPS',
            'sub_kategori' => $responseData['var'][0]['subj'] ?? 'Provinsi Jambi',
            'created_at' => $lastUpdate,
            'updated_at' => $lastUpdate,
        ];

        return view('website-view.bps.show', [
            'isStaticTable' => false,
            'staticData' => null,
            'availableYears' => array_column($normalizedTh, 'label'),
            'response' => $responseData,
            'id' => $numericId,
            'tahun_data' => $tahun_data,
            'bps' => $bps,
        ]);
    }

    public function download_excel($id, $tahun, Request $request)
    {
        $numericId = (int) $id;

        if ($numericId >= 900000) {
            $staticId = $numericId - 900000;
            $detailUrl = "https://webapi.bps.go.id/v1/api/view/domain/{$this->domain}/model/statictable/lang/ind/id/{$staticId}/key/{$this->apiKey}/";
            $detailJson = $this->bpsGet($detailUrl);

            if (! empty($detailJson['data']['excel'])) {
                return redirect()->away($detailJson['data']['excel']);
            }
        }

        $thListUrl = "https://webapi.bps.go.id/v1/api/list/domain/{$this->domain}/model/th/var/{$numericId}/key/{$this->apiKey}/";
        $thJson = Cache::remember("bps_jambi_th_v5_{$numericId}", now()->addHours(12), fn () => $this->bpsGet($thListUrl));
        $thItems = $thJson['data'][1] ?? [];

        $selectedThId = null;
        foreach ($thItems as $t) {
            $thVal = $t['val'] ?? $t['th_id'] ?? null;
            $thLabel = trim((string) ($t['label'] ?? $t['th'] ?? ''));
            if ($thVal !== null && $thLabel === trim((string) $tahun)) {
                $selectedThId = (int) $thVal;
                break;
            }
        }

        if (! $selectedThId && ! empty($thItems[0])) {
            $selectedThId = (int) ($thItems[0]['val'] ?? $thItems[0]['th_id']);
        }

        $url = "https://webapi.bps.go.id/v1/api/list/model/data/lang/ind/domain/{$this->domain}/var/{$numericId}/th/{$selectedThId}/key/{$this->apiKey}/";
        $response = Http::withoutVerifying()->timeout(20)->get($url);

        return view('website-view.bps.to-excel', ['response' => $response]);
    }
}
