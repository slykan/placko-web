{{-- Često postavljana pitanja (stranica Novosti, ispod stranica) --}}
    <div class="faq-list">

        <div class="faq-item">
            <input type="checkbox" id="faq1">
            <label class="faq-label" for="faq1">
                Je li plačko.app besplatan?
                <span class="faq-icon">+</span>
            </label>
            <div class="faq-body">
                <p>Da — Starter plan je besplatan zauvijek (uz reklame) i ima sve što treba za jednu tvrtku ili obrt: neograničene račune i ponude, PDF s HUB-3 barkodom, slanje e-mailom, fiskalizaciju, eRačun XML, PO-SD, IRA knjigu, pretplate i skladište. @if (\App\Support\Aplikacija::bezCijena())Pro i Business dodaju radne naloge sa zaposlenicima, više tvrtki na jednom računu i podršku e-mailom.@else Pro plan (4,99 €/mj) je bez reklama i dodaje radne naloge sa zaposlenicima (zaposlenik nalog prima mailom i sam upisuje sate, materijal i potpis klijenta), više tvrtki na jednom računu i podršku e-mailom, a Business (12,99 €/mj) prioritetnu podršku i zahtjeve za nadogradnju.@endif</p>
            </div>
        </div>

        <div class="faq-item">
            <input type="checkbox" id="faq2">
            <label class="faq-label" for="faq2">
                Trebam li FINA certifikat?
                <span class="faq-icon">+</span>
            </label>
            <div class="faq-body">
                <p>Da, ako izdaješ račune građanima: od 01.01.2026. fiskaliziraju se svi računi u krajnjoj potrošnji, bez obzira plaća li kupac gotovinom, karticom ili na transakcijski račun (Zakon o fiskalizaciji, NN 89/2025). Za to trebaš FINA fiskalizacijski certifikat (.p12). Za slanje eRačuna tvrtkama iz plačko.app trebaš i ugovor s FINA-om za eRačun s pripadajućim certifikatom.</p>
            </div>
        </div>

        <div class="faq-item">
            <input type="checkbox" id="faq3">
            <label class="faq-label" for="faq3">
                Mogu li slati eRačune tvrtkama i državnim tijelima?
                <span class="faq-icon">+</span>
            </label>
            <div class="faq-body">
                <p>Da. plačko.app izrađuje eRačun u hrvatskom formatu CIUS-HR (EN 16931) s KPD šifrom na svakoj stavci i šalje ga preko FINA servisa tvrtkama, obrtima i javnim naručiteljima. Kad kupac plati, naplatu jednim klikom prijaviš Poreznoj, a status fiskalizacije plačko.app provjerava sam. XML eRačuna možeš i preuzeti, npr. za predaju kroz drugog posrednika.</p>
            </div>
        </div>

        <div class="faq-item">
            <input type="checkbox" id="faq4">
            <label class="faq-label" for="faq4">
                Podržavate li više tvrtki na jednom računu?
                <span class="faq-icon">+</span>
            </label>
            <div class="faq-body">
                <p>Da — od Pro plana nadalje možeš upravljati neograničenim brojem tvrtki (obrt, d.o.o., j.d.o.o.) iz jednog korisničkog računa. Svaka tvrtka ima potpuno odvojene račune, klijente, usluge i dokumente.</p>
            </div>
        </div>

        <div class="faq-item">
            <input type="checkbox" id="faq5">
            <label class="faq-label" for="faq5">
                Mogu li koristiti vlastiti e-mail server za slanje računa?
                <span class="faq-icon">+</span>
            </label>
            <div class="faq-body">
                <p>Da — u Postavkama možeš konfigurirati vlastiti SMTP server (host, port, TLS/SSL, korisnik, lozinka). Računi se šalju s tvojem domenom i iz tvog inboxa, ne s neke zajedničke adrese. Svaka tvrtka ima vlastite SMTP postavke.</p>
            </div>
        </div>

        <div class="faq-item">
            <input type="checkbox" id="faq6">
            <label class="faq-label" for="faq6">
                Gdje se čuvaju moji podaci?
                <span class="faq-icon">+</span>
            </label>
            <div class="faq-body">
                <p>Podaci se čuvaju na sigurnim serverima u EU. FINA certifikati se pohranjuju enkriptirano na serveru, lozinke su kriptirane. Aplikacija je multi-tenant arhitekture — svaka tvrtka vidi isključivo svoje podatke.</p>
            </div>
        </div>

    </div>
