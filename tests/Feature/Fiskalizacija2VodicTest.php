<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Fiskalizacija2VodicTest extends TestCase
{
    use RefreshDatabase;

    public function test_novost_i_vodic_se_otvaraju(): void
    {
        $this->get('/novosti/placko-spreman-za-fiskalizaciju-2-0')->assertOk()->assertSee('KPD šifra na usluzi i stavci', false);
        $this->get('/novosti/eracun-od-2027-kako-ga-izdati-pausalist')->assertOk()
            ->assertSee('KPD šifra na svakoj stavci', false)
            ->assertSee('20. u mjesecu', false);
    }
}
