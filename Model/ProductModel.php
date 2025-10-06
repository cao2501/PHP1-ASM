<?php
/**
 * ProductModel - Model xử lý dữ liệu sản phẩm
 * Trong thực tế, class này sẽ kết nối database
 * Ở đây chúng ta dùng mảng để demo
 */

class ProductModel {
    
    // Dữ liệu mẫu sản phẩm
    private $products = [
        1 => [
            'id' => 1,
            'name' => 'iPhone 15 Pro',
            'price' => 29990000,
            'image' => 'iphone15.jpg',
            'description' => 'iPhone 15 Pro với chip A17 Pro mạnh mẽ, camera 48MP và thiết kế titan cao cấp.',
            'category' => 'Điện thoại'
        ],
        2 => [
            'id' => 2,
            'name' => 'MacBook Air M2',
            'price' => 24990000,
            'image' => 'macbook-air.jpg',
            'description' => 'MacBook Air với chip M2, màn hình 13.6 inch Liquid Retina, pin 18 giờ.',
            'category' => 'Laptop'
        ],
        3 => [
            'id' => 3,
            'name' => 'AirPods Pro 2',
            'price' => 5990000,
            'image' => 'airpods-pro.jpg',
            'description' => 'AirPods Pro thế hệ 2 với chống ồi chủ động, âm thanh không gian.',
            'category' => 'Phụ kiện'
        ],
        4 => [
            'id' => 4,
            'name' => 'iPad Air 5',
            'price' => 15990000,
            'image' => 'ipad-air.jpg',
            'description' => 'iPad Air với chip M1, màn hình 10.9 inch Liquid Retina, hỗ trợ Apple Pencil.',
            'category' => 'Tablet'
        ],
        5 => [
            'id' => 5,
            'name' => 'Apple Watch Series 9',
            'price' => 8990000,
            'image' => 'apple-watch.jpg',
            'description' => 'Apple Watch Series 9 với chip S9, màn hình Always-On, theo dõi sức khỏe.',
            'category' => 'Đồng hồ thông minh'
        ],
        6 => [
            'id' => 6,
            'name' => 'Magic Mouse',
            'price' => 2490000,
            'image' => 'magic-mouse.jpg',
            'description' => 'Magic Mouse với thiết kế đa điểm cảm ứng, pin 1 tháng.',
            'category' => 'Phụ kiện'
        ]
    ];
    
    /**
     * Lấy tất cả sản phẩm
     * @return array Danh sách sản phẩm
     */
    public function getAllProducts() {
        return $this->products;
    }
    
    /**
     * Lấy sản phẩm theo ID
     * @param int $id ID sản phẩm
     * @return array|null Thông tin sản phẩm hoặc null nếu không tìm thấy
     */
    public function getProductById($id) {
        return isset($this->products[$id]) ? $this->products[$id] : null;
    }
    
    /**
     * Tìm kiếm sản phẩm theo tên
     * @param string $keyword Từ khóa tìm kiếm
     * @return array Danh sách sản phẩm phù hợp
     */
    public function searchProducts($keyword) {
        $results = [];
        foreach ($this->products as $product) {
            if (stripos($product['name'], $keyword) !== false) {
                $results[] = $product;
            }
        }
        return $results;
    }
    
    /**
     * Lấy sản phẩm theo danh mục
     * @param string $category Tên danh mục
     * @return array Danh sách sản phẩm trong danh mục
     */
    public function getProductsByCategory($category) {
        $results = [];
        foreach ($this->products as $product) {
            if ($product['category'] === $category) {
                $results[] = $product;
            }
        }
        return $results;
    }
}
?>
