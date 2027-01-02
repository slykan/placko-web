<?php

namespace App\Filament\Resources\UlazniEracunResource\Pages;

use App\Filament\Resources\UlazniEracunResource;
use App\Mail\UlazniEracuniMail;
use App\Models\TvrtkaPostavke;
use App\Models\UlazniEracun;
use App\Services\EracunService;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ListUlazniEracuni extends ListRecords
{
    protected static string $resource = UlazniEracunResource::class;

    /** FINA zna odgovarati i 1–2 min, pa dohvat ide nakon odgovora (Cloudflare reže zahtjev na 100 s). */
    public function mount(): void
    {
        parent::mount();
        $this->javiRezultatDohvata();
    }

    /** Dok dohvat traje, tablica se sama osvježava svakih 4 s; kad završi, stiže obavijest bez ručnog osvježavanja. */
    public function table(Table $table): Table
    {
        return parent::table($table)->poll(function (): ?string {
            if ($this->dohvatUTijeku()) {
                return '4s';
            }
            $this->javiRezultatDohvata();

            return null;
        });
    }

    private function kljucDohvata(): string
    {
        return 'eracun-dohvat-'.filament()->getTenant()->id;
    }

    private function dohvatUTijeku(): bool
    {
        return (Cache::get($this->kljucDohvata())['stanje'] ?? '') === 'u_tijeku';
    }

    private function javiRezultatDohvata(): void
    {
        $rez = Cache::get($this->kljucDohvata());
        if (! $rez || ($rez['stanje'] ?? '') === 'u_tijeku') {
            return;
        }
        Cache::forget($this->kljucDohvata());

        $n = Notification::make();
        if ($rez['stanje'] === 'greska') {
            $n->title('Greška pri dohvaćanju eRačuna')->body($rez['poruka'])->danger();
        } else {
            $n->title('eRačuni dohvaćeni')->body('Pronađeno: '.$rez['ukupno'].', novih: '.$rez['novi'])->success();
        }
        $n->send();
    }

    public function getSubheading(): ?string
    {
        $tvrtkaId = filament()->getTenant()->id;
        if ((Cache::get('eracun-dohvat-'.$tvrtkaId)['stanje'] ?? '') === 'u_tijeku') {
            return 'Provjera na FINA-i je u tijeku… popis će se sam osvježiti kad FINA odgovori (1–2 min).';
        }

        $p = TvrtkaPostavke::where('tvrtka_id', $tvrtkaId)->first();
        if (! $p?->eracun_provjereno_at) {
            return 'FINA još nije provjerena. Automatska provjera je svako jutro u 07:00.';
        }

        $kad = 'Zadnja provjera na FINA-i: '.$p->eracun_provjereno_at->format('d.m.Y. \u H:i');
        if ($p->eracun_provjera_greska) {
            return $kad.' – neuspješna (FINA nije odgovorila). Automatska provjera je svako jutro u 07:00.';
        }

        return $kad.' – dohvaćeno računa: '.$p->eracun_provjera_ukupno.', novih: '.$p->eracun_provjera_novih
            .' (zadnjih 90 dana). Automatska provjera je svako jutro u 07:00.';
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('dohvati')
                ->label('Dohvati s FINA-e')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('info')
                ->requiresConfirmation()
                ->modalHeading('Dohvati primljene eRačune')
                ->modalDescription('Provjeriti FINA servis za nove primljene eRačune? FINA zna odgovarati 1–2 minute, provjera ide u pozadini.')
                ->action(function () {
                    $tvrtka = filament()->getTenant();
                    $kljuc = 'eracun-dohvat-'.$tvrtka->id;

                    if ((Cache::get($kljuc)['stanje'] ?? '') === 'u_tijeku') {
                        Notification::make()->title('Provjera je već u tijeku')
                            ->body('Popis će se sam osvježiti kad FINA odgovori.')->info()->send();

                        return;
                    }

                    $postavke = TvrtkaPostavke::where('tvrtka_id', $tvrtka->id)->first();
                    $email = auth()->user()?->email;
                    $link = UlazniEracunResource::getUrl('index', tenant: $tvrtka);
                    Cache::put($kljuc, ['stanje' => 'u_tijeku'], now()->addMinutes(10));

                    dispatch(function () use ($postavke, $kljuc, $email, $link) {
                        set_time_limit(0);
                        $tvrtka = $postavke->tvrtka;
                        $zadnjiId = (int) UlazniEracun::where('tvrtka_id', $tvrtka->id)->max('id');
                        try {
                            $rez = EracunService::dohvatiPrimljene($postavke);
                        } catch (Throwable $e) {
                            Log::warning("eRačun ručni dohvat ({$tvrtka->naziv}): ".$e->getMessage());
                            Cache::put($kljuc, ['stanje' => 'greska', 'poruka' => $e->getMessage()], now()->addHour());

                            return;
                        }
                        Cache::put($kljuc, ['stanje' => 'gotovo'] + $rez, now()->addHour());

                        if ($rez['novi'] > 0 && $email) {
                            $novi = UlazniEracun::where('tvrtka_id', $tvrtka->id)->where('id', '>', $zadnjiId)->orderBy('id')->get();
                            try {
                                Mail::to($email)->send(new UlazniEracuniMail($tvrtka, $novi, $link));
                            } catch (Throwable $e) {
                                Log::error('eRačun ručni dohvat: mail nije poslan: '.$e->getMessage());
                            }
                        }
                    })->afterResponse();

                    Notification::make()
                        ->title('Provjera pokrenuta')
                        ->body('FINA odgovara sporo (1–2 min), popis će se sam osvježiti kad odgovori; za nove eRačune stiže i mail.')
                        ->info()
                        ->send();
                }),
        ];
    }
}
