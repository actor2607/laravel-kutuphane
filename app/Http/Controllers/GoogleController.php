<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\DB;

class GoogleController extends Controller
{
    /**
     * Kullanıcıyı Google login ekranına yönlendirir
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Google login callback
     */
    public function handleGoogleCallback()
    {
        try {
            // 1️⃣ Google kullanıcısını al
            $googleUser = Socialite::driver('google')->user();

            // 2️⃣ Mail ile kullanıcı var mı kontrol et
            $user = DB::table('kullanici')
                ->where('kullanici_mail', $googleUser->getEmail())
                ->first();

            if (!$user) {
                // 3️⃣ Yeni kullanıcı ekle
                $id = DB::table('kullanici')->insertGetId([
                    'kullanici_mail'          => $googleUser->getEmail(),
                    'kullanici_ad'            => '', // tablo null değilse boş string
                    'kullanici_soyad'         => '',
                    'email_verified'          => 1, // Google mail zaten doğrulanmış
                    'register_ip'             => request()->ip(),
                    'verification_token'      => null,
                    'verification_token_time' => now(),
                ]);

                // 4️⃣ Session başlat
                session(['kullanici_id' => $id]);
            } else {

                 // Kullanıcı varsa email_verified'ı güncelle
            if ((int)$user->email_verified === 0) {
                DB::table('kullanici')->where('kullanici_id', $user->kullanici_id)->update([
                    'email_verified' => 1,
                    'updated_at' => now()
                ]);
            }


                // 5️⃣ Mevcut kullanıcı giriş yaptı
                session(['kullanici_id' => $user->kullanici_id]);
            }

            // 6️⃣ Başarılı giriş sonrası yönlendirme
            return redirect('/')->with('success', 'Google ile giriş başarılı!');

        } catch (\Exception $e) {
            // 7️⃣ Hata durumunda login sayfasına yönlendir
            return redirect('/login')->with('error', 'Google giriş başarısız: ' . $e->getMessage());
        }
    }
}
