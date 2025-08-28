<?php
require_once __DIR__ . '/../../Helpers/SessionHelper.php';
require_once __DIR__ . '/../../Models/CartItem.php';

SessionHelper::start();
// $config được truyền từ controller

// Get cart count
$cartCount = 0;
if (isset($pdo)) {
    $cartModel = new CartItem($pdo);
    $userId = SessionHelper::getUserId();
    $sessionId = SessionHelper::getSessionId();
    $cartCount = $cartModel->getCartCount($userId, $sessionId);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Shop Online') ?> - <?= htmlspecialchars($config['site_name']) ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= $config['base_url'] ?>/css/style.css">
</head>
<body>
    <!-- Banner -->
    <div class="banner bg-primary text-white py-3">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="h3 mb-0">
                        <i class="bi bi-cup-hot"></i>
                        <?= htmlspecialchars($config['site_name']) ?>
                    </h1>
                    <p class="mb-0 small">Giao đồ ăn nhanh chất lượng - Nóng hổi, ngon miệng!</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-flex justify-content-end align-items-center gap-3">
                        <?php if (SessionHelper::isLoggedIn()): ?>
                            <span class="small">Xin chào, <strong><?= htmlspecialchars(SessionHelper::get('full_name')) ?></strong></span>
                            <a href="<?= $config['base_url'] ?>/logout" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-box-arrow-right"></i> Đăng xuất
                            </a>
                        <?php else: ?>
                            <a href="<?= $config['base_url'] ?>/login" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-box-arrow-in-right"></i> Đăng nhập
                            </a>
                            <a href="<?= $config['base_url'] ?>/register" class="btn btn-light btn-sm">
                                <i class="bi bi-person-plus"></i> Đăng ký
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Menu -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="topNavbar">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link top-menu-item" href="<?= $config['base_url'] ?>/">
                            <i class="bi bi-house"></i> Trang chủ
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle top-menu-item" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-list"></i> Thực đơn
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= $config['base_url'] ?>/category/burger">
                                <i class="bi bi-circle"></i> Burger
                            </a></li>
                            <li><a class="dropdown-item" href="<?= $config['base_url'] ?>/category/ga_ran">
                                <i class="bi bi-egg-fried"></i> Gà rán
                            </a></li>
                            <li><a class="dropdown-item" href="<?= $config['base_url'] ?>/category/pizza">
                                <i class="bi bi-disc"></i> Pizza
                            </a></li>
                            <li><a class="dropdown-item" href="<?= $config['base_url'] ?>/category/do_uong">
                                <i class="bi bi-cup-straw"></i> Đồ uống
                            </a></li>
                            <li><a class="dropdown-item" href="<?= $config['base_url'] ?>/category/trang_mieng">
                                <i class="bi bi-cake2"></i> Tráng miệng
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= $config['base_url'] ?>/category/combo">
                                <i class="bi bi-box2-heart"></i> Combo tiết kiệm
                            </a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link top-menu-item" href="<?= $config['base_url'] ?>/contact">
                            <i class="bi bi-telephone"></i> Đặt hàng
                        </a>
                    </li>
                </ul>
                
                <!-- Search Form -->
                <form class="d-flex me-3" method="GET" action="<?= $config['base_url'] ?>/search">
                    <div class="input-group">
                        <input class="form-control" type="search" placeholder="Tìm món ăn, đồ uống..." name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
                
                <!-- Cart -->
                <a href="<?= $config['base_url'] ?>/cart" class="btn btn-outline-primary position-relative">
                    <i class="bi bi-cart"></i> Giỏ hàng
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count">
                        <?= $cartCount ?>
                    </span>
                </a>
            </div>
        </div>
    </nav>
