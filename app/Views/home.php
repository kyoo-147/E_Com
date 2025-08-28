<?php
// Data được truyền từ Controller: $products, $newProducts, $hotProducts, $saleProducts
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

            <!-- Hero Section -->
            <div class="hero-section bg-gradient-primary text-white rounded p-5 mb-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="display-5 fw-bold">Chào mừng đến với FastFood Store!</h1>
                        <p class="lead">Đặt đồ ăn nhanh online - Giao tận nơi nóng hổi trong 30 phút!</p>
                        <a href="#products" class="btn btn-light btn-lg">
                            <i class="bi bi-basket"></i> Đặt món ngay
                        </a>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="bi bi-cup-hot display-1"></i>
                    </div>
                </div>
            </div>

            <!-- Product Groups -->
            <?php if (!empty($productGroups)): ?>
                <?php foreach ($productGroups as $groupType => $products): ?>
                    <?php if (!empty($products)): ?>
                        <section class="mb-5" id="products">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="section-title">
                                    <i class="bi bi-<?= 
                                        $groupType === 'burger' ? 'circle' : 
                                        ($groupType === 'ga_ran' ? 'egg-fried' : 
                                        ($groupType === 'pizza' ? 'disc' : 
                                        ($groupType === 'do_uong' ? 'cup-straw' : 
                                        ($groupType === 'trang_mieng' ? 'cake2' : 'box2-heart')))) ?>"></i>
                                    <?= $productModel->getGroupDisplayName($groupType) ?>
                                </h3>
                                <a href="<?= $config['base_url'] ?>/category/<?= $groupType ?>" class="btn btn-outline-primary btn-sm">
                                    Xem tất cả <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                            
                            <div class="row">
                                <?php foreach ($products as $product): ?>
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                        <div class="card product-card h-100 shadow-sm">
                                            <div class="position-relative">
                                                <?php if ($product['image']): ?>
                                                    <img src="<?= ImageHelper::getImageUrl($product['image'], $config) ?>" 
                                                         class="card-img-top product-image" 
                                                         alt="<?= htmlspecialchars($product['name']) ?>"
                                                         onerror="this.src='<?= $config['base_url'] ?>/images/no-image.svg'">
                                                <?php else: ?>
                                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                                        <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if ($groupType === 'combo'): ?>
                                                    <div class="position-absolute top-0 end-0 m-2">
                                                        <span class="badge bg-warning">Combo</span>
                                                    </div>
                                                <?php elseif ($groupType === 'burger'): ?>
                                                    <div class="position-absolute top-0 end-0 m-2">
                                                        <span class="badge bg-success">Burger</span>
                                                    </div>
                                                <?php elseif ($groupType === 'ga_ran'): ?>
                                                    <div class="position-absolute top-0 end-0 m-2">
                                                        <span class="badge bg-danger">Hot</span>
                                                    </div>
                                                <?php elseif ($groupType === 'pizza'): ?>
                                                    <div class="position-absolute top-0 end-0 m-2">
                                                        <span class="badge bg-info">Pizza</span>
                                                    </div>
                                                <?php elseif ($groupType === 'do_uong'): ?>
                                                    <div class="position-absolute top-0 end-0 m-2">
                                                        <span class="badge bg-primary">Đồ uống</span>
                                                    </div>
                                                <?php elseif ($groupType === 'trang_mieng'): ?>
                                                    <div class="position-absolute top-0 end-0 m-2">
                                                        <span class="badge bg-secondary">Tráng miệng</span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <div class="card-body d-flex flex-column">
                                                <h6 class="card-title"><?= htmlspecialchars($product['name']) ?></h6>
                                                <p class="card-text small text-muted mb-2">SKU: <?= htmlspecialchars($product['sku']) ?></p>
                                                <p class="card-text text-primary fw-bold fs-5 mt-auto"><?= $productModel->formatPrice($product['price']) ?></p>
                                                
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
                        </section>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>

            <!-- All Products Section -->
            <?php if (!empty($allProducts)): ?>
                <section class="mb-5">
                    <h3 class="section-title mb-3">
                        <i class="bi bi-grid"></i> Tất cả sản phẩm
                    </h3>
                    
                    <div class="row">
                        <?php foreach ($allProducts as $product): ?>
                            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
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
                                    </div>
                                    
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="card-title"><?= htmlspecialchars($product['name']) ?></h6>
                                        <p class="card-text small text-muted mb-2">SKU: <?= htmlspecialchars($product['sku']) ?></p>
                                        <p class="card-text text-primary fw-bold fs-5 mt-auto"><?= $productModel->formatPrice($product['price']) ?></p>
                                        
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
                </section>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
