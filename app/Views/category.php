<?php
// Data được truyền từ Controller: $products, $groupType, $config
include __DIR__ . '/layout/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Left Menu -->
        <div class="col-lg-3 col-md-4 p-0">
            <?php include __DIR__ . '/layout/left_menu_collapsible.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-9 col-md-8 p-4">
            <!-- Flash Messages -->
            <?php if (SessionHelper::hasFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> <?= SessionHelper::getFlash('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (SessionHelper::hasFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> <?= SessionHelper::getFlash('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= $config['base_url'] ?>/">Trang chủ</a></li>
                    <li class="breadcrumb-item active"><?= htmlspecialchars($groupName) ?></li>
                </ol>
            </nav>

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="bi bi-<?= 
                        $groupType === 'burger' ? 'circle' : 
                        ($groupType === 'ga_ran' ? 'egg-fried' : 
                        ($groupType === 'pizza' ? 'disc' : 
                        ($groupType === 'do_uong' ? 'cup-straw' : 
                        ($groupType === 'trang_mieng' ? 'cake2' : 'box2-heart')))) ?>"></i>
                    <?= htmlspecialchars($groupName) ?>
                </h1>
                <div class="text-muted">
                    <small>Tìm thấy <?= count($products) ?> món ăn</small>
                </div>
            </div>

            <?php if (empty($products)): ?>
                <!-- No Products -->
                <div class="text-center py-5">
                    <i class="bi bi-cup-hot display-1 text-muted"></i>
                    <h3 class="mt-3">Chưa có món ăn</h3>
                    <p class="text-muted">Hiện tại chưa có món ăn nào trong danh mục này.</p>
                    <a href="<?= $config['base_url'] ?>/" class="btn btn-primary">
                        <i class="bi bi-arrow-left"></i> Xem thực đơn khác
                    </a>
                </div>
            <?php else: ?>
                <!-- Filter and Sort -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="btn-group" role="group">
                            <input type="radio" class="btn-check" name="sortBy" id="sortNew" checked>
                            <label class="btn btn-outline-primary" for="sortNew">Mới nhất</label>
                            
                            <input type="radio" class="btn-check" name="sortBy" id="sortPrice">
                            <label class="btn btn-outline-primary" for="sortPrice">Giá thấp đến cao</label>
                            
                            <input type="radio" class="btn-check" name="sortBy" id="sortPriceDesc">
                            <label class="btn btn-outline-primary" for="sortPriceDesc">Giá cao đến thấp</label>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <select class="form-select" style="width: auto; display: inline-block;">
                            <option value="12">12 sản phẩm/trang</option>
                            <option value="24">24 sản phẩm/trang</option>
                            <option value="48">48 sản phẩm/trang</option>
                        </select>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="row" id="products-grid">
                    <?php foreach ($products as $product): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm">
                                <div class="position-relative">
                                    <?php if ($product['image']): ?>
                                        <img src="<?= ImageHelper::getImageUrl($product['image'], $config) ?>" 
                                             class="card-img-top product-image" 
                                             alt="<?= htmlspecialchars($product['name']) ?>"
                                             onerror="this.src='<?= ImageHelper::getFallbackUrl($config) ?>'">
                                    <?php else: ?>
                                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                            <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($groupType === 'giam_gia'): ?>
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <span class="badge bg-danger">Giảm giá</span>
                                        </div>
                                    <?php elseif ($groupType === 'moi'): ?>
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <span class="badge bg-success">Mới</span>
                                        </div>
                                    <?php elseif ($groupType === 'ban_chay'): ?>
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <span class="badge bg-warning">Hot</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title"><?= htmlspecialchars($product['name']) ?></h6>
                                    <p class="card-text small text-muted mb-2">SKU: <?= htmlspecialchars($product['sku']) ?></p>
                                    <p class="card-text text-truncate small mb-2"><?= htmlspecialchars(substr($product['description'] ?: '', 0, 80)) ?><?= strlen($product['description'] ?: '') > 80 ? '...' : '' ?></p>
                                    <p class="card-text text-primary fw-bold fs-5 mt-auto" data-price="<?= $product['price'] ?>"><?= $productModel->formatPrice($product['price']) ?></p>
                                    
                                    <div class="btn-group w-100 mt-2">
                                        <a href="<?= $config['base_url'] ?>/product/<?= $product['id'] ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye"></i> Xem
                                        </a>
                                        <button class="btn btn-primary btn-sm add-to-cart" data-product-id="<?= $product['id'] ?>">
                                            <i class="bi bi-cart-plus"></i> Thêm vào giỏ
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if (count($products) > 12): ?>
                <nav aria-label="Product pagination" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Trước</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link" href="#">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">2</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">3</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">Sau</a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Sort functionality
document.querySelectorAll('input[name="sortBy"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const grid = document.getElementById('products-grid');
        const products = Array.from(grid.children);
        
        products.sort((a, b) => {
            if (this.id === 'sortPrice') {
                const priceA = parseFloat(a.querySelector('[data-price]').dataset.price);
                const priceB = parseFloat(b.querySelector('[data-price]').dataset.price);
                return priceA - priceB;
            } else if (this.id === 'sortPriceDesc') {
                const priceA = parseFloat(a.querySelector('[data-price]').dataset.price);
                const priceB = parseFloat(b.querySelector('[data-price]').dataset.price);
                return priceB - priceA;
            }
            return 0; // Default order for "sortNew"
        });
        
        products.forEach(product => grid.appendChild(product));
    });
});
</script>

<?php include __DIR__ . '/layout/footer.php'; ?>
