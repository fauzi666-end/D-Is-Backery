<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../lib/admin.php';

admin_require_login();

$pageTitle = 'Dashboard - ' . $config['app_name'];

$stats = [
    'products' => 0,
    'orders_new' => 0,
    'orders_total' => 0,
];

$stats['products'] = (int)($pdo->query('SELECT COUNT(*) AS c FROM products')->fetch()['c'] ?? 0);
$stats['orders_total'] = (int)($pdo->query('SELECT COUNT(*) AS c FROM orders')->fetch()['c'] ?? 0);
$stmtNew = $pdo->prepare('SELECT COUNT(*) AS c FROM orders WHERE status = :s');
$stmtNew->execute([':s' => 'new']);
$stats['orders_new'] = (int)($stmtNew->fetch()['c'] ?? 0);

require __DIR__ . '/partials/header.php';
?>
<h1 class="page-title">Dashboard</h1>
<div class="grid">
    <div class="card">
        <div class="muted">Produk</div>
        <div style="font-size:2rem;font-weight:900"><?= $stats['products'] ?></div>
        <div style="margin-top:10px"><a class="btn" href="<?= e(base_url('/admin/products.php')) ?>">Kelola Produk</a></div>
    </div>
    <div class="card">
        <div class="muted">Pesanan Baru</div>
        <div style="font-size:2rem;font-weight:900"><?= $stats['orders_new'] ?></div>
        <div style="margin-top:10px"><a class="btn" href="<?= e(base_url('/admin/orders.php?status=new')) ?>">Lihat Pesanan</a></div>
    </div>
    <div class="card">
        <div class="muted">Total Pesanan</div>
        <div style="font-size:2rem;font-weight:900"><?= $stats['orders_total'] ?></div>
        <div style="margin-top:10px"><a class="btn" href="<?= e(base_url('/admin/orders.php')) ?>">Semua Pesanan</a></div>
    </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>

