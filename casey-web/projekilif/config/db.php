<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kiliflar";

// Veritabanı bağlantısını oluştur
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantıyı kontrol et
if ($conn->connect_error) {
    die("Veritabanı bağlantı hatası: " . $conn->connect_error);
}

// Türkçe karakter desteği için
$conn->set_charset("utf8mb4");
?> 