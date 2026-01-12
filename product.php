<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(404);
    echo 'Produk tidak ditemukan.';
    exit;
}

$stmt = $pdo->prepare('SELECT p.id, p.slug, p.name, p.description, p.price, p.stock, p.weight_grams, p.image_url, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = :id AND p.is_active = 1');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    echo 'Produk tidak ditemukan.';
    exit;
}

$slug = (string)($product['slug'] ?? '');
$imageMap = [
    'brownies-cokelat-lumer'   => 'assets/images/products/fudgy-chocolate-brownie.jpg',
    'cookies-choco-chips'      => 'assets/images/products/classic-choco-chip-cookies.jpg',
    'croissant-butter'         => 'assets/images/products/french-butter-croissant.jpg',
    'cupcake-vanilla-6pcs'     => 'assets/images/products/vanilla-bean-cupcakes-box-of-6.jpg',
    'donat-gula'               => 'assets/images/products/sugar-glazed-donuts.jpg',
    'nastar-keju'              => 'assets/images/products/golden-cheese-nastar.jpg',
    'tart-cokelat-premium'     => 'assets/images/products/dark-chocolate-ganache-tart.jpg',
    'tart-strawberry-mini'     => 'assets/images/products/signature-strawberry-tart.jpg',
];
$displayNameMap = [
    'brownies-cokelat-lumer'   => 'Fudgy Chocolate Brownie',
    'cookies-choco-chips'      => 'Classic Choco Chip Cookies',
    'croissant-butter'         => 'French Butter Croissant',
    'cupcake-vanilla-6pcs'     => 'Vanilla Bean Cupcakes (Box of 6)',
    'donat-gula'               => 'Sugar Glazed Donuts',
    'nastar-keju'              => 'Golden Cheese Nastar',
    'tart-cokelat-premium'     => 'Dark Chocolate Ganache Tart',
    'tart-strawberry-mini'     => 'Signature Strawberry Tart',
];
$displayName = $displayNameMap[$slug] ?? (string)$product['name'];
$pageTitle = $displayName . ' - ' . $config['app_name'];

require __DIR__ . '/partials/header.php';

$error = flash_get('error');
if ($error) {
    echo '<div class="notice error">' . e($error) . '</div>';
}
?>
<div class="split" style="gap: 40px; align-items: start;">
    <div class="card" style="padding: 0; overflow: hidden; border: none; box-shadow: none; background: transparent;">
        <div class="product-thumb" style="height: auto; aspect-ratio: 1/1; background: #f8f9fa; border-radius: var(--radius-md); overflow: hidden;">
            <?php
                $imgPath = $imageMap[$slug] ?? (string)$product['image_url'];
            ?>
            <?php if ($imgPath !== ''): ?>
                <img src="<?= e(asset_ver_url($imgPath)) ?>" alt="<?= e($displayName) ?>" style="object-fit: cover; width: 100%; height: 100%; display: block;">
            <?php else: ?>
                <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=800&q=80" alt="No Image" style="object-fit: cover; width: 100%; height: 100%; display: block; opacity: 0.6;">
            <?php endif; ?>
        </div>
    </div>
    <div class="stack" style="gap:24px">
        <div>
            <h1 class="page-title" style="margin:0 0 8px;font-size:2.5rem"><?= e($displayName) ?></h1>
            <div class="muted" style="margin-bottom:16px;font-size:1.1rem">
                <?php if (!empty($product['category_name'])): ?><span class="badge badge-fresh"><?= e((string)$product['category_name']) ?></span> • <?php endif; ?>
                <?= (int)$product['weight_grams'] ?>g
            </div>
            <div style="line-height:1.8;color:var(--text);font-size:1.05rem">
                <?= nl2br(e((string)($product['description'] ?? ''))) ?>
            </div>
        </div>

        <div class="card" style="background:#f8f9fa;border:none">
            <div class="stack">
                <div class="row">
                    <div class="muted">Harga Satuan</div>
                    <div class="price" style="font-size:1.5rem"><?= e(money((int)$product['price'])) ?></div>
                </div>
                <div class="row">
                    <div class="muted">Stok Tersedia</div>
                    <div style="font-weight:600"><?= (int)$product['stock'] ?> porsi</div>
                </div>
                <hr style="border:0;border-top:1px dashed var(--border);margin:10px 0">
                <form action="<?= e(base_url('/cart_action.php')) ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                    
                    <div style="margin-bottom:16px">
                        <label for="qty">Jumlah Pesanan</label>
                        <input class="input" id="qty" name="qty" type="number" min="1" max="<?= (int)$product['stock'] ?>" value="1" data-qty style="font-size:1.2rem;padding:12px">
                    </div>
                    
                    <div style="display:grid;gap:12px">
                        <button class="btn primary" type="submit" <?= ((int)$product['stock'] <= 0) ? 'disabled' : '' ?> style="width:100%;padding:14px;font-size:1.1rem">
                            <?= ((int)$product['stock'] <= 0) ? 'Stok Habis' : 'Tambah ke Keranjang' ?>
                        </button>
                        <a class="btn" href="<?= e(base_url('/cart.php')) ?>" style="width:100%">Lihat Keranjang</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
