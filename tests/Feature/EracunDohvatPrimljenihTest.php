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
        TvrtkaPostavke::create(['tvrtka_id' => $t->id, 'eracun_aktivan' => true, 'eracun_demo' => false, 'eracun_middleware_url' => $mw]);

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

    public function test_zakazano_svako_jutro(): void
    {
        $this->artisan('schedule:list')->expectsOutputToContain('eracun:dohvati-primljene')->assertSuccessful();
    }
}
