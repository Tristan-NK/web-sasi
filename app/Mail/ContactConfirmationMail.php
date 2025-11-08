<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $nom;

    /**
     * Create a new message instance.
     */
    public function __construct($nom)
    {
        $this->nom = $nom;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Merci de nous avoir contactés - SACI FORMATIONS')
                    ->view('emails.contact-confirmation');
    }
}
