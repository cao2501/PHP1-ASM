<?php
/**
 * CheckoutController - Controller xử lý thanh toán
 */

require_once 'Model/CartModel.php';

class CheckoutController {
    
    private $cartModel;
    
    public function __construct() {
        $this->cartModel = new CartModel();
    }
    
    /**
     * Hiển thị trang thanh toán
     */
    public function index() {
        // Lấy thông tin giỏ hàng
        $cartItems = $this->cartModel->getCartItems();
        $totalAmount = $this->cartModel->getTotalAmount();
        $totalItems = $this->cartModel->getTotalItems();
        
        // Nếu giỏ hàng trống, chuyển về trang chủ
        if (empty($cartItems)) {
            header('Location: index.php?action=home');
            exit;
        }
        
        // Hiển thị view thanh toán
        $this->render('checkout', [
            'cartItems' => $cartItems,
            'totalAmount' => $totalAmount,
            'totalItems' => $totalItems,
            'title' => 'Thanh toán - Shopping MVC'
        ]);
    }
    
    /**
     * Xử lý thanh toán
     */
    public function processCheckout() {
        // Lấy thông tin từ form
        $customerName = $_POST['customer_name'] ?? '';
        $customerEmail = $_POST['customer_email'] ?? '';
        $customerPhone = $_POST['customer_phone'] ?? '';
        $customerAddress = $_POST['customer_address'] ?? '';
        
        // Kiểm tra dữ liệu đầu vào
        if (empty($customerName) || empty($customerEmail) || empty($customerPhone) || empty($customerAddress)) {
            // Nếu thiếu thông tin, chuyển về trang thanh toán với thông báo lỗi
            header('Location: index.php?action=checkout&error=missing_info');
            exit;
        }
        
        // Lấy thông tin giỏ hàng
        $cartItems = $this->cartModel->getCartItems();
        $totalAmount = $this->cartModel->getTotalAmount();
        
        // Trong thực tế, ở đây bạn sẽ:
        // 1. Lưu đơn hàng vào database
        // 2. Gửi email xác nhận
        // 3. Xử lý thanh toán (ví dụ: chuyển khoản, thẻ tín dụng...)
        
        // Ở đây chúng ta chỉ mô phỏng thành công
        $orderId = 'ORDER_' . date('YmdHis') . '_' . rand(1000, 9999);
        
        // Lưu thông tin đơn hàng vào session để hiển thị
        $_SESSION['last_order'] = [
            'order_id' => $orderId,
            'customer_name' => $customerName,
            'customer_email' => $customerEmail,
            'customer_phone' => $customerPhone,
            'customer_address' => $customerAddress,
            'items' => $cartItems,
            'total_amount' => $totalAmount,
            'order_date' => date('Y-m-d H:i:s')
        ];
        
        // Xóa giỏ hàng sau khi thanh toán thành công
        $this->cartModel->clearCart();
        
        // Chuyển về trang thành công
        header('Location: index.php?action=checkout_success');
        exit;
    }
    
    /**
     * Hiển thị trang thành công
     */
    public function success() {
        // Lấy thông tin đơn hàng vừa tạo
        $order = $_SESSION['last_order'] ?? null;
        
        if (!$order) {
            header('Location: index.php?action=home');
            exit;
        }
        
        // Hiển thị view thành công
        $this->render('checkout_success', [
            'order' => $order,
            'title' => 'Thanh toán thành công - Shopping MVC'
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
