<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novi ulazni eRačuni</title>
</head>
<body style="margin:0;padding:0;background:#eef2f2;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef2f2;padding:32px 0;">
    <tr>
        <td align="center">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e2ece9;">
                @include('mail.partials.header', ['tvrtka' => $tvrtka])
                <tr>
                    <td style="padding:32px;font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#162433;line-height:1.6;">
                        <p style="margin:0 0 16px;font-size:17px;font-weight:bold;">Stigli su novi ulazni eRačuni</p>
                        <p style="margin:0 0 18px;">Jutarnjim dohvatom s FINA-e za <b>{{ $tvrtka->naziv }}</b> preuzeto je {{ $racuni->count() }}:</p>
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:13px;">
                            <tr style="background:#f4f8f7;">
                                <td style="padding:8px 10px;font-weight:bold;">Dobavljač</td>
                                <td style="padding:8px 10px;font-weight:bold;">Broj</td>
                                <td style="padding:8px 10px;font-weight:bold;">Dospijeće</td>
                                <td style="padding:8px 10px;font-weight:bold;text-align:right;">Iznos</td>
                            </tr>
                            @foreach($racuni as $r)
                                <tr style="border-top:1px solid #e2ece9;">
                                    <td style="padding:8px 10px;">{{ $r->dobavljac_naziv ?: '–' }}@if($r->dobavljac_oib)<br><span style="color:#6b7a86;font-size:12px;">OIB {{ $r->dobavljac_oib }}</span>@endif</td>
                                    <td style="padding:8px 10px;">{{ $r->broj_racuna ?: '–' }}</td>
                                    <td style="padding:8px 10px;">{{ $r->datum_dospijeca?->format('d.m.Y.') ?? '–' }}</td>
                                    <td style="padding:8px 10px;text-align:right;white-space:nowrap;">{{ number_format((float) $r->iznos, 2, ',', '.') }} {{ $r->valuta ?: 'EUR' }}</td>
                                </tr>
                            @endforeach
                        </table>
                        <p style="margin:24px 0 0;">
                            <a href="{{ $link }}" style="display:inline-block;background:#2ba99b;color:#ffffff;text-decoration:none;font-weight:bold;padding:11px 20px;border-radius:8px;">Otvori ulazne eRačune →</a>
                        </p>
                        <p style="margin:18px 0 0;color:#6b7a86;font-size:12px;">U Placku račun prihvatite ili odbijte – FINA šalje status dobavljaču.</p>
                    </td>
                </tr>
                @include('mail.partials.footer', ['tvrtka' => $tvrtka])
            </table>
        </td>
    </tr>
</table>
</body>
</html>
