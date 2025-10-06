<?php
/**
 * CartController - Controller xử lý giỏ hàng
 */

require_once 'Model/CartModel.php';
require_once 'Model/ProductModel.php';

class CartController {
    
    private $cartModel;
    private $productModel;
    
    public function __construct() {
        $this->cartModel = new CartModel();
        $this->productModel = new ProductModel();
    }
    
    /**
     * Hiển thị trang giỏ hàng
     */
    public function index() {
        // Lấy danh sách sản phẩm trong giỏ hàng
        $cartItems = $this->cartModel->getCartItems();
        $totalAmount = $this->cartModel->getTotalAmount();
        $totalItems = $this->cartModel->getTotalItems();
        
        // Hiển thị view giỏ hàng
        $this->render('cart', [
            'cartItems' => $cartItems,
            'totalAmount' => $totalAmount,
            'totalItems' => $totalItems,
            'title' => 'Giỏ hàng - Shopping MVC'
        ]);
    }
    
    /**
     * Thêm sản phẩm vào giỏ hàng
     */
    public function addToCart() {
        // Lấy thông tin từ form
        $productId = $_POST['product_id'] ?? null;
        $quantity = $_POST['quantity'] ?? 1;
        
        if (!$productId) {
            // Nếu không có ID sản phẩm, chuyển về trang chủ
            header('Location: index.php?action=home');
            exit;
        }
        
        // Kiểm tra sản phẩm có tồn tại không
        $product = $this->productModel->getProductById($productId);
        if (!$product) {
            header('Location: index.php?action=home');
            exit;
        }
        
        // Thêm vào giỏ hàng
        $this->cartModel->addToCart($productId, $quantity);
        
        // Chuyển về trang trước đó hoặc trang chủ
        $redirect = $_POST['redirect'] ?? 'home';
        header("Location: index.php?action={$redirect}");
        exit;
    }
    
    /**
     * Xóa sản phẩm khỏi giỏ hàng
     */
    public function removeFromCart() {
        // Lấy ID sản phẩm từ URL
        $productId = $_GET['id'] ?? null;
        
        if (!$productId) {
            // Nếu không có ID, chuyển về giỏ hàng
            header('Location: index.php?action=cart');
            exit;
        }
        
        // Xóa khỏi giỏ hàng
        $this->cartModel->removeFromCart($productId);
        
        // Chuyển về trang giỏ hàng
        header('Location: index.php?action=cart');
        exit;
    }
    
    /**
     * Cập nhật số lượng sản phẩm trong giỏ hàng
     */
    public function updateQuantity() {
        // Lấy thông tin từ form
        $productId = $_POST['product_id'] ?? null;
        $quantity = $_POST['quantity'] ?? 0;
        
        if (!$productId) {
            header('Location: index.php?action=cart');
            exit;
        }
        
        // Cập nhật số lượng
        $this->cartModel->updateQuantity($productId, $quantity);
        
        // Chuyển về trang giỏ hàng
        header('Location: index.php?action=cart');
        exit;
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
