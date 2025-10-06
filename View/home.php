<?php
// Include layout
include 'View/layout.php';
?>

<div class="page-title">
    <h1>🛍️ Cửa hàng trực tuyến</h1>
    <p>Chào mừng bạn đến với Shopping MVC - Demo PHP MVC Pattern</p>
</div>

<?php if (empty($products)): ?>
    <div class="empty-state">
        <h2>Không có sản phẩm nào</h2>
        <p>Hiện tại cửa hàng chưa có sản phẩm nào.</p>
    </div>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    📱
                </div>
                <div class="product-info">
                    <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <div class="product-price"><?php echo number_format($product['price']); ?> ₫</div>
                    <div class="product-category">📂 <?php echo htmlspecialchars($product['category']); ?></div>
                    
                    <div class="product-actions">
                        <a href="index.php?action=product&id=<?php echo $product['id']; ?>" 
                           class="btn btn-primary">Xem chi tiết</a>
                        
                        <form method="POST" action="index.php?action=add_to_cart" style="display: inline;">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="quantity" value="1">
                            <input type="hidden" name="redirect" value="home">
                            <button type="submit" class="btn btn-success">Mua ngay</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Thông tin về project -->
<div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-top: 3rem;">
    <h2 style="color: #2c3e50; margin-bottom: 1rem;">📚 Về project này</h2>
    <p style="margin-bottom: 1rem;">
        <strong>Shopping MVC</strong> là một project demo đơn giản để học PHP MVC Pattern. 
        Project này bao gồm:
    </p>
    <ul style="margin-left: 2rem; margin-bottom: 1rem;">
        <li>✅ <strong>Model:</strong> Xử lý dữ liệu (ProductModel, CartModel)</li>
        <li>✅ <strong>View:</strong> Hiển thị giao diện (HTML + CSS)</li>
        <li>✅ <strong>Controller:</strong> Xử lý logic (Home, Product, Cart, Checkout)</li>
        <li>✅ <strong>Session:</strong> Lưu trữ giỏ hàng</li>
        <li>✅ <strong>Routing:</strong> Điều hướng URL đơn giản</li>
    </ul>
    <p style="color: #7f8c8d; font-style: italic;">
        💡 Đây là project học tập, không sử dụng framework, code đơn giản dễ hiểu cho người mới học PHP.
    </p>
</div>
