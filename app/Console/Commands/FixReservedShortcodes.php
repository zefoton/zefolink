<?php

namespace App\Console\Commands;

use App\Models\Shortlink;
use App\Services\ShortcodeGenerator;
use Illuminate\Console\Command;

class FixReservedShortcodes extends Command
{
    protected $signature = 'zefolink:fix-reserved-codes {--dry-run : Show what would change without saving}';

    protected $description = 'Rename shortlinks whose code collides with an application page (they can never redirect)';

    public function handle(ShortcodeGenerator $codes): int
    {
        $dryRun = (bool) $this->option('dry-run');

        $broken = Shortlink::all()->filter(
            fn (Shortlink $link) => ShortcodeGenerator::isReserved($link->short_code)
        );

        if ($broken->isEmpty()) {
            $this->info('Tidak ada shortlink yang bentrok dengan halaman sistem.');

            return self::SUCCESS;
        }

        $rows = [];

        foreach ($broken as $link) {
            $replacement = $codes->suggestions($link->short_code, 1)[0];
            $rows[] = [$link->id, $link->short_code, $replacement, $link->original_url];

            if (! $dryRun) {
                $link->update(['short_code' => $replacement]);
                $link->regenerateQr();
            }
        }

        $this->table(['ID', 'Kode lama', 'Kode baru', 'Tujuan'], $rows);

        $this->{$dryRun ? 'warn' : 'info'}($dryRun
            ? count($rows).' shortlink akan diganti (dry run — belum disimpan).'
            : count($rows).' shortlink diganti kodenya dan QR-nya dibuat ulang.');

        return self::SUCCESS;
    }
}
