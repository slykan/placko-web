<?php

namespace App\Services;

use App\Models\Klijent;
use App\Models\Ponuda;
use App\Models\Racun;
use App\Models\Tvrtka;
use Le\PDF417\PDF417;
use Le\PDF417\Renderer\ImageRenderer;

class Hub3Service
{
    public static function generirajString(Racun $racun): string
    {
        return static::zaPodatke($racun->tvrtka, $racun->klijent, (float) $racun->ukupno, (string) $racun->broj, 'Uplata prema racunu '.$racun->broj);
    }

    /** HUB3 podaci za uplatu po ponudi (npr. obnova pretplate). Poziv na broj = broj ponude. */
    public static function generirajStringZaPonudu(Ponuda $ponuda): string
    {
        return static::zaPodatke($ponuda->tvrtka, $ponuda->klijent, (float) $ponuda->ukupno, (string) $ponuda->broj, 'Uplata po ponudi '.$ponuda->broj);
    }

    public static function zaPodatke(Tvrtka $tvrtka, ?Klijent $klijent, float $ukupno, string $poziv, string $opis): string
    {
        $iznos = str_pad(
            str_replace(['.', ','], '', number_format($ukupno, 2, '.', '')),
            15,
            '0',
            STR_PAD_LEFT
        );

        $primatelj_ime = mb_substr(static::ascii($tvrtka->naziv ?? ''), 0, 25);
        $primatelj_ulica = mb_substr(static::ascii($tvrtka->adresa ?? ''), 0, 25);
        $primatelj_mjesto = mb_substr(static::ascii(trim(($tvrtka->po_broj ?? '').' '.($tvrtka->mjesto ?? ''))), 0, 27);
        $iban = preg_replace('/\s+/', '', $tvrtka->iban ?? '');
        $opis = mb_substr(static::ascii($opis), 0, 35);

        $platitelj_ime = mb_substr(static::ascii($klijent?->naziv ?? ''), 0, 30);
        $platitelj_ulica = mb_substr(static::ascii($klijent?->adresa ?? ''), 0, 27);
        $platitelj_mjesto = mb_substr(static::ascii(trim(($klijent?->po_broj ?? '').' '.($klijent?->mjesto ?? ''))), 0, 27);

        return implode("\n", [
            'HRVHUB30',
            'EUR',
            $iznos,
            $platitelj_ime,
            $platitelj_ulica,
            $platitelj_mjesto,
            $primatelj_ime,
            $primatelj_ulica,
            $primatelj_mjesto,
            $iban,
            $tvrtka->pnb ?? 'HR00',
            $poziv,
            '',
            $opis,
        ])."\n";
    }

    private static function ascii(string $s): string
    {
        return strtr($s, [
            'š' => 's', 'Š' => 'S',
            'č' => 'c', 'Č' => 'C',
            'ć' => 'c', 'Ć' => 'C',
            'ž' => 'z', 'Ž' => 'Z',
            'đ' => 'd', 'Đ' => 'D',
        ]);
    }

    public static function generirajBarkodBase64(Racun $racun): string
    {
        return 'data:image/png;base64,'.base64_encode(static::png(static::generirajString($racun)));
    }

    /** PNG barkod (PDF417) za "Slikaj i plati" iz HUB3 teksta. */
    public static function png(string $hub3String): string
    {
        $pdf417 = new PDF417;
        $data = $pdf417->encode($hub3String);
        $render = new ImageRenderer([
            'scale' => 3,
            'ratio' => 3,
            'padding' => 10,
        ]);

        return (string) $render->render($data);
    }
}
