<?php

namespace App\Services;

use App\Models\Ponuda;
use App\Models\Pretplata;
use Illuminate\Support\Facades\DB;

/**
 * Ponuda za obnovu pretplate, koja ide u privitku podsjetnika (PDF s barkodom "Slikaj i plati").
 * Za isti period se radi jednom: podsjetnici 30, 15 i 1 dan prije isteka šalju istu ponudu.
 */
class PretplataPonudaService
{
    public static function zaPretplatu(Pretplata $pretplata): Ponuda
    {
        $pretplata->loadMissing(['stavke.usluga', 'tvrtka', 'klijent']);

        $postojeca = Ponuda::where('pretplata_id', $pretplata->id)->latest('id')->first();
        if ($postojeca && round((float) $postojeca->ukupno, 2) === round((float) $pretplata->ukupno, 2)) {
            return $postojeca->load(['stavke', 'tvrtka', 'klijent']);
        }

        return DB::transaction(function () use ($pretplata) {
            $tvrtka = $pretplata->tvrtka;
            $od = $pretplata->datum_isteka->copy()->addDay();
            $do = $pretplata->sljedeciDatum();
            $napomena = trim('Obnova pretplate za razdoblje '.$od->format('d.m.Y.').' – '.$do->format('d.m.Y.').'. '.($tvrtka->napomena ?? ''));

            $ponuda = Ponuda::create([
                ...Ponuda::generiraBroj($tvrtka->id),
                'tvrtka_id' => $tvrtka->id,
                'klijent_id' => $pretplata->klijent_id,
                'pretplata_id' => $pretplata->id,
                'datum_izdavanja' => today(),
                'vrijeme_izdavanja' => now()->format('H:i'),
                'mjesto_izdavanja' => $tvrtka->mjesto,
                'valjanost_dana' => max(8, (int) today()->diffInDays($pretplata->datum_isteka) + 1),
                'rok_ispostave' => 'Nastavak usluge od '.$od->format('d.m.Y.'),
                'napomena' => $napomena,
            ]);

            foreach ($pretplata->stavke->values() as $i => $stavka) {
                $neto = (float) $stavka->cijena * (float) $stavka->kolicina;
                $ponuda->stavke()->create([
                    'usluga_id' => $stavka->usluga_id,
                    'naziv' => $stavka->naziv,
                    'opis' => $stavka->opis,
                    'jedinica_mjere' => $stavka->usluga?->jedinica_mjere ?: 'kom',
                    'kolicina' => $stavka->kolicina,
                    'cijena' => $stavka->cijena,
                    'rabat_posto' => 0,
                    'pdv_stopa' => $stavka->pdv_stopa,
                    'ukupno' => round($neto * (1 + (float) ($stavka->pdv_stopa ?? 0) / 100), 2),
                    'redni_broj' => $i + 1,
                ]);
            }

            if ($pretplata->stavke->isEmpty()) {
                $ponuda->stavke()->create([
                    'naziv' => $pretplata->opis ?: 'Obnova pretplate',
                    'jedinica_mjere' => 'kom', 'kolicina' => 1, 'cijena' => $pretplata->ukupno,
                    'rabat_posto' => 0, 'ukupno' => $pretplata->ukupno, 'redni_broj' => 1,
                ]);
            }

            $ponuda->load('stavke');
            $ponuda->izracunajUkupno();

            return $ponuda->load(['stavke', 'tvrtka', 'klijent']);
        });
    }
}
