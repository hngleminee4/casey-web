<?php
session_start();
header('Content-Type: application/json');

require_once 'config/db.php';

// POST verilerini al
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Boş alan kontrolü
if (empty($email) || empty($password)) {
    echo json_encode([
        'success' => false,
        'message' => 'Lütfen tüm alanları doldurun.'
    ]);
    exit;
}

try {
    // E-posta ile kullanıcıyı bul
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'E-posta veya şifre hatalı.'
        ]);
        exit;
    }

    $user = $result->fetch_assoc();

    // Şifre kontrolü
    if (!password_verify($password, $user['password'])) {
        echo json_encode([
            'success' => false,
            'message' => 'E-posta veya şifre hatalı.'
        ]);
        exit;
    }

    // Son giriş zamanını güncelle
    $updateStmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $updateStmt->bind_param("i", $user['id']);
    $updateStmt->execute();

    // Oturum bilgilerini kaydet
    $_SESSION['logged_in'] = true;
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['full_name'] = $user['full_name'];

    echo json_encode([
        'success' => true,
        'message' => 'Giriş başarılı! Yönlendiriliyorsunuz...'
    ]);

} catch (Exception $e) {
    error_log("Giriş hatası: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Bir hata oluştu. Lütfen daha sonra tekrar deneyin.'
    ]);
}

$conn->close();
?>