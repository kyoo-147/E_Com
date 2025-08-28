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

// Danh sách 30 sản phẩm với URL hình ảnh thật từ các website Việt Nam
$products = [
    ['sku' => 'SKU001', 'image' => 'https://pos.nvncdn.com/5556ba-124517/ps/20220728_egHP3TvGx08M2MLxcSEnfi02.jpg?v=1674058054'],
    ['sku' => 'SKU002', 'image' => 'https://xuongquanjean.com/public/img/product/800x800/TeuMht_quan-jean-ong-rong-phoi-tui-rach-2-ben-xanh-nhat-7.jpg'],
    ['sku' => 'SKU003', 'image' => 'https://bizweb.dktcdn.net/thumb/large/100/449/472/products/vn-11134207-7r98o-lo2ho07q4ghmea-1699958923523.jpg?v=1699959270613'],
    ['sku' => 'SKU004', 'image' => 'https://vuadasaigon.com/images/thumbnails/480/450/detailed/4/tui_xach_nam_da_that_csd17_1.jpg'],
    ['sku' => 'SKU005', 'image' => 'https://bizweb.dktcdn.net/100/472/501/collections/dong-ho-nam-iw-carnival-708g-chinh-hang-dd-5.jpg?v=1689331474973'],
    ['sku' => 'SKU006', 'image' => 'https://product.hstatic.net/200000642007/product/50nyd_3ahtd014n_2_20f4579e4f8948bcbef90b834cddf650_0a1e509f137a4c959bc721186eabbddd_master.jpg'],
    ['sku' => 'SKU007', 'image' => 'https://product.hstatic.net/200000642151/product/411360855_686508176929843_7436111648647845275_n_ac7c1206d4214e52a4c42ef3422882d6_master.jpg'],
    ['sku' => 'SKU008', 'image' => 'https://sixdo.vn/images/products/2024/original/_dsc3062-1725586572.jpg'],
    ['sku' => 'SKU009', 'image' => 'https://img.mwc.com.vn/giay-thoi-trang?w=1150&h=0&FileInput=/Resources/Product/2024/05/23/z5467959695737-a14277ea6e6033d90b2a805bc89963547e152f77-eeae-4e7c-a52a-d9e727a6fb51.jpg'],
    ['sku' => 'SKU010', 'image' => 'https://bizweb.dktcdn.net/thumb/small/100/044/266/products/balo-laptop-rokin-aston-9.jpg?v=1734784575030'],
    ['sku' => 'SKU011', 'image' => 'https://product.hstatic.net/200000341513/product/ao-so-mi-nam-ngan-tay-cao-cap-belluni-237-b4__2__8b7928564a0145df8435ee901c29777e_master.jpg'],
    ['sku' => 'SKU012', 'image' => 'https://product.hstatic.net/1000035031/product/quan-short-nu-thoi-trang-eden-q005__43__1744447370184e11a2b22291c0414531_master.jpg'],
    ['sku' => 'SKU013', 'image' => 'https://www.vascara.com/uploads/cms_productmedia/2024/September/30/giay-chelsea-boots-de-chunky---bot-0940---mau-den__77931__1727683496-medium.jpg'],
    ['sku' => 'SKU014', 'image' => 'https://product.hstatic.net/1000084161/product/vi-da-nam-lata-lvn79-mau-nau__2__0861ece5bad445078baef1445f3ee13d_master.jpg'],
    ['sku' => 'SKU015', 'image' => 'https://www.dangquangwatch.vn/upload/product/124857264_kinh-mat-chinh-hang10-1732483539.jpg'],
    ['sku' => 'SKU016', 'image' => 'https://bizweb.dktcdn.net/thumb/1024x1024/100/119/564/products/ao-len-nu-han-quoc-2304.jpg'],
    ['sku' => 'SKU017', 'image' => 'https://owen.cdn.vccloud.vn/media/catalog/product/cache/01755127bd64f5dde3182fd2f139143a/q/s/qs231755._63.jpg'],
    ['sku' => 'SKU018', 'image' => 'https://gubag.vn/wp-content/uploads/2024/02/tui-deo-cheo-bao-tu-nam-gb-tc17-1.jpg'],
    ['sku' => 'SKU019', 'image' => 'https://shopdonghai.com/cdn/shop/files/giay-cao-got-dong-hai-G81Q2-trang-1_55aed68f-2c9f-43dd-acf7-3f08093e55ab.jpg?v=1711167626&width=490'],
    ['sku' => 'SKU020', 'image' => 'https://product.hstatic.net/200000366789/product/dsc00754_783a93e242a94efa83732a69b7c514db_master.png'],
    ['sku' => 'SKU021', 'image' => 'https://vcdn.acfc.com.vn/media/catalog/product/cache/e0eb9f74eaaa356eac6b0ce899de6ac0/a/l/alternate3_710536856472_1gibr2jn8deobvih.webp'],
    ['sku' => 'SKU022', 'image' => 'https://cdn.boo.vn/media/catalog/product/1/_/1.2.25.1.23.002.124.23.11300011_2__5.webp'],
    ['sku' => 'SKU023', 'image' => 'https://assets.manufactum.de/p/212/212511/212511_01.jpg/unisex-sneaker-g-soley-20.jpg?w=400&scale.option=fill&h=0&canvas.aspectratio=1%3A1&canvas.width=100.0000%25&canvas.height=160.7717%25&q=90'],
    ['sku' => 'SKU024', 'image' => 'https://product.hstatic.net/1000312752/product/d0aed713bf5753905c96c3c5805aa4ca3b5f5b852d180461d6bca6b38624078f777ed3_0bde24f9f8944ec786018e6353cb5f41.jpg'],
    ['sku' => 'SKU025', 'image' => 'https://pos.nvncdn.com/f4d87e-8901/ps/20231101_wqizpzFn7p.jpeg?v=1698827243'],
    ['sku' => 'SKU026', 'image' => 'https://contents.mediadecathlon.com/p2730689/k$06b8b7e916c10f95049b1926826908ab/qu%E1%BA%A7n-legging-t%E1%BA%ADp-fitness-cotton-fit-cho-n%E1%BB%AF-xanh-navy-domyos-8588881.jpg?f=384x0&format=auto'],
    ['sku' => 'SKU027', 'image' => 'https://img.lazcdn.com/g/p/531d6b162b3d080c3a6c5fad62ff12bb.jpg_720x720q80.jpg_.webp'],
    ['sku' => 'SKU028', 'image' => 'https://bizweb.dktcdn.net/100/462/587/products/9ad31543-ee38-4a7d-b6d8-754445b0f6f1.jpg?v=1672195005527'],
    ['sku' => 'SKU029', 'image' => 'https://product.hstatic.net/1000369857/product/kaki_dai_jogger_1200x1200_0000_layer_26_b22be9b19a4f4121827c866c78b45394.jpg'],
    ['sku' => 'SKU030', 'image' => 'https://shopdonghai.com/cdn/shop/files/giay-luoi-dong-hai-G0347-nau-1_2048x2048.jpg?v=1741342024']
];

echo "Bắt đầu cập nhật hình ảnh thật cho 30 sản phẩm...\n";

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

echo "\n🎉 Hoàn thành cập nhật hình ảnh thật!\n";

// Kiểm tra kết quả
$stmt = $pdo->query("SELECT COUNT(*) as total, COUNT(image) as with_images FROM products WHERE image IS NOT NULL AND image != ''");
$result = $stmt->fetch();
echo "📊 Tổng kết: {$result['with_images']}/{$result['total']} sản phẩm có hình ảnh\n";
?>
