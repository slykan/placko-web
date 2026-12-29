<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\PretplataResource;
use App\Models\Pretplata;
use Filament\Widgets\Widget;

/**
 * Kartice pretplata u istom izgledu kao računi: broj + stupci po mjesecima tekuće godine.
 * Aktivne po mjesecu početka, "Ističu" po mjesecu isteka (raspored obnova), neaktivne/istekle po mjesecu isteka.
 */
class PretplateStatsWidget extends Widget
{
    protected static ?int $sort = 2;

    protected static string $view = 'filament.widgets.kartice-mjeseci';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $tvrtkaId = filament()->getTenant()?->id;
        $godina = (int) now()->year;

        $sve = Pretplata::where('tvrtka_id', $tvrtkaId)->get(['status', 'datum_pocetka', 'datum_isteka', 'ukupno']);
        $aktivne = $sve->where('status', 'aktivna');
        $uskoro = $aktivne->filter(fn ($p) => $p->datum_isteka && $p->datum_isteka->lte(now()->addDays(30)->endOfDay()));
        $neaktivne = $sve->where('status', 'neaktivna');
        $istekle = $sve->where('status', 'istekla');
        $neIs = $neaktivne->concat($istekle);

        $poMjesecima = function ($zapisi, string $polje) use ($godina) {
            $iznos = array_fill(1, 12, 0.0);
            $broj = array_fill(1, 12, 0);
            foreach ($zapisi as $z) {
                $d = $z->{$polje};
                if ($d && (int) $d->year === $godina) {
                    $iznos[(int) $d->month] += (float) $z->ukupno;
                    $broj[(int) $d->month]++;
                }
            }

            return [$iznos, $broj];
        };

        $kartica = function (string $naslov, $zapisi, string $polje, string $boja, string $ikona, string $url, string $opis) use ($poMjesecima) {
            [$iznos, $broj] = $poMjesecima($zapisi, $polje);

            return [
                'naslov' => $naslov, 'broj' => $zapisi->count(), 'iznos' => (float) $zapisi->sum('ukupno'),
                'opis' => $opis, 'boja' => $boja, 'ikona' => $ikona, 'url' => $url,
                'mjeseci' => $iznos, 'brojMjesec' => $broj,
            ];
        };

        $obnove = $poMjesecima($aktivne, 'datum_isteka');
        $eur = fn ($v) => number_format($v, 2, ',', '.') . ' €';

        return [
            'godina' => $godina,
            'trenutni' => (int) now()->month,
            'kartice' => [
                $kartica('Aktivne pretplate', $aktivne, 'datum_pocetka', '#22c55e', 'heroicon-o-arrow-path',
                    PretplataResource::getUrl('index', ['tableFilters' => ['status' => ['value' => 'aktivna']]]),
                    $eur($aktivne->sum('ukupno')) . ' / period'),
                // graf: kad ističu aktivne pretplate (obnove) kroz godinu
                array_merge($kartica('Ističu za 30 dana', $uskoro, 'datum_isteka', $uskoro->count() > 0 ? '#f59e0b' : '#94a3b8',
                    'heroicon-o-exclamation-triangle',
                    PretplataResource::getUrl('index', ['tableFilters' => ['istice' => ['isActive' => true]]]),
                    $uskoro->count() > 0 ? 'Potrebna obnova · ' . $eur($uskoro->sum('ukupno')) : 'Nema obnova u idućih 30 dana')
                    , ['mjeseci' => $obnove[0], 'brojMjesec' => $obnove[1]]),
                $kartica('Neaktivne / Istekle', $neIs, 'datum_isteka', '#94a3b8', 'heroicon-o-x-circle',
                    PretplataResource::getUrl('index', ['tableFilters' => ['neaktivne_istekle' => ['isActive' => true]]]),
                    $neaktivne->count() . ' neaktivnih · ' . $istekle->count() . ' isteklih'),
            ],
        ];
    }
}
