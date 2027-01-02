<?php

namespace Tests\Feature;

use App\Filament\Resources\RacunResource\Pages\ListRacuni;
use App\Models\Klijent;
use App\Models\Racun;
use App\Models\Tvrtka;
use App\Models\TvrtkaPostavke;
use App\Models\User;
use App\Models\Usluga;
use App\Services\EracunService;
use App\Support\Kpd;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

/** Fiskalizacija 2.0: KPD na stavkama eRačuna, prijava naplate (eIzvještavanje), status fiskalizacije. */
class Fiskalizacija2Test extends TestCase
{
    use RefreshDatabase;

    private Tvrtka $tvrtka;

    private function racun(?string $kpdUsluge = '62.10.11', ?string $kpdStavke = null): Racun
    {
        $user = User::factory()->create();
        $this->tvrtka = Tvrtka::create(['naziv' => 'Test', 'oib' => '12345678903']);
        $this->tvrtka->users()->attach($user);
        $this->actingAs($user);
        Filament::setTenant($this->tvrtka);
        TvrtkaPostavke::create(['tvrtka_id' => $this->tvrtka->id, 'eracun_aktivan' => true, 'eracun_demo' => true, 'eracun_middleware_url' => 'http://mw.test', 'eracun_jks_uuid' => '62c81250-8cfc-4605-9627-e9a52231b869']);
        $klijent = Klijent::create(['tvrtka_id' => $this->tvrtka->id, 'naziv' => 'Kupac d.o.o.', 'oib' => '69435151530']);
        $usluga = Usluga::create(['tvrtka_id' => $this->tvrtka->id, 'naziv' => 'Izrada aplikacije', 'kpd' => $kpdUsluge, 'jedinica_mjere' => 'sat', 'cijena' => 100]);
        $racun = Racun::create([
            'tvrtka_id' => $this->tvrtka->id, 'klijent_id' => $klijent->id, 'broj' => '1-1-1', 'redni_broj' => 1,
            'godina' => 2027, 'datum_izdavanja' => '2027-01-15', 'nacin_placanja' => 'transakcijski',
            'ukupno_osnovica' => 200, 'ukupno_rabat' => 0, 'ukupno_pdv' => 0, 'ukupno' => 200,
        ]);
        $racun->stavke()->create([
            'usluga_id' => $usluga->id, 'naziv' => 'Izrada aplikacije', 'kpd' => $kpdStavke, 'jedinica_mjere' => 'sat',
            'kolicina' => 2, 'cijena' => 100, 'rabat_posto' => 0, 'pdv_stopa' => 0, 'ukupno' => 200, 'redni_broj' => 1,
        ]);

        return $racun->fresh();
    }

    public function test_kpd_popis_i_pretraga(): void
    {
        $this->assertGreaterThan(3000, count(Kpd::sve()));
        $this->assertTrue(Kpd::valjana('62.10.11'));
        $this->assertFalse(Kpd::valjana('62.01'));            // NKD djelatnost, ne KPD proizvod
        $this->assertFalse(Kpd::valjana('60.20.11'));         // briše se od 01.01.2027. (NN 119/2026)
        $this->assertTrue(Kpd::valjana('60.20.10'));          // umeće se od 01.01.2027.
        $this->assertArrayHasKey('62.10.11', Kpd::pretrazi('62.10'));
        $this->assertArrayHasKey('62.10.11', Kpd::pretrazi('6210'));
        $this->assertArrayHasKey('62.10.11', Kpd::pretrazi('razvoja aplikacija'));
    }

    public function test_stavka_preuzima_kpd_s_usluge_i_ide_u_xml(): void
    {
        $racun = $this->racun();
        $this->assertSame('62.10.11', $racun->stavke->first()->kpd);

        $xml = EracunService::buildCiusHrXml($racun);
        $this->assertMatchesRegularExpression('#<cbc:ItemClassificationCode[^>]*listID="CG"[^>]*>62\.10\.11</cbc:ItemClassificationCode>#', $xml);
    }

    public function test_slanje_odbijeno_bez_kpd(): void
    {
        $racun = $this->racun(kpdUsluge: null);
        Http::fake();
        try {
            EracunService::posalji($racun, TvrtkaPostavke::first());
            $this->fail('Očekivana iznimka');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('KPD', $e->getMessage());
            $this->assertStringContainsString('Izrada aplikacije', $e->getMessage());
        }
        Http::assertNothingSent();
    }

    public function test_slanje_sprema_fina_id(): void
    {
        $racun = $this->racun();
        Http::fake(['mw.test/*' => Http::response(['odgovor' => ['idDokumenta' => 1532051, 'status' => 'OK']])]);
        $rez = EracunService::posalji($racun, TvrtkaPostavke::first());
        $this->assertSame(1532051, $rez['fina_id']);
    }

    public function test_placeno_prijavljuje_naplatu_poslanog_eracuna(): void
    {
        $racun = $this->racun();
        $racun->update(['poslan_eracun_at' => now(), 'eracun_fina_id' => 777]);
        Http::fake(['mw.test/*' => Http::response(['status' => 'OK'])]);

        Livewire::test(ListRacuni::class)
            ->callTableAction('placeno', $racun, data: ['datum' => '2026-12-01', 'iznos' => 200, 'nacin' => 'T'])
            ->assertHasNoTableActionErrors();

        Http::assertSent(fn (Request $r) => str_ends_with($r->url(), '/changeOutgoingInvoiceStatusB2BRestCall')
            && $r['statusDokumenta'] === 'PAYMENT_RECEIVED'
            && $r['idDokumenta'] === 777 && ! isset($r['idDokumentaDobavljaca'])
            && $r['placeniIznos'] === '200.00' && $r['nacinPlacanja'] === 'T' && $r['datumPlacanja'] === '2026-12-01'
            && $r['idDobavljaca'] === '9934:12345678903' && $r['okolina'] === 'prez');

        $racun->refresh();
        $this->assertNotNull($racun->placen_at);
        $this->assertNotNull($racun->naplata_prijavljena_at);
        $this->assertSame('2026-12-01', $racun->naplata_datum->format('Y-m-d'));
    }

    public function test_neuspjela_prijava_ostavlja_racun_placenim_i_nudi_ponovnu(): void
    {
        $racun = $this->racun();
        $racun->update(['poslan_eracun_at' => now()]);
        Http::fake(['mw.test/*' => Http::response('greška', 500)]);

        Livewire::test(ListRacuni::class)
            ->callTableAction('placeno', $racun, data: ['datum' => '2026-12-01', 'iznos' => 200, 'nacin' => 'T']);

        $racun->refresh();
        $this->assertNotNull($racun->placen_at);
        $this->assertNull($racun->naplata_prijavljena_at);
        $this->assertNotNull($racun->naplata_greska);
        // bez FINA ID-a dokument se identificira brojem računa i godinom
        Http::assertSent(fn (Request $r) => $r['idDokumentaDobavljaca'] === '1-1-1' && $r['godina'] === '2027' && ! isset($r['idDokumenta']));

        Livewire::test(ListRacuni::class)->assertTableActionVisible('prijavi_naplatu', $racun);
    }

    public function test_obican_racun_placeno_bez_prijave(): void
    {
        $racun = $this->racun();
        Http::fake();
        Livewire::test(ListRacuni::class)->callTableAction('placeno', $racun)->assertHasNoTableActionErrors();
        $this->assertNotNull($racun->fresh()->placen_at);
        Http::assertNothingSent();
    }

    public function test_status_fiskalizacije(): void
    {
        $racun = $this->racun();
        $racun->update(['poslan_eracun_at' => now(), 'eracun_fina_id' => 1532051]);
        Http::fake(['mw.test/*' => Http::response(['dokument' => ['fiskalizacijaStatus' => 'FISKALIZIRAN']])]);

        $rez = EracunService::provjeriFiskalizaciju($racun, TvrtkaPostavke::first());
        $this->assertSame('FISKALIZIRAN', $rez['status']);
        $this->assertSame('FISKALIZIRAN', $racun->fresh()->eracun_fisk_status);
        Http::assertSent(fn (Request $r) => str_ends_with($r->url(), '/getB2BOutgoingInvoiceFiskStatus') && $r['idDokumenta'] === 1532051);
    }

    public function test_stvarni_fina_fisk_odgovor(): void
    {
        $racun = $this->racun();
        $racun->update(['poslan_eracun_at' => now(), 'eracun_fina_id' => 420566372]);
        Http::fake(['mw.test/*' => Http::response(['messageAck' => ['ackStatus' => 'ACCEPTED', 'ackStatusCode' => 10, 'ackStatusText' => 'Poruka zaprimljena!'],
            'b2BOutgoingInvoiceFiskStatus' => ['invoiceID' => 420566372, 'fiskStatus' => ['status' => true, 'statusTimestamp' => '2027-01-02T13:20:29.000+00:00'], 'reportPaymentStatus' => null], 'error' => null])]);

        $rez = EracunService::provjeriFiskalizaciju($racun, TvrtkaPostavke::first());
        $this->assertSame('FISKALIZIRAN', $rez['status']);
        $this->assertSame('02.01.2027. 14:20', $rez['vrijeme']);
    }

    public function test_pregled_eracuna_u_popisu_i_na_racunu(): void
    {
        $racun = $this->racun();
        $racun->update(['poslan_eracun_at' => '2027-01-02 12:02:36', 'eracun_fina_id' => 420566372, 'eracun_status' => 'RECEIVED',
            'eracun_status_at' => '2027-01-02 12:02:37', 'eracun_fisk_status' => 'FISKALIZIRAN', 'eracun_fiskaliziran_at' => '2027-01-02 14:20:29']);

        $p = EracunService::pregled($racun->fresh());
        $this->assertSame('420566372', $p['FINA broj']);
        $this->assertSame('Zaprimljen na FINA-i · 02.01.2027. 12:02', $p['Kod kupca']);
        $this->assertSame('fiskaliziran 02.01.2027. 14:20', $p['Fiskalizacija']);

        Livewire::test(ListRacuni::class)->mountTableAction('eracun_pregled', $racun)->assertSee('fiskaliziran 02.01.2027. 14:20');
        Livewire::test(\App\Filament\Resources\RacunResource\Pages\EditRacun::class, ['record' => $racun->getRouteKey()])->assertSee('FINA broj')->assertSee('420566372');
    }

    public function test_fina_210_jos_nema_statusa(): void
    {
        $racun = $this->racun();
        $racun->update(['poslan_eracun_at' => now(), 'eracun_fina_id' => 420566372]);
        Http::fake(['mw.test/*' => Http::response(['messageAck' => ['ackStatus' => 'ACCEPTED'], 'b2BOutgoingInvoiceFiskStatus' => null,
            'error' => ['errorCode' => '210', 'errorMessage' => 'Račun id=420566372 nema status fiskalizacije/eIzvještavanja.']])]);

        $rez = EracunService::provjeriFiskalizaciju($racun, TvrtkaPostavke::first());
        $this->assertNull($rez['status']);
        $this->assertArrayHasKey('poruka', $rez);
        $this->assertNotNull($racun->fresh()->eracun_fisk_provjeren_at);
    }

    public function test_fina_odbijenica_s_http_200_nije_uspjeh(): void
    {
        $primjeri = [
            ['messageAck' => ['ackStatus' => 'ACCEPTED', 'ackStatusText' => 'x'], 'error' => ['errorCode' => '970', 'errorMessage' => 'Korisnik nema prava']],
            ['messageAck' => ['ackStatus' => 'SYSTEM_ERROR', 'ackStatusText' => 'zabranjeni algoritam']],
        ];
        foreach ($primjeri as $odgovor) {
            try {
                EracunService::provjeriFinaOdgovor($odgovor, 'Test');
            } catch (\RuntimeException $e) {
                $this->assertMatchesRegularExpression('/nema prava|zabranjeni/', $e->getMessage());

                continue;
            }
            $this->fail('Očekivana iznimka');
        }

        EracunService::provjeriFinaOdgovor(['messageAck' => ['ackStatus' => 'ACCEPTED', 'ackStatusCode' => 10], 'error' => null], 'Test');
        EracunService::provjeriFinaOdgovor([], 'Test');
    }
}
