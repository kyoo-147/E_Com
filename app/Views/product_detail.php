<?php
// Data được truyền từ Controller: $product, $relatedProducts, $config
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
                    <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
                </ol>
            </nav>

            <!-- Product Detail -->
            <div class="row">
                <div class="col-md-6">
                    <div class="product-image-container">
                        <?php if ($product['image']): ?>
                            <img src="<?= ImageHelper::getImageUrl($product['image'], $config) ?>" 
                                 class="img-fluid rounded shadow product-detail-image" 
                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                 onerror="this.src='<?= ImageHelper::getFallbackUrl($config) ?>'">
                        <?php else: ?>
                            <div class="bg-light d-flex align-items-center justify-content-center rounded shadow" style="height: 400px;">
                                <i class="bi bi-image text-muted" style="font-size: 5rem;"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="product-info">
                        <h1 class="product-title mb-3"><?= htmlspecialchars($product['name']) ?></h1>
                        
                        <div class="product-meta mb-3">
                            <span class="badge bg-secondary me-2">SKU: <?= htmlspecialchars($product['sku']) ?></span>
                            <span class="badge bg-<?= $product['group_type'] === 'giam_gia' ? 'danger' : ($product['group_type'] === 'moi' ? 'success' : ($product['group_type'] === 'ban_chay' ? 'warning' : 'info')) ?>">
                                <?= $productModel->getGroupDisplayName($product['group_type']) ?>
                            </span>
                        </div>
                        
                        <div class="product-price mb-4">
                            <h2 class="text-primary fw-bold"><?= $productModel->formatPrice($product['price']) ?></h2>
                        </div>
                        
                        <div class="product-description mb-4">
                            <h5>Mô tả sản phẩm:</h5>
                            <p class="text-muted"><?= nl2br(htmlspecialchars($product['description'] ?: 'Chưa có mô tả chi tiết cho sản phẩm này.')) ?></p>
                        </div>
                        
                        <div class="product-actions">
                            <div class="row g-2 mb-3">
                                <div class="col-md-4">
                                    <label for="quantity" class="form-label">Số lượng:</label>
                                    <input type="number" class="form-control" id="quantity" value="1" min="1" max="10">
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex">
                                <button class="btn btn-primary btn-lg flex-fill add-to-cart" data-product-id="<?= $product['id'] ?>">
                                    <i class="bi bi-cart-plus"></i> Thêm vào đơn
                                </button>
                                <a href="<?= $config['base_url'] ?>/cart" class="btn btn-outline-primary btn-lg">
                                    <i class="bi bi-cart"></i> Xem đơn hàng
                                </a>
                            </div>
                        </div>
                        
                        <div class="product-features mt-4">
                            <h6>Cam kết chất lượng:</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Nguyên liệu tươi ngon, an toàn</li>
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Chế biến theo tiêu chuẩn vệ sinh</li>
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Giao hàng nóng hổi trong 30 phút</li>
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Hoàn tiền 100% nếu không hài lòng</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <?php if (!empty($relatedProducts)): ?>
                <section class="mt-5">
                    <h3 class="section-title mb-4">
                        <i class="bi bi-collection"></i> Món khác bạn có thể thích
                    </h3>
                    
                    <div class="row">
                        <?php foreach ($relatedProducts as $relatedProduct): ?>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card product-card h-100 shadow-sm">
                                    <div class="position-relative">
                                        <?php if ($relatedProduct['image']): ?>
                                            <img src="<?= ImageHelper::getImageUrl($relatedProduct['image'], $config) ?>" 
                                                 class="card-img-top product-image" 
                                                 alt="<?= htmlspecialchars($relatedProduct['name']) ?>"
                                                 onerror="this.src='<?= ImageHelper::getFallbackUrl($config) ?>'">
                                        <?php else: ?>
                                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                                <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="card-title"><?= htmlspecialchars($relatedProduct['name']) ?></h6>
                                        <p class="card-text small text-muted mb-2">SKU: <?= htmlspecialchars($relatedProduct['sku']) ?></p>
                                        <p class="card-text text-primary fw-bold fs-5 mt-auto"><?= $productModel->formatPrice($relatedProduct['price']) ?></p>
                                        
                                        <div class="btn-group w-100 mt-2">
                                            <a href="<?= $config['base_url'] ?>/product/<?= $relatedProduct['id'] ?>" class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-eye"></i> Xem
                                            </a>
                                            <button class="btn btn-primary btn-sm add-to-cart" data-product-id="<?= $relatedProduct['id'] ?>">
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
