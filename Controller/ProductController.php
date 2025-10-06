<?php
/**
 * ProductController - Controller xử lý chi tiết sản phẩm
 */

require_once 'Model/ProductModel.php';

class ProductController {
    
    private $productModel;
    
    public function __construct() {
        $this->productModel = new ProductModel();
    }
    
    /**
     * Hiển thị chi tiết sản phẩm
     */
    public function detail() {
        // Lấy ID sản phẩm từ URL
        $productId = $_GET['id'] ?? null;
        
        if (!$productId) {
            // Nếu không có ID, chuyển về trang chủ
            header('Location: index.php?action=home');
            exit;
        }
        
        // Lấy thông tin sản phẩm
        $product = $this->productModel->getProductById($productId);
        
        if (!$product) {
            // Nếu không tìm thấy sản phẩm, chuyển về trang chủ
            header('Location: index.php?action=home');
            exit;
        }
        
        // Hiển thị view chi tiết sản phẩm
        $this->render('product_detail', [
            'product' => $product,
            'title' => $product['name'] . ' - Shopping MVC'
        ]);
    }
    
    /**
     * Render view với dữ liệu
     * @param string $viewName Tên view
     * @param array $data Dữ liệu truyền vào view
     */
    private function render($viewName, $data = []) {
        // Extract dữ liệu thành biến
        extract($data);
        
        // Include view
        require_once "View/{$viewName}.php";
    }
}
?>
