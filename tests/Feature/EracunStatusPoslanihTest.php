<?php

namespace Tests\Feature;

use App\Mail\EracunOdbijenMail;
use App\Models\Klijent;
use App\Models\Racun;
use App\Models\Tvrtka;
use App\Models\TvrtkaPostavke;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Kupac odbije poslani eRačun → pošiljatelj dobije mail (i push) s razlogom i napomenom, samo jednom. */
class EracunStatusPoslanihTest extends TestCase
{
    use RefreshDatabase;

    private function poslaniRacun(): Racun
    {
        $t = Tvrtka::create(['naziv' => 'ON CLICK', 'oib' => '92443986086']);
        $t->users()->attach(User::factory()->create(['email' => 'vlasnik@test.hr']));
        TvrtkaPostavke::create(['tvrtka_id' => $t->id, 'eracun_aktivan' => true, 'eracun_demo' => false,
            'eracun_middleware_url' => 'http://mw.test', 'eracun_jks_uuid' => '62c81250-8cfc-4605-9627-e9a52231b869']);
        $k = Klijent::create(['tvrtka_id' => $t->id, 'naziv' => 'IT Support', 'oib' => '17767392653']);

        return Racun::create([
            'tvrtka_id' => $t->id, 'klijent_id' => $k->id, 'broj' => '1-1-2027', 'redni_broj' => 1, 'godina' => 2027,
            'datum_izdavanja' => '2027-01-02', 'nacin_placanja' => 'transakcijski', 'ukupno_osnovica' => 1, 'ukupno_rabat' => 0,
            'ukupno_pdv' => 0, 'ukupno' => 1, 'poslan_eracun_at' => now(), 'eracun_fina_id' => 420566372,
        ]);
    }

    private function odgovor(array ...$statusi): array
    {
        return ['messageAck' => ['ackStatus' => 'ACCEPTED'], 'b2BOutgoingInvoiceStatus' => [
            'invoiceID' => 420566372, 'supplierInvoiceID' => '1-1-2027', 'documentStatus' => $statusi,
        ], 'error' => null];
    }

    public function test_odbijanje_javi_jednom_s_razlogom_i_napomenom(): void
    {
        Mail::fake();
        $r = $this->poslaniRacun();

        $zaprimljen = ['statusCode' => 'RECEIVED', 'statusTimestamp' => '2027-01-02T11:02:37.000+00:00'];
        Http::fake(['mw.test/*' => Http::sequence()
            ->push($this->odgovor($zaprimljen))
            ->push($this->odgovor($zaprimljen, ['statusCode' => 'REJECTED', 'statusTimestamp' => '2027-01-02T12:10:00.000+00:00', 'codeReason' => 'PRICE_REASON', 'note' => 'Dogovoreno je 0,90 €']))
            ->whenEmpty(Http::response('nema više poziva', 500))]);
        $this->artisan('eracun:status-poslanih')->assertSuccessful();
        $this->assertSame('RECEIVED', $r->fresh()->eracun_status);
        Mail::assertNothingSent();


        $this->artisan('eracun:status-poslanih')->assertSuccessful();

        $r->refresh();
        $this->assertSame('REJECTED', $r->eracun_status);
        $this->assertSame('PRICE_REASON', $r->eracun_status_razlog);
        $this->assertSame('Dogovoreno je 0,90 €', $r->eracun_status_napomena);
        $this->assertSame('02.01.2027. 13:10', $r->eracun_status_at->format('d.m.Y. H:i'));
        Mail::assertSent(EracunOdbijenMail::class, function (EracunOdbijenMail $m) {
            $html = $m->render();

            return $m->hasTo('vlasnik@test.hr') && $m->envelope()->subject === 'eRačun 1-1-2027 je odbijen – IT Support'
                && str_contains($html, 'Netočna cijena') && str_contains($html, 'Dogovoreno je 0,90 €');
        });
        Mail::assertSentCount(1);

        // odbijen je završni status: više se ne provjerava i ne javlja ponovno
        Mail::fake();
        $this->artisan('eracun:status-poslanih')->assertSuccessful();
        Http::assertSentCount(2);
        Mail::assertNothingSent();
    }

    public function test_zakazano(): void
    {
        $this->artisan('schedule:list')->expectsOutputToContain('eracun:status-poslanih')->assertSuccessful();
    }
}
