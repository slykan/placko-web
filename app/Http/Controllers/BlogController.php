<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class BlogController extends Controller
{
    public const KATEGORIJE = [
        'novosti' => 'Novosti',
        'vodic'   => 'Vodič',
    ];

    /**
     * Objave, najnovije prve. Sadržaj je u resources/views/novosti/posts/{slug}.blade.php.
     * 'kategorija': novosti = što je novo u aplikaciji, vodic = korisni sadržaj za obrtnike.
     */
    public static function posts(): array
    {
        return [
            [
                'slug' => 'izdavanje-racuna-pausalni-obrt-besplatno',
                'kategorija' => 'vodic',
                'title' => 'Izdavanje računa za paušalni obrt besplatno: kako izdati račun online',
                'excerpt' => 'Zašto Word i Excel od 2026. više nisu dovoljni, što paušalist besplatno dobiva u plačko.app (neograničeni računi, HUB-3, fiskalizacija, eRačun, knjiga prometa) i kako izdati prvi račun korak po korak.',
                'date' => '2026-12-17',
                'read' => '5 min čitanja',
            ],
            [
                'slug' => 'placko-spreman-za-fiskalizaciju-2-0',
                'kategorija' => 'novosti',
                'title' => 'plačko.app je spreman za Fiskalizaciju 2.0: KPD šifre i prijava naplate eRačuna',
                'excerpt' => 'KPD 2025 šifra na svakoj stavci, provjera prije slanja eRačuna, prijava naplate Poreznoj jednim klikom i svakodnevna provjera fiskalizacije poslanih eRačuna.',
                'date' => '2026-12-04',
                'read' => '3 min čitanja',
            ],
            [
                'slug' => 'kako-izracunati-cijenu-sata-rada',
                'kategorija' => 'vodic',
                'title' => 'Kako izračunati cijenu sata rada za obrt: primjer za paušalista',
                'excerpt' => 'Korak po korak od željene zarade, doprinosa, poreza i troškova do broja naplativih sati i najniže cijene sata, uz usporedbu satnice, fiksne cijene i paketa.',
                'date' => '2026-11-30',
                'read' => '6 min čitanja',
            ],
            [
                'slug' => 'rezerva-za-porez-i-doprinose',
                'kategorija' => 'vodic',
                'title' => 'Rezerva za porez i doprinose: kako obrtnik planira novčani tok',
                'excerpt' => 'Odvajanje poslovnog i privatnog novca, sustav tri „kante", koliki postotak svake uplate odvojiti za državu, rezerva za loše mjesece i kalendar plaćanja.',
                'date' => '2026-11-30',
                'read' => '6 min čitanja',
            ],
            [
                'slug' => 'storno-i-ispravak-racuna',
                'kategorija' => 'vodic',
                'title' => 'Storno i ispravak računa: kako ispraviti pogrešan račun',
                'excerpt' => 'Zašto se izdani račun ne briše, kako izgleda storno račun i novi račun, ispravci fiskaliziranih računa, storno nakon plaćanja i upis u knjigu prometa.',
                'date' => '2026-11-30',
                'read' => '5 min čitanja',
            ],
            [
                'slug' => 'model-i-poziv-na-broj-na-racunu',
                'kategorija' => 'vodic',
                'title' => 'Model i poziv na broj na računu: HR00, HR99 i HUB-3 barkod',
                'excerpt' => 'Što su model i poziv na broj, koji model koristiti na računima obrta, kako uplatu odmah prepoznati na izvodu i zašto HUB-3 barkod štedi vrijeme i tebi i kupcu.',
                'date' => '2026-11-30',
                'read' => '5 min čitanja',
            ],
            [
                'slug' => 'rok-placanja-i-dospijece-racuna',
                'kategorija' => 'vodic',
                'title' => 'Rok plaćanja i dospijeće računa: koliko dana i što kad kupac kasni',
                'excerpt' => 'Zašto pisati datum dospijeća, uobičajeni rokovi po vrsti kupca, zakonska ograničenja između poduzetnika, zatezne kamate i kako rok utječe na novčani tok.',
                'date' => '2026-11-30',
                'read' => '6 min čitanja',
            ],
            [
                'slug' => 'predujam-avans-pausalni-obrt',
                'kategorija' => 'vodic',
                'title' => 'Predujam (avans) kod paušalnog obrta: predračun, knjiga prometa i konačni račun',
                'excerpt' => 'Kada i koliko predujma tražiti, što napisati na predračun, zašto je predujam primitak na dan uplate i kako ga uračunati u konačni račun, s primjerom.',
                'date' => '2026-11-30',
                'read' => '6 min čitanja',
            ],
            [
                'slug' => 'pisani-dogovor-s-klijentom',
                'kategorija' => 'vodic',
                'title' => 'Pisani dogovor s klijentom: što mora biti u ponudi ili ugovoru',
                'excerpt' => 'Kada je dovoljna prihvaćena ponuda, a kada ugovor, devet stvari koje treba dogovoriti unaprijed, dodatni radovi tijekom posla, primopredaja i klijenti građani.',
                'date' => '2026-11-30',
                'read' => '6 min čitanja',
            ],
            [
                'slug' => 'putni-nalozi-i-loko-voznja',
                'kategorija' => 'novosti',
                'title' => 'Novo: putni nalozi i loko vožnja — dnevnice, kilometri i PDF za knjigovođu',
                'excerpt' => 'Tuzemni i inozemni putni nalog s automatskim obračunom dnevnica (106 država) i kilometara, registracijom vozila i slikama računa. Loko vožnja puni se sama iz radnih naloga.',
                'date' => '2026-11-10',
                'read' => '5 min čitanja',
            ],
            [
                'slug' => 'radni-nalozi-i-zaposlenici',
                'kategorija' => 'novosti',
                'title' => 'Novo: radni nalozi i zaposlenici — nalog na mobitelu, potpis klijenta na ekranu',
                'excerpt' => 'Nalog stiže zaposleniku mailom, on ga prihvati jednim klikom i na terenu upiše dolazak, sate, materijal i potpis klijenta. Ti dobiješ obavijest i iz naloga jednim klikom radiš račun.',
                'date' => '2026-11-04',
                'read' => '5 min čitanja',
            ],
            [
                'slug' => 'eracun-od-2027-kako-ga-izdati-pausalist',
                'kategorija' => 'vodic',
                'title' => 'eRačun od 1. siječnja 2027.: kako će paušalist izdavati eRačune',
                'excerpt' => 'Od 2027. račun tvrtki ili obrtu u Hrvatskoj mora biti eRačun, a građanima i stranim kupcima ide običan račun. KPD šifra na svakoj stavci, prijava naplate do 20. u mjesecu, tri načina izdavanja, kontrolna lista za prosinac i česta pitanja.',
                'date' => '2026-12-04',
                'read' => '8 min čitanja',
            ],
            [
                'slug' => 'kalendar-obveza-pausalista-kraj-2026',
                'kategorija' => 'vodic',
                'title' => 'Kalendar obveza paušalista: studeni 2026. – siječanj 2027.',
                'excerpt' => 'Bazna cijena od 17. studenoga, porez za 4. tromjesečje, zaključenje godine, eRačun od 1. siječnja i PO-SD do 15. siječnja — svi datumi redom, s onim što treba napraviti i što se (možda) mijenja u 2027.',
                'date' => '2026-11-03',
                'read' => '5 min čitanja',
            ],
            [
                'slug' => 'kako-otvoriti-pausalni-obrt',
                'kategorija' => 'vodic',
                'title' => 'Kako otvoriti paušalni obrt u 2026. — korak po korak',
                'excerpt' => 'Od prijave obrta preko e-Obrta ili START-a, upisa u registar poreznih obveznika i izbora paušala do bankovnog računa, fiskalizacije i knjige prometa. Kontrolna lista za prvi mjesec.',
                'date' => '2026-10-26',
                'read' => '7 min čitanja',
            ],
            [
                'slug' => 'knjiga-prometa-kpr-pausalni-obrt',
                'kategorija' => 'vodic',
                'title' => 'Knjiga prometa (KPR) za paušalni obrt: što se upisuje i kako je voditi',
                'excerpt' => 'Upisuju se naplaćeni, a ne izdani računi. Koje stupce KPR ima, kako upisati predujmove i djelomične uplate, koliko često je voditi, koliko je čuvati i najčešće pogreške.',
                'date' => '2026-10-26',
                'read' => '6 min čitanja',
            ],
            [
                'slug' => 'po-sd-obrazac-pausalni-obrt',
                'kategorija' => 'vodic',
                'title' => 'PO-SD obrazac: kako i do kada ga predati (rok 15. siječnja)',
                'excerpt' => 'Godišnje izvješće o paušalnom dohotku predaje se putem ePorezne do 15. siječnja. Što ti treba, kako se ispunjava korak po korak, što se mijenja nakon predaje i najčešće pogreške.',
                'date' => '2026-10-26',
                'read' => '6 min čitanja',
            ],
            [
                'slug' => 'pausalni-obrt-i-pdv-prag-60000',
                'kategorija' => 'vodic',
                'title' => 'Paušalni obrt i PDV: prag od 60.000 € i strani klijenti',
                'excerpt' => 'Kada paušalist ulazi u sustav PDV-a, što se događa kad prijeđeš prag tijekom godine, ima li smisla dobrovoljni ulazak i zašto ti za klijente iz EU treba PDV identifikacijski broj.',
                'date' => '2026-10-26',
                'read' => '6 min čitanja',
            ],
            [
                'slug' => 'ponuda-predracun-racun-razlike',
                'kategorija' => 'vodic',
                'title' => 'Ponuda, predračun i račun — koja je razlika i kada koristiti koji',
                'excerpt' => 'Ponuda je prijedlog, predračun poziv na plaćanje unaprijed, a račun poslovna isprava. Usporedna tablica: obveza plaćanja, fiskalizacija, knjiga prometa i ovrha, uz tipičan tijek posla.',
                'date' => '2026-10-26',
                'read' => '5 min čitanja',
            ],
            [
                'slug' => 'fiskalizacija-racuna-jir-zki',
                'kategorija' => 'vodic',
                'title' => 'Fiskalizacija računa: JIR, ZKI i što ti treba za početak',
                'excerpt' => 'Koji se računi fiskaliziraju, što su ZKI i JIR, koji certifikat i interni akt trebaš, što napraviti kad nema interneta i najčešće pogreške kod fiskalizacije.',
                'date' => '2026-10-26',
                'read' => '6 min čitanja',
            ],
            [
                'slug' => 'naplata-duga-opomena-ovrha',
                'kategorija' => 'vodic',
                'title' => 'Klijent ne plaća račun: opomena, ovrha kod javnog bilježnika i zastara',
                'excerpt' => 'Od podsjetnika i opomene do ovrhe na temelju vjerodostojne isprave: kako teče postupak, što mora pisati na računu građaninu, zatezne kamate i rokovi zastare.',
                'date' => '2026-10-26',
                'read' => '6 min čitanja',
            ],
            [
                'slug' => 'bazna-cijena-od-17-studenoga-2026',
                'kategorija' => 'vodic',
                'title' => 'Bazna cijena od 17. studenoga 2026. — sidrena cijena odgođena i ulazi u Zakon o zaštiti potrošača',
                'excerpt' => 'Obveza isticanja sidrene cijene pomaknuta je s 1. listopada na 17. studenoga 2026., a od tada se po Zakonu o zaštiti potrošača zove bazna cijena. Što se mijenja, kazne i svi službeni dokumenti na jednom mjestu.',
                'date' => '2026-10-23',
                'read' => '5 min čitanja',
            ],
            [
                'slug' => 'sidrena-cijena-i-cjenik-usluga-2026',
                'kategorija' => 'vodic',
                'title' => 'Sidrena (bazna) cijena i cjenik usluga: što moraju napraviti obrtnici i pružatelji usluga',
                'excerpt' => 'Od 17. studenoga 2026. (odgođeno s 1. listopada) dodatnu (sidrenu, odnosno baznu) cijenu moraju isticati i pružatelji usluga, a tko ima web stranicu mora objavljivati i strojno čitljiv cjenik. Što to znači u praksi i kako smo to riješili na plačko.app.',
                'date' => '2026-10-13',
                'read' => '6 min čitanja',
            ],
            [
                'slug' => 'pocetni-broj-racuna',
                'kategorija' => 'novosti',
                'title' => 'Novo: nastavak numeracije računa iz drugog programa',
                'excerpt' => 'Prelaziš u plačko.app usred godine? U Postavkama sad upišeš početni broj računa i numeracija se nastavlja točno tamo gdje je stala u starom programu.',
                'date' => '2026-10-13',
                'read' => '3 min čitanja',
            ],
            [
                'slug' => 'prihvacanje-ponude-i-racun-iz-ponude',
                'kategorija' => 'novosti',
                'title' => 'Klijent prihvaća ponudu jednim klikom — a ti od nje radiš račun',
                'excerpt' => 'Ponuda poslana iz plačko.app ima gumb „Prihvati ponudu". Klijent klikne, ti dobiješ obavijest, a prihvaćenu ponudu jednim klikom pretvaraš u račun.',
                'date' => '2026-10-13',
                'read' => '4 min čitanja',
            ],
            [
                'slug' => 'placko-na-mobitelu',
                'kategorija' => 'novosti',
                'title' => 'plačko.app na mobitelu: instaliraj aplikaciju u 10 sekundi',
                'excerpt' => 'plačko.app se može instalirati na početni zaslon iPhonea i Androida kao prava aplikacija — bez App Storea i bez preuzimanja. Evo kako.',
                'date' => '2026-10-13',
                'read' => '3 min čitanja',
            ],
            [
                'slug' => 'pausalni-obrt-2026-porez-doprinosi-rokovi',
                'kategorija' => 'vodic',
                'title' => 'Paušalni obrt 2026.: porezni razredi, doprinosi i rokovi na jednom mjestu',
                'excerpt' => 'Koliko paušalist plaća poreza i doprinosa u 2026., do kada se što plaća, što je PO-SD i što se najavljuje za 2027. — sažeto, s tablicama i primjerima.',
                'date' => '2026-10-13',
                'read' => '7 min čitanja',
            ],
            [
                'slug' => 'fiskalizacija-2-0-eracun-pausalni-obrt',
                'kategorija' => 'vodic',
                'title' => 'Fiskalizacija 2.0 i eRačun za paušaliste: što vrijedi 2026., a što od 2027.',
                'excerpt' => 'Od 2026. paušalisti moraju zaprimati eRačune i fiskalizirati račune građanima bez obzira na način plaćanja, a od 2027. i izdavati eRačune. Pregled obveza i rokova.',
                'date' => '2026-10-13',
                'read' => '6 min čitanja',
            ],
            [
                'slug' => 'sto-mora-pisati-na-racunu-pausalni-obrt',
                'kategorija' => 'vodic',
                'title' => 'Što mora pisati na računu paušalnog obrta (s primjerom)',
                'excerpt' => 'Obvezni elementi računa za paušaliste: broj računa, datum i vrijeme, OIB, napomena o PDV-u, JIR i ZKI. Kontrolna lista koju možeš provjeriti na svom računu.',
                'date' => '2026-10-13',
                'read' => '5 min čitanja',
            ],
            [
                'slug' => 'skladiste-zalihe-uskoro',
                'kategorija' => 'novosti',
                'title' => 'Skladište i praćenje zaliha u plačko.app — primke, inventura i upozorenja',
                'excerpt' => 'Modul Skladište je dostupan: zaliha po proizvodu i skladištu, primke s dobavljačima i prosječnom nabavnom cijenom, automatsko oduzimanje pri izdavanju računa, inventura i upozorenja na nisku zalihu.',
                'date' => '2026-07-09',
                'read' => '4 min čitanja',
            ],
            [
                'slug' => 'ponude-izrada-slanje-i-racun',
                'kategorija' => 'novosti',
                'title' => 'Ponude u plačko.app: izrada, slanje mailom i pretvaranje u račun',
                'excerpt' => 'Kako brzo izraditi profesionalnu ponudu, poslati je klijentu e-mailom i pretvoriti u račun jednim klikom čim je klijent prihvati.',
                'date' => '2026-07-09',
                'read' => '5 min čitanja',
            ],
        ];
    }

    public function index(Request $request): View
    {
        $kategorija = $request->query('kategorija');
        $posts = collect(self::posts());

        if (isset(self::KATEGORIJE[$kategorija])) {
            $posts = $posts->where('kategorija', $kategorija);
        } else {
            $kategorija = null;
        }

        $str = max(1, (int) $request->query('page', 1));
        $posts = (new \Illuminate\Pagination\LengthAwarePaginator($posts->values()->forPage($str, 10)->values(), $posts->count(), 10, $str, ['path' => route('novosti.index')]))
            ->appends(array_filter(['kategorija' => $kategorija]));
        abort_if($str > 1 && $posts->isEmpty(), 404);

        return view('novosti.index', [
            'posts' => $posts,
            'kategorija' => $kategorija,
        ]);
    }

    public function show(string $slug): View|Response
    {
        $post = collect(self::posts())->firstWhere('slug', $slug);

        if (! $post || ! view()->exists('novosti.posts.'.$slug)) {
            abort(404);
        }

        $ostale = collect(self::posts())
            ->where('slug', '!=', $slug)
            ->sortBy(fn ($p) => $p['kategorija'] === $post['kategorija'] ? 0 : 1)
            ->take(3)
            ->values()
            ->all();

        return view('novosti.show', ['post' => $post, 'ostale' => $ostale]);
    }
}
