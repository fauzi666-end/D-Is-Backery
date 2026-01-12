<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$action = $_POST['action'] ?? '';
if (!csrf_validate($_POST['csrf_token'] ?? null)) {
    http_response_code(419);
    flash_set('error', 'Sesi form tidak valid. Silakan coba lagi.');
    redirect('/index.php');
}

if ($action === 'add') {
    $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 0;

    if ($productId <= 0 || $qty <= 0) {
        flash_set('error', 'Data keranjang tidak valid.');
        redirect('/index.php');
    }

    $stmt = $pdo->prepare('SELECT id, stock FROM products WHERE id = :id AND is_active = 1');
    $stmt->execute([':id' => $productId]);
    $product = $stmt->fetch();

    if (!$product) {
        flash_set('error', 'Produk tidak ditemukan.');
        redirect('/index.php');
    }

    $stock = (int)$product['stock'];
    if ($stock <= 0) {
        flash_set('error', 'Stok produk habis.');
        redirect('/product.php?id=' . $productId);
    }

    $cart = cart_get();
    $existing = (int)($cart[$productId] ?? 0);
    $newQty = $existing + $qty;
    if ($newQty > $stock) {
        $newQty = $stock;
    }
    $cart[$productId] = $newQty;
    cart_set($cart);

    flash_set('notice', 'Produk ditambahkan ke keranjang.');
    redirect('/cart.php');
}

if ($action === 'update') {
    $cart = cart_get();

    if (isset($_POST['remove_id'])) {
        $removeId = (int)$_POST['remove_id'];
        unset($cart[$removeId]);
        cart_set($cart);
        flash_set('notice', 'Item dihapus dari keranjang.');
        redirect('/cart.php');
    }

    $qtys = $_POST['qty'] ?? [];
    if (!is_array($qtys)) {
        flash_set('error', 'Data keranjang tidak valid.');
        redirect('/cart.php');
    }

    $ids = [];
    foreach ($qtys as $pid => $q) {
        $pidInt = (int)$pid;
        if ($pidInt > 0) {
            $ids[] = $pidInt;
        }
    }
    $ids = array_values(array_unique($ids));

    if (!$ids) {
        cart_clear();
        flash_set('notice', 'Keranjang diperbarui.');
        redirect('/cart.php');
    }

    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id, stock FROM products WHERE id IN ($placeholders) AND is_active = 1");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();
    $stockById = [];
    foreach ($products as $p) {
        $stockById[(int)$p['id']] = (int)$p['stock'];
    }

    foreach ($qtys as $pid => $q) {
        $productId = (int)$pid;
        $qty = (int)$q;
        if ($productId <= 0) {
            continue;
        }
        if (!isset($stockById[$productId])) {
            unset($cart[$productId]);
            continue;
        }
        $stock = $stockById[$productId];
        if ($qty <= 0) {
            unset($cart[$productId]);
            continue;
        }
        if ($qty > $stock) {
            $qty = $stock;
        }
        $cart[$productId] = $qty;
    }

    cart_set($cart);
    flash_set('notice', 'Keranjang diperbarui.');
    redirect('/cart.php');
}

http_response_code(405);
echo 'Metode tidak diizinkan.';
