<?php

namespace App\Console\Commands;

use App\Models\Racun;
use App\Models\TvrtkaPostavke;
use App\Services\EracunService;
use Illuminate\Console\Command;

/** Fiskalizacija 2.0: jednom dnevno dohvati status fiskalizacije eRačuna poslanih u zadnjih 30 dana. */
class EracunFiskalizacijaStatus extends Command
{
    protected $signature = 'eracun:fisk-status {--dana=30}';

    protected $description = 'Provjeri status fiskalizacije poslanih eRačuna (FINA middleware)';

    public function handle(): int
    {
        $postavke = TvrtkaPostavke::where('eracun_aktivan', true)->whereNotNull('eracun_jks_uuid')->get()->keyBy('tvrtka_id');
        if ($postavke->isEmpty()) {
            return self::SUCCESS;
        }

        $racuni = Racun::whereIn('tvrtka_id', $postavke->keys())
            ->whereNotNull('poslan_eracun_at')
            ->where('poslan_eracun_at', '>=', now()->subDays((int) $this->option('dana')))
            ->where(fn ($q) => $q->whereNull('eracun_fisk_status')->orWhere('eracun_fisk_status', '!=', 'FISKALIZIRAN'))
            ->where(fn ($q) => $q->whereNull('eracun_fisk_provjeren_at')->orWhere('eracun_fisk_provjeren_at', '<', now()->subHours(20)))
            ->with('tvrtka')
            ->get();

        foreach ($racuni as $r) {
            try {
                $rez = EracunService::provjeriFiskalizaciju($r, $postavke[$r->tvrtka_id]);
                $this->line($r->broj . ': ' . ($rez['status'] ?? '?'));
            } catch (\Throwable $e) {
                $this->warn($r->broj . ': ' . $e->getMessage());
            }
        }

        return self::SUCCESS;
    }
}
