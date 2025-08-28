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

    echo "Bắt đầu cập nhật hình ảnh cho 30 món ăn nhanh...\n";

    // Danh sách URL hình ảnh tương ứng với từng SKU
    $imageUrls = [
        'FOOD001' => 'https://product.hstatic.net/200000605103/product/bo_pho_mai_080e2a3ce04145f4a50196de8029a928_master.jpg',
        'FOOD002' => 'https://cdn.tgdd.vn/2020/12/CookProduct/2-1200x676-1.jpg',
        'FOOD003' => 'https://encrypted-tbn3.gstatic.com/licensed-image?q=tbn:ANd9GcSsprly070FzDzI0FE8lMb3YeXycLYDnt9Jixs4rU4n0kzOjIhR5iAxKt63g9DIx-mgLmI3gJ4G2DWZaICL0OW5I8dTEGjA0AeCP7CqKBZIXCmnDs0',
        'FOOD004' => 'https://encrypted-tbn3.gstatic.com/licensed-image?q=tbn:ANd9GcR8V4TTVZZdMCXrzJpfjQ1wjojJOph_YKSjhbr7Mkq3HM5IeiWQoWowPSennOfBpw1sqe9Luurm-zeOY5djpGGMD67FkH6VuQZb7ls9BENfj4minPM',
        'FOOD005' => 'https://dayphache.edu.vn/wp-content/uploads/2016/02/kem-vani.jpg',
        'FOOD006' => 'https://olo-images-live.imgix.net/66/667e79498e4345c9a04d5674aaed5b02.jpg?auto=format%2Ccompress&q=60&cs=tinysrgb&w=459&h=291&fit=crop&fm=png32&s=1d0579f957b585b1af74957aac6e4f3d',
        'FOOD007' => 'https://fitpack.vn/wp-content/uploads/2021/11/Fitpack_2205_thumb-600x600.jpg',
        'FOOD008' => 'https://wikifood.vn/wp-content/uploads/2023/04/canh-ga-bbq1.jpg',
        'FOOD009' => 'https://cdn.tgdd.vn/2020/09/CookProduct/1200bzhspm-1200x676.jpg',
        'FOOD010' => 'https://lypham.vn/wp-content/uploads/2024/09/cach-lam-tra-dao-cam-sa.jpg',
        'FOOD011' => 'https://encrypted-tbn2.gstatic.com/licensed-image?q=tbn:ANd9GcSzlM-h7bKfAjBYp_ERv6_DaBDad4v0K6qrpWSdE9k5JIZ179AU-HY_M_hfkqx3QXH3goA8y7gSUUycAJQXGXaBpCX2cKz5OO4Lq2v1uqC3pRGJuGM',
        'FOOD012' => 'https://vuacalongphuong.com/static/users/vcce1b55489f1/products/1n-6236addcd6586.jpg',
        'FOOD013' => 'https://tse2.mm.bing.net/th/id/OIP.OyZNMK6jCyTZ23PvwlYgdwHaE8?r=0&cb=thfc1&rs=1&pid=ImgDetMain&o=7&rm=3',
        'FOOD014' => 'https://getngo.vn/wp-content/uploads/2023/05/ga-ran-mat-ong.jpg',
        'FOOD015' => 'http://thepizzacompany.vn/images/thumbs/000/0002227_h-m_500.png',
        'FOOD016' => 'https://hasuka.com.vn/storage/uploads/v4ojgTcmGzX0bmRzgIdBHjIErtbCKL8eqZ9GKSc6.jpg',
        'FOOD017' => 'https://www.tourthailan.net.vn/images/van-hoa/am-thuc/che-thai-1.jpg',
        'FOOD018' => 'https://product.hstatic.net/200000822899/product/39_6150e971d40a4342a9c2e1f4020f9afe_1024x1024.png',
        'FOOD019' => 'https://pulses.org/nap/wp-content/uploads/2020/05/DSCF5119-2048x1365.jpg',
        'FOOD020' => 'https://cdn-www.vinid.net/9e7063dc-ga-ran-pho-mai.jpg',
        'FOOD021' => 'https://encrypted-tbn1.gstatic.com/licensed-image?q=tbn:ANd9GcQzzKKZdFW5LbuFhl0-T7wyTcRizTfB_KXDdA7V1k9Bw2dUcueL9CGOYbj38yKXFY2IyAXL-ZACpJs3cQpGIAUIuLQNgaV9mpvVKrZvYPZnQvdRAgo',
        'FOOD022' => 'https://asianinspirations.com.au/wp-content/uploads/2018/12/R01583_Vietnamese_Iced_Coffee-619x412.jpg',
        'FOOD023' => 'https://www.theseasonedwok.com/wp-content/uploads/2023/12/banh-flan-recipe-l7.jpg',
        'FOOD024' => 'https://file.hstatic.net/200000448055/file/blog_29e6d677f1b449d29673cc33c2f3aa3f.jpg',
        'FOOD025' => 'https://encrypted-tbn3.gstatic.com/licensed-image?q=tbn:ANd9GcQ1LNBNLFdDWNaoyRAeW0kwEDjhBss-asxCcUf8oSfQugk6dcNea4CtLEaxaM98ZGrc6PkUkRRHIp6TWzWvdfxjpvpgn_rGCYH8GM7w161q8W10KAw',
        'FOOD026' => 'https://api.popeyes.vn/api/v1/files/3PCsTender.webp',
        'FOOD027' => 'https://encrypted-tbn0.gstatic.com/licensed-image?q=tbn:ANd9GcSUXaEsgyOYl1qD9wDefsRDFgk7JV40aBbUxXWCweJW3__V3ELy9ELEgpAsCE8C_aPuzDFVDTtSuWuRe7dC29jf3wfW8-kp2FxsB0O1FKZJyUMJM20',
        'FOOD028' => 'https://encrypted-tbn2.gstatic.com/licensed-image?q=tbn:ANd9GcSbv-jRwyK4tscoEi2YB_U51nJGgpquJ4qvDBJdKbsZlCnKwHdoJMDz56BSjGHCaLipm3ZhkRn3-Il-IbsworstQB0iBTIIX6nzh1S6QhaGqD6aUzY',
        'FOOD029' => 'https://unclelu.vn/wp-content/uploads/2024/01/z5322047370677_421c74d792b11f96beed380240d36001-1.jpg',
        'FOOD030' => 'https://gigamall.com.vn/data/2020/08/18/10275496_Gigamall-Yu-Tang-Khuy%E1%BA%BFn-M%C3%A3i-Th%C3%A1ng-08-2020.jpg'
    ];

    $updateCount = 0;

    foreach ($imageUrls as $sku => $imageUrl) {
        $stmt = $pdo->prepare("UPDATE products SET image = ? WHERE sku = ?");
        if ($stmt->execute([$imageUrl, $sku])) {
            echo "✅ Đã cập nhật hình ảnh cho $sku\n";
            $updateCount++;
        } else {
            echo "❌ Lỗi cập nhật hình ảnh cho $sku\n";
        }
    }

    echo "\n🎉 Hoàn thành! Đã cập nhật hình ảnh cho $updateCount món ăn.\n";

} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage() . "\n";
}
?>
