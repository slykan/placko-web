<?php

namespace App\Console\Commands;

use App\Filament\Resources\RacunResource;
use App\Mail\EracunOdbijenMail;
use App\Models\Racun;
use App\Models\TvrtkaPostavke;
use App\Services\EracunService;
use App\Support\MobilePush;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/** Prati što je kupac napravio s poslanim eRačunom; kad ga odbije, vlasnicima tvrtke ide mail i push s razlogom i napomenom. */
class EracunStatusPoslanih extends Command
{
    protected $signature = 'eracun:status-poslanih {--dana=60}';

    protected $description = 'Dohvati status poslanih eRačuna kod kupca (prihvaćen / odbijen) i javi odbijanje';

    public function handle(): int
    {
        $postavke = TvrtkaPostavke::where('eracun_aktivan', true)->whereNotNull('eracun_jks_uuid')->get()->keyBy('tvrtka_id');
        if ($postavke->isEmpty()) {
            return self::SUCCESS;
        }

        $racuni = Racun::whereIn('tvrtka_id', $postavke->keys())
            ->whereNotNull('poslan_eracun_at')
            ->where('poslan_eracun_at', '>=', now()->subDays((int) $this->option('dana')))
            ->where(fn ($q) => $q->whereNull('eracun_status')->orWhereNotIn('eracun_status', EracunService::ZAVRSNI_STATUSI))
            ->with(['tvrtka.users', 'klijent'])
            ->get();

        foreach ($racuni as $r) {
            try {
                $stari = $r->eracun_status;
                $novi = EracunService::osvjeziStatusPoslanog($r, $postavke[$r->tvrtka_id]);
            } catch (Throwable $e) {
                $this->warn($r->broj.': '.$e->getMessage());

                continue;
            }
            $this->line($r->broj.': '.($novi ?? '?'));

            if ($novi === 'REJECTED' && $stari !== 'REJECTED') {
                $this->javiOdbijanje($r);
            }
        }

        return self::SUCCESS;
    }

    private function javiOdbijanje(Racun $r): void
    {
        try {
            $link = RacunResource::getUrl('index', tenant: $r->tvrtka);
        } catch (Throwable) {
            $link = url('/');
        }
        $razlog = EracunService::razlogOdbijanjaTekst($r->eracun_status_razlog);
        $tekst = ($r->klijent?->naziv ?? 'Kupac').' je odbio račun '.$r->broj
            .($razlog ? ' ('.$razlog.')' : '')
            .($r->eracun_status_napomena ? ': '.Str::limit($r->eracun_status_napomena, 200) : '');

        foreach ($r->tvrtka->users as $u) {
            if ($u->email) {
                try {
                    Mail::to($u->email)->send(new EracunOdbijenMail($r, $link));
                } catch (Throwable $e) {
                    Log::error('eRačun odbijen: mail nije poslan: '.$e->getMessage());
                }
            }
            MobilePush::korisniku($u, '⚠️ eRačun odbijen', $tekst, $link);
        }
    }
}
