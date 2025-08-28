<?php
// Data được truyền từ Controller: $config
include __DIR__ . '/../layout/header.php';

// Get old form data
$oldData = SessionHelper::get('old_data', []);
SessionHelper::remove('old_data');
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
                <div class="col-md-8 col-lg-6">
                    <div class="card shadow">
                        <div class="card-header text-center bg-success text-white">
                            <h4 class="mb-0"><i class="bi bi-person-plus"></i> Đăng ký tài khoản</h4>
                        </div>
                        <div class="card-body p-4">
                            <!-- Flash Messages -->
                            <?php if (SessionHelper::hasFlash('error')): ?>
                                <div class="alert alert-danger" role="alert">
                                    <i class="bi bi-exclamation-triangle"></i> <?= SessionHelper::getFlash('error') ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="<?= $config['base_url'] ?>/register" id="registerForm">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="full_name" class="form-label">
                                            Họ và tên <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="full_name" name="full_name" 
                                               value="<?= htmlspecialchars($oldData['full_name'] ?? '') ?>"
                                               placeholder="Nhập họ và tên đầy đủ" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="username" class="form-label">
                                            Tên đăng nhập <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="username" name="username" 
                                               value="<?= htmlspecialchars($oldData['username'] ?? '') ?>"
                                               placeholder="Nhập tên đăng nhập" required>
                                        <div class="form-text">Chỉ chứa chữ cái, số và dấu gạch dưới</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">
                                            Email <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?= htmlspecialchars($oldData['email'] ?? '') ?>"
                                               placeholder="Nhập địa chỉ email" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label">
                                            Mật khẩu <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="password" name="password" 
                                                   placeholder="Nhập mật khẩu" required>
                                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                        <div class="form-text">Tối thiểu 8 ký tự</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="confirm_password" class="form-label">
                                            Xác nhận mật khẩu <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                                   placeholder="Nhập lại mật khẩu" required>
                                            <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Số điện thoại</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" 
                                               value="<?= htmlspecialchars($oldData['phone'] ?? '') ?>"
                                               placeholder="Nhập số điện thoại">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="address" class="form-label">Địa chỉ</label>
                                        <input type="text" class="form-control" id="address" name="address" 
                                               value="<?= htmlspecialchars($oldData['address'] ?? '') ?>"
                                               placeholder="Nhập địa chỉ">
                                    </div>
                                </div>
                                
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        Tôi đồng ý với <a href="#" class="text-decoration-none">Điều khoản sử dụng</a> 
                                        và <a href="#" class="text-decoration-none">Chính sách bảo mật</a> <span class="text-danger">*</span>
                                    </label>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="bi bi-person-plus"></i> Đăng ký tài khoản
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-clockwise"></i> Làm mới
                                    </button>
                                </div>
                            </form>
                            
                            <hr>
                            
                            <div class="text-center">
                                <p class="mb-0">Đã có tài khoản? 
                                    <a href="<?= $config['base_url'] ?>/login" class="text-decoration-none">
                                        Đăng nhập ngay
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Register Benefits -->
                    <div class="card mt-3">
                        <div class="card-body">
                            <h6><i class="bi bi-gift text-success"></i> Ưu đãi thành viên mới</h6>
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-1"><i class="bi bi-check-circle text-success me-1"></i> Giảm 20% cho đơn hàng đầu tiên</li>
                                <li class="mb-1"><i class="bi bi-check-circle text-success me-1"></i> Tặng voucher miễn phí giao hàng</li>
                                <li class="mb-1"><i class="bi bi-check-circle text-success me-1"></i> Nhận thông báo combo khuyến mãi</li>
                                <li class="mb-0"><i class="bi bi-check-circle text-success me-1"></i> Đặt hàng nhanh, giao trong 30 phút</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle password visibility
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

document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
    const password = document.getElementById('confirm_password');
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

// Form validation
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Mật khẩu xác nhận không khớp!');
        return false;
    }
    
    if (password.length < 8) {
        e.preventDefault();
        alert('Mật khẩu phải có ít nhất 8 ký tự!');
        return false;
    }
});

// Real-time password match check
document.getElementById('confirm_password').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    
    if (confirmPassword && password !== confirmPassword) {
        this.setCustomValidity('Mật khẩu xác nhận không khớp');
    } else {
        this.setCustomValidity('');
    }
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
