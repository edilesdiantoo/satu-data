<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DatasetApi;
use App\Models\DatasetApiLog;
use App\Models\Datasets;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OpenDataApiController extends Controller
{
    public function show(Request $request, $id)
    {
        $apiConfig = DatasetApi::where('datasets_id', $id)
            ->where('is_active', true)
            ->first();

        if (! $apiConfig) {
            return response()->json([
                'status' => false,
                'message' => 'Layanan API belum diaktifkan untuk dataset ini.',
            ], 404);
        }

        // 1. Cek identitas pemanggil (Session Login Web ATAU Token)
        $user = Auth::user();
        $token = $request->bearerToken() ?? $request->query('token');

        if (! $user && ! empty($token)) {
            $user = User::where('api_token', $token)->first();
        }

        $isDatasetTokenValid = (! empty($token) && ! empty($apiConfig->api_token) && hash_equals((string) $apiConfig->api_token, (string) $token));

        // 2. Tolak pengunjung anonim (berlaku untuk PUBLIK maupun PRIVATE)
        if (! $user && ! $isDatasetTokenValid) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized. Akses API hanya diperuntukkan bagi akun OPD terdaftar.',
            ], 401);
        }

        // 3. Validasi khusus jika API bersifat PRIVATE
        if ($apiConfig->sifat_datasets === 'PRIVATE') {
            $isOwnerOrAdmin = $user && ($user->role === 'admin' || $user->id_opd == $apiConfig->id_opd);

            if (! $isOwnerOrAdmin && ! $isDatasetTokenValid) {
                return response()->json([
                    'status' => false,
                    'message' => 'Forbidden. Dataset API ini bersifat PRIVATE milik OPD lain.',
                ], 403);
            }
        }

        $dataset = Datasets::where('id', $id)->where('status', 'APPROVED')->first();
        if (! $dataset) {
            return response()->json([
                'status' => false,
                'message' => 'Dataset tidak ditemukan atau belum terverifikasi.',
            ], 404);
        }

        // 4. Deteksi apakah ditarik oleh aplikasi/server OPD vs dibuka di browser
        $userAgent = (string) $request->userAgent();
        $secFetch = (string) $request->header('Sec-Fetch-Dest');
        $accept = (string) $request->header('Accept');
        $isBrowserNav = ($secFetch === 'document') || (str_contains($userAgent, 'Mozilla/') && str_contains($accept, 'text/html'));
        $isSystemCall = ! $isBrowserNav;

        $authMethod = 'session';
        if (! Auth::check()) {
            $authMethod = $user ? 'user_token' : 'dataset_token';
        }

        // 5. Simpan log pemakaian OPD
        DatasetApiLog::create([
            'dataset_api_id' => $apiConfig->id,
            'datasets_id' => $dataset->id,
            'user_id' => $user?->id,
            'id_opd' => $user?->id_opd ?? $apiConfig->id_opd,
            'auth_method' => $authMethod,
            'is_system_call' => $isSystemCall,
            'ip_address' => $request->ip(),
            'origin_host' => $request->header('Origin') ?? $request->header('Referer'),
            'user_agent' => substr($userAgent, 0, 500),
        ]);

        // 6. Ambil baris data tabel
        $rows = [];
        if (! empty($dataset->db_datasets) && Schema::hasTable($dataset->db_datasets)) {
            $rows = DB::table($dataset->db_datasets)->get();
        }

        return response()->json([
            'status' => true,
            'accessed_by' => $user ? $user->name : 'Dataset Token',
            'metadata' => [
                'id' => $dataset->id,
                'judul' => $dataset->judul,
                'nama_opd' => $dataset->nama_opd,
                'tahun' => $dataset->tahun_datasets,
                'sifat_datasets' => $apiConfig->sifat_datasets,
                'deskripsi' => $dataset->deskripsi,
                'updated_at' => $dataset->updated_at,
            ],
            'total_data' => count($rows),
            'data' => $rows,
        ]);
    }
}
