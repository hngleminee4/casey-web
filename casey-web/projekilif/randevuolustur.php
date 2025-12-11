<?php
include("config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['Email'], $_POST['id'], $_POST['Name'], $_POST['islem'], $_POST['tarih'], $_POST['saat'])) {
        $email = $_POST['Email'];
        $id = $_POST['id'];
        $islem = $_POST['islem'];
        $name = $_POST['Name'];
        $tarih = $_POST['tarih'];
        $saat = $_POST['saat'];

        try {
            $ekle = $baglan->prepare("INSERT INTO siparisler (Email, id, islem, Name, tarih, saat) VALUES (:email, :id, :islem, :name, :tarih, :saat)");
            $isAdded = $ekle->execute([
                'email' => $email,
                'id' => $id,
                'islem' => $islem,
                'name' => $name,
                'tarih' => $tarih,
                'saat' => $saat,
            ]);

            if ($isAdded) {
                echo "<script>window.location='siparisler.php';</script>";
            } else {
                echo "<script>alert('Sipariş oluşturulamadı.');</script>";
            }
        } catch (PDOException $e) {
            echo "Hata: " . $e->getMessage();
        }
    } else {
        echo "<script>alert('Lütfen gerekli bilgileri sağlayın.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" />
    <title>Sipariş Oluştur</title>
    <link rel="stylesheet" type="text/css" href="kilif.css">
    <style>
        html, body {
            overflow: hidden;
            height: 100%;
            margin: 0;
        }

        .siparis-form-container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            height: 100%;
            background: url('arkaplan.jpg') no-repeat center center fixed;
            background-size: cover;
            padding-top: 50px;
        }

        .siparis-form {
            background-color: rgba(255, 255, 255, 0.85);
            border-radius: 8px;
            padding: 20px 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }

        .siparis-form h2 {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
        }

        .siparis-form label {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            display: block;
            margin-bottom: 8px;
        }

        .siparis-form input[type="date"],
        .siparis-form input[type="time"],
        .siparis-form button {
            width: 100%;
            padding: 10px 15px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            color: #333;
        }

        .siparis-form input[type="date"]:focus,
        .siparis-form input[type="time"]:focus {
            outline: none;
            border-color: #8b7765;
        }

        .siparis-form button {
            background-color: #8b7765;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s ease;
        }

        .siparis-form button:hover {
            background-color: #6f5e4e;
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
            <a href="login.php">
                <button class="login">
                    <i class="fa-solid fa-right-to-bracket"></i>
                </button>
            </a>
        </div>
    </header>
    <div class="siparis-form-container">
        <form method="POST" action="" class="siparis-form">
            <?php
            $islem = htmlspecialchars($_GET['islem'] ?? 'Belirtilmedi');
            echo "<h2>{$islem} İçin Sipariş Oluştur</h2>";
            ?>
            
            <label for="tarih">Tarih:</label>
            <input type="date" id="tarih" name="tarih" required>
            
            <label for="saat">Saat:</label>
            <input type="time" id="saat" name="saat" required>

            <input type="hidden" name="Email" value="<?php echo htmlspecialchars($_GET['Email'] ?? ''); ?>">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($_GET['id'] ?? ''); ?>">
            <input type="hidden" name="Name" value="<?php echo htmlspecialchars($_GET['Name'] ?? ''); ?>">
            <input type="hidden" name="islem" value="<?php echo htmlspecialchars($islem); ?>">

            <button type="submit">Siparişi Onayla</button>
        </form>
    </div>
</body>
</html>

