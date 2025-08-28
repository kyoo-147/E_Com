<?php
// Data được truyền từ Controller: $cartItems, $total, $config
include __DIR__ . '/layout/header.php';
?>

<div class="container-fluid">\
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

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="bi bi-cart3"></i> Giỏ đồ ăn của bạn</h1>
                <div>
                    <a href="<?= $config['base_url'] ?>/" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left"></i> Chọn thêm món
                    </a>
                </div>
            </div>

            <?php if (empty($cartItems)): ?>
                <!-- Empty Cart -->
                <div class="text-center py-5">
                    <i class="bi bi-cart-x display-1 text-muted"></i>
                    <h3 class="mt-3">Chưa có món nào</h3>
                    <p class="text-muted">Bạn chưa chọn món ăn nào. Hãy khám phá thực đơn của chúng tôi!</p>
                    <a href="<?= $config['base_url'] ?>/" class="btn btn-primary">
                        <i class="bi bi-cup-hot"></i> Xem thực đơn
                    </a>
                </div>
            <?php else: ?>
                <!-- Cart Items -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-list-ul"></i> Danh sách sản phẩm</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Sản phẩm</th>
                                                <th>Giá</th>
                                                <th>Số lượng</th>
                                                <th>Tổng</th>
                                                <th width="50"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($cartItems as $item): ?>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="me-3">
                                                                <?php if ($item['image']): ?>
                                                                    <img src="<?= ImageHelper::getImageUrl($item['image'], $config) ?>" 
                                                                         alt="<?= htmlspecialchars($item['name']) ?>" 
                                                                         class="rounded" style="width: 60px; height: 60px; object-fit: cover;"
                                                                         onerror="this.src='<?= ImageHelper::getFallbackUrl($config) ?>'">
                                                                <?php else: ?>
                                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                                        <i class="bi bi-image text-muted"></i>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-1"><?= htmlspecialchars($item['name']) ?></h6>
                                                                <small class="text-muted">SKU: <?= htmlspecialchars($item['sku']) ?></small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="align-middle">
                                                        <span class="fw-bold" data-price="<?= $item['price'] ?>"><?= $productModel->formatPrice($item['price']) ?></span>
                                                    </td>
                                                    <td class="align-middle">
                                                        <div class="input-group" style="width: 120px;">
                                                            <button class="btn btn-outline-secondary btn-sm quantity-btn" type="button" data-action="decrease" data-item-id="<?= $item['id'] ?>">-</button>
                                                            <input type="number" class="form-control form-control-sm text-center quantity-input" 
                                                                   value="<?= $item['quantity'] ?>" min="1" data-item-id="<?= $item['id'] ?>">
                                                            <button class="btn btn-outline-secondary btn-sm quantity-btn" type="button" data-action="increase" data-item-id="<?= $item['id'] ?>">+</button>
                                                        </div>
                                                    </td>
                                                    <td class="align-middle">
                                                        <span class="fw-bold text-primary item-total"><?= $productModel->formatPrice($item['price'] * $item['quantity']) ?></span>
                                                    </td>
                                                    <td class="align-middle">
                                                        <button class="btn btn-outline-danger btn-sm remove-item" data-item-id="<?= $item['id'] ?>" title="Xóa sản phẩm">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Cart Actions -->
                        <div class="mt-3">
                            <a href="<?= $config['base_url'] ?>/cart/clear" class="btn btn-outline-danger" 
                               onclick="return confirm('Bạn có chắc muốn xóa tất cả sản phẩm khỏi giỏ hàng?')">
                                <i class="bi bi-trash"></i> Xóa tất cả
                            </a>
                        </div>
                    </div>
                    
                    <!-- Cart Summary -->
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-calculator"></i> Tổng đơn hàng</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Tạm tính:</span>
                                    <span id="cart-subtotal"><?= $productModel->formatPrice($cartTotal) ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Phí vận chuyển:</span>
                                    <span class="text-success">Miễn phí</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between mb-3">
                                    <strong>Tổng cộng:</strong>
                                    <strong class="text-primary fs-5" id="cart-total"><?= $productModel->formatPrice($cartTotal) ?></strong>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <?php if (SessionHelper::isLoggedIn()): ?>
                                        <button class="btn btn-primary btn-lg" disabled>
                                            <i class="bi bi-credit-card"></i> Đặt hàng
                                        </button>
                                        <small class="text-muted text-center">Chức năng đặt hàng sẽ được cập nhật sau</small>
                                    <?php else: ?>
                                        <a href="<?= $config['base_url'] ?>/login" class="btn btn-primary btn-lg">
                                            <i class="bi bi-box-arrow-in-right"></i> Đăng nhập để đặt hàng
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="<?= $config['base_url'] ?>/" class="btn btn-outline-primary">
                                        <i class="bi bi-arrow-left"></i> Chọn thêm món
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Delivery Info -->
                        <div class="card mt-3">
                            <div class="card-body">
                                <h6><i class="bi bi-scooter"></i> Thông tin giao hàng</h6>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-1"><i class="bi bi-clock text-success me-1"></i> Giao hàng trong 30 phút</li>
                                    <li class="mb-1"><i class="bi bi-geo-alt text-success me-1"></i> Phí giao hàng: 15.000đ (Miễn phí từ 150.000đ)</li>
                                    <li class="mb-1"><i class="bi bi-telephone text-success me-1"></i> Hotline: 1900-FOOD</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
