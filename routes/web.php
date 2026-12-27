<?php

use App\Http\Controllers\AlatiController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\MobileGoogleController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\MojiNaloziController;
use App\Http\Controllers\PonudaPrihvatiController;
use Illuminate\Support\Facades\Route;

// Android aplikacija je na Google Playu; stari link na APK vodi tamo.
Route::redirect('/preuzimanje/placko.apk', 'https://play.google.com/store/apps/details?id=app.placko.mobile', 301);

Route::get('/', function () {
    // Brojke za naslovnicu: stvarno stanje iz baze, zaokruženo naniže (prikaz "N+"), osvježava se svaki sat.
    // Ako baza nije dostupna, naslovnica se svejedno prikaže, samo bez brojki.
    try {
        $brojke = \Illuminate\Support\Facades\Cache::remember('naslovnica-brojke-v2', 3600, function () {
            $dolje = fn (int $n) => $n < 20 ? $n : intdiv($n, $n < 1000 ? 10 : 100) * ($n < 1000 ? 10 : 100);

            return [
                'korisnika' => $dolje(\App\Models\User::count()),
                'ponuda' => $dolje(\App\Models\Ponuda::count()),
                'racuna' => $dolje(\App\Models\Racun::where('status', '!=', 'nacrt')->count()),
            ];
        });
    } catch (\Throwable $e) {
        report($e);
        $brojke = null;
    }

    return view('welcome', ['cjenik' => config('cjenik.planovi'), 'brojke' => $brojke]);
});

Route::get('/cjenik.csv', function () {
    $planovi = config('cjenik.planovi');

    // Stupci prema odluci o objavi cjenika (NN 101/2026) i ZZP čl. 7. (NN 59/2026): naziv usluge, cijena, akcija, bazna (sidrena) cijena.
    $redovi = ["Plan,Cijena (EUR),Jedinica,Akcijska cijena,Bazna (sidrena) cijena (EUR)"];
    foreach ($planovi as $plan) {
        // Bazna cijena = ista vrijednost kao prikazana cijena (nema aktivnog sniženja/akcije).
        $redovi[] = sprintf(
            '%s,%s,%s,%s,%s',
            $plan['naziv'],
            $plan['cijena_csv'],
            $plan['jedinica'],
            'NE',
            $plan['cijena_csv']
        );
        // Godišnja naplata (12 mjeseci po cijeni 10) – redovna cijena, nije akcija
        if (! empty($plan['godisnje_csv'])) {
            $redovi[] = sprintf('%s (naplata godišnje),%s,godina,%s,%s', $plan['naziv'], $plan['godisnje_csv'], 'NE', $plan['godisnje_csv']);
        }
    }

    return response(implode("\n", $redovi)."\n", 200, [
        'Content-Type' => 'text/csv; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename="cjenik-placko-app.csv"',
    ]);
})->name('cjenik.csv');

Route::get('/novosti', [BlogController::class, 'index'])->name('novosti.index');
Route::get('/novosti/{slug}', [BlogController::class, 'show'])->name('novosti.show');

Route::get('/alati', [AlatiController::class, 'index'])->name('alati.index');
Route::view('/upute', 'upute.index')->name('upute');
Route::get('/alati/{slug}', [AlatiController::class, 'show'])->name('alati.show');

foreach (['o-nama', 'kontakt', 'privatnost', 'uvjeti-koristenja', 'brisanje-racuna'] as $stranica) {
    Route::view('/'.$stranica, 'stranice.'.$stranica)->name('stranica.'.$stranica);
}

// Kontakt obrazac: najviše 5 slanja u 10 minuta s iste adrese (uz Turnstile i honeypot u kontroleru)
Route::post('/kontakt', [\App\Http\Controllers\KontaktController::class, 'posalji'])
    ->middleware('throttle:5,10')->name('kontakt.posalji');

Route::get('/sitemap.xml', function () {
    $urls = [
        ['loc' => url('/'), 'priority' => '1.0'],
        ['loc' => url('/alati'), 'priority' => '0.9'],
        ['loc' => url('/novosti'), 'priority' => '0.8'],
        ['loc' => url('/upute'), 'priority' => '0.8'],
    ];
    foreach (AlatiController::alati() as $a) {
        $urls[] = ['loc' => url('/alati/'.$a['slug']), 'priority' => '0.9'];
    }
    foreach (BlogController::posts() as $p) {
        $urls[] = ['loc' => route('novosti.show', $p['slug']), 'priority' => $p['kategorija'] === 'vodic' ? '0.8' : '0.6', 'lastmod' => $p['modified'] ?? $p['date']];
    }
    foreach (['o-nama', 'kontakt', 'privatnost', 'uvjeti-koristenja', 'brisanje-racuna'] as $s) {
        $urls[] = ['loc' => url('/'.$s), 'priority' => '0.3'];
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
    foreach ($urls as $u) {
        $xml .= '  <url><loc>'.e($u['loc']).'</loc>'.(isset($u['lastmod']) ? '<lastmod>'.$u['lastmod'].'</lastmod>' : '').'<priority>'.$u['priority'].'</priority></url>'."\n";
    }

    return response($xml.'</urlset>'."\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

Route::get('/ponuda/{ponuda}/prihvati', [PonudaPrihvatiController::class, 'prihvati'])
    ->name('ponuda.prihvati')
    ->middleware('signed');

Route::prefix('moji-nalozi/{token}')->name('moji-nalozi.')->middleware('throttle:60,1')->group(function () {
    Route::get('/', [MojiNaloziController::class, 'index'])->name('index');
    Route::get('/{nalog}', [MojiNaloziController::class, 'show'])->whereNumber('nalog')->name('show');
    Route::post('/{nalog}', [MojiNaloziController::class, 'spremi'])->whereNumber('nalog')->name('spremi');
    Route::post('/{nalog}/prihvati', [MojiNaloziController::class, 'prihvati'])->whereNumber('nalog')->name('prihvati');
    Route::get('/putni/{putni}', [\App\Http\Controllers\MojiPutniController::class, 'show'])->whereNumber('putni')->name('putni');
    Route::post('/putni/{putni}', [\App\Http\Controllers\MojiPutniController::class, 'spremi'])->whereNumber('putni')->name('putni.spremi');
});

Route::get('/auth/apple', [\App\Http\Controllers\Auth\AppleController::class, 'redirect'])->name('apple.redirect');
Route::post('/auth/apple/callback', [\App\Http\Controllers\Auth\AppleController::class, 'callback'])->name('apple.callback');
Route::post('/auth/apple/native', [\App\Http\Controllers\Auth\AppleController::class, 'native'])->middleware('throttle:10,1')->name('apple.native');
Route::post('/auth/apple/obavijesti', [\App\Http\Controllers\Auth\AppleController::class, 'obavijesti'])->middleware('throttle:60,1');
Route::get('/auth/google',[GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

Route::middleware('throttle:20,1')->group(function () {
    Route::get('/auth/mobile/google', [MobileGoogleController::class, 'prepare'])->name('auth.mobile.google');
    Route::get('/auth/mobile/google/launch', [MobileGoogleController::class, 'launch'])
        ->middleware('signed')->name('auth.mobile.google.launch');
    Route::get('/auth/mobile/google/return', [MobileGoogleController::class, 'bridge'])->name('auth.mobile.google.return');
    Route::post('/auth/mobile/google/complete', [MobileGoogleController::class, 'complete'])->name('auth.mobile.google.complete');
});

Route::post('/turnstile/verify', function (\Illuminate\Http\Request $request) {
    $token = $request->input('token');
    if ($token) {
        session(['turnstile_token' => $token]);
    }
    return response()->json(['ok' => true]);
})->name('turnstile.verify');

// Push obavijesti o novostima: preglednik (web push) i Android aplikacija (FCM)
Route::middleware(['auth', 'throttle:30,1'])->prefix('push')->name('push.')->group(function () {
    Route::post('/pretplata', [\App\Http\Controllers\PushController::class, 'spremi'])->name('spremi');
    Route::delete('/pretplata', [\App\Http\Controllers\PushController::class, 'ukloni'])->name('ukloni');
    Route::post('/mobile/device', [\App\Http\Controllers\PushController::class, 'mobilni'])->name('mobilni');
    Route::post('/proba', [\App\Http\Controllers\PushController::class, 'proba'])->middleware('throttle:5,1')->name('proba');
});

// Puls (puls.on-click.hr): ID posjetitelja uz prijavljenog korisnika + potpisani upit Pulsa tko je to
Route::get('/s/veza', [\App\Http\Controllers\PulsVezaController::class, 'veza'])->middleware('throttle:120,1');
Route::get('/s/podaci', [\App\Http\Controllers\PulsVezaController::class, 'podaci'])->middleware('throttle:300,1');
