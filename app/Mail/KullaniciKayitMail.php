<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class KullaniciKayitMail extends Mailable
{
    use Queueable, SerializesModels;

    public $adsoyad;
    public $verification_link;

    public function __construct($adsoyad, $verification_link)
    {
        $this->adsoyad = $adsoyad;
        $this->verification_link = $verification_link;
    }

    public function build()
    {
        return $this->subject("Matsist | {$this->adsoyad} hesabınızı doğrulayın")
                    ->view('emails.verify');
    }
}
