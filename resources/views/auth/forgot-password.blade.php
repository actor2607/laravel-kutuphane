<!DOCTYPE html>
<html lang="tr">
<title>Parolanızı Yenileyin</title>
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

                        <div class="container text-center mt-5" style="max-width: 400px;">
                            <h2 class="mb-3">Parolanızı yenileyin</h2>
                            <p class="text-muted mb-4">E-posta adresiniz nedir?</p>

                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger">{{ $errors->first() }}</div>
                            @endif

                           <form id="forgotForm" method="POST" action="{{ route('password.email') }}">
                                @csrf
                                <div class="input-group mb-3">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="email" name="email" id="email" class="form-control" placeholder="E-posta adresi" required>
                                </div>

                                <button class="btn btn-primary w-100">Parola sıfırlama e-postası gönder</button>

                            </form>


                        </div><br>

                    </div>
                </div>
            </div>
        </div>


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

<script>
document.getElementById('forgotForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const form = this;
    const email = document.getElementById('email').value;

    // AJAX ile formu gönder
    let formData = new FormData(form);

    fetch(form.action, {
        method: "POST",
        body: formData,
        headers: {'X-Requested-With': 'XMLHttpRequest'}
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            Swal.fire('Başarılı!', data.message, 'success');
            form.reset();
        }
        else if (data.status === 'unverified') {
            Swal.fire({
                title: 'E-posta doğrulanmamış!',
                text: 'Bu e-posta doğrulanmamış. Tekrar doğrulama maili gönderilsin mi?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Evet, gönder',
                cancelButtonText: 'Vazgeç'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Yeni doğrulama maili gönder
                    fetch(`${window.location.origin}/email_resend?id=${data.user_id}&action=resend`)
    .then(() => {
        Swal.fire('Gönderildi!', 'Yeni doğrulama maili gönderildi.', 'success');
    });

                }
            });
        }
        else {
            Swal.fire('Hata!', data.message, 'error');
        }
    })
    .catch(() => Swal.fire('Sunucu Hatası', 'Sunucuya ulaşılamadı!', 'error'));
});
</script>


</body>
<!-- [Body] end -->

</html>





