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
            padding: 20px 0;
            width: 100%;
        }

        .email-container {
            background-color: #4a5f73;
            max-width: 600px;
            margin: 0 auto;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            color: #b0cbe9;
        }

        .logo img {
            max-width: 180px;
            margin: 0 auto;
            display: block;
        }

       h3 {
    font-size: 20px;
    color: #b0cbe9;
    margin-top: 5px; /* Üst boşluğu ciddi şekilde azalttık */
    margin-bottom: 8px;
}

        p {
            font-size: 14px;
            line-height: 1.5;
            color: #cad2d7;
        }

        .verify-button {
            display: inline-block;
            background: linear-gradient(90deg, #8ee0ff, #73d7e6);
            color: #143658;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
        }

        .footer p{
            font-size: 12px;
            color: #bdc3c7;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-container">
            <div class="logo">
                <img src="https://kutuphane.matsist.com.tr/login/img/Matsist-Text-n-Logo(White).png">
            </div>
            <table style="max-width: 600px; margin: auto; font-family: Arial, sans-serif;">
                <tr>
                    <td style="text-align: center; ">
                        <h3>İsteğinizi aldık</h3>
                        <p>Şimdi parolanızı sıfırlayabilirsiniz!</p>
                        <a href="{{ url('/password/reset/' . $token) }}" class="verify-button">Parolayı yenile</a>
                        </a>
                        <p>Bu bağlantı 24 saat geçerlidir.</p>
                    </td>
                </tr>
            </table>

            <div class="footer">
                <p>Eğer bu isteği siz yapmadıysanız, bu e-postayı göz ardı edebilirsiniz.</p>
                <p>© 2024 Matsist. Tüm hakları saklıdır.</p>
            </div>
        </div>
    </div>
</body>
</html>
