<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../lib/admin.php';

admin_require_login();

$pageTitle = 'Kategori - ' . $config['app_name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validate($_POST['csrf_token'] ?? null)) {
        flash_set('error', 'Sesi form tidak valid. Silakan coba lagi.');
        redirect('/admin/categories.php');
    }

    $action = (string)($_POST['action'] ?? '');
    if ($action === 'create') {
        $name = trim((string)($_POST['name'] ?? ''));
        $slug = trim((string)($_POST['slug'] ?? ''));
        $isActive = !empty($_POST['is_active']) ? 1 : 0;
        if ($name === '' || $slug === '') {
            flash_set('error', 'Nama dan slug wajib diisi.');
            redirect('/admin/categories.php');
        }
        $stmt = $pdo->prepare('INSERT INTO categories (name, slug, is_active) VALUES (:n, :s, :a)');
        $stmt->execute([':n' => $name, ':s' => $slug, ':a' => $isActive]);
        flash_set('notice', 'Kategori ditambahkan.');
        redirect('/admin/categories.php');
    }

    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim((string)($_POST['name'] ?? ''));
        $slug = trim((string)($_POST['slug'] ?? ''));
        $isActive = !empty($_POST['is_active']) ? 1 : 0;
        if ($id <= 0 || $name === '' || $slug === '') {
            flash_set('error', 'Data kategori tidak valid.');
            redirect('/admin/categories.php');
        }
        $stmt = $pdo->prepare('UPDATE categories SET name = :n, slug = :s, is_active = :a WHERE id = :id');
        $stmt->execute([':n' => $name, ':s' => $slug, ':a' => $isActive, ':id' => $id]);
        flash_set('notice', 'Kategori diperbarui.');
        redirect('/admin/categories.php');
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            flash_set('error', 'Data kategori tidak valid.');
            redirect('/admin/categories.php');
        }
        $stmt = $pdo->prepare('DELETE FROM categories WHERE id = :id');
        $stmt->execute([':id' => $id]);
        flash_set('notice', 'Kategori dihapus.');
        redirect('/admin/categories.php');
    }
}

$categories = $pdo->query('SELECT id, name, slug, is_active, created_at FROM categories ORDER BY name ASC')->fetchAll();
$editId = (int)($_GET['edit'] ?? 0);
$edit = null;
if ($editId > 0) {
    foreach ($categories as $c) {
        if ((int)$c['id'] === $editId) {
            $edit = $c;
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
<h1 class="page-title">Kategori</h1>
<div class="split">
    <div class="card">
        <h2 style="margin:0 0 10px"><?= $edit ? 'Edit Kategori' : 'Tambah Kategori' ?></h2>
        <form method="post" class="stack" action="<?= e(base_url('/admin/categories.php')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
            <?php if ($edit): ?>
                <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
            <?php endif; ?>
            <label for="name">Nama</label>
            <input class="input" id="name" name="name" value="<?= e((string)($edit['name'] ?? '')) ?>" required>
            <label for="slug">Slug</label>
            <input class="input" id="slug" name="slug" value="<?= e((string)($edit['slug'] ?? '')) ?>" required>
            <label>
                <input type="checkbox" name="is_active" value="1" <?= !$edit || !empty($edit['is_active']) ? 'checked' : '' ?>>
                Aktif
            </label>
            <div class="row">
                <button class="btn primary" type="submit"><?= $edit ? 'Simpan' : 'Tambah' ?></button>
                <?php if ($edit): ?>
                    <a class="btn" href="<?= e(base_url('/admin/categories.php')) ?>">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    <div class="card">
        <h2 style="margin:0 0 10px">Daftar</h2>
        <table class="table">
            <thead>
            <tr>
                <th>Nama</th>
                <th>Slug</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td><?= e((string)$c['name']) ?></td>
                    <td class="muted"><?= e((string)$c['slug']) ?></td>
                    <td><?= !empty($c['is_active']) ? 'Aktif' : 'Nonaktif' ?></td>
                    <td style="width:220px">
                        <div class="row" style="justify-content:flex-start;gap:8px">
                            <a class="btn" href="<?= e(base_url('/admin/categories.php?edit=' . (int)$c['id'])) ?>">Edit</a>
                            <form method="post" action="<?= e(base_url('/admin/categories.php')) ?>" onsubmit="return confirm('Hapus kategori ini?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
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

