<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmailVerifyController extends Controller
{
    public function verify(Request $request)
    {
        date_default_timezone_set("Europe/Istanbul");

        $token = $request->query('token');

        if (!$token || !str_contains($token, '-')) {
            return redirect('/register?error=invalid');
        }

        // Token parçalansın
        [$kullanici_id, $verification_token] = explode('-', $token, 2);

        // Kullanıcıyı çek
        $user = DB::table('kullanici')
            ->select('email_verified', DB::raw('UNIX_TIMESTAMP(verification_token_time) as token_zamani'))
            ->where('kullanici_id', $kullanici_id)
            ->where('verification_token', $verification_token)
            ->first();

        if (!$user) {
            $user_verified = DB::table('kullanici')
                ->select('email_verified')
                ->where('kullanici_id', $kullanici_id)
                ->first();

            if ($user_verified && $user_verified->email_verified == 1) {
                return redirect('/register?error=already_verified');
            } else {
                return redirect('/register?error=invalid');
            }
        }

        // Token süresi kontrol
        $token_zamani = (int) $user->token_zamani;
        $su_an = time();
        $sure_limit = 30; // Test süresi

        if (($su_an - $token_zamani) > $sure_limit) {
            return redirect('/register?error=expired&id=' . $kullanici_id);
        }

        // Şüpheli kayıt kontrolü
        $supheli = DB::table('supheli_kayitlar')
            ->where('kullanici_id', $kullanici_id)
            ->first();

        if ($supheli) {
            if ($supheli->durum === 'red') {
                return redirect('/register?error=denied');
            }

            if ($supheli->durum === 'beklemede') {
                 // Kullanıcı beklemede olduğu için token siliniyor ancak email_verified=0 olarak kalıyor.
            DB::table('kullanici')
            ->where('verification_token', $verification_token)
            ->update([
               
                'verification_token' => null
            ]);

                return redirect('/?status=under_review');
            }
        }

        // Kullanıcıyı doğrula
        DB::table('kullanici')
            ->where('verification_token', $verification_token)
            ->update([
                'email_verified' => 1,
                'verification_token' => null
            ]);

            // Şüpheli kaydı varsa sil
        DB::table('supheli_kayitlar')
            ->where('kullanici_id', $kullanici_id)
            ->delete();

        return redirect('/login?verified=success');
    }
}
