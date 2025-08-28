<?php
require __DIR__ . '/../config/config.php';

$config = include __DIR__ . '/../config/config.php';

try {
    $pdo = new PDO(
        "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4",
        $config['db_user'],
        $config['db_pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Sử dụng placeholder images từ picsum.photos
$products = [
    ['sku' => 'SKU001', 'image' => 'https://picsum.photos/300/300?random=1'],
    ['sku' => 'SKU002', 'image' => 'https://picsum.photos/300/300?random=2'],
    ['sku' => 'SKU003', 'image' => 'https://picsum.photos/300/300?random=3'],
    ['sku' => 'SKU004', 'image' => 'https://picsum.photos/300/300?random=4'],
    ['sku' => 'SKU005', 'image' => 'https://picsum.photos/300/300?random=5'],
    ['sku' => 'SKU006', 'image' => 'https://picsum.photos/300/300?random=6'],
    ['sku' => 'SKU007', 'image' => 'https://picsum.photos/300/300?random=7'],
    ['sku' => 'SKU008', 'image' => 'https://picsum.photos/300/300?random=8'],
    ['sku' => 'SKU009', 'image' => 'https://picsum.photos/300/300?random=9'],
    ['sku' => 'SKU010', 'image' => 'https://picsum.photos/300/300?random=10'],
    ['sku' => 'SKU011', 'image' => 'https://picsum.photos/300/300?random=11'],
    ['sku' => 'SKU012', 'image' => 'https://picsum.photos/300/300?random=12'],
    ['sku' => 'SKU013', 'image' => 'https://picsum.photos/300/300?random=13'],
    ['sku' => 'SKU014', 'image' => 'https://picsum.photos/300/300?random=14'],
    ['sku' => 'SKU015', 'image' => 'https://picsum.photos/300/300?random=15'],
    ['sku' => 'SKU016', 'image' => 'https://picsum.photos/300/300?random=16'],
    ['sku' => 'SKU017', 'image' => 'https://picsum.photos/300/300?random=17'],
    ['sku' => 'SKU018', 'image' => 'https://picsum.photos/300/300?random=18'],
    ['sku' => 'SKU019', 'image' => 'https://picsum.photos/300/300?random=19'],
    ['sku' => 'SKU020', 'image' => 'https://picsum.photos/300/300?random=20'],
    ['sku' => 'SKU021', 'image' => 'https://picsum.photos/300/300?random=21'],
    ['sku' => 'SKU022', 'image' => 'https://picsum.photos/300/300?random=22'],
    ['sku' => 'SKU023', 'image' => 'https://picsum.photos/300/300?random=23'],
    ['sku' => 'SKU024', 'image' => 'https://picsum.photos/300/300?random=24'],
    ['sku' => 'SKU025', 'image' => 'https://picsum.photos/300/300?random=25'],
    ['sku' => 'SKU026', 'image' => 'https://picsum.photos/300/300?random=26'],
    ['sku' => 'SKU027', 'image' => 'https://picsum.photos/300/300?random=27'],
    ['sku' => 'SKU028', 'image' => 'https://picsum.photos/300/300?random=28'],
    ['sku' => 'SKU029', 'image' => 'https://picsum.photos/300/300?random=29'],
    ['sku' => 'SKU030', 'image' => 'https://picsum.photos/300/300?random=30']
];

echo "Cập nhật hình ảnh placeholder cho 30 sản phẩm...\n";

foreach ($products as $product) {
    try {
        $stmt = $pdo->prepare("UPDATE products SET image = ? WHERE sku = ?");
        $stmt->execute([$product['image'], $product['sku']]);
        
        if ($stmt->rowCount() > 0) {
            echo "✅ Đã cập nhật hình ảnh cho {$product['sku']}\n";
        } else {
            echo "⚠️  Không tìm thấy sản phẩm {$product['sku']}\n";
        }
    } catch (PDOException $e) {
        echo "❌ Lỗi cập nhật {$product['sku']}: " . $e->getMessage() . "\n";
    }
}

echo "\n🎉 Hoàn thành cập nhật hình ảnh placeholder!\n";
?>
