<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../lib/admin.php';

$pageTitle = 'Login Admin - ' . $config['app_name'];

if (admin_is_logged_in()) {
    redirect('/admin/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validate($_POST['csrf_token'] ?? null)) {
        flash_set('error', 'Sesi form tidak valid. Silakan coba lagi.');
        redirect('/admin/login.php');
    }

    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admin_users WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, (string)$user['password_hash'])) {
        flash_set('error', 'Username atau password salah.');
        redirect('/admin/login.php');
    }

    admin_login((int)$user['id'], (string)$user['username']);
    $stmtUp = $pdo->prepare('UPDATE admin_users SET last_login_at = NOW() WHERE id = :id');
    $stmtUp->execute([':id' => (int)$user['id']]);
    redirect('/admin/index.php');
}

require __DIR__ . '/partials/header.php';

$error = flash_get('error');
if ($error) {
    echo '<div class="notice error">' . e($error) . '</div>';
}
?>
<h1 class="page-title">Login Admin</h1>
<div class="split">
    <div class="card">
        <form method="post" class="stack" action="<?= e(base_url('/admin/login.php')) ?>">
            <?= csrf_field() ?>
            <label for="username">Username</label>
            <input class="input" id="username" name="username" required autocomplete="username">
            <label for="password">Password</label>
            <input class="input" id="password" name="password" type="password" required autocomplete="current-password">
            <button class="btn primary" type="submit">Masuk</button>
        </form>
        <div class="notice">Default: admin / admin123</div>
    </div>
    <div class="card">
        <h2 style="margin:0 0 10px">Akses</h2>
        <div class="muted">Kelola produk, kategori, dan status pesanan dari sini.</div>
    </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>

