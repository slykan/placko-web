{{-- Gornja traka: trenutni paket korisnika + gumb za nadogradnju (Starter → Pro, Pro → Business) --}}
@php
    $korisnik = auth()->user();
    $paket = $korisnik?->paket();
@endphp
@if ($paket && ! \App\Support\Aplikacija::bezCijena())   {{-- iPhone aplikacija: bez oznake paketa (vraća se zajedno s cijenama) --}}
    @php
        $sljedeci = match ($paket) {
            \App\Enums\Plan::Starter => 'Pro',
            \App\Enums\Plan::Pro => 'Business',
            default => null,
        };
        $boje = match ($paket) {
            \App\Enums\Plan::Starter => ['#f3f4f6', '#374151', '#d1d5db'],
            \App\Enums\Plan::Pro => ['#e3f6f3', '#1f7a6f', '#9fdcd2'],
            default => ['#fef3c7', '#92400e', '#fcd34d'],
        };
        $do = $paket !== \App\Enums\Plan::Starter && $korisnik->plan_do ? $korisnik->plan_do->format('d.m.Y.') : null;
    @endphp
    <div style="display:flex;align-items:center;gap:6px;margin-inline-end:4px;">
        <span title="Vaš paket{{ $do ? ' (vrijedi do '.$do.')' : '' }}"
              style="display:inline-flex;align-items:center;gap:4px;white-space:nowrap;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600;background:{{ $boje[0] }};color:{{ $boje[1] }};border:1px solid {{ $boje[2] }};">
            <span class="paket-oznaka-rijec">Paket:</span> {{ $paket->label() }}@if ($do)<span class="paket-oznaka-rijec" style="font-weight:400;"> do {{ $do }}</span>@endif
        </span>
        @if ($sljedeci && ! \App\Support\Aplikacija::ios())   {{-- iPhone: bez nadogradnje (App Store 3.1.1) --}}
            <a href="{{ url('/kontakt?tema=nadogradnja&paket='.$sljedeci) }}"
               title="Nadogradi na {{ $sljedeci }} – naplata godišnje, 2 mjeseca gratis"
               style="display:inline-flex;align-items:center;gap:4px;white-space:nowrap;padding:4px 12px;border-radius:999px;font-size:12px;font-weight:700;background:#2ba99b;color:#fff;text-decoration:none;box-shadow:0 1px 2px rgba(0,0,0,.12);">
                ⬆ <span class="paket-oznaka-rijec">Nadogradi na</span> {{ $sljedeci }}
            </a>
        @endif
    </div>
    <style>@media (max-width: 640px) { .paket-oznaka-rijec { display: none; } }</style>
@endif
