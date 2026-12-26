<?php

namespace App\Console\Commands;

use App\Models\Click;
use App\Models\Shortlink;
use Illuminate\Console\Command;

class PruneExpiredShortlinks extends Command
{
    protected $signature = 'zefolink:prune-expired {--grace=30 : Days to keep an expired anonymous link before deleting}';

    protected $description = 'Delete anonymous shortlinks that expired long ago, along with their click rows';

    public function handle(): int
    {
        $cutoff = now()->subDays((int) $this->option('grace'));

        $links = Shortlink::query()
            ->whereNull('user_id')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', $cutoff)
            ->pluck('id');

        if ($links->isEmpty()) {
            $this->info('Tidak ada link anonim kedaluwarsa untuk dibersihkan.');

            return self::SUCCESS;
        }

        $clicks = Click::where('link_type', 'shortlink')->whereIn('link_id', $links)->delete();
        $deleted = Shortlink::whereIn('id', $links)->delete();

        $this->info("{$deleted} link anonim kedaluwarsa dihapus beserta {$clicks} baris klik.");

        return self::SUCCESS;
    }
}
