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

// Danh sách 30 sản phẩm với URL hình ảnh
$products = [
    ['sku' => 'SKU001', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/6458856109074387255_0'],
    ['sku' => 'SKU002', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/1468066238526341787_0'],
    ['sku' => 'SKU003', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/14261218238935196152_0'],
    ['sku' => 'SKU004', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/11732644471044066259_0'],
    ['sku' => 'SKU005', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/11404060900645046215_0'],
    ['sku' => 'SKU006', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/16643582568728236553_0'],
    ['sku' => 'SKU007', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/9942059399555130801_0'],
    ['sku' => 'SKU008', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/11162923382585447874_0'],
    ['sku' => 'SKU009', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/6257601443354312283_0'],
    ['sku' => 'SKU010', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/14471712750718170773_0'],
    ['sku' => 'SKU011', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/2041333480690846070_0'],
    ['sku' => 'SKU012', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/18424128618912003200_0'],
    ['sku' => 'SKU013', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/8302044772321998509_0'],
    ['sku' => 'SKU014', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/8643519261909127264_0'],
    ['sku' => 'SKU015', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/7289185372874302213_0'],
    ['sku' => 'SKU016', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/16596128227443574462_0'],
    ['sku' => 'SKU017', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/12639060441385678866_0'],
    ['sku' => 'SKU018', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/9585069011812799832_0'],
    ['sku' => 'SKU019', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/7475390176512740393_0'],
    ['sku' => 'SKU020', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/13703933958300327632_0'],
    ['sku' => 'SKU021', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/13817915347629554897_0'],
    ['sku' => 'SKU022', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/755954457042792965_0'],
    ['sku' => 'SKU023', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/10723661220800618243_0'],
    ['sku' => 'SKU024', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/9608394182185871794_0'],
    ['sku' => 'SKU025', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/17610037197749885382_0'],
    ['sku' => 'SKU026', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/619557915374203241_0'],
    ['sku' => 'SKU027', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/7999444585279554769_0'],
    ['sku' => 'SKU028', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/9083252332934339569_0'],
    ['sku' => 'SKU029', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/14090626378548116220_0'],
    ['sku' => 'SKU030', 'image' => 'http://googleusercontent.com/image_collection/image_retrieval/5716676843910065215_0']
];

echo "Bắt đầu cập nhật hình ảnh cho 30 sản phẩm...\n";

foreach ($products as $product) {
    try {
        // Kiểm tra sản phẩm có tồn tại không
        $checkStmt = $pdo->prepare("SELECT id, sku FROM products WHERE sku = ?");
        $checkStmt->execute([$product['sku']]);
        $existing = $checkStmt->fetch();
        
        if ($existing) {
            $stmt = $pdo->prepare("UPDATE products SET image = ? WHERE sku = ?");
            $stmt->execute([$product['image'], $product['sku']]);
            echo "✅ Đã cập nhật hình ảnh cho {$product['sku']}\n";
        } else {
            echo "⚠️  Không tìm thấy sản phẩm {$product['sku']}\n";
        }
    } catch (PDOException $e) {
        echo "❌ Lỗi cập nhật {$product['sku']}: " . $e->getMessage() . "\n";
    }
}

echo "\n🎉 Hoàn thành cập nhật hình ảnh!\n";

// Kiểm tra kết quả
$stmt = $pdo->query("SELECT COUNT(*) as total, COUNT(image) as with_images FROM products WHERE image IS NOT NULL AND image != ''");
$result = $stmt->fetch();
echo "📊 Tổng kết: {$result['with_images']}/{$result['total']} sản phẩm có hình ảnh\n";
?>
