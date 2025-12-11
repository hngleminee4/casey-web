<?php
require_once 'config.php';

try {
    // Önce phone_models tablosuna yeni modelleri ekleyelim
    $models = [
        'iphone16' => 'resimler/iphone16/seffafkilif.jpeg',
        'galaxys25ultra' => 'resimler/galaxys25ultra/seffafkilif.jpeg',
        'galaxys24fe' => 'resimler/galaxys24fe/seffafkilif.jpeg',
        'galaxyzfold6' => 'resimler/galaxyzfold6/seffafkilif.jpeg',
        'galaxyzflip6' => 'resimler/galaxyzflip6/seffafkilif.jpeg',
        'redminote14' => 'resimler/redminote14/seffafkilif.jpeg',
        'redminote14pro5G' => 'resimler/redminote14pro5G/seffafkilif.jpeg',
        'redminote13' => 'resimler/redminote13/seffafkilif.jpeg',
        'redmi14c' => 'resimler/redmi14c/seffafkilif.jpeg',
        'redmi13c' => 'resimler/redmi13c/seffafkilif.jpeg',
        'tecnospark30c' => 'resimler/tecnospark30c/seffafkilif.jpeg',
        'tecnocamon20pro' => 'resimler/tecnocamon20pro/seffafkilif.jpeg',
        'tecnospark20proplus' => 'resimler/tecnospark20proplus/seffafkilif.jpeg',
        'realmeGT6' => 'resimler/realmeGT6/seffafkilif.jpeg',
        'realmeC65' => 'resimler/realmeC65/seffafkilif.jpeg',
        'realmeC61' => 'resimler/realmeC61/seffafkilif.jpeg',
        'opporeno11f' => 'resimler/opporeno11f/seffafkilif.jpeg',
        'oppoA60' => 'resimler/oppoA60/seffafkilif.jpeg'
    ];

    foreach ($models as $model_name => $image_path) {
        $stmt = $baglan->prepare("INSERT INTO phone_models (model_name, image_path) VALUES (?, ?)");
        $stmt->execute([$model_name, $image_path]);
        echo "Model eklendi: $model_name<br>";
    }

    // Tüm modeller için kılıfları ekleyelim
    $cases = [
        'iphone16' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/iphone16/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/iphone16/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/iphone16/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/iphone16/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/iphone16/lacivertsilikon.jpeg']
        ],
        'galaxys25ultra' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/galaxys25ultra/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/galaxys25ultra/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/galaxys25ultra/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/galaxys25ultra/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/galaxys25ultra/lacivertsilikon.jpeg']
        ],
        'galaxys24fe' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/galaxys24fe/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/galaxys24fe/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/galaxys24fe/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/galaxys24fe/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/galaxys24fe/lacivertsilikon.jpeg']
        ],
        'galaxyzfold6' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/galaxyzfold6/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/galaxyzfold6/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/galaxyzfold6/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/galaxyzfold6/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/galaxyzfold6/lacivertsilikon.jpeg']
        ],
        'galaxyzflip6' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/galaxyzflip6/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/galaxyzflip6/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/galaxyzflip6/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/galaxyzflip6/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/galaxyzflip6/lacivertsilikon.jpeg']
        ],
        'redminote14' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/redminote14/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/redminote14/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/redminote14/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/redminote14/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/redminote14/lacivertsilikon.jpeg']
        ],
        'redminote14pro5G' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/redminote14pro5G/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/redminote14pro5G/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/redminote14pro5G/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/redminote14pro5G/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/redminote14pro5G/lacivertsilikon.jpeg']
        ],
        'redminote13' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/redminote13/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/redminote13/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/redminote13/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/redminote13/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/redminote13/lacivertsilikon.jpeg']
        ],
        'redmi14c' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/redmi14c/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/redmi14c/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/redmi14c/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/redmi14c/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/redmi14c/lacivertsilikon.jpeg']
        ],
        'redmi13c' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/redmi13c/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/redmi13c/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/redmi13c/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/redmi13c/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/redmi13c/lacivertsilikon.jpeg']
        ],
        'tecnospark30c' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/tecnospark30c/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/tecnospark30c/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/tecnospark30c/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/tecnospark30c/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/tecnospark30c/lacivertsilikon.jpeg']
        ],
        'tecnocamon20pro' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/tecnocamon20pro/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/tecnocamon20pro/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/tecnocamon20pro/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/tecnocamon20pro/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/tecnocamon20pro/lacivertsilikon.jpeg']
        ],
        'tecnospark20proplus' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/tecnospark20proplus/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/tecnospark20proplus/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/tecnospark20proplus/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/tecnospark20proplus/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/tecnospark20proplus/lacivertsilikon.jpeg']
        ],
        'realmeGT6' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/realmeGT6/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/realmeGT6/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/realmeGT6/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/realmeGT6/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/realmeGT6/lacivertsilikon.jpeg']
        ],
        'realmeC65' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/realmeC65/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/realmeC65/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/realmeC65/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/realmeC65/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/realmeC65/lacivertsilikon.jpeg']
        ],
        'realmeC61' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/realmeC61/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/realmeC61/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/realmeC61/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/realmeC61/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/realmeC61/lacivertsilikon.jpeg']
        ],
        'opporeno11f' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/opporeno11f/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/opporeno11f/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/opporeno11f/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/opporeno11f/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/opporeno11f/lacivertsilikon.jpeg']
        ],
        'oppoA60' => [
            ['Deri Kılıf', 299.99, 25, 'Premium deri kılıf', 'resimler/oppoA60/derikilif.jpeg'],
            ['Murdum Kılıf', 249.99, 30, 'Murdum renkli kılıf', 'resimler/oppoA60/murdumkilif.jpeg'],
            ['Şeffaf Kılıf', 199.99, 40, 'Crystal clear şeffaf kılıf', 'resimler/oppoA60/seffafkilif.jpeg'],
            ['Siyah Silikon Kılıf', 179.99, 35, 'Siyah silikon kılıf', 'resimler/oppoA60/siyahsilikon.jpeg'],
            ['Lacivert Silikon Kılıf', 179.99, 35, 'Lacivert silikon kılıf', 'resimler/oppoA60/lacivertsilikon.jpeg']
        ]
    ];

    foreach ($cases as $model_name => $model_cases) {
        $model_id = $baglan->query("SELECT id FROM phone_models WHERE model_name = '$model_name'")->fetch()['id'];
        
        foreach ($model_cases as $case) {
            $stmt = $baglan->prepare("INSERT INTO cases (phone_model_id, case_name, price, stock, description, image_path) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$model_id, $case[0], $case[1], $case[2], $case[3], $case[4]]);
            echo "Kılıf eklendi: {$case[0]} ($model_name)<br>";
        }
    }

    echo "Tüm kayıtlar başarıyla eklendi!";

} catch (PDOException $e) {
    echo "Hata: " . $e->getMessage();
}
?> 