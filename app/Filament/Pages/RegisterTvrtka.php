<?php

namespace App\Filament\Pages;

use App\Models\Tvrtka;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Pages\Tenancy\RegisterTenant;

class RegisterTvrtka extends RegisterTenant
{
    protected static string $view = 'filament.pages.register-tvrtka';

    public static function getLabel(): string
    {
        return 'Dodaj obrt / tvrtku';
    }

    /** Starter paket ima jednu tvrtku; više tvrtki imaju Pro i Business. */
    public static function canView(): bool
    {
        return ! \App\Support\Aplikacija::bezRegistracije() && (bool) auth()->user()?->mozeDodatiTvrtku();
    }

    public function mount(): void
    {
        abort_if(\App\Support\Aplikacija::bezRegistracije(), 404);
        $user = auth()->user();

        if ($user && ! $user->mozeDodatiTvrtku()) {
            \Filament\Notifications\Notification::make()
                ->title('Više tvrtki dostupno je u Pro paketu')
                ->body(\App\Support\Aplikacija::ios() ? 'Starter paket uključuje jednu tvrtku ili obrt.' : 'Starter paket uključuje jednu tvrtku ili obrt. Za nadogradnju nam se javite putem stranice Pomoć i podrška.')
                ->warning()
                ->persistent()
                ->send();

            $prva = $user->tvrtke()->first();
            $this->redirect($prva ? '/admin/'.$prva->id : '/admin');

            return;
        }

        parent::mount();
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Osnovni podaci')->schema([
                FileUpload::make('logo')
                    ->label('Logo')
                    ->image()
                    ->directory('logos')
                    ->columnSpanFull(),

                TextInput::make('naziv')
                    ->label('Naziv')
                    ->required()
                    ->columnSpanFull(),

                Select::make('vrsta_poslovanja')
                    ->label('Vrsta poslovanja')
                    ->options(Tvrtka::vrstePoslovanja())
                    ->default('pausalni_obrt')
                    ->required()
                    ->native(false)
                    ->columnSpanFull(),

                TextInput::make('vlasnik')
                    ->label('Vlasnik / direktor'),

                TextInput::make('oib')
                    ->label('OIB')
                    ->length(11),

                TextInput::make('nkd')
                    ->label('NKD'),

                TextInput::make('djelatnost')
                    ->label('Djelatnost'),
            ])->columns(2),

            Section::make('Adresa')->schema([
                TextInput::make('adresa')
                    ->label('Adresa'),

                TextInput::make('mjesto')
                    ->label('Mjesto'),

                TextInput::make('po_broj')
                    ->label('Poštanski broj'),
            ])->columns(3),

            Section::make('Bankovni podaci')->schema([
                TextInput::make('iban')
                    ->label('IBAN')
                    ->placeholder('HR1234567890123456789')
                    ->length(21)
                    ->rule('regex:/^HR[0-9]{19}$/')
                    ->validationMessages(['regex' => 'IBAN mora biti u formatu HR + 19 znamenki (ukupno 21 znak).'])
                    ->helperText('Format: HR + 19 znamenki (ukupno 21 znak)'),

                TextInput::make('swift')
                    ->label('SWIFT'),

                TextInput::make('banka')
                    ->label('Banka'),

                TextInput::make('pnb')
                    ->label('Standardizirani PNB (HRXX)')
                    ->default('HR00')
                    ->placeholder('HR00')
                    ->helperText('Model plaćanja za HUB-3 barcode (npr. HR00, HR99). Default: HR00')
                    ->columnSpanFull(),
            ])->columns(3),

            Section::make('Kontakt')->schema([
                TextInput::make('kontakt_broj')
                    ->label('Kontakt broj')
                    ->tel(),

                TextInput::make('email')
                    ->label('Email')
                    ->email(),

                TextInput::make('web_mjesto')
                    ->label('Web mjesto')
                    ->url(),

                TextInput::make('oznaka_operatera')
                    ->label('Oznaka operatera (npr. AF)'),
            ])->columns(2),

            Section::make('PDV')->schema([
                Toggle::make('u_sustavu_pdv')
                    ->label('U sustavu PDV-a')
                    ->helperText('Ako ste u sustavu PDV-a, PDV će se prikazivati na računima')
                    ->default(false)
                    ->inline(false),
            ]),

            Section::make('Napomena na računu')->schema([
                Textarea::make('napomena')
                    ->label('Napomena (prikazuje se na dnu računa)')
                    ->rows(3)
                    ->columnSpanFull(),
            ]),
        ]);
    }

    protected function getFormActions(): array
    {
        return [
            ...parent::getFormActions(),
            Action::make('odustani')
                ->label('Odustani')
                ->color('gray')
                ->url(fn () => auth()->user()->tvrtke()->first()
                    ? '/admin/' . auth()->user()->tvrtke()->first()->id
                    : '/')
                ->visible(fn () => auth()->user()->tvrtke()->exists()),
        ];
    }

    protected function handleRegistration(array $data): Tvrtka
    {
        $tvrtka = Tvrtka::create($data);
        $tvrtka->users()->attach(auth()->user());

        return $tvrtka;
    }
}
