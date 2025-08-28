<?php
require_once __DIR__ . '/../Models/ContactMessage.php';
require_once __DIR__ . '/../Helpers/SessionHelper.php';
require_once __DIR__ . '/../Helpers/Validator.php';

class ContactController
{
    private $pdo;
    private $contactModel;
    private $config;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->contactModel = new ContactMessage($pdo);
        $this->config = include __DIR__ . '/../../config/config.php';
    }

    public function index()
    {
        $data = ['title' => 'Liên hệ', 'config' => $this->config, 'pdo' => $this->pdo];
        $this->render('contact', $data);
    }

    public function send()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/contact');
            return;
        }

        $data = [
            'name' => Validator::sanitizeInput($_POST['name'] ?? ''),
            'email' => Validator::sanitizeInput($_POST['email'] ?? ''),
            'phone' => Validator::sanitizeInput($_POST['phone'] ?? ''),
            'message' => Validator::sanitizeInput($_POST['message'] ?? '')
        ];

        $result = $this->contactModel->create($data);

        if ($result['success']) {
            SessionHelper::setFlash('success', 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm nhất có thể.');
            $this->redirect('/contact');
        } else {
            SessionHelper::setFlash('error', implode('<br>', $result['errors']));
            SessionHelper::set('old_contact_data', $data);
            $this->redirect('/contact');
        }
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
