<?php

namespace App\Services;

use App\Filament\Resources\PonudaResource;
use App\Mail\PretplataPodsjetnikMail;
use App\Models\Pretplata;
use App\Models\TvrtkaPostavke;
use Illuminate\Support\Facades\Mail;

/** Podsjetnik klijentu da pretplata ističe, s ponudom za obnovu (PDF) i podacima za uplatu. */
class PretplataPodsjetnikService
{
    public const PREDLOZAK = "Poštovani {klijent},\n\nVaša usluga \"{usluga}\" ističe {datum_isteka} (za {dani} dana).\n\nZa nastavak bez prekida uplatite {cijena} prema podacima ispod. Najbrže je skenirati barkod u mobilnom bankarstvu (Slikaj i plati). Ponuda {broj_ponude} nalazi se u privitku.\n\nAko imate pitanja ili želite promijeniti uslugu, slobodno nam odgovorite na ovaj e-mail.\n\nHvala na povjerenju!\n\nS poštovanjem,\n{tvrtka}";

    public const PREDLOZAK_BEZ_PONUDE = "Poštovani {klijent},\n\nObavještavamo Vas da Vaša pretplata na uslugu \"{usluga}\" ističe za {dani} dana ({datum_isteka}).\n\nCijena obnove: {cijena}\n\nMolimo kontaktirajte nas za obnovu.\n\nS poštovanjem,\n{tvrtka}";

    public const NASLOV = 'Podsjetnik: pretplata ističe za {dani} dana – {tvrtka}';

    /** Šalje podsjetnik; vraća false ako klijent nema e-mail. */
    public static function posalji(Pretplata $pretplata, int $dani, ?TvrtkaPostavke $postavke): bool
    {
        $pretplata->loadMissing(['klijent', 'stavke', 'tvrtka']);
        $klijent = $pretplata->klijent;
        $tvrtka = $pretplata->tvrtka;

        if (! $klijent?->email) {
            return false;
        }

        $ponuda = null;
        $pdf = null;
        $barkod = null;
        if (($postavke?->pretplate_salji_ponudu ?? true) && filled($tvrtka->iban) && (float) $pretplata->ukupno > 0) {
            $ponuda = PretplataPonudaService::zaPretplatu($pretplata);
            $pdf = PonudaResource::generirajPdf($ponuda, true);
            try {
                $barkod = Hub3Service::png(Hub3Service::generirajStringZaPonudu($ponuda));
            } catch (\Throwable) {
            }
        }

        $varijable = [
            '{klijent}' => $klijent->naziv,
            '{usluga}' => $pretplata->stavke->pluck('naziv')->implode(', ') ?: ($pretplata->opis ?? ''),
            '{datum_isteka}' => $pretplata->datum_isteka->format('d.m.Y.'),
            '{cijena}' => number_format((float) ($ponuda?->ukupno ?? $pretplata->ukupno), 2, ',', '.').' €',
            '{opis}' => $pretplata->opis ?? '',
            '{tvrtka}' => $tvrtka->naziv,
            '{dani}' => $dani,
            '{broj_ponude}' => $ponuda?->broj ?? '',
            '{iban}' => $tvrtka->iban ?? '',
            '{poziv_na_broj}' => $ponuda ? ($tvrtka->pnb ?: 'HR00').' '.$ponuda->broj : '',
        ];

        $predlozak = $postavke?->pretplate_email_predlozak ?: ($ponuda ? self::PREDLOZAK : self::PREDLOZAK_BEZ_PONUDE);
        $poruka = strtr($predlozak, $varijable);
        $naslov = strtr($postavke?->pretplate_email_subject ?: self::NASLOV, $varijable);

        $smtpKonfiguriran = $postavke?->smtp_host && $postavke?->smtp_user;
        if ($smtpKonfiguriran) {
            config([
                'mail.mailers.smtp.host' => $postavke->smtp_host,
                'mail.mailers.smtp.port' => $postavke->smtp_port ?? 587,
                'mail.mailers.smtp.username' => $postavke->smtp_user,
                'mail.mailers.smtp.password' => $postavke->smtp_pass,
                'mail.mailers.smtp.encryption' => $postavke->smtp_sigurnost ?? 'tls',
                'mail.from.address' => $postavke->smtp_from_email ?? $postavke->smtp_user,
                'mail.from.name' => $postavke->smtp_from_name ?? $tvrtka->naziv,
            ]);
        }

        Mail::mailer($smtpKonfiguriran ? 'smtp' : config('mail.default'))
            ->to($klijent->email)
            ->send(new PretplataPodsjetnikMail($poruka, $naslov, $postavke?->pretplate_email_cc ?: null, $tvrtka, $ponuda, $pdf, $barkod));

        return true;
    }
}
