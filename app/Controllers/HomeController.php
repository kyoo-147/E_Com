<?php
require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../Helpers/SessionHelper.php';

class HomeController
{
    private $pdo;
    private $productModel;
    private $config;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->productModel = new Product($pdo);
        $this->config = include __DIR__ . '/../../config/config.php';
    }

    public function index()
    {
        // Get products by group
        $productGroups = $this->productModel->getByGroup();
        
        // Get all products for general display
        $allProducts = $this->productModel->getAll(12);

                $data = [
            'title' => 'Trang chủ',
            'productGroups' => $productGroups,
            'allProducts' => $allProducts,
            'productModel' => $this->productModel,
            'config' => $this->config,
            'pdo' => $this->pdo
        ];

        $this->render('home', $data);
    }

    public function search()
    {
        $keyword = $_GET['q'] ?? '';
        $products = [];

        if (!empty($keyword)) {
            $products = $this->productModel->search($keyword);
        }

                $data = [
            'title' => 'Tìm kiếm: ' . $keyword,
            'products' => $products,
            'keyword' => $keyword,
            'config' => $this->config,
            'pdo' => $this->pdo
        ];

        $this->render('search', $data);
    }

    private function render($view, $data = [])
    {
        extract($data);
        include __DIR__ . '/../Views/' . $view . '.php';
    }
}
?>
