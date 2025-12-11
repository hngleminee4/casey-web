<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$username = 'root';
$dbname = 'kiliflar';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Veritabanlarını listele
    $stmt = $pdo->query("SHOW DATABASES");
    echo "Mevcut veritabanları:\n";
    while ($row = $stmt->fetch()) {
        print_r($row);
        echo "\n";
    }
} catch(PDOException $e) {
    echo "Bağlantı hatası: " . $e->getMessage();
}
?> 