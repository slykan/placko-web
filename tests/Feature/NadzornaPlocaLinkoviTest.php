<?php

namespace Tests\Feature;

use App\Filament\Resources\PretplataResource\Pages\ListPretplate;
use App\Filament\Resources\RacunResource\Pages\ListRacuni;
use App\Models\Racun;
use App\Filament\Widgets\PretplateStatsWidget;
use App\Filament\Widgets\RacuniStatsWidget;
use App\Models\Klijent;
use App\Models\Pretplata;
use App\Models\Tvrtka;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** Kartice na nadzornoj ploči vode na popis s uključenim filterom. */
class NadzornaPlocaLinkoviTest extends TestCase
{
    use RefreshDatabase;

    private Tvrtka $tvrtka;

    protected function setUp(): void
    {
        parent::setUp();
        $user = User::factory()->create();
        $this->tvrtka = Tvrtka::create(['naziv' => 'Test', 'oib' => '12345678903']);
        $this->tvrtka->users()->attach($user);
        $this->actingAs($user);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        Filament::setTenant($this->tvrtka);
    }

    public function test_kartice_imaju_linkove_s_filterima(): void
    {
        $racuni = Livewire::test(RacuniStatsWidget::class)->html();
        $this->assertStringContainsString(e('tableFilters[placeni][isActive]=1'), urldecode($racuni));
        $this->assertStringContainsString(e('tableFilters[neplaceni][isActive]=1'), urldecode($racuni));

        $pretplate = urldecode(Livewire::test(PretplateStatsWidget::class)->html());
        $this->assertStringContainsString(e('tableFilters[status][value]=aktivna'), $pretplate);
        $this->assertStringContainsString(e('tableFilters[istice][isActive]=1'), $pretplate);
        $this->assertStringContainsString(e('tableFilters[neaktivne_istekle][isActive]=1'), $pretplate);
    }

    public function test_filteri_pretplata_s_nadzorne_ploce(): void
    {
        $k = Klijent::create(['tvrtka_id' => $this->tvrtka->id, 'naziv' => 'Kupac']);
        $nova = fn (string $status, int $dana) => Pretplata::create([
            'tvrtka_id' => $this->tvrtka->id, 'klijent_id' => $k->id, 'period' => 'godisnje',
            'datum_pocetka' => today()->subYear(), 'datum_isteka' => today()->addDays($dana),
            'status' => $status, 'ukupno' => 100,
        ]);
        $uskoro = $nova('aktivna', 10);
        $kasnije = $nova('aktivna', 200);
        $neaktivna = $nova('neaktivna', 5);
        $istekla = $nova('istekla', -20);

        Livewire::withQueryParams(['tableFilters' => ['istice' => ['isActive' => true]]])->test(ListPretplate::class)
            ->assertCanSeeTableRecords([$uskoro])
            ->assertCanNotSeeTableRecords([$kasnije, $neaktivna, $istekla]);

        Livewire::withQueryParams(['tableFilters' => ['neaktivne_istekle' => ['isActive' => true]]])->test(ListPretplate::class)
            ->assertCanSeeTableRecords([$neaktivna, $istekla])
            ->assertCanNotSeeTableRecords([$uskoro, $kasnije]);
    }

    public function test_filteri_placeni_i_neplaceni_racuni(): void
    {
        $k = Klijent::create(['tvrtka_id' => $this->tvrtka->id, 'naziv' => 'Kupac']);
        $novi = fn (int $n, $placen) => Racun::create([
            'tvrtka_id' => $this->tvrtka->id, 'klijent_id' => $k->id, 'broj' => $n.'-1-1',
            'redni_broj' => $n, 'godina' => now()->year, 'datum_izdavanja' => today(), 'placen_at' => $placen,
        ]);
        $placen = $novi(1, now());
        $otvoren = $novi(2, null);

        Livewire::withQueryParams(['tableFilters' => ['placeni' => ['isActive' => true]]])->test(ListRacuni::class)
            ->assertCanSeeTableRecords([$placen])->assertCanNotSeeTableRecords([$otvoren]);
        Livewire::withQueryParams(['tableFilters' => ['neplaceni' => ['isActive' => true]]])->test(ListRacuni::class)
            ->assertCanSeeTableRecords([$otvoren])->assertCanNotSeeTableRecords([$placen]);
    }
}
