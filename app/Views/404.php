<?php
// Data được truyền từ Controller: $config
include __DIR__ . '/layout/header.php';
?>

$title = 'Không tìm thấy trang';
include __DIR__ . '/layout/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Left Menu -->
        <div class="col-lg-3 col-md-4 p-0">
            <?php include __DIR__ . '/layout/left_menu.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-9 col-md-8 p-4">
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 6rem;"></i>
                </div>
                
                <h1 class="display-4 text-dark mb-3">404</h1>
                <h2 class="h3 text-muted mb-3">Không tìm thấy trang</h2>
                <p class="lead text-muted mb-4">
                    Trang bạn đang tìm kiếm không tồn tại hoặc đã được di chuyển.
                </p>
                
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-lightbulb text-primary"></i> Gợi ý cho bạn
                                </h5>
                                <ul class="list-unstyled text-start">
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        Kiểm tra lại đường dẫn URL
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        Trở về trang chủ để tiếp tục mua sắm
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        Sử dụng thanh tìm kiếm
                                    </li>
                                    <li class="mb-0">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        Liên hệ với chúng tôi nếu cần hỗ trợ
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="<?= $config['base_url'] ?>/" class="btn btn-primary btn-lg me-3">
                        <i class="bi bi-house"></i> Về trang chủ
                    </a>
                    <a href="<?= $config['base_url'] ?>/contact" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-envelope"></i> Liên hệ hỗ trợ
                    </a>
                </div>
                
                <!-- Quick Links -->
                <div class="mt-5">
                    <h5>Liên kết nhanh</h5>
                    <div class="d-flex justify-content-center flex-wrap gap-2">
                        <a href="<?= $config['base_url'] ?>/category/moi" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-star"></i> Sản phẩm mới
                        </a>
                        <a href="<?= $config['base_url'] ?>/category/ban_chay" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-fire"></i> Bán chạy
                        </a>
                        <a href="<?= $config['base_url'] ?>/category/giam_gia" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-percent"></i> Giảm giá
                        </a>
                        <a href="<?= $config['base_url'] ?>/cart" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-cart"></i> Giỏ hàng
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
