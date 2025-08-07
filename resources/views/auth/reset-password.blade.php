<!DOCTYPE html>
<html lang="tr">
<title>Yeni parola seç</title>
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

                        <div class="container mt-5" style="max-width: 400px;">
                            <h2 class="mb-3 text-center">Yeni Parola Seç</h2>
                            <form action="{{ route('password.update') }}" method="POST">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}">

                                <div class="mb-3">
                                    <input type="password" name="password" class="form-control"
                                        placeholder="Yeni Parola (min 6, harf ve rakam içermeli)" required>
                                </div>

                                <div class="mb-3">
                                    <input type="password" name="password_confirmation" class="form-control"
                                        placeholder="Parolayı Tekrarla" required>
                                </div>

                                <button class="btn btn-primary w-100">Parolayı Değiştir</button>
                            </form>
                        </div>

                        @if (session('success'))
                            <script>
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Başarılı!',
                                    text: '{{ session('success') }}'
                                });
                            </script>
                        @endif

                        @if ($errors->any())
                            <script>
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Hata!',
                                    html: '{!! implode('<br>', $errors->all()) !!}'
                                }).then(() => {
                                    // Tüm password inputlarını temizle
                                    document.querySelectorAll('input[type="password"]').forEach(input => input.value = '');
                                });
                            </script>
                        @endif
                        <br>

                    </div>
                </div>
            </div>
        </div>
        @if (session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Başarılı!',
                    text: '{{ session('success') }}',
                    confirmButtonText: 'Tamam'
                });
            </script>
        @endif

        @if (session('error'))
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
