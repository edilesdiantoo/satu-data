<?php

namespace App\Console\Commands;

use App\Models\BPS;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SyncBpsCommand extends Command
{
    protected $signature = 'bps:sync';

    protected $description = 'Sinkronisasi otomatis daftar tabel statistik BPS Provinsi Jambi (domain 1500)';

    public function handle()
    {
        $domain = '1500';
        $apiKey = '5e8e48bcb594103813c4182cce2017ae';
        $page = 1;
        $totalPages = 1;
        $synced = 0;

        $this->info('Memulai sinkronisasi data BPS Provinsi Jambi...');

        do {
            $listUrl = "https://webapi.bps.go.id/v1/api/list/domain/{$domain}/model/var/page/{$page}/key/{$apiKey}/";
            $response = Http::withoutVerifying()->timeout(20)->get($listUrl);

            if (! $response->successful()) {
                $this->error("Gagal mengambil halaman {$page} dari WebAPI BPS.");
                break;
            }

            $json = $response->json();
            $meta = $json['data'][0] ?? null;
            $rows = $json['data'][1] ?? [];

            if ($meta && isset($meta['pages'])) {
                $totalPages = (int) $meta['pages'];
            }

            foreach ($rows as $row) {
                $varId = $row['var_id'] ?? null;
                if (! $varId) {
                    continue;
                }

                // Format URL persis seperti hasil tombol </> JSON di web BPS (index ke-14 = 'key')
                $detailEndpoint = "https://webapi.bps.go.id/v1/api/list/model/data/lang/ind/domain/{$domain}/var/{$varId}/key/{$apiKey}/";

                BPS::updateOrCreate(
                    ['link_api' => $detailEndpoint],
                    [
                        'judul' => $row['title'] ?? '-',
                        'kategori' => $row['sub_name'] ?? null,
                        'sub_kategori' => $row['subcsa_name'] ?? null,
                    ]
                );

                $synced++;
            }

            $this->line("Halaman {$page}/{$totalPages} selesai ({$synced} data diproses)...");
            $page++;
        } while ($page <= $totalPages);

        $this->info("Sinkronisasi selesai! Total {$synced} tabel statistik BPS berhasil diperbarui.");

        return Command::SUCCESS;
    }
}
