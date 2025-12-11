<?php
include("config.php");

if (isset($_POST['kad'], $_POST['ksoyad'], $_POST['kemail'], $_POST['ksifre'])) {
    $ad = trim($_POST['kad']);
    $soyad = trim($_POST['ksoyad']);
    $email = trim($_POST['kemail']);
    $sifre = $_POST['ksifre'];

    // Şifreyi hashle
    $hashliSifre = password_hash($sifre, PASSWORD_DEFAULT);

    // Kullanıcı daha önce kayıtlı mı kontrol et
    $sqlQuery = $baglan->prepare("SELECT id FROM users WHERE email = :email AND is_active = 1");
    $sqlQuery->execute(['email' => $email]);
    $user = $sqlQuery->fetch();  // parametresiz


    if ($user) {
        echo "<script>alert('Bu e-posta adresi zaten kayıtlı.'); window.location='kilif.php';</script>";
    } else {
        // Kullanıcıyı ekle
        $ekle = $baglan->prepare("INSERT INTO users (ad, soyad, email, sifre, is_active) VALUES (:ad, :soyad, :email, :sifre, :is_active)");
        $ekle->execute([
            'ad' => $ad,
            'soyad' => $soyad,
            'email' => $email,
            'sifre' => $hashliSifre,
            'is_active' => 1
        ]);

        if ($ekle) {
            $lastId = $baglan->lastInsertId();

            session_start();
            $_SESSION['id'] = $lastId;
            $_SESSION['ad'] = $ad;
            $_SESSION['soyad'] = $soyad;
            $_SESSION['email'] = $email;

            header("Location: kilif.php");
            exit;
        } else {
            echo "<script>alert('Kayıt sırasında bir hata oluştu.'); window.location='kilif.php';</script>";
        }
    }
}
?>
