<x-filament-panels::page>

<div style="max-width: 860px;">

@php
    $kartica = 'background:#fff; border:1px solid #e5e7eb; border-radius:0.75rem; padding:1.5rem 2rem; margin-bottom:1.5rem;';
    $sivo = 'background:#f9fafb; border-radius:0.5rem; padding:1rem 1.25rem; margin-bottom:1rem;';
    $gumb = 'display:inline-flex; align-items:center; gap:0.4rem; padding:0.5rem 1rem; border-radius:0.5rem; text-decoration:none; font-size:0.875rem; font-weight:500;';
    $link = 'color:#2563eb; font-weight:600; text-decoration:underline;';
    $kod = 'background:#e5e7eb; padding:0.1rem 0.3rem; border-radius:0.25rem;';
    $ugovor = ['https://rdc.fina.hr/obrasci/UgovorAplikacijskieIDAS.pdf', 'https://rdc.fina.hr/obrasci/UgovorAplikacijskieIDAS_OSPD.pdf'];
    // popunjeni primjeri s izmišljenim podacima (public/primjeri/fina)
    $primjer = fn (string $datoteka) => '<a href="'.asset('primjeri/fina/'.$datoteka).'" target="_blank" rel="noopener" style="display:inline-block;margin-left:0.35rem;padding:0.05rem 0.5rem;border-radius:999px;background:#fef3c7;color:#92400e;font-size:0.78rem;font-weight:700;text-decoration:none;white-space:nowrap;">👁 primjer popunjavanja</a>';
@endphp

    {{-- FISKALIZACIJA --}}
    <div style="{{ $kartica }}">
        <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1rem;">
            <div style="background:#dcfce7; border-radius:0.5rem; padding:0.5rem;">
                <x-heroicon-o-document-check style="width:1.5rem; height:1.5rem; color:#16a34a;" />
            </div>
            <h2 style="font-size:1.1rem; font-weight:700; margin:0;">Certifikat za fiskalizaciju (FINA)</h2>
        </div>

        <p style="color:#374151; margin-bottom:1rem; line-height:1.7;">
            Za fiskalizaciju računa (gotovina, kartica, a od Fiskalizacije 2.0 i transakcijski računi) treba FINA certifikat za fiskalizaciju.
            To je datoteka <code style="{{ $kod }}">.p12</code> kojom Placko potpisuje račune prema Poreznoj upravi. Vrijedi 5 godina.
        </p>

        <div style="{{ $sivo }}">
            <p style="font-weight:600; margin-bottom:0.5rem;">1. Skinite i ispunite obrasce</p>
            <p style="color:#6b7280; font-size:0.85rem; margin:-0.2rem 0 0.5rem;">Uz svaki obrazac je <strong>primjer popunjavanja</strong> s izmišljenim podacima: upišite iste stvari, ali svoje.</p>
            <ul style="color:#374151; line-height:1.9; margin:0; padding-left:1.25rem;">
                <li><a href="https://rdc.fina.hr/obrasci/ZahtjevCertFiskal.pdf" target="_blank" rel="noopener" style="{{ $link }}">Zahtjev za izdavanje certifikata za fiskalizaciju</a> (1 primjerak) {!! $primjer('primjer-zahtjev-certifikat-fiskalizacija.pdf') !!}</li>
                <li><a href="{{ $ugovor[0] }}" target="_blank" rel="noopener" style="{{ $link }}">Ugovor o obavljanju usluga certificiranja za poslovne subjekte – aplikacijski certifikati</a> {!! $primjer('primjer-ugovor-aplikacijski-certifikati.pdf') !!}
                    (2 primjerka za poslovnicu; za online predaju <a href="{{ $ugovor[1] }}" target="_blank" rel="noopener" style="{{ $link }}">OSPD verzija</a>, 1 primjerak)</li>
                <li>Preslika osobne iskaznice (obje strane) ili putovnice osobe koja će biti <strong>skrbnik certifikata</strong> (kod obrta obično vlasnik)</li>
                <li>Dokaz o uplati naknade (vidi dolje)</li>
            </ul>
            <p style="color:#6b7280; font-size:0.85rem; margin:0.6rem 0 0;">
                Izvadak iz obrtnog ili sudskog registra ne treba: FINA podatke povlači iz registra sama. Treba ga samo ako vaš subjekt nije upisan u javni registar.
                Uz zahtjev birate i <strong>zaporku za opoziv</strong> certifikata: 8–15 slova i brojeva, bez kvačica i posebnih znakova (npr. <code style="{{ $kod }}">-</code> ili <code style="{{ $kod }}">!</code>).
            </p>
        </div>

        <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:0.5rem; padding:0.75rem 1rem; margin-bottom:1rem; font-size:0.875rem; color:#166534;">
            <strong>2. Uplatite naknadu prije predaje</strong>
            <ul style="margin:0.4rem 0 0 0; padding-left:1.25rem; line-height:1.9;">
                <li>Iznos: <strong>49,78 EUR</strong> (39,82 EUR + PDV), certifikat vrijedi 5 godina</li>
                <li>IBAN: <strong>HR4223900011100017042</strong> (Fina)</li>
                <li>Model: <strong>HR05</strong>, poziv na broj: <strong>7544103-OIB</strong> (npr. 7544103-12345678901, OIB obrta/tvrtke)</li>
            </ul>
            <p style="margin:0.5rem 0 0 0; color:#15803d;">Ako vaš obrt ili tvrtka nikad nije imao FINA certifikat, naknadno stiže i račun za jednokratnu registraciju u FINA PKI sustav: 10,62 EUR + PDV.</p>
        </div>

        <div style="{{ $sivo }}">
            <p style="font-weight:600; margin-bottom:0.5rem;">3. Predajte dokumente: poslovnica ili online</p>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(16rem, 1fr)); gap:0.75rem;">
                <div style="background:#fff; border:1px solid #e5e7eb; border-radius:0.5rem; padding:0.75rem 1rem;">
                    <p style="font-weight:600; margin:0 0 0.35rem;">U FINA poslovnici</p>
                    <ol style="color:#374151; line-height:1.8; margin:0; padding-left:1.1rem; font-size:0.9rem;">
                        <li>Isprintajte i vlastoručno potpišite obrasce (ugovor u 2 primjerka).</li>
                        <li>Skrbnik certifikata dolazi <strong>osobno, s osobnom iskaznicom</strong>.</li>
                        <li>Predajte obrasce, presliku osobne i dokaz o uplati.</li>
                    </ol>
                    <p style="color:#6b7280; font-size:0.82rem; margin:0.4rem 0 0;">Ako dokumente nosi netko drugi, skrbnik kasnije mora osobno podići aktivacijske podatke u FINA-i.</p>
                </div>
                <div style="background:#fff; border:1px solid #e5e7eb; border-radius:0.5rem; padding:0.75rem 1rem;">
                    <p style="font-weight:600; margin:0 0 0.35rem;">Online (OSPD)</p>
                    <ol style="color:#374151; line-height:1.8; margin:0; padding-left:1.1rem; font-size:0.9rem;">
                        <li>Ispunite PDF-ove na računalu (ugovor: OSPD verzija).</li>
                        <li>Potpišite ih <strong>kvalificiranim elektroničkim potpisom</strong> (npr. certifikat za potpis s osobne iskaznice ili FINA USB/kartica).</li>
                        <li>Predajte na <a href="https://ospd.fina.hr" target="_blank" rel="noopener" style="{{ $link }}">ospd.fina.hr</a> zajedno s dokazom o uplati.</li>
                    </ol>
                    <p style="color:#6b7280; font-size:0.82rem; margin:0.4rem 0 0;">Bez kvalificiranog e-potpisa online predaja ne ide: tada idite u poslovnicu.</p>
                </div>
            </div>
        </div>

        <div style="{{ $sivo }}">
            <p style="font-weight:600; margin-bottom:0.5rem;">4. Nakon predaje</p>
            <ol style="color:#374151; line-height:1.9; margin:0; padding-left:1.25rem;">
                <li>Skrbnik dobiva aktivacijske podatke: dio <strong>e-mailom</strong>, dio <strong>SMS-om</strong> (na e-mail i mobitel iz zahtjeva).</li>
                <li>Certifikat preuzimate na <a href="https://usercert.fina.hr" target="_blank" rel="noopener" style="{{ $link }}">usercert.fina.hr</a> i pritom zadajete lozinku za <code style="{{ $kod }}">.p12</code> datoteku. <strong>Zapamtite je.</strong></li>
                <li>U Placku: <strong>Postavke → Fiskalizacija</strong> uploadajte <code style="{{ $kod }}">.p12</code> i upišite tu lozinku.</li>
                <li><strong>Fiskalizacija radi odmah.</strong> Za eRačun pričekajte <strong>24 sata</strong> pa dodajte isti certifikat i u <strong>Postavke → eRačun</strong>.</li>
            </ol>
        </div>

        <div style="background:#fefce8; border:1px solid #fde68a; border-radius:0.5rem; padding:0.75rem 1rem; margin-bottom:1rem; font-size:0.875rem; color:#854d0e;">
            <strong>Trebate i eRačun?</strong> Isti certifikat vrijedi i za eRačun. U istom dolasku predajte još samo pristupnicu za Fina e-Račun (dolje).
        </div>

        <div style="display:flex; flex-wrap:wrap; gap:0.75rem;">
            <a href="https://www.fina.hr/poslovni-digitalni-certifikati/poslovni-certifikati-za-fiskalizaciju/izdavanje-certifikata-za-fiskalizaciju" target="_blank" rel="noopener" style="{{ $gumb }} background:#16a34a; color:#fff;">
                <x-heroicon-o-arrow-top-right-on-square style="width:1rem; height:1rem;" />
                FINA: certifikat za fiskalizaciju
            </a>
            <a href="https://www.fina.hr/poslovnice" target="_blank" rel="noopener" style="{{ $gumb }} background:#fff; color:#374151; border:1px solid #d1d5db;">
                <x-heroicon-o-map-pin style="width:1rem; height:1rem;" />
                Pronađi FINA poslovnicu
            </a>
            <a href="tel:08000080" style="{{ $gumb }} background:#fff; color:#374151; border:1px solid #d1d5db;">
                <x-heroicon-o-phone style="width:1rem; height:1rem;" />
                FINA podrška: 0800 0080
            </a>
        </div>
    </div>

    {{-- ERACUN --}}
    <div style="{{ $kartica }}">
        <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1rem;">
            <div style="background:#dbeafe; border-radius:0.5rem; padding:0.5rem;">
                <x-heroicon-o-envelope style="width:1.5rem; height:1.5rem; color:#2563eb;" />
            </div>
            <h2 style="font-size:1.1rem; font-weight:700; margin:0;">eRačun preko FINA-e</h2>
        </div>

        <p style="color:#374151; margin-bottom:1rem; line-height:1.7;">
            S Fiskalizacijom 2.0 računi između poslovnih subjekata idu kao eRačuni. Paušalisti ih moraju slati od <strong>1. siječnja 2027.</strong>
            Placko ih šalje i prima preko servisa <strong>Fina e-Račun</strong>.
        </p>

        <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:0.5rem; padding:0.75rem 1rem; margin-bottom:1rem; font-size:0.875rem; color:#166534;">
            <strong>Jedan certifikat za oboje.</strong> eRačun koristi isti FINA certifikat kao fiskalizacija, pa se novi ne vadi i ne plaća.
            Treba još samo <strong>pristupnica</strong>. Najlakše je predati je zajedno sa zahtjevom za certifikat.
        </div>

        <div style="{{ $sivo }}">
            <p style="font-weight:600; margin-bottom:0.5rem;">1. Ispunite pristupnicu</p>
            <p style="color:#374151; line-height:1.9; margin:0;"><a href="https://www.fina.hr/ngsite/content/download/9166/164444/1" target="_blank" rel="noopener" style="{{ $link }}">Pristupnica za internetski servis Fina e-Račun za poslovne subjekte</a> (1 primjerak) {!! $primjer('primjer-pristupnica-fina-eracun.pdf') !!}</p>
            <ul style="color:#374151; line-height:1.8; margin:0.4rem 0 0; padding-left:1.25rem; font-size:0.9rem;">
                <li><strong>Točka 4:</strong> označite <strong>Web servis</strong>, kao naziv aplikacije upišite <code style="{{ $kod }}">Placko</code> i dodajte e-mail tvrtke. Naziv poslužitelja (FQDN) ostavite prazno.</li>
                <li><strong>Točka 5:</strong> označite <strong>Potpis i slanje</strong>, <strong>Pregled i prihvat</strong> i <strong>Slanje obavijesti o plaćanju</strong>.</li>
                <li>PEPPOL (inozemni računi) ne treba i dodatno se plaća.</li>
            </ul>
        </div>

        <div style="{{ $sivo }}">
            <p style="font-weight:600; margin-bottom:0.5rem;">2. Predajte je</p>
            <p style="color:#374151; line-height:1.7; margin:0;">U <strong>FINA poslovnici</strong> ili online na <a href="https://ospd.fina.hr" target="_blank" rel="noopener" style="{{ $link }}">ospd.fina.hr</a> (s kvalificiranim e-potpisom), isto kao zahtjev za certifikat.</p>
        </div>

        <div style="{{ $sivo }}">
            <p style="font-weight:600; margin-bottom:0.5rem;">3. Pričekajte 24 sata pa dodajte certifikat</p>
            <ol style="color:#374151; line-height:1.9; margin:0; padding-left:1.25rem;">
                <li>Kad preuzmete certifikat, <strong>fiskalizacija radi odmah</strong>, a za <strong>eRačun pričekajte 24 sata</strong>.</li>
                <li>Nakon toga u <strong>Postavke → eRačun</strong> uploadajte isti <code style="{{ $kod }}">.p12</code> i istu lozinku kao za fiskalizaciju.</li>
            </ol>
            <p style="color:#6b7280; font-size:0.85rem; margin:0.6rem 0 0;">
                Ako i nakon 24 sata dobijete grešku <strong>970 (korisnik nema prava)</strong>, nazovite FINA-u na <a href="tel:08000080" style="{{ $link }}">0800 0080</a> i zatražite da vašem certifikatu dodijele prava za Fina e-Račun.
            </p>
        </div>

        <div style="{{ $sivo }}">
            <p style="font-weight:600; margin-bottom:0.5rem;">4. Primanje eRačuna u Placko (ako koristite MIKROeRAČUN)</p>
            <p style="color:#374151; line-height:1.7; margin:0 0 0.5rem;">
                Ulazni eRačuni za vaš OIB stižu samo na <strong>jedno mjesto</strong>, na adresu za zaprimanje koju ste potvrdili Poreznoj upravi.
                Ako ste se za primanje prijavili u <strong>MIKROeRAČUN-u</strong>, računi stižu tamo, a ne u Placko.
                Slanje iz Placka radi i tada.
            </p>
            <p style="color:#374151; line-height:1.7; margin:0 0 0.4rem;">Da ulazni eRačuni stižu u Placko:</p>
            <ol style="color:#374151; line-height:1.9; margin:0; padding-left:1.25rem;">
                <li>U MIKROeRAČUN-u preuzmite sve primljene račune (XML i PDF). Oni se ne prenose sami.</li>
                <li>Zatražite od FINA-e (<a href="tel:08000080" style="{{ $link }}">0800 0080</a> ili poslovnica) da kao korisniku servisa <strong>Fina e-Račun za poslovne subjekte</strong> objave vašu adresu za zaprimanje eRačuna (AMS).</li>
                <li>U <strong>ePorezna → FiskAplikacija</strong> pojavit će se nova adresa u statusu <strong>„Čeka potvrdu”</strong>. Potvrdite je, a zapis MIKROeRAČUN-a se tada sam isključi.</li>
                <li>U Placku otvorite <strong>Ulazni eRačuni (URA)</strong> i kliknite <strong>Dohvati s FINA-e</strong>.</li>
            </ol>
        </div>

        <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:0.5rem; padding:0.75rem 1rem; margin-bottom:1rem; font-size:0.875rem; color:#1e40af;">
            <strong>Cijena:</strong> korištenje servisa (po poslanom računu ili kroz paket) FINA naplaćuje prema svom cjeniku.
            Paket <em>Fina e-Račun PLUS</em> (e-Račun + e-Arhiv + Faktoring) nije potreban za Placko.
        </div>

        <div style="display:flex; flex-wrap:wrap; gap:0.75rem;">
            <a href="https://www.fina.hr/digitalizacija-poslovanja/e-racun/vodici-za-integraciju-racunovodstvenog-programa-sa-servisom-fina-e-racun/ugovaranje-usluge-za-korisnike-koji-nemaju-finin-aplikacijski-certifikat" target="_blank" rel="noopener" style="{{ $gumb }} background:#2563eb; color:#fff;">
                <x-heroicon-o-arrow-top-right-on-square style="width:1rem; height:1rem;" />
                FINA: vodič za povezivanje programa
            </a>
            <a href="https://www.fina.hr/digitalizacija-poslovanja/e-racun/dokumenti-za-fina-e-racun" target="_blank" rel="noopener" style="{{ $gumb }} background:#fff; color:#374151; border:1px solid #d1d5db;">
                <x-heroicon-o-document-text style="width:1rem; height:1rem;" />
                Svi FINA dokumenti za e-Račun
            </a>
        </div>
    </div>

    {{-- KONTAKT — ovisno o paketu --}}
    @php($paket = auth()->user()->paket())
    <div style="background:#fff; border:1px solid #e5e7eb; border-radius:0.75rem; padding:1.5rem 2rem;">
        <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1rem;">
            <div style="background:#fef9c3; border-radius:0.5rem; padding:0.5rem;">
                <x-heroicon-o-chat-bubble-left-ellipsis style="width:1.5rem; height:1.5rem; color:#ca8a04;" />
            </div>
            <h2 style="font-size:1.1rem; font-weight:700; margin:0;">Podrška Placko</h2>
            <span style="margin-left:auto; font-size:0.75rem; font-weight:700; padding:0.2rem 0.65rem; border-radius:999px; background:#d1f5f0; color:#1f8a7e;">
                Vaš paket: {{ $paket->label() }}
            </span>
        </div>

        @if($paket->podrska())
            <p style="color:#374151; margin-bottom:1rem; line-height:1.7;">
                @if($paket->prioritetnaPodrska())
                    Kao korisnik paketa <strong>Business</strong> imate <strong>prioritetnu podršku (SLA)</strong> — vaši upiti rješavaju se prvi.
                    Ovdje nam možete poslati i <strong>zahtjev za nadogradnju</strong>: novu mogućnost ili prilagodbu koja vam treba u poslovanju.
                @else
                    Imate pitanje ili problem s aplikacijom? Slobodno nas kontaktirajte — odgovaramo u roku 24 sata radnim danom.
                @endif
            </p>

            <a href="mailto:placko@placko.app?subject={{ rawurlencode(($paket->prioritetnaPodrska() ? '[Business] ' : '[Pro] ').'Podrška plačko.app') }}"
               style="display:inline-flex; align-items:center; gap:0.4rem; padding:0.5rem 1rem;
                      background:#2ba99b; color:#fff; border-radius:0.5rem; text-decoration:none; font-size:0.875rem; font-weight:500;">
                <x-heroicon-o-envelope style="width:1rem; height:1rem;" />
                placko@placko.app
            </a>
        @else
            <p style="color:#374151; margin-bottom:1rem; line-height:1.7;">
                Starter paket uključuje račune, ponude, fiskalizaciju i skladište za jednu tvrtku, ali ne i radne naloge ni podršku. Odgovore na najčešća
                pitanja potražite u uputama iznad i u <a href="/novosti?kategorija=vodic" target="_blank" style="color:#2ba99b; font-weight:600;">vodičima</a>.
            </p>
            <p style="color:#374151; margin-bottom:1rem; line-height:1.7;">
                Podrška e-mailom i rad s više tvrtki dostupni su u paketu <strong>Pro</strong> (4,99 €/mj), a prioritetna podrška
                i zahtjevi za nadogradnju u paketu <strong>Business</strong> (12,99 €/mj).
            </p>
            <a href="mailto:placko@placko.app?subject={{ rawurlencode('Nadogradnja paketa — '.auth()->user()->email) }}"
               style="display:inline-flex; align-items:center; gap:0.4rem; padding:0.5rem 1rem;
                      background:#2ba99b; color:#fff; border-radius:0.5rem; text-decoration:none; font-size:0.875rem; font-weight:500;">
                <x-heroicon-o-arrow-up-circle style="width:1rem; height:1rem;" />
                Zatraži nadogradnju paketa
            </a>
        @endif
    </div>

</div>

</x-filament-panels::page>
