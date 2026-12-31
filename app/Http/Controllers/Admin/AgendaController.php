<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgendaDataset;
use App\Models\Datasets;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AgendaController extends Controller
{
    public function store(Request $request, $agenda_id)
    {
        $request->validate([
            'judul_rilis' => 'required|max:255',
            'nama_kolom' => 'required|array|min:1',
            'metadata' => 'nullable|mimes:pdf|max:5048',
        ]);

        // 1. Cari data agenda
        $agenda = AgendaDataset::find($agenda_id);
        if (! $agenda) {
            return redirect()->back()->with('toast_error', 'Data Agenda tidak ditemukan!');
        }

        $datasets = Datasets::findOrFail($agenda->datasets_id);

        // 2. Persiapan Nama Tabel Dinamis (maksimal 64 karakter untuk MySQL)
        $judul = Str::slug($request->judul_rilis);
        $explode_judul = explode('-', $judul);
        $prefix = Str::limit(implode('_', array_slice($explode_judul, 0, 3)), 45, '');
        $hash = Str::random(5);
        $db_name = strtolower(trim($prefix, '_').'_'.$hash);

        // --- PROSES UPLOAD FILE METADATA ---
        $filename = null;
        if ($request->hasFile('metadata')) {
            $filename = time().'.'.$request->metadata->extension();
            $request->metadata->move(public_path('assets/metadata'), $filename);
        }

        // --- PROSES CREATE TABEL ---
        $columns = array_values(array_filter(array_map(function ($col) {
            return strtolower(str_replace(' ', '_', trim($col)));
        }, $request->nama_kolom), function ($col) {
            return ! empty($col) && ! in_array($col, ['id', 'created_at', 'updated_at']);
        }));

        if (empty($columns)) {
            return redirect()->back()->with('toast_error', 'Konfigurasi kolom tidak ditemukan!');
        }

        if (count($columns) !== count(array_unique($columns))) {
            return redirect()->back()->with('toast_error', 'Nama kolom tidak boleh ada yang sama!');
        }

        if (! Schema::hasTable($db_name)) {
            Schema::create($db_name, function (Blueprint $table) use ($columns) {
                $table->increments('id');

                foreach ($columns as $col) {
                    $table->text($col)->nullable();
                }

                $table->timestamps();
            });
        }

        // --- PROSES INSERT DATA (RIBUAN BARIS) ---
        if ($request->has('isi_kolom')) {
            $insert_data = [];
            $now = now();

            // Ambil daftar kolom asli dari input agar indeks tetap sejajar meski ada kolom 'id' di file Excel
            $rawColumns = array_map(function ($col) {
                return strtolower(str_replace(' ', '_', trim($col)));
            }, $request->nama_kolom);

            foreach ($request->isi_kolom as $row_values) {
                $row_entry = [];
                $has_value = false;

                foreach ($rawColumns as $index => $col_name) {
                    if (empty($col_name) || in_array($col_name, ['id', 'created_at', 'updated_at'])) {
                        continue;
                    }

                    $val = $row_values[$index] ?? null;
                    $row_entry[$col_name] = $val;

                    if ($val !== null && $val !== '') {
                        $has_value = true;
                    }
                }

                if ($has_value) {
                    $row_entry['created_at'] = $now;
                    $row_entry['updated_at'] = $now;
                    $insert_data[] = $row_entry;
                }
            }

            // Gunakan CHUNK INSERT (per 500 baris) agar tidak membebani server/database
            if (! empty($insert_data)) {
                foreach (array_chunk($insert_data, 500) as $chunk) {
                    DB::table($db_name)->insert($chunk);
                }
            }
        }

        // --- UPDATE DATA AGENDA ---
        $agenda->update([
            'judul_rilis' => $request->judul_rilis,
            'deskripsi' => $request->deskripsi ?? $datasets->deskripsi,
            'metadata' => $filename,
            'db_datasets' => $db_name,
            'status' => '1',
            'status_verifikasi' => 'APPROVED',
            'alasan' => null,
            'updated_at' => now(),
        ]);

        // --- INSERT / UPDATE KE TBL_METADATA ---
        DB::table('tbl_metadata')->updateOrInsert(
            [
                'id_datasets' => $agenda->datasets_id,
                'agenda_datasets_id' => $agenda->id,
            ],
            [
                'pengukuran_datasets' => $request->pengukuran_datasets,
                'tingkat_penyajian_datasets' => $request->tingkat_penyajian_datasets,
                'cakupan_datasets' => $request->cakupan_datasets,
                'bidang' => $request->bidang,
                'penanggung_jawab' => $request->penanggung_jawab,
                'kontak_produsen' => $request->kontak_produsen,
                'kode_indikator' => $request->kode_indikator,
                'bidang_urusan' => $request->bidang_urusan,
                'satuan_datasets' => $request->satuan_datasets,
                'frekuensi_datasets' => $request->frekuensi_datasets,
                'dimensi_datasets' => $request->dimensi_datasets,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        return redirect()->route('datasets.agendaList')->with('success', 'Berhasil Merilis Data Bulan '.$agenda->bulan.'!');
    }
}
