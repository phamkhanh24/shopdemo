<?php
// products.php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/cart.php';
require_once __DIR__ . '/includes/products.php';
require_once __DIR__ . '/includes/flash.php';

require_login();

// Xử lý thêm vào giỏ hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 1);
    
    if ($product_id > 0 && get_product($product_id)) {
        cart_add($product_id, $quantity);
        set_flash('success', 'Đã thêm sản phẩm vào giỏ hàng!');
        header('Location: products.php');
        exit;
    }
}

$page_title = 'Sản phẩm';
require_once __DIR__ . '/includes/header.php';

$products = get_products();
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5 mb-3">
            <i class="bi bi-box-seam text-primary"></i> Danh sách sản phẩm
        </h1>
        <p class="text-muted">Chọn sản phẩm bạn muốn mua</p>
    </div>
</div>

<div class="row g-4">
    <?php foreach ($products as $product): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <img src="<?= htmlspecialchars($product['image']) ?>" 
                     class="card-img-top product-image" 
                     alt="<?= htmlspecialchars($product['name']) ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                    <p class="card-text text-muted small">
                        <?= htmlspecialchars($product['description']) ?>
                    </p>
                    <div class="mt-auto">
                        <p class="price mb-3">
                            <?= number_format($product['price'], 0, ',', '.') ?> đ
                        </p>
                        <form method="POST" action="">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <div class="input-group mb-2">
                                <input type="number" 
                                       name="quantity" 
                                       value="1" 
                                       min="1" 
                                       class="form-control" 
                                       style="max-width: 100px;">
                                <button type="submit" name="add_to_cart" class="btn btn-primary">
                                    <i class="bi bi-cart-plus"></i> Thêm vào giỏ
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
