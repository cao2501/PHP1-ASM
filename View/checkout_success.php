<?php
// Include layout
include 'View/layout.php';
?>

<div class="page-title">
    <h1>🎉 Thanh toán thành công!</h1>
    <p>Cảm ơn bạn đã mua hàng tại Shopping MVC</p>
</div>

<div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 2rem;">
    <div style="text-align: center; margin-bottom: 2rem;">
        <div style="font-size: 4rem; margin-bottom: 1rem;">✅</div>
        <h2 style="color: #27ae60; margin-bottom: 1rem;">Đơn hàng đã được xác nhận!</h2>
        <p style="color: #7f8c8d;">Mã đơn hàng: <strong><?php echo $order['order_id']; ?></strong></p>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
        <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px;">
            <h3 style="color: #2c3e50; margin-bottom: 1rem;">👤 Thông tin khách hàng</h3>
            <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
            <p><strong>SĐT:</strong> <?php echo htmlspecialchars($order['customer_phone']); ?></p>
            <p><strong>Địa chỉ:</strong> <?php echo nl2br(htmlspecialchars($order['customer_address'])); ?></p>
        </div>
        
        <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px;">
            <h3 style="color: #2c3e50; margin-bottom: 1rem;">📦 Thông tin đơn hàng</h3>
            <p><strong>Mã đơn:</strong> <?php echo $order['order_id']; ?></p>
            <p><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></p>
            <p><strong>Số sản phẩm:</strong> <?php echo count($order['items']); ?> món</p>
            <p><strong>Tổng tiền:</strong> <span style="color: #e74c3c; font-weight: bold;"><?php echo number_format($order['total_amount']); ?> ₫</span></p>
        </div>
    </div>
    
    <div style="text-align: center;">
        <a href="index.php?action=home" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem; margin-right: 1rem;">
            🏠 Về trang chủ
        </a>
        <a href="index.php?action=cart" class="btn btn-secondary" style="font-size: 1.1rem; padding: 1rem 2rem;">
            🛒 Xem giỏ hàng
        </a>
    </div>
</div>

<!-- Chi tiết sản phẩm đã mua -->
<div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 2rem;">
    <h2 style="color: #2c3e50; margin-bottom: 1.5rem;">📋 Chi tiết sản phẩm đã mua</h2>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa;">
                    <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #dee2e6;">Sản phẩm</th>
                    <th style="padding: 1rem; text-align: center; border-bottom: 2px solid #dee2e6;">Số lượng</th>
                    <th style="padding: 1rem; text-align: right; border-bottom: 2px solid #dee2e6;">Đơn giá</th>
                    <th style="padding: 1rem; text-align: right; border-bottom: 2px solid #dee2e6;">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order['items'] as $item): ?>
                    <tr>
                        <td style="padding: 1rem; border-bottom: 1px solid #dee2e6;">
                            <div style="display: flex; align-items: center;">
                                <div style="width: 50px; height: 50px; background: linear-gradient(45deg, #f0f0f0, #e0e0e0); display: flex; align-items: center; justify-content: center; border-radius: 5px; margin-right: 1rem; font-size: 1.5rem;">
                                    📱
                                </div>
                                <div>
                                    <div style="font-weight: bold;"><?php echo htmlspecialchars($item['name']); ?></div>
                                    <div style="font-size: 0.9rem; color: #7f8c8d;"><?php echo htmlspecialchars($item['category']); ?></div>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 1rem; text-align: center; border-bottom: 1px solid #dee2e6;">
                            <?php echo $item['quantity']; ?>
                        </td>
                        <td style="padding: 1rem; text-align: right; border-bottom: 1px solid #dee2e6;">
                            <?php echo number_format($item['price']); ?> ₫
                        </td>
                        <td style="padding: 1rem; text-align: right; border-bottom: 1px solid #dee2e6; font-weight: bold; color: #e74c3c;">
                            <?php echo number_format($item['subtotal']); ?> ₫
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background: #f8f9fa; font-weight: bold;">
                    <td colspan="3" style="padding: 1rem; text-align: right; border-top: 2px solid #dee2e6;">Tổng cộng:</td>
                    <td style="padding: 1rem; text-align: right; border-top: 2px solid #dee2e6; color: #e74c3c; font-size: 1.2rem;">
                        <?php echo number_format($order['total_amount']); ?> ₫
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Thông tin bổ sung -->
<div style="background: #d1ecf1; padding: 1.5rem; border-radius: 10px; border-left: 4px solid #17a2b8;">
    <h3 style="color: #0c5460; margin-bottom: 1rem;">📞 Thông tin liên hệ</h3>
    <p style="color: #0c5460; margin-bottom: 1rem;">
        Nếu bạn có bất kỳ câu hỏi nào về đơn hàng, vui lòng liên hệ với chúng tôi:
    </p>
    <ul style="margin-left: 1.5rem; color: #0c5460;">
        <li><strong>Hotline:</strong> 1900-xxxx</li>
        <li><strong>Email:</strong> support@shoppingmvc.com</li>
        <li><strong>Thời gian:</strong> 8:00 - 22:00 (T2-T7)</li>
    </ul>
</div>
