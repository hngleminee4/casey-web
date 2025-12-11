-- Önce phone_models tablosuna modelleri ekleyelim
INSERT INTO phone_models (model_name) VALUES 
('iPhone 15'),
('iPhone 13 Pro'),
('iPhone 16'),
('Samsung Galaxy S21 FE'),
('Samsung Galaxy S24 FE'),
('Samsung Galaxy S25 Ultra'),
('Samsung Galaxy Z Flip 6'),
('Samsung Galaxy Z Fold 6'),
('Redmi 13'),
('Redmi 13C'),
('Redmi 14C'),
('Redmi Note 13'),
('Redmi Note 14'),
('Redmi Note 14 Pro 5G'),
('Realme C61'),
('Realme C65'),
('Realme GT6'),
('Oppo A60'),
('Oppo Reno 11F'),
('Tecno Spark 20 Pro Plus'),
('Tecno Spark 30C'),
('Tecno Camon 20 Pro');

-- iPhone 15 kılıfları
INSERT INTO cases (phone_model_id, model, case_name, price, stock, description, image_path) VALUES
((SELECT id FROM phone_models WHERE model_name = 'iPhone 15'), 'iPhone 15', 'Mor Silikon Kılıf', 180.00, 50, 'iPhone 15 için özel tasarlanmış mor silikon kılıf', 'resimler/iphone15/morsilikonkilif.jpeg'),
((SELECT id FROM phone_models WHERE model_name = 'iPhone 15'), 'iPhone 15', 'Kelebekli Kılıf', 200.00, 45, 'iPhone 15 için özel tasarlanmış kelebekli kılıf', 'resimler/iphone15/kelebeklikilif.jpeg'),
((SELECT id FROM phone_models WHERE model_name = 'iPhone 15'), 'iPhone 15', 'Mavi Silikon Kılıf', 180.00, 40, 'iPhone 15 için özel tasarlanmış mavi silikon kılıf', 'resimler/iphone15/mavisilikonkilif.jpeg'),
((SELECT id FROM phone_models WHERE model_name = 'iPhone 15'), 'iPhone 15', 'MagSafe Kılıf', 250.00, 35, 'iPhone 15 için özel tasarlanmış MagSafe uyumlu kılıf', 'resimler/iphone15/magsafekilif.jpeg'),
((SELECT id FROM phone_models WHERE model_name = 'iPhone 15'), 'iPhone 15', 'Şeffaf Kılıf', 150.00, 30, 'iPhone 15 için özel tasarlanmış şeffaf kılıf', 'resimler/iphone15/seffafkilif.jpeg');

-- iPhone 13 Pro kılıfları
INSERT INTO cases (phone_model_id, model, case_name, price, stock, description, image_path) VALUES
((SELECT id FROM phone_models WHERE model_name = 'iPhone 13 Pro'), 'iPhone 13 Pro', 'Mor Silikon Kılıf', 170.00, 50, 'iPhone 13 Pro için özel tasarlanmış mor silikon kılıf', 'resimler/iphone13pro/morsilikonkilif.jpeg'),
((SELECT id FROM phone_models WHERE model_name = 'iPhone 13 Pro'), 'iPhone 13 Pro', 'Kelebekli Kılıf', 190.00, 45, 'iPhone 13 Pro için özel tasarlanmış kelebekli kılıf', 'resimler/iphone13pro/kelebeklikilif.jpeg'),
((SELECT id FROM phone_models WHERE model_name = 'iPhone 13 Pro'), 'iPhone 13 Pro', 'Mavi Silikon Kılıf', 170.00, 40, 'iPhone 13 Pro için özel tasarlanmış mavi silikon kılıf', 'resimler/iphone13pro/mavisilikonkilif.jpeg'),
((SELECT id FROM phone_models WHERE model_name = 'iPhone 13 Pro'), 'iPhone 13 Pro', 'MagSafe Kılıf', 240.00, 35, 'iPhone 13 Pro için özel tasarlanmış MagSafe uyumlu kılıf', 'resimler/iphone13pro/magsafekilif.jpeg'),
((SELECT id FROM phone_models WHERE model_name = 'iPhone 13 Pro'), 'iPhone 13 Pro', 'Şeffaf Kılıf', 140.00, 30, 'iPhone 13 Pro için özel tasarlanmış şeffaf kılıf', 'resimler/iphone13pro/seffafkilif.jpeg');

-- Samsung Galaxy S21 FE kılıfları
INSERT INTO cases (phone_model_id, model, case_name, price, stock, description, image_path) VALUES
((SELECT id FROM phone_models WHERE model_name = 'Samsung Galaxy S21 FE'), 'Samsung Galaxy S21 FE', 'Mor Silikon Kılıf', 160.00, 50, 'Samsung Galaxy S21 FE için özel tasarlanmış mor silikon kılıf', 'resimler/s21fe/morsilikonkilif.jpeg'),
((SELECT id FROM phone_models WHERE model_name = 'Samsung Galaxy S21 FE'), 'Samsung Galaxy S21 FE', 'Kelebekli Kılıf', 180.00, 45, 'Samsung Galaxy S21 FE için özel tasarlanmış kelebekli kılıf', 'resimler/s21fe/kelebeklikilif.jpeg'),
((SELECT id FROM phone_models WHERE model_name = 'Samsung Galaxy S21 FE'), 'Samsung Galaxy S21 FE', 'Mavi Silikon Kılıf', 160.00, 40, 'Samsung Galaxy S21 FE için özel tasarlanmış mavi silikon kılıf', 'resimler/s21fe/mavisilikonkilif.jpeg'),
((SELECT id FROM phone_models WHERE model_name = 'Samsung Galaxy S21 FE'), 'Samsung Galaxy S21 FE', 'MagSafe Kılıf', 230.00, 35, 'Samsung Galaxy S21 FE için özel tasarlanmış MagSafe uyumlu kılıf', 'resimler/s21fe/magsafekilif.jpeg'),
((SELECT id FROM phone_models WHERE model_name = 'Samsung Galaxy S21 FE'), 'Samsung Galaxy S21 FE', 'Şeffaf Kılıf', 130.00, 30, 'Samsung Galaxy S21 FE için özel tasarlanmış şeffaf kılıf', 'resimler/s21fe/seffafkilif.jpeg');

-- Diğer modeller için benzer şekilde devam edebilirsiniz
-- Her model için aynı kılıf tiplerini farklı fiyatlarla ekleyebilirsiniz 