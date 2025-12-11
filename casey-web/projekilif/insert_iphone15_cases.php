<?php
require_once 'config.php';

try {
    // SQL dosyasını oku
    $sql = file_get_contents('insert_iphone15_cases.sql');
    
    // SQL komutlarını çalıştır
    $result = $baglan->exec($sql);
    
    if ($result !== false) {
        echo "iPhone 15 kılıfları başarıyla eklendi!";
    } else {
        echo "Bir hata oluştu.";
    }
} catch (PDOException $e) {
    echo "Hata: " . $e->getMessage();
}
?> 