<?php
// includes/cart.php
declare(strict_types=1);

function cart_add(int $id, int $qty = 1): void {
    if ($qty < 1) $qty = 1;
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
}

function cart_update(int $id, int $qty): void {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if ($qty <= 0) {
        unset($_SESSION['cart'][$id]);
    } else {
        $_SESSION['cart'][$id] = $qty;
    }
}

function cart_remove(int $id): void {
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
}

function cart_clear(): void {
    $_SESSION['cart'] = [];
}

function cart_get_all(): array {
    return $_SESSION['cart'] ?? [];
}

function cart_count(): int {
    $cart = cart_get_all();
    return array_sum($cart);
}

function cart_total(array $products): float {
    $total = 0;
    $cart = cart_get_all();
    foreach ($cart as $id => $qty) {
        if (isset($products[$id])) {
            $total += $products[$id]['price'] * $qty;
        }
    }
    return $total;
}
?>
