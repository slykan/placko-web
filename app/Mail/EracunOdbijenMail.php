<?php

namespace App\Mail;

use App\Models\Racun;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Kupac je na FINA-i odbio poslani eRačun (s razlogom i napomenom ako ih je upisao). */
class EracunOdbijenMail extends Mailable
{
    public function __construct(public Racun $racun, public string $link) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'eRačun '.$this->racun->broj.' je odbijen – '.($this->racun->klijent?->naziv ?? 'kupac'));
    }

    public function content(): Content
    {
        return new Content(view: 'mail.eracun-odbijen', with: ['tvrtka' => $this->racun->tvrtka]);
    }
}
