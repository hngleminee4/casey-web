<?php
session_start();
require_once 'db_connection.php';

// Kullanıcı giriş yapmamışsa hata döndür
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Oturum açmanız gerekiyor']);
    exit;
}

try {
    // Kullanıcının siparişlerini getir
    $stmt = $conn->prepare("
        SELECT s.*, GROUP_CONCAT(
            JSON_OBJECT(
                'id', u.id,
                'ad', u.ad,
                'fiyat', u.fiyat,
                'resim', u.resim,
                'adet', su.adet
            )
        ) as urunler
        FROM siparisler s
        JOIN siparis_urunler su ON s.id = su.siparis_id
        JOIN urunler u ON su.urun_id = u.id
        WHERE s.kullanici_id = ?
        GROUP BY s.id
        ORDER BY s.tarih DESC
    ");
    
    $stmt->execute([$_SESSION['user_id']]);
    $siparisler = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Her sipariş için ürünleri JSON'dan çöz
    foreach ($siparisler as &$siparis) {
        $siparis['urunler'] = json_decode('[' . $siparis['urunler'] . ']', true);
    }

    echo json_encode($siparisler);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Veritabanı hatası']);
}
?> 