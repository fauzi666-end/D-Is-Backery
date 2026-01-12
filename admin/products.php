<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../lib/admin.php';

admin_require_login();

$pageTitle = 'Produk - ' . $config['app_name'];

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();
$catOptions = [];
foreach ($categories as $c) {
    $catOptions[(int)$c['id']] = (string)$c['name'];
}

function save_upload(array $file): ?string
{
    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return null;
    }

    $name = (string)($file['name'] ?? '');
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
    if (!in_array($ext, $allowed, true)) {
        return null;
    }

    $dir = __DIR__ . '/../uploads/products';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $safe = 'p_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $target = $dir . '/' . $safe;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return null;
    }
    return 'uploads/products/' . $safe;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validate($_POST['csrf_token'] ?? null)) {
        flash_set('error', 'Sesi form tidak valid. Silakan coba lagi.');
        redirect('/admin/products.php');
    }

    $action = (string)($_POST['action'] ?? '');

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            flash_set('error', 'Data produk tidak valid.');
            redirect('/admin/products.php');
        }
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        flash_set('notice', 'Produk dihapus.');
        redirect('/admin/products.php');
    }

    $id = (int)($_POST['id'] ?? 0);
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $name = trim((string)($_POST['name'] ?? ''));
    $slug = trim((string)($_POST['slug'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $price = (int)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $weight = (int)($_POST['weight_grams'] ?? 0);
    $isActive = !empty($_POST['is_active']) ? 1 : 0;
    $isFeatured = !empty($_POST['is_featured']) ? 1 : 0;

    if ($name === '' || $slug === '' || $price <= 0) {
        flash_set('error', 'Nama, slug, dan harga wajib diisi.');
        redirect('/admin/products.php');
    }

    $imageUrl = trim((string)($_POST['image_url'] ?? ''));
    $uploaded = null;
    if (isset($_FILES['image_file'])) {
        $uploaded = save_upload($_FILES['image_file']);
    }
    if ($uploaded !== null) {
        $imageUrl = $uploaded;
    }

    if ($action === 'create') {
        $stmt = $pdo->prepare('INSERT INTO products (category_id, name, slug, description, price, stock, weight_grams, image_url, is_active, is_featured) VALUES (:cat, :name, :slug, :desc, :price, :stock, :weight, :img, :active, :featured)');
        $stmt->execute([
            ':cat' => $categoryId > 0 ? $categoryId : null,
            ':name' => $name,
            ':slug' => $slug,
            ':desc' => $description !== '' ? $description : null,
            ':price' => $price,
            ':stock' => max(0, $stock),
            ':weight' => max(0, $weight),
            ':img' => $imageUrl !== '' ? $imageUrl : null,
            ':active' => $isActive,
            ':featured' => $isFeatured,
        ]);
        flash_set('notice', 'Produk ditambahkan.');
        redirect('/admin/products.php');
    }

    if ($action === 'update') {
        if ($id <= 0) {
            flash_set('error', 'Data produk tidak valid.');
            redirect('/admin/products.php');
        }
        $stmt = $pdo->prepare('UPDATE products SET category_id = :cat, name = :name, slug = :slug, description = :desc, price = :price, stock = :stock, weight_grams = :weight, image_url = :img, is_active = :active, is_featured = :featured WHERE id = :id');
        $stmt->execute([
            ':cat' => $categoryId > 0 ? $categoryId : null,
            ':name' => $name,
            ':slug' => $slug,
            ':desc' => $description !== '' ? $description : null,
            ':price' => $price,
            ':stock' => max(0, $stock),
            ':weight' => max(0, $weight),
            ':img' => $imageUrl !== '' ? $imageUrl : null,
            ':active' => $isActive,
            ':featured' => $isFeatured,
            ':id' => $id,
        ]);
        flash_set('notice', 'Produk diperbarui.');
        redirect('/admin/products.php');
    }
}

$q = trim((string)($_GET['q'] ?? ''));
$stmt = $pdo->prepare('SELECT p.id, p.category_id, p.name, p.slug, p.description, p.price, p.stock, p.weight_grams, p.image_url, p.is_active, p.is_featured, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE (:q = "" OR p.name LIKE :qlike OR p.slug LIKE :qlike) ORDER BY p.created_at DESC, p.id DESC');
$stmt->execute([
    ':q' => $q,
    ':qlike' => '%' . $q . '%',
]);
$products = $stmt->fetchAll();

$editId = (int)($_GET['edit'] ?? 0);
$edit = null;
if ($editId > 0) {
    foreach ($products as $p) {
        if ((int)$p['id'] === $editId) {
            $edit = $p;
            break;
        }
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
<h1 class="page-title">Produk</h1>
<div class="card" style="margin-bottom:14px">
    <form class="filters" method="get" action="<?= e(base_url('/admin/products.php')) ?>">
        <div class="filters-row">
            <div class="filters-grow">
                <input class="input" name="q" value="<?= e($q) ?>" placeholder="Cari nama atau slug...">
            </div>
            <div class="filters-fit">
                <button class="btn" type="submit">Cari</button>
            </div>
            <div class="filters-fit">
                <a class="btn" href="<?= e(base_url('/admin/products.php')) ?>">Reset</a>
            </div>
        </div>
    </form>
</div>

<div class="split">
    <div class="card">
        <h2 style="margin:0 0 10px"><?= $edit ? 'Edit Produk' : 'Tambah Produk' ?></h2>
        <form method="post" class="stack" enctype="multipart/form-data" action="<?= e(base_url('/admin/products.php')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
            <?php if ($edit): ?>
                <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
            <?php endif; ?>

            <label for="category_id">Kategori</label>
            <select class="input" id="category_id" name="category_id">
                <option value="0">—</option>
                <?php foreach ($catOptions as $id => $name): ?>
                    <option value="<?= $id ?>" <?= $edit && (int)($edit['category_id'] ?? 0) === $id ? 'selected' : '' ?>><?= e($name) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="name">Nama</label>
            <input class="input" id="name" name="name" value="<?= e((string)($edit['name'] ?? '')) ?>" required>

            <label for="slug">Slug</label>
            <input class="input" id="slug" name="slug" value="<?= e((string)($edit['slug'] ?? '')) ?>" required>

            <label for="description">Deskripsi</label>
            <textarea id="description" name="description"><?= e((string)($edit['description'] ?? '')) ?></textarea>

            <div class="split" style="grid-template-columns:repeat(3,minmax(0,1fr))">
                <div>
                    <label for="price">Harga</label>
                    <input class="input" id="price" name="price" type="number" min="1" value="<?= e((string)($edit['price'] ?? '')) ?>" required>
                </div>
                <div>
                    <label for="stock">Stok</label>
                    <input class="input" id="stock" name="stock" type="number" min="0" value="<?= e((string)($edit['stock'] ?? '0')) ?>" required>
                </div>
                <div>
                    <label for="weight_grams">Berat (g)</label>
                    <input class="input" id="weight_grams" name="weight_grams" type="number" min="0" value="<?= e((string)($edit['weight_grams'] ?? '0')) ?>">
                </div>
            </div>

            <label for="image_url">Image URL (opsional)</label>
            <input class="input" id="image_url" name="image_url" value="<?= e((string)($edit['image_url'] ?? '')) ?>" placeholder="assets/images/... atau URL">

            <label for="image_file">Upload Gambar (opsional)</label>
            <input class="input" id="image_file" name="image_file" type="file" accept=".jpg,.jpeg,.png,.webp,.svg">

            <label>
                <input type="checkbox" name="is_active" value="1" <?= !$edit || !empty($edit['is_active']) ? 'checked' : '' ?>>
                Aktif
            </label>
            <label>
                <input type="checkbox" name="is_featured" value="1" <?= $edit && !empty($edit['is_featured']) ? 'checked' : '' ?>>
                Terlaris
            </label>

            <div class="row">
                <button class="btn primary" type="submit"><?= $edit ? 'Simpan' : 'Tambah' ?></button>
                <?php if ($edit): ?>
                    <a class="btn" href="<?= e(base_url('/admin/products.php')) ?>">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    <div class="card">
        <h2 style="margin:0 0 10px">Daftar Produk</h2>
        <table class="table">
            <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td>
                        <div style="font-weight:800"><?= e((string)$p['name']) ?></div>
                        <div class="muted"><?= e((string)($p['category_name'] ?? '-')) ?> • <?= e((string)$p['slug']) ?></div>
                    </td>
                    <td><?= e(money((int)$p['price'])) ?></td>
                    <td><?= (int)$p['stock'] ?></td>
                    <td><?= !empty($p['is_active']) ? 'Aktif' : 'Nonaktif' ?><?= !empty($p['is_featured']) ? ' • Terlaris' : '' ?></td>
                    <td style="width:240px">
                        <div class="row" style="justify-content:flex-start;gap:8px">
                            <a class="btn" href="<?= e(base_url('/admin/products.php?edit=' . (int)$p['id'])) ?>">Edit</a>
                            <form method="post" action="<?= e(base_url('/admin/products.php')) ?>" onsubmit="return confirm('Hapus produk ini?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <button class="btn danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>

