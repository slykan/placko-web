<?php

namespace Tests\Feature;

use App\Filament\Resources\RacunResource;
use App\Mail\PretplataPodsjetnikMail;
use App\Models\Klijent;
use App\Models\Ponuda;
use App\Models\Pretplata;
use App\Models\Racun;
use App\Models\Tvrtka;
use App\Models\TvrtkaPostavke;
use App\Services\Hub3Service;
use App\Services\PretplataPonudaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PretplataPodsjetnikTest extends TestCase
{
    use RefreshDatabase;

    private function pretplata(array $tvrtkaPodaci = []): Pretplata
    {
        $tvrtka = Tvrtka::create(['naziv' => 'Firma d.o.o.', 'oib' => '12345678903', 'iban' => 'HR1210010051863000160', 'mjesto' => 'Osijek', 'pnb' => 'HR00', ...$tvrtkaPodaci]);
        TvrtkaPostavke::create(['tvrtka_id' => $tvrtka->id, 'pretplate_dani_upozorenja' => '30,15']);
        $klijent = Klijent::create(['tvrtka_id' => $tvrtka->id, 'naziv' => 'Kupac', 'email' => 'kupac@example.com']);
        $pretplata = Pretplata::create([
            'tvrtka_id' => $tvrtka->id, 'klijent_id' => $klijent->id, 'period' => 'godisnje',
            'datum_pocetka' => today()->subYear(), 'datum_isteka' => today()->addDays(30), 'status' => 'aktivna',
        ]);
        $pretplata->stavke()->create(['naziv' => 'Hosting Start', 'kolicina' => 1, 'cijena' => 80, 'pdv_stopa' => 25]);
        $pretplata->load('stavke');
        $pretplata->izracunajUkupno();

        return $pretplata;
    }

    public function test_podsjetnik_salje_ponudu_u_pdf_u_i_podatke_za_uplatu(): void
    {
        Mail::fake();
        $pretplata = $this->pretplata();

        $this->artisan('pretplate:podsjetnici')->assertSuccessful();

        $ponuda = Ponuda::sole();
        $this->assertSame($pretplata->id, $ponuda->pretplata_id);
        $this->assertEquals(100.0, (float) $ponuda->ukupno);
        $this->assertStringContainsString('Obnova pretplate za razdoblje', $ponuda->napomena);

        Mail::assertSent(PretplataPodsjetnikMail::class, function (PretplataPodsjetnikMail $mail) use ($ponuda) {
            $html = $mail->render();

            return $mail->hasTo('kupac@example.com')
                && count($mail->attachments()) === 1
                && str_starts_with((string) $mail->pdfSadrzaj, '%PDF')
                && $mail->barkodPng !== null
                && str_contains($html, 'HR1210010051863000160')
                && str_contains($html, 'HR00 '.$ponuda->broj)
                && str_contains($html, '100,00 €')
                && str_contains($html, 'Ponuda '.$ponuda->broj);
        });
    }

    public function test_drugi_podsjetnik_za_isti_period_ne_radi_novu_ponudu(): void
    {
        Mail::fake();
        $this->pretplata();

        $this->artisan('pretplate:podsjetnici');
        $this->travel(15)->days();
        $this->artisan('pretplate:podsjetnici');

        $this->assertSame(1, Ponuda::count());
        Mail::assertSentCount(2);
    }

    public function test_bez_iban_a_ide_obican_podsjetnik_bez_ponude(): void
    {
        Mail::fake();
        $this->pretplata(['iban' => null]);

        $this->artisan('pretplate:podsjetnici');

        $this->assertSame(0, Ponuda::count());
        Mail::assertSent(PretplataPodsjetnikMail::class, fn (PretplataPodsjetnikMail $m) => $m->attachments() === [] && str_contains($m->render(), 'Molimo kontaktirajte nas za obnovu'));
    }

    public function test_hub3_za_ponudu_ima_iznos_iban_i_poziv_na_broj(): void
    {
        $pretplata = $this->pretplata();
        $ponuda = PretplataPonudaService::zaPretplatu($pretplata);

        $redovi = explode("\n", Hub3Service::generirajStringZaPonudu($ponuda));
        $this->assertSame('HRVHUB30', $redovi[0]);
        $this->assertSame('000000000010000', $redovi[2]);
        $this->assertSame('HR1210010051863000160', $redovi[9]);
        $this->assertSame($ponuda->broj, $redovi[11]);
    }

    public function test_mail_racuna_napominje_da_ne_placa_ako_je_platio_po_ponudi(): void
    {
        $pretplata = $this->pretplata();
        $ponuda = PretplataPonudaService::zaPretplatu($pretplata);
        $racun = Racun::forceCreate(['tvrtka_id' => $pretplata->tvrtka_id, 'klijent_id' => $pretplata->klijent_id, 'broj' => '1-1-1', 'redni_broj' => 1, 'godina' => now()->year, 'datum_izdavanja' => today()]);

        $poruka = RacunResource::dodajNapomenuOPonudi("Poštovani Kupac,\n\nu privitku je račun.\n\nSrdačan pozdrav,\nFirma", $racun);

        $this->assertSame("Poštovani Kupac,\n\nu privitku je račun.\n\nAko ste uplatu već izvršili po ponudi br. {$ponuda->broj}, ovaj račun je potvrda te uplate i ne trebate ga plaćati ponovno.\n\nSrdačan pozdrav,\nFirma", $poruka);
    }

    public function test_bez_ponude_za_pretplatu_mail_racuna_ostaje_isti(): void
    {
        $pretplata = $this->pretplata();
        $racun = Racun::forceCreate(['tvrtka_id' => $pretplata->tvrtka_id, 'klijent_id' => $pretplata->klijent_id, 'broj' => '1-1-1', 'redni_broj' => 1, 'godina' => now()->year, 'datum_izdavanja' => today()]);

        $this->assertSame('Tekst', RacunResource::dodajNapomenuOPonudi('Tekst', $racun));
    }
}
