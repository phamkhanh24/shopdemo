<?php
// includes/products.php
declare(strict_types=1);

// Danh sách sản phẩm mẫu
$products = [
    1 => [
        'id' => 1,
        'name' => 'Laptop Dell XPS 15',
        'price' => 25000000,
        'image' => 'includes/iphone-15-pro-max_3.jpg',
        'description' => 'Laptop cao cấp với màn hình 15 inch, RAM 16GB, SSD 512GB'
    ],
    2 => [
        'id' => 2,
        'name' => 'iPhone 15 Pro Max',
        'price' => 35000000,
        'image' => 'includes/iphone-15-pro-max_3.jpg',
        'description' => 'Điện thoại thông minh với camera 48MP, chip A17 Pro'
    ],
    3 => [
        'id' => 3,
        'name' => 'Samsung Galaxy S24 Ultra',
        'price' => 28000000,
        'image' => 'includes/iphone-15-pro-max_3.jpg',
        'description' => 'Flagship Android với bút S Pen, camera 200MP'
    ],
    4 => [
        'id' => 4,
        'name' => 'MacBook Pro M3',
        'price' => 45000000,
        'image' => 'includes/iphone-15-pro-max_3.jpg',
        'description' => 'Laptop Apple với chip M3, màn hình Retina 14 inch'
    ],
    5 => [
        'id' => 5,
        'name' => 'AirPods Pro 2',
        'price' => 6500000,
        'image' => 'includes/iphone-15-pro-max_3.jpg',
        'description' => 'Tai nghe không dây với chống ồn chủ động'
    ],
    6 => [
        'id' => 6,
        'name' => 'iPad Pro 12.9 inch',
        'price' => 32000000,
        'image' => 'includes/iphone-15-pro-max_3.jpg',
        'description' => 'Máy tính bảng với chip M2, hỗ trợ Apple Pencil'
    ]
];

function get_products(): array {
    global $products;
    return $products;
}

function get_product(int $id): ?array {
    $products = get_products();
    return $products[$id] ?? null;
}
?>
