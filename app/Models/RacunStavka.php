<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RacunStavka extends Model
{
    protected $table = 'racun_stavke';

    protected $fillable = [
        'racun_id',
        'usluga_id',
        'naziv',
        'opis',
        'kpd',
        'jedinica_mjere',
        'kolicina',
        'cijena',
        'rabat_posto',
        'pdv_stopa',
        'ukupno',
        'redni_broj',
    ];

    protected $casts = [
        'kolicina'   => 'decimal:3',
        'cijena'     => 'decimal:2',
        'rabat_posto'=> 'decimal:2',
        'pdv_stopa'  => 'decimal:2',
        'ukupno'     => 'decimal:2',
    ];

    /** KPD šifra s usluge ako stavka nema svoju (računi iz ponuda, pretplata, radnih naloga). */
    protected static function booted(): void
    {
        static::saving(function (RacunStavka $s) {
            if (! $s->kpd && $s->usluga_id) {
                $s->kpd = Usluga::whereKey($s->usluga_id)->value('kpd');
            }
        });
    }

    public function racun(): BelongsTo
    {
        return $this->belongsTo(Racun::class);
    }

    public function usluga(): BelongsTo
    {
        return $this->belongsTo(Usluga::class);
    }
}
