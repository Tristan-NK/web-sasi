<?php

namespace App\Mail;

use App\Models\Formation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FormationInscriptionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $formation;
    public $data;

    public function __construct(Formation $formation, array $data)
    {
        $this->formation = $formation;
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('Nouvelle inscription à une formation')
                    ->markdown('emails.formations.inscription');
    }
}
