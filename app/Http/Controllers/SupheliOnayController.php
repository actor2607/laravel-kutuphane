<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class SupheliOnayController extends Controller
{
    public function handle(Request $request)
    {
        $kullanici_id = $request->query('kid');
        $action = $request->query('action'); // approve, beklemede, reject

        if (!$kullanici_id || !$action) {
            return response("Geçersiz bağlantı", 400);
        }

        $supheli = DB::table('supheli_kayitlar')
            ->where('kullanici_id', $kullanici_id)
            ->first();

        if (!$supheli) {
            return response("Kayıt bulunamadı", 404);
        }

        if ($action === 'approve') {
            DB::table('supheli_kayitlar')
                ->where('kullanici_id', $kullanici_id)
                ->update(['durum' => 'kabul']);

            $kullanici = DB::table('kullanici')
                ->where('kullanici_id', $kullanici_id)
                ->first();

            if ($kullanici && $kullanici->verification_token == Null) {

                // Kullanıcıyı doğrula
                DB::table('kullanici')
                    ->where('kullanici_id', $kullanici_id)
                    ->update([
                        'email_verified' => 1
                    ]);

                // Şüpheli kaydı varsa sil
                DB::table('supheli_kayitlar')
                    ->where('kullanici_id', $kullanici_id)
                    ->delete();



                // E-posta ile bildirim
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'mail.kurumsaleposta.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'admin@matsist.com.tr';
                    $mail->Password = 'AG_bb_126196';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    $mail->SMTPOptions = [
                        'ssl' => [
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                            'allow_self_signed' => true,
                        ],
                    ];

                    $mail->setFrom('admin@matsist.com.tr', 'Matsist Sistem');
                    $mail->addAddress($kullanici->kullanici_mail);
                    $mail->Subject = 'Hesabınız Aktifleştirildi';
                    $mail->isHTML(true);
                    $mail->CharSet = 'UTF-8';
                    $email_content = view('emails.admin_kabul', ['adsoyad' => $kullanici->kullanici_adsoyad])->render();
                    $mail->Body = $email_content;
                    $mail->send();
                } catch (Exception $e) {
                    \Log::error("Onay maili gönderilemedi: " . $mail->ErrorInfo);
                }

                DB::table('supheli_kayitlar')
                    ->where('kullanici_id', $kullanici_id)
                    ->delete();
            }

            return response("Kullanıcı onaylandı ve işlemler tamamlandı");
        }

        if ($action === 'reject') {

            $kullanici = DB::table('kullanici')
                ->where('kullanici_id', $kullanici_id)
                ->first();
            // E-posta ile bildirim
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'mail.kurumsaleposta.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'admin@matsist.com.tr';
                $mail->Password = 'AG_bb_126196';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;
                $mail->SMTPOptions = [
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true,
                    ],
                ];

                $mail->setFrom('admin@matsist.com.tr', 'Matsist Sistem');
                $mail->addAddress($kullanici->kullanici_mail);
                $mail->Subject = 'Hesabınız Aktifleştirilmedi';
                $mail->isHTML(true);
                $mail->CharSet = 'UTF-8';
                $email_content = view('emails.admin_red', [
                    'adsoyad' => $kullanici->kullanici_adsoyad
                ])->render();
                $mail->Body = $email_content;

                $mail->send();
            } catch (Exception $e) {
                \Log::error("Onay maili gönderilemedi: " . $mail->ErrorInfo);
            }

            DB::table('supheli_kayitlar')
                ->where('kullanici_id', $kullanici_id)
                ->update(['durum' => 'red']);

            DB::table('kullanici')
                ->where('kullanici_id', $kullanici_id)
                ->delete();

            return response("Kullanıcı reddedildi ve silindi");
        }

        if ($action === 'beklemede') {
            DB::table('supheli_kayitlar')
                ->where('kullanici_id', $kullanici_id)
                ->update(['durum' => 'beklemede']);

            return response("Kullanıcı beklemeye alındı");
        }

        return response("Geçersiz işlem tipi", 400);
    }
}
