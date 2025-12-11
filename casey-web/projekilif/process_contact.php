<?php
header('Content-Type: application/json');

// Hata raporlamayı aç
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Veritabanı bağlantı bilgileri
$host = 'localhost';
$dbname = 'kiliflar';
$username = 'root';
$password = '';

try {
    // PDO bağlantı seçenekleri
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    // PDO ile veritabanı bağlantısı
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, $options);

    // POST verilerini al
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';

    // Validasyon
    $errors = [];
    if (empty($name)) $errors[] = 'İsim alanı boş bırakılamaz';
    if (empty($email)) $errors[] = 'E-posta alanı boş bırakılamaz';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Geçerli bir e-posta adresi giriniz';
    if (empty($subject)) $errors[] = 'Konu alanı boş bırakılamaz';
    if (empty($message)) $errors[] = 'Mesaj alanı boş bırakılamaz';

    if (!empty($errors)) {
        echo json_encode([
            'success' => false,
            'message' => 'Lütfen tüm alanları doğru şekilde doldurun',
            'errors' => $errors
        ]);
        exit;
    }

    // SQL sorgusu
    $sql = "INSERT INTO contact_messages (name, email, phone, subject, message) 
            VALUES (:name, :email, :phone, :subject, :message)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone,
        ':subject' => $subject,
        ':message' => $message
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Mesajınız başarıyla gönderildi. En kısa sürede size dönüş yapacağız.'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Mesajınız gönderilirken bir hata oluştu',
        'error' => $e->getMessage()
    ]);
}
?> 