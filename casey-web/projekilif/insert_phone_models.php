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

    // Resimler klasörünü tara
    $basePath = 'resimler';
    $models = [];

    if (is_dir($basePath)) {
        $folders = scandir($basePath);
        foreach ($folders as $folder) {
            if ($folder != '.' && $folder != '..' && is_dir($basePath . '/' . $folder)) {
                // Klasör adını model adı olarak kullan
                $modelName = $folder;
                $imagePath = $basePath . '/' . $folder;
                
                // Veritabanına ekle
                $stmt = $pdo->prepare("INSERT INTO phone_models (model_name, image_path) VALUES (:model_name, :image_path)");
                $stmt->execute([
                    'model_name' => $modelName,
                    'image_path' => $imagePath
                ]);
                
                echo "Model eklendi: $modelName\n";
            }
        }
    }

    echo "Tüm modeller başarıyla eklendi.\n";
} catch (PDOException $e) {
    echo "Hata: " . $e->getMessage() . "\n";
}
?> 