function togglePassword(fieldId, iconId) {
    const passwordField = document.getElementById(fieldId);
    const toggleIcon = document.getElementById(iconId);
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.remove('bi-eye');
        toggleIcon.classList.add('bi-eye-slash');
    } else {
        passwordField.type = 'password';
        toggleIcon.classList.remove('bi-eye-slash');
        toggleIcon.classList.add('bi-eye');
    }
}

document.getElementById("registerForm").addEventListener("submit", async function (e) {
    e.preventDefault(); // Formun varsayılan gönderimini durdur
    const form = document.getElementById("registerForm");
    const submitButton = form.querySelector("button[type='submit']");
    const originalButtonText = submitButton.innerHTML; // Butonun orijinal içeriğini sakla

    // Butonu devre dışı bırak ve yüklenme göstergesini ekle
    submitButton.disabled = true;
    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Lütfen Bekleyin...';

    const formData = new FormData(form);
    let isValid = true;
    let firstErrorElement = null;


  // 📌 Kullanım şartlarını kontrol et
    const termsCheckbox = document.getElementById("customCheckc1");
    if (!termsCheckbox.checked) {
        isValid = false;
        Swal.fire({
            title: "Uyarı!",
            text: "Kayıt olabilmek için kullanım şartlarını kabul etmelisiniz.",
            icon: "warning",
            confirmButtonText: "Tamam"
        });
        submitButton.disabled = false;
        submitButton.innerHTML = originalButtonText;
        return;
    }


            // Ad doğrulama
const adField = document.getElementById('deneme_kullanici_ad');
const adValue = adField.value.trim();
if (adValue.length < 2) {
    isValid = false;
    firstErrorElement = firstErrorElement || adField;
    document.getElementById('adError').classList.remove('d-none');
} else {
    document.getElementById('adError').classList.add('d-none');
}

// Soyad doğrulama
const soyadField = document.getElementById('deneme_kullanici_soyad');
const soyadValue = soyadField.value.trim();
if (soyadValue.length < 2) {
    isValid = false;
    firstErrorElement = firstErrorElement || soyadField;
    document.getElementById('soyadError').classList.remove('d-none');
} else {
    document.getElementById('soyadError').classList.add('d-none');
}



    // Şifre doğrulama
    const password1 = document.getElementById('deneme_kullanici_password1').value;
    const password2 = document.getElementById('deneme_kullanici_password2').value;
    const passwordRegex = /^(?=.*[a-zA-Z])(?=.*\d).{6,}$/;

    if (!passwordRegex.test(password1)) {
        isValid = false;
        firstErrorElement = firstErrorElement || document.getElementById('deneme_kullanici_password1');
        document.getElementById('passwordError').classList.remove('d-none');
    } else {
        document.getElementById('passwordError').classList.add('d-none');
    }

    if (password1 !== password2) {
        isValid = false;
        firstErrorElement = firstErrorElement || document.getElementById('deneme_kullanici_password2');
        document.getElementById('passwordMismatch').classList.remove('d-none');
    } else {
        document.getElementById('passwordMismatch').classList.add('d-none');
    }

    // Hata varsa form gönderilmez ve buton eski haline döner
    if (!isValid) {
        submitButton.disabled = false;
        submitButton.innerHTML = originalButtonText;
        firstErrorElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
        firstErrorElement.focus();
        return;
    }

    // reCAPTCHA token alımı
    try {
        const token = await grecaptcha.enterprise.execute('6LejU8UqAAAAADEGA1fm4kncGGh7_a3A1guLW9St', { action: 'REGISTER' });
        formData.append('recaptcha_token', token);
    } catch (error) {
        Swal.fire({
            title: "Hata!",
            text: "reCAPTCHA doğrulaması başarısız oldu. Lütfen tekrar deneyin.",
            icon: "error",
            confirmButtonText: "Tamam"
        });
        submitButton.disabled = false;
        submitButton.innerHTML = originalButtonText;
        return;
    }

    // Fetch API ile form gönderimi
 const baseUrl = window.location.origin.includes("localhost")
    ? "/matsist-laravel/public/register"
    : "/register";

fetch(baseUrl, {
    method: "POST",
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    body: formData,
})
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                Swal.fire("Başarılı!", data.message, "success").then(() => {
                    window.location.href = "/login";
                });
            } else {
                Swal.fire("Hata!", data.message, "error");
                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonText;
            }
        })
        .catch(() => {
            Swal.fire("Sunucu Hatası", "Sunucuyla iletişim kurulamadı!", "error");
            submitButton.disabled = false;
            submitButton.innerHTML = originalButtonText;
        });
});



