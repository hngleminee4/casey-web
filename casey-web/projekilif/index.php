<?php
// Veritabanı bağlantı bilgileri
$host = 'localhost';
$dbname = 'kiliflar';
$username = 'root';
$password = '';

try {
    // PDO ile veritabanı bağlantısı
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Önce mevcut kayıtları temizle
    $pdo->exec("TRUNCATE TABLE phone_models");

    // Resimler klasörünü tara
    $basePath = __DIR__ . DIRECTORY_SEPARATOR . 'resimler';
    
    if (!is_dir($basePath)) {
        throw new Exception("Resim klasörü bulunamadı: " . $basePath);
    }

    $folders = scandir($basePath);
    foreach ($folders as $folder) {
        if ($folder != '.' && $folder != '..' && is_dir($basePath . DIRECTORY_SEPARATOR . $folder)) {
            // Klasör adını model adı olarak kullan
            $modelName = $folder;
            
            // Klasördeki resimleri kontrol et
            $imageFiles = scandir($basePath . DIRECTORY_SEPARATOR . $folder);
            $hasImages = false;
            $firstImage = '';
            
            foreach ($imageFiles as $file) {
                if ($file != '.' && $file != '..' && is_file($basePath . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . $file)) {
                    $hasImages = true;
                    $firstImage = $file;
                    break;
                }
            }
            
            if (!$hasImages) {
                echo "Uyarı: $modelName klasöründe resim bulunamadı.\n";
                continue;
            }
            
            // Veritabanına ekle
            $stmt = $pdo->prepare("INSERT INTO phone_models (model_name, image_path) VALUES (:model_name, :image_path)");
            $stmt->execute([
                'model_name' => $modelName,
                'image_path' => 'resimler/' . $folder . '/' . $firstImage
            ]);
            
            echo "Model eklendi: $modelName\n";
        }
    }

    echo "Tüm modeller başarıyla eklendi.\n";
} catch (PDOException $e) {
    echo "Veritabanı Hatası: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "Hata: " . $e->getMessage() . "\n";
}
?> 