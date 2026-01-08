<?php
// checkout.php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/cart.php';
require_once __DIR__ . '/includes/products.php';
require_once __DIR__ . '/includes/flash.php';
require_once __DIR__ . '/includes/csrf.php';

require_login();

// Xử lý thanh toán
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf'] ?? null)) {
        set_flash('error', 'Lỗi bảo mật! Vui lòng thử lại.');
        header('Location: cart.php');
        exit;
    }
    
    $cart_items = cart_get_all();
    
    if (empty($cart_items)) {
        set_flash('error', 'Giỏ hàng trống!');
        header('Location: cart.php');
        exit;
    }
    
    // Xử lý thanh toán thành công - xóa giỏ hàng
    cart_clear();
    set_flash('success', 'Thanh toán thành công! Cảm ơn bạn đã mua sắm.');
    header('Location: checkout.php?success=1');
    exit;
}

$page_title = 'Thanh toán';
require_once __DIR__ . '/includes/header.php';

$cart_items = cart_get_all();
$products = get_products();
$cart_total = cart_total($products);

// Nếu giỏ hàng trống, chuyển về cart
if (empty($cart_items)) {
    set_flash('error', 'Giỏ hàng trống!');
    header('Location: cart.php');
    exit;
}
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5 mb-3">
            <i class="bi bi-credit-card text-primary"></i> Thanh toán
        </h1>
        <p class="text-muted">Vui lòng kiểm tra lại thông tin đơn hàng</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-list-check"></i> Chi tiết đơn hàng
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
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
                                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; margin-right: 1rem;">
                                            <div>
                                                <strong><?= htmlspecialchars($product['name']) ?></strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <?= number_format($product['price'], 0, ',', '.') ?> đ
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge bg-secondary"><?= $quantity ?></span>
                                    </td>
                                    <td class="align-middle">
                                        <strong><?= number_format($subtotal, 0, ',', '.') ?> đ</strong>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-circle"></i> Thông tin khách hàng
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Họ và tên</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['user']['username'] ?? '') ?>" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" placeholder="Nhập email của bạn" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="tel" class="form-control" placeholder="Nhập số điện thoại" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Địa chỉ giao hàng</label>
                        <input type="text" class="form-control" placeholder="Nhập địa chỉ giao hàng" required>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card sticky-top" style="top: 20px;">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="bi bi-calculator"></i> Tổng thanh toán
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Tạm tính:</span>
                    <span><?= number_format($cart_total, 0, ',', '.') ?> đ</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Phí vận chuyển:</span>
                    <span class="text-success">Miễn phí</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <strong>Tổng cộng:</strong>
                    <strong class="text-danger fs-4"><?= number_format($cart_total, 0, ',', '.') ?> đ</strong>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                    <button type="submit" class="btn btn-success btn-lg w-100 mb-2">
                        <i class="bi bi-check-circle"></i> Xác nhận thanh toán
                    </button>
                </form>
                
                <a href="cart.php" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-left"></i> Quay lại giỏ hàng
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
