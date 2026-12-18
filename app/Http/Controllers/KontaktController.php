<?php

namespace App\Http\Controllers;

use App\Mail\KontaktMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Kontakt obrazac (/kontakt). Zaštita od spama: Cloudflare Turnstile, skriveno polje (honeypot),
 * minimalno vrijeme ispunjavanja i ograničenje broja slanja po IP adresi (ruta).
 */
class KontaktController extends Controller
{
    public const TEME = [
        'nadogradnja' => 'Nadogradnja računa',
        'podrska' => 'Tehnička podrška',
        'ostalo' => 'Ostala pitanja',
    ];

    public function posalji(Request $request): RedirectResponse
    {
        // Robot je ispunio skriveno polje ili poslao obrazac prebrzo: tiho "uspije", bez slanja.
        $otvoreno = (int) rescue(fn () => decrypt((string) $request->input('_t')), 0, false);
        if (filled($request->input('web_stranica')) || $otvoreno <= 0 || time() - $otvoreno < 3) {
            return redirect()->route('stranica.kontakt')->with('kontakt_poslano', true);
        }

        $d = $request->validate([
            'ime' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:191'],
            'tema' => ['required', Rule::in(array_keys(self::TEME))],
            'poruka' => ['required', 'string', 'min:10', 'max:5000'],
            'paket' => ['nullable', 'required_if:tema,nadogradnja', Rule::in(array_column(config('cjenik.planovi'), 'naziv'))],
            'privatnost' => ['accepted'],
            'kopija' => ['nullable', 'boolean'],
            // Na koga glasi račun (samo uz nadogradnju)
            'r_naziv' => ['nullable', 'required_if:tema,nadogradnja', 'string', 'max:150'],
            'r_oib' => ['nullable', 'required_if:tema,nadogradnja', 'digits:11', function ($a, $v, $fail) {
                if ($v !== null && ! self::ispravanOib((string) $v)) {
                    $fail('OIB nije ispravan (kontrolna znamenka).');
                }
            }],
            'r_adresa' => ['nullable', 'required_if:tema,nadogradnja', 'string', 'max:150'],
            'r_po_broj' => ['nullable', 'required_if:tema,nadogradnja', 'string', 'max:10'],
            'r_mjesto' => ['nullable', 'required_if:tema,nadogradnja', 'string', 'max:100'],
            'r_email' => ['nullable', 'email:rfc', 'max:191'],
        ], [
            'ime.required' => 'Upiši ime.',
            'email.required' => 'Upiši e-mail adresu na koju ti odgovaramo.',
            'email.email' => 'E-mail adresa nije ispravna.',
            'tema.*' => 'Odaberi temu.',
            'poruka.required' => 'Napiši poruku.',
            'poruka.min' => 'Poruka je prekratka.',
            'poruka.max' => 'Poruka je preduga (najviše 5000 znakova).',
            'paket.required_if' => 'Odaberi paket koji te zanima.',
            'paket.in' => 'Odaberi paket koji te zanima.',
            'privatnost.accepted' => 'Za slanje je potrebna privola za obradu podataka.',
            'r_naziv.required_if' => 'Upiši naziv tvrtke ili obrta na koji glasi račun.',
            'r_oib.required_if' => 'Upiši OIB.',
            'r_oib.digits' => 'OIB ima 11 znamenki.',
            'r_adresa.required_if' => 'Upiši adresu.',
            'r_po_broj.required_if' => 'Upiši poštanski broj.',
            'r_mjesto.required_if' => 'Upiši mjesto.',
            'r_email.email' => 'E-mail za račun nije ispravan.',
        ]);

        $this->provjeriTurnstile($request);

        $poruka = [
            'ime' => $d['ime'],
            'email' => $d['email'],
            'tema' => self::TEME[$d['tema']],
            // Paket samo uz nadogradnju (inače bi ostao od ranijeg odabira bez JS-a)
            'paket' => $d['tema'] === 'nadogradnja' ? ($d['paket'] ?? null) : null,
            'poruka' => $d['poruka'],
            'racun' => $d['tema'] === 'nadogradnja' ? [
                'Naziv' => $d['r_naziv'] ?? null,
                'OIB' => $d['r_oib'] ?? null,
                'Adresa' => trim(($d['r_adresa'] ?? '').', '.($d['r_po_broj'] ?? '').' '.($d['r_mjesto'] ?? ''), ', '),
                'E-mail za račun' => $d['r_email'] ?? null,
                'Naplata' => 'godišnje (12 mj. po cijeni 10)',
            ] : null,
            'korisnik' => $request->user()?->only(['id', 'email']),
            'vrijeme' => now()->timezone(config('app.timezone'))->format('d.m.Y. H:i'),
        ];

        try {
            Mail::to(config('mail.kontakt'))->send(new KontaktMail($poruka, zaAdmina: true));
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors(['poruka' => 'Slanje trenutno nije uspjelo. Pokušaj ponovno ili piši na '.config('mail.kontakt').'.']);
        }

        if ($request->boolean('kopija')) {
            try {
                Mail::to($d['email'])->send(new KontaktMail($poruka, zaAdmina: false));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('stranica.kontakt')->with('kontakt_poslano', true);
    }

    /** OIB: ISO 7064, MOD 11,10. */
    public static function ispravanOib(string $oib): bool
    {
        if (! preg_match('/^\d{11}$/', $oib)) {
            return false;
        }
        $a = 10;
        for ($i = 0; $i < 10; $i++) {
            $a = ($a + (int) $oib[$i]) % 10;
            $a = ($a === 0 ? 10 : $a) * 2 % 11;
        }
        $k = 11 - $a;

        return ($k === 10 ? 0 : $k) === (int) $oib[10];
    }

    private function provjeriTurnstile(Request $request): void
    {
        if (app()->environment('local', 'testing') || ! config('services.turnstile.secret')) {
            return;
        }

        $token = (string) $request->input('cf-turnstile-response');
        $ok = $token !== '' && rescue(fn () => Http::timeout(10)->asForm()->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
            'secret' => config('services.turnstile.secret'),
            'response' => $token,
            'remoteip' => $request->ip(),
        ])->json('success'), false, false);

        if (! $ok) {
            throw ValidationException::withMessages(['turnstile' => 'Potvrdi da nisi robot pa pošalji ponovno.']);
        }
    }
}
