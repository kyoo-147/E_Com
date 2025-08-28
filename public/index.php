<?php
// Main Router - index.php

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();

// Load configuration
$config = include __DIR__ . '/../config/config.php';

// Database connection
try {
    $pdo = new PDO(
        "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4",
        $config['db_user'],
        $config['db_pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Load helpers
require_once __DIR__ . '/../app/Helpers/SessionHelper.php';
require_once __DIR__ . '/../app/Helpers/Validator.php';
require_once __DIR__ . '/../app/Helpers/ImageHelper.php';

// Load controllers
require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/ProductController.php';
require_once __DIR__ . '/../app/Controllers/ContactController.php';
require_once __DIR__ . '/../app/Controllers/CartController.php';

// Get the requested URI
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';

// Get the route from URI
$route = parse_url($requestUri, PHP_URL_PATH);

// Normalize route
if (empty($route) || $route === '/index.php') {
    $route = '/';
}

// Remove trailing slash except for root
if ($route !== '/' && substr($route, -1) === '/') {
    $route = rtrim($route, '/');
}

// Initialize controllers
$homeController = new HomeController($pdo);
$authController = new AuthController($pdo);
$productController = new ProductController($pdo);
$contactController = new ContactController($pdo);
$cartController = new CartController($pdo);

// Simple routing
switch ($route) {
    case '/':
    case '/index.php':
        $homeController->index();
        break;
    
    case '/search':
    
    // Authentication routes
    case '/login':
    case '/auth/login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $authController->login();
        } else {
            $authController->showLogin();
        }
        break;
    
    case '/register':
    case '/auth/register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $authController->register();
        } else {
            $authController->showRegister();
        }
        break;
    
    case '/logout':
    case '/auth/logout':
        $authController->logout();
        break;
    
    // Product routes
    case (preg_match('/^\/product\/(\d+)$/', $route, $matches) ? true : false):
        $productId = $matches[1];
        $productController->detail($productId);
        break;
    
    case (preg_match('/^\/category\/(.+)$/', $route, $matches) ? true : false):
        $groupType = $matches[1];
        $productController->category($groupType);
        break;
    
    // Contact routes
    case '/contact':
        $contactController->index();
        break;
    
    case '/contact/send':
        $contactController->send();
        break;
    
    // Cart routes
    case '/cart':
        $cartController->index();
        break;
    
    case '/cart/add':
        $cartController->add();
        break;
    
    case '/cart/update':
        $cartController->update();
        break;
    
    case '/cart/remove':
        $cartController->remove();
        break;
    
    case '/cart/clear':
        $cartController->clear();
        break;
    
    case '/cart/count':
        $cartController->getCount();
        break;
    
    // Default 404 handler
    default:
        http_response_code(404);
        $title = 'Trang không tìm thấy';
        $config = include __DIR__ . '/../config/config.php';
        include __DIR__ . '/../app/Views/404.php';
        break;
}
?>
