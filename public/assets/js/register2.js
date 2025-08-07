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
                            window.location.href = "/email_resend?id=" + encodeURIComponent(userId) + "&action=resend";
                          } else {
                            window.location.href = "/email_resend?id=" + encodeURIComponent(userId) + "&action=delete";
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



                      case "denied":
                        Swal.fire({
                          title: "Kontrolden Geçemeyen Hesap!",
                          text: "Kayıt işleminiz reddedilmiştir. Lütfen farklı bir e-posta adresiyle tekrar deneyin.",
                          icon: "warning",
                          confirmButtonText: "Üye sayfası"
                        }).then((result) => {
                          if (result.isConfirmed) {
                            window.location.href = "/register";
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