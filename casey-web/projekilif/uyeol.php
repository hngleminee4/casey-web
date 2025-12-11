<?php
session_start();
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $username = clean($_POST['username']);
        $email = filter_var(clean($_POST['email']), FILTER_VALIDATE_EMAIL);
        
        if (!$email) {
            header("Location: register.php?error=Geçersiz e-posta adresi.");
            exit;
        }
        
        $password = $_POST['password'];
        if (strlen($password) < 6) {
            header("Location: register.php?error=Şifre en az 6 karakter olmalıdır.");
            exit;
        }
        
        $password = password_hash($password, PASSWORD_BCRYPT);
        
        // E-posta kontrolü
        $checkEmail = $baglan->prepare("SELECT id FROM musteriler WHERE Email = :email");
        $checkEmail->execute(['email' => $email]);
        
        if ($checkEmail->rowCount() > 0) {
            header("Location: register.php?error=Bu e-posta adresi zaten kayıtlı.");
            exit;
        }
        
        $sql = "INSERT INTO musteriler (Name, Email, Password, IsActive) VALUES (:username, :email, :password, 1)";
        $stmt = $baglan->prepare($sql);
        $stmt->execute([
            'username' => $username,
            'email' => $email,
            'password' => $password
        ]);
        
        header("Location: login.php?success=Kayit basarili, giris yapabilirsiniz.");
        exit;
        
    } catch(PDOException $e) {
        error_log("Kayıt hatası: " . $e->getMessage());
        header("Location: register.php?error=Sistem hatasi olustu, lutfen daha sonra tekrar deneyiniz.");
        exit;
    }
}
?>
