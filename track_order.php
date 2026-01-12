<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$pageTitle = 'Lacak Pesanan - ' . $config['app_name'];

$code = trim((string)($_GET['code'] ?? ''));
$phone = trim((string)($_GET['phone'] ?? ''));

$order = null;
$items = [];

if ($code !== '' && $phone !== '') {
    $stmt = $pdo->prepare('SELECT id, order_code, customer_name, customer_phone, customer_email, shipping_method, customer_address, payment_method, shipping_fee, total_amount, status, created_at FROM orders WHERE order_code = :code AND customer_phone = :phone');
    $stmt->execute([
        ':code' => $code,
        ':phone' => $phone,
    ]);
    $order = $stmt->fetch();
    if ($order) {
        $stmtItems = $pdo->prepare('SELECT product_name, unit_price, quantity, subtotal FROM order_items WHERE order_id = :id ORDER BY id ASC');
        $stmtItems->execute([':id' => (int)$order['id']]);
        $items = $stmtItems->fetchAll();
    }
}

require __DIR__ . '/partials/header.php';
?>
<h1 class="page-title">Lacak Pesanan</h1>
<div class="split">
    <div class="card">
        <h2 style="margin:0 0 10px">Masukkan Data</h2>
        <form action="<?= e(base_url('/track_order.php')) ?>" method="get" class="stack">
            <label for="code">Kode Pesanan</label>
            <input class="input" id="code" name="code" value="<?= e($code) ?>" placeholder="Contoh: TK-20260109-1234" required>

            <label for="phone">No HP</label>
            <input class="input" id="phone" name="phone" value="<?= e($phone) ?>" inputmode="numeric" required>

            <button class="btn primary" type="submit">Lacak</button>
        </form>
        <div class="notice">Kode pesanan muncul setelah checkout berhasil.</div>
    </div>
    <div class="card">
        <h2 style="margin:0 0 10px">Hasil</h2>
        <?php if ($code !== '' || $phone !== ''): ?>
            <?php if (!$order): ?>
                <div class="notice error">Pesanan tidak ditemukan. Pastikan kode dan no HP benar.</div>
            <?php else: ?>
                <div class="stack">
                    <div class="row"><div class="muted">Kode</div><div style="font-weight:800"><?= e((string)$order['order_code']) ?></div></div>
                    <div class="row"><div class="muted">Nama</div><div><?= e((string)$order['customer_name']) ?></div></div>
                    <div class="row"><div class="muted">Status</div><div><?= e((string)$order['status']) ?></div></div>
                    <div class="row"><div class="muted">Metode</div><div><?= e((string)$order['shipping_method']) ?> / <?= e((string)$order['payment_method']) ?></div></div>
                    <div class="row"><div class="muted">Waktu</div><div><?= e((string)$order['created_at']) ?></div></div>
                </div>
                <?php if ($items): ?>
                    <div style="margin-top:12px">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($items as $it): ?>
                                <tr>
                                    <td><?= e((string)$it['product_name']) ?></td>
                                    <td><?= e(money((int)$it['unit_price'])) ?></td>
                                    <td><?= (int)$it['quantity'] ?></td>
                                    <td><?= e(money((int)$it['subtotal'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                <div style="margin-top:12px">
                    <a class="btn primary" href="<?= e(base_url('/payment.php?code=' . urlencode((string)$order['order_code']) . '&phone=' . urlencode((string)$order['customer_phone']))) ?>">Lihat Detail / Bayar</a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="notice">Masukkan kode pesanan dan no HP untuk menampilkan status.</div>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>

