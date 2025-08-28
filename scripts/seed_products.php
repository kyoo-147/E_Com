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

    echo "Bắt đầu tạo 30 món ăn nhanh mẫu...\n";

    $products = [
        ['Burger Bò Phô Mai', 'Burger bò Úc nguyên miếng 200g với phô mai cheddar, rau xanh tươi và sốt đặc biệt', 'burger'],
        ['Gà Rán Giòn Cay', 'Đùi gà rán giòn tan với gia vị cay nồng đặc trưng, ăn kèm khoai tây chiên', 'ga_ran'],
        ['Pizza Pepperoni', 'Pizza 30cm với pepperoni, phô mai mozzarella tan chảy và sốt cà chua Italian', 'pizza'],
        ['Coca Cola 330ml', 'Nước ngọt có gas Coca Cola 330ml lạnh', 'do_uong'],
        ['Kem Vanilla', 'Kem ý vanilla thơm ngon, mềm mịn tan trong miệng', 'trang_mieng'],
        ['Combo Big Burger', 'Burger bò khổng lồ + Khoai tây lớn + Pepsi 500ml', 'combo'],
        
        ['Burger Gà Teriyaki', 'Burger gà nướng sốt teriyaki Nhật Bản với rau củ tươi ngon', 'burger'],
        ['Cánh Gà BBQ', '6 cánh gà nướng BBQ honey mustard thơm lừng', 'ga_ran'],
        ['Pizza Hải Sản', 'Pizza hải sản tươi ngon với tôm, mực, cua và phô mai', 'pizza'],
        ['Trà Đào Cam Sả', 'Trà đào cam sả thơm mát, giải nhiệt mùa hè', 'do_uong'],
        ['Bánh Tiramisu', 'Bánh tiramisu Ý nguyên bản với cà phê espresso', 'trang_mieng'],
        ['Combo Gia Đình', '2 Burger + 1 Gà rán + 2 Khoai tây + 4 Nước ngọt', 'combo'],
        
        ['Burger Tôm Tempura', 'Burger tôm tempura giòn rụm với sốt mayo Nhật', 'burger'],
        ['Gà Rán Mật Ong', 'Gà rán tẩm mật ong ngọt ngào, da giòn thịt mềm', 'ga_ran'],
        ['Pizza Thịt Nguội', 'Pizza thịt nguội đặc biệt với ham, xúc xích và bacon', 'pizza'],
        ['Sinh Tố Bơ', 'Sinh tố bơ sáp béo ngậy với sữa tươi và đá xay', 'do_uong'],
        ['Chè Thái Lan', 'Chè Thái ngọt mát với đậu đỏ, thạch và nước cốt dừa', 'trang_mieng'],
        ['Combo Cặp Đôi', '2 Burger bò + 2 Khoai tây vừa + 2 Trà sữa', 'combo'],
        
        ['Burger Fish & Chips', 'Burger cá tươi chiên giòn kiểu Anh với khoai tây que', 'burger'],
        ['Gà Rán Phô Mai', 'Gà rán nhúng phô mai cheddar tan chảy cực hấp dẫn', 'ga_ran'],
        ['Pizza Chay', 'Pizza chay với nấm, ớt chuông, oliu và phô mai', 'pizza'],
        ['Cà Phê Sữa Đá', 'Cà phê sữa đá truyền thống Việt Nam thơm đậm đà', 'do_uong'],
        ['Bánh Flan', 'Bánh flan caramel mềm mịn, ngọt thanh mát lạnh', 'trang_mieng'],
        ['Combo Tiết Kiệm', 'Burger gà + Khoai tây nhỏ + Trà đá', 'combo'],
        
        ['Burger Veggie', 'Burger chay với patty từ đậu và rau củ tươi ngon', 'burger'],
        ['Miếng Gà Không Xương', '3 miếng gà phi lê tẩm bột chiên giòn', 'ga_ran'],
        ['Pizza Margherita', 'Pizza Margherita cổ điển với phô mai và húng quế', 'pizza'],
        ['Nước Ép Cam', 'Nước cam tươi vắt 100% không đường, giàu vitamin C', 'do_uong'],
        ['Chà Bông Cheese Cake', 'Bánh cheese cake mềm mịn với topping chà bông', 'trang_mieng'],
        ['Combo Học Sinh', 'Burger nhỏ + Khoai tây que + Sữa tươi', 'combo']
    ];

    for ($i = 0; $i < 30; $i++) {
        $sku = 'FOOD' . str_pad($i + 1, 3, '0', STR_PAD_LEFT);
        $name = $products[$i][0];
        $description = $products[$i][1];
        $price = rand(25000, 250000) / 100; // Giá từ 25k đến 250k VND (phù hợp đồ ăn nhanh)
        $group_type = $products[$i][2];
        $image = "food_" . ($i + 1) . ".jpg";

        $stmt = $pdo->prepare("INSERT INTO products (sku, name, description, price, image, group_type) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$sku, $name, $description, $price, $image, $group_type]);

        echo "Đã tạo món ăn: $name (SKU: $sku)\n";
    }

    echo "Hoàn thành! Đã tạo 30 món ăn nhanh.\n";

} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage() . "\n";
}
?>
