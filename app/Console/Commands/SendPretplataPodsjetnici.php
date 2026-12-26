<?php

namespace App\Console\Commands;

use App\Models\Pretplata;
use App\Models\TvrtkaPostavke;
use App\Services\PretplataPodsjetnikService;
use Illuminate\Console\Command;

class SendPretplataPodsjetnici extends Command
{
    protected $signature = 'pretplate:podsjetnici';

    protected $description = 'Šalje podsjetnik klijentima čije pretplate uskoro ističu (s ponudom i barkodom za uplatu)';

    public function handle(): void
    {
        $poslano = 0;

        TvrtkaPostavke::whereNotNull('pretplate_dani_upozorenja')->each(function (TvrtkaPostavke $postavke) use (&$poslano) {
            $tvrtka = $postavke->tvrtka;

            if (! $tvrtka) {
                return;
            }

            $dani = array_filter(
                array_map('trim', explode(',', $postavke->pretplate_dani_upozorenja ?? '30,15,1')),
                fn ($d) => is_numeric($d) && $d > 0
            );

            foreach ($dani as $dan) {
                $dan = (int) $dan;

                Pretplata::where('tvrtka_id', $tvrtka->id)
                    ->where('status', 'aktivna')
                    ->whereDate('datum_isteka', now()->addDays($dan)->toDateString())
                    ->with(['klijent', 'stavke', 'tvrtka'])
                    ->each(function (Pretplata $pretplata) use ($postavke, $dan, &$poslano) {
                        try {
                            if (PretplataPodsjetnikService::posalji($pretplata, $dan, $postavke)) {
                                $poslano++;
                                $this->line("Poslan podsjetnik: {$pretplata->klijent->naziv} ({$pretplata->klijent->email}) — za {$dan} dana");
                            }
                        } catch (\Throwable $e) {
                            $this->error("Greška za {$pretplata->klijent?->naziv}: ".$e->getMessage());
                        }
                    });
            }
        });

        $this->info("Ukupno poslano: {$poslano}");
    }
}
