<?php
// Include layout
include 'View/layout.php';
?>

<div class="page-title">
    <h1>💳 Thanh toán</h1>
    <p>Vui lòng điền thông tin để hoàn tất đơn hàng</p>
</div>

<?php if (isset($_GET['error']) && $_GET['error'] === 'missing_info'): ?>
    <div class="error-message">
        ⚠️ Vui lòng điền đầy đủ thông tin bắt buộc!
    </div>
<?php endif; ?>

<?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>
    <div class="success-message">
        ✅ Thanh toán thành công! Cảm ơn bạn đã mua hàng.
    </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <!-- Form thanh toán -->
    <div class="checkout-form">
        <h2 style="color: #2c3e50; margin-bottom: 1.5rem;">📝 Thông tin khách hàng</h2>
        
        <form method="POST" action="index.php?action=process_checkout">
            <div class="form-group">
                <label for="customer_name">Họ và tên *</label>
                <input type="text" 
                       id="customer_name" 
                       name="customer_name" 
                       required 
                       placeholder="Nhập họ và tên của bạn">
            </div>
            
            <div class="form-group">
                <label for="customer_email">Email *</label>
                <input type="email" 
                       id="customer_email" 
                       name="customer_email" 
                       required 
                       placeholder="example@email.com">
            </div>
            
            <div class="form-group">
                <label for="customer_phone">Số điện thoại *</label>
                <input type="tel" 
                       id="customer_phone" 
                       name="customer_phone" 
                       required 
                       placeholder="0123456789">
            </div>
            
            <div class="form-group">
                <label for="customer_address">Địa chỉ giao hàng *</label>
                <textarea id="customer_address" 
                          name="customer_address" 
                          rows="4" 
                          required 
                          placeholder="Nhập địa chỉ chi tiết để giao hàng"></textarea>
            </div>
            
            <div class="form-group">
                <label for="payment_method">Phương thức thanh toán</label>
                <select id="payment_method" name="payment_method" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="cod">💵 Thanh toán khi nhận hàng (COD)</option>
                    <option value="bank_transfer">🏦 Chuyển khoản ngân hàng</option>
                    <option value="credit_card">💳 Thẻ tín dụng</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-success" style="width: 100%; font-size: 1.1rem; padding: 1rem;">
                💳 Xác nhận thanh toán
            </button>
        </form>
    </div>
    
    <!-- Tóm tắt đơn hàng -->
    <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); height: fit-content;">
        <h2 style="color: #2c3e50; margin-bottom: 1.5rem;">📋 Tóm tắt đơn hàng</h2>
        
        <div style="margin-bottom: 1.5rem;">
            <h3 style="color: #7f8c8d; margin-bottom: 1rem;">Sản phẩm (<?php echo $totalItems; ?> món)</h3>
            <?php foreach ($cartItems as $item): ?>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid #eee;">
                    <div>
                        <div style="font-weight: bold;"><?php echo htmlspecialchars($item['name']); ?></div>
                        <div style="font-size: 0.9rem; color: #7f8c8d;">x<?php echo $item['quantity']; ?></div>
                    </div>
                    <div style="font-weight: bold; color: #e74c3c;">
                        <?php echo number_format($item['subtotal']); ?> ₫
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div style="border-top: 2px solid #eee; padding-top: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <span style="font-size: 1.1rem; font-weight: bold;">Tạm tính:</span>
                <span style="font-size: 1.1rem; font-weight: bold;"><?php echo number_format($totalAmount); ?> ₫</span>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <span style="color: #7f8c8d;">Phí vận chuyển:</span>
                <span style="color: #27ae60;">Miễn phí</span>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 1.3rem; font-weight: bold; color: #e74c3c;">
                <span>Tổng cộng:</span>
                <span><?php echo number_format($totalAmount); ?> ₫</span>
            </div>
        </div>
        
        <div style="margin-top: 1.5rem; padding: 1rem; background: #f8f9fa; border-radius: 5px; font-size: 0.9rem; color: #7f8c8d;">
            <strong>💡 Lưu ý:</strong> Đây là project demo, không có thanh toán thực tế. 
            Thông tin sẽ được lưu trong session và hiển thị trang thành công.
        </div>
    </div>
</div>

<!-- Thông tin bổ sung -->
<div style="background: #fff3cd; padding: 1.5rem; border-radius: 10px; margin-top: 2rem; border-left: 4px solid #ffc107;">
    <h3 style="color: #856404; margin-bottom: 1rem;">ℹ️ Thông tin thanh toán</h3>
    <ul style="margin-left: 1.5rem; color: #856404;">
        <li><strong>COD:</strong> Thanh toán bằng tiền mặt khi nhận hàng</li>
        <li><strong>Chuyển khoản:</strong> Chuyển khoản trước, giao hàng sau</li>
        <li><strong>Thẻ tín dụng:</strong> Thanh toán online bằng thẻ</li>
        <li><strong>Miễn phí vận chuyển:</strong> Áp dụng cho tất cả đơn hàng</li>
    </ul>
</div>
