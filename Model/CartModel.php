<?php
/**
 * CartModel - Model xử lý giỏ hàng
 * Sử dụng session để lưu trữ giỏ hàng
 */

class CartModel {
    
    /**
     * Thêm sản phẩm vào giỏ hàng
     * @param int $productId ID sản phẩm
     * @param int $quantity Số lượng
     * @return bool Thành công hay không
     */
    public function addToCart($productId, $quantity = 1) {
        // Kiểm tra session giỏ hàng
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        // Nếu sản phẩm đã có trong giỏ, tăng số lượng
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] += $quantity;
        } else {
            $_SESSION['cart'][$productId] = $quantity;
        }
        
        return true;
    }
    
    /**
     * Xóa sản phẩm khỏi giỏ hàng
     * @param int $productId ID sản phẩm
     * @return bool Thành công hay không
     */
    public function removeFromCart($productId) {
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            return true;
        }
        return false;
    }
    
    /**
     * Cập nhật số lượng sản phẩm trong giỏ hàng
     * @param int $productId ID sản phẩm
     * @param int $quantity Số lượng mới
     * @return bool Thành công hay không
     */
    public function updateQuantity($productId, $quantity) {
        if ($quantity <= 0) {
            return $this->removeFromCart($productId);
        }
        
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] = $quantity;
            return true;
        }
        return false;
    }
    
    /**
     * Lấy tất cả sản phẩm trong giỏ hàng
     * @return array Danh sách sản phẩm trong giỏ hàng
     */
    public function getCartItems() {
        if (!isset($_SESSION['cart'])) {
            return [];
        }
        
        $cartItems = [];
        $productModel = new ProductModel();
        
        foreach ($_SESSION['cart'] as $productId => $quantity) {
            $product = $productModel->getProductById($productId);
            if ($product) {
                $product['quantity'] = $quantity;
                $product['subtotal'] = $product['price'] * $quantity;
                $cartItems[] = $product;
            }
        }
        
        return $cartItems;
    }
    
    /**
     * Tính tổng tiền giỏ hàng
     * @return int Tổng tiền
     */
    public function getTotalAmount() {
        $cartItems = $this->getCartItems();
        $total = 0;
        
        foreach ($cartItems as $item) {
            $total += $item['subtotal'];
        }
        
        return $total;
    }
    
    /**
     * Đếm tổng số sản phẩm trong giỏ hàng
     * @return int Tổng số sản phẩm
     */
    public function getTotalItems() {
        if (!isset($_SESSION['cart'])) {
            return 0;
        }
        
        $total = 0;
        foreach ($_SESSION['cart'] as $quantity) {
            $total += $quantity;
        }
        
        return $total;
    }
    
    /**
     * Xóa toàn bộ giỏ hàng
     * @return bool Thành công hay không
     */
    public function clearCart() {
        $_SESSION['cart'] = [];
        return true;
    }
}
?>
