<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Shopping MVC'; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <a href="index.php?action=home" class="logo">🛒 Shopping MVC</a>
            
            <nav class="nav">
                <a href="index.php?action=home">Trang chủ</a>
                <a href="index.php?action=cart">Giỏ hàng</a>
            </nav>
            
            <div class="cart-info">
                <span>Giỏ hàng</span>
                <div class="cart-count">
                    <?php 
                    // Đếm số sản phẩm trong giỏ hàng
                    $cartCount = 0;
                    if (isset($_SESSION['cart'])) {
                        foreach ($_SESSION['cart'] as $quantity) {
                            $cartCount += $quantity;
                        }
                    }
                    echo $cartCount;
                    ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <?php 
            // Hiển thị nội dung chính của trang
            // Nội dung này sẽ được include từ các view khác
            ?>
        </div>
    </main>

    <!-- Footer -->
    <footer style="background-color: #2c3e50; color: white; text-align: center; padding: 2rem 0; margin-top: 3rem;">
        <div class="container">
            <p>&copy; 2024 Shopping MVC - Demo PHP MVC Pattern cho người mới học</p>
            <p>💡 Đây là project demo để học PHP MVC, không sử dụng framework</p>
        </div>
    </footer>
</body>
</html>
