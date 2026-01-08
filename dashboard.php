<?php
// dashboard.php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/cart.php';
require_once __DIR__ . '/includes/products.php';

require_login();

$page_title = 'Trang chủ';
require_once __DIR__ . '/includes/header.php';

$cart_count = cart_count();
$products = get_products();
$cart_items = cart_get_all();
$cart_total = cart_total($products);
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-4 mb-3">
            <i class="bi bi-house-door-fill text-primary"></i> Chào mừng đến Shop Demo
        </h1>
        <p class="lead text-muted">Hệ thống quản lý bán hàng trực tuyến</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card text-center p-4">
            <div class="card-body">
                <i class="bi bi-box-seam display-1 text-primary mb-3"></i>
                <h3 class="card-title"><?= count($products) ?></h3>
                <p class="text-muted">Sản phẩm</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4">
            <div class="card-body">
                <i class="bi bi-cart3 display-1 text-success mb-3"></i>
                <h3 class="card-title"><?= $cart_count ?></h3>
                <p class="text-muted">Sản phẩm trong giỏ</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4">
            <div class="card-body">
                <i class="bi bi-currency-dollar display-1 text-danger mb-3"></i>
                <h3 class="card-title"><?= number_format($cart_total, 0, ',', '.') ?> đ</h3>
                <p class="text-muted">Tổng giá trị giỏ hàng</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-lightning-charge"></i> Hành động nhanh
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2 d-md-flex">
                    <a href="products.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-box-seam"></i> Xem sản phẩm
                    </a>
                    <a href="cart.php" class="btn btn-success btn-lg">
                        <i class="bi bi-cart3"></i> Xem giỏ hàng
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
