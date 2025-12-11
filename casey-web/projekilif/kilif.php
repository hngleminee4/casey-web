<?php 
session_start();

// Session değişkenlerini kontrol et
$isLoggedIn = isset($_SESSION['id']) && isset($_SESSION['Name']) && isset($_SESSION['Email']);

if ($isLoggedIn) {
    $email = $_SESSION['Email'];
    $id = $_SESSION['id'];
    $name = $_SESSION['Name'];
} 

// Çıkış işlemi
if (isset($_GET['logout'])) {
    // Tüm session değişkenlerini temizle
    $_SESSION = array();
    
    // Session çerezini sil
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time()-3600, '/');
    }
    
    // Session'ı sonlandır
    session_destroy();
    
    // Ana sayfaya yönlendir
    header("Location: kilif.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="tr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" />

    <style>
.buttons a {
    text-decoration: none;
}

.buttons .logout, .buttons .login {
    background-color: #5c4738;
    color: white;
    border: 4px solid #4a382c; 
    border-radius: 20px;
    padding: 6px 14px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease, border-color 0.3s ease;
    box-shadow: 0 3px 5px rgba(0, 0, 0, 0.1); 
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.buttons .logout:hover, .buttons .login:hover {
    background-color: #4a382c;
    border-color: #3b2d22;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
}

.buttons .logout:active, .buttons .login:active {
    background-color: #3b2d22;
    border-color: #2e2219;
    transform: translateY(0);
    box-shadow: 0 2px 3px rgba(0, 0, 0, 0.1); 
}

.buttons .login i, .buttons .logout i {
    font-size: 14px; 
    margin-right: 5px; 
}

.buttons a + a {
    margin-left: 8px; 
}

.user-info {
    color: #5c4738;
    margin-right: 10px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
}

.user-info i {
    margin-right: 5px;
}
</style>

  </head>
  <body>
    <header class="header">
        <a href="#" class="logo">
            <img src="logo.jpg" alt="guzellik logo">
        </a>
        <nav class="navbar">
            <a href="#" class="active">Ana Sayfa</a>
            <a href="#islemler">İşlemlerimiz</a>
            <a href="randevular.php">Randevu İşlemleri</a>
            <a href="#hakkimizda">Hakkımızda</a>
            <a href="#iletisim">İletişim</a>
        </nav>
        <div class="buttons">
    <?php if ($isLoggedIn): ?>
        <span class="user-info">
            <i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['Name']); ?>
        </span>
        <a href="?logout=true">
            <button class="logout">
                <i class="fa-solid fa-right-from-bracket"></i> Çıkış Yap
            </button>
        </a>
    <?php else: ?>
        <a href="login.php">
            <button class="login">
                <i class="fa-solid fa-right-to-bracket"></i> Giriş Yap
            </button>
        </a>
    <?php endif; ?>
</div>
    </header>

    <br>
    <br>
    </section>
  </body>
</html>

<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include("config.php");

// PDO bağlantısını test et
try {
    $baglan->query("SELECT 1");
    echo "Veritabanı bağlantısı başarılı.";
} catch (PDOException $e) {
    die("Veritabanı bağlantısı başarısız: " . $e->getMessage());
}
?>

