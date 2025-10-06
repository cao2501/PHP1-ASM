<?php
// Include layout
include 'View/layout.php';
?>

<div class="page-title">
    <h1>Chi tiết sản phẩm</h1>
</div>

<div class="product-detail">
    <div class="product-detail-image">
        📱
    </div>
    
    <div class="product-detail-info">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <div class="product-detail-price"><?php echo number_format($product['price']); ?> ₫</div>
        <div class="product-detail-category">📂 <?php echo htmlspecialchars($product['category']); ?></div>
        
        <div class="product-detail-description">
            <?php echo nl2br(htmlspecialchars($product['description'])); ?>
        </div>
        
        <div class="product-actions">
            <form method="POST" action="index.php?action=add_to_cart" style="display: inline;">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="hidden" name="quantity" value="1">
                <input type="hidden" name="redirect" value="product&id=<?php echo $product['id']; ?>">
                <button type="submit" class="btn btn-success" style="font-size: 1.2rem; padding: 1rem 2rem;">
                    🛒 Thêm vào giỏ hàng
                </button>
            </form>
            
            <a href="index.php?action=home" class="btn btn-secondary" style="font-size: 1.2rem; padding: 1rem 2rem;">
                ← Quay lại trang chủ
            </a>
        </div>
    </div>
</div>

<!-- Thông tin sản phẩm bổ sung -->
<div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-top: 2rem;">
    <h2 style="color: #2c3e50; margin-bottom: 1rem;">ℹ️ Thông tin sản phẩm</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <div>
            <strong>ID sản phẩm:</strong><br>
            <span style="color: #7f8c8d;">#<?php echo $product['id']; ?></span>
        </div>
        <div>
            <strong>Danh mục:</strong><br>
            <span style="color: #7f8c8d;"><?php echo htmlspecialchars($product['category']); ?></span>
        </div>
        <div>
            <strong>Giá:</strong><br>
            <span style="color: #e74c3c; font-weight: bold;"><?php echo number_format($product['price']); ?> ₫</span>
        </div>
        <div>
            <strong>Trạng thái:</strong><br>
            <span style="color: #27ae60;">✅ Còn hàng</span>
        </div>
    </div>
</div>
