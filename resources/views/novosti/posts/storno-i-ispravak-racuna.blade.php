<p>
    Pogrešan iznos, krivi OIB kupca, zaboravljena stavka ili račun izdan pogrešnom klijentu događaju se
    svakom obrtniku. Izdan i fiskaliziran račun ne smije se jednostavno obrisati ni prepraviti. Ispravlja se
    novim dokumentom koji ostavlja trag. Ovaj vodič objašnjava kada se radi storno, a kada novi račun,
    kako se to radi kod fiskaliziranih računa i kako ispravak upisati u knjigu prometa.
</p>

<h2>Zašto se račun ne smije obrisati</h2>
<p>
    Brojevi računa moraju ići redom, bez preskakanja, unutar godine i naplatnog uređaja. Fiskalizirani račun
    već ima JIR i zapisan je kod Porezne uprave. Kad bi se obrisao, u nizu bi nastala rupa, a u Poreznoj
    upravi bi ostao račun kojeg kod tebe nema. Zato pravilo glasi: <strong>izdani račun se ne briše i ne
    mijenja, nego se ispravlja novim računom</strong>.
</p>

<h2>Storno račun i novi račun</h2>
<p>
    Ispravak se gotovo uvijek radi u dva koraka:
</p>
<ol>
    <li><strong>Storno račun</strong>: novi račun s vlastitim brojem i istim stavkama kao pogrešni, ali s
        <strong>negativnim</strong> količinama ili iznosima. Na njemu piše da stornira račun broj X od datuma Y.
        Zbroj pogrešnog i storno računa je nula.</li>
    <li><strong>Novi, ispravan račun</strong>: s ispravnim podacima, sljedećim brojem u nizu.</li>
</ol>
<table>
    <thead>
        <tr><th>Broj</th><th>Datum</th><th>Opis</th><th>Iznos</th></tr>
    </thead>
    <tbody>
        <tr><td>41-1-1</td><td>03.11.2026.</td><td>Izrada web stranice (pogrešan iznos)</td><td>1.200,00 €</td></tr>
        <tr><td>42-1-1</td><td>05.11.2026.</td><td>Storno računa 41-1-1</td><td>−1.200,00 €</td></tr>
        <tr><td>43-1-1</td><td>05.11.2026.</td><td>Izrada web stranice</td><td>1.020,00 €</td></tr>
    </tbody>
</table>
<p>
    Kupac tako ima jasan trag: dobio je račun, njegov storno i novi račun. Plaća samo zadnji račun.
</p>

<h2>Kada je dovoljno samo storno, a kada samo novi račun</h2>
<table>
    <thead>
        <tr><th>Situacija</th><th>Što napraviti</th></tr>
    </thead>
    <tbody>
        <tr><td>Račun izdan dvaput za isti posao</td><td>samo storno duplog računa</td></tr>
        <tr><td>Posao otkazan nakon izdavanja računa, ništa nije plaćeno</td><td>samo storno</td></tr>
        <tr><td>Pogrešan iznos, stavka ili kupac</td><td>storno + novi račun</td></tr>
        <tr><td>Odobren popust nakon izdavanja (dio iznosa)</td><td>račun s negativnom stavkom samo za iznos popusta (odobrenje)</td></tr>
        <tr><td>Kupac vratio dio robe</td><td>račun s negativnom količinom vraćene robe</td></tr>
        <tr><td>Tipfeler u adresi kupca, svi ostali podaci točni</td><td>u praksi se često rješava storno + novi; provjeri s knjigovođom</td></tr>
    </tbody>
</table>

<h2>Fiskalizirani računi</h2>
<p>
    Ako je pogrešni račun bio fiskaliziran (gotovina, kartice ili drugi oblici plaćanja koji se
    fiskaliziraju), fiskalizira se i storno račun, i to s negativnim iznosom. Novi ispravni račun također se
    fiskalizira. Svaki od njih dobiva svoj ZKI i JIR. Više o tome u vodiču
    <a href="{{ route('novosti.show', 'fiskalizacija-racuna-jir-zki') }}" style="color:var(--p);font-weight:700;">fiskalizacija računa: JIR i ZKI</a>.
</p>
<p>
    Od 2026. i 2027. računi između poduzetnika sve više idu kao <strong>eRačuni</strong>. Kod eRačuna se
    ispravci rade prema pravilima za eRačune (odobrenje ili novi eRačun), a ne prepravljanjem već poslanog
    dokumenta. Vidi vodič
    <a href="{{ route('novosti.show', 'fiskalizacija-2-0-eracun-pausalni-obrt') }}" style="color:var(--p);font-weight:700;">Fiskalizacija 2.0 i eRačun</a>.
</p>

<h2>Što piše na storno računu</h2>
<ul>
    <li>sve obvezne podatke kao i svaki račun (broj, datum, podaci izdavatelja i kupca),</li>
    <li>napomenu „Storno računa broj … od …" ili „Odobrenje uz račun broj … od …",</li>
    <li>stavke s negativnim količinama ili iznosima,</li>
    <li>kod paušalista koji nije u sustavu PDV-a i dalje napomenu o oslobođenju od PDV-a, jednako kao na izvornom računu.</li>
</ul>
<p>
    Obvezni podaci na računu opisani su u vodiču
    <a href="{{ route('novosti.show', 'sto-mora-pisati-na-racunu-pausalni-obrt') }}" style="color:var(--p);font-weight:700;">što mora pisati na računu</a>.
</p>

<h2>Storno nakon što je kupac platio</h2>
<p>
    Ako je kupac već platio pogrešan račun, postupak ovisi o tome što se dogodilo:
</p>
<ul>
    <li><strong>Iznos je bio previsok</strong>: storno + novi račun, a razliku vrati kupcu ili je s njim dogovorno prebij na sljedećem računu.</li>
    <li><strong>Iznos je bio prenizak</strong>: storno + novi račun, a kupac doplati razliku. Može i dodatni račun samo za razliku.</li>
    <li><strong>Posao je otkazan, a novac je stigao</strong>: storno računa i povrat novca kupcu.</li>
</ul>

<h2>Knjiga prometa i PO-SD</h2>
<p>
    Paušalist u knjigu prometa (KPR) upisuje <strong>naplaćene</strong> iznose, a ne izdane račune. Storno
    zato utječe na knjigu prometa samo ako je novac stvarno stigao ili otišao:
</p>
<table>
    <thead>
        <tr><th>Što se dogodilo</th><th>Upis u KPR</th></tr>
    </thead>
    <tbody>
        <tr><td>Pogrešan račun nije plaćen, storniran je i izdan novi</td><td>upisuje se samo naplata novog računa, kad stigne</td></tr>
        <tr><td>Kupac platio previše, razlika mu je vraćena</td><td>naplata upisana na dan uplate, povrat kao umanjenje na dan povrata</td></tr>
        <tr><td>Posao otkazan i novac vraćen</td><td>naplata i povrat, ukupni učinak je nula</td></tr>
    </tbody>
</table>
<p>
    Više u vodičima <a href="{{ route('novosti.show', 'knjiga-prometa-kpr-pausalni-obrt') }}" style="color:var(--p);font-weight:700;">knjiga prometa (KPR)</a>
    i <a href="{{ route('novosti.show', 'po-sd-obrazac-pausalni-obrt') }}" style="color:var(--p);font-weight:700;">PO-SD obrazac</a>.
</p>

<h2>Kako izbjeći ispravke</h2>
<ul>
    <li><strong>Kupce spremi jednom</strong> i biraj ih s popisa. Tako se OIB i adresa ne upisuju svaki put iznova.</li>
    <li><strong>Usluge i cijene spremi kao šifrarnik</strong>, umjesto da se svaki put tipkaju.</li>
    <li><strong>Prije slanja pogledaj PDF</strong>, posebno iznos i kupca.</li>
    <li><strong>Za veće poslove prvo pošalji ponudu</strong>, pa račun napravi iz prihvaćene ponude.</li>
</ul>

<h2>Čuvaj trag ispravka</h2>
<p>
    Uz storno račun spremi i kratku bilješku zašto je ispravak napravljen (npr. „pogrešna količina,
    dogovoreno s kupcem 05.11.2026."). Pogrešni račun, storno i novi račun čuvaju se zajedno, jednako
    dugo kao i ostala poslovna dokumentacija. Na poreznom nadzoru tako je odmah jasno zašto u nizu
    postoje računi koji se međusobno poništavaju.
</p>

<div class="warn">
    Ovaj vodič je opći pregled. Za posebne slučajeve (PDV obveznici, inozemni kupci, eRačuni u
    B2B prometu) provjeri postupak s knjigovođom ili u uputama Porezne uprave.
</div>
