<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Matsist | E-Posta Doğrulama</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            color: #fff;
        }
        .email-wrapper {
            background-color: #5d7285;
            padding: 40px 0;
            width: 100%;
        }
        .email-container {
            background-color: #4a5f73;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
            color: #b0cbe9;
        }
        .logo img {
            max-width: 240px;
            display: block;
            margin: 0 auto;
        }
        h2 {
            color: #b0cbe9;
            font-size: 22px;
        }
        p {
            color: #cad2d7;
            font-size: 16px;
            line-height: 1.5;
        }
        .verify-button {
            display: inline-block;
            background: linear-gradient(90deg, #8ee0ff, #73d7e6);
            color: #192735;
            padding: 14px 28px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 6px;
            margin-top: 20px;
            font-size: 16px;
        }
        .verify-button:hover {
            background: linear-gradient(90deg, #73d7e6, #8ee0ff);
        }
        .footer {
            font-size: 12px;
            color: #bdc3c7;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-container">
            <div class="logo">
                <img src="https://kutuphane.matsist.com.tr/login/img/Matsist-Text-n-Logo(White).png" alt="Matsist Logo">
            </div>
            <h2>Hesabınız Aktifleştirildi</h2>
            <p><span>Sayın</span> <span style="color: white;">{{ $adsoyad }}</span></p>
           
              <p>Hesabınız onaylanmıştır.</p>

        <p>Artık e-posta adresiniz ve şifrenizle <a href="https://kutuphane.matsist.com.tr/login" style="color: #aaf7dd; text-decoration: none;">giriş</a> yapabilirsiniz.</p>

        <p style="margin-top: 30px;">Teşekkür ederiz,<br>Matsist Ekibi</p>

        <hr style="margin-top: 40px;">
        <p style="font-size: 12px; color: #999;">Bu e-posta sistem tarafından otomatik olarak gönderilmiştir. Lütfen yanıtlamayınız.</p>
              
            
            <div class="footer">
                <p>© 2024 Matsist. Tüm hakları saklıdır.</p>
            </div>
        </div>
    </div>
</body>
</html>
