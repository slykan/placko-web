<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Apple vraća POST s appleid.apple.com (form_post) i šalje obavijesti server-server
        $middleware->validateCsrfTokens(except: ['auth/apple/callback', 'auth/apple/obavijesti']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // 404 u panelu (/admin/{tvrtka}/...): tuđa tvrtka (npr. link iz Pulsa ili od kolege) ili obrisan zapis.
        // Prijavljenog korisnika preusmjeri na isti dio u njegovoj tvrtki, inače na popis ili nadzornu ploču.
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
            if (! $request->isMethod('GET') || $request->expectsJson()
                || ! preg_match('#^admin/(\d+)(?:/([^/]+))?(/.*)?$#', $request->path(), $m)) {
                return null;
            }
            $korisnik = $request->user();
            if (! $korisnik || ! method_exists($korisnik, 'tvrtke')) {
                return null;
            }
            $tvrtke = $korisnik->tvrtke()->pluck('tvrtke.id');
            if ($tvrtke->isEmpty()) {
                return null;
            }
            $trazena = (int) $m[1];
            $dio = $m[2] ?? '';
            $ostatak = $m[3] ?? '';
            if (! $tvrtke->contains($trazena)) {
                // tuđa tvrtka: isti popis (bez ID-ja zapisa) u prvoj vlastitoj tvrtki
                $cilj = '/admin/'.$tvrtke->first().($dio !== '' ? '/'.$dio : '');
            } elseif ($ostatak !== '') {
                $cilj = '/admin/'.$trazena.'/'.$dio;        // vlastita tvrtka, zapis ne postoji → popis
            } elseif ($dio !== '') {
                $cilj = '/admin/'.$trazena;                  // nepoznata stranica → nadzorna ploča
            } else {
                return null;
            }

            return new \Illuminate\Http\RedirectResponse(url($cilj));   // ne redirect(): Livewire ga podmeće
        });
    })->create();
