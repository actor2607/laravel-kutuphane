<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1️⃣ Basit doğrulama (JSON dönecek)
        if (!$request->filled('kullanici_mail') || !$request->filled('kullanici_sifre')) {
            return response()->json(['status' => 'error', 'message' => 'E-posta ve şifre gerekli!']);
        }

        // 2️⃣ Rate limit: 5 deneme / 1 dakika
        $key = 'login_attempt:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Çok fazla deneme yaptınız. Lütfen 1 dakika sonra tekrar deneyin.'
            ]);
        }


        // 3️⃣ reCAPTCHA kontrolü
// if (!$request->filled('recaptcha_token')) {
//     return response()->json(['status' => 'error', 'message' => 'reCAPTCHA token alınamadı.']);
// }

        // $recaptcha = Http::asForm()->post(
//     'https://www.google.com/recaptcha/api/siteverify',
//     [
//         'secret' => env('RECAPTCHA_SECRET_KEY'),
//         'response' => $request->recaptcha_token,
//         'remoteip' => $request->ip(),
//     ]
// )->json();

        // // Test amaçlı logla
// \Log::info('Recaptcha response', $recaptcha);

        // if (!($recaptcha['success'] ?? false)) {
//     return response()->json([
//         'status' => 'error',
//         'message' => 'reCAPTCHA doğrulaması başarısız oldu.'
//     ]);
// }

        // // Eğer score kontrolü yapmak istiyorsan (Enterprise yerine v3 kullanıyorsan)
// if (isset($recaptcha['score']) && $recaptcha['score'] < 0.5) {
//     return response()->json([
//         'status' => 'error',
//         'message' => 'reCAPTCHA skoru çok düşük, giriş reddedildi.'
//     ]);
// }

        // 4️⃣ Kullanıcıyı veritabanında ara
        $user = DB::table('kullanici')
            ->where('kullanici_mail', $request->kullanici_mail)
            ->first();

        if (!$user) {
            RateLimiter::hit($key, 60);
            return response()->json(['status' => 'error', 'message' => 'Bu e-posta kayıtlı değil.']);
        }

        // 5️⃣ Şifre kontrolü
        if (!password_verify($request->kullanici_sifre, $user->kullanici_password)) {
            RateLimiter::hit($key, 60);
            return response()->json(['status' => 'error', 'message' => 'Girdiğiniz şifre hatalı.']);
        }

        // 6️⃣ Şüpheli kullanıcı kontrolü
        $supheli = DB::table('supheli_kayitlar')->where('mail', $user->kullanici_mail)->first();
        if ($supheli) {
            if ($supheli->durum === 'red') {
                return response()->json(['status' => 'error', 'message' => 'Bu hesabın başvurusu reddedildi.']);
            } elseif ($supheli->durum === 'beklemede') {
                return response()->json(['status' => 'error', 'message' => 'Başvurunuz değerlendirme aşamasında.']);
            }
        }

        // 7️⃣ E-posta doğrulama
        if ((int) $user->email_verified !== 1) {
            return response()->json(['status' => 'error', 'message' => 'E-posta doğrulanmamış.']);
        }

        // 8️⃣ Başarılı giriş
        session(['kullanici_id' => $user->kullanici_id]);
        RateLimiter::clear($key);

        return response()->json([
            'status' => 'success',
            'message' => 'Giriş başarılı!',
            'redirect' => '/' // Test için anasayfa
        ]);



        // 9️⃣ Beni hatırla (isteğe bağlı)
        if ($request->has('remember')) {
            // Token üret
            $token = bin2hex(random_bytes(32));

            // Cookie oluştur (7 gün)
            cookie()->queue('remember_token', $token, 60 * 24 * 7);

            // DB'ye kaydet
            DB::table('kullanici')
                ->where('kullanici_id', $user->kullanici_id)
                ->update(['remember_token' => $token]);
        }

        // 10️⃣ Logout İşlemi
          // 1️⃣ Session temizle
    session()->forget('kullanici_id');

    // 2️⃣ Remember Me cookie'yi sil
    cookie()->queue(cookie()->forget('remember_token'));

    // 3️⃣ Geri yönlendir
    return redirect('/login')->with('success', 'Başarıyla çıkış yaptınız.');



    }
}
