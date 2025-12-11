<?php
session_start();
include("config.php");

if(isset($_POST['email'], $_POST['password'])){
	$email = filter_var(clean($_POST['email']), FILTER_VALIDATE_EMAIL);
	$password = $_POST['password'];

	if (!$email) {
		header("Location: login.php?error=Gecersiz e-posta adresi.");
		exit;
	}

	try {
		$sqlQuery = $baglan->prepare("SELECT id, Name, Email, Password FROM musteriler WHERE Email=:m AND IsActive = 1");
		$sqlQuery->execute(['m'=>$email]);
		$user = $sqlQuery->fetch();

		if ($user && password_verify($password, $user['Password'])) {
			$_SESSION['id'] = $user['id'];
			$_SESSION['Name'] = $user['Name'];
			$_SESSION['Email'] = $user['Email'];
			$_SESSION['isLoggedIn'] = true;
			
			// Oturum güvenliği
			session_regenerate_id(true);
			
			header("Location: kilif.php");
			exit;
		} else {
			header("Location: login.php?error=Giris bilgileri hatali veya hesap aktif degil.");
			exit;
		}
	} catch(PDOException $e) {
		error_log("Giriş hatası: " . $e->getMessage());
		header("Location: login.php?error=Sistem hatasi olustu, lutfen daha sonra tekrar deneyiniz.");
		exit;
	}
} else {
	header("Location: login.php?error=Lutfen tum alanlari doldurun.");
	exit;
}
?>