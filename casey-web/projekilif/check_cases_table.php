<?php
require_once 'config.php';

try {
    // Tablo yapısını kontrol et
    $stmt = $baglan->query("SHOW COLUMNS FROM cases");
    echo "Tablo Yapısı:\n";
    while ($row = $stmt->fetch()) {
        print_r($row);
    }
    
    // Mevcut verileri kontrol et
    $stmt = $baglan->query("SELECT * FROM cases");
    echo "\nMevcut Veriler:\n";
    while ($row = $stmt->fetch()) {
        print_r($row);
    }
} catch (PDOException $e) {
    echo "Hata: " . $e->getMessage();
}
?> 