<?php
// Data được truyền từ Controller: $products, $keyword, $config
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
                    <li class="breadcrumb-item active">Tìm kiếm</li>
                </ol>
            </nav>

            <!-- Search Header -->
            <div class="mb-4">
                <h1><i class="bi bi-search"></i> Tìm món ăn</h1>
                <?php if (!empty($keyword)): ?>
                    <p class="lead">Từ khóa: "<strong><?= htmlspecialchars($keyword) ?></strong>"</p>
                    <p class="text-muted">Tìm thấy <?= count($products) ?> món ăn</p>
                <?php endif; ?>
            </div>

            <!-- Search Form -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="<?= $config['base_url'] ?>/search" class="row g-3">
                        <div class="col-md-10">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control" name="q" 
                                       value="<?= htmlspecialchars($keyword) ?>" 
                                       placeholder="Tìm burger, pizza, gà rán, đồ uống...">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
                        </div>
                    </form>
                </div>
            </div>

            <?php if (empty($keyword)): ?>
                <!-- No Search Term -->
                <div class="text-center py-5">
                    <i class="bi bi-search display-1 text-muted"></i>
                    <h3 class="mt-3">Nhập từ khóa để tìm món</h3>
                    <p class="text-muted">Vui lòng nhập tên món ăn hoặc loại thức ăn bạn muốn tìm.</p>
                </div>
            <?php elseif (empty($products)): ?>
                <!-- No Results -->
                <div class="text-center py-5">
                    <i class="bi bi-emoji-frown display-1 text-muted"></i>
                    <h3 class="mt-3">Không tìm thấy món ăn</h3>
                    <p class="text-muted">Không có món ăn nào phù hợp với từ khóa "<strong><?= htmlspecialchars($keyword) ?></strong>"</p>
                    
                    <div class="mt-4">
                        <h5>Gợi ý tìm kiếm:</h5>
                        <ul class="list-unstyled">
                            <li>• Thử tìm: burger, pizza, gà rán, đồ uống</li>
                            <li>• Kiểm tra lại chính tả</li>
                            <li>• Sử dụng từ khóa tổng quát hơn</li>
                        </ul>
                    </div>
                    
                    <a href="<?= $config['base_url'] ?>/" class="btn btn-primary mt-3">
                        <i class="bi bi-arrow-left"></i> Xem thực đơn
                    </a>
                </div>
            <?php else: ?>
                <!-- Search Results -->
                <div class="row" id="search-results">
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
                                    
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-<?= $product['group_type'] === 'giam_gia' ? 'danger' : ($product['group_type'] === 'moi' ? 'success' : ($product['group_type'] === 'ban_chay' ? 'warning' : 'info')) ?>">
                                            <?= $productModel->getGroupDisplayName($product['group_type']) ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title">
                                        <?php
                                        // Highlight search term in product name
                                        $highlightedName = str_ireplace($keyword, '<mark>' . $keyword . '</mark>', htmlspecialchars($product['name']));
                                        echo $highlightedName;
                                        ?>
                                    </h6>
                                    <p class="card-text small text-muted mb-2">SKU: <?= htmlspecialchars($product['sku']) ?></p>
                                    <p class="card-text text-truncate small mb-2">
                                        <?php
                                        // Highlight search term in description
                                        $description = substr($product['description'] ?: '', 0, 80);
                                        $highlightedDesc = str_ireplace($keyword, '<mark>' . $keyword . '</mark>', htmlspecialchars($description));
                                        echo $highlightedDesc;
                                        if (strlen($product['description'] ?: '') > 80) echo '...';
                                        ?>
                                    </p>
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

                <!-- Popular Search Terms -->
                <div class="mt-5">
                    <h5><i class="bi bi-fire"></i> Từ khóa tìm kiếm phổ biến</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= $config['base_url'] ?>/search?q=áo" class="badge bg-light text-dark text-decoration-none px-3 py-2">áo</a>
                        <a href="<?= $config['base_url'] ?>/search?q=quần" class="badge bg-light text-dark text-decoration-none px-3 py-2">quần</a>
                        <a href="<?= $config['base_url'] ?>/search?q=giày" class="badge bg-light text-dark text-decoration-none px-3 py-2">giày</a>
                        <a href="<?= $config['base_url'] ?>/search?q=túi" class="badge bg-light text-dark text-decoration-none px-3 py-2">túi</a>
                        <a href="<?= $config['base_url'] ?>/search?q=đồng hồ" class="badge bg-light text-dark text-decoration-none px-3 py-2">đồng hồ</a>
                        <a href="<?= $config['base_url'] ?>/search?q=mũ" class="badge bg-light text-dark text-decoration-none px-3 py-2">mũ</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
