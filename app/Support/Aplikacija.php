<?php

namespace App\Support;

/**
 * Plačko u mobilnoj aplikaciji (User-Agent „PlackoNative/x Android|iOS”).
 * U iPhone aplikaciji nema cijena paketa, nadogradnje ni reklama (App Store 3.1.1 / 3.1.3: paketi se kupuju samo na webu).
 */
class Aplikacija
{
    public static function da(): bool
    {
        return str_contains((string) request()->userAgent(), 'PlackoNative/');
    }

    public static function ios(): bool
    {
        return self::da() && str_contains((string) request()->userAgent(), 'iOS');
    }

    /**
     * Sakrij cijene i pakete na javnim stranicama (naslovna, novosti, FAQ, kontakt).
     * 24.12.2026.: samo u iPhone aplikaciji (App Review). Za vraćanje cijena u iOS aplikaciji: return false.
     */
    public static function bezCijena(): bool
    {
        return self::ios();
    }

    /**
     * Bez otvaranja novih računa i tvrtki (App Store 3.1.1, odbijeno 29.12.2026.): u iPhone/iPad aplikaciji
     * nema registracije, dodavanja tvrtke ni novog računa preko Google/Apple prijave – samo prijava u postojeći račun.
     */
    public static function bezRegistracije(): bool
    {
        return self::ios();
    }

    public static function android(): bool
    {
        return self::da() && ! self::ios();
    }
}
