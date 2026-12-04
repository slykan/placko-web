<?php

namespace App\Support;

/**
 * KPD 2025 (Klasifikacija proizvoda po djelatnostima) — šifre razine 6 iz config/kpd.php
 * (generira tools/kpd/generiraj.php iz DZS KLASUS-a, s izmjenama od 01.01.2027.).
 * Fiskalizacija 2.0: svaka stavka eRačuna mora imati KPD šifru (najmanje 6 znamenki).
 */
class Kpd
{
    public static function sve(): array
    {
        return config('kpd', []);
    }

    public static function valjana(?string $sifra): bool
    {
        return $sifra !== null && isset(static::sve()[$sifra]);
    }

    public static function naziv(?string $sifra): ?string
    {
        return $sifra ? (static::sve()[$sifra] ?? null) : null;
    }

    public static function oznaka(?string $sifra): ?string
    {
        $naziv = static::naziv($sifra);

        return $naziv ? $sifra . ' – ' . $naziv : $sifra;
    }

    /** Pretraga po šifri (s točkama ili bez) ili po riječima iz naziva; najviše $limit rezultata [šifra => "šifra – naziv"]. */
    public static function pretrazi(?string $upit, int $limit = 50): array
    {
        $upit = trim(mb_strtolower((string) $upit));
        if ($upit === '') {
            return [];
        }
        $samoZnamenke = preg_replace('/\D/', '', $upit);
        $rijeci = preg_split('/\s+/u', $upit);
        $rez = [];
        foreach (static::sve() as $sifra => $naziv) {
            $pogodak = ($samoZnamenke !== '' && preg_match('/^[\d.\s]+$/', $upit) && str_starts_with(str_replace('.', '', $sifra), $samoZnamenke));
            if (! $pogodak) {
                $tekst = mb_strtolower($naziv);
                $pogodak = true;
                foreach ($rijeci as $r) {
                    if (! str_contains($tekst, $r)) {
                        $pogodak = false;
                        break;
                    }
                }
            }
            if ($pogodak) {
                $rez[$sifra] = $sifra . ' – ' . $naziv;
                if (count($rez) >= $limit) {
                    break;
                }
            }
        }

        return $rez;
    }
}
