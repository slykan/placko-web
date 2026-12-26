<?php

namespace App\Mail;

use App\Models\Ponuda;
use App\Models\Tvrtka;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PretplataPodsjetnikMail extends Mailable
{
    /**
     * @param  string|null  $pdfSadrzaj  PDF ponude za obnovu (s barkodom), u privitku
     * @param  string|null  $barkodPng  PNG barkod "Slikaj i plati", ugrađen u tijelo maila
     */
    public function __construct(
        public string $poruka,
        public string $naslov,
        public ?string $ccAdresa = null,
        public ?Tvrtka $tvrtka = null,
        public ?Ponuda $ponuda = null,
        public ?string $pdfSadrzaj = null,
        public ?string $barkodPng = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->naslov,
            cc: $this->ccAdresa ? [new Address($this->ccAdresa)] : [],
        );
    }

    public function content(): Content
    {
        $placanje = null;
        if ($this->ponuda && filled($this->tvrtka?->iban)) {
            $placanje = [
                'primatelj' => $this->tvrtka->naziv,
                'iban' => $this->tvrtka->iban,
                'model' => $this->tvrtka->pnb ?: 'HR00',
                'poziv' => $this->ponuda->broj,
                'iznos' => number_format((float) $this->ponuda->ukupno, 2, ',', '.').' €',
                'opis' => 'Uplata po ponudi '.$this->ponuda->broj,
            ];
        }

        return new Content(
            view: 'mail.pretplata',
            with: [
                'poruka' => $this->poruka,
                'tvrtka' => $this->tvrtka,
                'placanje' => $placanje,
                'barkodPng' => $placanje ? $this->barkodPng : null,
                'ponudaBroj' => $this->ponuda?->broj,
            ],
        );
    }

    public function attachments(): array
    {
        if (! $this->ponuda || ! $this->pdfSadrzaj) {
            return [];
        }

        return [
            Attachment::fromData(fn () => $this->pdfSadrzaj, 'Ponuda_'.$this->ponuda->broj.'.pdf')->withMime('application/pdf'),
        ];
    }
}
