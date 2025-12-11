-- Veritabanını oluştur
CREATE DATABASE IF NOT EXISTS kiliflar;
USE kiliflar;

-- Tabloyu oluştur
CREATE TABLE IF NOT EXISTS phone_models (
    id INT AUTO_INCREMENT PRIMARY KEY,
    model_name VARCHAR(100) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- iPhone 15 modellerini ekle
INSERT INTO phone_models (model_name, image_path) VALUES
('iPhone 15', 'resimler/iphone15'),
('iPhone 15 Pro', 'resimler/iphone15'),
('iPhone 15 Pro Max', 'resimler/iphone15');

-- iPhone 13 Pro modellerini ekle
INSERT INTO phone_models (model_name, image_path) VALUES
('iPhone 13 Pro', 'resimler/iphone13pro'),
('iPhone 13 Pro Max', 'resimler/iphone13pro');

-- Tüm kayıtları göster
SELECT * FROM phone_models; 