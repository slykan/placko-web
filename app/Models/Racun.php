<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Racun extends Model
{
    protected $table = 'racuni';

    protected $fillable = [
        'tvrtka_id',
        'klijent_id',
        'broj',
        'redni_broj',
        'godina',
        'datum_izdavanja',
        'vrijeme_izdavanja',
        'datum_dospijeca',
        'datum_isporuke',
        'mjesto_izdavanja',
        'nacin_placanja',
        'napomena',
        'status',
        'placen_at',
        'arhiviran_at',
        'zki',
        'jir',
        'fiskaliziran_at',
        'poslan_eracun_at',
        'eracun_poruka_id',
        'eracun_fina_id',
        'eracun_fisk_status',
        'eracun_fiskaliziran_at',
        'eracun_status',
        'eracun_status_razlog',
        'eracun_status_napomena',
        'eracun_status_at',
        'eracun_fisk_poruka',
        'eracun_fisk_provjeren_at',
        'naplata_prijavljena_at',
        'naplata_iznos',
        'naplata_datum',
        'naplata_nacin',
        'naplata_greska',
        'ukupno_osnovica',
        'ukupno_rabat',
        'ukupno_pdv',
        'ukupno',
    ];

    protected $casts = [
        'datum_izdavanja' => 'date',
        'datum_dospijeca' => 'date',
        'datum_isporuke'  => 'date',
        'placen_at'        => 'datetime',
        'arhiviran_at'     => 'datetime',
        'fiskaliziran_at'  => 'datetime',
        'poslan_eracun_at' => 'datetime',
        'eracun_status_at' => 'datetime',
        'eracun_fiskaliziran_at' => 'datetime',
        'eracun_fisk_provjeren_at' => 'datetime',
        'naplata_prijavljena_at' => 'datetime',
        'naplata_datum' => 'date',
        'naplata_iznos' => 'decimal:2',
    ];

    public static function generiraBroj(int $tvrtkaId): array
    {
        $godina = now()->year;
        $zadnji = static::where('tvrtka_id', $tvrtkaId)
            ->where('godina', $godina)
            ->max('redni_broj') ?? 0;

        $redni = max($zadnji + 1, static::pocetniBroj($tvrtkaId, $godina));

        return [
            'redni_broj' => $redni,
            'godina'     => $godina,
            'broj'       => "{$redni}-1-{$godina}",
        ];
    }

    /**
     * Početni broj iz Postavki (nastavak numeracije iz drugog programa) — vrijedi
     * samo za godinu za koju je upisan; inače 1.
     */
    public static function pocetniBroj(int $tvrtkaId, int $godina): int
    {
        $postavke = TvrtkaPostavke::where('tvrtka_id', $tvrtkaId)->first();

        return $postavke && $postavke->racun_pocetni_godina === $godina
            ? max(1, (int) $postavke->racun_pocetni_broj)
            : 1;
    }

    public function izracunajUkupno(): void
    {
        $osnovica = 0;
        $rabat    = 0;
        $pdv      = 0;

        foreach ($this->stavke as $stavka) {
            $brutoStavka = (float) $stavka->cijena * (float) $stavka->kolicina;
            $rabatIznos  = $brutoStavka * ((float) $stavka->rabat_posto / 100);
            $neto        = $brutoStavka - $rabatIznos;
            $pdvIznos    = $neto * (((float) ($stavka->pdv_stopa ?? 0)) / 100);

            $osnovica += $brutoStavka;
            $rabat    += $rabatIznos;
            $pdv      += $pdvIznos;
        }

        $this->update([
            'ukupno_osnovica' => round($osnovica, 2),
            'ukupno_rabat'    => round($rabat, 2),
            'ukupno_pdv'      => round($pdv, 2),
            'ukupno'          => round($osnovica - $rabat + $pdv, 2),
        ]);
    }

    public function tvrtka(): BelongsTo
    {
        return $this->belongsTo(Tvrtka::class);
    }

    public function klijent(): BelongsTo
    {
        return $this->belongsTo(Klijent::class);
    }

    public function stavke(): HasMany
    {
        return $this->hasMany(RacunStavka::class)->orderBy('redni_broj');
    }
}
