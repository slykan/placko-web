<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TvrtkaPostavke extends Model
{
    protected $table = 'tvrtka_postavke';

    protected $fillable = [
        'tvrtka_id',
        'smtp_host',
        'smtp_port',
        'smtp_user',
        'smtp_pass',
        'smtp_sigurnost',
        'smtp_from_name',
        'smtp_from_email',
        'pretplate_dani_upozorenja',
        'pretplate_email_predlozak',
        'pretplate_email_subject',
        'pretplate_email_cc',
        'pretplate_salji_ponudu',
        'racun_email_predlozak',
        'fina_cert_putanja',
        'fina_cert_lozinka',
        'fis_prostor_oznaka',
        'fis_uredaj_oznaka',
        'fiskalizacija_aktivna',
        'fiskalizacija_demo',
        'eracun_aktivan',
        'eracun_demo',
        'eracun_middleware_url',
        'eracun_jks_uuid',
        'eracun_cert_putanja',
        'eracun_cert_lozinka',
        'eracun_api_url',
        'zaliha_dozvoli_negativnu',
        'racun_pocetni_broj',
        'racun_pocetni_godina',
    ];

    protected $casts = [
        'fina_cert_lozinka' => 'encrypted',
        'fiskalizacija_aktivna' => 'boolean',
        'fiskalizacija_demo' => 'boolean',
        'eracun_cert_lozinka' => 'encrypted',
        'eracun_aktivan' => 'boolean',
        'eracun_demo' => 'boolean',
        'eracun_provjereno_at' => 'datetime',
        'zaliha_dozvoli_negativnu' => 'boolean',
        'pretplate_salji_ponudu' => 'boolean',
        'racun_pocetni_broj' => 'integer',
        'racun_pocetni_godina' => 'integer',
    ];

    protected $hidden = ['smtp_pass'];

    /** Isti middleware za sve tvrtke (config/services.php); stupac u bazi samo iznimno nadjačava adresu. */
    public function getEracunMiddlewareUrlAttribute(?string $vrijednost): string
    {
        return $vrijednost ?: (string) config('services.eracun.middleware_url');
    }

    public function tvrtka(): BelongsTo
    {
        return $this->belongsTo(Tvrtka::class);
    }
}
