<?php
$config = include __DIR__ . '/../../../config/config.php';
?>

<!-- Left Menu -->
<div class="left-menu bg-light h-100 p-3">
    <div class="list-group list-group-flush">
        <a href="<?= $config['base_url'] ?>/" class="list-group-item list-group-item-action left-menu-item">
            <i class="bi bi-house-door"></i> Trang chủ
        </a>
        
        <div class="accordion accordion-flush" id="categoryAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed left-menu-item" type="button" data-bs-toggle="collapse" data-bs-target="#categoriesCollapse" aria-expanded="false" aria-controls="categoriesCollapse">
                        <i class="bi bi-list"></i> Thực đơn
                    </button>
                </h2>
                <div id="categoriesCollapse" class="accordion-collapse collapse" data-bs-parent="#categoryAccordion">
                    <div class="accordion-body p-0">
                        <a href="<?= $config['base_url'] ?>/category/burger" class="list-group-item list-group-item-action ps-4 left-menu-subitem">
                            <i class="bi bi-circle"></i> Burger
                        </a>
                        <a href="<?= $config['base_url'] ?>/category/ga_ran" class="list-group-item list-group-item-action ps-4 left-menu-subitem">
                            <i class="bi bi-egg-fried"></i> Gà rán
                        </a>
                        <a href="<?= $config['base_url'] ?>/category/pizza" class="list-group-item list-group-item-action ps-4 left-menu-subitem">
                            <i class="bi bi-disc"></i> Pizza
                        </a>
                        <a href="<?= $config['base_url'] ?>/category/do_uong" class="list-group-item list-group-item-action ps-4 left-menu-subitem">
                            <i class="bi bi-cup-straw"></i> Đồ uống
                        </a>
                        <a href="<?= $config['base_url'] ?>/category/trang_mieng" class="list-group-item list-group-item-action ps-4 left-menu-subitem">
                            <i class="bi bi-cake2"></i> Tráng miệng
                        </a>
                        <a href="<?= $config['base_url'] ?>/category/combo" class="list-group-item list-group-item-action ps-4 left-menu-subitem">
                            <i class="bi bi-box2-heart"></i> Combo tiết kiệm
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <a href="<?= $config['base_url'] ?>/cart" class="list-group-item list-group-item-action left-menu-item">
            <i class="bi bi-cart"></i> Giỏ hàng
        </a>
        
        <?php if (SessionHelper::isLoggedIn()): ?>
            <a href="<?= $config['base_url'] ?>/logout" class="list-group-item list-group-item-action left-menu-item">
                <i class="bi bi-box-arrow-right"></i> Đăng xuất
            </a>
        <?php else: ?>
            <a href="<?= $config['base_url'] ?>/login" class="list-group-item list-group-item-action left-menu-item">
                <i class="bi bi-box-arrow-in-right"></i> Đăng nhập
            </a>
            <a href="<?= $config['base_url'] ?>/register" class="list-group-item list-group-item-action left-menu-item">
                <i class="bi bi-person-plus"></i> Đăng ký
            </a>
        <?php endif; ?>
        
        <a href="<?= $config['base_url'] ?>/contact" class="list-group-item list-group-item-action left-menu-item">
            <i class="bi bi-telephone"></i> Đặt hàng
        </a>
    </div>
    
    <!-- Quick Info -->
    <div class="mt-4 p-3 bg-primary bg-gradient text-white rounded">
        <h6><i class="bi bi-clock"></i> Giờ phục vụ</h6>
        <small>
            <strong>6:00 - 23:00</strong> hàng ngày<br>
            Hotline: <strong>1900-FOOD</strong><br>
            Giao hàng trong <strong>30 phút</strong>
        </small>
    </div>
</div>
