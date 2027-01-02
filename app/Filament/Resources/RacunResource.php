<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RacunResource\Pages;
use App\Mail\RacunMail;
use App\Models\Klijent;
use App\Models\Ponuda;
use App\Models\Racun;
use App\Models\TvrtkaPostavke;
use App\Models\Usluga;
use App\Services\EracunService;
use App\Services\FiskalizacijaService;
use App\Services\Hub3Service;
use App\Services\ZalihaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RacunResource extends Resource
{
    protected static ?string $model = Racun::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Izlazni računi (IRA)';

    protected static ?string $modelLabel = 'Račun';

    protected static ?string $pluralModelLabel = 'Računi';

    protected static ?int $navigationSort = 4;

    protected static ?string $tenantRelationshipName = 'racuni';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('eRačun')
                ->schema(fn (?Racun $record) => collect($record ? EracunService::pregled($record) : [])
                    ->map(fn ($v, $k) => \Filament\Forms\Components\Placeholder::make('eracun_'.Str::slug($k, '_'))->label($k)->content($v))
                    ->values()->all())
                ->columns(['default' => 2, 'lg' => 3])
                ->collapsible()
                ->visible(fn (?Racun $record) => $record?->poslan_eracun_at !== null),
            Section::make()->schema([
                // Kupac - searchable
                Select::make('klijent_id')
                    ->label('Kupac')
                    ->options(fn () => Klijent::where('tvrtka_id', filament()->getTenant()->id)
                        ->orderBy('naziv')
                        ->pluck('naziv', 'id'))
                    ->searchable()
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('broj')
                    ->label('Broj računa')
                    ->disabled()
                    ->dehydrated()
                    ->columnSpan(['lg' => 1]),

                DatePicker::make('datum_izdavanja')
                    ->label('Datum izdavanja')
                    ->default(today())
                    ->required()
                    ->native(false)
                    ->displayFormat('d.m.Y.')
                    ->columnSpan(['lg' => 1]),

                TextInput::make('vrijeme_izdavanja')
                    ->label('Vrijeme izdavanja')
                    ->default(now()->format('H:i'))
                    ->placeholder('HH:MM')
                    ->mask('99:99')
                    ->rule('regex:/^([01]\d|2[0-3]):([0-5]\d)$/')
                    ->columnSpan(['lg' => 1]),

                DatePicker::make('datum_dospijeca')
                    ->label('Datum dospijeća')
                    ->default(today())
                    ->native(false)
                    ->displayFormat('d.m.Y.')
                    ->columnSpan(['lg' => 1]),

                DatePicker::make('datum_isporuke')
                    ->label('Datum isporuke')
                    ->default(today())
                    ->native(false)
                    ->displayFormat('d.m.Y.')
                    ->columnSpan(['lg' => 1]),

                TextInput::make('mjesto_izdavanja')
                    ->label('Mjesto izdavanja')
                    ->default(fn () => filament()->getTenant()->mjesto)
                    ->columnSpan(['lg' => 1]),

                Select::make('nacin_placanja')
                    ->label('Način plaćanja')
                    ->options([
                        'transakcijski' => 'Transakcijski račun',
                        'gotovina' => 'Gotovina',
                        'kartica' => 'Kartica',
                        'virman' => 'Virman',
                    ])
                    ->default('transakcijski')
                    ->native(false)
                    ->columnSpan(['lg' => 1]),

                Textarea::make('napomena')
                    ->label('Napomena')
                    ->default(fn () => filament()->getTenant()->napomena)
                    ->rows(2)
                    ->columnSpanFull(),
            ])->columns(3),

            // Stavke - Repeater s pretragom usluga
            Section::make('Stavke')->schema([
                Repeater::make('stavke')
                    ->schema([
                        Hidden::make('id'),

                        // Red 1: Usluga, Naziv, Opis
                        Select::make('usluga_id')
                            ->label('Usluga / Proizvod')
                            ->options(fn () => Usluga::where('tvrtka_id', filament()->getTenant()->id)
                                ->orderBy('naziv')
                                ->pluck('naziv', 'id'))
                            ->searchable()
                            ->nullable()
                            ->live()
                            ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                if (! $state) {
                                    static::izracunajStavkuIUkupno($get, $set);

                                    return;
                                }
                                $usluga = Usluga::find($state);
                                if ($usluga) {
                                    $set('naziv', $usluga->naziv);
                                    $set('cijena', $usluga->cijena);
                                    $set('pdv_stopa', $usluga->pdv_stopa);
                                    $set('jedinica_mjere', $usluga->jedinica_mjere);
                                    $set('kpd', $usluga->kpd);
                                }
                                static::izracunajStavkuIUkupno($get, $set);
                            })
                            ->columnSpan(['lg' => 3]),

                        TextInput::make('naziv')
                            ->label('Naziv')
                            ->required(fn (Get $get): bool => static::stavkaImaSadrzaj($get))
                            ->columnSpan(['lg' => 3]),

                        TextInput::make('opis')
                            ->label('Opis')
                            ->columnSpan(['lg' => 3]),

                        UslugaResource::kpdPolje()
                            ->helperText(null)
                            ->placeholder('Šifra ili naziv')
                            ->hint('za eRačun')
                            ->columnSpan(['lg' => 3]),

                        // Red 2: JM, Količina, Cijena, Rabat, PDV, Ukupno
                        TextInput::make('jedinica_mjere')
                            ->label('JM')
                            ->default('kom')
                            ->columnSpan(['lg' => 1]),

                        TextInput::make('kolicina')
                            ->label('Količina')
                            ->numeric()
                            ->required(fn (Get $get): bool => static::stavkaImaSadrzaj($get))
                            ->default(1)
                            ->step(0.001)
                            ->minValue(0.001)
                            ->dehydrateStateUsing(fn ($state) => $state ?? 1)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => static::izracunajStavkuIUkupno($get, $set))
                            ->columnSpan(['lg' => 2]),

                        TextInput::make('cijena')
                            ->label('Cijena (bez PDV)')
                            ->numeric()
                            ->required(fn (Get $get): bool => static::stavkaImaSadrzaj($get))
                            ->default(0)
                            ->step(0.01)
                            ->prefix('€')
                            ->dehydrateStateUsing(fn ($state) => $state ?? 0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => static::izracunajStavkuIUkupno($get, $set))
                            ->columnSpan(['lg' => 2]),

                        TextInput::make('rabat_posto')
                            ->label('Rabat %')
                            ->numeric()
                            ->default(0)
                            ->step(0.01)
                            ->suffix('%')
                            ->dehydrateStateUsing(fn ($state) => $state ?? 0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => static::izracunajStavkuIUkupno($get, $set))
                            ->columnSpan(['lg' => 2]),

                        Select::make('pdv_stopa')
                            ->label('PDV %')
                            ->options(Usluga::pdvStope())
                            ->placeholder('PDV')
                            ->default(null)
                            ->native(false)
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set) => static::izracunajStavkuIUkupno($get, $set))
                            ->columnSpan(['lg' => 2]),

                        TextInput::make('ukupno')
                            ->label('Ukupno €')
                            ->numeric()
                            ->disabled()
                            ->dehydrated()
                            ->prefix('€')
                            ->columnSpan(['lg' => 3]),
                    ])
                    ->columns(12)
                    ->addActionLabel('+ Dodaj stavku')
                    ->reorderable()
                    ->cloneable()
                    ->deletable(true)
                    ->defaultItems(0)
                    ->live()
                    ->afterStateUpdated(fn (Get $get, Set $set) => static::izracunajUkupno($get, $set)),
            ]),

            // Sažetak
            Section::make('Ukupno')->schema([
                TextInput::make('ukupno_osnovica')
                    ->label('Osnovica')
                    ->numeric()
                    ->disabled()
                    ->dehydrated()
                    ->dehydrateStateUsing(fn ($state) => $state ?? 0)
                    ->prefix('€'),

                TextInput::make('ukupno_rabat')
                    ->label('Rabat')
                    ->numeric()
                    ->disabled()
                    ->dehydrated()
                    ->dehydrateStateUsing(fn ($state) => $state ?? 0)
                    ->prefix('€'),

                TextInput::make('ukupno_pdv')
                    ->label('PDV')
                    ->numeric()
                    ->disabled()
                    ->dehydrated()
                    ->dehydrateStateUsing(fn ($state) => $state ?? 0)
                    ->prefix('€'),

                TextInput::make('ukupno')
                    ->label('UKUPNO za platiti')
                    ->numeric()
                    ->disabled()
                    ->dehydrated()
                    ->dehydrateStateUsing(fn ($state) => $state ?? 0)
                    ->prefix('€'),
            ])->columns(4),
        ]);
    }

    protected static function izracunajStavku(Get $get, Set $set): void
    {
        $cijena = (float) ($get('cijena') ?? 0);
        $kolicina = (float) ($get('kolicina') ?? 1);
        $rabat = (float) ($get('rabat_posto') ?? 0);
        $pdv = (float) ($get('pdv_stopa') ?? 0);

        $bruto = $cijena * $kolicina;
        $rabatIzn = $bruto * ($rabat / 100);
        $neto = $bruto - $rabatIzn;
        $ukupno = $neto + ($neto * ($pdv / 100));

        $set('ukupno', round($ukupno, 2));
    }

    protected static function izracunajStavkuIUkupno(Get $get, Set $set): void
    {
        static::izracunajStavku($get, $set);
        static::izracunajUkupnoRoditelja($get, $set);
    }

    protected static function izracunajUkupnoRoditelja(Get $get, Set $set): void
    {
        static::postaviUkupno($get('../../stavke') ?? [], $set, '../../');
    }

    protected static function stavkaImaSadrzaj(Get $get): bool
    {
        return filled($get('usluga_id'))
            || filled($get('naziv'))
            || filled($get('opis'))
            || static::brojImaVrijednost($get('cijena'));
    }

    public static function filtrirajPrazneStavke(array $stavke): array
    {
        return array_values(array_filter($stavke, fn (array $stavka): bool => static::stavkaArrayImaSadrzaj($stavka)));
    }

    /**
     * @param  array<int|string, float>  $dodatnoProdanoPoUsluzi  usluga_id => koliko se DODATNO prodaje u odnosu na trenutno stanje računa
     */
    public static function provjeriDovoljnoZalihe(int $tvrtkaId, array $dodatnoProdanoPoUsluzi): void
    {
        $postavke = TvrtkaPostavke::where('tvrtka_id', $tvrtkaId)->first();
        if ($postavke?->zaliha_dozvoli_negativnu ?? true) {
            return;
        }

        $skladiste = ZalihaService::zadanoSkladiste($tvrtkaId);

        foreach ($dodatnoProdanoPoUsluzi as $uslugaId => $dodatnoProdano) {
            if (! $uslugaId || $dodatnoProdano <= 0) {
                continue;
            }

            $usluga = Usluga::find($uslugaId);
            if (! $usluga || ! $usluga->prati_zalihu) {
                continue;
            }

            $trenutna = (float) ($usluga->zalihe()->where('skladiste_id', $skladiste->id)->value('kolicina') ?? 0);

            if ($trenutna - $dodatnoProdano < 0) {
                throw ValidationException::withMessages([
                    'stavke' => 'Nedovoljno zalihe za "'.$usluga->naziv.'" (dostupno: '.number_format($trenutna, 2, ',', '.').', potrebno: '.number_format($dodatnoProdano, 2, ',', '.').').',
                ]);
            }
        }
    }

    /**
     * @param  array<int|string, float>  $prodanoDeltaPoUsluzi  usluga_id => promjena prodane kolicine (+ vise prodano, - manje prodano)
     */
    public static function primijeniProdajuNaZalihu(Racun $racun, array $prodanoDeltaPoUsluzi, string $tip): void
    {
        $skladiste = ZalihaService::zadanoSkladiste($racun->tvrtka_id);
        $upozorenja = [];

        foreach ($prodanoDeltaPoUsluzi as $uslugaId => $prodanoDelta) {
            if (! $uslugaId || abs($prodanoDelta) < 0.001) {
                continue;
            }

            $usluga = Usluga::find($uslugaId);
            if (! $usluga || ! $usluga->prati_zalihu) {
                continue;
            }

            ZalihaService::zabiljezi($usluga, $skladiste, $tip, -$prodanoDelta, null, ['racun_id' => $racun->id]);

            $novoStanje = (float) ($usluga->zalihe()->where('skladiste_id', $skladiste->id)->value('kolicina') ?? 0);

            if ($novoStanje < 0 || ($usluga->minimalna_zaliha !== null && $novoStanje <= (float) $usluga->minimalna_zaliha)) {
                $upozorenja[] = $usluga->naziv.' ('.number_format($novoStanje, 2, ',', '.').' '.($usluga->jedinica_mjere ?? 'kom').')';
            }
        }

        if ($upozorenja !== []) {
            Notification::make()
                ->title('Niska ili negativna zaliha')
                ->body(implode("\n", $upozorenja))
                ->warning()
                ->send();
        }
    }

    protected static function stavkaArrayImaSadrzaj(array $stavka): bool
    {
        return filled($stavka['usluga_id'] ?? null)
            || filled($stavka['naziv'] ?? null)
            || filled($stavka['opis'] ?? null)
            || static::brojImaVrijednost($stavka['cijena'] ?? null);
    }

    protected static function brojImaVrijednost(mixed $state): bool
    {
        return $state !== null && $state !== '' && (float) $state !== 0.0;
    }

    protected static function izracunajUkupno(Get $get, Set $set): void
    {
        static::postaviUkupno($get('stavke') ?? [], $set);
    }

    protected static function postaviUkupno(array $stavke, Set $set, string $pathPrefix = ''): void
    {
        $osnovica = 0;
        $rabat = 0;
        $pdv = 0;

        foreach ($stavke as $stavka) {
            $cijena = (float) ($stavka['cijena'] ?? 0);
            $kolicina = (float) ($stavka['kolicina'] ?? 1);
            $rabatP = (float) ($stavka['rabat_posto'] ?? 0);
            $pdvS = (float) ($stavka['pdv_stopa'] ?? 0);

            $bruto = $cijena * $kolicina;
            $rabatIzn = $bruto * ($rabatP / 100);
            $neto = $bruto - $rabatIzn;

            $osnovica += $bruto;
            $rabat += $rabatIzn;
            $pdv += $neto * ($pdvS / 100);
        }

        $set($pathPrefix.'ukupno_osnovica', round($osnovica, 2));
        $set($pathPrefix.'ukupno_rabat', round($rabat, 2));
        $set($pathPrefix.'ukupno_pdv', round($pdv, 2));
        $set($pathPrefix.'ukupno', round($osnovica - $rabat + $pdv, 2));
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('broj')
                    ->label('Broj')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('datum_izdavanja')
                    ->label('Datum')
                    ->date('d.m.Y.')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('klijent.naziv')
                    ->label('Klijent')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('ukupno')
                    ->label('Ukupno')
                    ->money('EUR')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('nacin_placanja')
                    ->label('Način plaćanja')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'transakcijski' => 'transakcijski',
                        'gotovina' => 'gotovina',
                        'kartica' => 'kartica',
                        'virman' => 'virman',
                        default => $state,
                    })
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'nacrt',
                        'success' => 'final',
                    ])
                    ->formatStateUsing(fn ($state) => ucfirst($state))
                    ->toggleable(),

                Tables\Columns\TextColumn::make('placen_at')
                    ->label('Plaćanje')
                    ->dateTime('d.m.Y. H:i')
                    ->placeholder('NIJE')
                    ->color(fn ($state) => $state ? 'success' : 'danger')
                    ->toggleable(),

                Tables\Columns\IconColumn::make('fiskaliziran_at')
                    ->label('Fisk.')
                    ->boolean()
                    ->trueIcon('heroicon-o-shield-check')
                    ->falseIcon('heroicon-o-shield-exclamation')
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->tooltip(fn ($record) => $record->fiskaliziran_at
                        ? 'Fiskalizirano: '.$record->fiskaliziran_at->format('d.m.Y. H:i')."\nJIR: ".$record->jir
                        : 'Nije fiskalizirano')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('poslan_eracun_at')
                    ->label('eRač.')
                    ->boolean()
                    ->falseIcon('heroicon-o-minus-circle')
                    ->trueIcon(fn ($record) => $record->eracun_status === 'REJECTED' ? 'heroicon-o-x-circle' : 'heroicon-o-paper-airplane')
                    ->trueColor(fn ($record) => match ($record->eracun_status) { 'REJECTED' => 'danger', 'ACCEPTED', 'FULLY_PAID' => 'success', default => 'info' })
                    ->falseColor('gray')
                    ->tooltip(fn ($record) => $record->poslan_eracun_at
                        ? collect(EracunService::pregled($record))->map(fn ($v, $k) => $k.': '.$v)->implode("\n")
                        : 'eRačun nije poslan')
                    ->action(Tables\Actions\Action::make('eracun_pregled')
                        ->modalHeading(fn (Racun $r) => 'eRačun '.$r->broj)
                        ->modalContent(fn (Racun $r) => view('filament.racun.eracun-pregled', ['redovi' => EracunService::pregled($r)]))
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Zatvori')
                        ->modalWidth('md')
                        ->disabled(fn (Racun $r) => ! $r->poslan_eracun_at))
                    ->toggleable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'nacrt' => 'Nacrt',
                        'final' => 'Final',
                    ]),

                Filter::make('placeni')
                    ->label('Plaćeni')
                    ->query(fn (Builder $query) => $query->whereNotNull('placen_at')),

                Filter::make('naplata_neprijavljena')
                    ->label('eRačun: naplata nije prijavljena')
                    ->query(fn (Builder $query) => $query->whereNotNull('poslan_eracun_at')->whereNotNull('placen_at')->whereNull('naplata_prijavljena_at')),

                Filter::make('neplaceni')
                    ->label('Neplaćeni')
                    ->query(fn (Builder $query) => $query->whereNull('placen_at')),

                SelectFilter::make('godina')
                    ->label('Godina')
                    ->options(fn () => Racun::where('tvrtka_id', filament()->getTenant()->id)
                        ->distinct()
                        ->orderByDesc('godina')
                        ->pluck('godina', 'godina')),
            ])
            ->actions([
                Tables\Actions\Action::make('eracun')
                    ->label('Preuzmi eRačun XML')
                    ->icon('heroicon-o-code-bracket')
                    ->color('gray')
                    ->iconButton()
                    ->tooltip('Preuzmi eRačun (UBL 2.1 XML)')
                    ->action(function (Racun $r) {
                        try {
                            $xml = EracunService::buildCiusHrXml($r);

                            return response()->streamDownload(
                                fn () => print ($xml),
                                'eRacun_'.$r->broj.'.xml',
                                ['Content-Type' => 'application/xml']
                            );
                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Greška pri generiranju eRačuna')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                Tables\Actions\Action::make('pdf')
                    ->label('Preuzmi PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('gray')
                    ->iconButton()
                    ->tooltip('Preuzmi PDF')
                    ->action(function (Racun $r) {
                        $pdfOutput = static::generirajPdf($r);

                        return response()->streamDownload(
                            fn () => print ($pdfOutput),
                            'Racun_'.$r->broj.'.pdf'
                        );
                    }),

                Tables\Actions\Action::make('arhiviraj')
                    ->icon(fn (Racun $r) => $r->arhiviran_at ? 'heroicon-o-archive-box-arrow-down' : 'heroicon-o-archive-box')
                    ->color(fn (Racun $r) => $r->arhiviran_at ? 'success' : 'gray')
                    ->iconButton()
                    ->tooltip(fn (Racun $r) => $r->arhiviran_at ? 'Arhivirano '.$r->arhiviran_at->format('d.m.Y. H:i') : 'Arhiviraj')
                    ->requiresConfirmation()
                    ->modalHeading('Arhiviraj račun')
                    ->modalDescription(fn (Racun $r) => $r->arhiviran_at
                        ? 'Račun je već arhiviran '.$r->arhiviran_at->format('d.m.Y. H:i').'. Želiš ga ponovo arhivirati?'
                        : 'Spremi PDF računa na server.')
                    ->action(function (Racun $r) {
                        $pdfOutput = static::generirajPdf($r);
                        $putanja = 'racuni/'.$r->tvrtka_id.'/'.$r->godina.'/Racun_'.$r->broj.'.pdf';
                        Storage::put($putanja, $pdfOutput);
                        $r->update(['arhiviran_at' => now()]);

                        Notification::make()
                            ->title('Račun arhiviran')
                            ->body('Spremnjen: '.$putanja)
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('posalji')
                    ->label('Pošalji')
                    ->icon('heroicon-o-envelope')
                    ->color('primary')
                    ->iconButton()
                    ->tooltip('Pošalji e-mailom')
                    ->form(function (Racun $r): array {
                        $r->load(['tvrtka', 'klijent']);
                        $postavke = TvrtkaPostavke::where('tvrtka_id', $r->tvrtka_id)->first();

                        $defaultPredlozak = $postavke?->racun_email_predlozak
                            ?? "Poštovani {klijent},\n\nu privitku se nalazi račun broj {broj}.\n\nSrdačan pozdrav,\n{tvrtka}, vl. {vlasnik}";

                        $poruka = str_replace(
                            ['{klijent}', '{broj}', '{datum}', '{ukupno}', '{tvrtka}', '{vlasnik}'],
                            [
                                $r->klijent->naziv ?? '',
                                $r->broj,
                                $r->datum_izdavanja->format('d.m.Y.'),
                                number_format((float) $r->ukupno, 2, ',', '.').' €',
                                $r->tvrtka->naziv ?? '',
                                $r->tvrtka->vlasnik ?? '',
                            ],
                            $defaultPredlozak
                        );
                        $poruka = static::dodajNapomenuOPonudi($poruka, $r);

                        return [
                            TextInput::make('od')
                                ->label('Pošiljatelj')
                                ->default($postavke?->smtp_from_email ?? '')
                                ->required(),

                            TextInput::make('prima')
                                ->label('Prima')
                                ->email()
                                ->default($r->klijent->email ?? '')
                                ->required(),

                            TextInput::make('cc')
                                ->label('CC')
                                ->email()
                                ->placeholder('kopija@mail.hr'),

                            Textarea::make('poruka')
                                ->label('Poruka')
                                ->default($poruka)
                                ->rows(8)
                                ->helperText('Dostupni tagovi: {klijent}, {broj}, {datum}, {ukupno}, {tvrtka}, {vlasnik}'),

                            FileUpload::make('dodatni_privitci')
                                ->label('Dodatni privitci')
                                ->multiple()
                                ->disk('local')
                                ->directory('tmp-privitci')
                                ->preserveFilenames(),
                        ];
                    })
                    ->modalHeading(fn (Racun $r) => 'Pošalji račun '.$r->broj)
                    ->modalSubmitActionLabel('Pošalji')
                    ->action(function (Racun $r, array $data) {
                        $r->load(['stavke', 'tvrtka', 'klijent']);
                        $postavke = TvrtkaPostavke::where('tvrtka_id', $r->tvrtka_id)->first();

                        // Dinamički SMTP
                        if ($postavke?->smtp_host) {
                            config([
                                'mail.mailers.tvrtka' => [
                                    'transport' => 'smtp',
                                    'host' => $postavke->smtp_host,
                                    'port' => $postavke->smtp_port ?? 587,
                                    'encryption' => $postavke->smtp_sigurnost === 'none' ? null : $postavke->smtp_sigurnost,
                                    'username' => $postavke->smtp_user,
                                    'password' => $postavke->smtp_pass,
                                    'timeout' => null,
                                ],
                                'mail.from' => [
                                    'address' => $data['od'],
                                    'name' => $postavke->smtp_from_name ?? $r->tvrtka->naziv,
                                ],
                            ]);
                            $mailer = Mail::mailer('tvrtka');
                        } else {
                            $mailer = Mail::mailer();
                        }

                        $pdfOutput = static::generirajPdf($r);
                        $pdfNaziv = 'Racun_'.$r->broj.'.pdf';
                        $dodatniPrivitci = [];

                        foreach ($data['dodatni_privitci'] ?? [] as $file) {
                            $dodatniPrivitci[] = Storage::disk('local')->path($file);
                        }

                        $mailable = (new RacunMail($data['poruka'], $pdfOutput, $pdfNaziv, $dodatniPrivitci))
                            ->subject('Račun '.$r->broj.' - '.($r->tvrtka->naziv ?? ''));

                        try {
                            $send = $mailer->to($data['prima']);
                            if (! empty($data['cc'])) {
                                $send = $send->cc($data['cc']);
                            }
                            $send->send($mailable);

                            Notification::make()
                                ->title('E-mail poslan')
                                ->body('Račun '.$r->broj.' poslan na '.$data['prima'])
                                ->success()
                                ->send();
                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Greška pri slanju e-maila')
                                ->body($e->getMessage())
                                ->danger()
                                ->persistent()
                                ->send();
                        }

                        // Počisti tmp privitke
                        foreach ($data['dodatni_privitci'] ?? [] as $file) {
                            Storage::disk('local')->delete($file);
                        }
                    }),

                Tables\Actions\Action::make('posalji_eracun')
                    ->icon(fn (Racun $r) => $r->poslan_eracun_at ? 'heroicon-o-paper-airplane' : 'heroicon-o-arrow-up-tray')
                    ->color(fn (Racun $r) => $r->poslan_eracun_at ? 'info' : 'gray')
                    ->iconButton()
                    ->tooltip(fn (Racun $r) => $r->poslan_eracun_at
                        ? 'eRačun poslan '.$r->poslan_eracun_at->format('d.m.Y. H:i')
                        : 'Pošalji eRačun na FINA')
                    ->visible(function () {
                        $postavke = TvrtkaPostavke::where('tvrtka_id', filament()->getTenant()->id)->first();

                        return $postavke?->eracun_aktivan ?? false;
                    })
                    ->disabled(fn (Racun $r) => $r->poslan_eracun_at !== null)
                    ->requiresConfirmation()
                    ->modalHeading(fn (Racun $r) => 'Pošalji eRačun')
                    ->modalDescription(fn (Racun $r) => 'Pošalji račun '.$r->broj.' na FINA eRačun servis.')
                    ->action(function (Racun $r) {
                        $postavke = TvrtkaPostavke::where('tvrtka_id', $r->tvrtka_id)->first();

                        try {
                            $rezultat = EracunService::posalji($r, $postavke);

                            $r->update([
                                'poslan_eracun_at' => now(),
                                'eracun_poruka_id' => $rezultat['poruka_id'],
                                'eracun_fina_id' => $rezultat['fina_id'] ?? null,
                            ]);

                            Notification::make()
                                ->title('eRačun poslan')
                                ->body('Račun '.$r->broj.' uspješno poslan na FINA.'.
                                    ($rezultat['poruka_id'] ? ' ID: '.$rezultat['poruka_id'] : ''))
                                ->success()
                                ->send();
                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Greška pri slanju eRačuna')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                Tables\Actions\Action::make('fiskaliziraj')
                    ->icon(fn (Racun $r) => $r->fiskaliziran_at ? 'heroicon-o-shield-check' : 'heroicon-o-shield-exclamation')
                    ->color(fn (Racun $r) => $r->fiskaliziran_at ? 'success' : 'warning')
                    ->iconButton()
                    ->tooltip(fn (Racun $r) => $r->fiskaliziran_at
                        ? 'Fiskalizirano '.$r->fiskaliziran_at->format('d.m.Y. H:i')
                        : 'Fiskaliziraj račun')
                    ->visible(fn (Racun $r) => FiskalizacijaService::trebaMFiskalizirati($r) && ! $r->jir)
                    ->requiresConfirmation()
                    ->modalHeading(fn (Racun $r) => $r->fiskaliziran_at ? 'Ponovo fiskaliziraj' : 'Fiskalizacija računa')
                    ->modalDescription(fn (Racun $r) => $r->fiskaliziran_at
                        ? 'Račun je već fiskaliziran '.$r->fiskaliziran_at->format('d.m.Y. H:i').'. Želiš ponovo poslati na Poreznu upravu?'
                        : 'Potvrdi slanje računa '.$r->broj.' na Poreznu upravu (PU).')
                    ->action(function (Racun $r) {
                        try {
                            $postavke = TvrtkaPostavke::where('tvrtka_id', $r->tvrtka_id)->first();
                            $demo = $postavke?->fiskalizacija_demo ?? app()->environment('local', 'testing');
                            $result = FiskalizacijaService::fiskaliziraj($r, $demo);
                            Notification::make()
                                ->title('Račun fiskaliziran')
                                ->body('ZKI: '.substr($result['zki'], 0, 20).'...')
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Greška pri fiskalizaciji')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                Tables\Actions\Action::make('placeno')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->iconButton()
                    ->tooltip('Označi kao plaćeno')
                    ->visible(fn (Racun $r) => $r->placen_at === null)
                    ->requiresConfirmation()
                    ->modalHeading('Označi kao plaćeno')
                    ->modalDescription(fn (Racun $r) => static::trebaPrijavitiNaplatu($r)
                        ? 'Račun je poslan kao eRačun, pa se naplata prijavljuje Poreznoj upravi (eIzvještavanje, rok do 20. u idućem mjesecu).'
                        : null)
                    ->form(fn (Racun $r) => static::trebaPrijavitiNaplatu($r) ? static::naplataPolja($r) : [])
                    ->action(function (Racun $r, array $data) {
                        $r->update(['placen_at' => now()]);
                        if (static::trebaPrijavitiNaplatu($r)) {
                            static::prijaviNaplatu($r, $data);
                        }
                    }),

                Tables\Actions\Action::make('prijavi_naplatu')
                    ->icon('heroicon-o-banknotes')
                    ->color('warning')
                    ->iconButton()
                    ->tooltip('Naplata eRačuna nije prijavljena Poreznoj — prijavi')
                    ->visible(fn (Racun $r) => $r->placen_at !== null && static::trebaPrijavitiNaplatu($r))
                    ->modalHeading('Prijava naplate eRačuna')
                    ->modalDescription('eIzvještavanje o naplati: rok je 20. u mjesecu za naplate iz prethodnog mjeseca.')
                    ->form(fn (Racun $r) => static::naplataPolja($r))
                    ->action(fn (Racun $r, array $data) => static::prijaviNaplatu($r, $data)),

                Tables\Actions\Action::make('neplaceno')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->iconButton()
                    ->tooltip('Označi kao neplaćeno')
                    ->visible(fn (Racun $r) => $r->placen_at !== null)
                    ->action(fn (Racun $r) => $r->update(['placen_at' => null])),

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('fisk_status_eracuna')
                        ->label('Provjeri fiskalizaciju eRačuna')
                        ->icon('heroicon-o-shield-check')
                        ->visible(fn (Racun $r) => $r->poslan_eracun_at !== null)
                        ->action(function (Racun $r) {
                            try {
                                $rez = EracunService::provjeriFiskalizaciju($r, TvrtkaPostavke::where('tvrtka_id', $r->tvrtka_id)->first());
                                if (isset($rez['poruka'])) {
                                    Notification::make()->title('Još nema statusa fiskalizacije')->body($rez['poruka'])->warning()->persistent()->send();

                                    return;
                                }
                                if ($rez['status'] === 'FISKALIZIRAN') {
                                    Notification::make()->title('eRačun je fiskaliziran')
                                        ->body('FINA ga je prijavila Poreznoj'.($rez['vrijeme'] ?? null ? ' '.$rez['vrijeme'] : '').'.')
                                        ->success()->send();

                                    return;
                                }
                                Notification::make()->title('Fiskalizacija: '.($rez['status'] === 'NIJE FISKALIZIRAN' ? 'NIJE fiskaliziran' : ($rez['status'] ?? 'nepoznat status')))
                                    ->warning()->persistent()->send();
                            } catch (\Throwable $e) {
                                Notification::make()->title('Provjera fiskalizacije nije uspjela')->body($e->getMessage())->danger()->send();
                            }
                        }),
                    Tables\Actions\EditAction::make()
                        ->label('Uredi')
                        ->disabled(fn (Racun $r) => $r->fiskaliziran_at !== null)
                        ->tooltip(fn (Racun $r) => $r->fiskaliziran_at ? 'Fiskalizirani račun se ne može uređivati' : null),
                    Tables\Actions\DeleteAction::make()->label('Obriši'),
                ])->iconButton()->icon('heroicon-o-ellipsis-vertical')->color('gray'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('Obriši označene'),
                ]),
            ]);
    }

    /** Naplatu treba prijaviti ako je račun poslan kao eRačun, eRačun servis je aktivan i naplata još nije prijavljena. */
    public static function trebaPrijavitiNaplatu(Racun $r): bool
    {
        if (! $r->poslan_eracun_at || $r->naplata_prijavljena_at) {
            return false;
        }

        return (bool) TvrtkaPostavke::where('tvrtka_id', $r->tvrtka_id)->value('eracun_aktivan');
    }

    protected static function naplataPolja(Racun $r): array
    {
        return [
            DatePicker::make('datum')->label('Datum plaćanja')->default(now())->required()->native(false)->displayFormat('d.m.Y.')->maxDate(now()),
            TextInput::make('iznos')->label('Plaćeni iznos')->numeric()->prefix('€')->default((float) $r->ukupno)->required()->minValue(0.01),
            Select::make('nacin')->label('Način plaćanja')->options([
                'T' => 'Transakcijski račun (uplata na IBAN)',
                'O' => 'Obračunsko plaćanje (kompenzacija, cesija)',
                'Z' => 'Ostalo',
            ])->default('T')->required()->native(false),
        ];
    }

    protected static function prijaviNaplatu(Racun $r, array $data): void
    {
        try {
            EracunService::prijaviNaplatu(
                $r,
                TvrtkaPostavke::where('tvrtka_id', $r->tvrtka_id)->first(),
                (float) $data['iznos'],
                Carbon::parse($data['datum']),
                $data['nacin'] ?? 'T'
            );
            Notification::make()->title('Naplata prijavljena Poreznoj upravi')->success()->send();
        } catch (\Throwable $e) {
            Notification::make()->title('Račun je označen kao plaćen, ali prijava naplate nije uspjela')
                ->body($e->getMessage().' Pokušaj ponovo gumbom s novčanicama u retku računa.')
                ->danger()->persistent()->send();
        }
    }

    /**
     * Klijent je uz podsjetnik pretplate dobio ponudu s barkodom: napomena da račun ne plaća još jednom.
     * Ide u tekst prije potpisa (prije "Srdačan pozdrav" / "S poštovanjem"), inače na kraj; korisnik je vidi i može obrisati.
     */
    public static function dodajNapomenuOPonudi(string $poruka, Racun $r): string
    {
        $ponuda = Ponuda::where('tvrtka_id', $r->tvrtka_id)->where('klijent_id', $r->klijent_id)
            ->whereNotNull('pretplata_id')->where('created_at', '>=', now()->subDays(120))
            ->latest('id')->first();

        if (! $ponuda) {
            return $poruka;
        }

        $napomena = "Ako ste uplatu već izvršili po ponudi br. {$ponuda->broj}, ovaj račun je potvrda te uplate i ne trebate ga plaćati ponovno.";

        if (preg_match('/\n\n(?=(Srdačan pozdrav|S poštovanjem|Lijep pozdrav|Pozdrav)\b)/u', $poruka, $m, PREG_OFFSET_CAPTURE)) {
            $poz = $m[0][1];

            return substr($poruka, 0, $poz)."\n\n".$napomena.substr($poruka, $poz);
        }

        return rtrim($poruka)."\n\n".$napomena;
    }

    protected static function generirajPdf(Racun $r): string
    {
        $r->load(['stavke', 'tvrtka', 'klijent']);
        $barkod = null;
        try {
            $barkod = Hub3Service::generirajBarkodBase64($r);
        } catch (\Throwable) {
        }

        return Pdf::loadView('pdf.racun', [
            'racun' => $r,
            'tvrtka' => $r->tvrtka,
            'klijent' => $r->klijent,
            'barkodBase64' => $barkod,
        ])->setPaper('a4')->output();
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('tvrtka_id', filament()->getTenant()->id);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRacuni::route('/'),
            'create' => Pages\CreateRacun::route('/create'),
            'edit' => Pages\EditRacun::route('/{record}/edit'),
        ];
    }
}
