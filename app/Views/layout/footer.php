<?php
$config = include __DIR__ . '/../../../config/config.php';
?>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="bi bi-cup-hot"></i> <?= htmlspecialchars($config['site_name']) ?></h5>
                    <p class="small">Chuỗi đồ ăn nhanh hàng đầu - Giao hàng nóng hổi trong 30 phút!</p>
                    <div class="social-links">
                        <a href="#" class="text-light me-2"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-light me-2"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-light me-2"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <h6><i class="bi bi-list"></i> Thực đơn</h6>
                    <ul class="list-unstyled small">
                        <li><a href="<?= $config['base_url'] ?>/" class="text-light-emphasis text-decoration-none">Trang chủ</a></li>
                        <li><a href="<?= $config['base_url'] ?>/category/burger" class="text-light-emphasis text-decoration-none">Burger</a></li>
                        <li><a href="<?= $config['base_url'] ?>/category/ga_ran" class="text-light-emphasis text-decoration-none">Gà rán</a></li>
                        <li><a href="<?= $config['base_url'] ?>/category/pizza" class="text-light-emphasis text-decoration-none">Pizza</a></li>
                        <li><a href="<?= $config['base_url'] ?>/contact" class="text-light-emphasis text-decoration-none">Đặt hàng</a></li>
                    </ul>
                </div>
                
                <div class="col-md-4">
                    <h6><i class="bi bi-people"></i> Thông tin nhóm</h6>
                    <div class="team-info small">
                        <div class="member-info p-2 mb-2 bg-secondary bg-opacity-25 rounded">
                            <strong>Hoàng Quốc Việt</strong><br>
                            <small class="text-light-emphasis">Ngày sinh: 25/03/2003</small><br>
                            <small class="text-light-emphasis">MSSV: 21103100342</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 small">&copy; <?= date('Y') ?> <?= htmlspecialchars($config['site_name']) ?>. Tất cả quyền được bảo lưu.</p>
                </div>
                <div class="col-md-6 text-end">
                    <small class="text-light-emphasis">
                        Thiết kế bởi: Hoàng Quốc Việt
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?= $config['base_url'] ?>/js/script.js"></script>
</body>
</html>
