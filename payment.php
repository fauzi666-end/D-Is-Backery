<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$code = trim((string)($_GET['code'] ?? ''));
$phone = trim((string)($_GET['phone'] ?? ''));

$pageTitle = 'Pembayaran Pesanan - ' . $config['app_name'];
require __DIR__ . '/partials/header.php';

if ($code === '' || $phone === '') {
    echo '<div class="container" style="padding:80px 0;text-align:center"><div class="notice error">Data tidak lengkap. Silakan kembali ke halaman utama.</div><a class="btn" href="' . e(base_url('/index.php')) . '">Beranda</a></div>';
    require __DIR__ . '/partials/footer.php';
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM orders WHERE order_code = :code AND customer_phone = :phone LIMIT 1');
$stmt->execute([':code' => $code, ':phone' => $phone]);
$order = $stmt->fetch();

$items = [];
if ($order) {
    $stmtI = $pdo->prepare('SELECT product_name, unit_price, quantity, subtotal FROM order_items WHERE order_id = :id ORDER BY id ASC');
    $stmtI->execute([':id' => (int)$order['id']]);
    $items = $stmtI->fetchAll();
}
?>
<div class="container" style="padding:40px 0">
    <h1 class="page-title" style="margin-bottom:10px">Pembayaran Pesanan</h1>
    <div class="muted" style="margin-bottom:20px">Fokus untuk menyelesaikan pembayaran terlebih dahulu. Setelah selesai, Anda akan menerima kode pesanan.</div>

    <?php if (!$order): ?>
        <div class="notice error">Pesanan tidak ditemukan. Pastikan kode dan no HP benar.</div>
        <div style="margin-top:16px"><a class="btn" href="<?= e(base_url('/track_order.php')) ?>">Kembali ke Lacak Pesanan</a></div>
    <?php else: ?>
        <div class="split" style="gap:24px;align-items:start">
            <div class="card" style="flex:1">
                <h2 style="margin-top:0">Detail Pesanan</h2>
                <div class="stack">
                    <div class="row"><div class="muted">Kode</div><div style="font-weight:800"><?= e((string)$order['order_code']) ?></div></div>
                    <div class="row"><div class="muted">Nama</div><div><?= e((string)$order['customer_name']) ?></div></div>
                    <div class="row"><div class="muted">Metode</div><div><?= e((string)$order['shipping_method']) ?> / <?= e((string)$order['payment_method']) ?></div></div>
                    <div class="row"><div class="muted">Subtotal</div><div><?= e(money((int)$order['subtotal_amount'])) ?></div></div>
                    <div class="row"><div class="muted">Biaya Kirim</div><div><?= e(money((int)$order['shipping_fee'])) ?></div></div>
                    <div class="row"><div class="muted">Total</div><div style="font-weight:800"><?= e(money((int)$order['total_amount'])) ?></div></div>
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
            </div>
            <div class="card" style="flex:1;background:#FFFBF5;border:1px solid var(--primary-light)">
                <h2 style="margin-top:0">Instruksi Pembayaran</h2>
                <?php
                $pay = (string)$order['payment_method'];
                $desc = '';
                if ($pay === 'transfer_bca') {
                    $desc = 'Transfer ke BCA <strong>123-456-7890</strong> a.n. D\'Is Backery. Pesanan diproses setelah bukti transfer diterima.';
                } elseif ($pay === 'transfer_bri') {
                    $desc = 'Transfer ke BRI <strong>1234-01-000000-50-0</strong> a.n. D\'Is Backery.';
                } elseif ($pay === 'transfer_mandiri') {
                    $desc = 'Transfer ke Mandiri <strong>123-00-0000000-0</strong> a.n. D\'Is Backery.';
                } elseif ($pay === 'qris') {
                    $desc = 'Scan QRIS yang akan disediakan oleh kasir setelah konfirmasi pesanan.';
                } elseif ($pay === 'gopay') {
                    $desc = 'Bayar via GoPay ke nomor <strong>0821-3892-6900</strong>.';
                } elseif ($pay === 'shopeepay') {
                    $desc = 'Bayar via ShopeePay ke nomor <strong>0821-3892-6900</strong>.';
                } elseif ($pay === 'cod') {
                    $desc = 'Pembayaran tunai saat kurir tiba. Pastikan uang pas.';
                } else {
                    $desc = 'Ikuti petunjuk pembayaran sesuai metode yang Anda pilih.';
                }
                ?>
                <div class="notice" style="background:white"><?= $desc ?></div>
                <div class="notice" style="margin-top:8px">Total yang dibayarkan: <strong><?= e(money((int)$order['total_amount'])) ?></strong></div>
                <div style="margin-top:16px;display:flex;gap:12px;flex-wrap:wrap">
                    <a class="btn primary" href="<?= e(base_url('/order_success.php?code=' . urlencode($code) . '&phone=' . urlencode($phone))) ?>">Saya sudah bayar</a>
                    <a class="btn" href="<?= e(base_url('/track_order.php?code=' . urlencode($code) . '&phone=' . urlencode($phone))) ?>">Lihat Status</a>
                    <a class="btn" href="<?= e(base_url('/index.php')) ?>">Kembali</a>
                </div>
                <div class="muted" style="margin-top:12px;font-size:0.95rem">Jika terjadi kendala, hubungi kami via WhatsApp: <a href="https://wa.me/6282138926900" target="_blank">0821-3892-6900</a>.</div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>

