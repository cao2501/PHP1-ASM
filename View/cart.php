<?php
// Include layout
include 'View/layout.php';
?>

<div class="page-title">
    <h1>🛒 Giỏ hàng của bạn</h1>
    <p>Tổng cộng: <?php echo $totalItems; ?> sản phẩm</p>
</div>

<?php if (empty($cartItems)): ?>
    <div class="empty-state">
        <h2>Giỏ hàng trống</h2>
        <p>Bạn chưa có sản phẩm nào trong giỏ hàng.</p>
        <a href="index.php?action=home" class="btn btn-primary">Tiếp tục mua sắm</a>
    </div>
<?php else: ?>
    <div class="cart-items">
        <?php foreach ($cartItems as $item): ?>
            <div class="cart-item">
                <div class="cart-item-image">
                    📱
                </div>
                
                <div class="cart-item-info">
                    <div class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                    <div class="cart-item-price"><?php echo number_format($item['price']); ?> ₫</div>
                </div>
                
                <div class="cart-item-quantity">
                    <form method="POST" action="index.php?action=update_quantity" style="display: flex; align-items: center; gap: 0.5rem;">
                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                        <label for="quantity_<?php echo $item['id']; ?>">Số lượng:</label>
                        <input type="number" 
                               id="quantity_<?php echo $item['id']; ?>" 
                               name="quantity" 
                               value="<?php echo $item['quantity']; ?>" 
                               min="1" 
                               max="99"
                               class="quantity-input">
                        <button type="submit" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Cập nhật</button>
                    </form>
                </div>
                
                <div class="cart-item-subtotal">
                    <?php echo number_format($item['subtotal']); ?> ₫
                </div>
                
                <div>
                    <a href="index.php?action=remove_from_cart&id=<?php echo $item['id']; ?>" 
                       class="btn btn-danger"
                       onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')">
                        🗑️ Xóa
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="cart-total">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <span style="font-size: 1.2rem; font-weight: bold;">Tổng cộng:</span>
            <span class="cart-total-amount"><?php echo number_format($totalAmount); ?> ₫</span>
        </div>
        
        <div style="display: flex; gap: 1rem; justify-content: flex-end;">
            <a href="index.php?action=home" class="btn btn-secondary">Tiếp tục mua sắm</a>
            <a href="index.php?action=checkout" class="btn btn-success" style="font-size: 1.1rem; padding: 1rem 2rem;">
                💳 Thanh toán
            </a>
        </div>
    </div>
<?php endif; ?>

<!-- Hướng dẫn sử dụng giỏ hàng -->
<div style="background: #e8f4fd; padding: 1.5rem; border-radius: 10px; margin-top: 2rem; border-left: 4px solid #3498db;">
    <h3 style="color: #2c3e50; margin-bottom: 1rem;">💡 Hướng dẫn sử dụng giỏ hàng</h3>
    <ul style="margin-left: 1.5rem; color: #555;">
        <li><strong>Thay đổi số lượng:</strong> Nhập số lượng mới và nhấn "Cập nhật"</li>
        <li><strong>Xóa sản phẩm:</strong> Nhấn nút "Xóa" bên cạnh sản phẩm</li>
        <li><strong>Thanh toán:</strong> Nhấn nút "Thanh toán" để chuyển đến trang thanh toán</li>
        <li><strong>Tiếp tục mua:</strong> Nhấn "Tiếp tục mua sắm" để quay về trang chủ</li>
    </ul>
</div>
