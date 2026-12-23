{{--
    Reklama na dnu stranice aplikacije — samo Starter paket (User::vidiReklame()).
    Google AdSense jedinica kad je postavljen ADSENSE_APP_SLOT, inače naš banner za prelazak na Pro.
    U Android aplikaciji (WebView, UA "PlackoNative") uvijek naš banner: AdSense u WebViewu
    nije dopušten bez registracije WebViewa u Google Mobile Ads SDK-u.
--}}
@php
    $korisnik = auth()->user();
    $prikazi = $korisnik && $korisnik->vidiReklame() && ! \App\Support\Aplikacija::ios();   // iPhone: bez reklama i poziva na Pro
    $slot = config('services.adsense.app_slot');
    $uAplikaciji = str_contains((string) request()->userAgent(), 'PlackoNative');
    $google = $prikazi && $slot && ! $uAplikaciji && app()->isProduction();
    $proCijena = collect(config('cjenik.planovi'))->firstWhere('naziv', 'Pro')['cijena_prikaz'] ?? '4,99 €';
@endphp
@if ($prikazi)
<div class="placko-reklama" style="margin-top:2rem;border-top:1px solid rgba(148,163,184,.25);padding-top:1rem;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:.75rem;margin-bottom:.4rem;font-size:.7rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;">
        <span>Reklama</span>
        <a href="/kontakt?paket=Pro" style="text-transform:none;letter-spacing:0;color:#2ba99b;font-weight:600;">Ukloni reklame →</a>
    </div>
    @if ($google)
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ config('services.adsense.client') }}" crossorigin="anonymous"></script>
        <ins class="adsbygoogle"
             style="display:block;min-height:90px"
             data-ad-client="{{ config('services.adsense.client') }}"
             data-ad-slot="{{ $slot }}"
             data-ad-format="auto"
             data-full-width-responsive="true"></ins>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
    @else
        <a href="/kontakt?paket=Pro" style="display:flex;align-items:center;gap:1rem;padding:1rem 1.25rem;border-radius:.75rem;background:linear-gradient(135deg,#2ba99b,#1f7f75);color:#fff;text-decoration:none;flex-wrap:wrap;">
            <span style="font-size:1.6rem;line-height:1;">✨</span>
            <span style="flex:1;min-width:12rem;">
                <strong style="display:block;font-size:1rem;">Plačko Pro — bez reklama</strong>
                <span style="font-size:.85rem;opacity:.9;">Radni nalozi i zaposlenici, više tvrtki i podrška e-mailom za {{ $proCijena }}/mj.</span>
            </span>
            <span style="background:#fff;color:#1f7f75;font-weight:700;font-size:.85rem;padding:.5rem .9rem;border-radius:.5rem;white-space:nowrap;">Prijeđi na Pro</span>
        </a>
    @endif
</div>
@endif
