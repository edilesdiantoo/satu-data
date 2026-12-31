<?php

namespace App\Http\Controllers\OPD;

use App\Http\Controllers\Controller;
use App\Models\AgendaDataset;
use App\Models\Datasets;
use App\Models\Opd;
use App\Models\Sektor;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class OpdRencanaTerbitController extends Controller
{
    private array $daftarBulan = [
        'Januari' => 31,
        'Februari' => 29,
        'Maret' => 31,
        'April' => 30,
        'Mei' => 31,
        'Juni' => 30,
        'Juli' => 31,
        'Agustus' => 31,
        'September' => 30,
        'Oktober' => 31,
        'November' => 30,
        'Desember' => 31,
    ];

    private function getOpdDatasetIds(): array
    {
        $user = Auth::user();
        $namaOpd = DB::table('tbl_opd')->where('id', $user->id_opd)->value('nama_opd');

        return Datasets::where(function ($query) use ($user, $namaOpd) {
            if ($namaOpd) {
                $query->where('nama_opd', $namaOpd);
            }
            $query->orWhere('diupload_oleh', $user->id);
        })->pluck('id')->toArray();
    }

    public function index(Request $request)
    {
        $datasetIds = $this->getOpdDatasetIds();
        $tahunFilter = $request->get('tahun');

        // Ambil dataset milik OPD yang memiliki rencana terbit (agendas), mirip tampilan Admin
        $datasets = Datasets::with(['agendas' => function ($query) use ($tahunFilter) {
            if ($tahunFilter) {
                $query->where('tahun', $tahunFilter);
            }
        }])
            ->whereIn('id', $datasetIds)
            ->whereHas('agendas', function ($query) use ($tahunFilter) {
                if ($tahunFilter) {
                    $query->where('tahun', $tahunFilter);
                }
            })
            ->latest()
            ->get();

        $users = User::all();

        $myDatasets = Datasets::whereIn('id', $datasetIds)
            ->orderBy('judul', 'asc')
            ->get(['id', 'judul', 'tahun_datasets']);

        $daftarTahun = AgendaDataset::whereIn('datasets_id', $datasetIds)
            ->select('tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        $daftarBulan = $this->daftarBulan;

        return view('opd.rencana-terbit.index', compact(
            'datasets',
            'users',
            'myDatasets',
            'daftarTahun',
            'tahunFilter',
            'daftarBulan'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'datasets_id' => 'required',
            'bulan' => 'required|in:'.implode(',', array_keys($this->daftarBulan)),
            'tanggal' => 'required|integer|min:1|max:31',
            'tahun' => 'required|integer|min:1980|max:'.(date('Y') + 5),
        ]);

        $datasetIds = $this->getOpdDatasetIds();
        if (! in_array($request->datasets_id, $datasetIds)) {
            return redirect()->back()->with('toast_error', 'Dataset tidak valid atau bukan milik OPD Anda.');
        }

        $maxHari = $this->daftarBulan[$request->bulan];
        if ((int) $request->tanggal > $maxHari) {
            return redirect()->back()->with('toast_error', "Tanggal maksimal untuk bulan {$request->bulan} adalah {$maxHari}.");
        }

        $sudahAda = AgendaDataset::where('datasets_id', $request->datasets_id)
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->exists();

        if ($sudahAda) {
            return redirect()->back()->with('toast_error', 'Rencana terbit untuk dataset pada bulan dan tahun tersebut sudah ada.');
        }

        AgendaDataset::create([
            'datasets_id' => $request->datasets_id,
            'tanggal' => (int) $request->tanggal,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'status' => '0',
        ]);

        return redirect()->route('opdrencana-terbit.index')->with('success', 'Rencana terbit berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'bulan' => 'required|in:'.implode(',', array_keys($this->daftarBulan)),
            'tanggal' => 'required|integer|min:1|max:31',
            'tahun' => 'required|integer|min:1980|max:'.(date('Y') + 5),
        ]);

        $datasetIds = $this->getOpdDatasetIds();
        $agenda = AgendaDataset::where('id', $id)
            ->whereIn('datasets_id', $datasetIds)
            ->firstOrFail();

        $maxHari = $this->daftarBulan[$request->bulan];
        if ((int) $request->tanggal > $maxHari) {
            return redirect()->back()->with('toast_error', "Tanggal maksimal untuk bulan {$request->bulan} adalah {$maxHari}.");
        }

        $agenda->update([
            'bulan' => $request->bulan,
            'tanggal' => (int) $request->tanggal,
            'tahun' => $request->tahun,
        ]);

        return redirect()->route('opdrencana-terbit.index')->with('success', 'Rencana terbit berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $datasetIds = $this->getOpdDatasetIds();
        $agenda = AgendaDataset::where('id', $id)
            ->whereIn('datasets_id', $datasetIds)
            ->firstOrFail();

        $datasetUtama = Datasets::find($agenda->datasets_id);

        // 1. Hapus tabel database khusus bulan rilis ini (jika bukan tabel utama dataset)
        if (! empty($agenda->db_datasets)) {
            if ($datasetUtama && $agenda->db_datasets !== $datasetUtama->db_datasets) {
                if (Schema::hasTable($agenda->db_datasets)) {
                    Schema::drop($agenda->db_datasets);
                }
            } elseif ($datasetUtama && $agenda->db_datasets === $datasetUtama->db_datasets) {
                // Jika ini adalah rilis bulan pertama yang memakai tabel utama, cukup kosongkan isinya agar struktur tabel induk tetap aman
                if (Schema::hasTable($agenda->db_datasets)) {
                    DB::table($agenda->db_datasets)->truncate();
                }
            }
        }

        // 2. Hapus file PDF metadata khusus bulan rilis ini jika ada (selama bukan file metadata dataset utama)
        if (! empty($agenda->metadata) && (! $datasetUtama || $agenda->metadata !== $datasetUtama->metadata)) {
            $metaPath = public_path('assets/metadata/'.$agenda->metadata);
            if (File::exists($metaPath)) {
                File::delete($metaPath);
            }
        }

        // 3. Hapus record metadata khusus agenda ini
        DB::table('tbl_metadata')->where('agenda_datasets_id', $agenda->id)->delete();

        // 4. Reset data rilis di tbl_agenda_datasets tanpa menghapus jadwal tanggal/bulan/tahunnya
        $agenda->update([
            'judul_rilis' => null,
            'deskripsi' => null,
            'metadata' => null,
            'db_datasets' => null,
            'status' => '0',
            'updated_at' => now(),
        ]);

        return redirect()->route('opdrencana-terbit.index')
            ->with('success', 'Data rilis bulan '.$agenda->bulan.' berhasil dihapus. Jadwal rilis tetap tersimpan.');
    }

    public function rilis(Request $request, string $id)
    {
        $datasetIds = $this->getOpdDatasetIds();
        if (! in_array($id, $datasetIds)) {
            return redirect()->route('opdrencana-terbit.index')->with('toast_error', 'Akses ditolak.');
        }

        $datasets = Datasets::findOrFail($id);
        $agenda_id = $request->query('agenda_id');
        $agenda = AgendaDataset::where('id', $agenda_id)->where('datasets_id', $id)->firstOrFail();
        $metadata = DB::table('tbl_metadata')->where('id_datasets', $datasets->id)->first();
        $opd = Opd::all();
        $users = User::where('id', $datasets->diupload_oleh)->first();
        $sektor = Sektor::all();
        $main_sektor = DB::table('tbl_main_sektor')->get();

        return view('opd.rencana-terbit.rilis', compact(
            'datasets',
            'agenda',
            'agenda_id',
            'opd',
            'users',
            'metadata',
            'sektor',
            'main_sektor'
        ));
    }

    public function prosesRilis(Request $request, $agenda_id)
    {
        $request->validate([
            'judul_rilis' => 'required|max:255',
            'nama_kolom' => 'required|array|min:1',
        ]);

        $datasetIds = $this->getOpdDatasetIds();
        $agenda = AgendaDataset::where('id', $agenda_id)
            ->whereIn('datasets_id', $datasetIds)
            ->firstOrFail();

        // Buat nama tabel baru khusus untuk bulan rilis ini (maksimal 64 karakter untuk MySQL)
        $judul = Str::slug($request->judul_rilis);
        $explode_judul = explode('-', $judul);
        $prefix = Str::limit(implode('_', array_slice($explode_judul, 0, 3)), 45, '');
        $hash = Str::random(5);
        $db_name = strtolower(trim($prefix, '_').'_'.$hash);

        $filename = null;
        if ($request->hasFile('metadata')) {
            $filename = time().'.'.$request->metadata->extension();
            $request->metadata->move(public_path('assets/metadata'), $filename);
        }

        $columns = array_map(function ($col) {
            return strtolower(str_replace(' ', '_', trim($col)));
        }, $request->nama_kolom);

        if (! Schema::hasTable($db_name)) {
            Schema::create($db_name, function (Blueprint $table) use ($columns) {
                $table->increments('id');
                foreach ($columns as $col) {
                    if (! empty($col) && $col !== 'id') {
                        $table->text($col)->nullable();
                    }
                }
                $table->timestamps();
            });
        }

        if ($request->has('isi_kolom')) {
            $insert_data = [];
            $now = now();

            foreach ($request->isi_kolom as $row_values) {
                $row_entry = [];
                $has_value = false;

                foreach ($columns as $index => $col_name) {
                    if ($col_name === 'id') {
                        continue;
                    }
                    $val = $row_values[$index] ?? null;
                    $row_entry[$col_name] = $val;
                    if (! empty($val)) {
                        $has_value = true;
                    }
                }

                if ($has_value) {
                    $row_entry['created_at'] = $now;
                    $row_entry['updated_at'] = $now;
                    $insert_data[] = $row_entry;
                }
            }

            if (! empty($insert_data)) {
                foreach (array_chunk($insert_data, 500) as $chunk) {
                    DB::table($db_name)->insert($chunk);
                }
            }
        }

        // Update baris bulan rilis ini menjadi status '1' (View) dengan db_datasets barunya
        $agenda->update([
            'judul_rilis' => $request->judul_rilis,
            'deskripsi' => $request->deskripsi,
            'metadata' => $filename,
            'db_datasets' => $db_name,
            'status' => '1',
            'updated_at' => now(),
        ]);

        DB::table('tbl_metadata')->insert([
            'id_datasets' => $agenda->datasets_id,
            'agenda_datasets_id' => $agenda_id,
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
        ]);

        return redirect()->route('opdrencana-terbit.index')->with('success', 'Berhasil Merilis Data Bulan '.$agenda->bulan.'!');
    }

    public function detailRilis(Request $request, $agenda_id)
    {
        $datasetIds = $this->getOpdDatasetIds();
        $agenda = AgendaDataset::where('id', $agenda_id)
            ->whereIn('datasets_id', $datasetIds)
            ->firstOrFail();

        $datasets = Datasets::findOrFail($agenda->datasets_id);

        // Ambil metadata khusus agenda ini, jika belum ada (rilis bulan pertama) ambil dari metadata dataset induk
        $metadata = DB::table('tbl_metadata')->where('agenda_datasets_id', $agenda->id)->first();
        if (! $metadata) {
            $metadata = DB::table('tbl_metadata')
                ->where('id_datasets', $datasets->id)
                ->whereNull('agenda_datasets_id')
                ->first() ?? DB::table('tbl_metadata')->where('id_datasets', $datasets->id)->first();
        }

        // Ambil nama tabel database milik agenda bulan ini (fallback ke db_datasets utama jika kosong)
        $nama_table = ! empty($agenda->db_datasets) ? $agenda->db_datasets : $datasets->db_datasets;
        $columns = [];
        $rows = [];

        if (! empty($nama_table) && Schema::hasTable($nama_table)) {
            $allColumns = Schema::getColumnListing($nama_table);
            $columns = array_values(array_diff($allColumns, ['id', 'created_at', 'updated_at']));
            $rows = DB::table($nama_table)->get();
        }

        $opd = Opd::all();
        $sektor = Sektor::all();
        $main_sektor = DB::table('tbl_main_sektor')->get();
        $isEditMode = $request->query('mode') === 'edit';

        return view('opd.rencana-terbit.detail-rilis', compact(
            'datasets',
            'agenda',
            'metadata',
            'columns',
            'rows',
            'opd',
            'sektor',
            'main_sektor',
            'isEditMode'
        ));
    }

    public function updateRilis(Request $request, $agenda_id)
    {
        $request->validate([
            'judul_rilis' => 'required|max:255',
            'nama_kolom' => 'required|array|min:1',
            'metadata' => 'nullable|mimes:pdf|max:5048',
        ]);

        $datasetIds = $this->getOpdDatasetIds();
        $agenda = AgendaDataset::where('id', $agenda_id)
            ->whereIn('datasets_id', $datasetIds)
            ->firstOrFail();

        $datasets = Datasets::findOrFail($agenda->datasets_id);

        // Tangani upload file PDF metadata jika OPD menggantinya
        $filename = $agenda->metadata;
        if ($request->hasFile('metadata')) {
            if (! empty($filename) && $filename !== $datasets->metadata) {
                $oldPath = public_path('assets/metadata/'.$filename);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }
            $filename = time().'.'.$request->metadata->extension();
            $request->metadata->move(public_path('assets/metadata'), $filename);
        }

        // Bersihkan nama kolom
        $columns = array_values(array_filter(array_map(function ($col) {
            return strtolower(str_replace(' ', '_', trim($col)));
        }, $request->nama_kolom), function ($col) {
            return ! empty($col) && $col !== 'id' && $col !== 'created_at' && $col !== 'updated_at';
        }));

        if (count($columns) !== count(array_unique($columns))) {
            return redirect()->back()->with('toast_error', 'Nama kolom tidak boleh ada yang sama!');
        }

        $db_name = ! empty($agenda->db_datasets) ? $agenda->db_datasets : $datasets->db_datasets;

        // Jika belum punya tabel sendiri, buatkan tabel baru
        if (empty($db_name) || ! Schema::hasTable($db_name)) {
            $judul = Str::slug($request->judul_rilis);
            $explode_judul = explode('-', $judul);
            $prefix = Str::limit(implode('_', array_slice($explode_judul, 0, 3)), 45, '');
            $hash = Str::random(5);
            $db_name = strtolower(trim($prefix, '_').'_'.$hash);

            Schema::create($db_name, function (Blueprint $table) use ($columns) {
                $table->increments('id');
                foreach ($columns as $col) {
                    $table->text($col)->nullable();
                }
                $table->timestamps();
            });
        } else {
            // Sesuaikan struktur kolom jika ada penambahan atau penghapusan kolom saat edit
            $existingCols = array_diff(Schema::getColumnListing($db_name), ['id', 'created_at', 'updated_at']);
            $colsToDrop = array_diff($existingCols, $columns);
            $colsToAdd = array_diff($columns, $existingCols);

            if (! empty($colsToDrop)) {
                Schema::table($db_name, function (Blueprint $table) use ($colsToDrop) {
                    $table->dropColumn(array_values($colsToDrop));
                });
            }

            if (! empty($colsToAdd)) {
                Schema::table($db_name, function (Blueprint $table) use ($colsToAdd) {
                    foreach ($colsToAdd as $col) {
                        $table->text($col)->nullable();
                    }
                });
            }

            // Kosongkan isi lama sebelum diisi data hasil edit/upload terbaru
            DB::table($db_name)->truncate();
        }

        // Masukkan baris data terbaru ke tabel
        if ($request->has('isi_kolom')) {
            $insert_data = [];
            $now = now();
            $hasTimestamps = Schema::hasColumn($db_name, 'created_at');

            foreach ($request->isi_kolom as $row_values) {
                $row_entry = [];
                $has_value = false;

                foreach ($columns as $index => $col_name) {
                    $val = $row_values[$index] ?? null;
                    $row_entry[$col_name] = $val;
                    if ($val !== null && $val !== '') {
                        $has_value = true;
                    }
                }

                if ($has_value) {
                    if ($hasTimestamps) {
                        $row_entry['created_at'] = $now;
                        $row_entry['updated_at'] = $now;
                    }
                    $insert_data[] = $row_entry;
                }
            }

            if (! empty($insert_data)) {
                foreach (array_chunk($insert_data, 500) as $chunk) {
                    DB::table($db_name)->insert($chunk);
                }
            }
        }

        // Update record agenda bulan ini
        $agenda->update([
            'deskripsi' => $request->deskripsi,
            'metadata' => $filename,
            'db_datasets' => $db_name,
            'status' => '1',
            'updated_at' => now(),
        ]);

        // Simpan atau perbarui metadata khusus agenda ini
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
                'updated_at' => now(),
            ]
        );

        return redirect()->route('opdrencana-terbit.detail', $agenda->id)
            ->with('success', 'Data rilis bulan '.$agenda->bulan.' berhasil diperbarui!');
    }
}
