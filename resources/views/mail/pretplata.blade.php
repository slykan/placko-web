<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $tvrtka?->naziv ?? 'Podsjetnik' }}</title>
</head>
<body style="margin:0;padding:0;background:#eef2f2;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef2f2;padding:32px 0;">
    <tr>
        <td align="center">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e2ece9;">
                @include('mail.partials.header', ['tvrtka' => $tvrtka ?? null])
                <tr>
                    <td style="padding:32px;font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#162433;line-height:1.7;">
                        {!! nl2br(e($poruka)) !!}

                        @if(!empty($placanje))
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:26px;border:1px solid #d6e6e2;border-radius:10px;background:#f6faf9;">
                                <tr>
                                    <td style="padding:18px 20px;font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#162433;line-height:1.6;">
                                        <div style="font-size:15px;font-weight:700;margin-bottom:10px;">Podaci za uplatu</div>
                                        <table role="presentation" cellpadding="0" cellspacing="0" style="font-size:14px;">
                                            <tr><td style="color:#5b6b78;padding:2px 14px 2px 0;">Primatelj</td><td style="font-weight:600;">{{ $placanje['primatelj'] }}</td></tr>
                                            <tr><td style="color:#5b6b78;padding:2px 14px 2px 0;">IBAN</td><td style="font-weight:600;">{{ $placanje['iban'] }}</td></tr>
                                            <tr><td style="color:#5b6b78;padding:2px 14px 2px 0;">Model i poziv na broj</td><td style="font-weight:600;">{{ $placanje['model'] }} {{ $placanje['poziv'] }}</td></tr>
                                            <tr><td style="color:#5b6b78;padding:2px 14px 2px 0;">Opis plaćanja</td><td style="font-weight:600;">{{ $placanje['opis'] }}</td></tr>
                                            <tr><td style="color:#5b6b78;padding:2px 14px 2px 0;">Iznos</td><td style="font-weight:700;font-size:16px;">{{ $placanje['iznos'] }}</td></tr>
                                        </table>
                                        @if(!empty($barkodPng))
                                            <div style="margin-top:16px;">
                                                <img src="{{ $message->embedData($barkodPng, 'slikaj-i-plati.png', 'image/png') }}" alt="Barkod za plaćanje" style="display:block;max-width:100%;width:300px;height:auto;background:#fff;">
                                                <div style="font-size:12px;color:#5b6b78;margin-top:6px;">Slikaj i plati: otvorite mobilno bankarstvo i skenirajte barkod, svi podaci se popune sami.</div>
                                            </div>
                                        @endif
                                        @if(!empty($ponudaBroj))
                                            <div style="font-size:12px;color:#5b6b78;margin-top:12px;">Ponuda {{ $ponudaBroj }} s istim barkodom nalazi se u privitku (PDF).</div>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        @endif
                    </td>
                </tr>
                @include('mail.partials.footer', ['tvrtka' => $tvrtka ?? null])
            </table>
        </td>
    </tr>
</table>
</body>
</html>
