<?php
// Data được truyền từ Controller: $config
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

            <!-- Page Header -->
            <div class="mb-4">
                <h1><i class="bi bi-telephone"></i> Đặt hàng & Liên hệ</h1>
                <p class="lead text-muted">Đặt món ngon qua hotline hoặc gửi yêu cầu đặc biệt!</p>
            </div>

            <div class="row">
                <!-- Contact Form -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-basket"></i> Đặt hàng đặc biệt</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="<?= $config['base_url'] ?>/contact/send">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">
                                            Họ và tên <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="name" name="name" 
                                               value="<?= htmlspecialchars($oldData['name'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">
                                            Email <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?= htmlspecialchars($oldData['email'] ?? '') ?>" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Số điện thoại</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           value="<?= htmlspecialchars($oldData['phone'] ?? '') ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="message" class="form-label">
                                        Nội dung tin nhắn <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control" id="message" name="message" rows="6" 
                                              placeholder="Vui lòng nhập nội dung tin nhắn của bạn..." required><?= htmlspecialchars($oldData['message'] ?? '') ?></textarea>
                                    <div class="form-text">Tối thiểu 10 ký tự, tối đa 1000 ký tự</div>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="reset" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-clockwise"></i> Làm mới
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-send"></i> Gửi tin nhắn
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Information -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-info-circle"></i> Thông tin liên hệ</h5>
                        </div>
                        <div class="card-body">
                            <div class="contact-info">
                                <div class="mb-4">
                                    <h6><i class="bi bi-geo-alt text-primary"></i> Địa chỉ</h6>
                                    <p class="mb-0">123 Đường ABC, Phường XYZ<br>
                                    Quận 1, TP. Hồ Chí Minh</p>
                                </div>
                                
                                <div class="mb-4">
                                    <h6><i class="bi bi-telephone text-primary"></i> Hotline đặt hàng</h6>
                                    <p class="mb-0">
                                        <strong>Hotline:</strong> 1900-FOOD (3663)<br>
                                        <strong>Zalo:</strong> 0123-456-789
                                    </p>
                                </div>
                                
                                <div class="mb-4">
                                    <h6><i class="bi bi-envelope text-primary"></i> Email</h6>
                                    <p class="mb-0">
                                        <strong>Đặt hàng:</strong> order@fastfood.com<br>
                                        <strong>Hỗ trợ:</strong> <?= htmlspecialchars($config['admin_email']) ?>
                                    </p>
                                </div>
                                
                                <div class="mb-4">
                                    <h6><i class="bi bi-clock text-primary"></i> Giờ phục vụ</h6>
                                    <p class="mb-0">
                                        <strong>Thứ 2 - Chủ nhật:</strong> 6:00 - 23:00<br>
                                        <strong>Giao hàng:</strong> Trong 30 phút<br>
                                        <strong>Bán kính:</strong> 5km từ cửa hàng
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Social Media -->
                    <div class="card mt-3">
                        <div class="card-body text-center">
                            <h6><i class="bi bi-share"></i> Kết nối với chúng tôi</h6>
                            <div class="social-buttons d-flex justify-content-center gap-2">
                                <a href="#" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-facebook"></i>
                                </a>
                                <a href="#" class="btn btn-outline-info btn-sm">
                                    <i class="bi bi-twitter"></i>
                                </a>
                                <a href="#" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-instagram"></i>
                                </a>
                                <a href="#" class="btn btn-outline-dark btn-sm">
                                    <i class="bi bi-youtube"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- FAQ Section -->
            <div class="mt-5">
                <h3><i class="bi bi-question-circle"></i> Câu hỏi thường gặp</h3>
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Làm thế nào để đặt hàng?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Bạn có thể đặt hàng bằng cách thêm sản phẩm vào giỏ hàng và tiến hành thanh toán. Chúng tôi hỗ trợ nhiều phương thức thanh toán khác nhau.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Thời gian giao hàng là bao lâu?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Thời gian giao hàng thường từ 2-3 ngày làm việc đối với khu vực nội thành và 3-5 ngày đối với các tỉnh thành khác.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Có thể đổi trả hàng không?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Chúng tôi hỗ trợ đổi trả trong vòng 7 ngày kể từ ngày nhận hàng với điều kiện sản phẩm còn nguyên vẹn và chưa sử dụng.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
