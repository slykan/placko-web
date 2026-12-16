<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReklameTest extends TestCase
{
    use RefreshDatabase;

    public function test_cjenik_starter_ima_reklame_ostali_bez(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Reklame (Google oglasi)')
            ->assertSee('Bez reklama');
    }

    public function test_reklame_vidi_samo_starter_korisnik(): void
    {
        $starter = User::factory()->create();
        $pro = User::factory()->create();
        $pro->forceFill(['plan' => 'pro'])->save();
        $istekao = User::factory()->create();
        $istekao->forceFill(['plan' => 'pro', 'plan_do' => now()->subDays(2)])->save();
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->assertTrue($starter->vidiReklame());
        $this->assertFalse($pro->fresh()->vidiReklame());
        $this->assertTrue($istekao->fresh()->vidiReklame());
        $this->assertFalse($admin->fresh()->vidiReklame());
    }

    public function test_banner_bez_adsense_slota_i_nista_za_pro(): void
    {
        config(['services.adsense.app_slot' => null]);

        $this->actingAs(User::factory()->create());
        $html = view('partials.reklama-app')->render();
        $this->assertStringContainsString('Prijeđi na Pro', $html);
        $this->assertStringNotContainsString('adsbygoogle', $html);

        $pro = User::factory()->create();
        $pro->forceFill(['plan' => 'pro'])->save();
        $this->actingAs($pro->fresh());
        $this->assertSame('', trim(view('partials.reklama-app')->render()));
    }
}
