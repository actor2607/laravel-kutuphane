<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ResetPasswordController extends Controller
{
    /**
     * Şifre sıfırlama formunu göster
     */
    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    /**
     * Şifreyi güncelle
     */
    public function reset(Request $request)
    {
        $request->validate([
            'password' => [
                'required',
                'string',
                'min:6',
                'regex:/[a-zA-Z]/',   // En az bir harf
                'regex:/[0-9]/',      // En az bir rakam
                'confirmed'
            ],
        ], [
            'password.min' => 'Şifre en az 6 karakter olmalıdır.',
            'password.regex' => 'Şifre en az bir harf ve bir rakam içermelidir.',
            'password.confirmed' => 'Şifreler eşleşmiyor.',
        ]);


        // 1️⃣ Token üzerinden password_resets tablosunu kontrol et
        $resetData = DB::table('password_resets')
            ->where('token', $request->token)
            ->first();

        if (!$resetData) {
            return back()->withErrors(['token' => 'Geçersiz veya süresi dolmuş bağlantı.']);
        }

        // Token süresi kontrolü (opsiyonel: 1 saat)
        if (Carbon::parse($resetData->created_at)->addHour()->isPast()) {
            return back()->withErrors(['token' => 'Bu şifre sıfırlama bağlantısının süresi dolmuş.']);
        }

        // 2️⃣ Kullanıcı tablosundan mail ile kullanıcıyı bul
        $user = DB::table('kullanici')
            ->where('kullanici_mail', $resetData->email)
            ->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Bu e-posta adresi sistemde bulunamadı.']);
        }

        // 1️⃣ Eski şifre ile aynı mı kontrol et
        if (Hash::check($request->password, $user->kullanici_password)) {
            return back()->withErrors(['password' => 'Yeni şifreniz eski şifrenizle aynı olamaz.']);
        }

        // 3️⃣ Şifreyi güncelle
        DB::table('kullanici')
            ->where('kullanici_mail', $resetData->email)
            ->update([
                'kullanici_password' => Hash::make($request->password),
                'remember_token' => Str::random(60),
                'updated_at' => now(), // tablonuzda yoksa kaldırabilirsiniz
            ]);

        // 4️⃣ Tokenı sil
        DB::table('password_resets')->where('email', $resetData->email)->delete();

        // 5️⃣ SweetAlert ile başarı mesajı
        return redirect()->route('login.show')->with('success', 'Parolanız başarıyla güncellendi! Artık giriş yapabilirsiniz.');
    }
}
