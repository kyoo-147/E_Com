<?php
// Data được truyền từ Controller: $config
include __DIR__ . '/../layout/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Left Menu -->
        <div class="col-lg-3 col-md-4 p-0">
            <?php include __DIR__ . '/../layout/left_menu_collapsible.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-9 col-md-8 p-4">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card shadow">
                        <div class="card-header text-center bg-primary text-white">
                            <h4 class="mb-0"><i class="bi bi-box-arrow-in-right"></i> Đăng nhập</h4>
                        </div>
                        <div class="card-body p-4">
                            <!-- Flash Messages -->
                            <?php if (SessionHelper::hasFlash('success')): ?>
                                <div class="alert alert-success" role="alert">
                                    <i class="bi bi-check-circle"></i> <?= SessionHelper::getFlash('success') ?>
                                </div>
                            <?php endif; ?>

                            <?php if (SessionHelper::hasFlash('error')): ?>
                                <div class="alert alert-danger" role="alert">
                                    <i class="bi bi-exclamation-triangle"></i> <?= SessionHelper::getFlash('error') ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="<?= $config['base_url'] ?>/login">
                                <div class="mb-3">
                                    <label for="username" class="form-label">
                                        <i class="bi bi-person"></i> Tên đăng nhập hoặc Email
                                    </label>
                                    <input type="text" class="form-control" id="username" name="username" 
                                           placeholder="Nhập tên đăng nhập hoặc email" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="password" class="form-label">
                                        <i class="bi bi-lock"></i> Mật khẩu
                                    </label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="password" name="password" 
                                               placeholder="Nhập mật khẩu" required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="remember">
                                    <label class="form-check-label" for="remember">
                                        Ghi nhớ đăng nhập
                                    </label>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-box-arrow-in-right"></i> Đăng nhập
                                    </button>
                                </div>
                            </form>
                            
                            <hr>
                            
                            <div class="text-center">
                                <p class="mb-0">Chưa có tài khoản? 
                                    <a href="<?= $config['base_url'] ?>/register" class="text-decoration-none">
                                        Đăng ký ngay
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Login Info -->
                    <div class="card mt-3">
                        <div class="card-body">
                            <h6><i class="bi bi-info-circle text-primary"></i> Lợi ích khi đăng nhập</h6>
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-1"><i class="bi bi-check-circle text-success me-1"></i> Đặt hàng nhanh chóng</li>
                                <li class="mb-1"><i class="bi bi-check-circle text-success me-1"></i> Theo dõi đơn hàng dễ dàng</li>
                                <li class="mb-1"><i class="bi bi-check-circle text-success me-1"></i> Nhận voucher giảm giá</li>
                                <li class="mb-0"><i class="bi bi-check-circle text-success me-1"></i> Lưu địa chỉ giao hàng</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('togglePassword').addEventListener('click', function() {
    const password = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (password.type === 'password') {
        password.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        password.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
