<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once 'config/db.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $full_name = trim($_POST['full_name']);
        
        // Boş alan kontrolü
        if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
            throw new Exception("Lütfen tüm alanları doldurun!");
        }

        // E-posta formatı kontrolü
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Geçersiz e-posta formatı!");
        }

        // Şifre uzunluğu kontrolü
        if (strlen($password) < 6) {
            throw new Exception("Şifre en az 6 karakter olmalıdır!");
        }
        
        // Şifreyi hashle
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // E-posta kontrolü
        $check_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if (!$check_email) {
            throw new Exception("E-posta kontrolü sorgusu hazırlanırken hata: " . $conn->error);
        }
        
        $check_email->bind_param("s", $email);
        if (!$check_email->execute()) {
            throw new Exception("E-posta kontrolü sorgusu çalıştırılırken hata: " . $check_email->error);
        }
        $result = $check_email->get_result();
        
        if ($result->num_rows > 0) {
            throw new Exception("Bu e-posta adresi zaten kayıtlı!");
        }
        
        // Kullanıcı adı kontrolü
        $check_username = $conn->prepare("SELECT id FROM users WHERE username = ?");
        if (!$check_username) {
            throw new Exception("Kullanıcı adı kontrolü sorgusu hazırlanırken hata: " . $conn->error);
        }
        
        $check_username->bind_param("s", $username);
        if (!$check_username->execute()) {
            throw new Exception("Kullanıcı adı kontrolü sorgusu çalıştırılırken hata: " . $check_username->error);
        }
        $result = $check_username->get_result();
        
        if ($result->num_rows > 0) {
            throw new Exception("Bu kullanıcı adı zaten kullanılıyor!");
        }
        
        // Kullanıcıyı veritabanına ekle
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, created_at) VALUES (?, ?, ?, ?, NOW())");
        if (!$stmt) {
            throw new Exception("Kayıt sorgusu hazırlanırken hata: " . $conn->error);
        }
        
        $stmt->bind_param("ssss", $username, $email, $hashed_password, $full_name);
        
        if (!$stmt->execute()) {
            throw new Exception("Kayıt işlemi sırasında bir hata oluştu: " . $stmt->error);
        }

        echo json_encode([
            'success' => true,
            'message' => 'Kayıt başarıyla tamamlandı! Giriş yapabilirsiniz.'
        ]);
        
    } catch (Exception $e) {
        error_log("Kayıt hatası: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    } finally {
        // Kaynakları temizle
        if (isset($check_email)) $check_email->close();
        if (isset($check_username)) $check_username->close();
        if (isset($stmt)) $stmt->close();
    }
}
?> 