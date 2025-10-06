# 🛒 Shopping MVC - Demo PHP MVC Pattern

Đây là một project demo đơn giản để học PHP MVC Pattern, được thiết kế đặc biệt cho người mới học PHP.

## 📋 Mô tả

Shopping MVC là một ứng dụng web bán hàng đơn giản sử dụng mô hình MVC (Model-View-Controller) thuần PHP, không sử dụng framework. Project này bao gồm:

- **Trang chủ**: Hiển thị danh sách sản phẩm
- **Chi tiết sản phẩm**: Xem thông tin chi tiết một sản phẩm
- **Giỏ hàng**: Thêm/xóa/cập nhật sản phẩm bằng session
- **Thanh toán**: Form đặt hàng và xác nhận thanh toán

## 🚀 Cách chạy project

### Yêu cầu hệ thống
- PHP 7.4 trở lên
- Web server (Apache/Nginx) hoặc Laragon/XAMPP
- Không cần database (sử dụng dữ liệu mẫu)

### Cách 1: Sử dụng Laragon (Khuyến nghị)
1. Tải và cài đặt [Laragon](https://laragon.org/)
2. Copy thư mục `shopping_mvc` vào `C:\laragon\www\`
3. Khởi động Laragon
4. Mở trình duyệt và truy cập: `http://localhost/shopping_mvc`

### Cách 2: Sử dụng XAMPP
1. Tải và cài đặt [XAMPP](https://www.apachefriends.org/)
2. Copy thư mục `shopping_mvc` vào `C:\xampp\htdocs\`
3. Khởi động Apache trong XAMPP Control Panel
4. Mở trình duyệt và truy cập: `http://localhost/shopping_mvc`

### Cách 3: Sử dụng PHP Built-in Server
1. Mở Command Prompt/Terminal
2. Di chuyển vào thư mục project: `cd shopping_mvc`
3. Chạy lệnh: `php -S localhost:8000`
4. Mở trình duyệt và truy cập: `http://localhost:8000`

## 📁 Cấu trúc thư mục

```
shopping_mvc/
├── index.php                 # File chính, xử lý routing
├── Controller/               # Thư mục chứa các Controller
│   ├── HomeController.php    # Xử lý trang chủ
│   ├── ProductController.php # Xử lý chi tiết sản phẩm
│   ├── CartController.php    # Xử lý giỏ hàng
│   └── CheckoutController.php # Xử lý thanh toán
├── Model/                    # Thư mục chứa các Model
│   ├── ProductModel.php      # Xử lý dữ liệu sản phẩm
│   └── CartModel.php         # Xử lý dữ liệu giỏ hàng
├── View/                     # Thư mục chứa các View
│   ├── layout.php            # Layout chung
│   ├── home.php              # Trang chủ
│   ├── product_detail.php    # Chi tiết sản phẩm
│   ├── cart.php              # Giỏ hàng
│   ├── checkout.php          # Thanh toán
│   └── checkout_success.php  # Thành công thanh toán
├── assets/                   # Thư mục chứa tài nguyên
│   ├── css/
│   │   └── style.css         # CSS chính
│   └── img/                  # Thư mục ảnh (trống)
└── README.md                 # File hướng dẫn này
```

## 🎯 Các chức năng chính

### 1. Trang chủ (`index.php?action=home`)
- Hiển thị danh sách 6 sản phẩm mẫu
- Mỗi sản phẩm có: tên, giá, danh mục, nút "Xem chi tiết" và "Mua ngay"
- Responsive design với CSS Grid

### 2. Chi tiết sản phẩm (`index.php?action=product&id=X`)
- Hiển thị thông tin chi tiết sản phẩm
- Nút "Thêm vào giỏ hàng"
- Nút "Quay lại trang chủ"

### 3. Giỏ hàng (`index.php?action=cart`)
- Hiển thị danh sách sản phẩm đã thêm
- Cập nhật số lượng sản phẩm
- Xóa sản phẩm khỏi giỏ hàng
- Tính tổng tiền tự động
- Nút "Thanh toán" và "Tiếp tục mua sắm"

### 4. Thanh toán (`index.php?action=checkout`)
- Form nhập thông tin khách hàng
- Tóm tắt đơn hàng
- Xác nhận thanh toán
- Chuyển đến trang thành công

### 5. Trang thành công (`index.php?action=checkout_success`)
- Hiển thị thông tin đơn hàng
- Chi tiết sản phẩm đã mua
- Thông tin liên hệ

## 🔧 Cách thêm sản phẩm mới

Để thêm sản phẩm mới, bạn cần chỉnh sửa file `Model/ProductModel.php`:

1. Mở file `Model/ProductModel.php`
2. Tìm mảng `$products` (dòng 8-67)
3. Thêm sản phẩm mới vào mảng:

```php
7 => [
    'id' => 7,
    'name' => 'Tên sản phẩm mới',
    'price' => 1000000,  // Giá bằng VNĐ
    'image' => 'ten-anh.jpg',
    'description' => 'Mô tả sản phẩm...',
    'category' => 'Danh mục'
],
```

4. Lưu file và refresh trang web

## 📚 Kiến thức PHP MVC được học

### Model (Mô hình)
- **ProductModel**: Quản lý dữ liệu sản phẩm
- **CartModel**: Quản lý giỏ hàng bằng session
- Các phương thức: `getAllProducts()`, `getProductById()`, `addToCart()`, etc.

### View (Giao diện)
- **Layout chung**: `layout.php` với header, footer
- **Các trang riêng**: `home.php`, `product_detail.php`, `cart.php`, etc.
- **CSS**: Responsive design với Grid và Flexbox

### Controller (Điều khiển)
- **HomeController**: Xử lý trang chủ
- **ProductController**: Xử lý chi tiết sản phẩm
- **CartController**: Xử lý giỏ hàng
- **CheckoutController**: Xử lý thanh toán

### Routing (Điều hướng)
- File `index.php` xử lý routing đơn giản
- Sử dụng `$_GET['action']` để xác định controller
- Switch-case để gọi controller tương ứng

### Session Management
- Sử dụng `$_SESSION` để lưu giỏ hàng
- `session_start()` để bắt đầu session
- Dữ liệu giỏ hàng được lưu trong `$_SESSION['cart']`

## 🎨 CSS và UI/UX

- **Responsive Design**: Tự động điều chỉnh theo kích thước màn hình
- **Modern UI**: Sử dụng gradient, shadow, border-radius
- **Color Scheme**: Xanh dương chủ đạo, đỏ cho giá tiền
- **Typography**: Font Segoe UI, dễ đọc
- **Icons**: Sử dụng emoji thay cho icon thật

## 🐛 Xử lý lỗi thường gặp

### Lỗi 404 - Trang không tìm thấy
- Kiểm tra URL có đúng không
- Đảm bảo web server đang chạy
- Kiểm tra file `index.php` có tồn tại không

### Lỗi 500 - Lỗi server
- Kiểm tra PHP version (cần 7.4+)
- Kiểm tra file có syntax error không
- Xem log lỗi trong web server

### Giỏ hàng không lưu được
- Kiểm tra `session_start()` đã được gọi chưa
- Kiểm tra `$_SESSION['cart']` có được khởi tạo không

## 📖 Tài liệu tham khảo

- [PHP Manual](https://www.php.net/manual/)
- [MVC Pattern](https://en.wikipedia.org/wiki/Model%E2%80%93view%E2%80%93controller)
- [PHP Sessions](https://www.php.net/manual/en/book.session.php)
- [CSS Grid](https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_Grid_Layout)

## 🤝 Đóng góp

Đây là project học tập, bạn có thể:
- Thêm chức năng mới (tìm kiếm, phân trang, đăng nhập...)
- Cải thiện giao diện
- Thêm validation cho form
- Kết nối database thật

## 📄 License

Project này được tạo ra cho mục đích học tập, sử dụng tự do.

---

**Chúc bạn học PHP MVC vui vẻ! 🎉**

Nếu có câu hỏi, hãy tạo issue hoặc liên hệ qua email.
