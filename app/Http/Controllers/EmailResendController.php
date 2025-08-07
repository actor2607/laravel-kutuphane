<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailResendController extends Controller
{
    public function handle(Request $request)
    {
        date_default_timezone_set("Europe/Istanbul");

        $id = $request->query('id');
        $action = $request->query('action');

        if (!$id || !$action) {
            return redirect('/register?error=invalid');
        }

        $user = DB::table('kullanici')
            ->where('kullanici_id', $id)
            ->where('email_verified', 0)
            ->first();

        if (!$user) {
            return redirect('/register?error=invalid');
        }

        $kullanici_adsoyad = $user->kullanici_adsoyad;
        $kullanici_mail = $user->kullanici_mail;
        $new_verification_code = (int) $user->verification_code + 1;

        // ❌ 2'den fazla gönderimde kullanıcıyı sil
        if ((int)$user->verification_code == 2) {
            DB::table('kullanici')->where('kullanici_id', $id)->delete();
            return redirect('/register?error=deleted');
        }

        // ✅ E-posta tekrar gönderimi
        if ($action === "resend") {
            try {
                $verification_token = bin2hex(random_bytes(32));
                $current_time = now();
                $verification_link = url("/email_verify?token={$id}-{$verification_token}");

                DB::table('kullanici')->where('kullanici_id', $id)->update([
                    'verification_code' => $new_verification_code,
                    'verification_token' => $verification_token,
                    'verification_token_time' => $current_time
                ]);

                require base_path('vendor/autoload.php');
                $mailClient = new PHPMailer(true);

                $mailClient->isSMTP();
                $mailClient->Host = 'mail.kurumsaleposta.com';
                $mailClient->SMTPAuth = true;
                $mailClient->Username = 'admin@matsist.com.tr';
                $mailClient->Password = 'AG_bb_126196';
                $mailClient->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mailClient->Port = 587;

                // Sertifika doğrulama bypass
                $mailClient->SMTPOptions = [
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true,
                    ],
                ];

                $mailClient->setFrom('admin@matsist.com.tr', 'Matsist Doğrulama');
                $mailClient->addAddress($kullanici_mail);
                $mailClient->Subject = "Matsist | {$kullanici_adsoyad} hesabınızı tekrar doğrulayın";
                $mailClient->CharSet = "UTF-8";
                $mailClient->isHTML(true);

                $email_content = view('emails.verify_phpmailer', [
                    'adsoyad' => $kullanici_adsoyad,
                    'verification_link' => $verification_link
                ])->render();

                $mailClient->Body = $email_content;
                $mailClient->send();

                return redirect('/register?success=resend');
            } catch (\Exception $e) {
                return redirect('/register?error=mail');
            }
        }

        // ✅ Manuel silme
        if ($action === "delete") {
            DB::table('kullanici')->where('kullanici_id', $id)->delete();
            return redirect('/register?success=deleted');
        }

        return redirect('/register?error=invalid');
    }
}
