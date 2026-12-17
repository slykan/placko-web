<?php

namespace App\Support;

/**
 * Upute za korištenje plačko.app — jedan odjeljak za svaku stavku izbornika.
 * Prikazuju se u aplikaciji (Pomoć i podrška) i javno na /upute.
 * Nazivi polja i gumba pišu se točno kako stoje u aplikaciji.
 *
 * Polja: id, naslov, izbornik (gdje se nalazi), paket (null = svi paketi), uvod, koraci[], savjeti[]. Dopušten je jednostavan HTML (<strong>, <em>).
 */
class Upute
{
    public const PRO = 'Pro • Business';

    public static function grupe(): array
    {
        return [
            'Prvi koraci' => [
                [
                    'id' => 'prvi-koraci',
                    'naslov' => 'Prvi koraci: od registracije do prvog računa',
                    'izbornik' => null,
                    'paket' => null,
                    'uvod' => 'Za prvi račun trebaju vam četiri stvari: podaci o obrtu ili tvrtki, jedan klijent, jedna usluga i sam račun. Sve skupa traje nekoliko minuta.',
                    'koraci' => [
                        'Nakon registracije upišite podatke o obrtu ili tvrtki (naziv, OIB, adresa, IBAN). Kasnije ih mijenjate pod <strong>nazivom vaše tvrtke</strong> na vrhu izbornika.',
                        'U <strong>Postavke</strong> po želji upišite svoj SMTP (da računi idu s vaše adrese) i početni broj računa ako ste ove godine već izdavali račune u drugom programu.',
                        'Dodajte prvog kupca u <strong>Klijenti → + Dodaj klijenta</strong>.',
                        'Dodajte uslugu ili proizvod u <strong>Usluge → + Dodaj uslugu</strong> (naziv, jedinica mjere, cijena, PDV).',
                        'Otvorite <strong>Izlazni računi (IRA) → + Novi račun</strong>, odaberite kupca i stavku i spremite. PDF s HUB-3 barkodom spreman je odmah.',
                    ],
                    'savjeti' => [
                        'Ako naplaćujete gotovinom ili karticom, ili izdajete račune građanima, trebate FINA certifikat za fiskalizaciju: upute su niže, u odjeljku <strong>Certifikat za fiskalizaciju</strong>.',
                    ],
                ],
            ],
            'Izbornik' => [
                [
                    'id' => 'moja-tvrtka',
                    'naslov' => 'Moj obrt / tvrtka',
                    'izbornik' => 'prva stavka izbornika, s nazivom vašeg obrta ili tvrtke',
                    'paket' => null,
                    'uvod' => 'Podaci koji se ispisuju na svakom računu i ponudi: tko izdaje račun, gdje i na koji IBAN se plaća.',
                    'koraci' => [
                        '<strong>Osnovni podaci</strong>: logo (ispisuje se na računu), naziv, vrsta poslovanja (npr. paušalni obrt, obrt, d.o.o.), vlasnik ili direktor, OIB, NKD i djelatnost.',
                        '<strong>Adresa</strong>: adresa, mjesto i poštanski broj sjedišta.',
                        '<strong>Bankovni podaci</strong>: IBAN (HR + 19 znamenki), SWIFT, banka i model plaćanja za HUB-3 barkod (najčešće <strong>HR00</strong>).',
                        '<strong>Kontakt</strong>: telefon, e-mail i web, te <strong>oznaka operatera</strong> i <strong>OIB operatera</strong>: osoba koja izdaje račune. Kod obrta je to obično vlasnik i isti OIB, a kod d.o.o. osobni OIB osobe koja izdaje račune.',
                        '<strong>PDV</strong>: uključite <strong>U sustavu PDV-a</strong> samo ako ste obveznik PDV-a; tada se PDV prikazuje na računima.',
                        '<strong>Napomena na računu</strong>: tekst na dnu svakog računa (npr. „Obveznik nije u sustavu PDV-a, čl. 90. st. 2. Zakona o PDV-u”).',
                    ],
                    'savjeti' => [
                        'Vrsta poslovanja određuje koje porezne obrasce vidite u izborniku <strong>Obrasci</strong>.',
                        'U paketima Pro i Business možete imati više tvrtki: novu dodajete i između njih se prebacujete u izborniku tvrtke na vrhu. Svaka tvrtka ima odvojene klijente, račune i postavke.',
                    ],
                ],
                [
                    'id' => 'klijenti',
                    'naslov' => 'Klijenti',
                    'izbornik' => 'Klijenti',
                    'paket' => null,
                    'uvod' => 'Popis kupaca. Kad izrađujete račun ili ponudu, kupca samo odaberete s popisa, bez ponovnog upisivanja.',
                    'koraci' => [
                        'Kliknite <strong>+ Dodaj klijenta</strong> i upišite naziv, OIB, adresu, mjesto i poštanski broj.',
                        'Ako je kupac fizička osoba, uključite <strong>Građanin (fizička osoba)</strong>. Računi građanima fiskaliziraju se i kad se plaćaju na transakcijski račun.',
                        'Upišite <strong>e-mail</strong>: na njega se šalju računi, ponude i podsjetnici za pretplate.',
                        'IBAN je neobavezan. Prihvaćaju se i strani IBAN-i (do 34 znaka, bez razmaka).',
                    ],
                    'savjeti' => [
                        'Filteri <strong>Ima IBAN</strong> i <strong>Ima email</strong> brzo pokažu kome nedostaju podaci.',
                        'Klijenta s izdanim računima ne brišite bez potrebe: računi ostaju, ali ga više nećete moći odabrati.',
                    ],
                ],
                [
                    'id' => 'usluge',
                    'naslov' => 'Usluge i proizvodi',
                    'izbornik' => 'Usluge',
                    'paket' => null,
                    'uvod' => 'Cjenik usluga i proizvoda. Stavke računa, ponuda i naloga birate odavde, s već upisanom cijenom i PDV-om.',
                    'koraci' => [
                        'Kliknite <strong>+ Dodaj uslugu</strong> i upišite naziv usluge, jedinicu mjere (sat, kom, usluga…), PDV (%) i cijenu (€).',
                        'Upišite <strong>KPD šifru</strong> (6 znamenki, KPD 2025): u polje upišite riječ iz naziva ili šifru i odaberite s popisa. Od Fiskalizacije 2.0 KPD je obavezan na svakoj stavci eRačuna i prenosi se na račun sam.',
                        'Za fizičke proizvode uključite <strong>Prati zalihu</strong> i po želji upišite <strong>Minimalna zaliha (upozorenje)</strong>: tada se proizvod zaprima primkom, a račun ga sam oduzima sa skladišta.',
                    ],
                    'savjeti' => [
                        'U popisu stupac KPD pokazuje „nedostaje” kod usluga bez šifre. Dopunite ih prije slanja eRačuna.',
                        'Promjena cijene ne mijenja već izdane račune.',
                    ],
                ],
                [
                    'id' => 'racuni',
                    'naslov' => 'Izlazni računi (IRA)',
                    'izbornik' => 'Izlazni računi (IRA)',
                    'paket' => null,
                    'uvod' => 'Izrada, slanje, fiskalizacija i naplata računa. Broj računa dodjeljuje se sam, redom za svaku godinu.',
                    'koraci' => [
                        'Kliknite <strong>+ Novi račun</strong>. Odaberite <strong>Kupca</strong>; datum izdavanja, vrijeme i broj upisuju se sami. Po potrebi upišite datum dospijeća, datum isporuke i mjesto izdavanja.',
                        'Odaberite <strong>Način plaćanja</strong>: Transakcijski račun, Gotovina, Kartica ili Virman.',
                        'U <strong>Stavke</strong> odaberite <strong>Usluga / Proizvod</strong>, upišite količinu, a po želji rabat %. Iznosi (osnovica, rabat, PDV, <strong>UKUPNO za platiti</strong>) računaju se sami.',
                        'Spremite. U popisu računa ikonama u retku: <strong>Preuzmi PDF</strong>, <strong>Pošalji</strong> (e-mailom, s porukom, kopijom (CC) i dodatnim privitcima), <strong>Preuzmi eRačun XML</strong> i <strong>Arhiviraj</strong> (PDF se spremi na server).',
                        'Kad kupac plati, kliknite <strong>Označi kao plaćeno</strong> i upišite datum plaćanja i plaćeni iznos. Pogreška se ispravlja s <strong>Označi kao neplaćeno</strong>.',
                        'Ako je račun potrebno fiskalizirati (gotovina, kartica, građanin), ikona štita pokazuje stanje: <strong>Fiskaliziraj račun</strong> ga šalje Poreznoj, a JIR i ZKI ispisuju se na računu.',
                        'Ako je uključen eRačun (Postavke), <strong>Pošalji eRačun na FINA</strong> šalje račun preko FINA servisa, a <strong>Provjeri fiskalizaciju eRačuna</strong> pokaže je li Porezna zaprimila podatke.',
                        'Za plaćeni eRačun prijavite naplatu Poreznoj (narančasta ikona <strong>Naplata eRačuna nije prijavljena Poreznoj — prijavi</strong>). Rok je 20. u mjesecu za naplate iz prethodnog mjeseca.',
                    ],
                    'savjeti' => [
                        'Gumb <strong>Račun iz ponude</strong> iznad popisa pretvara prihvaćenu ponudu u račun, sa svim stavkama.',
                        'Filteri: <strong>Plaćeni</strong>, <strong>Neplaćeni</strong>, <strong>Godina</strong> i <strong>eRačun: naplata nije prijavljena</strong>.',
                        'U poruci uz račun možete koristiti oznake {klijent}, {broj}, {datum}, {ukupno}, {tvrtka} i {vlasnik}; zadanu poruku mijenjate u Postavkama.',
                        'Proizvodi s praćenjem zalihe oduzimaju se iz zadanog skladišta kad spremite račun.',
                    ],
                ],
                [
                    'id' => 'ponude',
                    'naslov' => 'Ponude',
                    'izbornik' => 'Ponude',
                    'paket' => null,
                    'uvod' => 'Ponude izgledaju kao računi, ali s rokom valjanosti. Prihvaćenu ponudu jednim klikom pretvarate u račun ili radni nalog.',
                    'koraci' => [
                        'Kliknite <strong>+ Nova ponuda</strong>, odaberite kupca i upišite <strong>Valjanost ponude (dana)</strong> i po želji rok ispostave.',
                        'Dodajte stavke kao na računu i spremite.',
                        'U popisu: <strong>Preuzmi PDF</strong> ili <strong>Pošalji</strong> e-mailom (oznake {klijent}, {broj}, {datum}, {valjanost}, {ukupno}, {tvrtka}, {vlasnik}).',
                        'Kad kupac prihvati, u <strong>Izlazni računi</strong> kliknite <strong>Račun iz ponude</strong> i odaberite ponudu.',
                    ],
                    'savjeti' => [
                        'Za posao na terenu: u <strong>Radni nalozi</strong> gumb <strong>Nalog iz ponude</strong> kopira kupca i stavke ponude na nalog (Pro • Business).',
                    ],
                ],
                [
                    'id' => 'pretplate',
                    'naslov' => 'Pretplate',
                    'izbornik' => 'Pretplate',
                    'paket' => null,
                    'uvod' => 'Za usluge koje se plaćaju periodično (hosting, održavanje, članarine). Plačko prati datume isteka i klijentu sam šalje podsjetnik.',
                    'koraci' => [
                        'Kliknite <strong>+ Nova pretplata</strong>, odaberite klijenta i <strong>Period</strong>; upišite <strong>Datum početka</strong>, a datum isteka predloži se sam.',
                        'U <strong>Stavke pretplate</strong> dodajte usluge, količinu, cijenu i PDV.',
                        'Kad pretplata istekne i klijent plati novi period, kliknite <strong>Obnovi pretplatu</strong>: napravi se novi period od dana nakon isteka.',
                        'Status je <strong>Aktivna</strong>, <strong>Neaktivna</strong> ili <strong>Istekla</strong>.',
                    ],
                    'savjeti' => [
                        'Kada i kako se šalju podsjetnici (npr. 30, 14 i 7 dana prije isteka) i tekst maila podešavate u <strong>Postavke → Postavke obavijesti za pretplate</strong>.',
                        'Na početnoj stranici kartice pokazuju aktivne pretplate i one koje ističu u 30 dana.',
                    ],
                ],
                [
                    'id' => 'ulazni-eracuni',
                    'naslov' => 'Ulazni eRačuni (URA)',
                    'izbornik' => 'Ulazni eRačuni (URA)',
                    'paket' => null,
                    'uvod' => 'eRačuni koje vam dobavljači šalju preko FINA-e stižu ovdje. Plačko ih dohvaća svako jutro i javi vam mailom kad stigne novi.',
                    'koraci' => [
                        'Za primanje eRačuna u Plačko u ePoreznoj (AMS) kao informacijskog posrednika odaberite FINA-u i u Postavkama uključite eRačun. Detaljni koraci su niže, u odjeljku <strong>eRačun preko FINA-e</strong>.',
                        'Gumb <strong>Dohvati s FINA-e</strong> odmah provjeri ima li novih eRačuna.',
                        'U retku: <strong>Detalji</strong>, <strong>Preuzmi UBL XML</strong>, <strong>Prihvati</strong> ili <strong>Odbij</strong> (uz razlog odbijanja).',
                        '<strong>Uredi status / napomenu</strong> služi za vlastite bilješke; skupna radnja <strong>Označi kao pregledane</strong> sređuje više njih odjednom.',
                    ],
                    'savjeti' => [],
                ],
                [
                    'id' => 'zaposlenici',
                    'naslov' => 'Zaposlenici',
                    'izbornik' => 'Zaposlenici',
                    'paket' => self::PRO,
                    'uvod' => 'Ljudi kojima šaljete radne naloge. Svaki zaposlenik ima osobni link „Moji nalozi” na kojem s mobitela vidi svoje naloge i upisuje rad, bez lozinke.',
                    'koraci' => [
                        'Kliknite <strong>+ Novi zaposlenik</strong>: ime, prezime, radno mjesto, <strong>cijena sata rada</strong> (predlaže se na nalogu i računu), kontakt i e-mail.',
                        'Upišite <strong>registarsku oznaku</strong> te marku i model vozila: predlažu se na putnom nalogu i u loko vožnji.',
                        'Osobni link <strong>„Moji nalozi”</strong> pošaljite zaposleniku (mail, WhatsApp, SMS). Ako link procuri, gumb <strong>Novi link</strong> poništi stari.',
                        '<strong>Izvoz sati (CSV)</strong> daje sve sate s radnih naloga u odabranom mjesecu, po zaposleniku.',
                    ],
                    'savjeti' => [
                        'Bivšeg zaposlenika isključite (<strong>Aktivan</strong>) umjesto brisanja: ostaje zapisan na starim nalozima.',
                    ],
                ],
                [
                    'id' => 'radni-nalozi',
                    'naslov' => 'Radni nalozi',
                    'izbornik' => 'Radni nalozi',
                    'paket' => self::PRO,
                    'uvod' => 'Posao za zaposlenike na terenu: nalog stiže zaposleniku, on upiše dolazak, sate, materijal i potpis klijenta, a vi iz naloga jednim klikom radite račun.',
                    'koraci' => [
                        'Kliknite <strong>+ Novi radni nalog</strong> (ili <strong>Nalog iz ponude</strong>). Odaberite klijenta (prazno za interni posao), rok izvršenja, predmet i lokaciju.',
                        'U <strong>Izvršitelji</strong> odaberite <strong>Nositelja posla</strong> i sve izvršitelje; u <strong>Posao</strong> opišite zahtjev klijenta.',
                        'Kliknite <strong>Pošalji zaposleniku</strong>: dobije mail s linkom. Tu su i <strong>osobni linkovi na nalog</strong> za WhatsApp ili SMS. Kvačica uz ime znači da je zaposlenik prihvatio nalog.',
                        'Zaposlenik na mobitelu upisuje <strong>Evidenciju rada</strong> (datum dolaska, vrijeme, sati, što je napravljeno), <strong>Materijal i usluge</strong> i potpis klijenta. Vi dobijete obavijest.',
                        'Kad je posao gotov: <strong>Završi</strong>, a zatim <strong>Izradi račun</strong>. Sati se zbrajaju po cijeni sata u stavke „Rad”, materijal se prenosi, a nalog dobiva status Naplaćen.',
                    ],
                    'savjeti' => [
                        'Kartice <strong>Otvoreni</strong>, <strong>Za naplatu</strong> i <strong>Svi</strong> iznad popisa.',
                        '<strong>PDF za klijenta</strong> ispisuje izvršene radove i potpis; <strong>PDF za zaposlenika</strong> i internu napomenu.',
                        'U paketu Starter umjesto naloga vidite opis i ponudu za nadogradnju.',
                    ],
                ],
                [
                    'id' => 'putni-nalozi',
                    'naslov' => 'Putni nalozi',
                    'izbornik' => 'Putni nalozi',
                    'paket' => self::PRO,
                    'uvod' => 'Tuzemni i inozemni putni nalog s automatskim obračunom dnevnica i kilometraže te PDF-om za knjigovođu.',
                    'koraci' => [
                        'Kliknite <strong>+ Novi putni nalog</strong> (ili <strong>Iz radnog naloga</strong>: putnik, odredište i svrha preuzimaju se s naloga).',
                        '<strong>Nalog</strong>: datum, tko izdaje nalog i <strong>Vrsta putovanja</strong> (Tuzemno ili Inozemstvo).',
                        '<strong>Putnik</strong>: odaberite zaposlenika, a za vlasnika ili direktora ostavite prazno i upišite ime.',
                        '<strong>Putovanje</strong>: odredište, država (dnevnica po Odluci Vlade RH, NN 16/2024) i svrha.',
                        '<strong>Prijevoz</strong>: prijevozno sredstvo, registracija i brojilo na polasku i povratku (ili prijeđeni km ručno).',
                        '<strong>Trajanje i dnevnice</strong>: polazak i povratak te osigurani obroci. Do 8 h nema dnevnice, 8–12 h pola, više od 12 h puna; u inozemstvu se broji od granice do granice.',
                        '<strong>Ostali troškovi</strong> (vrsta, iznos, slika ili PDF računa), isplaćeni predujam i <strong>Izvješće s puta</strong>.',
                        'Spremite, provjerite <strong>Obračun</strong> pa kliknite <strong>Obračunaj</strong> (zaključi obračun), a nakon isplate <strong>Isplaćeno</strong>. <strong>PDF</strong> je putni nalog s obračunom.',
                    ],
                    'savjeti' => [
                        'Za inozemstvo možete upisati tečaj; prazno znači srednji tečaj HNB-a na dan povratka.',
                    ],
                ],
                [
                    'id' => 'loko-voznja',
                    'naslov' => 'Loko vožnja',
                    'izbornik' => 'Loko vožnja',
                    'paket' => self::PRO,
                    'uvod' => 'Mjesečna evidencija službenih vožnji privatnim automobilom u mjestu rada (naknada po kilometru).',
                    'koraci' => [
                        'Kliknite <strong>+ Nova vožnja</strong>: zaposlenik ili vozač, datum, vrijeme, relacija (od – do), svrha, prijeđeni km i registracija.',
                        'Ili kliknite <strong>Uvezi iz radnih naloga</strong>, odaberite mjesec i polazište: svaki dolazak zaposlenika na nalog postaje redak s relacijom i svrhom, a kilometre upišete ili ispravite vi.',
                        '<strong>Mjesečna evidencija (PDF)</strong> daje obrazac za knjigovođu po vozaču i mjesecu.',
                    ],
                    'savjeti' => [],
                ],
                [
                    'id' => 'skladiste',
                    'naslov' => 'Skladište: skladišta, dobavljači, primke, zalihe, inventura',
                    'izbornik' => 'Skladište (Skladišta, Dobavljači, Primke, Zalihe, Inventura)',
                    'paket' => null,
                    'uvod' => 'Praćenje robe na stanju. Radi za usluge i proizvode kojima je uključeno <strong>Prati zalihu</strong>.',
                    'koraci' => [
                        '<strong>Skladišta</strong>: dodajte barem jedno skladište i označite ga kao <strong>Zadano skladište</strong>. Računi i ponude oduzimaju zalihu iz zadanog skladišta.',
                        '<strong>Dobavljači</strong>: naziv, OIB, kontakt osoba, adresa, e-mail.',
                        '<strong>Primke</strong>: kad roba stigne, <strong>+ Nova primka</strong>, odaberite dobavljača i skladište te dodajte proizvode s količinom i nabavnom cijenom. Zaliha se poveća, a prosječna nabavna cijena preračuna.',
                        '<strong>Zalihe</strong>: stanje po proizvodu i skladištu, s prosječnom nabavnom cijenom i vrijednošću. <strong>Korekcija</strong> ručno ispravlja količinu (uz napomenu).',
                        '<strong>Inventura</strong>: <strong>+ Nova inventura</strong> za skladište, upišite <strong>stvarno stanje</strong> uz očekivano i kliknite <strong>Zaključi inventuru</strong>. Zalihe se korigiraju za razliku; to se ne može poništiti.',
                    ],
                    'savjeti' => [
                        'Na početnoj stranici kartica pokazuje proizvode koji su pali na minimalnu zalihu ili ispod nje.',
                        'Smije li račun otići u minus na zalihi birate u <strong>Postavke → Skladište</strong>.',
                    ],
                ],
                [
                    'id' => 'obrasci',
                    'naslov' => 'Porezni obrasci (PO-SD, IRA knjiga)',
                    'izbornik' => 'Obrasci',
                    'paket' => null,
                    'uvod' => 'Obrasci koji se računaju iz vaših računa. Popis ovisi o vrsti poslovanja upisanoj kod tvrtke.',
                    'koraci' => [
                        '<strong>PO-SD</strong> (paušalni obrt): odaberite godinu. Plačko zbroji primitke po mjesecima, odbije paušalne izdatke od 30 % i osobni odbitak i izračuna porez.',
                        '<strong>IRA — Knjiga izlaznih računa</strong>: pregled svih izdanih računa za godinu s ukupnim iznosima, za ispis ili knjigovođu.',
                        'Za ostale vrste poslovanja tu su poveznice i opis obrazaca DOH, PD, PDV i JOPPD.',
                    ],
                    'savjeti' => [
                        'Iznosi se računaju iz računa u Plačku. Ako ste dio godine izdavali račune u drugom programu, zbrojite i njih.',
                    ],
                ],
                [
                    'id' => 'postavke',
                    'naslov' => 'Postavke',
                    'izbornik' => 'Postavke',
                    'paket' => null,
                    'uvod' => 'Sve što vrijedi za cijelu tvrtku: korisnik, slanje e-maila, predlošci poruka, podsjetnici za pretplate, fiskalizacija, eRačun, numeracija i skladište.',
                    'koraci' => [
                        '<strong>Korisnik</strong>: ime i prezime, e-mail za prijavu i nova lozinka.',
                        '<strong>Email postavke (SMTP)</strong>: SMTP host, port, korisnik, lozinka i sigurnost (SSL/TLS) te ime i adresa pošiljatelja. Računi i podsjetnici tada idu s vaše adrese. Gumb <strong>Pošalji testni email</strong> provjeri radi li.',
                        '<strong>Predložak email-a za račune</strong>: zadana poruka uz račun, s oznakama {klijent}, {broj}, {datum}, {ukupno}, {tvrtka}, {vlasnik}.',
                        '<strong>Postavke obavijesti za pretplate</strong>: koliko dana prije isteka se šalje podsjetnik (npr. <em>30,14,7</em>), naslov maila ({klijent}, {usluga}, {datum_isteka}, {dani}, {tvrtka}), CC adresa za kopiju i tekst poruke.',
                        '<strong>Fiskalizacija</strong>: <strong>Aktiviraj fiskalizaciju</strong>, učitajte FINA certifikat (.p12) i lozinku te upišite oznaku poslovnog prostora (prema prijavi u ePoreznoj, obično „1”) i naplatnog uređaja. <strong>Demo način rada</strong> služi samo za FINA demo certifikat; za prave račune mora biti isključen.',
                        '<strong>eRačun (FINA Middleware)</strong>: <strong>Aktiviraj eRačun</strong> i učitajte isti FINA certifikat kao za fiskalizaciju, najranije 24 sata nakon preuzimanja s FINA-e. <strong>Demo (prezentacijska) okolina</strong> mora biti isključena za prave eRačune.',
                        '<strong>Numeracija računa</strong>: <strong>Sljedeći račun</strong> upišite ako ste ove godine već izdavali račune u drugom programu, da numeracija nastavi redom.',
                        '<strong>Skladište</strong>: <strong>Dopusti negativnu zalihu</strong> (preporučeno uključeno: račun se izdaje i kad nema dovoljno zalihe, uz upozorenje).',
                        'Na dnu je <strong>Obriši račun i sve podatke</strong>: trajno briše korisnički račun i vaše tvrtke; za potvrdu upisujete svoj e-mail.',
                    ],
                    'savjeti' => [
                        'Ako ne upišete vlastiti SMTP, računi, ponude i podsjetnici šalju se preko poslužitelja Plačka. S vlastitim SMTP-om idu s vaše adrese i kupci ih prepoznaju lakše.',
                        'Lozinke (SMTP, certifikat) ostavite prazne ako ih ne mijenjate: stare ostaju spremljene.',
                    ],
                ],
                [
                    'id' => 'pocetna',
                    'naslov' => 'Početna stranica i obavijesti',
                    'izbornik' => 'Početna',
                    'paket' => null,
                    'uvod' => 'Pregled poslovanja na jednom mjestu.',
                    'koraci' => [
                        'Kartice <strong>Izdani računi</strong>, <strong>Plaćeno</strong> i <strong>Neplaćeno</strong> te graf računa po mjesecima.',
                        'Kartice <strong>Aktivne pretplate</strong>, <strong>Ističu za 30 dana</strong> i <strong>Neaktivne / Istekle</strong> te graf pretplata.',
                        'Popis proizvoda s niskom zalihom (ako pratite zalihe).',
                        '<strong>Zvono</strong> gore desno prikazuje novosti o Plačku; u pregledniku i Android aplikaciji možete uključiti i push obavijesti.',
                    ],
                    'savjeti' => [],
                ],
            ],
        ];
    }

    /** Svi odjeljci u jednom nizu (za sadržaj i pretragu). */
    public static function odjeljci(): array
    {
        return array_merge(...array_values(self::grupe()));
    }
}
