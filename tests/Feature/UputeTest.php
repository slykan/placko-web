<?php

namespace Tests\Feature;

use App\Support\Upute;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UputeTest extends TestCase
{
    use RefreshDatabase;

    public function test_javne_upute_imaju_sve_odjeljke(): void
    {
        $r = $this->get('/upute')->assertOk()
            ->assertSee('Upute za korištenje plačko.app')
            ->assertSee('Certifikat za fiskalizaciju (FINA)')
            ->assertSee('eRačun preko FINA-e')
            ->assertSee('data-upute-trazi', false);

        $ids = array_column(Upute::odjeljci(), 'id');
        $this->assertSame(count($ids), count(array_unique($ids)), 'ID-jevi odjeljaka moraju biti jedinstveni');
        foreach (Upute::odjeljci() as $o) {
            $r->assertSee('id="'.$o['id'].'"', false)->assertSee($o['naslov']);
            $this->assertNotEmpty($o['koraci'], $o['id'].' nema koraka');
        }
        foreach (['Postavke', 'Izlazni računi (IRA)', 'Pretplate', 'Radni nalozi', 'Putni nalozi', 'Loko vožnja', 'Zaposlenici', 'Ulazni eRačuni (URA)', 'Ponude', 'Klijenti', 'Usluge', 'Obrasci'] as $stavka) {
            $r->assertSee($stavka);
        }
        $this->get('/sitemap.xml')->assertOk()->assertSee('/upute');
    }

    public function test_pomoc_i_podrska_u_aplikaciji(): void
    {
        $user = \App\Models\User::factory()->create();
        $tvrtka = \App\Models\Tvrtka::create(['naziv' => 'Test obrt', 'oib' => '12345678903']);
        $tvrtka->users()->attach($user);
        $this->actingAs($user)->get('/admin/'.$tvrtka->id.'/podrska')->assertOk()
            ->assertSee('Pretraži upute')->assertSee('id="postavke"', false)
            ->assertSee('id="fina-certifikat"', false)->assertSee('id="kontakt-podrska"', false);
    }
}
