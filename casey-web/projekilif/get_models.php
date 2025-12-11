<?php
header('Content-Type: application/json');

// Hata raporlamayı aç
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Resimler klasörünün yolu
$baseDir = 'resimler/';

try {
    $result = [];
    
    // Resimler klasöründeki tüm klasörleri tara
    $modelDirs = array_filter(glob($baseDir . '*'), 'is_dir');
    
    foreach ($modelDirs as $modelDir) {
        $modelName = basename($modelDir);
        $images = [];
        
        // Klasördeki tüm resim dosyalarını bul
        $files = glob($modelDir . "/*.{jpg,jpeg,png,gif}", GLOB_BRACE);
        
        foreach ($files as $file) {
            $fileName = basename($file);
            $imageName = pathinfo($fileName, PATHINFO_FILENAME);
            
            $images[] = [
                'path' => $file,
                'name' => $imageName,
                'price' => '199.99' // Varsayılan fiyat
            ];
        }
        
        if (!empty($images)) {
            $result[] = [
                'model_name' => $modelName,
                'images' => $images
            ];
        }
    }
    
    echo json_encode([
        'success' => true,
        'models' => $result
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?> 