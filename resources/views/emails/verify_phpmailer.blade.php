<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Matsist | E-Posta Doğrulama</title>
    <style>
        body { margin: 0; padding: 0; font-family: Arial, sans-serif; color: #fff; }
        .email-wrapper { background-color: #5d7285; padding: 40px 0; width: 100%; }
        .email-container {
            background-color: #4a5f73;
            max-width: 600px; margin: 0 auto; padding: 20px;
            border-radius: 8px; text-align: center;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            color: #b0cbe9;
        }
        .logo img { max-width: 240px; margin: 0 auto; display: block; }
        h2 { font-size: 22px; color: #b0cbe9; }
        p { font-size: 16px; line-height: 1.5; color: #cad2d7; }
        .verify-button {
            display: inline-block; background: linear-gradient(90deg, #8ee0ff, #73d7e6);
            color: #192735; padding: 14px 28px; border-radius: 6px;
            text-decoration: none; font-weight: bold; font-size: 16px;
        }
        .footer { font-size: 12px; color: #bdc3c7; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-container">
            <div class="logo">
                <img src="https://kutuphane.matsist.com.tr/login/img/Matsist-Text-n-Logo(White).png">
            </div>
            <h2>E-Posta Doğrulama</h2>
            <p>Merhaba, {{ $adsoyad }}</p>
            <p>Hesabınızı doğrulamak için aşağıdaki butona tıklayın:</p>
            <a href="{{ $verification_link }}" class="verify-button">E-Postayı Doğrula</a>
            <p>Bu bağlantı <strong>60 dakika</strong> içinde geçerlidir.</p>
            <p>Eğer bu isteği siz yapmadıysanız, bu e-postayı göz ardı edebilirsiniz.</p>
            <div class="footer">
                <p>© 2024 Matsist. Tüm hakları saklıdır.</p>
            </div>
        </div>
    </div>
</body>
</html>
