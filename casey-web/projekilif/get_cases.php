<?php
ob_start(); // buffer başlat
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

    // Model adını al ve temizle
    $model = isset($_GET['model_name']) ? $_GET['model_name'] : '';
    error_log("Gelen model adı: " . $model);

    // Model adını temizle (sadece alfanumerik karakterler ve boşluk)
    $cleanModel = preg_replace('/[^a-zA-Z0-9\s]/', '', $model);
    $cleanModel = strtolower(trim($cleanModel));
    error_log("Temizlenmiş model adı: " . $cleanModel);

    // Cases tablosundan model eşleşmesine göre kılıfları getir
    $stmt = $pdo->prepare("SELECT * FROM cases WHERE LOWER(model) = :model");
    $stmt->execute(['model' => $cleanModel]);
    $cases = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($cases)) {
        error_log("Model için kılıf bulunamadı: " . $cleanModel);
        echo json_encode([
            'success' => false,
            'message' => 'Bu model için kılıf bulunamadı.',
            'model_matched' => $cleanModel
        ]);
        exit;
    }

    // Çıktıdan önce buffer'ı temizle
    ob_end_clean();

    // Her kılıf için image_path'i düzenle ve 'name' alanını ekle
    foreach ($cases as &$case) {
        // Eğer image_path zaten tam yol içeriyorsa değiştirme
        if (strpos($case['image_path'], 'resimler/') !== 0) {
            $case['image_path'] = 'resimler/' . strtolower(str_replace(' ', '', $case['model'])) . '/' . $case['image_path'];
        }
        // 'name' alanını 'case_name' ile eşle
        $case['name'] = $case['case_name'];
    }

    echo json_encode([
        'success' => true,
        'cases' => $cases,
        'model_matched' => $cleanModel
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
