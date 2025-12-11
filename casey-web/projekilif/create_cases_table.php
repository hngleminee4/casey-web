<?php
require_once 'config.php';

try {
    // SQL dosyasını oku
    $sql = file_get_contents('create_cases_table.sql');
    
    // SQL komutlarını çalıştır
    $result = $baglan->exec($sql);
    
    if ($result !== false) {
        echo "Cases tablosu başarıyla oluşturuldu!";
    } else {
        echo "Tablo zaten var veya bir hata oluştu.";
    }
} catch (PDOException $e) {
    echo "Hata: " . $e->getMessage();
}
?> 