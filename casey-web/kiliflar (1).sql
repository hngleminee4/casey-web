-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 14 May 2025, 20:26:49
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `kiliflar`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cases`
--

CREATE TABLE `cases` (
  `id` int(11) NOT NULL,
  `phone_model_id` int(11) NOT NULL,
  `model` varchar(100) NOT NULL,
  `case_name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `cases`
--

INSERT INTO `cases` (`id`, `phone_model_id`, `model`, `case_name`, `price`, `stock`, `description`, `image_path`, `created_at`) VALUES
(16, 95, 'iPhone 15', 'Mor Silikon Kılıf', 180.00, 50, 'iPhone 15 için özel tasarlanmış mor silikon kılıf', 'resimler/iphone15/morsilikonkilif.jpeg', '2025-05-14 20:29:19'),
(17, 95, 'iPhone 15', 'Kelebekli Kılıf', 200.00, 45, 'iPhone 15 için özel tasarlanmış kelebekli kılıf', 'resimler/iphone15/kelebeklikilif.jpeg', '2025-05-14 20:29:19'),
(18, 95, 'iPhone 15', 'Mavi Silikon Kılıf', 180.00, 40, 'iPhone 15 için özel tasarlanmış mavi silikon kılıf', 'resimler/iphone15/mavisilikonkilif.jpeg', '2025-05-14 20:29:19'),
(19, 95, 'iPhone 15', 'MagSafe Kılıf', 250.00, 35, 'iPhone 15 için özel tasarlanmış MagSafe uyumlu kılıf', 'resimler/iphone15/magsafekilif.jpeg', '2025-05-14 20:29:19'),
(20, 95, 'iPhone 15', 'Şeffaf Kılıf', 150.00, 30, 'iPhone 15 için özel tasarlanmış şeffaf kılıf', 'resimler/iphone15/seffafkilif.jpeg', '2025-05-14 20:29:19'),
(21, 96, 'iPhone 13 Pro', 'Turuncu Silikon Kılıf', 170.00, 50, 'iPhone 13 Pro için özel tasarlanmış turuncu silikon kılıf', 'resimler/iphone13pro/turuncukilif.jpeg', '2025-05-14 20:29:19'),
(22, 96, 'iPhone 13 Pro', 'Kelebekli Kılıf', 190.00, 45, 'iPhone 13 Pro için özel tasarlanmış kelebekli kılıf', 'resimler/iphone13pro/kelebeklikilif.jpeg', '2025-05-14 20:29:19'),
(23, 96, 'iPhone 13 Pro', 'Mavi Silikon Kılıf', 170.00, 40, 'iPhone 13 Pro için özel tasarlanmış mavi silikon kılıf', 'resimler/iphone13pro/mavisilikonkilif.jpeg', '2025-05-14 20:29:19'),
(24, 96, 'iPhone 13 Pro', 'MagSafe Kılıf', 240.00, 35, 'iPhone 13 Pro için özel tasarlanmış MagSafe uyumlu kılıf', 'resimler/iphone13pro/magsafekilif.jpeg', '2025-05-14 20:29:19'),
(25, 96, 'iPhone 13 Pro', 'Şeffaf Kılıf', 140.00, 30, 'iPhone 13 Pro için özel tasarlanmış şeffaf kılıf', 'resimler/iphone13pro/seffafkilif.jpeg', '2025-05-14 20:29:19'),
(26, 98, 'Samsung Galaxy S21 FE', 'Mor Silikon Kılıf', 160.00, 50, 'Samsung Galaxy S21 FE için özel tasarlanmış mor silikon kılıf', 'resimler/s21fe/morsilikonkilif.jpeg', '2025-05-14 20:29:19'),
(27, 98, 'Samsung Galaxy S21 FE', 'Kelebekli Kılıf', 180.00, 45, 'Samsung Galaxy S21 FE için özel tasarlanmış kelebekli kılıf', 'resimler/s21fe/kelebeklikilif.jpeg', '2025-05-14 20:29:19'),
(28, 98, 'Samsung Galaxy S21 FE', 'Mavi Silikon Kılıf', 160.00, 40, 'Samsung Galaxy S21 FE için özel tasarlanmış mavi silikon kılıf', 'resimler/s21fe/mavisilikonkilif.jpeg', '2025-05-14 20:29:19'),
(29, 98, 'Samsung Galaxy S21 FE', 'MagSafe Kılıf', 230.00, 35, 'Samsung Galaxy S21 FE için özel tasarlanmış MagSafe uyumlu kılıf', 'resimler/s21fe/magsafekilif.jpeg', '2025-05-14 20:29:19'),
(30, 98, 'Samsung Galaxy S21 FE', 'Şeffaf Kılıf', 130.00, 30, 'Samsung Galaxy S21 FE için özel tasarlanmış şeffaf kılıf', 'resimler/s21fe/seffafkilif.jpeg', '2025-05-14 20:29:19');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cases_backup`
--

CREATE TABLE `cases_backup` (
  `id` int(11) NOT NULL DEFAULT 0,
  `phone_model_id` int(11) NOT NULL,
  `case_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`, `is_read`) VALUES
(1, 'Emine Hangül', 'emos@gmail.com', 'AAA', 'sdfasfa', '2025-05-14 18:25:46', 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `case_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved','shipped','completed','cancelled') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `case_id`, `quantity`, `total_price`, `order_date`, `status`) VALUES
(1, 1, 1, 2, 599.98, '2025-05-05 22:02:58', 'approved'),
(2, 2, 3, 1, 249.99, '2025-05-05 22:02:58', 'pending'),
(3, 1, 4, 1, 199.99, '2025-05-05 22:02:58', 'shipped');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `phone_models`
--

CREATE TABLE `phone_models` (
  `id` int(11) NOT NULL,
  `model_name` varchar(100) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `phone_models`
--

INSERT INTO `phone_models` (`id`, `model_name`, `image_path`, `created_at`) VALUES
(95, 'iPhone 15', NULL, '2025-05-14 20:29:19'),
(96, 'iPhone 13 Pro', NULL, '2025-05-14 20:29:19'),
(97, 'iPhone 16', NULL, '2025-05-14 20:29:19'),
(98, 'Samsung Galaxy S21 FE', NULL, '2025-05-14 20:29:19'),
(99, 'Samsung Galaxy S24 FE', NULL, '2025-05-14 20:29:19'),
(100, 'Samsung Galaxy S25 Ultra', NULL, '2025-05-14 20:29:19'),
(101, 'Samsung Galaxy Z Flip 6', NULL, '2025-05-14 20:29:19'),
(102, 'Samsung Galaxy Z Fold 6', NULL, '2025-05-14 20:29:19'),
(103, 'Redmi 13', NULL, '2025-05-14 20:29:19'),
(104, 'Redmi 13C', NULL, '2025-05-14 20:29:19'),
(105, 'Redmi 14C', NULL, '2025-05-14 20:29:19'),
(106, 'Redmi Note 13', NULL, '2025-05-14 20:29:19'),
(107, 'Redmi Note 14', NULL, '2025-05-14 20:29:19'),
(108, 'Redmi Note 14 Pro 5G', NULL, '2025-05-14 20:29:19'),
(109, 'Realme C61', NULL, '2025-05-14 20:29:19'),
(110, 'Realme C65', NULL, '2025-05-14 20:29:19'),
(111, 'Realme GT6', NULL, '2025-05-14 20:29:19'),
(112, 'Oppo A60', NULL, '2025-05-14 20:29:19'),
(113, 'Oppo Reno 11F', NULL, '2025-05-14 20:29:19'),
(114, 'Tecno Spark 20 Pro Plus', NULL, '2025-05-14 20:29:19'),
(115, 'Tecno Spark 30C', NULL, '2025-05-14 20:29:19'),
(116, 'Tecno Camon 20 Pro', NULL, '2025-05-14 20:29:19');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL,
  `last_login` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `created_at`, `last_login`, `is_active`) VALUES
(1, 'emos', 'emos@gmail.com', '$2y$10$R4.oicsxMq2vCDtzJwgeWeWbFKpUzrA6Y08WSYzFJ9e9P4GjnRgE6', 'emos', '2025-05-14 20:56:04', '2025-05-14 21:22:02', 1);

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `cases`
--
ALTER TABLE `cases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `phone_model_id` (`phone_model_id`);

--
-- Tablo için indeksler `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_case` (`case_id`);

--
-- Tablo için indeksler `phone_models`
--
ALTER TABLE `phone_models`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `cases`
--
ALTER TABLE `cases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Tablo için AUTO_INCREMENT değeri `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `phone_models`
--
ALTER TABLE `phone_models`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `cases`
--
ALTER TABLE `cases`
  ADD CONSTRAINT `cases_ibfk_1` FOREIGN KEY (`phone_model_id`) REFERENCES `phone_models` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`case_id`) REFERENCES `cases` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
