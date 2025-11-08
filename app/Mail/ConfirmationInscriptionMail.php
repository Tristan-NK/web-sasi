<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ConfirmationInscriptionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $nom;
    public $formation;

   public function __construct($formation, $nom)
{
    $this->formation = $formation;
    $this->nom = $nom;
}


    public function build()
    {
        return $this->subject('Confirmation d’inscription à la formation ' . $this->formation->titre)
                    ->view('emails.confirmation-inscription');
    }
}
