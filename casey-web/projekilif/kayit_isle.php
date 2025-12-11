<?php
// Veritabanı bağlantısı
$servername = "localhost";
$username = "root";  // XAMPP varsayılan kullanıcı adı
$password = "";      // XAMPP varsayılan şifre
$dbname = "kilifproje";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // POST verilerini al
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Şifreyi güvenli bir şekilde hashle
    $full_name = $_POST['full_name'];
    $created_at = date('Y-m-d H:i:s');
    $is_active = 1;

    // SQL sorgusu
    $sql = "INSERT INTO users (username, email, password, full_name, created_at, is_active) 
            VALUES (:username, :email, :password, :full_name, :created_at, :is_active)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    $stmt->bindParam(':full_name', $full_name);
    $stmt->bindParam(':created_at', $created_at);
    $stmt->bindParam(':is_active', $is_active);
    
    $stmt->execute();
    
    echo "Kayıt başarıyla tamamlandı!";
    header("Location: giris.html"); // Kayıt başarılı olduğunda giriş sayfasına yönlendir
    
} catch(PDOException $e) {
    echo "Hata: " . $e->getMessage();
}

$conn = null;
?> 