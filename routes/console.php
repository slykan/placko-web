<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('pretplate:podsjetnici')->dailyAt('08:00');

Artisan::command('push:novosti', function () {
    $poslano = \App\Support\PushNovosti::posalji();
    foreach ($poslano as $slug => $n) {
        $this->info("{$slug}: {$n} uređaja");
    }
    if (! $poslano) {
        $this->info('Nema novih objava za slanje.');
    }
})->purpose('Push obavijest o novoj objavi iz zvona (kategorija novosti), svakoj jednom');

Schedule::command('push:novosti')->hourlyAt(5)->between('8:00', '20:00');

// Fiskalizacija 2.0: status fiskalizacije poslanih eRačuna
Schedule::command('eracun:fisk-status')->dailyAt('06:30');

// Ulazni eRačuni: svako jutro dohvat s FINA-e (kao gumb "Dohvati s FINA-e"), mail o novima korisnicima tvrtke
Schedule::command('eracun:dohvati-primljene')->dailyAt('07:00');
// kupac prihvatio / odbio poslani eRačun (odbijanje → mail + push)
Schedule::command('eracun:status-poslanih')->everyThirtyMinutes()->between('07:00', '21:00');
