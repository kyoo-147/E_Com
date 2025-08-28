<?php
require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../Helpers/SessionHelper.php';

class ProductController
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

    public function detail($id)
    {
        $product = $this->productModel->findById($id);

        if (!$product) {
            $this->redirect('/');
            return;
        }

        // Get related products (same group)
        $relatedProducts = $this->productModel->getAll(4, $product['group_type']);
        // Remove current product from related products
        $relatedProducts = array_filter($relatedProducts, function($p) use ($id) {
            return $p['id'] != $id;
        });

                $data = [
            'title' => $product['name'],
            'product' => $product,
            'relatedProducts' => array_slice($relatedProducts, 0, 3),
            'productModel' => $this->productModel,
            'config' => $this->config,
            'pdo' => $this->pdo
        ];

        $this->render('product_detail', $data);
    }

    public function category($groupType)
    {
        $validGroups = ['burger', 'ga_ran', 'pizza', 'do_uong', 'trang_mieng', 'combo'];
        
        if (!in_array($groupType, $validGroups)) {
            $this->redirect('/');
            return;
        }

        $products = $this->productModel->getAll(null, $groupType);
        $groupName = $this->productModel->getGroupDisplayName($groupType);

                $data = [
            'title' => $groupName,
            'products' => $products,
            'groupType' => $groupType,
            'groupName' => $groupName,
            'productModel' => $this->productModel,
            'config' => $this->config,
            'pdo' => $this->pdo
        ];

        $this->render('category', $data);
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
