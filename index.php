<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$pageTitle = 'Katalog Kue - ' . $config['app_name'];

$q = trim((string)($_GET['q'] ?? ''));
$cat = trim((string)($_GET['cat'] ?? ''));
$sort = trim((string)($_GET['sort'] ?? 'latest'));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;
$offset = ($page - 1) * $perPage;

$stmtCats = $pdo->query('SELECT id, name, slug FROM categories WHERE is_active = 1 ORDER BY name ASC');
$categories = $stmtCats->fetchAll();

$where = ['p.is_active = 1'];
$params = [];
if ($q !== '') {
    $where[] = '(p.name LIKE :q_name OR p.description LIKE :q_desc)';
    $params[':q_name'] = '%' . $q . '%';
    $params[':q_desc'] = '%' . $q . '%';
}
if ($cat !== '') {
    $where[] = 'c.slug = :cat';
    $params[':cat'] = $cat;
}

$orderBy = 'p.created_at DESC, p.id DESC';
if ($sort === 'price_asc') {
    $orderBy = 'p.price ASC, p.id DESC';
} elseif ($sort === 'price_desc') {
    $orderBy = 'p.price DESC, p.id DESC';
} elseif ($sort === 'featured') {
    $orderBy = 'p.is_featured DESC, p.created_at DESC, p.id DESC';
}

$whereSql = implode(' AND ', $where);

$stmtCount = $pdo->prepare("SELECT COUNT(*) AS c FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE $whereSql");
$stmtCount->execute($params);
$total = (int)($stmtCount->fetch()['c'] ?? 0);
$totalPages = max(1, (int)ceil($total / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$stmt = $pdo->prepare("SELECT p.id, p.slug, p.name, p.price, p.stock, p.weight_grams, p.image_url, p.is_featured, c.name AS category_name, c.slug AS category_slug
    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    WHERE $whereSql
    ORDER BY $orderBy
    LIMIT :limit OFFSET :offset");
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();

require __DIR__ . '/partials/header.php';

$flash = flash_get('notice');
if ($flash) {
    echo '<div class="notice success" style="margin:20px 0">' . e($flash) . '</div>';
}
?>

<!-- Hero Section -->
<div class="hero">
    <div class="hero-bg"></div>
    <div class="hero-card fade-in-up">
        <div class="hero-badge">PREMIUM <?= e($config['app_name']) ?> • SEMARANG</div>
        <h1 class="hero-title">Rasakan Kelembutan <br>Roti Istimewa</h1>
        <div class="hero-sub">Dibuat dengan cinta dan bahan-bahan premium pilihan untuk menemani momen spesial Anda setiap hari.</div>
        <div class="hero-actions">
            <a class="btn primary" href="#katalog">Pesan Sekarang</a>
            <a class="btn secondary" href="<?= e(base_url('/contact.php')) ?>">Lokasi Toko</a>
        </div>
    </div>
</div>

<div class="container">
    
    <?php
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
    ?>
    
    <!-- Value Props -->
    <div class="value-props-section minimalist">
        <h2 class="section-title">Kenapa D'Is Bakery?</h2>
        <div class="value-grid">
            <div class="value-item">
                <div class="icon-simple">🌾</div>
                <h3>Bahan Premium</h3>
                <p>Tanpa pengawet, 100% mentega asli.</p>
            </div>
            <div class="value-item">
                <div class="icon-simple">👨‍🍳</div>
                <h3>Artisan Made</h3>
                <p>Dibuat oleh tangan ahli.</p>
            </div>
            <div class="value-item">
                <div class="icon-simple">⚡</div>
                <h3>Selalu Segar</h3>
                <p>Dipanggang setiap pagi.</p>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div id="katalog" class="catalog-header">
        <h2 class="section-title" style="margin-bottom:0;text-align:left">Katalog Produk</h2>
        <div class="filters">
            <form method="get" action="<?= e(base_url('/index.php')) ?>#katalog" class="search-form">
                <input type="hidden" name="cat" value="<?= e($cat) ?>">
                <div class="search-bar">
                    <input class="input search-input" id="search-input" name="q" value="<?= e($q) ?>" placeholder="Cari roti favoritmu..." autocomplete="off">
                    <div id="search-results" class="search-dropdown"></div>
                    <button type="submit" class="btn-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </button>
                </div>
                <select class="input sort-select" name="sort" onchange="this.form.submit()">
                    <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>>Terbaru</option>
                    <option value="featured" <?= $sort === 'featured' ? 'selected' : '' ?>>Paling Laris</option>
                    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                </select>
            </form>
        </div>
    </div>

    <div class="category-chips">
        <a class="chip <?= $cat === '' ? 'active' : '' ?>" href="<?= e(base_url('/index.php?q=' . urlencode($q) . '&sort=' . $sort)) ?>#katalog">Semua</a>
        <?php foreach ($categories as $c): ?>
            <a class="chip <?= $cat === (string)$c['slug'] ? 'active' : '' ?>" href="<?= e(base_url('/index.php?' . qs(['q' => $q, 'sort' => $sort, 'cat' => (string)$c['slug']]))) ?>#katalog"><?= e((string)$c['name']) ?></a>
        <?php endforeach; ?>
    </div>

    <!-- Product Grid -->
    <?php if (!$products): ?>
        <div class="notice" style="text-align:center;padding:40px">
            <h3>Produk tidak tersedia</h3>
            <p><?= $q !== '' ? 'Tidak ada hasil untuk "' . e($q) . '".' : 'Belum ada produk pada filter ini.' ?></p>
            <p>Coba kata kunci lain, ubah kategori, atau lihat semua produk.</p>
        </div>
    <?php else: ?>
        <div class="grid product-grid">
            <?php foreach ($products as $p): ?>
                <div class="card product-card">
                    <div class="product-thumb">
                        <a href="<?= e(base_url('/product.php?id=' . (int)$p['id'])) ?>">
                            <?php
                                $slug = (string)($p['slug'] ?? '');
                                $imgPath = $imageMap[$slug] ?? (string)$p['image_url'];
                                $displayName = $displayNameMap[$slug] ?? (string)$p['name'];
                            ?>
                            <?php if ($imgPath !== ''): ?>
                                <img src="<?= e(asset_ver_url($imgPath)) ?>" alt="<?= e($displayName) ?>">
                            <?php else: ?>
                                <div class="no-image">🍰</div>
                            <?php endif; ?>
                        </a>
                        <?php if (!empty($p['is_featured'])): ?>
                            <span class="badge badge-best">BEST SELLER</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($p['category_name'])): ?>
                            <div class="product-cat"><?= e((string)$p['category_name']) ?></div>
                        <?php endif; ?>
                        <h3 class="product-title">
                            <a href="<?= e(base_url('/product.php?id=' . (int)$p['id'])) ?>"><?= e($displayName) ?></a>
                        </h3>
                        <div class="product-meta">
                            <span class="product-price"><?= e(money((int)$p['price'])) ?></span>
                            <span class="product-stock">Stok: <?= (int)$p['stock'] ?></span>
                        </div>
                        <a class="btn primary full-width" href="<?= e(base_url('/product.php?id=' . (int)$p['id'])) ?>">Beli</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="pager" style="margin: 60px 0">
                <?php $baseParams = ['q' => $q, 'cat' => $cat, 'sort' => $sort]; ?>
                <a class="btn" style="background:white;border:1px solid var(--border)" href="<?= e(base_url('/index.php?' . qs(array_merge($baseParams, ['page' => max(1, $page - 1)])))) ?>#katalog" <?= $page <= 1 ? 'aria-disabled="true"' : '' ?>>← Prev</a>
                <div style="display:flex;align-items:center;font-weight:600;color:var(--muted)">Page <?= $page ?> of <?= $totalPages ?></div>
                <a class="btn" style="background:white;border:1px solid var(--border)" href="<?= e(base_url('/index.php?' . qs(array_merge($baseParams, ['page' => min($totalPages, $page + 1)])))) ?>#katalog" <?= $page >= $totalPages ? 'aria-disabled="true"' : '' ?>>Next →</a>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
