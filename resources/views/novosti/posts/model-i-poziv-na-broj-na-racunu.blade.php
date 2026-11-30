<p>
    Kad kupac plaća račun, u nalog za plaćanje upisuje IBAN primatelja, iznos, <strong>model</strong> i
    <strong>poziv na broj primatelja</strong>. Ta dva polja izgledaju kao sitnica, ali o njima ovisi hoćeš
    li na izvodu odmah prepoznati koji je račun plaćen ili ćeš pogađati prema iznosu i imenu. Ovaj vodič
    objašnjava što su model i poziv na broj, koji model koristiti na računima obrta, kako složiti poziv na
    broj i kako sve to ubrzati HUB-3 barkodom.
</p>

<h2>Što je model, a što poziv na broj</h2>
<table>
    <thead>
        <tr><th>Polje</th><th>Što je</th><th>Primjer</th></tr>
    </thead>
    <tbody>
        <tr><td>Model</td><td>oznaka „HR" i dvije znamenke; određuje pravila za poziv na broj iza njega</td><td>HR00, HR01, HR99</td></tr>
        <tr><td>Poziv na broj primatelja</td><td>broj po kojem primatelj (ti) prepoznaje uplatu</td><td>41-1-1</td></tr>
        <tr><td>Poziv na broj platitelja</td><td>broj za evidenciju platitelja; kod plaćanja računa obično ostaje prazno ili HR99</td><td>-</td></tr>
    </tbody>
</table>
<p>
    Na izvodu banke uz svaku uplatu piše model i poziv na broj primatelja. Ako je poziv na broj broj
    računa, uplatu povezuješ s računom bez razmišljanja.
</p>

<h2>Koji model koristiti</h2>
<p>
    Za obrte i male tvrtke koje izdaju račune najčešće se koriste dva modela:
</p>
<table>
    <thead>
        <tr><th>Model</th><th>Kada</th><th>Napomena</th></tr>
    </thead>
    <tbody>
        <tr><td>HR00</td><td>poziv na broj je broj računa (npr. 41-1-1)</td><td>najčešći izbor za račune obrta; banka ne provjerava kontrolni broj</td></tr>
        <tr><td>HR99</td><td>bez poziva na broj</td><td>uplata se prepoznaje samo po opisu, iznosu i imenu platitelja</td></tr>
        <tr><td>Ostali modeli (HR01 i dalje)</td><td>posebna pravila, kontrolni brojevi, plaćanja državi</td><td>za plaćanje poreza i doprinosa model i poziv na broj propisuje primatelj (Porezna uprava)</td></tr>
    </tbody>
</table>
<p>
    Na računu obrta najjednostavnije je koristiti <strong>HR00</strong> i kao poziv na broj upisati
    <strong>broj računa</strong>. Broj računa kod fiskaliziranih računa ima oblik broj–poslovni
    prostor–naplatni uređaj (npr. 41-1-1). Taj oblik s crticama može se izravno upisati u poziv na broj.
</p>

<h2>Primjer: kako izgleda na izvodu</h2>
<table>
    <thead>
        <tr><th>Platitelj</th><th>Model i poziv na broj</th><th>Opis</th><th>Iznos</th></tr>
    </thead>
    <tbody>
        <tr><td>INSTITUT d.o.o.</td><td>HR00 96-1-1</td><td>Plaćanje po računu 96-1-1-2026</td><td>695,00 €</td></tr>
        <tr><td>Ivan Horvat</td><td>HR99</td><td>Uplata</td><td>80,00 €</td></tr>
    </tbody>
</table>
<p>
    Prva uplata se odmah povezuje s računom 96. Kod druge treba tražiti po iznosu i imenu, a ako kupac
    ima više računa od 80 €, nije jasno koji je plaćen.
</p>

<h2>Plaćanje više računa jednom uplatom</h2>
<p>
    Kupci ponekad plate dva ili tri računa jednom uplatom. Tada u poziv na broj stane samo jedan broj, a
    ostali se navode u opisu plaćanja. Ako se iznos ne poklapa ni s jednim računom, javi se kupcu i pitaj
    što je plaćeno. Bolje je odmah razjasniti nego za pola godine pogađati u knjizi prometa.
</p>

<h2>HUB-3 barkod: kupac ništa ne upisuje</h2>
<p>
    Na računu i predračunu može se otisnuti <strong>HUB-3 (PDF417) barkod</strong>. U njemu su upisani
    IBAN, iznos, model, poziv na broj, naziv primatelja i opis plaćanja. Kupac ga skenira aplikacijom
    mobilnog bankarstva i sva polja su popunjena. Tako nema tipfelera u IBAN-u ni u pozivu na broj, a
    uplata je prepoznatljiva na izvodu.
</p>
<p>
    Barkod za bilo koje plaćanje možeš napraviti u alatu
    <a href="{{ route('alati.show', 'hub3-uplatnica') }}" style="color:var(--p);font-weight:700;">HUB-3 uplatnica s barkodom</a>,
    a ispravnost IBAN-a i OIB-a provjeriti u alatu
    <a href="{{ route('alati.show', 'provjera-oib-iban') }}" style="color:var(--p);font-weight:700;">provjera OIB-a i IBAN-a</a>.
</p>

<h2>Opis plaćanja</h2>
<p>
    Opis plaćanja (svrha) nema propisanu strukturu, ali dobar opis pomaže objema stranama. Na računu
    predloži kupcu opis poput „Plaćanje po računu 41-1-1-2026". Ako HUB-3 barkod sadrži taj opis, kupac ga
    ne mora upisivati.
</p>

<h2>Kontrolna lista za podatke za plaćanje na računu</h2>
<ul>
    <li>IBAN poslovnog računa obrta (provjeri da nije privatni račun),</li>
    <li>naziv banke ili SWIFT/BIC za inozemne kupce,</li>
    <li>model HR00 i poziv na broj = broj računa,</li>
    <li>iznos za plaćanje i valuta,</li>
    <li>datum dospijeća,</li>
    <li>HUB-3 barkod za domaće kupce.</li>
</ul>
<p>
    Ostali obvezni podaci računa opisani su u vodiču
    <a href="{{ route('novosti.show', 'sto-mora-pisati-na-racunu-pausalni-obrt') }}" style="color:var(--p);font-weight:700;">što mora pisati na računu</a>.
</p>

<h2>Kako to pomaže u knjizi prometa</h2>
<p>
    Paušalist u knjigu prometa upisuje naplaćene iznose po danu uplate. Kad svaka uplata na izvodu nosi broj
    računa, knjiga prometa se popunjava izravno iz izvoda, a neplaćeni računi odmah se vide. Vidi vodič
    <a href="{{ route('novosti.show', 'knjiga-prometa-kpr-pausalni-obrt') }}" style="color:var(--p);font-weight:700;">knjiga prometa (KPR)</a>.
</p>
<p>
    Plačko u HUB-3 barkod na računu sam upisuje model iz postavki tvrtke (zadano HR00) i broj računa kao
    poziv na broj, pa kupac plaća skeniranjem.
</p>

<div class="warn">
    Za plaćanje poreza, doprinosa i drugih javnih davanja koristi točno one modele i pozive na broj koje
    propisuje Porezna uprava (nalaze se na rješenju ili u uputama za uplatu). Ne koristi HR00 za ta
    plaćanja.
</div>
