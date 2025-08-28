<?php
$config = include __DIR__ . '/../../../config/config.php';
?>

<!-- Collapsible Left Menu -->
<div class="left-menu-container" id="leftMenuContainer">
    <!-- Toggle Button for Mobile -->
    <button class="btn btn-primary left-menu-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#leftMenuCollapse" aria-expanded="false" aria-controls="leftMenuCollapse">
        <i class="bi bi-list"></i> Menu
    </button>
    
    <!-- Menu Content -->
    <div class="collapse d-lg-block" id="leftMenuCollapse">
        <div class="left-menu bg-light h-100">
            <!-- Menu Toggle for Desktop -->
            <div class="menu-header d-none d-lg-flex justify-content-between align-items-center p-3 border-bottom">
                <h6 class="mb-0 text-primary fw-bold menu-title">FastFood Store</h6>
                <button class="btn btn-sm btn-outline-primary menu-toggle-btn" id="desktopMenuToggle">
                    <i class="bi bi-chevron-left"></i>
                </button>
            </div>
            
            <div class="menu-content p-3">
                <div class="list-group list-group-flush">
                    <a href="<?= $config['base_url'] ?>/" class="list-group-item list-group-item-action left-menu-item">
                        <i class="bi bi-house-door menu-icon"></i> 
                        <span class="menu-text">Trang chủ</span>
                    </a>
                    
                    <div class="accordion accordion-flush" id="categoryAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed left-menu-item" type="button" data-bs-toggle="collapse" data-bs-target="#categoriesCollapse" aria-expanded="false" aria-controls="categoriesCollapse">
                                    <i class="bi bi-list menu-icon"></i> 
                                    <span class="menu-text">Thực đơn</span>
                                </button>
                            </h2>
                            <div id="categoriesCollapse" class="accordion-collapse collapse" data-bs-parent="#categoryAccordion">
                                <div class="accordion-body p-0">
                                    <a href="<?= $config['base_url'] ?>/category/burger" class="list-group-item list-group-item-action ps-4 left-menu-subitem">
                                        <i class="bi bi-circle menu-icon"></i> 
                                        <span class="menu-text">Burger</span>
                                    </a>
                                    <a href="<?= $config['base_url'] ?>/category/ga_ran" class="list-group-item list-group-item-action ps-4 left-menu-subitem">
                                        <i class="bi bi-egg-fried menu-icon"></i> 
                                        <span class="menu-text">Gà rán</span>
                                    </a>
                                    <a href="<?= $config['base_url'] ?>/category/pizza" class="list-group-item list-group-item-action ps-4 left-menu-subitem">
                                        <i class="bi bi-disc menu-icon"></i> 
                                        <span class="menu-text">Pizza</span>
                                    </a>
                                    <a href="<?= $config['base_url'] ?>/category/do_uong" class="list-group-item list-group-item-action ps-4 left-menu-subitem">
                                        <i class="bi bi-cup-straw menu-icon"></i> 
                                        <span class="menu-text">Đồ uống</span>
                                    </a>
                                    <a href="<?= $config['base_url'] ?>/category/trang_mieng" class="list-group-item list-group-item-action ps-4 left-menu-subitem">
                                        <i class="bi bi-cake2 menu-icon"></i> 
                                        <span class="menu-text">Tráng miệng</span>
                                    </a>
                                    <a href="<?= $config['base_url'] ?>/category/combo" class="list-group-item list-group-item-action ps-4 left-menu-subitem">
                                        <i class="bi bi-box2-heart menu-icon"></i> 
                                        <span class="menu-text">Combo tiết kiệm</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <a href="<?= $config['base_url'] ?>/cart" class="list-group-item list-group-item-action left-menu-item">
                        <i class="bi bi-cart menu-icon"></i> 
                        <span class="menu-text">Giỏ hàng</span>
                    </a>
                    
                    <?php if (SessionHelper::isLoggedIn()): ?>
                        <a href="<?= $config['base_url'] ?>/logout" class="list-group-item list-group-item-action left-menu-item">
                            <i class="bi bi-box-arrow-right menu-icon"></i> 
                            <span class="menu-text">Đăng xuất</span>
                        </a>
                    <?php else: ?>
                        <a href="<?= $config['base_url'] ?>/login" class="list-group-item list-group-item-action left-menu-item">
                            <i class="bi bi-box-arrow-in-right menu-icon"></i> 
                            <span class="menu-text">Đăng nhập</span>
                        </a>
                        <a href="<?= $config['base_url'] ?>/register" class="list-group-item list-group-item-action left-menu-item">
                            <i class="bi bi-person-plus menu-icon"></i> 
                            <span class="menu-text">Đăng ký</span>
                        </a>
                    <?php endif; ?>
                    
                    <a href="<?= $config['base_url'] ?>/contact" class="list-group-item list-group-item-action left-menu-item">
                        <i class="bi bi-telephone menu-icon"></i> 
                        <span class="menu-text">Đặt hàng</span>
                    </a>
                </div>
                
                <!-- Quick Info -->
                <div class="mt-4 p-3 bg-primary bg-gradient text-white rounded quick-info">
                    <h6><i class="bi bi-clock menu-icon"></i> <span class="menu-text">Giờ phục vụ</span></h6>
                    <small class="menu-text">
                        <strong>6:00 - 23:00</strong> hàng ngày<br>
                        Hotline: <strong>1900-FOOD</strong><br>
                        Giao hàng trong <strong>30 phút</strong>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const desktopToggle = document.getElementById('desktopMenuToggle');
    const leftMenuContainer = document.getElementById('leftMenuContainer');
    const menuTexts = document.querySelectorAll('.menu-text');
    const menuTitle = document.querySelector('.menu-title');
    const quickInfo = document.querySelector('.quick-info');
    const mainContent = document.querySelector('.col-lg-9.col-md-8');
    const leftMenuCol = document.querySelector('.col-lg-3.col-md-4');
    let isCollapsed = false;

    if (desktopToggle) {
        desktopToggle.addEventListener('click', function() {
            isCollapsed = !isCollapsed;
            
            if (isCollapsed) {
                // Thu gọn menu
                leftMenuContainer.classList.add('collapsed');
                leftMenuCol.classList.remove('col-lg-3', 'col-md-4');
                leftMenuCol.classList.add('col-lg-1', 'col-md-1');
                if (mainContent) {
                    mainContent.classList.remove('col-lg-9', 'col-md-8');
                    mainContent.classList.add('col-lg-11', 'col-md-11');
                }
                
                // Ẩn text
                menuTexts.forEach(text => text.style.display = 'none');
                if (menuTitle) menuTitle.style.display = 'none';
                if (quickInfo) quickInfo.style.display = 'none';
                
                desktopToggle.innerHTML = '<i class="bi bi-chevron-right"></i>';
                
                // Thu gọn accordion nếu đang mở
                const accordion = document.getElementById('categoriesCollapse');
                if (accordion && accordion.classList.contains('show')) {
                    accordion.classList.remove('show');
                }
                
            } else {
                // Mở rộng menu
                leftMenuContainer.classList.remove('collapsed');
                leftMenuCol.classList.remove('col-lg-1', 'col-md-1');
                leftMenuCol.classList.add('col-lg-3', 'col-md-4');
                if (mainContent) {
                    mainContent.classList.remove('col-lg-11', 'col-md-11');
                    mainContent.classList.add('col-lg-9', 'col-md-8');
                }
                
                // Hiện text
                setTimeout(() => {
                    menuTexts.forEach(text => text.style.display = 'inline');
                    if (menuTitle) menuTitle.style.display = 'block';
                    if (quickInfo) quickInfo.style.display = 'block';
                }, 200);
                
                desktopToggle.innerHTML = '<i class="bi bi-chevron-left"></i>';
            }
        });
    }
});
</script>

<style>
.left-menu-container {
    transition: all 0.3s ease;
    position: relative;
}

.left-menu {
    height: 100vh;
    overflow-y: auto;
    position: sticky;
    top: 0;
    border-right: 1px solid #dee2e6;
}

.left-menu-container.collapsed .left-menu {
    width: 80px;
}

.left-menu-container.collapsed .menu-content {
    padding: 1rem 0.5rem !important;
}

.left-menu-container.collapsed .list-group-item {
    text-align: center;
    padding: 0.75rem 0.5rem !important;
    justify-content: center;
}

.left-menu-container.collapsed .accordion-button {
    padding: 0.75rem 0.5rem !important;
    text-align: center;
    justify-content: center;
}

.left-menu-container.collapsed .menu-header {
    justify-content: center !important;
    padding: 1rem 0.5rem !important;
}

.left-menu-container.collapsed .left-menu-subitem {
    display: none;
}

.menu-icon {
    min-width: 20px;
    margin-right: 8px;
}

.left-menu-container.collapsed .menu-icon {
    margin-right: 0;
}

.menu-text {
    transition: opacity 0.3s ease;
}

.left-menu-toggle {
    position: fixed;
    top: 10px;
    left: 10px;
    z-index: 1050;
    border-radius: 0.375rem;
}

.menu-toggle-btn {
    border: none;
    background: transparent;
    color: #0d6efd;
    padding: 0.25rem 0.5rem;
    transition: transform 0.3s ease;
}

.menu-toggle-btn:hover {
    background-color: rgba(13, 110, 253, 0.1);
}

@media (max-width: 991.98px) {
    .left-menu-container {
        position: relative;
    }
    
    .left-menu {
        position: absolute;
        top: 50px;
        left: 0;
        z-index: 1040;
        width: 280px;
        max-height: calc(100vh - 60px);
        border-radius: 0.375rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
}

/* Smooth transitions */
.col-lg-3, .col-lg-9, .col-lg-1, .col-lg-11,
.col-md-4, .col-md-8, .col-md-1, .col-md-11 {
    transition: flex 0.3s ease, max-width 0.3s ease;
}
</style>
