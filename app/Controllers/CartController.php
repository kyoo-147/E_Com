<?php
require_once __DIR__ . '/../Models/CartItem.php';
require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../Helpers/SessionHelper.php';

class CartController
{
    private $pdo;
    private $cartModel;
    private $productModel;
    private $config;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->cartModel = new CartItem($pdo);
        $this->productModel = new Product($pdo);
        $this->config = include __DIR__ . '/../../config/config.php';
    }

    public function index()
    {
        $userId = SessionHelper::getUserId();
        $sessionId = SessionHelper::getSessionId();

        $cartItems = $this->cartModel->getCartItems($userId, $sessionId);
        $cartTotal = $this->cartModel->getCartTotal($userId, $sessionId);

        $data = [
            'title' => 'Giỏ hàng',
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal,
            'productModel' => $this->productModel,
            'config' => $this->config,
            'pdo' => $this->pdo
        ];

        $this->render('cart', $data);
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);

        if ($productId <= 0 || $quantity <= 0) {
            $this->jsonResponse(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
            return;
        }

        $userId = SessionHelper::getUserId();
        $sessionId = SessionHelper::getSessionId();

        $result = $this->cartModel->addItem($productId, $quantity, $userId, $sessionId);

        if ($result['success']) {
            $cartCount = $this->cartModel->getCartCount($userId, $sessionId);
            $this->jsonResponse([
                'success' => true, 
                'message' => 'Đã thêm sản phẩm vào giỏ hàng',
                'cartCount' => $cartCount
            ]);
        } else {
            $this->jsonResponse(['success' => false, 'message' => $result['error']]);
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        $itemId = (int)($_POST['item_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);

        if ($itemId <= 0) {
            $this->jsonResponse(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
            return;
        }

        $userId = SessionHelper::getUserId();
        $sessionId = SessionHelper::getSessionId();

        $result = $this->cartModel->updateQuantity($itemId, $quantity, $userId, $sessionId);

        if ($result['success']) {
            $cartCount = $this->cartModel->getCartCount($userId, $sessionId);
            $cartTotal = $this->cartModel->getCartTotal($userId, $sessionId);
            
            $this->jsonResponse([
                'success' => true, 
                'message' => 'Đã cập nhật giỏ hàng',
                'cartCount' => $cartCount,
                'cartTotal' => $this->productModel->formatPrice($cartTotal)
            ]);
        } else {
            $this->jsonResponse(['success' => false, 'message' => $result['error']]);
        }
    }

    public function remove()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        $itemId = (int)($_POST['item_id'] ?? 0);

        if ($itemId <= 0) {
            $this->jsonResponse(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
            return;
        }

        $userId = SessionHelper::getUserId();
        $sessionId = SessionHelper::getSessionId();

        $result = $this->cartModel->removeItem($itemId, $userId, $sessionId);

        if ($result['success']) {
            $cartCount = $this->cartModel->getCartCount($userId, $sessionId);
            $cartTotal = $this->cartModel->getCartTotal($userId, $sessionId);
            
            $this->jsonResponse([
                'success' => true, 
                'message' => 'Đã xóa sản phẩm khỏi giỏ hàng',
                'cartCount' => $cartCount,
                'cartTotal' => $this->productModel->formatPrice($cartTotal)
            ]);
        } else {
            $this->jsonResponse(['success' => false, 'message' => $result['error']]);
        }
    }

    public function clear()
    {
        $userId = SessionHelper::getUserId();
        $sessionId = SessionHelper::getSessionId();

        $result = $this->cartModel->clearCart($userId, $sessionId);

        if ($result['success']) {
            SessionHelper::setFlash('success', 'Đã xóa tất cả sản phẩm khỏi giỏ hàng');
        } else {
            SessionHelper::setFlash('error', 'Có lỗi xảy ra');
        }

        $this->redirect('/cart');
    }

    public function getCount()
    {
        $userId = SessionHelper::getUserId();
        $sessionId = SessionHelper::getSessionId();
        $count = $this->cartModel->getCartCount($userId, $sessionId);
        
        $this->jsonResponse(['count' => $count]);
    }

    private function render($view, $data = [])
    {
        extract($data);
        include __DIR__ . '/../Views/' . $view . '.php';
    }

    private function redirect($url)
    {
        $config = include __DIR__ . '/../../config/config.php';
        $baseUrl = rtrim($config['base_url'], '/');
        header("Location: $baseUrl$url");
        exit;
    }

    private function jsonResponse($data)
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
?>
