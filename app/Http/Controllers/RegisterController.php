<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class RegisterController extends Controller
{
    public function showForm()
    {
        date_default_timezone_set("Europe/Istanbul");
        $this->temizleSuresiGecenKullanicilar(); //register sayfasına girişte süresi geçmiş verify onayı olmayanları temizler
        return view('auth.register');
    }



    public function temizleSuresiGecenKullanicilar()
    {
        // Silinecek kullanıcıları önce al
        $kullanicilar = DB::table('kullanici')
            ->where('email_verified', 0)
            ->whereNotNull('verification_token')
            ->where('verification_token_time', '<=', now()->subHours(3))
            ->where(function ($query) {
                $query->whereNull('verification_code')
                    ->orWhere('verification_code', '>', 0);
            })
            ->get();

        // supheli_kayitlar kontrolü ve silinmesi
        foreach ($kullanicilar as $kullanici) {
            DB::table('supheli_kayitlar')
                ->where('kullanici_id', $kullanici->kullanici_id)
                ->where('durum', 'kabul')
                ->delete();
        }

        // kullanıcıları tek seferde sil
        $silinenAdet = DB::table('kullanici')
            ->where('email_verified', 0)
            ->whereNotNull('verification_token')
            ->where('verification_token_time', '<=', now()->subHours(3))
            ->where(function ($query) {
                $query->whereNull('verification_code')
                    ->orWhere('verification_code', '>', 0);
            })
            ->delete();

        return response()->json([
            'status' => 'success',
            'message' => "{$silinenAdet} kullanıcı ve eşleşen kabul edilmiş şüpheli kayıtlar silindi."
        ]);
    }





    public function submitForm(Request $request)
    {


        date_default_timezone_set("Europe/Istanbul");
        $ip = $request->ip();

        if (!$request->has('terms')) {
            return response()->json(['status' => 'error', 'message' => 'Kullanım şartlarını kabul etmelisiniz.']);
        }

        $ad = trim($request->input('deneme_kullanici_ad'));
        $soyad = trim($request->input('deneme_kullanici_soyad'));
        $mail = trim($request->input('deneme_kullanici_mail'));
        $pass1 = $request->input('deneme_kullanici_password1');
        $pass2 = $request->input('deneme_kullanici_password2');

        if ($pass1 !== $pass2) {
            return response()->json(['status' => 'error', 'message' => 'Şifreler eşleşmiyor.']);
        }

        // Şüpheli kontrolü: bu e-posta daha önce şüpheli olarak kaydedilmiş mi?
        $supheli = DB::table('supheli_kayitlar')->where('mail', $mail)->first();

        if ($supheli) {
            if ($supheli->durum === 'red') {
                // Neden içinde çoklu IP denemesi varsa özel mesaj göster
                if (str_contains($supheli->neden_supheli, 'Aynı IP')) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Bu IP üzerinden çok fazla kayıt denemesi yapıldığı için başvurunuz reddedildi. Lütfen farklı bir e-posta adresiyle tekrar deneyin veya site yönetimi ile iletişime geçin.'
                    ]);
                }

                return response()->json([
                    'status' => 'error',
                    'message' => 'Bu e-posta adresiyle kayıt olamazsınız. Lütfen farklı bir adres deneyin.'
                ]);
            }

            if ($supheli->durum === 'beklemede') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kayıt başvurunuz değerlendirme aşamasındadır. Lütfen e-posta adresinizi kontrol edin.'
                ]);
            }
        }


        // Ülke tespiti
        $country = 'Unknown';
        try {
            $geo = @unserialize(file_get_contents("http://ip-api.com/php/{$ip}"));
            if ($geo && $geo['status'] === 'success') {
                $country = $geo['country'];
            }
        } catch (\Exception $e) {
            $country = 'Unknown';
        }

        // Şüpheli işlem kriterleri
        $isSuspicious = false;
        $nedenSupheli = [];

        if ($country !== 'Turkey') {
            $isSuspicious = true;
            $nedenSupheli[] = "Ülke: $country";
        }

        $sameIpCount = DB::table('kullanici')
            ->where('register_ip', $ip)
            ->where('kullanici_zaman', '>=', now()->subHour())
            ->count();

        if ($sameIpCount >= 3) {
            $nedenSupheli[] = "Aynı IP'den çoklu kayıt denemesi ({$sameIpCount} kez)";

            $supheliId = DB::table('supheli_kayitlar')->insertGetId([
                'ad' => $ad,
                'soyad' => $soyad,
                'mail' => $mail,
                'ip' => $ip,
                'ulke' => $country,
                'neden_supheli' => implode(', ', $nedenSupheli),
                'durum' => 'red',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $this->sendAdminAlert2($supheliId, $ad, $soyad, $mail, $ip, $country, $nedenSupheli);

            return response()->json(['status' => 'error', 'message' => 'Çok fazla kayıt denemesi yaptınız. Farklı bir e-posta adresi ile tekrar deneyin!']);

        }

        // Geçersi mail kriterleri
        $geciciDomainler = [
            'mailinator.com',
            'tempmail.com',
            '10minutemail.com',
            'yopmail.com',
            'guerrillamail.com',
            'trashmail.com'
        ];
        $mailDomain = strtolower(substr(strrchr($mail, "@"), 1));

        if (in_array($mailDomain, $geciciDomainler)) {
            $nedenSupheli[] = "Geçici e-posta adresi: $mailDomain";

            $supheliId = DB::table('supheli_kayitlar')->insertGetId([
                'ad' => $ad,
                'soyad' => $soyad,
                'mail' => $mail,
                'ip' => $ip,
                'ulke' => $country,
                'neden_supheli' => implode(', ', $nedenSupheli),
                'durum' => 'red',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $this->sendAdminAlert2($supheliId, $ad, $soyad, $mail, $ip, $country, $nedenSupheli);

            return response()->json([
                'status' => 'error',
                'message' => 'Geçici e-posta adresi kullanılamaz.'
            ]);
        }



        // Kayıtlı E-posta kontrolü
        if (DB::table('kullanici')->where('kullanici_mail', $mail)->exists()) {
            return response()->json(['status' => 'error', 'message' => 'Bu e-posta zaten kayıtlı!']);
        }

        // kullanici tablosuna kayıt işlemleri
        $hashed = password_hash($pass1, PASSWORD_BCRYPT);
        $token = bin2hex(random_bytes(32));
        $adsoyad = $ad . ' ' . $soyad;

        DB::table('kullanici')->insert([
            'kullanici_ad' => $ad,
            'kullanici_soyad' => $soyad,
            'kullanici_adsoyad' => $adsoyad,
            'kullanici_mail' => $mail,
            'kullanici_password' => $hashed,
            'verification_token' => $token,
            'verification_token_time' => now(),
            'email_verified' => 0,
            'register_ip' => $ip,
            'kullanici_zaman' => now()
        ]);

        $userId = DB::getPdo()->lastInsertId();
        $verification_link = url("/email_verify?token={$userId}-{$token}");

        // Şüpheli ülke tespie edilmiş ise
        if ($isSuspicious) {
            DB::table('supheli_kayitlar')->insert([
                'kullanici_id' => $userId,
                'ad' => $ad,
                'soyad' => $soyad,
                'mail' => $mail,
                'ip' => $ip,
                'ulke' => $country,
                'neden_supheli' => implode(', ', $nedenSupheli),
                'durum' => 'beklemede',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $this->sendAdminAlert($userId, $adsoyad, $mail, $ip, $country, $nedenSupheli);
        }

        return $this->sendVerificationMail($adsoyad, $mail, $verification_link);

    } // public function submitForm(Request $request) bitiş

    // Şüpheli ülke admin mail gönderimi
    private function sendAdminAlert($userId, $adsoyad, $mail, $ip, $country, $nedenSupheli)
    {
        $mailAdmin = new PHPMailer(true);
        try {
            $mailAdmin->isSMTP();
            $mailAdmin->Host = 'mail.kurumsaleposta.com';
            $mailAdmin->SMTPAuth = true;
            $mailAdmin->Username = 'admin@matsist.com.tr';
            $mailAdmin->Password = 'AG_bb_126196';
            $mailAdmin->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mailAdmin->Port = 587;
            $mailAdmin->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true,
                ],
            ];
            $mailAdmin->setFrom('admin@matsist.com.tr', 'Matsist Sistem');
            $mailAdmin->addAddress('arkintunac@gmail.com');
            $mailAdmin->Subject = "\u{1F512} Şüpheli Kayıt Tespiti – {$adsoyad}";
            $mailAdmin->CharSet = "UTF-8";
            $mailAdmin->isHTML(true);
            $nedenSupheli = implode(', ', $nedenSupheli);
            $email_content = view('emails.admin_ulke', compact('userId', 'adsoyad', 'mail', 'ip', 'country', 'nedenSupheli'))->render();
            $mailAdmin->Body = $email_content;
            $mailAdmin->send();
        } catch (\Exception $e) {
            \Log::error("Admin'e şüpheli kayıt maili gönderilemedi: " . $mailAdmin->ErrorInfo);
        }
    }

    // blade ile doğrulama email'i gönderme'
    private function sendVerificationMail($adsoyad, $mail, $verification_link)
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

            $mailClient->setFrom('admin@matsist.com.tr', 'Matsist Doğrulama');
            $mailClient->addAddress($mail);
            $mailClient->Subject = "Matsist | {$adsoyad} hesabınızı doğrulayın";
            $mailClient->CharSet = "UTF-8";
            $mailClient->isHTML(true);

            $email_content = view('emails.verify_phpmailer', compact('adsoyad', 'verification_link'))->render();
            $mailClient->Body = $email_content;
            $mailClient->send();

            return response()->json(['status' => 'success', 'message' => 'Kayıt başarılı! Lütfen e-postanızı kontrol edin. 60 dakika içinde aktivasyon sağlamalısınız.']);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'E-posta gönderilemedi: ' . $mailClient->ErrorInfo,
                'exception' => $e->getMessage(),
            ]);
        }
    }

    // Geçersiz mail ve fazla deneme kriteri admin bilgilendirme maili
    private function sendAdminAlert2($supheliId, $ad, $soyad, $mail, $ip, $country, $nedenSupheli)
    {
        $mailAdmin = new PHPMailer(true);
        try {
            $mailAdmin->isSMTP();
            $mailAdmin->Host = 'mail.kurumsaleposta.com';
            $mailAdmin->SMTPAuth = true;
            $mailAdmin->Username = 'admin@matsist.com.tr';
            $mailAdmin->Password = 'AG_bb_126196';
            $mailAdmin->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mailAdmin->Port = 587;
            $mailAdmin->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true,
                ],
            ];
            $mailAdmin->setFrom('admin@matsist.com.tr', 'Matsist Sistem');
            $mailAdmin->addAddress('arkintunac@gmail.com');
            $mailAdmin->Subject = "\u{1F512} Şüpheli Kayıt Tespiti – {$ad} {$soyad}";
            $mailAdmin->CharSet = "UTF-8";
            $mailAdmin->isHTML(true);
            $nedenSupheli = implode(', ', $nedenSupheli);
            $email_content = view('emails.admin_coklu_deneme', compact('supheliId', 'ad', 'soyad', 'mail', 'ip', 'country', 'nedenSupheli'))->render();
            $mailAdmin->Body = $email_content;
            $mailAdmin->send();

        } catch (\Exception $e) {
            \Log::error("Admin'e şüpheli kayıt maili gönderilemedi: " . $mailAdmin->ErrorInfo);
        }
    }




}
