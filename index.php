<?php
/**
 * Shopping MVC - File chính của ứng dụng
 * Đây là file entry point, xử lý routing đơn giản
 */

// Bắt đầu session để lưu giỏ hàng
session_start();

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Lấy action từ URL (mặc định là 'home')
$action = $_GET['action'] ?? 'home';

// Routing đơn giản - gọi controller tương ứng
switch ($action) {
    case 'home':
        require_once 'Controller/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;
        
    case 'product':
        require_once 'Controller/ProductController.php';
        $controller = new ProductController();
        $controller->detail();
        break;
        
    case 'cart':
        require_once 'Controller/CartController.php';
        $controller = new CartController();
        $controller->index();
        break;
        
    case 'add_to_cart':
        require_once 'Controller/CartController.php';
        $controller = new CartController();
        $controller->addToCart();
        break;
        
    case 'remove_from_cart':
        require_once 'Controller/CartController.php';
        $controller = new CartController();
        $controller->removeFromCart();
        break;
        
    case 'update_quantity':
        require_once 'Controller/CartController.php';
        $controller = new CartController();
        $controller->updateQuantity();
        break;
        
    case 'checkout':
        require_once 'Controller/CheckoutController.php';
        $controller = new CheckoutController();
        $controller->index();
        break;
        
    case 'process_checkout':
        require_once 'Controller/CheckoutController.php';
        $controller = new CheckoutController();
        $controller->processCheckout();
        break;
        
    case 'checkout_success':
        require_once 'Controller/CheckoutController.php';
        $controller = new CheckoutController();
        $controller->success();
        break;
        
    default:
        // Nếu action không hợp lệ, chuyển về trang chủ
        header('Location: index.php?action=home');
        exit;
}
?>
