<?php
require_once 'config.php';

// Resimler klasörünün yolu
$images_dir = 'resimler/';

// Veritabanı bağlantısı
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Önce veritabanındaki mevcut resim yollarını al
    $stmt = $conn->query("SELECT image_path FROM cases");
    $existing_images = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Resimler klasöründeki tüm dosyaları tara
    $files = scandir($images_dir);
    $new_images_added = 0;
    
    foreach ($files as $file) {
        // Sadece resim dosyalarını işle
        if ($file != "." && $file != ".." && in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif'])) {
            $image_path = $images_dir . $file;
            
            // Eğer bu resim zaten veritabanında varsa, atla
            if (in_array($image_path, $existing_images)) {
                continue;
            }
            
            // Dosya adından model adını ve kılıf adını çıkar
            $filename = pathinfo($file, PATHINFO_FILENAME);
            $parts = explode('_', $filename);
            
            // Model adını oluştur (ilk iki parça)
            $model_name = $parts[0] . '_' . $parts[1];
            
            // Kılıf adını oluştur (geri kalan parçalar)
            $case_name = implode('_', array_slice($parts, 2));
            
            // Yeni kayıt ekle
            $stmt = $conn->prepare("INSERT INTO cases (model_name, case_name, image_path, price, description) 
                                  VALUES (?, ?, ?, ?, ?)");
            
            // Varsayılan değerler
            $price = 199.99; // Varsayılan fiyat
            $description = "Yeni eklenen " . $model_name . " için " . $case_name . " kılıf";
            
            $stmt->execute([$model_name, $case_name, $image_path, $price, $description]);
            echo "Yeni resim eklendi: " . $file . "<br>";
            $new_images_added++;
        }
    }
    
    if ($new_images_added > 0) {
        echo "<br>Toplam " . $new_images_added . " yeni resim eklendi.";
    } else {
        echo "<br>Eklemek için yeni resim bulunamadı.";
    }
    
} catch(PDOException $e) {
    echo "Hata: " . $e->getMessage();
}

$conn = null;
?> 