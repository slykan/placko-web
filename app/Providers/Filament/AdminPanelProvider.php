<?php

namespace App\Providers\Filament;

use App\Models\Tvrtka;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Blade;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(\App\Filament\Pages\Auth\Login::class)
            ->registration(\App\Support\Aplikacija::bezRegistracije() ? null : \App\Filament\Pages\Auth\Register::class)
            ->colors([
                'primary' => Color::hex('#2ba99b'),
            ])
            // Naslov taba ("Klijenti - Plačko"); bez ovoga Filament uzme APP_NAME ("Laravel").
            ->brandName('Plačko')
            ->brandLogo(asset('img/placko-logo.svg'))
            ->brandLogoHeight('2rem')
            ->favicon(asset('img/placko-icon.svg'))
            ->maxContentWidth('full')
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('partials.pwa-head'))
            // Na mobitelu redovi tablica postaju kartice s gumbima na dnu (bez vodoravnog scrolla)
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('partials.mobilne-tablice'))
            // Push obavijesti o novostima (preglednik i Android aplikacija)
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('partials.push'))
            // Puls statistika posjeta (puls.on-click.hr), bez kolačića
            ->renderHook(PanelsRenderHook::BODY_END, fn () => view('partials.puls'))
            // Reklama na dnu stranice samo za Starter paket (Pro/Business bez reklama)
            ->renderHook(PanelsRenderHook::PAGE_END, fn () => view('partials.reklama-app'))
            // Paket korisnika + gumb Nadogradi u gornjoj traci
            ->renderHook(PanelsRenderHook::USER_MENU_BEFORE, fn () => view('partials.paket-oznaka'))
            // Zvono s novostima (objave kategorije "novosti") lijevo od korisničkog izbornika
            ->renderHook(PanelsRenderHook::USER_MENU_BEFORE, fn () => Blade::render('@livewire(\'novosti-zvono\')'))
            ->tenant(Tvrtka::class, slugAttribute: 'id')
            ->tenantRegistration(\App\Support\Aplikacija::bezRegistracije() ? null : \App\Filament\Pages\RegisterTvrtka::class)
            // Administrator je zadnja grupa u izborniku (vidljiva samo adminima)
            ->navigationGroups(['Skladište', 'Administrator'])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
