<?php

namespace App\Http\Controllers\WebController;

use App\Http\Controllers\Controller;
use App\Models\Datasets;
use App\Models\Sektor;
use Illuminate\Http\Request;

class WebApiMetaDatasetsController extends Controller
{
    public function index(Request $request)
    {
        $sektors = Sektor::orderBy('nama_sektor', 'asc')->get();
        $sektorMap = $sektors->pluck('nama_sektor', 'id');

        $query = Datasets::where('status', 'APPROVED')
            ->whereNotNull('metadata')
            ->where('metadata', '!=', '');

        // Pencarian berdasarkan judul atau nama OPD
        if ($request->filled('judul')) {
            $search = $request->judul;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('nama_opd', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan sektor
        if ($request->filled('sektor')) {
            $query->where('sektor', $request->sektor);
        }

        // Jumlah data per halaman (default 20)
        $perPage = (int) $request->get('record', 20);
        $datasets = $query->latest()->paginate($perPage)->withQueryString();

        return view('website-view.metadata.index', compact('datasets', 'sektors', 'sektorMap'));
    }

    public function previewPdf($id)
    {
        $dataset = Datasets::where('id', $id)
            ->where('status', 'APPROVED')
            ->firstOrFail();

        if (empty($dataset->metadata)) {
            abort(404, 'File PDF metadata belum tersedia untuk dataset ini.');
        }

        $filename = ltrim($dataset->metadata, '/');
        $filePath = public_path('assets/metadata/'.$filename);

        if (! file_exists($filePath) || ! is_file($filePath)) {
            abort(404, 'File PDF "'.$filename.'" tidak ditemukan di folder assets/metadata.');
        }

        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.basename($filePath).'"',
        ]);
    }
}
