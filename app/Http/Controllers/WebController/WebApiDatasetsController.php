<?php

namespace App\Http\Controllers\WebController;

use App\Http\Controllers\Controller;
use App\Models\DatasetApi;
use App\Models\Datasets;
use App\Models\Opd;
use App\Models\Sektor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class WebApiDatasetsController extends Controller
{
    public function index(Request $request)
    {
        $sektor = Sektor::orderBy('nama_sektor', 'asc')->get();
        $builder = DatasetApi::with(['opd', 'dataset', 'sektor'])
            ->where('is_active', true);

        // Pencarian judul dataset atau nama OPD
        if ($request->filled('judul')) {
            $queryString = $request->input('judul');
            $builder->where(function ($q) use ($queryString) {
                $q->where('judul', 'LIKE', "%{$queryString}%")
                    ->orWhereHas('opd', function ($opdQuery) use ($queryString) {
                        $opdQuery->where('nama_opd', 'LIKE', "%{$queryString}%");
                    });
            });
        }

        // Filter OPD
        if ($request->filled('opd')) {
            $builder->where('id_opd', $request->input('opd'));
        }

        // Filter Sektor
        if ($request->filled('sektor')) {
            $builder->where('id_sektor', $request->input('sektor'));
        }

        // Urutan data
        $urut = $request->input('urut', 'terbaru');
        if ($urut === 'abjad') {
            $builder->orderBy('judul', 'ASC');
        } elseif ($urut === 'terpopuler') {
            $builder->withCount('logs')->orderBy('logs_count', 'DESC');
        } else {
            $builder->orderBy('updated_at', 'DESC');
        }

        $perPage = (int) $request->input('record', 20);
        $datasets = $builder->paginate($perPage)->withQueryString();

        return view('website-view.datasets-api.index', compact('datasets', 'sektor'));
    }

    public function show($id, $slug = null)
    {
        $api = DatasetApi::with(['opd', 'dataset', 'sektor'])
            ->where('id', $id)
            ->where('is_active', true)
            ->firstOrFail();

        $dataset = $api->dataset ?? Datasets::findOrFail($api->datasets_id);
        $opd = $api->opd ?? Opd::find($api->id_opd);

        // Ambil daftar kolom & maksimal 5 contoh baris data dari tabel dinamis dataset
        $columns = [];
        $sampleRows = [];
        $totalRows = 0;

        if (! empty($dataset->db_datasets) && Schema::hasTable($dataset->db_datasets)) {
            $columns = array_values(array_filter(
                Schema::getColumnListing($dataset->db_datasets),
                fn ($col) => ! in_array($col, ['created_at', 'updated_at'])
            ));
            $totalRows = DB::table($dataset->db_datasets)->count();
            $sampleRows = DB::table($dataset->db_datasets)->limit(5)->get();
        }

        // Siapkan token otomatis jika OPD sedang login
        $currentUser = Auth::user();
        $userToken = null;
        $endpointWithAuth = $api->endpoint_url;
        $canAccessApi = false;

        if ($currentUser) {
            if (empty($currentUser->api_token)) {
                $currentUser->api_token = 'opd_'.Str::random(40);
                $currentUser->save();
            }

            $userToken = $currentUser->api_token;
            $endpointWithAuth = $api->endpoint_url.'?token='.$userToken;

            // Cek hak akses jika sifat dataset PRIVATE
            if ($api->sifat_datasets === 'PUBLIK') {
                $canAccessApi = true;
            } else {
                $canAccessApi = ($currentUser->role === 'admin' || $currentUser->id_opd == $api->id_opd);
            }
        }

        // Susun contoh payload JSON untuk dokumentasi / preview
        $samplePayload = [
            'status' => true,
            'accessed_by' => $currentUser ? $currentUser->name : 'Nama Akun OPD',
            'metadata' => [
                'id' => $dataset->id,
                'judul' => $dataset->judul,
                'nama_opd' => $opd->nama_opd ?? $dataset->nama_opd,
                'tahun' => $dataset->tahun_datasets,
                'sifat_datasets' => $api->sifat_datasets,
                'deskripsi' => strip_tags((string) $dataset->deskripsi),
                'updated_at' => optional($dataset->updated_at)->toISOString(),
            ],
            'total_data' => $totalRows,
            'data' => $sampleRows,
        ];

        return view('website-view.datasets-api.show', compact(
            'api',
            'dataset',
            'opd',
            'columns',
            'totalRows',
            'samplePayload',
            'currentUser',
            'userToken',
            'endpointWithAuth',
            'canAccessApi'
        ));
    }
}
