<?php

namespace Tests\Feature;

use App\Mail\UlazniEracuniMail;
use App\Models\Tvrtka;
use App\Models\TvrtkaPostavke;
use App\Models\UlazniEracun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Jutarnji dohvat primljenih eRačuna s FINA-e (eracun:dohvati-primljene) */
class EracunDohvatPrimljenihTest extends TestCase
{
    use RefreshDatabase;

    private function tvrtka(string $naziv, string $oib, string $mw, string $email): Tvrtka
    {
        $t = Tvrtka::create(['naziv' => $naziv, 'oib' => $oib]);
        $t->users()->attach(User::factory()->create(['email' => $email]));
        TvrtkaPostavke::create(['tvrtka_id' => $t->id, 'eracun_aktivan' => true, 'eracun_demo' => false, 'eracun_middleware_url' => $mw, 'eracun_jks_uuid' => '62c81250-8cfc-4605-9627-e9a52231b869']);

        return $t;
    }

    public function test_dohvaca_nove_i_salje_mail_a_greska_jedne_tvrtke_ne_rusi_ostale(): void
    {
        Mail::fake();
        $losa = $this->tvrtka('Loša', '12345678903', 'http://losa.test', 'losa@test.hr');
        $dobra = $this->tvrtka('ON CLICK', '92443986086', 'http://mw.test', 'vlasnik@test.hr');
        Tvrtka::create(['naziv' => 'Bez eRačuna', 'oib' => '69435151530']);

        Http::fake([
            'losa.test/*' => Http::response('Certifikat nije povezan', 500),
            'mw.test/getInvoiceListB2BRestCall' => Http::response(['b2BIncomingInvoiceList' => ['b2BIncomingInvoice' => [
                ['idDokumenta' => 111, 'idDokumentaDobavljaca' => 'R-1/2026', 'nazivDobavljaca' => 'Dobavljač d.o.o.', 'oibDobavljaca' => '11111111111', 'iznos' => 125.5, 'datumDospijeca' => '2027-01-10'],
            ]]]),
            'mw.test/getInvoiceB2BRestCall' => Http::response(['idDokumenta' => 111]),
        ]);

        $this->artisan('eracun:dohvati-primljene')->assertSuccessful();

        $this->assertSame(1, UlazniEracun::where('tvrtka_id', $dobra->id)->count());
        $this->assertSame(0, UlazniEracun::where('tvrtka_id', $losa->id)->count());
        Mail::assertSent(UlazniEracuniMail::class, function (UlazniEracuniMail $m) {
            $html = $m->render();

            return $m->hasTo('vlasnik@test.hr') && $m->envelope()->subject === '1 novi eRačun – ON CLICK'
                && str_contains($html, 'Dobavljač d.o.o.') && str_contains($html, '125,50 EUR') && str_contains($html, '10.01.2027.');
        });
        Mail::assertSentCount(1);

        // drugi put isti račun nije nov → nema maila
        Mail::fake();
        $this->artisan('eracun:dohvati-primljene')->assertSuccessful();
        $this->assertSame(1, UlazniEracun::count());
        Mail::assertNothingSent();
    }

    /** Stvarni oblik FINA B2B odgovora (02.01.2027.): invoiceID, XML i PDF kao base64 u incomingInvoiceEnvelope */
    public function test_stvarni_fina_odgovor_invoice_id_i_base64_xml_s_pdfom(): void
    {
        Mail::fake();
        \Illuminate\Support\Facades\Storage::fake('local');
        $t = $this->tvrtka('ON CLICK', '92443986086', 'http://mw.test', 'vlasnik@test.hr');

        $xml = '<?xml version="1.0" encoding="UTF-8"?><Invoice xmlns="urn:oasis:names:specification:ubl:schema:xsd:Invoice-2"'
            .' xmlns:cac="urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2"'
            .' xmlns:cbc="urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2">'
            .'<cbc:ID>2990150/019999/00/02/2026</cbc:ID><cbc:IssueDate>2026-12-31</cbc:IssueDate><cbc:DueDate>2027-01-15</cbc:DueDate>'
            .'<cbc:DocumentCurrencyCode>EUR</cbc:DocumentCurrencyCode>'
            .'<cac:AccountingSupplierParty><cac:Party><cac:PartyTaxScheme><cbc:CompanyID>HR92963223473</cbc:CompanyID></cac:PartyTaxScheme>'
            .'<cac:PartyLegalEntity><cbc:RegistrationName>ZAGREBAČKA BANKA D.D.</cbc:RegistrationName></cac:PartyLegalEntity></cac:Party></cac:AccountingSupplierParty>'
            .'<cac:LegalMonetaryTotal><cbc:PayableAmount currencyID="EUR">11.12</cbc:PayableAmount></cac:LegalMonetaryTotal></Invoice>';

        Http::fake([
            'mw.test/getInvoiceListB2BRestCall' => Http::response(['messageAck' => ['ackStatus' => 'ACCEPTED'], 'b2BIncomingInvoiceList' => ['b2BIncomingInvoice' => [
                ['invoiceID' => 420503779, 'supplierID' => '9934:92963223473', 'supplierRegistrationName' => 'ZAGREBAČKA BANKA D.D.',
                    'supplierInvoiceID' => '2990150/019999/00/02/2026', 'invoiceIssueDate' => '2026-12-30T23:00:00.000+00:00', 'invoicePayableAmount' => 11.12],
            ]], 'error' => null]),
            'mw.test/getInvoiceB2BRestCall' => Http::response(['messageAck' => ['ackStatus' => 'ACCEPTED'], 'b2BIncomingInvoice' => [
                'invoiceID' => 420503779,
                'incomingInvoiceEnvelope' => ['invoiceEnvelope' => base64_encode($xml), 'creditNoteEnvelope' => null, 'pdfDocument' => base64_encode('%PDF-1.7 test')],
            ], 'error' => null]),
        ]);

        $this->artisan('eracun:dohvati-primljene')->assertSuccessful();

        $e = UlazniEracun::where('tvrtka_id', $t->id)->sole();
        $this->assertSame('420503779', $e->fina_id);
        $this->assertSame('2990150/019999/00/02/2026', $e->broj_racuna);
        $this->assertSame('ZAGREBAČKA BANKA D.D.', $e->dobavljac_naziv);
        $this->assertSame('92963223473', $e->dobavljac_oib);
        $this->assertSame('31.12.2026.', $e->datum_izdavanja->format('d.m.Y.'));
        $this->assertSame('15.01.2027.', $e->datum_dospijeca->format('d.m.Y.'));
        $this->assertSame('11.12', (string) $e->iznos);
        $this->assertStringContainsString('<Invoice', $e->xml);
        \Illuminate\Support\Facades\Storage::disk('local')->assertExists($e->pdf_putanja);
        Http::assertSent(fn ($r) => str_ends_with($r->url(), 'getInvoiceB2BRestCall') && $r['idDokumenta'] === 420503779);
    }

    public function test_zakazano_svako_jutro(): void
    {
        $this->artisan('schedule:list')->expectsOutputToContain('eracun:dohvati-primljene')->assertSuccessful();
    }
}
