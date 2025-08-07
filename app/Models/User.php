<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'kullanici';  // Buraya tablo adını yaz

    protected $primaryKey = 'kullanici_id'; // Birincil anahtar sütunu

    public $timestamps = false; // Eğer created_at ve updated_at yoksa

    protected $fillable = [
        'kullanici_mail',
        'kullanici_password',
        'email_verified',
        'verification_token',
        'verification_token_time',
        'register_ip',
    ];

    protected $hidden = [
        'kullanici_password',
        'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->kullanici_password;
    }

    public function getEmailForPasswordReset()
    {
        return $this->kullanici_mail;
    }
}
