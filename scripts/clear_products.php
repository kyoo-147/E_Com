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

    echo "Đang xóa dữ liệu sản phẩm cũ...\n";

    // Xóa tất cả sản phẩm cũ
    $stmt = $pdo->prepare("DELETE FROM products");
    $stmt->execute();

    // Reset AUTO_INCREMENT
    $stmt = $pdo->prepare("ALTER TABLE products AUTO_INCREMENT = 1");
    $stmt->execute();

    echo "Đã xóa hoàn tất dữ liệu sản phẩm cũ!\n";

} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage() . "\n";
}
?>
