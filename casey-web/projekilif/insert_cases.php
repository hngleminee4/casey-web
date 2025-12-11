<?php
$host = 'localhost';
$dbname = 'kiliflar';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Örnek veri
    $cases = [
        [
            'model' => 'iPhone 15',
            'case_name' => 'Mavi Silikon Kılıf',
            'price' => 180.00,
            'stock' => 50,
            'description' => 'iPhone 15 için özel tasarlanmış mavi silikon kılıf',
            'image_path' => 'mavi_silikon.jpg'
        ],
        [
            'model' => 'iPhone 15',
            'case_name' => 'Siyah Silikon Kılıf',
            'price' => 180.00,
            'stock' => 45,
            'description' => 'iPhone 15 için özel tasarlanmış siyah silikon kılıf',
            'image_path' => 'siyah_silikon.jpg'
        ],
        [
            'model' => 'Samsung S23',
            'case_name' => 'Mavi Silikon Kılıf',
            'price' => 170.00,
            'stock' => 40,
            'description' => 'Samsung S23 için özel tasarlanmış mavi silikon kılıf',
            'image_path' => 'mavi_silikon.jpg'
        ],
        [
            'model' => 'Samsung S23',
            'case_name' => 'Siyah Silikon Kılıf',
            'price' => 170.00,
            'stock' => 35,
            'description' => 'Samsung S23 için özel tasarlanmış siyah silikon kılıf',
            'image_path' => 'siyah_silikon.jpg'
        ]
    ];

    // Her bir kılıf için
    foreach ($cases as $case) {
        // Önce telefon modelini bul veya oluştur
        $stmt = $pdo->prepare("SELECT id FROM phone_models WHERE model_name = ?");
        $stmt->execute([$case['model']]);
        $model = $stmt->fetch();

        if (!$model) {
            // Model yoksa oluştur
            $stmt = $pdo->prepare("INSERT INTO phone_models (model_name) VALUES (?)");
            $stmt->execute([$case['model']]);
            $modelId = $pdo->lastInsertId();
        } else {
            $modelId = $model['id'];
        }

        // Kılıfı ekle
        $stmt = $pdo->prepare("INSERT INTO cases (phone_model_id, model, case_name, price, stock, description, image_path) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $modelId,
            $case['model'],
            $case['case_name'],
            $case['price'],
            $case['stock'],
            $case['description'],
            $case['image_path']
        ]);
    }

    echo "Veriler başarıyla eklendi!";

} catch (PDOException $e) {
    echo "Hata: " . $e->getMessage();
}
?> 