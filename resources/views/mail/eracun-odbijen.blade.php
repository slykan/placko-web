<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eRačun odbijen</title>
</head>
<body style="margin:0;padding:0;background:#eef2f2;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef2f2;padding:32px 0;">
    <tr>
        <td align="center">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e2ece9;">
                @include('mail.partials.header', ['tvrtka' => $tvrtka])
                <tr>
                    <td style="padding:32px;font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#162433;line-height:1.6;">
                        <p style="margin:0 0 16px;font-size:17px;font-weight:bold;color:#c0392b;">Kupac je odbio eRačun {{ $racun->broj }}</p>
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:13px;margin:0 0 18px;">
                            <tr><td style="padding:6px 0;color:#6b7a86;width:140px;">Kupac</td><td style="padding:6px 0;"><b>{{ $racun->klijent?->naziv ?? '–' }}</b>@if($racun->klijent?->oib) <span style="color:#6b7a86;">(OIB {{ $racun->klijent->oib }})</span>@endif</td></tr>
                            <tr><td style="padding:6px 0;color:#6b7a86;">Račun</td><td style="padding:6px 0;">{{ $racun->broj }} od {{ $racun->datum_izdavanja?->format('d.m.Y.') }}, {{ number_format((float) $racun->ukupno, 2, ',', '.') }} EUR</td></tr>
                            <tr><td style="padding:6px 0;color:#6b7a86;">Odbijen</td><td style="padding:6px 0;">{{ $racun->eracun_status_at?->format('d.m.Y. H:i') ?? '–' }}</td></tr>
                            <tr><td style="padding:6px 0;color:#6b7a86;">Razlog</td><td style="padding:6px 0;">{{ \App\Services\EracunService::razlogOdbijanjaTekst($racun->eracun_status_razlog) ?? 'nije naveden' }}</td></tr>
                        </table>
                        <p style="margin:0 0 6px;color:#6b7a86;font-size:13px;">Napomena kupca:</p>
                        <p style="margin:0 0 18px;padding:12px 14px;background:#fdf3f2;border-left:4px solid #c0392b;border-radius:6px;">{!! nl2br(e($racun->eracun_status_napomena ?: 'Kupac nije upisao napomenu.')) !!}</p>
                        <p style="margin:24px 0 0;">
                            <a href="{{ $link }}" style="display:inline-block;background:#2ba99b;color:#ffffff;text-decoration:none;font-weight:bold;padding:11px 20px;border-radius:8px;">Otvori račune →</a>
                        </p>
                        <p style="margin:18px 0 0;color:#6b7a86;font-size:12px;">Dogovorite se s kupcem; ako je račun neispravan, izdajte storno i novi, ispravljeni račun.</p>
                    </td>
                </tr>
                @include('mail.partials.footer', ['tvrtka' => $tvrtka])
            </table>
        </td>
    </tr>
</table>
</body>
</html>
