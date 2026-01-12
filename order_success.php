<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$pageTitle = 'Pesanan Berhasil - ' . $config['app_name'];
require __DIR__ . '/partials/header.php';

$code = trim((string)($_GET['code'] ?? ''));
$phone = trim((string)($_GET['phone'] ?? ''));

if ($code === '' || $phone === '') {
    echo '<div class="container" style="padding:100px 0;text-align:center">Data tidak valid. <a href="' . e(base_url('/index.php')) . '">Kembali ke Beranda</a></div>';
    require __DIR__ . '/partials/footer.php';
    exit;
}
?>

<div class="container" style="text-align:center;padding:80px 0">
    <div style="font-size:5rem;margin-bottom:24px;color:var(--success)">🎉</div>
    <h1 style="font-size:2.5rem;margin-bottom:16px">Terima Kasih!</h1>
    <p style="font-size:1.2rem;margin-bottom:40px;opacity:0.8">Pesanan Anda telah kami terima dan sedang diproses.</p>
    
    <div class="card" style="max-width:500px;margin:0 auto;text-align:left;background:#FFFBF5;border:1px solid var(--primary-light)">
        <h3 style="border-bottom:1px solid var(--primary-light);padding-bottom:16px;margin-bottom:16px">Detail Pesanan</h3>
        <div class="stack">
            <div class="row">
                <div class="muted">Kode Pesanan</div>
                <div style="font-weight:800;font-size:1.2rem;letter-spacing:1px;color:var(--primary)"><?= e($code) ?></div>
            </div>
            <div class="row">
                <div class="muted">No. WhatsApp</div>
                <div style="font-weight:600"><?= e($phone) ?></div>
            </div>
            <div class="notice" style="margin:16px 0 0;font-size:0.9rem;background:white">
                Simpan kode ini untuk melacak status pesanan Anda.
            </div>
        </div>
    </div>
    
    <div style="margin-top:40px;display:flex;gap:16px;justify-content:center">
        <a href="<?= e(base_url('/track_order.php?code=' . urlencode($code) . '&phone=' . urlencode($phone))) ?>" class="btn primary">Lacak Pesanan</a>
        <a href="<?= e(base_url('/index.php')) ?>" class="btn secondary" style="color:var(--text);border-color:var(--border)">Kembali ke Beranda</a>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
