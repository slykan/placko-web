<x-filament-widgets::widget>
    @php
        $slova = range(1, 12);
        $naziviMj = ['siječanj', 'veljača', 'ožujak', 'travanj', 'svibanj', 'lipanj', 'srpanj', 'kolovoz', 'rujan', 'listopad', 'studeni', 'prosinac'];
        // visine blijedih stupaca dok mjesec nema podataka (samo ukras)
        $sjena = [34, 48, 40, 58, 46, 66, 52, 62, 50, 72, 60, 78];
        $eur = fn ($v) => number_format($v, 2, ',', '.') . ' €';
    @endphp
    <style>
        .pl-kartice { display: grid; gap: 1rem; grid-template-columns: 1fr; }
        @media (min-width: 640px) { .pl-kartice { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1280px) { .pl-kartice { grid-template-columns: repeat(4, minmax(0, 1fr)); } .pl-kartice.pl-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .pl-kartica { display: block; color: inherit; text-decoration: none; border-radius: .75rem; padding: 1.1rem 1.25rem 1rem; background: #fff;
            box-shadow: 0 1px 2px rgba(0,0,0,.05); outline: 1px solid rgba(3,7,18,.06); transition: box-shadow .15s; }
        .pl-kartica:hover { box-shadow: 0 4px 14px rgba(0,0,0,.08); }
        .dark .pl-kartica { background: rgb(17 24 39); outline-color: rgba(255,255,255,.1); }
        .pl-kartica .pl-naslov { font-size: .875rem; color: #6b7280; display: flex; justify-content: space-between; align-items: center; }
        .pl-kartica .pl-broj { font-size: 1.9rem; font-weight: 700; line-height: 1.1; margin-top: .35rem; }
        .pl-kartica .pl-iznos { font-size: .875rem; margin-top: .2rem; font-weight: 500; }
        .pl-graf { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 4px; align-items: end; height: 56px; margin-top: .9rem; }
        .pl-graf span { display: block; border-radius: 3px 3px 1px 1px; min-height: 3px; }
        .pl-mj { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: 4px; margin-top: 4px;
            font-size: 10px; text-align: center; color: #9ca3af; }
        .pl-mj b { color: #374151; }
        .dark .pl-mj b { color: #e5e7eb; }
        @keyframes pl-rast { from { transform: scaleY(0); } to { transform: scaleY(1); } }
        .pl-graf span.pl-pun { transform-origin: bottom; animation: pl-rast .6s ease-out both; }
    </style>

    <div class="pl-kartice pl-{{ count($kartice) }}">
        @foreach ($kartice as $k)
            @php
                $max = max($k['mjeseci']) ?: 0;
                // kartica može dati svoje razdoblje (npr. idućih 12 mjeseci): oznake, nazivi i indeks tekućeg mjeseca
                $ozn = $k['oznake'] ?? $slova;
                $naz = $k['nazivi'] ?? array_map(fn ($n) => $n . ' ' . $godina . '.', $naziviMj);
                $tek = $k['tekuci'] ?? $trenutni;
            @endphp
            <a href="{{ $k['url'] }}" class="pl-kartica">
                <div class="pl-naslov">
                    <span>{{ $k['naslov'] }}</span>
                    <x-filament::icon :icon="$k['ikona']" style="width:1.15rem;height:1.15rem;color:{{ $k['boja'] }}" />
                </div>
                <div class="pl-broj">{{ $k['broj'] }}</div>
                <div class="pl-iznos" style="color: {{ $k['boja'] }}">{{ ($k['opis'] ?? '') !== '' ? $k['opis'] : $eur($k['iznos']) }}</div>

                <div class="pl-graf" aria-label="{{ $k['naslov'] }} po mjesecima">
                    @foreach ($k['mjeseci'] as $m => $v)
                        @if ($v > 0)
                            <span class="pl-pun" title="{{ $naz[$m - 1] }}: {{ $k['brojMjesec'][$m] }} · {{ $eur($v) }}"
                                  style="height: {{ max(8, round($v / $max * 100)) }}%; background: {{ $k['boja'] }}; animation-delay: {{ ($m - 1) * 40 }}ms"></span>
                        @else
                            <span title="{{ $naz[$m - 1] }}: nema"
                                  style="height: {{ ($max > 0 && $m <= $tek) ? 5 : $sjena[$m - 1] }}%; background: {{ $m <= $tek ? 'rgba(148,163,184,.30)' : 'rgba(148,163,184,.15)' }}"></span>
                        @endif
                    @endforeach
                </div>
                <div class="pl-mj">
                    @foreach ($ozn as $i => $s)
                        @if ($i + 1 === $tek)<b>{{ $s }}</b>@else<span>{{ $s }}</span>@endif
                    @endforeach
                </div>
            </a>
        @endforeach
    </div>
</x-filament-widgets::widget>
