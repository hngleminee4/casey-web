<?php
session_start();
header('Content-Type: application/json');

// Tüm oturum verilerini temizle
session_unset();
session_destroy();

echo json_encode([
    'success' => true,
    'message' => 'Çıkış yapıldı'
]);
?>