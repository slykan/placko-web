<?php

namespace App\Mail;

use App\Models\Tvrtka;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Collection;

/** Jutarnji dohvat s FINA-e: stigli su novi ulazni eRačuni */
class UlazniEracuniMail extends Mailable
{
    /** @param  Collection<int, \App\Models\UlazniEracun>  $racuni */
    public function __construct(public Tvrtka $tvrtka, public Collection $racuni, public string $link) {}

    public function envelope(): Envelope
    {
        $n = $this->racuni->count();
        $rijec = $n === 1 ? 'novi eRačun' : (in_array($n % 10, [2, 3, 4]) && ! in_array($n % 100, [12, 13, 14]) ? 'nova eRačuna' : 'novih eRačuna');

        return new Envelope(subject: "{$n} {$rijec} – {$this->tvrtka->naziv}");
    }

    public function content(): Content
    {
        return new Content(view: 'mail.ulazni-eracuni');
    }
}
