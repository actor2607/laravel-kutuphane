<!DOCTYPE html>
<html lang="tr">
@include('includes.head-page-meta')
<meta name="csrf-token" content="{{ csrf_token() }}">

@include('includes.head-css')

<!-- Bootstrap, Style & Login CSS -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://www.google.com/recaptcha/enterprise.js?render={{ env('RECAPTCHA_SITE_KEY') }}"></script>

<link rel="stylesheet" href="{{ asset('assets/css/login.css') }}" />
</head>
<!-- [Head] end -->
<!-- [Body] Start -->
<!-- [ Pre-loader ] start -->
@include('includes.loader')
<!-- [ Pre-loader ] End -->
<div class="auth-main">
    <div class="auth-wrapper v1">
        <div class="auth-form">
            <div class="card mt-5">
                <div class="card-body">

                    <div class="login-container">
                        <div class="logo">
                            <a href="https://www.matsist.com.tr"><img
                                    src="{{ asset('assets/images/logo-blue-gray.svg') }}" alt="Logo"></a>
                        </div>

                        <div class="auth-header">
                            <h3 class="text-primary">Giriş Yap</h3>
                            <p class="mt-2">Devam etmek için bilgilerinizi girin</p>
                        </div><br>


                        <form id="loginForm" method="post">
                            @csrf
                            <div class="d-grid">

                                <a href="{{ route('google.redirect') }}"
                                    class="btn mt-2 bg-light-primary bg-light text-muted w-100">
                                    <img src="{{ asset('assets/images/authentication/google-icon.svg') }}"
                                        alt="Google" />
                                    Google ile devam et
                                </a>

                            </div>
                            <div class="saprator mt-3">
                                <span>veya</span>
                            </div>
                            <h5 class="my-4 d-flex justify-content-center">E-Posta adresi ile giriş yap</h5>


                            <div class="mb-3">
                                <input type="email" name="kullanici_mail" id="kullanici_mail" class="form-control"
                                    placeholder="E-Posta Adresi" required>
                            </div>
                            <div class="mb-3">
                                <div class="input-group">
                                    <input type="password" name="kullanici_sifre" id="kullanici_sifre"
                                        class="form-control" placeholder="Parola" required minlength="6">
                                    <span class="input-group-text password-toggle"
                                        onclick="togglePassword('kullanici_sifre', 'toggleIcon1')">
                                        <i id="toggleIcon1" class="bi bi-eye"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="d-flex mt-1 justify-content-between">
                                <div class="form-check">
                                    <input class="form-check-input input-primary" type="checkbox" id="customCheckc1"
                                        checked="" />
                                    <label class="form-check-label text-muted" for="customCheckc1">Beni
                                        Hatırla</label>
                                </div>
                                 <a href="http://localhost/matsist-laravel/public/forgot-password"
                                    class="text-secondary">

                                    Şifremi Unuttum?
                                </a>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mb-2 mt-3">Giriş Yap</button>
                        </form>

                        <hr>
                        <div class="text-center mt-3 text-lg">
                            <small>Hesabınız yok mu? <a href="{{ url('/register') }}">Kayıt Ol</a>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Başarılı!',
            text: '{{ session('success') }}',
            confirmButtonText: 'Tamam'
        });
    </script>
@endif

@if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Hata!',
            text: '{{ session('error') }}',
            confirmButtonText: 'Tamam'
        });
    </script>
@endif



        <div class="auth-sidecontent">
            <div class="p-3 px-lg-5 text-center">
                <div id="carouselExampleIndicators" class="carousel slide carousel-dark" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <h1><b class="custom-font">MATSİST </b>Kütüphane</h1>
                            <p class="f-12 mt-4">Kafe ve kütüphane konseptiyle; sessiz/sesli alanlar, deneme
                                sınavları ve konforlu bir ortam sunuyoruz.</p>
                        </div>
                        <div class="carousel-item">
                            <h1><b>Eğitim Koçluğu</b></h1>
                            <p class="f-12 mt-4">Ders programı planlaması, eksik tamamlama ve bireysel rehberlik ile
                                sınava hazırlıkta yanınızdayız.</p>
                        </div>
                        <div class="carousel-item">
                            <h1><b>Akıllı Takip Sistemi</b></h1>
                            <p class="f-12 mt-4">Öğrencileri doğru sorularla buluşturan yazılım altyapımız çok
                                yakında hizmetinizde.</p>
                        </div>
                    </div>
                    <div class="carousel-indicators position-relative">
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0"
                            class="active" aria-current="true" aria-label="Slayt 1"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                            aria-label="Slayt 2"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                            aria-label="Slayt 3"></button>
                    </div>
                </div>
                <img src="{{ asset('assets/images/authentication/atlas2.png') }}" alt="kayıt görseli"
                    class="img-fluid mt-3 w-75" />
            </div>
        </div>
    </div>
</div>
<!-- [ Main Content ] end -->
<!-- Gerekli JS -->
@include('includes.footer-js')
<script src="{{ asset('assets/js/login.js') }}"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">




</body>
<!-- [Body] end -->

</html>
