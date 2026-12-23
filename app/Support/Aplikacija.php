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

    public static function android(): bool
    {
        return self::da() && ! self::ios();
    }
}
