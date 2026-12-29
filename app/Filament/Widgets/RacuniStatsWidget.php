<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\PonudaResource;
use App\Filament\Resources\RacunResource;
use App\Models\Ponuda;
use App\Models\Racun;
use Filament\Widgets\Widget;

/**
 * Kartice Ponude / Izdani računi / Plaćeno / Neplaćeno: ukupni broj i iznos + stupci po mjesecima tekuće godine.
 * Mjesec bez podataka prikazuje se kao blijedi sivi stupac, pa se graf popunjava kako dolaze mjeseci.
 */
class RacuniStatsWidget extends Widget
{
    protected static ?int $sort = 1;

    protected static string $view = 'filament.widgets.kartice-mjeseci';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $tvrtkaId = filament()->getTenant()?->id;
        $godina = (int) now()->year;

        $racuni = Racun::where('tvrtka_id', $tvrtkaId)->get(['datum_izdavanja', 'ukupno', 'placen_at']);
        $ponude = Ponuda::where('tvrtka_id', $tvrtkaId)->get(['datum_izdavanja', 'ukupno']);

        $kartica = function (string $naslov, $zapisi, string $boja, string $ikona, string $url, string $opis = '') use ($godina) {
            $mjeseci = array_fill(1, 12, 0.0);
            $broj = array_fill(1, 12, 0);
            foreach ($zapisi as $z) {
                if ($z->datum_izdavanja && (int) $z->datum_izdavanja->year === $godina) {
                    $m = (int) $z->datum_izdavanja->month;
                    $mjeseci[$m] += (float) $z->ukupno;
                    $broj[$m]++;
                }
            }

            return [
                'naslov' => $naslov,
                'broj' => $zapisi->count(),
                'iznos' => (float) $zapisi->sum('ukupno'),
                'opis' => $opis,
                'boja' => $boja,
                'ikona' => $ikona,
                'url' => $url,
                'mjeseci' => $mjeseci,
                'brojMjesec' => $broj,
            ];
        };

        $placeni = $racuni->whereNotNull('placen_at');
        $neplaceni = $racuni->whereNull('placen_at');

        return [
            'godina' => $godina,
            'trenutni' => (int) now()->month,
            'kartice' => [
                $kartica('Ponude', $ponude, '#8b5cf6', 'heroicon-o-document-duplicate', PonudaResource::getUrl('index')),
                $kartica('Izdani računi', $racuni, '#0ea5e9', 'heroicon-o-document-text',
                    RacunResource::getUrl('index', ['tableFilters' => null])),
                $kartica('Plaćeno', $placeni, '#22c55e', 'heroicon-o-check-circle',
                    RacunResource::getUrl('index', ['tableFilters' => ['placeni' => ['isActive' => true]]])),
                $kartica('Neplaćeno', $neplaceni, $neplaceni->count() > 0 ? '#ef4444' : '#94a3b8', 'heroicon-o-clock',
                    RacunResource::getUrl('index', ['tableFilters' => ['neplaceni' => ['isActive' => true]]])),
            ],
        ];
    }
}
