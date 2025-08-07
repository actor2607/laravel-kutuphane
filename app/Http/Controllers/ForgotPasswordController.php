<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class ForgotPasswordController extends Controller
{
    public function showForm()
    {
        // Kullanıcıya mail girme formunu gösterecek
        return view('auth.forgot-password');
    }
public function sendResetLink(Request $request)
{
    // 1️⃣ Temel validasyon
    $request->validate([
        'email' => 'required|email'
    ]);

    // 2️⃣ Kullanıcı var mı kontrol et
    $user = DB::table('kullanici')
        ->where('kullanici_mail', $request->email)
        ->first();

    // Kullanıcı yoksa
    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Bu e-posta sistemde kayıtlı değil.'
        ]);
    }

    // 3️⃣ E-posta doğrulanmamışsa
    if ((int)$user->email_verified === 0) {
        return response()->json([
            'status' => 'unverified',
            'message' => 'E-posta doğrulanmamış.',
            'user_id' => $user->kullanici_id
        ]);
    }

    // 4️⃣ Token üret
    $token = Str::random(64);

    // 5️⃣ Token'ı password_resets tablosuna kaydet
    DB::table('password_resets')->updateOrInsert(
        ['email' => $request->email],
        [
            'token' => $token,
            'created_at' => now()
        ]
    );

    // 6️⃣ PHPMailer ile parola sıfırlama maili gönder
    $this->sendPasswordResetMail($request->email, $token);

    // 7️⃣ JSON response döndür
    return response()->json([
        'status' => 'success',
        'message' => $request->email . ' adresine parola sıfırlama maili gönderildi!'
    ]);
}


    /**
     * Parola sıfırlama mailini PHPMailer ile gönderir
     */
    private function sendPasswordResetMail($email, $token)
    {
        $mailClient = new PHPMailer(true);
        try {
            $mailClient->isSMTP();
            $mailClient->Host = 'mail.kurumsaleposta.com';
            $mailClient->SMTPAuth = true;
            $mailClient->Username = 'admin@matsist.com.tr';
            $mailClient->Password = 'AG_bb_126196';
            $mailClient->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mailClient->Port = 587;
            $mailClient->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true,
                ],
            ];

            $mailClient->setFrom('admin@matsist.com.tr', 'Matsist Sistem');
            $mailClient->addAddress($email);
            $mailClient->Subject = "🔑 Parola Sıfırlama Bağlantınız";
            $mailClient->CharSet = "UTF-8";
            $mailClient->isHTML(true);

            // Blade şablonunu render et
            $email_content = view('emails.password-reset', compact('token'))->render();
            $mailClient->Body = $email_content;

            $mailClient->send();
        } catch (\Exception $e) {
            \Log::error("Parola sıfırlama maili gönderilemedi: " . $mailClient->ErrorInfo);
        }
    }
}
