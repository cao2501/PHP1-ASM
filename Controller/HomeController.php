<?php
/**
 * HomeController - Controller xử lý trang chủ
 * Hiển thị danh sách sản phẩm
 */

require_once 'Model/ProductModel.php';

class HomeController {
    
    private $productModel;
    
    public function __construct() {
        $this->productModel = new ProductModel();
    }
    
    /**
     * Hiển thị trang chủ với danh sách sản phẩm
     */
    public function index() {
        // Lấy tất cả sản phẩm
        $products = $this->productModel->getAllProducts();
        
        // Hiển thị view trang chủ
        $this->render('home', [
            'products' => $products,
            'title' => 'Trang chủ - Shopping MVC'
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
