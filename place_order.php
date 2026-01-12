<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Metode tidak diizinkan.';
    exit;
}

if (!csrf_validate($_POST['csrf_token'] ?? null)) {
    http_response_code(419);
    flash_set('error', 'Sesi form tidak valid. Silakan coba lagi.');
    redirect('/checkout.php');
}

$cart = cart_get();
if (!$cart) {
    flash_set('error', 'Keranjang masih kosong.');
    redirect('/cart.php');
}

$name = trim((string)($_POST['customer_name'] ?? ''));
$phone = trim((string)($_POST['customer_phone'] ?? ''));
$email = trim((string)($_POST['customer_email'] ?? ''));
$shippingMethod = trim((string)($_POST['shipping_method'] ?? 'delivery'));
$paymentMethod = trim((string)($_POST['payment_method'] ?? 'cod'));
$address = trim((string)($_POST['customer_address'] ?? ''));
$notes = trim((string)($_POST['notes'] ?? ''));

if (strlen($name) < 3) {
    flash_set('error', 'Nama minimal 3 karakter.');
    redirect('/checkout.php');
}

if (!preg_match('/^[0-9]{9,15}$/', $phone)) {
    flash_set('error', 'No HP harus 9–15 digit angka.');
    redirect('/checkout.php');
}

if ($shippingMethod !== 'delivery' && $shippingMethod !== 'pickup') {
    flash_set('error', 'Metode pengiriman tidak valid.');
    redirect('/checkout.php');
}

$allowedPaymentMethods = [
    'cod',
    'transfer',
    'transfer_bca',
    'transfer_bri',
    'transfer_bni',
    'transfer_mandiri',
    'ewallet',
    'qris',
    'gopay',
    'ovo',
    'dana',
    'shopeepay',
];
if (!in_array($paymentMethod, $allowedPaymentMethods, true)) {
    flash_set('error', 'Metode pembayaran tidak valid.');
    redirect('/checkout.php');
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash_set('error', 'Email tidak valid.');
    redirect('/checkout.php');
}

$shippingFee = 0;
if ($shippingMethod === 'delivery') {
    if (strlen($address) < 10) {
        flash_set('error', 'Alamat minimal 10 karakter untuk delivery.');
        redirect('/checkout.php');
    }
    $shippingFee = 15000;
} else {
    $address = '';
}

$ids = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT id, name, price, stock FROM products WHERE id IN ($placeholders) AND is_active = 1 FOR UPDATE");

try {
    $pdo->beginTransaction();

    $stmt->execute($ids);
    $products = $stmt->fetchAll();
    $byId = [];
    foreach ($products as $p) {
        $byId[(int)$p['id']] = $p;
    }

    $items = [];
    $subtotal = 0;
    foreach ($cart as $productId => $qty) {
        if (!isset($byId[$productId])) {
            throw new RuntimeException('Produk tidak valid di keranjang.');
        }
        $p = $byId[$productId];
        $stock = (int)$p['stock'];
        $q = (int)$qty;
        if ($q <= 0) {
            throw new RuntimeException('Jumlah produk tidak valid.');
        }
        if ($q > $stock) {
            throw new RuntimeException('Stok tidak cukup untuk ' . (string)$p['name'] . '.');
        }
        $unit = (int)$p['price'];
        $sub = $unit * $q;
        $subtotal += $sub;
        $items[] = [
            'product_id' => (int)$p['id'],
            'product_name' => (string)$p['name'],
            'unit_price' => $unit,
            'quantity' => $q,
            'subtotal' => $sub,
        ];
    }

    if ($subtotal <= 0 || !$items) {
        throw new RuntimeException('Total pesanan tidak valid.');
    }

    $total = $subtotal + $shippingFee;
    $datePart = date('Ymd');
    $orderCode = '';
    for ($i = 0; $i < 5; $i++) {
        $suffix = str_pad((string)random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        $orderCode = 'TK-' . $datePart . '-' . $suffix;
        $stmtCheck = $pdo->prepare('SELECT id FROM orders WHERE order_code = :code LIMIT 1');
        $stmtCheck->execute([':code' => $orderCode]);
        if (!$stmtCheck->fetch()) {
            break;
        }
        $orderCode = '';
    }
    if ($orderCode === '') {
        throw new RuntimeException('Gagal membuat kode pesanan.');
    }

    $stmtOrder = $pdo->prepare('INSERT INTO orders (order_code, customer_name, customer_phone, customer_email, shipping_method, customer_address, payment_method, notes, subtotal_amount, shipping_fee, total_amount, status) VALUES (:code, :name, :phone, :email, :ship, :address, :pay, :notes, :subtotal, :ship_fee, :total, :status)');
    $stmtOrder->execute([
        ':code' => $orderCode,
        ':name' => $name,
        ':phone' => $phone,
        ':email' => $email !== '' ? $email : null,
        ':ship' => $shippingMethod,
        ':address' => $address !== '' ? $address : null,
        ':pay' => $paymentMethod,
        ':notes' => $notes !== '' ? $notes : null,
        ':subtotal' => $subtotal,
        ':ship_fee' => $shippingFee,
        ':total' => $total,
        ':status' => 'new',
    ]);
    $orderId = (int)$pdo->lastInsertId();

    $stmtItem = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, subtotal) VALUES (:order_id, :product_id, :product_name, :unit_price, :quantity, :subtotal)');
    $stmtStock = $pdo->prepare('UPDATE products SET stock = stock - :qty WHERE id = :id AND stock >= :qty_check');

    foreach ($items as $it) {
        $stmtItem->execute([
            ':order_id' => $orderId,
            ':product_id' => $it['product_id'],
            ':product_name' => $it['product_name'],
            ':unit_price' => $it['unit_price'],
            ':quantity' => $it['quantity'],
            ':subtotal' => $it['subtotal'],
        ]);

        $stmtStock->execute([
            ':qty' => $it['quantity'],
            ':qty_check' => $it['quantity'],
            ':id' => $it['product_id'],
        ]);
        if ($stmtStock->rowCount() !== 1) {
            throw new RuntimeException('Stok berubah. Silakan ulangi checkout.');
        }
    }

    $pdo->commit();
    cart_clear();

    redirect('/payment.php?code=' . urlencode($orderCode) . '&phone=' . urlencode($phone));
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash_set('error', 'Gagal membuat pesanan: ' . $e->getMessage());
    redirect('/checkout.php');
}
