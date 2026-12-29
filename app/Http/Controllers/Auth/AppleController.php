<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AppleLogin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

/** Sign in with Apple: web (Services ID), iOS aplikacija (nativno, bundle ID) i Appleove obavijesti server-server. Isto kao Kulinar. */
class AppleController extends Controller
{
    /** Web: preusmjeri na Apple. Stanje je u cacheu, ne u sesiji: Apple vraća POST s druge domene pa kolačić sesije (SameSite=Lax) ne stiže. */
    public function redirect(): RedirectResponse
    {
        abort_unless(AppleLogin::enabled(), 404);
        $state = bin2hex(random_bytes(24));
        $nonce = bin2hex(random_bytes(24));
        Cache::put('apple_state_'.$state, ['nonce' => $nonce], now()->addMinutes(10));

        return redirect()->away(AppleLogin::authorizeUrl($state, $nonce));
    }

    public function callback(Request $request): RedirectResponse
    {
        $pending = $request->filled('state') ? Cache::pull('apple_state_'.$request->input('state')) : null;
        if ($request->has('error') || ! $pending || ! $request->filled('id_token')) {
            return redirect('/admin/login')->withErrors(['email' => 'Apple prijava nije dovršena. Pokušajte ponovno.']);
        }

        try {
            $claims = AppleLogin::verifyIdToken($request->input('id_token'), config('services.apple.client_id'), $pending['nonce']);
            $refresh = $request->filled('code')
                ? AppleLogin::refreshToken($request->input('code'), config('services.apple.client_id'), route('apple.callback'))
                : null;
            // ime (samo pri prvoj prijavi) dolazi kao JSON u polju "user"
            $u = json_decode((string) $request->input('user'), true) ?: [];
            $user = AppleLogin::user($claims, trim(($u['name']['firstName'] ?? '').' '.($u['name']['lastName'] ?? '')), $refresh, ! \App\Support\Aplikacija::bezRegistracije());
        } catch (\App\Exceptions\NemaRacuna $e) {
            return redirect('/admin/login')->withErrors(['email' => $e->getMessage()]);
        } catch (\Throwable $e) {
            report($e);

            return redirect('/admin/login')->withErrors(['email' => 'Apple prijava nije uspjela. Pokušajte ponovno ili se prijavite e-mailom.']);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect('/admin');
    }

    /** iOS aplikacija: nativni Sign in with Apple šalje identityToken (+ authorizationCode, ime) iz WebViewa; primatelj je bundle ID. */
    public function native(Request $request): JsonResponse
    {
        abort_unless(AppleLogin::enabled() && config('services.apple.bundle_id'), 404);
        $data = $request->validate([
            'identity_token' => ['required', 'string', 'max:5000'],
            'authorization_code' => ['nullable', 'string', 'max:500'],
            'ime' => ['nullable', 'string', 'max:120'],
            'nonce' => ['nullable', 'string', 'max:200'],
        ]);

        try {
            $claims = AppleLogin::verifyIdToken($data['identity_token'], config('services.apple.bundle_id'), $data['nonce'] ?? null);
            $refresh = ! empty($data['authorization_code'])
                ? AppleLogin::refreshToken($data['authorization_code'], config('services.apple.bundle_id'), null)
                : null;
            $user = AppleLogin::user($claims, $data['ime'] ?? null, $refresh, ! \App\Support\Aplikacija::bezRegistracije());
        } catch (\App\Exceptions\NemaRacuna $e) {
            return response()->json(['ok' => false, 'poruka' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['ok' => false, 'poruka' => 'Apple prijava nije uspjela.'], 422);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return response()->json(['ok' => true, 'url' => url('/admin')]);
    }

    /** Appleove obavijesti (korisnik obrisao Apple račun ili isključio prijavu): Apple prijava se odspaja, Plačko račun ostaje. */
    public function obavijesti(Request $request): Response
    {
        try {
            $claims = AppleLogin::verifyIdToken((string) $request->input('payload'), config('services.apple.bundle_id'));
            $event = is_string($claims['events'] ?? null) ? json_decode($claims['events'], true) : (array) ($claims['events'] ?? []);
            $sub = (string) ($event['sub'] ?? '');
            if ($sub !== '' && in_array($event['type'] ?? null, ['consent-revoked', 'account-delete'], true)) {
                User::where('apple_id', $sub)->update(['apple_id' => null, 'apple_refresh_token' => null]);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->noContent();
    }
}
