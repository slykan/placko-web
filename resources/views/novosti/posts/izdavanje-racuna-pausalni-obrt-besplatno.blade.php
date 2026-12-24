<p>
    Paušalni obrt izdaje relativno malo računa, pa se mnogima ne isplati plaćati program samo za to. Ipak,
    od 2026. račun složen u Wordu ili Excelu više nije dovoljan za većinu paušalista. U ovom vodiču je
    što danas mora imati račun paušalista, što se može napraviti besplatno i kako prvi račun izdati u
    nekoliko minuta.
</p>

<h2>Zašto Word i Excel više nisu dovoljni</h2>
<ul>
    <li><strong>Računi građanima se fiskaliziraju.</strong> Od 01.01.2026. fiskaliziraju se svi računi u krajnjoj potrošnji, bez obzira plaća li kupac gotovinom, karticom ili na transakcijski račun. Račun iz Worda nema ZKI ni JIR.</li>
    <li><strong>Tvrtkama ide eRačun.</strong> Od 2027. paušalisti tvrtkama, obrtima i državi izdaju eRačune u propisanom XML formatu. PDF poslan mailom tada više nije pravi račun za tvrtku.</li>
    <li><strong>Brojevi računa moraju biti slijedni.</strong> Ručno je lako preskočiti ili ponoviti broj, a to je jedna od najčešćih grešaka pri nadzoru.</li>
    <li><strong>Knjiga prometa i PO-SD.</strong> Svaki naplaćeni račun treba upisati u knjigu prometa, a na kraju godine zbrojiti za PO-SD. Iz tablice to ide ručno, iz programa sam.</li>
</ul>

<h2>Što besplatno dobiješ u plačko.app</h2>
<p>
    Starter plan je besplatan zauvijek, bez probnog roka i bez kartice pri registraciji. Prikazuju se
    reklame, a zauzvrat dobiješ sve što jednom paušalnom obrtu treba za račune:
</p>
<ul>
    <li><strong>Neograničen broj računa i ponuda</strong>, za jednu tvrtku ili obrt.</li>
    <li><strong>PDF računa s HUB-3 barkodom</strong>: kupac ga skenira mobilnim bankarstvom i plati bez prepisivanja IBAN-a.</li>
    <li><strong>Slanje računa e-mailom</strong> izravno iz aplikacije, i s vlastitog SMTP-a ako želiš da račun stiže s tvoje adrese.</li>
    <li><strong>Fiskalizacija</strong> računa građanima (uz tvoj FINA certifikat).</li>
    <li><strong>eRačun</strong> u hrvatskom formatu CIUS-HR, s KPD šifrom na svakoj stavci.</li>
    <li><strong>Knjiga prometa (IRA) i PO-SD</strong> složeni iz izdanih i naplaćenih računa.</li>
    <li><strong>Pretplate</strong> (ponavljajući računi) i <strong>skladište</strong> za one koji prodaju robu.</li>
</ul>
<p>
    @if (\App\Support\Aplikacija::bezCijena())Pro plan @else Pro plan (4,99 € mjesečno) @endif je bez reklama i dodaje radne naloge sa zaposlenicima, više tvrtki na
    jednom računu i podršku e-mailom. Za samo izdavanje računa paušalistu nije potreban.
</p>

<h2>Kako izdati prvi račun: korak po korak</h2>
<ol>
    <li><strong>Registriraj se</strong> e-mailom i lozinkom. Traje manje od minute.</li>
    <li><strong>Upiši podatke obrta</strong>: naziv, adresu, OIB i IBAN. Oni se sami pojavljuju na svakom računu.</li>
    <li><strong>Postavi napomenu o PDV-u</strong> kao zadanu napomenu tvrtke, npr. „Obveznik nije u sustavu PDV-a, PDV nije obračunat temeljem čl. 90. st. 1. Zakona o PDV-u." Predlaže se na svakom novom računu.</li>
    <li><strong>Ako prelaziš iz drugog programa</strong>, postavi <a href="{{ route('novosti.show', 'pocetni-broj-racuna') }}" style="color:var(--p);font-weight:700;">početni broj računa</a> da numeracija ide dalje bez rupe.</li>
    <li><strong>Dodaj klijenta i uslugu.</strong> Klijenta upišeš jednom, a usluge s cijenom spremiš u cjenik i kasnije ih samo odabereš.</li>
    <li><strong>Napravi račun</strong>: odaberi klijenta, dodaj stavke, provjeri datum isporuke i rok plaćanja.</li>
    <li><strong>Pošalji</strong> PDF mailom ili ga preuzmi. Kad kupac plati, označi račun plaćenim i on ulazi u knjigu prometa.</li>
</ol>
<p>
    Ako izdaješ račune građanima, prije prvog računa u Postavke učitaj FINA fiskalizacijski certifikat
    (.p12). Računi tvrtkama ne fiskaliziraju se na blagajni, nego idu kao eRačun (vidi ispod).
</p>

<h2>Što ti treba osim aplikacije</h2>
<ul>
    <li><strong>FINA fiskalizacijski certifikat</strong>, ako izdaješ račune građanima. Bez njega račun građaninu ne može biti fiskaliziran.</li>
    <li><strong>Ugovor s FINA-om za eRačun</strong> s pripadajućim certifikatom, ako želiš eRačune tvrtkama slati izravno iz plačko.app. XML eRačuna možeš i preuzeti i predati ga preko drugog posrednika.</li>
    <li><strong>Poslovni prostor i naplatni uređaj</strong> prijavljeni za fiskalizaciju (oznake iz broja računa, npr. <code>12-1-1</code>).</li>
</ul>
<p>
    Detaljnije o rokovima i obvezama: <a href="{{ route('novosti.show', 'fiskalizacija-2-0-eracun-pausalni-obrt') }}" style="color:var(--p);font-weight:700;">Fiskalizacija 2.0 i eRačun za paušaliste</a>
    i <a href="{{ route('novosti.show', 'eracun-od-2027-kako-ga-izdati-pausalist') }}" style="color:var(--p);font-weight:700;">eRačun od 2027.: kako ga izdati</a>.
</p>

<h2>Na što paziti na svakom računu</h2>
<ul>
    <li>OIB kupca obavezan je kad je kupac tvrtka ili obrt, za građane nije.</li>
    <li>Na računu se ne smije iskazati PDV, ali mora pisati zašto ga nema.</li>
    <li>Fiskalizirani račun mora imati vrijeme izdavanja, oznaku operatera, ZKI i JIR.</li>
    <li>Izdani račun se ne briše: pogrešan račun se stornira i izdaje novi (<a href="{{ route('novosti.show', 'storno-i-ispravak-racuna') }}" style="color:var(--p);font-weight:700;">storno i ispravak računa</a>).</li>
</ul>
<p>
    Cijelu kontrolnu listu imaš u vodiču
    <a href="{{ route('novosti.show', 'sto-mora-pisati-na-racunu-pausalni-obrt') }}" style="color:var(--p);font-weight:700;">Što mora pisati na računu paušalnog obrta</a>.
</p>

<h2>Česta pitanja</h2>
<h3>Je li besplatni plan stvarno besplatan i nakon nekoliko mjeseci?</h3>
<p>Da. Starter nema probni rok ni ograničenje broja računa. Plaćaju se samo Pro i Business, za one koji žele aplikaciju bez reklama i dodatne mogućnosti.</p>

<h3>Mogu li izdavati račune s mobitela?</h3>
<p>Da. plačko.app radi u pregledniku na mobitelu, a za Android postoji i aplikacija. Više u objavi <a href="{{ route('novosti.show', 'placko-na-mobitelu') }}" style="color:var(--p);font-weight:700;">plačko.app na mobitelu</a>.</p>

<h3>Mogu li najprije poslati ponudu pa iz nje račun?</h3>
<p>Da. Ponudu pošalješ mailom, a kad je klijent prihvati, račun napraviš iz nje jednim klikom, bez ponovnog upisivanja stavki. Vidi <a href="{{ route('novosti.show', 'prihvacanje-ponude-i-racun-iz-ponude') }}" style="color:var(--p);font-weight:700;">prihvaćanje ponude i račun iz ponude</a>.</p>

<h3>Što ako već imam račune u drugom programu?</h3>
<p>Nastavi numeraciju postavkom početnog broja računa, a stare račune zadrži u starom programu ili arhivi do isteka roka čuvanja.</p>

<div class="callout">
    Besplatno izdavanje računa za paušalni obrt: <a href="/admin/register" style="color:var(--p);font-weight:700;">registriraj se na plačko.app</a> i prvi račun pošalji još danas.
</div>

<p class="sources">
    Izvori:
    <a href="https://porezna-uprava.gov.hr/en/obrtnici-pausalisti/4564" rel="nofollow noopener" target="_blank">Porezna uprava — vodič za obrtnike paušaliste</a>;
    Zakon o fiskalizaciji (NN 89/2025), Zakon o PDV-u (čl. 90.). Stanje na dan 17.12.2026.
</p>
