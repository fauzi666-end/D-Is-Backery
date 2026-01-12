<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../lib/admin.php';

admin_require_login();

$pageTitle = 'Pesanan - ' . $config['app_name'];

$allowedStatuses = ['new', 'paid', 'processing', 'shipped', 'completed', 'cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validate($_POST['csrf_token'] ?? null)) {
        flash_set('error', 'Sesi form tidak valid. Silakan coba lagi.');
        redirect('/admin/orders.php');
    }

    $action = (string)($_POST['action'] ?? '');
    if ($action === 'set_status') {
        $id = (int)($_POST['id'] ?? 0);
        $status = (string)($_POST['status'] ?? '');
        if ($id <= 0 || !in_array($status, $allowedStatuses, true)) {
            flash_set('error', 'Data status pesanan tidak valid.');
            redirect('/admin/orders.php');
        }
        $stmt = $pdo->prepare('UPDATE orders SET status = :s WHERE id = :id');
        $stmt->execute([':s' => $status, ':id' => $id]);
        flash_set('notice', 'Status pesanan diperbarui.');
        redirect('/admin/orders.php?view=' . $id);
    }
}

$status = trim((string)($_GET['status'] ?? ''));
$q = trim((string)($_GET['q'] ?? ''));
$viewId = (int)($_GET['view'] ?? 0);

$where = ['1=1'];
$params = [];
if ($status !== '' && in_array($status, $allowedStatuses, true)) {
    $where[] = 'o.status = :status';
    $params[':status'] = $status;
}
if ($q !== '') {
    $where[] = '(o.order_code LIKE :q OR o.customer_name LIKE :q OR o.customer_phone LIKE :q)';
    $params[':q'] = '%' . $q . '%';
}
$whereSql = implode(' AND ', $where);

$stmt = $pdo->prepare("SELECT o.id, o.order_code, o.customer_name, o.customer_phone, o.shipping_method, o.payment_method, o.total_amount, o.status, o.created_at FROM orders o WHERE $whereSql ORDER BY o.created_at DESC, o.id DESC");
$stmt->execute($params);
$orders = $stmt->fetchAll();

$order = null;
$items = [];
if ($viewId > 0) {
    $stmtO = $pdo->prepare('SELECT * FROM orders WHERE id = :id');
    $stmtO->execute([':id' => $viewId]);
    $order = $stmtO->fetch();
    if ($order) {
        $stmtI = $pdo->prepare('SELECT product_name, unit_price, quantity, subtotal FROM order_items WHERE order_id = :id ORDER BY id ASC');
        $stmtI->execute([':id' => $viewId]);
        $items = $stmtI->fetchAll();
    }
}

require __DIR__ . '/partials/header.php';

$notice = flash_get('notice');
if ($notice) {
    echo '<div class="notice success">' . e($notice) . '</div>';
}
$error = flash_get('error');
if ($error) {
    echo '<div class="notice error">' . e($error) . '</div>';
}
?>
<h1 class="page-title">Pesanan</h1>
<div class="card" style="margin-bottom:14px">
    <form class="filters" method="get" action="<?= e(base_url('/admin/orders.php')) ?>">
        <div class="filters-row">
            <div class="filters-grow">
                <input class="input" name="q" value="<?= e($q) ?>" placeholder="Cari kode/nama/no HP...">
            </div>
            <div class="filters-fit">
                <select class="input" name="status">
                    <option value="" <?= $status === '' ? 'selected' : '' ?>>Semua Status</option>
                    <?php foreach ($allowedStatuses as $s): ?>
                        <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filters-fit">
                <button class="btn" type="submit">Filter</button>
            </div>
        </div>
    </form>
</div>

<div class="split">
    <div class="card">
        <h2 style="margin:0 0 10px">Daftar</h2>
        <table class="table">
            <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td style="font-weight:800"><?= e((string)$o['order_code']) ?></td>
                    <td>
                        <div><?= e((string)$o['customer_name']) ?></div>
                        <div class="muted"><?= e((string)$o['customer_phone']) ?></div>
                    </td>
                    <td><?= e(money((int)$o['total_amount'])) ?></td>
                    <td><?= e((string)$o['status']) ?></td>
                    <td style="width:120px"><a class="btn" href="<?= e(base_url('/admin/orders.php?view=' . (int)$o['id'])) ?>">Detail</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card">
        <h2 style="margin:0 0 10px">Detail</h2>
        <?php if (!$order): ?>
            <div class="notice">Pilih pesanan untuk melihat detail.</div>
        <?php else: ?>
            <div class="stack">
                <div class="row"><div class="muted">Kode</div><div style="font-weight:900"><?= e((string)$order['order_code']) ?></div></div>
                <div class="row"><div class="muted">Nama</div><div><?= e((string)$order['customer_name']) ?></div></div>
                <div class="row"><div class="muted">No HP</div><div><?= e((string)$order['customer_phone']) ?></div></div>
                <div class="row"><div class="muted">Metode</div><div><?= e((string)$order['shipping_method']) ?> / <?= e((string)$order['payment_method']) ?></div></div>
                <div class="row"><div class="muted">Alamat</div><div style="text-align:right;max-width:320px"><?= !empty($order['customer_address']) ? nl2br(e((string)$order['customer_address'])) : '-' ?></div></div>
                <div class="row"><div class="muted">Catatan</div><div style="text-align:right;max-width:320px"><?= !empty($order['notes']) ? nl2br(e((string)$order['notes'])) : '-' ?></div></div>
                <div class="row"><div class="muted">Subtotal</div><div><?= e(money((int)$order['subtotal_amount'])) ?></div></div>
                <div class="row"><div class="muted">Ongkir</div><div><?= e(money((int)$order['shipping_fee'])) ?></div></div>
                <div class="row"><div class="muted">Total</div><div style="font-weight:900"><?= e(money((int)$order['total_amount'])) ?></div></div>
            </div>
            <div style="margin-top:12px">
                <form method="post" action="<?= e(base_url('/admin/orders.php')) ?>" class="row" style="justify-content:flex-start;gap:10px;flex-wrap:wrap">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="set_status">
                    <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
                    <select class="input" name="status" style="width:220px">
                        <?php foreach ($allowedStatuses as $s): ?>
                            <option value="<?= e($s) ?>" <?= (string)$order['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn primary" type="submit">Update Status</button>
                </form>
            </div>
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
            <div style="margin-top:12px">
                <a class="btn" href="<?= e(base_url('/payment.php?code=' . urlencode((string)$order['order_code']) . '&phone=' . urlencode((string)$order['customer_phone']))) ?>">Lihat Invoice (Halaman User)</a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>

