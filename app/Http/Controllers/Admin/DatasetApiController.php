<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DatasetApi;
use App\Models\DatasetApiLog;
use App\Models\Datasets;
use App\Models\Opd;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DatasetApiController extends Controller
{
    public function index()
    {
        $apis = DatasetApi::with(['opd', 'dataset', 'sektor', 'logs.opd', 'logs.user'])
            ->latest()
            ->get()
            ->map(function ($api) {
                $api->opd_usages = $api->logs
                    ->groupBy(fn ($log) => $log->id_opd ?? 0)
                    ->map(function ($items, $opdId) {
                        $latest = $items->sortByDesc('created_at')->first();
                        $systemCalls = $items->where('is_system_call', true)->count();

                        return (object) [
                            'id_opd' => $opdId,
                            'nama_opd' => $latest->opd->nama_opd ?? ($latest->user->name ?? 'Admin / Token Sistem'),
                            'total_hits' => $items->count(),
                            'system_hits' => $systemCalls,
                            'last_accessed' => $latest->created_at,
                            'is_active_7d' => $latest->created_at >= now()->subDays(7),
                            'last_ip' => $latest->ip_address,
                        ];
                    })
                    ->sortByDesc('last_accessed')
                    ->values();

                return $api;
            });

        return view('super-admin.kelola-api.index', compact('apis'));
    }

    public function logs($id, $id_opd = null)
    {
        $api = DatasetApi::with(['opd', 'dataset'])->findOrFail($id);
        $selectedOpd = $id_opd ? Opd::find($id_opd) : null;

        $query = DatasetApiLog::with(['user', 'opd'])
            ->where('dataset_api_id', $id)
            ->latest();

        if (! is_null($id_opd)) {
            if ((int) $id_opd === 0) {
                $query->whereNull('id_opd');
            } else {
                $query->where('id_opd', $id_opd);
            }
        }

        $logs = $query->paginate(25);

        return view('super-admin.kelola-api.logs', compact('api', 'logs', 'selectedOpd'));
    }

    public function create()
    {
        $opds = Opd::orderBy('nama_opd', 'asc')->get();
        $defaultToken = 'jdac_'.Str::random(40);

        return view('super-admin.kelola-api.create', compact('opds', 'defaultToken'));
    }

    public function getDatasetsByOpd($id_opd)
    {
        $opd = Opd::findOrFail($id_opd);
        $userIds = User::where('id_opd', $id_opd)->pluck('id');
        $sudahAdaApi = DatasetApi::pluck('datasets_id');

        $datasets = Datasets::where('status', 'APPROVED')
            ->whereNotIn('id', $sudahAdaApi)
            ->where(function ($q) use ($opd, $userIds) {
                $q->where('nama_opd', $opd->nama_opd);
                if ($userIds->isNotEmpty()) {
                    $q->orWhereIn('diupload_oleh', $userIds);
                }
            })
            ->select('id', 'judul', 'sifat_datasets', 'sektor')
            ->orderBy('judul', 'asc')
            ->get()
            ->map(function ($item) {
                $item->endpoint_preview = url('/api/v1/dataset/'.$item->id);

                return $item;
            });

        return response()->json($datasets);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_opd' => 'required|exists:tbl_opd,id',
            'datasets_id' => 'required|exists:tbl_datasets,id|unique:tbl_dataset_apis,datasets_id',
            'sifat_datasets' => 'required|in:PUBLIK,PRIVATE',
            'api_token' => 'nullable|string|max:100',
        ], [
            'datasets_id.unique' => 'Dataset ini sudah memiliki konfigurasi API.',
        ]);

        $dataset = Datasets::findOrFail($request->datasets_id);

        DatasetApi::create([
            'id_opd' => $request->id_opd,
            'datasets_id' => $dataset->id,
            'judul' => $dataset->judul,
            'sifat_datasets' => $request->sifat_datasets,
            'id_sektor' => $dataset->sektor,
            'api_token' => $request->api_token ?: ('jdac_'.Str::random(40)),
            'endpoint_url' => url('/api/v1/dataset/'.$dataset->id),
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('kelola-api.index')
            ->with('success', 'API Dataset berhasil dibuat! Tombol JSON kini aktif pada dataset tersebut.');
    }

    public function edit($id)
    {
        $api = DatasetApi::with(['opd', 'dataset'])->findOrFail($id);

        return view('super-admin.kelola-api.edit', compact('api'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'sifat_datasets' => 'required|in:PUBLIK,PRIVATE',
            'api_token' => 'nullable|string|max:100',
        ]);

        $api = DatasetApi::findOrFail($id);

        $api->update([
            'sifat_datasets' => $request->sifat_datasets,
            'api_token' => $request->api_token ?: $api->api_token,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('kelola-api.index')
            ->with('success', 'Konfigurasi API Dataset berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $api = DatasetApi::findOrFail($id);
        $api->delete();

        return redirect()->route('kelola-api.index')
            ->with('success', 'API Dataset berhasil dihapus.');
    }
}
