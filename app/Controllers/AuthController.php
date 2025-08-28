<?php
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/CartItem.php';
require_once __DIR__ . '/../Helpers/SessionHelper.php';
require_once __DIR__ . '/../Helpers/Validator.php';

class AuthController
{
    private $pdo;
    private $userModel;
    private $cartModel;
    private $config;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
        $this->cartModel = new CartItem($pdo);
        $this->config = include __DIR__ . '/../../config/config.php';
    }

    public function showLogin()
    {
        if (SessionHelper::isLoggedIn()) {
            $this->redirect('/');
            return;
        }

        $data = ['title' => 'Đăng nhập', 'config' => $this->config, 'pdo' => $this->pdo];
        $this->render('auth/login', $data);
    }

    public function login()
    {
        if (SessionHelper::isLoggedIn()) {
            $this->redirect('/');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login');
            return;
        }

        $usernameOrEmail = Validator::sanitizeInput($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($usernameOrEmail) || empty($password)) {
            SessionHelper::setFlash('error', 'Vui lòng nhập đầy đủ thông tin');
            $this->redirect('/login');
            return;
        }

        $result = $this->userModel->authenticate($usernameOrEmail, $password);

        if ($result['success']) {
            $user = $result['user'];
            SessionHelper::set('user_id', $user['id']);
            SessionHelper::set('username', $user['username']);
            SessionHelper::set('full_name', $user['full_name']);

            // Migrate session cart to user cart
            $sessionId = SessionHelper::getSessionId();
            $this->cartModel->migrateSessionCart($sessionId, $user['id']);

            SessionHelper::setFlash('success', 'Đăng nhập thành công!');
            $this->redirect('/');
        } else {
            SessionHelper::setFlash('error', $result['error']);
            $this->redirect('/login');
        }
    }

    public function showRegister()
    {
        if (SessionHelper::isLoggedIn()) {
            $this->redirect('/');
            return;
        }

        $data = ['title' => 'Đăng ký', 'config' => $this->config, 'pdo' => $this->pdo];
        $this->render('auth/register', $data);
    }

    public function register()
    {
        if (SessionHelper::isLoggedIn()) {
            $this->redirect('/');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/register');
            return;
        }

        $data = [
            'full_name' => Validator::sanitizeInput($_POST['full_name'] ?? ''),
            'username' => Validator::sanitizeInput($_POST['username'] ?? ''),
            'email' => Validator::sanitizeInput($_POST['email'] ?? ''),
            'phone' => Validator::sanitizeInput($_POST['phone'] ?? ''),
            'address' => Validator::sanitizeInput($_POST['address'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'confirm_password' => $_POST['confirm_password'] ?? ''
        ];

        $result = $this->userModel->create($data);

        if ($result['success']) {
            SessionHelper::setFlash('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
            $this->redirect('/login');
        } else {
            SessionHelper::setFlash('error', implode('<br>', $result['errors']));
            SessionHelper::set('old_data', $data);
            $this->redirect('/register');
        }
    }

    public function logout()
    {
        SessionHelper::destroy();
        $this->redirect('/');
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
}
?>
