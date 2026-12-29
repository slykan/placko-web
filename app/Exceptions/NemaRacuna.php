<?php

namespace App\Exceptions;

/** Prijava preko Applea/Googlea za koju ne postoji račun, a novi se ne smije otvoriti (iPhone aplikacija, App Store 3.1.1). */
class NemaRacuna extends \RuntimeException
{
}
