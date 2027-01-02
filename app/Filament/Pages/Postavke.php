<?php

namespace App\Filament\Pages;

use App\Models\Racun;
use App\Models\TvrtkaPostavke;
use App\Services\EracunService;
use App\Services\PretplataPodsjetnikService;
use App\Support\BrisanjeRacuna;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Actions\Action as FormAction;
use Filament\Forms\Components\Actions as FormActions;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class Postavke extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Postavke';

    protected static ?string $title = 'Postavke';

    protected static ?int $navigationSort = 99;

    protected static string $view = 'filament.pages.postavke';

    public ?array $korisnikData = [];

    public ?array $smtpData = [];

    public ?array $emailData = [];

    public ?array $pretplateData = [];

    public ?array $fiskalizacijaData = [];

    public ?array $eracunData = [];

    public ?array $zalihaData = [];

    public ?array $numeracijaData = [];

    public function mount(): void
    {
        $user = auth()->user();
        $postavke = TvrtkaPostavke::firstOrCreate(
            ['tvrtka_id' => filament()->getTenant()->id],
            ['pretplate_dani_upozorenja' => '30,15,1']
        );

        $this->korisnikForm->fill([
            'user_name' => $user->name,
            'user_email' => $user->email,
        ]);

        $this->smtpForm->fill([
            'smtp_host' => $postavke->smtp_host,
            'smtp_port' => $postavke->smtp_port ?? 587,
            'smtp_user' => $postavke->smtp_user,
            'smtp_sigurnost' => $postavke->smtp_sigurnost ?? 'tls',
            'smtp_from_name' => $postavke->smtp_from_name,
            'smtp_from_email' => $postavke->smtp_from_email,
        ]);

        $this->emailForm->fill([
            'racun_email_predlozak' => $postavke->racun_email_predlozak,
        ]);

        $this->pretplateForm->fill([
            'pretplate_dani_upozorenja' => $postavke->pretplate_dani_upozorenja ?? '30,15,1',
            'pretplate_email_subject' => $postavke->pretplate_email_subject,
            'pretplate_email_cc' => $postavke->pretplate_email_cc ?? filament()->getTenant()->email,
            'pretplate_email_predlozak' => $postavke->pretplate_email_predlozak,
            'pretplate_salji_ponudu' => $postavke->pretplate_salji_ponudu ?? true,
        ]);

        $this->fiskalizacijaForm->fill([
            'fiskalizacija_aktivna' => $postavke->fiskalizacija_aktivna ?? false,
            'fiskalizacija_demo' => $postavke->fiskalizacija_demo ?? false,
            'fina_cert_putanja' => $postavke->fina_cert_putanja,
            'fis_prostor_oznaka' => $postavke->fis_prostor_oznaka ?? '1',
            'fis_uredaj_oznaka' => $postavke->fis_uredaj_oznaka ?? '1',
        ]);

        $this->eracunForm->fill([
            'eracun_aktivan' => $postavke->eracun_aktivan ?? false,
            'eracun_demo' => $postavke->eracun_demo ?? false,
            // middleware radi na našem serveru, pa je adresa za sve ista
            'eracun_middleware_url' => $postavke->eracun_middleware_url ?: 'http://localhost:8888',
            'eracun_jks_uuid' => $postavke->eracun_jks_uuid,
            'eracun_cert_putanja' => $postavke->eracun_cert_putanja,
        ]);

        $this->numeracijaForm->fill([
            'racun_pocetni_broj' => $postavke->racun_pocetni_godina === now()->year ? $postavke->racun_pocetni_broj : null,
        ]);

        $this->zalihaForm->fill([
            'zaliha_dozvoli_negativnu' => $postavke->zaliha_dozvoli_negativnu ?? true,
        ]);
    }

    protected function getForms(): array
    {
        return ['korisnikForm', 'smtpForm', 'emailForm', 'pretplateForm', 'fiskalizacijaForm', 'eracunForm', 'zalihaForm', 'numeracijaForm'];
    }

    public function korisnikForm(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Korisnik')
                    ->description('Promjena korisničkih podataka i lozinke')
                    ->schema([
                        TextInput::make('user_name')
                            ->label('Ime i prezime')
                            ->required(),

                        TextInput::make('user_email')
                            ->label('Email')
                            ->email()
                            ->required(),

                        TextInput::make('user_password')
                            ->label('Nova lozinka')
                            ->password()
                            ->revealable()
                            ->nullable()
                            ->minLength(8),

                        TextInput::make('user_password_confirmation')
                            ->label('Ponovi lozinku')
                            ->password()
                            ->revealable()
                            ->nullable()
                            ->same('user_password'),
                    ])->columns(2),
            ])
            ->statePath('korisnikData');
    }

    public function smtpForm(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Email postavke (SMTP)')
                    ->description('Vlastiti SMTP server za slanje računa i podsjetnika')
                    ->schema([
                        TextInput::make('smtp_host')
                            ->label('SMTP Host'),

                        TextInput::make('smtp_port')
                            ->label('SMTP Port')
                            ->numeric()
                            ->default(587),

                        TextInput::make('smtp_user')
                            ->label('SMTP User'),

                        TextInput::make('smtp_pass')
                            ->label('SMTP Lozinka')
                            ->password()
                            ->revealable()
                            ->placeholder(function () {
                                $ima = TvrtkaPostavke::where('tvrtka_id', filament()->getTenant()->id)->value('smtp_pass');

                                return $ima ? '••••••••' : 'Unesi lozinku';
                            })
                            ->helperText('Ostavi prazno ako ne želiš mijenjati lozinku'),

                        Select::make('smtp_sigurnost')
                            ->label('Sigurnost')
                            ->options([
                                'tls' => 'TLS',
                                'ssl' => 'SSL',
                                'none' => 'Bez sigurnosti',
                            ])
                            ->default('tls')
                            ->native(false),

                        TextInput::make('smtp_from_name')
                            ->label('From Name'),

                        TextInput::make('smtp_from_email')
                            ->label('From Email')
                            ->email(),

                        FormActions::make([
                            FormAction::make('testirajSmtp')
                                ->label('Pošalji testni email')
                                ->icon('heroicon-o-paper-airplane')
                                ->color('gray')
                                ->action(function () {
                                    $this->testirajSmtp();
                                }),
                        ])->columnSpanFull(),
                    ])->columns(2),
            ])
            ->statePath('smtpData');
    }

    public function emailForm(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Predložak email-a za račune')
                    ->description('Poruka koja se šalje uz račun. Tagovi: {klijent}, {broj}, {datum}, {ukupno}, {tvrtka}, {vlasnik}')
                    ->schema([
                        Textarea::make('racun_email_predlozak')
                            ->label('Predložak poruke')
                            ->rows(6)
                            ->placeholder("Poštovani {klijent},\n\nu privitku se nalazi račun broj {broj}.\n\nSrdačan pozdrav,\n{tvrtka}, vl. {vlasnik}")
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('emailData');
    }

    public function pretplateForm(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Postavke obavijesti za pretplate')
                    ->description('Automatsko slanje podsjetnika klijentima kada pretplate ističu')
                    ->schema([
                        TextInput::make('pretplate_dani_upozorenja')
                            ->label('Slanje obavijesti prije isteka (u danima)')
                            ->placeholder('npr. 30,15,1')
                            ->helperText('Unesite dane odvojene zarezom')
                            ->default('30,15,1'),

                        TextInput::make('pretplate_email_subject')
                            ->label('Naslov (Subject) emaila')
                            ->placeholder('Podsjetnik: pretplata ističe za {dani} dana')
                            ->helperText('Dostupne varijable: {klijent}, {usluga}, {datum_isteka}, {dani}, {tvrtka}'),

                        TextInput::make('pretplate_email_cc')
                            ->label('CC (kopija emaila)')
                            ->email()
                            ->helperText('Email adresa koja prima kopiju svake obavijesti'),

                        Toggle::make('pretplate_salji_ponudu')
                            ->label('Uz podsjetnik pošalji ponudu za obnovu (PDF) i podatke za uplatu s barkodom „Slikaj i plati”')
                            ->helperText('Ponuda se sama izradi iz stavki pretplate (vidi se u Ponudama). Potreban je IBAN u podacima tvrtke.')
                            ->default(true)
                            ->columnSpanFull(),

                        Textarea::make('pretplate_email_predlozak')
                            ->label('Predložak email poruke')
                            ->rows(10)
                            ->placeholder(PretplataPodsjetnikService::PREDLOZAK)
                            ->helperText('Prazno = zadani tekst (prikazan u polju). Varijable: {klijent}, {usluga}, {datum_isteka}, {cijena}, {opis}, {tvrtka}, {dani}, {broj_ponude}, {iban}, {poziv_na_broj}. Podaci za uplatu i barkod dodaju se ispod teksta sami.')
                            ->columnSpanFull(),
                    ])->columns(2),
            ])
            ->statePath('pretplateData');
    }

    public function spremiKorisnika(): void
    {
        $data = $this->korisnikForm->getState();
        $user = auth()->user();

        $user->name = $data['user_name'];
        $user->email = $data['user_email'];

        if (! empty($data['user_password'])) {
            $user->password = bcrypt($data['user_password']);
        }

        $user->save();

        Notification::make()->title('Korisnički podaci spremljeni')->success()->send();
    }

    public function spremiSmtp(): void
    {
        $data = $this->smtpForm->getState();
        $tvrtkaId = filament()->getTenant()->id;

        $postojecaLozinka = TvrtkaPostavke::where('tvrtka_id', $tvrtkaId)->value('smtp_pass');

        TvrtkaPostavke::updateOrCreate(
            ['tvrtka_id' => $tvrtkaId],
            [
                'smtp_host' => $data['smtp_host'] ?? null,
                'smtp_port' => $data['smtp_port'] ?? 587,
                'smtp_user' => $data['smtp_user'] ?? null,
                'smtp_pass' => ! empty($data['smtp_pass']) ? $data['smtp_pass'] : $postojecaLozinka,
                'smtp_sigurnost' => $data['smtp_sigurnost'] ?? 'tls',
                'smtp_from_name' => $data['smtp_from_name'] ?? null,
                'smtp_from_email' => $data['smtp_from_email'] ?? null,
            ]
        );

        Notification::make()->title('SMTP postavke spremljene')->success()->send();
    }

    public function testirajSmtp(): void
    {
        $tvrtkaId = filament()->getTenant()->id;
        $postavke = TvrtkaPostavke::where('tvrtka_id', $tvrtkaId)->first();
        $korisnik = auth()->user();

        if (! $postavke?->smtp_host || ! $postavke?->smtp_user || ! $postavke?->smtp_pass) {
            Notification::make()->title('SMTP nije konfiguriran')->body('Unesite i spremite SMTP postavke prije testiranja.')->warning()->send();

            return;
        }

        try {
            config([
                'mail.mailers.smtp.host' => $postavke->smtp_host,
                'mail.mailers.smtp.port' => $postavke->smtp_port ?? 587,
                'mail.mailers.smtp.username' => $postavke->smtp_user,
                'mail.mailers.smtp.password' => $postavke->smtp_pass,
                'mail.mailers.smtp.encryption' => $postavke->smtp_sigurnost ?? 'tls',
                'mail.from.address' => $postavke->smtp_from_email ?? $postavke->smtp_user,
                'mail.from.name' => $postavke->smtp_from_name ?? filament()->getTenant()->naziv,
            ]);

            Mail::mailer('smtp')->raw(
                "Ovo je testni email iz aplikacije Placko.\n\nSMTP konfiguracija radi ispravno.\n\nHost: {$postavke->smtp_host}",
                function ($message) use ($korisnik) {
                    $message->to($korisnik->email, $korisnik->name)
                        ->subject('Test SMTP – Placko');
                }
            );

            Notification::make()->title('Testni email poslan!')->body("Email poslan na {$korisnik->email}")->success()->send();
        } catch (\Throwable $e) {
            Notification::make()->title('Greška pri slanju')->body($e->getMessage())->danger()->send();
        }
    }

    public function spremiEmail(): void
    {
        $data = $this->emailForm->getState();

        TvrtkaPostavke::updateOrCreate(
            ['tvrtka_id' => filament()->getTenant()->id],
            ['racun_email_predlozak' => $data['racun_email_predlozak'] ?? null]
        );

        Notification::make()->title('Predložak e-maila za račune spremljen')->success()->send();
    }

    public function spremiPretplate(): void
    {
        $data = $this->pretplateForm->getState();

        TvrtkaPostavke::updateOrCreate(
            ['tvrtka_id' => filament()->getTenant()->id],
            [
                'pretplate_dani_upozorenja' => $data['pretplate_dani_upozorenja'] ?? '30,15,1',
                'pretplate_email_subject' => $data['pretplate_email_subject'] ?? null,
                'pretplate_email_cc' => $data['pretplate_email_cc'] ?? null,
                'pretplate_email_predlozak' => $data['pretplate_email_predlozak'] ?? null,
                'pretplate_salji_ponudu' => (bool) ($data['pretplate_salji_ponudu'] ?? true),
            ]
        );

        Notification::make()->title('Postavke pretplata spremljene')->success()->send();
    }

    public function fiskalizacijaForm(Form $form): Form
    {
        $tvrtkaId = filament()->getTenant()->id;

        return $form
            ->schema([
                Section::make('Fiskalizacija')
                    ->description('Fiskalizacija gotovinske naplate sukladno Zakonu o fiskalizaciji (NN 133/12). Potreban je važeći FINA certifikat.')
                    ->schema([
                        Toggle::make('fiskalizacija_aktivna')
                            ->label('Aktiviraj fiskalizaciju')
                            ->helperText('Uključi ako naplaćuješ gotovinom ili karticom')
                            ->columnSpanFull(),

                        Toggle::make('fiskalizacija_demo')
                            ->label('Demo način rada')
                            ->helperText('Koristi FINA demo certifikat i testni CIS server — isključi za produkciju')
                            ->columnSpanFull(),

                        FileUpload::make('fina_cert_putanja')
                            ->label('FINA certifikat (.p12)')
                            ->disk('local')
                            ->directory('fina/'.$tvrtkaId)
                            ->acceptedFileTypes(['application/x-pkcs12', 'application/octet-stream'])
                            ->maxSize(2048)
                            ->helperText('Sprema se sigurno na server — privatna lokacija')
                            ->columnSpan(['lg' => 2]),

                        TextInput::make('fina_cert_lozinka')
                            ->label('Lozinka certifikata')
                            ->password()
                            ->revealable()
                            ->placeholder(function () use ($tvrtkaId) {
                                $postavke = TvrtkaPostavke::where('tvrtka_id', $tvrtkaId)->first();

                                return $postavke?->fina_cert_lozinka ? '••••••••' : '';
                            })
                            ->helperText('Ostavi prazno ako ne mijenjаš lozinku')
                            ->columnSpan(['lg' => 2]),

                        TextInput::make('fis_prostor_oznaka')
                            ->label('Oznaka poslovnog prostora')
                            ->default('1')
                            ->helperText('Prema prijavi u ePorezna — obično "1"')
                            ->columnSpan(['lg' => 1]),

                        TextInput::make('fis_uredaj_oznaka')
                            ->label('Oznaka naplatnog uređaja')
                            ->default('1')
                            ->helperText('Prema prijavi u ePorezna — obično "1"')
                            ->columnSpan(['lg' => 1]),
                    ])->columns(2),
            ])
            ->statePath('fiskalizacijaData');
    }

    public function testirajCertifikat(): void
    {
        $tvrtkaId = filament()->getTenant()->id;
        $postavke = TvrtkaPostavke::where('tvrtka_id', $tvrtkaId)->first();

        if (! $postavke?->fina_cert_putanja) {
            Notification::make()->title('Certifikat nije uploadan')->warning()->send();

            return;
        }

        $certPutanja = Storage::disk('local')->path($postavke->fina_cert_putanja);

        if (! file_exists($certPutanja)) {
            Notification::make()->title('Certifikat nije pronađen na serveru')->danger()->send();

            return;
        }

        $lozinka = $postavke->fina_cert_lozinka ?? '';

        // Legacy OpenSSL provider za FINA certifikate
        if (file_exists(base_path('openssl-legacy.cnf'))) {
            putenv('OPENSSL_CONF='.base_path('openssl-legacy.cnf'));
        }

        // Pokušaj otvoriti PKCS#12 certifikat
        $result = openssl_pkcs12_read(file_get_contents($certPutanja), $certs, $lozinka);

        if ($result) {
            Notification::make()
                ->title('Certifikat je ispravan')
                ->body('Lozinka je točna i certifikat se može koristiti za fiskalizaciju.')
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('Certifikat nije ispravan')
                ->body('Lozinka je pogrešna ili je certifikat oštećen. Provjerite .p12 datoteku i lozinku.')
                ->danger()
                ->send();
        }
    }

    public function spreminiFiskalizaciju(): void
    {
        $data = $this->fiskalizacijaForm->getState();
        $tvrtkaId = filament()->getTenant()->id;

        $update = [
            'fiskalizacija_aktivna' => $data['fiskalizacija_aktivna'] ?? false,
            'fiskalizacija_demo' => $data['fiskalizacija_demo'] ?? false,
            'fis_prostor_oznaka' => $data['fis_prostor_oznaka'] ?? '1',
            'fis_uredaj_oznaka' => $data['fis_uredaj_oznaka'] ?? '1',
        ];

        // FileUpload vraća array ili string
        $cert = $data['fina_cert_putanja'] ?? null;
        if (is_array($cert)) {
            $cert = array_values($cert)[0] ?? null;
        }
        if (! empty($cert)) {
            // Obriši stare certifikate iz direktorija
            $stariCert = TvrtkaPostavke::where('tvrtka_id', $tvrtkaId)->value('fina_cert_putanja');
            if ($stariCert && $stariCert !== $cert) {
                Storage::disk('local')->delete($stariCert);
            }
            // Obriši sve ostale .p12 fajlove u direktoriju
            $dir = 'fina/'.$tvrtkaId;
            foreach (Storage::disk('local')->files($dir) as $file) {
                if ($file !== $cert) {
                    Storage::disk('local')->delete($file);
                }
            }
            $update['fina_cert_putanja'] = $cert;
        }

        if (! empty($data['fina_cert_lozinka'])) {
            $update['fina_cert_lozinka'] = $data['fina_cert_lozinka'];
        }

        TvrtkaPostavke::updateOrCreate(['tvrtka_id' => $tvrtkaId], $update);

        Notification::make()->title('Postavke fiskalizacije spremljene')->success()->send();
    }

    public function eracunForm(Form $form): Form
    {
        $tvrtkaId = filament()->getTenant()->id;

        return $form
            ->schema([
                Section::make('eRačun (FINA Middleware)')
                    ->description('Elektroničko fakturiranje putem FINA eRačun Middlewarea. Middleware mora biti instaliran i pokrenut na serveru.')
                    ->schema([
                        Toggle::make('eracun_aktivan')
                            ->label('Aktiviraj eRačun')
                            ->helperText('Omogući slanje i primanje eRačuna putem middlewarea')
                            ->columnSpanFull(),

                        Toggle::make('eracun_demo')
                            ->label('Demo (prezentacijska) okolina')
                            ->helperText('Koristi FINA prezentacijski server — isključi za produkciju')
                            ->columnSpanFull(),

                        TextInput::make('eracun_middleware_url')
                            ->label('Middleware URL')
                            ->placeholder('http://localhost:8888')
                            ->helperText('Adresa FINA eRačun Middlewarea na Plačko serveru, ne treba mijenjati.')
                            ->url()
                            ->columnSpanFull(),

                        TextInput::make('eracun_jks_uuid')
                            ->label('JKS UUID')
                            ->placeholder('Popunit će se sam nakon spremanja')
                            ->helperText('Ne upisuj ručno: kad dodaš certifikat (.p12) i lozinku i klikneš Spremi, Plačko ga sam registrira u middlewareu i ovdje upiše UUID.')
                            ->columnSpanFull(),

                        FileUpload::make('eracun_cert_putanja')
                            ->label('eRačun certifikat (.p12)')
                            ->disk('local')
                            ->directory('eracun/'.$tvrtkaId)
                            ->acceptedFileTypes(['application/x-pkcs12', 'application/octet-stream'])
                            ->maxSize(2048)
                            ->helperText('Isti FINA certifikat kao za fiskalizaciju. Dodaj ga 24 sata nakon preuzimanja s FINA-e.')
                            ->columnSpan(['lg' => 2]),

                        TextInput::make('eracun_cert_lozinka')
                            ->label('Lozinka certifikata')
                            ->password()
                            ->revealable()
                            ->placeholder(function () use ($tvrtkaId) {
                                $postavke = TvrtkaPostavke::where('tvrtka_id', $tvrtkaId)->first();

                                return $postavke?->eracun_cert_lozinka ? '••••••••' : '';
                            })
                            ->helperText('Ostavi prazno ako ne mijenjаš lozinku')
                            ->columnSpan(['lg' => 2]),
                    ])->columns(2),
            ])
            ->statePath('eracunData');
    }

    public function spremiEracun(): void
    {
        $data = $this->eracunForm->getState();
        $tvrtkaId = filament()->getTenant()->id;

        $update = [
            'eracun_aktivan' => $data['eracun_aktivan'] ?? false,
            'eracun_demo' => $data['eracun_demo'] ?? false,
            'eracun_middleware_url' => $data['eracun_middleware_url'] ?? null,
            'eracun_jks_uuid' => $data['eracun_jks_uuid'] ?? null,
        ];

        // Certifikat — čisti stari ako je novi uploadан
        $cert = $data['eracun_cert_putanja'] ?? null;
        if (is_array($cert)) {
            $cert = array_values($cert)[0] ?? null;
        }
        if (! empty($cert)) {
            $stariCert = TvrtkaPostavke::where('tvrtka_id', $tvrtkaId)->value('eracun_cert_putanja');
            if ($stariCert && $stariCert !== $cert) {
                Storage::disk('local')->delete($stariCert);
            }
            $dir = 'eracun/'.$tvrtkaId;
            foreach (Storage::disk('local')->files($dir) as $file) {
                if ($file !== $cert) {
                    Storage::disk('local')->delete($file);
                }
            }
            $update['eracun_cert_putanja'] = $cert;
        }

        if (! empty($data['eracun_cert_lozinka'])) {
            $update['eracun_cert_lozinka'] = $data['eracun_cert_lozinka'];
        }

        // Auto-registracija certifikata u middlewareu kad se uploada novi cert
        $middlewareUrl = $data['eracun_middleware_url'] ?? null;
        if (! empty($cert) && ! empty($middlewareUrl)) {
            $postojecePostavke = TvrtkaPostavke::where('tvrtka_id', $tvrtkaId)->first();
            $certLozinka = ! empty($data['eracun_cert_lozinka'])
                ? $data['eracun_cert_lozinka']
                : $postojecePostavke?->eracun_cert_lozinka;

            if ($certLozinka) {
                try {
                    $stariUuid = $postojecePostavke?->eracun_jks_uuid;
                    $uuid = EracunService::registrirajCertifikat(
                        $cert,
                        $certLozinka,
                        $middlewareUrl,
                        $data['eracun_demo'] ?? false,
                        $stariUuid
                    );
                    $update['eracun_jks_uuid'] = $uuid;
                } catch (\Throwable $e) {
                    Log::warning('Auto-registracija eRačun certifikata neuspješna: '.$e->getMessage());
                    Notification::make()
                        ->title('Certifikat nije automatski registriran u middlewareu')
                        ->body($e->getMessage())
                        ->warning()
                        ->send();
                }
            }
        }

        TvrtkaPostavke::updateOrCreate(['tvrtka_id' => $tvrtkaId], $update);

        // Osvježi UUID u formi bez refresha stranice
        if (isset($update['eracun_jks_uuid'])) {
            $this->eracunData['eracun_jks_uuid'] = $update['eracun_jks_uuid'];
        }

        Notification::make()->title('eRačun postavke spremljene')->success()->send();
    }

    public function testirajEracunCertifikat(): void
    {
        $tvrtkaId = filament()->getTenant()->id;
        $postavke = TvrtkaPostavke::where('tvrtka_id', $tvrtkaId)->first();

        if (! $postavke?->eracun_cert_putanja) {
            Notification::make()->title('eRačun certifikat nije uploadан')->warning()->send();

            return;
        }

        try {
            $info = EracunService::testirajEracunCertifikat(
                $postavke->eracun_cert_putanja,
                $postavke->eracun_cert_lozinka ?? ''
            );

            Notification::make()
                ->title('eRačun certifikat je ispravan')
                ->body('Subjekt: '.$info['subjekt']."\nIzdavač: ".$info['izdavac']."\nVrijedi do: ".$info['vrijedi_do'])
                ->success()
                ->send();
        } catch (\RuntimeException $e) {
            Notification::make()
                ->title('eRačun certifikat nije ispravan')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function testirajMiddleware(): void
    {
        $tvrtkaId = filament()->getTenant()->id;
        $postavke = TvrtkaPostavke::where('tvrtka_id', $tvrtkaId)->first();

        if (! $postavke?->eracun_middleware_url) {
            Notification::make()->title('Middleware URL nije konfiguriran')->warning()->send();

            return;
        }

        $baseUrl = rtrim($postavke->eracun_middleware_url, '/');

        // Provjeri je li middleware uopće dostupan
        try {
            $health = Http::timeout(5)->get($baseUrl.'/actuator/health');
            if (! $health->successful()) {
                Notification::make()->title('Middleware nije dostupan')->body('Health check nije OK.')->danger()->send();

                return;
            }
        } catch (\Throwable $e) {
            Notification::make()->title('Middleware nije dostupan')->body($e->getMessage())->danger()->send();

            return;
        }

        // Ako nema UUID, samo javi da je middleware živ
        if (empty($postavke->eracun_jks_uuid)) {
            Notification::make()->title('Middleware dostupan')->body('Middleware radi, ali JKS UUID nije konfiguriran.')->warning()->send();

            return;
        }

        // Testiraj FINA vezu putem echo endpointa
        $okolina = $postavke->eracun_demo ? 'prez' : 'prod';
        $url = $baseUrl.'/pki/echoB2B/'.$okolina.'/'.$postavke->eracun_jks_uuid;

        try {
            $response = Http::timeout(10)
                ->withHeaders(['Content-Type' => 'application/xml', 'Accept' => 'application/xml'])
                ->post($url);

            if ($response->successful() || str_contains($response->body(), 'zaprimljena')) {
                Notification::make()->title('FINA veza OK')->body('Middleware i FINA certifikat rade ispravno.')->success()->send();
            } else {
                Notification::make()->title('Middleware dostupan, FINA greška')->body('HTTP '.$response->status().': '.$response->body())->warning()->send();
            }
        } catch (\Throwable $e) {
            Notification::make()->title('Greška pri testiranju FINA veze')->body($e->getMessage())->danger()->send();
        }
    }

    public function numeracijaForm(Form $form): Form
    {
        $godina = now()->year;

        return $form
            ->schema([
                Section::make('Numeracija računa')
                    ->description('Nastavak numeracije ako ste ove godine već izdavali račune u drugom programu')
                    ->schema([
                        TextInput::make('racun_pocetni_broj')
                            ->label("Početni broj računa za {$godina}.")
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->placeholder('1')
                            ->helperText("Npr. ako je zadnji račun izdan u drugom programu bio 57-1-{$godina}, upišite 58. Vrijedi samo za {$godina}. godinu — od 1. siječnja numeracija ponovno kreće od 1. Ostavite prazno za numeraciju od 1."),
                        Placeholder::make('racun_sljedeci')
                            ->label('Sljedeći račun')
                            ->content(function () {
                                $sljedeci = Racun::generiraBroj(filament()->getTenant()->id)['broj'];
                                $zadnji = $this->zadnjiRedniBroj();

                                return $zadnji > 0 ? "{$sljedeci} (zadnji izdani u Plačku: {$zadnji})" : $sljedeci;
                            }),
                    ])
                    ->columns(2),
            ])
            ->statePath('numeracijaData');
    }

    private function zadnjiRedniBroj(): int
    {
        return (int) Racun::where('tvrtka_id', filament()->getTenant()->id)
            ->where('godina', now()->year)
            ->max('redni_broj');
    }

    public function spremiNumeraciju(): void
    {
        $data = $this->numeracijaForm->getState();
        $pocetni = filled($data['racun_pocetni_broj'] ?? null) ? (int) $data['racun_pocetni_broj'] : null;

        // Ne dopuštamo broj koji je već iskorišten — numeracija mora ostati bez duplikata.
        $zadnji = $this->zadnjiRedniBroj();
        if ($pocetni !== null && $pocetni <= $zadnji) {
            Notification::make()
                ->title('Broj je već iskorišten')
                ->body("U Plačku je ove godine već izdan račun s rednim brojem {$zadnji}. Početni broj mora biti veći od {$zadnji}.")
                ->danger()
                ->send();

            return;
        }

        TvrtkaPostavke::updateOrCreate(
            ['tvrtka_id' => filament()->getTenant()->id],
            [
                'racun_pocetni_broj' => $pocetni,
                'racun_pocetni_godina' => $pocetni !== null ? now()->year : null,
            ]
        );

        Notification::make()
            ->title('Numeracija računa spremljena')
            ->body('Sljedeći račun: '.Racun::generiraBroj(filament()->getTenant()->id)['broj'])
            ->success()
            ->send();
    }

    public function zalihaForm(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Skladište')
                    ->description('Ponašanje sustava zaliha kod izdavanja računa')
                    ->schema([
                        Toggle::make('zaliha_dozvoli_negativnu')
                            ->label('Dopusti negativnu zalihu')
                            ->helperText('Uključeno (preporučeno): račun se izdaje i kad nema dovoljno zalihe, samo se prikazuje upozorenje. Isključeno: izdavanje računa se blokira dok se zaliha ne uskladi.')
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('zalihaData');
    }

    public function spremiZalihu(): void
    {
        $data = $this->zalihaForm->getState();

        TvrtkaPostavke::updateOrCreate(
            ['tvrtka_id' => filament()->getTenant()->id],
            ['zaliha_dozvoli_negativnu' => $data['zaliha_dozvoli_negativnu'] ?? true]
        );

        Notification::make()->title('Postavke skladišta spremljene')->success()->send();
    }

    /** Push obavijesti o novostima: uključeno/isključeno za cijeli račun (svi uređaji). */
    public function prebaciPushObavijesti(): void
    {
        $user = auth()->user();
        $user->push_obavijesti = ! $user->push_obavijesti;
        $user->save();

        if (! $user->push_obavijesti) {
            $user->pushPretplate()->delete();
            $user->mobilePushDevices()->delete();
        }

        Notification::make()
            ->title($user->push_obavijesti ? 'Obavijesti o novostima su uključene' : 'Obavijesti o novostima su isključene')
            ->success()->send();

        // Ponovno učitavanje osvježi meta oznake koje čitaju preglednik i Android aplikacija.
        $this->redirect(static::getUrl());
    }

    /** Opasna zona: trajno brisanje računa i svih podataka (vidi App\Support\BrisanjeRacuna). */
    public function obrisiRacunAction(): Action
    {
        return Action::make('obrisiRacun')
            ->label('Obriši račun i sve podatke')
            ->color('danger')
            ->icon('heroicon-o-trash')
            ->requiresConfirmation()
            ->modalIcon('heroicon-o-exclamation-triangle')
            ->modalHeading('Trajno brisanje računa')
            ->modalDescription('Brišu se tvoj korisnički račun i sve tvrtke kojima si jedini korisnik: računi, ponude, klijenti, usluge, skladište, radni nalozi, pretplate, certifikati i arhivirani PDF-ovi. Ovo se ne može poništiti.')
            ->modalSubmitActionLabel('Trajno obriši')
            ->form([
                TextInput::make('potvrda')
                    ->label('Za potvrdu upiši svoju email adresu')
                    ->placeholder(auth()->user()->email)
                    ->required()
                    ->rule(fn () => function (string $attribute, $value, \Closure $fail) {
                        if (mb_strtolower(trim((string) $value)) !== mb_strtolower(auth()->user()->email)) {
                            $fail('Email adresa se ne podudara.');
                        }
                    }),
            ])
            ->action(function () {
                $user = auth()->user();

                // Odjava PRIJE brisanja: logout() sprema novi remember_token na korisnika
                // i time bi ga nakon brisanja ponovno upisao u bazu.
                Filament::auth()->logout();
                session()->invalidate();
                session()->regenerateToken();

                BrisanjeRacuna::obrisi($user->fresh());

                $this->redirect('/brisanje-racuna?obrisan=1');
            });
    }
}
