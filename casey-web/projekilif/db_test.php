<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$dbname = 'kiliflar';
$username = 'root';
$password = '';
try {
    // MySQL bağlantısını test et
    $conn = new mysqli($host, $username, $password);
    if ($conn->connect_error) {
        die("MySQL bağlantı hatası: " . $conn->connect_error);
    }
    echo "MySQL bağlantısı başarılı!<br>";

    // Veritabanını kontrol et
    $result = $conn->query("SHOW DATABASES LIKE '$dbname'");
    if ($result->num_rows == 0) {
        // Veritabanı yoksa oluştur
        $conn->query("CREATE DATABASE $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "Veritabanı oluşturuldu: $dbname<br>";
    } else {
        echo "Veritabanı mevcut: $dbname<br>";
    }

    // Veritabanına bağlan
    $conn->select_db($dbname);

    // Users tablosunu kontrol et
    $result = $conn->query("SHOW TABLES LIKE 'users'");
    if ($result->num_rows == 0) {
        // Tablo yoksa oluştur
        $sql = "CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            full_name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at DATETIME NOT NULL,
            last_login DATETIME NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if ($conn->query($sql)) {
            echo "Users tablosu oluşturuldu<br>";
        } else {
            echo "Tablo oluşturma hatası: " . $conn->error . "<br>";
        }
    } else {
        echo "Users tablosu mevcut<br>";
    }

    // Test verisi ekle
    $test_username = "test_user_" . time();
    $test_email = "test_" . time() . "@example.com";
    $test_password = password_hash("test123", PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (username, full_name, email, password, created_at, is_active) 
            VALUES (?, 'Test User', ?, ?, NOW(), 1)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $test_username, $test_email, $test_password);
    
    if ($stmt->execute()) {
        echo "Test verisi başarıyla eklendi<br>";
    } else {
        echo "Test verisi ekleme hatası: " . $stmt->error . "<br>";
    }

    $conn->close();
    echo "Test tamamlandı!";

} catch (Exception $e) {
    echo "Hata: " . $e->getMessage();
}
?> 