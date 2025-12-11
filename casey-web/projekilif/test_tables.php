<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("config.php");

try {
    // Musteriler tablosunu kontrol et
    $stmt = $baglan->query("SHOW TABLES LIKE 'musteriler'");
    if ($stmt->rowCount() > 0) {
        echo "musteriler tablosu mevcut.\n";
        $stmt = $baglan->query("DESCRIBE musteriler");
        echo "musteriler tablosu yapısı:\n";
        while ($row = $stmt->fetch()) {
            print_r($row);
            echo "\n";
        }
    } else {
        echo "musteriler tablosu bulunamadı.\n";
    }

    // Users tablosunu kontrol et
    $stmt = $baglan->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "\nusers tablosu mevcut.\n";
        $stmt = $baglan->query("DESCRIBE users");
        echo "users tablosu yapısı:\n";
        while ($row = $stmt->fetch()) {
            print_r($row);
            echo "\n";
        }
    } else {
        echo "\nusers tablosu bulunamadı.\n";
    }

} catch (PDOException $e) {
    echo "Hata: " . $e->getMessage();
}
?> 