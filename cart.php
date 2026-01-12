<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$pageTitle = 'Keranjang Belanja - ' . $config['app_name'];

$cart = cart_get();
$items = [];
$grandTotal = 0;

if ($cart) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id, name, price, stock, image_url FROM products WHERE id IN ($placeholders) AND is_active = 1");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();

    $byId = [];
    foreach ($products as $p) {
        $byId[(int)$p['id']] = $p;
    }

    foreach ($cart as $productId => $qty) {
        if (!isset($byId[$productId])) {
            continue;
        }
        $p = $byId[$productId];
        $unit = (int)$p['price'];
        $q = (int)$qty;
        $sub = $unit * $q;
        $grandTotal += $sub;
        $items[] = [
            'product' => $p,
            'qty' => $q,
            'subtotal' => $sub,
        ];
    }
}

require __DIR__ . '/partials/header.php';

$error = flash_get('error');
if ($error) {
    echo '<div class="container"><div class="notice error" style="margin-top:20px">' . e($error) . '</div></div>';
}
?>

<div class="container" style="margin-top:40px;margin-bottom:80px">
    <h1 class="page-title" style="text-align:left;margin-bottom:32px">Keranjang Belanja</h1>
    
    <?php if (!$items): ?>
        <div class="card" style="text-align:center;padding:60px 20px">
            <div style="font-size:4rem;margin-bottom:20px">🛒</div>
            <h2 style="margin-bottom:16px">Keranjang Kosong</h2>
            <p class="muted" style="margin-bottom:32px">Wah, keranjangmu masih kosong nih. Yuk isi dengan kue-kue lezat!</p>
            <a href="<?= e(base_url('/index.php')) ?>" class="btn primary">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <form action="<?= e(base_url('/cart_action.php')) ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update">
            
            <div class="split" style="gap:40px;grid-template-columns:2fr 1fr">
                <div class="stack">
                    <div class="card" style="padding:0;overflow:hidden">
                        <table class="table" style="margin:0">
                            <thead>
                            <tr>
                                <th style="padding-left:24px">Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th style="text-align:right;padding-right:24px">Subtotal</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($items as $row): ?>
                                <?php $p = $row['product']; ?>
                                <tr>
                                    <td style="padding-left:24px">
                                        <div class="row" style="justify-content:flex-start;gap:16px">
                                            <div class="product-thumb" style="width:64px;height:64px;border-radius:8px">
                                                <?php if (!empty($p['image_url'])): ?>
                                                    <img src="<?= e(asset_url((string)$p['image_url'])) ?>" alt="<?= e((string)$p['name']) ?>">
                                                <?php else: ?>
                                                    <div style="width:100%;height:100%;background:#f8f9fa;display:flex;align-items:center;justify-content:center">🍰</div>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <div style="font-weight:700;margin-bottom:4px"><?= e((string)$p['name']) ?></div>
                                                <div class="muted" style="font-size:0.85rem">Stok: <?= (int)$p['stock'] ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= e(money((int)$p['price'])) ?></td>
                                    <td style="width:120px">
                                        <input class="input" name="qty[<?= (int)$p['id'] ?>]" type="number" min="1" max="<?= (int)$p['stock'] ?>" value="<?= (int)$row['qty'] ?>" data-qty style="text-align:center">
                                    </td>
                                    <td style="text-align:right;font-weight:600;padding-right:24px"><?= e(money((int)$row['subtotal'])) ?></td>
                                    <td style="width:50px;text-align:center">
                                        <button type="submit" name="remove_id" value="<?= (int)$p['id'] ?>" style="background:none;border:none;color:var(--danger);cursor:pointer;padding:8px" title="Hapus">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div style="display:flex;justify-content:space-between;align-items:center">
                        <a class="btn secondary" href="<?= e(base_url('/index.php')) ?>" style="color:var(--text);border-color:var(--border)">← Lanjut Belanja</a>
                        <button class="btn" type="submit" style="background:var(--text);color:white">Update Keranjang</button>
                    </div>
                </div>

                <div class="stack">
                    <div class="card" style="background:#FFFBF5;border:1px solid var(--primary-light)">
                        <h3 style="margin-bottom:24px">Ringkasan Pesanan</h3>
                        <div class="stack">
                            <div class="row">
                                <div class="muted">Total Item</div>
                                <div><?= count($items) ?> item</div>
                            </div>
                            <div class="row" style="padding-top:16px;border-top:1px dashed var(--primary-light)">
                                <div style="font-weight:700;font-size:1.1rem">Total Belanja</div>
                                <div class="price" style="font-size:1.4rem"><?= e(money($grandTotal)) ?></div>
                            </div>
                            <div style="margin-top:24px">
                                <a href="<?= e(base_url('/checkout.php')) ?>" class="btn primary" style="width:100%;justify-content:center">
                                    Checkout Sekarang
                                </a>
                            </div>
                            <div class="muted" style="text-align:center;font-size:0.85rem;margin-top:12px">
                                Belum termasuk ongkos kirim
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
