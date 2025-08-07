<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Doğrulama Mesajları
    |--------------------------------------------------------------------------
    */

    'required' => ':attribute alanı zorunludur.',
    'email' => 'Geçerli bir e-posta adresi giriniz.',

    'min' => [
        'string' => ':attribute en az :min karakter olmalıdır.',
    ],

    'confirmed' => ':attribute doğrulaması eşleşmiyor.',

    'password' => [
        'letters' => 'Şifre en az bir harf içermelidir.',
        'numbers' => 'Şifre en az bir rakam içermelidir.',
        'symbols' => 'Şifre en az bir özel karakter içermelidir.',
        'mixed' => 'Şifre en az bir büyük ve bir küçük harf içermelidir.',
        'min' => 'Şifre en az :min karakter olmalıdır.',
    ],

    'exists' => 'Seçilen :attribute geçersiz veya sistemde kayıtlı değil.',

    'custom' => [
        'kullanici_mail' => [
            'exists' => 'Bu e-posta adresi sistemde bulunamadı.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Attribute İsimleri
    |--------------------------------------------------------------------------
    | Bu kısımda :attribute yer tutucusunun yerine geçecek Türkçe alan adlarını
    | tanımlayabilirsiniz.
    */
    'attributes' => [
        'kullanici_mail' => 'E-posta adresi',
        'password' => 'Şifre',
        'password_confirmation' => 'Şifre tekrar',
    ],

];
