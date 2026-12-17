{{--
    Upute za korištenje (App\Support\Upute): sadržaj s pretragom + odjeljak za svaku stavku izbornika.
    Koristi se u aplikaciji (Pomoć i podrška) i javno na /upute. Stilovi su ovdje (.upute), jer Filament nema Tailwind klase stranice.
    $dodatno = dodatne stavke sadržaja [id => naslov] (npr. FINA i eRačun odjeljci ispod).
--}}
@php($grupe = \App\Support\Upute::grupe())
<style>
    .upute { --u-p: #2ba99b; --u-pl: #e6f6f4; --u-tekst: #1f2937; --u-siva: #6b7280; --u-rub: #e5e7eb; color: var(--u-tekst); }
    .upute a { color: var(--u-p); font-weight: 600; }
    .upute-traka { background: #fff; border: 1px solid var(--u-rub); border-radius: .75rem; padding: 1.25rem 1.5rem; margin-bottom: 1.5rem; }
    .upute-trazi { width: 100%; padding: .65rem .9rem; border: 1px solid var(--u-rub); border-radius: .6rem; font-size: .95rem; background: #f9fafb; color: var(--u-tekst); }
    .upute-trazi:focus { outline: 2px solid var(--u-p); outline-offset: 1px; background: #fff; }
    .upute-sadrzaj { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: .5rem; margin-top: 1rem; padding: 0; list-style: none; }
    .upute-sadrzaj a { display: flex; align-items: center; justify-content: space-between; gap: .5rem; height: 100%; padding: .55rem .8rem; border: 1px solid var(--u-rub); border-radius: .6rem; background: #f9fafb; font-weight: 600; color: #374151; text-decoration: none; font-size: .88rem; line-height: 1.3; transition: background .15s, border-color .15s, color .15s; }
    .upute-sadrzaj a::after { content: "→"; color: var(--u-p); font-weight: 700; flex: none; }
    .upute-sadrzaj a:hover { background: var(--u-pl); border-color: var(--u-p); color: #134e4a; }
    .upute-grupa { font-size: .75rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: var(--u-p); margin: 2rem 0 .75rem; }
    .upute-odjeljak { background: #fff; border: 1px solid var(--u-rub); border-radius: .75rem; padding: 1.5rem 2rem; margin-bottom: 1.25rem; scroll-margin-top: 90px; }
    .upute-odjeljak h2 { font-size: 1.1rem; font-weight: 700; margin: 0; }
    .upute-zaglavlje { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem .75rem; margin-bottom: .75rem; }
    .upute-paket { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #92400e; background: #fef3c7; border-radius: 999px; padding: .15rem .6rem; }
    .upute-gdje { font-size: .82rem; color: var(--u-siva); margin: 0 0 .75rem; }
    .upute-uvod { line-height: 1.7; margin: 0 0 1rem; color: #374151; }
    .upute-koraci { margin: 0; padding-left: 1.4rem; line-height: 1.75; color: #374151; }
    .upute-koraci li { margin-bottom: .45rem; padding-left: .2rem; }
    .upute-koraci li::marker { color: var(--u-p); font-weight: 700; }
    .upute-savjeti { margin-top: 1rem; background: var(--u-pl); border-radius: .6rem; padding: .85rem 1.1rem; }
    .upute-savjeti p { margin: 0 0 .35rem; font-size: .9rem; line-height: 1.6; color: #134e4a; }
    .upute-savjeti p:last-child { margin-bottom: 0; }
    .upute-nema { display: none; color: var(--u-siva); padding: 1rem 0; }
    @media (max-width: 640px) { .upute-odjeljak, .upute-traka { padding: 1.1rem 1.15rem; } }
</style>

<div class="upute" data-upute>
    <div class="upute-traka">
        <label for="upute-trazi" style="font-weight:700; display:block; margin-bottom:.5rem;">Pretraži upute</label>
        <input id="upute-trazi" type="search" class="upute-trazi" placeholder="npr. fiskalizacija, storno, KPD, SMTP, primka…" autocomplete="off" data-upute-trazi>
        <ul class="upute-sadrzaj" aria-label="Sadržaj uputa">
            @foreach (\App\Support\Upute::odjeljci() as $o)
                <li><a href="#{{ $o['id'] }}">{{ $o['naslov'] }}</a></li>
            @endforeach
            @foreach ($dodatno ?? [] as $id => $naslov)
                <li><a href="#{{ $id }}">{{ $naslov }}</a></li>
            @endforeach
        </ul>
    </div>

    <p class="upute-nema" data-upute-nema>Nema uputa za taj pojam. Pokušajte drugom riječi ili nam pišite.</p>

    @foreach ($grupe as $grupa => $odjeljci)
        <p class="upute-grupa" data-upute-grupa>{{ $grupa }}</p>
        @foreach ($odjeljci as $o)
            <section id="{{ $o['id'] }}" class="upute-odjeljak" data-upute-odjeljak>
                <div class="upute-zaglavlje">
                    <h2>{{ $o['naslov'] }}</h2>
                    @if ($o['paket'])<span class="upute-paket">{{ $o['paket'] }}</span>@endif
                </div>
                @if ($o['izbornik'])
                    <p class="upute-gdje">U izborniku: <strong>{{ $o['izbornik'] }}</strong></p>
                @endif
                <p class="upute-uvod">{!! $o['uvod'] !!}</p>
                <ol class="upute-koraci">
                    @foreach ($o['koraci'] as $k)
                        <li>{!! $k !!}</li>
                    @endforeach
                </ol>
                @if ($o['savjeti'])
                    <div class="upute-savjeti">
                        @foreach ($o['savjeti'] as $s)
                            <p>💡 {!! $s !!}</p>
                        @endforeach
                    </div>
                @endif
            </section>
        @endforeach
    @endforeach
</div>

<script>
// Pretraga uputa: skriva odjeljke (i FINA/eRačun kartice s data-upute-odjeljak) koji ne sadrže upisani pojam
(() => {
    const korijen = document.querySelector('[data-upute]');
    if (! korijen) return;
    const polje = korijen.querySelector('[data-upute-trazi]'), nema = korijen.querySelector('[data-upute-nema]');
    const norm = (s) => s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/g, 'd');
    polje.addEventListener('input', () => {
        const q = norm(polje.value.trim());
        let vidljivih = 0;
        document.querySelectorAll('[data-upute-odjeljak]').forEach((o) => {
            const ok = ! q || norm(o.textContent).includes(q);
            o.style.display = ok ? '' : 'none';
            if (ok) vidljivih++;
        });
        document.querySelectorAll('[data-upute-grupa]').forEach((g) => g.style.display = q ? 'none' : '');
        nema.style.display = vidljivih ? 'none' : 'block';
    });
})();
</script>
