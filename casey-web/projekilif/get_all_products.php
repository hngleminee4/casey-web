<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$dbname = 'kiliflar';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Tüm kılıfları getir
    $stmt = $pdo->query("SELECT * FROM cases ORDER BY model, case_name");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($products)) {
        echo json_encode([
            'success' => false,
            'message' => 'Hiç ürün bulunamadı.'
        ]);
        exit;
    }

    // Her ürün için image_path'i düzenle
    foreach ($products as &$product) {
        if (strpos($product['image_path'], 'resimler/') !== 0) {
            $product['image_path'] = 'resimler/' . strtolower(str_replace(' ', '', $product['model'])) . '/' . $product['image_path'];
        }
    }

    echo json_encode([
        'success' => true,
        'products' => $products
    ]);

} catch (PDOException $e) {
    error_log("Veritabanı hatası: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Veritabanı hatası: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("Genel hata: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Bir hata oluştu: ' . $e->getMessage()
    ]);
}
?> 