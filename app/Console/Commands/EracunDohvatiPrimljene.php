<?php

namespace App\Console\Commands;

use App\Filament\Resources\UlazniEracunResource;
use App\Mail\UlazniEracuniMail;
use App\Models\TvrtkaPostavke;
use App\Models\UlazniEracun;
use App\Services\EracunService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Svako jutro dohvati primljene eRačune s FINA-e (kao gumb "Dohvati s FINA-e" u URA)
 * za svaku tvrtku s uključenim eRačunom; o novima javi korisnicima tvrtke mailom.
 */
class EracunDohvatiPrimljene extends Command
{
    protected $signature = 'eracun:dohvati-primljene {--bez-maila}';

    protected $description = 'Dohvati primljene eRačune s FINA-e za sve tvrtke s uključenim eRačunom';

    public function handle(): int
    {
        $sve = TvrtkaPostavke::where('eracun_aktivan', true)->whereNotNull('eracun_middleware_url')->with('tvrtka.users')->get();

        foreach ($sve as $postavke) {
            $tvrtka = $postavke->tvrtka;
            if (! $tvrtka) {
                continue;
            }
            $zadnjiId = (int) UlazniEracun::where('tvrtka_id', $tvrtka->id)->max('id');

            try {
                $rez = EracunService::dohvatiPrimljene($postavke);
            } catch (Throwable $e) {
                // npr. certifikat nije povezan s tvrtkom na FINA-i – ne ruši ostale tvrtke
                Log::warning("eRačun dohvat ({$tvrtka->naziv}): ".$e->getMessage());
                $this->warn("{$tvrtka->naziv}: {$e->getMessage()}");

                continue;
            }
            $this->line("{$tvrtka->naziv}: pronađeno {$rez['ukupno']}, novih {$rez['novi']}");

            if ($rez['novi'] < 1 || $this->option('bez-maila')) {
                continue;
            }

            $novi = UlazniEracun::where('tvrtka_id', $tvrtka->id)->where('id', '>', $zadnjiId)->orderBy('id')->get();
            $primatelji = $tvrtka->users->pluck('email')->filter()->unique()->values()->all();
            if (! $primatelji || $novi->isEmpty()) {
                continue;
            }

            try {
                $link = UlazniEracunResource::getUrl('index', tenant: $tvrtka);
            } catch (Throwable) {
                $link = url('/');
            }

            try {
                Mail::to($primatelji)->send(new UlazniEracuniMail($tvrtka, $novi, $link));
            } catch (Throwable $e) {
                Log::error("eRačun dohvat ({$tvrtka->naziv}): mail nije poslan: ".$e->getMessage());
            }
        }

        return self::SUCCESS;
    }
}
