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

document.getElementById("loginForm").addEventListener("submit", async function (e) {
    e.preventDefault();

    const form = document.getElementById("loginForm");
    const submitButton = form.querySelector("button[type='submit']");
    const originalButtonText = submitButton.innerHTML;

    // Butonu devre dışı bırak
    submitButton.disabled = true;
    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Lütfen Bekleyin...';

    const formData = new FormData(form);
    let isValid = true;
    let firstErrorElement = null;

    // E-posta kontrolü
    const emailField = document.getElementById("kullanici_mail");
    const emailValue = emailField.value.trim();
    if (emailValue === "") {
        isValid = false;
        firstErrorElement = firstErrorElement || emailField;
        Swal.fire("Uyarı!", "Lütfen e-posta adresinizi girin.", "warning");
    }

    // Şifre kontrolü
    const passwordField = document.getElementById("kullanici_sifre");
    const passwordValue = passwordField.value;
    if (passwordValue === "") {
        isValid = false;
        firstErrorElement = firstErrorElement || passwordField;
        Swal.fire("Uyarı!", "Lütfen şifrenizi girin.", "warning");
    }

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

    // fetch ile sunucuya gönder
    fetch("giris-kontrol", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "success") {
            Swal.fire({
                title: "Başarılı!",
                text: data.message,
                icon: "success",
                confirmButtonText: "Devam Et"
            }).then(() => {
                window.location.href = data.redirect || "index.php";
            });
        } else {
            Swal.fire("Hata!", data.message, "error");
            submitButton.disabled = false;
            submitButton.innerHTML = originalButtonText;
        }
    })
    .catch(() => {
        Swal.fire("Sunucu Hatası", "Sunucuya ulaşılamadı!", "error");
        submitButton.disabled = false;
        submitButton.innerHTML = originalButtonText;
    });
});
