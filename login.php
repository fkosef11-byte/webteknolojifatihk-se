<?php
// Fatih için ödevde istenen giriş bilgileri
$fatih_kullanici = "b2412100001@sakarya.edu.tr"; 
$fatih_sifre = "b2412100001";

// Formdan gelen POST verileri
$user = isset($_POST['username']) ? trim($_POST['username']) : '';
$pass = isset($_POST['password']) ? trim($_POST['password']) : '';

// Karşılaştırma İşlemi
if ($user === $fatih_kullanici && $pass === $fatih_sifre) {
    // Başarılı Giriş Ekranı (Fatih'e özel tasarım)
    echo "<!DOCTYPE html>
    <html lang='tr'>
    <head>
        <meta charset='UTF-8'>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
        <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css'>
        <title>Giriş Başarılı</title>
    </head>
    <body class='bg-dark d-flex align-items-center justify-content-center' style='height: 100vh;'>
        <div class='card border-0 shadow-lg p-5 text-center' style='border-radius: 20px; max-width: 500px;'>
            <div class='mb-4'>
                <i class='bi bi-check-circle-fill text-success' style='font-size: 5rem;'></i>
            </div>
            <h2 class='fw-bolder text-dark'>Hoşgeldin Fatih!</h2>
            <p class='text-muted mt-2'>Yetki doğrulandı. Portfolyo ana sayfasına aktarılıyorsun...</p>
            <div class='progress mt-4' style='height: 5px;'>
                <div class='progress-bar progress-bar-striped progress-bar-animated bg-primary' role='progressbar' style='width: 100%'></div>
            </div>
            <script>setTimeout(function(){ window.location.href='index.html'; }, 3000);</script>
        </div>
    </body>
    </html>";
} else {
    // Hatalı giriş durumunda JavaScript ile uyarı verip geri yollama
    echo "<script>
        alert('Erişim Reddedildi: Öğrenci numarası veya e-posta hatalı!');
        window.location.href='login.html';
    </script>";
    exit();
}
?>