<?php 
session_start(); 
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: kilif.php");
    exit;
  }
include("config.php"); 
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" />
	<style>
		#siparisler1{
		  font-family: Arial, Helvetica, sans-serif;
		  border-collapse: collapse;
		  width: 40%;
          text-align: center;
		}

		#siparisler td,#siparisler th {
		  border: 1px solid #ddd;
		  padding: 8px;
		  text-align: center;
		}

		#siparisler tr:nth-child(even){
            background-color: #f2f2f2;
        }

		#siparisler tr:hover {
            background-color: #ddd;
        }

		#siparisler th {
		  padding-top: 12px;
		  padding-bottom: 12px;
		  text-align: center;
		  background-color: #8b7765;
		  color: white;
		}
		.table-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 60vh;
        }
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

.buttons .login i {
    font-size: 14px;
    margin-right: 5px;
}

.buttons a + a {
    margin-left: 8px;
}
	</style>
</head>

<body>
    <!-- Header -->
    <header class="header">
        <a href="#" class="logo">
            <img src="logo.jpg" alt="guzellik logo">
        </a>
        <nav class="navbar">
            <a href="kilif.php">Ana Sayfa</a>
            <a href="kilif.php#islemler">İşlemlerimiz</a>
            <a href="siparisler.php" class="active">Sipariş İşlemleri</a>
            <a href="kilif.php#hakkimizda">Hakkımızda</a>
            <a href="kilif.php#iletisim">İletişim</a>
        </nav>
        <div class="buttons">
    <?php if (isset($_SESSION['id'])): ?>
        <a href="?logout=true">
            <button class="logout">Çıkış Yap</button>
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

    <!-- Sipariş Listesi -->
    <section id="siparisler" class="siparisler">
    <div class="content">
        <div class="box-container">
            <div class="table-wrapper">
                <table id="siparisler" class="tablo">
                    <thead>
                        <tr>
                            <th>Kullanıcı Id</th>
                            <th>Kullanıcı Email</th>
                            <th>Kullanıcı İsim</th>
                            <th>İşlem</th>
                            <th>Tarih</th>
                            <th>Saat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include("veribaglantisiparisler.php");
                        
                        if (isset($_SESSION['id'])) {
                            $userId = $_SESSION['id'];
                            $select = "SELECT * FROM siparisler WHERE id = ?";
                            $stmt = $baglan->prepare($select);
                            $stmt->bind_param("i", $userId);
                            $stmt->execute();
                            $sonuc = $stmt->get_result();
                        
                            if ($sonuc->num_rows > 0) {
                                while ($cek = $sonuc->fetch_assoc()) {
                                    echo "
                                        <tr>
                                            <td>".$cek['id']."</td>
                                            <td>".$cek['Email']."</td>
                                            <td>".$cek['Name']."</td>
                                            <td>".$cek['islem']."</td>
                                            <td>".$cek['tarih']."</td>
                                            <td>".$cek['saat']."</td>
                                        </tr>
                                    ";
                                }
                            } else {
                                echo "<tr><td colspan='6'>Kayıtlı sipariş bulunamadı.</td></tr>";
                            }
                        
                            $stmt->close();
                        } else {
                            echo "<tr><td colspan='6'>Kullanıcı oturumu bulunamadı.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<br>
<br>
    <footer class="footer" align="center">
        <p>&copy; 2025 Casey. Tüm hakları saklıdır.</p>
    </footer>
</body>
</html>
