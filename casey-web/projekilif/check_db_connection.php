<?php
header('Content-Type: application/json');

// Hata raporlamayı aç
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Veritabanı bağlantı bilgileri
$host = 'localhost';
$dbname = 'kiliflar';
$username = 'root';
$password = ''; // XAMPP varsayılan şifresi boştur

try {
    // PDO bağlantı seçenekleri
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    // PDO ile veritabanı bağlantısı
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, $options);
    
    // Bağlantı başarılı
    echo json_encode([
        'connected' => true,
        'message' => 'Veritabanı bağlantısı başarılı'
    ]);
} catch (PDOException $e) {
    // Bağlantı hatası
    echo json_encode([
        'connected' => false,
        'message' => 'Veritabanı bağlantı hatası: ' . $e->getMessage(),
        'error_code' => $e->getCode()
    ]);
}
?> 