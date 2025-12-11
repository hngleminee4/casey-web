-- Önce mevcut tabloyu yedekleyelim
CREATE TABLE cases_backup AS SELECT * FROM cases;

-- Mevcut tabloyu silelim
DROP TABLE IF EXISTS cases;

-- Yeni tablo yapısını oluşturalım
CREATE TABLE `cases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `phone_model_id` int(11) NOT NULL,
  `model` varchar(100) NOT NULL,
  `case_name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `phone_model_id` (`phone_model_id`),
  CONSTRAINT `cases_ibfk_1` FOREIGN KEY (`phone_model_id`) REFERENCES `phone_models` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; 