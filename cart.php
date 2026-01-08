<?php
// cart.php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/cart.php';
require_once __DIR__ . '/includes/products.php';
require_once __DIR__ . '/includes/flash.php';
require_once __DIR__ . '/includes/csrf.php';

require_login();

// Xử lý cập nhật số lượng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    $product_id = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    
    if ($product_id > 0) {
        cart_update($product_id, $quantity);
        set_flash('success', 'Đã cập nhật giỏ hàng!');
        header('Location: cart.php');
        exit;
    }
}

// Xử lý xóa một sản phẩm
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_item'])) {
    $product_id = (int)($_POST['product_id'] ?? 0);
    
    if ($product_id > 0) {
        cart_remove($product_id);
        set_flash('info', 'Đã xóa sản phẩm khỏi giỏ hàng!');
        header('Location: cart.php');
        exit;
    }
}

// Xử lý xóa tất cả
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_cart'])) {
    if (csrf_verify($_POST['csrf'] ?? null)) {
        cart_clear();
        set_flash('info', 'Đã xóa tất cả sản phẩm khỏi giỏ hàng!');
        header('Location: cart.php');
        exit;
    } else {
        set_flash('error', 'Lỗi bảo mật! Vui lòng thử lại.');
        header('Location: cart.php');
        exit;
    }
}

$page_title = 'Giỏ hàng';
require_once __DIR__ . '/includes/header.php';

$cart_items = cart_get_all();
$products = get_products();
$cart_total = cart_total($products);
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5 mb-3">
            <i class="bi bi-cart3 text-primary"></i> Giỏ hàng của bạn
        </h1>
    </div>
</div>

<?php if (empty($cart_items)): ?>
    <div class="text-center py-5">
        <i class="bi bi-cart-x display-1 text-muted mb-3"></i>
        <h3 class="text-muted">Giỏ hàng trống</h3>
        <p class="text-muted">Hãy thêm sản phẩm vào giỏ hàng để tiếp tục mua sắm!</p>
        <a href="products.php" class="btn btn-primary btn-lg mt-3">
            <i class="bi bi-arrow-left"></i> Quay lại mua sắm
        </a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $product_id => $quantity): 
                    $product = get_product($product_id);
                    if (!$product) continue;
                    $subtotal = $product['price'] * $quantity;
                ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="<?= htmlspecialchars($product['image']) ?>" 
                                     alt="<?= htmlspecialchars($product['name']) ?>"
                                     style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; margin-right: 1rem;">
                                <div>
                                    <strong><?= htmlspecialchars($product['name']) ?></strong>
                                </div>
                            </div>
                        </td>
                        <td class="align-middle">
                            <span class="price"><?= number_format($product['price'], 0, ',', '.') ?> đ</span>
                        </td>
                        <td class="align-middle">
                            <form method="POST" action="" class="d-inline">
                                <input type="hidden" name="product_id" value="<?= $product_id ?>">
                                <div class="input-group" style="width: 120px;">
                                    <input type="number" 
                                           name="quantity" 
                                           value="<?= $quantity ?>" 
                                           min="1" 
                                           class="form-control">
                                    <button type="submit" name="update_cart" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-check"></i>
                                    </button>
                                </div>
                            </form>
                        </td>
                        <td class="align-middle">
                            <strong class="text-danger"><?= number_format($subtotal, 0, ',', '.') ?> đ</strong>
                        </td>
                        <td class="align-middle">
                            <form method="POST" action="" class="d-inline">
                                <input type="hidden" name="product_id" value="<?= $product_id ?>">
                                <button type="submit" name="remove_item" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="3" class="text-end">Tổng cộng:</th>
                    <th colspan="2" class="text-danger">
                        <h4 class="mb-0"><?= number_format($cart_total, 0, ',', '.') ?> đ</h4>
                    </th>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="d-flex justify-content-between mt-4">
        <form method="POST" action="">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <button type="submit" name="clear_cart" class="btn btn-danger" onclick="return confirm('Bạn có chắc muốn xóa tất cả sản phẩm?')">
                <i class="bi bi-trash"></i> Xóa tất cả
            </button>
        </form>
        <div>
            <a href="products.php" class="btn btn-outline-primary me-2">
                <i class="bi bi-arrow-left"></i> Tiếp tục mua sắm
            </a>
            <a href="checkout.php" class="btn btn-success btn-lg">
                <i class="bi bi-credit-card"></i> Thanh toán
            </a>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

