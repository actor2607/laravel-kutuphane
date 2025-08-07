<!DOCTYPE html>
<html lang="tr">
@include('includes.head-page-meta')
<meta name="csrf-token" content="{{ csrf_token() }}">

@include('includes.head-css')

    <!-- Bootstrap, Style & Register CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://www.google.com/recaptcha/enterprise.js?render=6Lei84orAAAAAKfbk98Z_zuBVFh4JAH2hOiyKpLW"></script>
<link rel="stylesheet" href="{{ asset('assets/css/register.css') }}" />
</head>
 <!-- [Head] end -->
  <!-- [Body] Start -->
  <!-- [ Pre-loader ] start -->
   @include('includes.loader')
    <!-- [ Pre-loader ] End -->
<body>

    <div class="auth-main">
  <div class="auth-wrapper v1">
    <div class="auth-form">
      <div class="card mt-5">
        <div class="card-body">
          
          <div class="register-container">
            <div class="logo">
              <a href="https://www.matsist.com.tr"><img src="{{ asset('assets/images/logo-blue-gray.svg') }}" alt="Logo"></a>
            </div>

            <div class="auth-header">
              <h3 class="text-primary">Üye Ol</h3>
              <p class="mt-2">Devam etmek için bilgilerinizi girin</p>
            </div><br>

            <script>
  document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    let userId = urlParams.get("id");

    if (urlParams.has("error")) {
      switch (urlParams.get("error")) {
        case "expired":
          Swal.fire({
            title: "Süresi Doldu!",
            text: "Doğrulama bağlantınızın süresi doldu. Ne yapmak istersiniz?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Tekrar doğrulama e-postası gönder",
            cancelButtonText: "Farklı e-posta kullanmak istiyorum"
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = "/email/resend?id=" + encodeURIComponent(userId) + "&action=resend";
            } else {
              window.location.href = "/email/resend?id=" + encodeURIComponent(userId) + "&action=delete";
            }
          });
          break;

        case "invalid":
          Swal.fire("Hata!", "Geçersiz veya süresi dolmuş doğrulama bağlantısı.", "error");
          break;

        case "already_verified":
          Swal.fire({
            title: "Doğrulanmış Hesap!",
            text: "Hesabınız daha önceden doğrulanmış. Lütfen giriş sayfasına gidiniz.",
            icon: "info",
            confirmButtonText: "Giriş sayfası"
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = "/login";
            }
          });
          break;

        case "deleted":
          Swal.fire({
            title: "Çok sayıda deneme!",
            text: "Çok sayıda hesap doğrulaması talep edildiğinden dolayı hesabınız silinmiştir. Yeni bir kayıt oluşturmak için yönlendiriliyorsunuz.",
            icon: "warning",
            confirmButtonText: "Kayıt sayfası"
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = "/register";
            }
          });
          break;

        case "mail":
          Swal.fire({
            title: "E-posta gönderilemedi!",
            text: "Doğrulama e-postası gönderilirken bir hata oluştu. Lütfen size en son gönderilen bağlantıya tekrar tıklayın.",
            icon: "warning",
            confirmButtonText: "Tamam"
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = "/register";
            }
          });
          break;
      }
    }

    if (urlParams.has("success")) {
      switch (urlParams.get("success")) {
        case "resend":
          Swal.fire({
            title: "Başarılı!",
            text: "Yeni doğrulama e-postası gönderildi. 60 dakika içinde aktivasyon sağlamalısınız.",
            icon: "success",
            confirmButtonText: "Tamam"
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = "/login";
            }
          });
          break;

        case "deleted":
          Swal.fire("Bilgi", "Kullanıcı kaydı başarıyla silindi. Yeni bir kayıt oluşturabilirsiniz.", "info");
          break;
      }
    }
  });
</script>

<form id="registerForm" method="POST">
    @csrf

    <div class="row mb-3">
        <div class="col-6">
            <input type="text" name="deneme_kullanici_ad" id="deneme_kullanici_ad" class="form-control" placeholder="Ad" required>
            <div id="adError" class="form-text text-danger d-none">Lütfen geçerli bir ad girin.</div>
        </div>

        <div class="col-6">
            <input type="text" name="deneme_kullanici_soyad" id="deneme_kullanici_soyad" class="form-control" placeholder="Soyad" required>
            <div id="soyadError" class="form-text text-danger d-none">Lütfen geçerli bir soyad girin.</div>
        </div>
        <div class="form-text">Adınız ve Soyadınız doğru bir şekilde girilmelidir (örnek: Ahmet Yılmaz).</div>
    </div>

    <div class="mb-3">
        <input type="email" name="deneme_kullanici_mail" id="deneme_kullanici_mail" class="form-control" placeholder="E-Posta Adresi" required>
    </div>

    <div class="mb-3">
        <div class="input-group">
            <input type="password" name="deneme_kullanici_password1" id="deneme_kullanici_password1" class="form-control" placeholder="Şifre (min 6, harf ve rakam)" required minlength="6">
            <span class="input-group-text password-toggle" onclick="togglePassword('deneme_kullanici_password1', 'toggleIcon1')">
                <i id="toggleIcon1" class="bi bi-eye"></i>
            </span>
        </div>
        <div id="passwordError" class="form-text text-danger d-none">min 6 karakter, en az bir harf ve rakam olmalı!</div>
    </div>

    <div class="mb-3">
        <div class="input-group">
            <input type="password" name="deneme_kullanici_password2" id="deneme_kullanici_password2" class="form-control" placeholder="Şifreyi Onayla" required>
            <span class="input-group-text password-toggle" onclick="togglePassword('deneme_kullanici_password2', 'toggleIcon2')">
                <i id="toggleIcon2" class="bi bi-eye"></i>
            </span>
        </div>
        <div id="passwordMismatch" class="form-text text-danger d-none">Şifreler eşleşmiyor!</div>
    </div>

    <div class="form-check mb-3">
        <input class="form-check-input input-primary" type="checkbox" id="customCheckc1" name="terms" />
        <label class="form-check-label" for="customCheckc1">
            <span class="h5 mb-0">
                <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Kullanım Şartlarını</a> kabul ediyorum.
            </span>
        </label>
    </div>

    <button type="submit" class="btn btn-primary w-100 mb-2">Kayıt Ol</button>
</form>
<hr>
            <div class="text-center mt-3 text-lg">
              <small>Zaten bir hesabınız var mı? <a href="/login">Giriş Yap</a></small>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="auth-sidecontent">
        <div class="p-3 px-lg-5 text-center">
          <div id="carouselExampleIndicators" class="carousel slide carousel-dark" data-bs-ride="carousel">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <h1 ><b class="custom-font">MATSİST </b>Kütüphane</h1>
                <p class="f-12 mt-4">Kafe ve kütüphane konseptiyle; sessiz/sesli alanlar, deneme sınavları ve konforlu bir ortam sunuyoruz.</p>
              </div>
              <div class="carousel-item">
                <h1><b>Eğitim Koçluğu</b></h1>
                <p class="f-12 mt-4">Ders programı planlaması, eksik tamamlama ve bireysel rehberlik ile sınava hazırlıkta yanınızdayız.</p>
              </div>
              <div class="carousel-item">
                <h1><b>Akıllı Takip Sistemi</b></h1>
                <p class="f-12 mt-4">Öğrencileri doğru sorularla buluşturan yazılım altyapımız çok yakında hizmetinizde.</p>
              </div>
            </div>
            <div class="carousel-indicators position-relative">
              <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slayt 1"></button>
              <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slayt 2"></button>
              <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slayt 3"></button>
            </div>
          </div>
         <img src="{{ asset('assets/images/authentication/atlas3.png') }}" alt="kayıt görseli" class="img-fluid mt-3 w-75" />

        </div>
      </div>
  </div>
</div>

<!-- Kullanım Şartları Modal -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="termsModalLabel">Kullanım Şartları</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
      </div>
      <div class="modal-body" style="white-space: pre-line; font-size: 0.95rem;">
        @include('includes.kullanim-sartlari')

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
      </div>
    </div>
  </div>
</div>
   <!-- [ Main Content ] end -->
  <!-- Gerekli JS -->
  @include('includes.footer-js')
  <script src="{{ asset('assets/js/register.js') }}"></script>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  
 

  </body>
  <!-- [Body] end -->
</html>
