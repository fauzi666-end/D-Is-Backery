<?php
declare(strict_types=1);

if (!isset($config)) {
    $config = require __DIR__ . '/../config/config.php';
}
require_once __DIR__ . '/../lib/helpers.php';

$pageTitle = $pageTitle ?? $config['app_name'];
$currentPage = basename($_SERVER['PHP_SELF']);

function isActive($page, $current) {
    return $page === $current ? 'active' : '';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🥐</text></svg>">
    <link rel="stylesheet" href="<?= e(base_url('/assets/css/style.css')) ?>">
    <script>
      window.BASE_URL = <?= json_encode(base_url('')) ?>;
      window.API_SEARCH = <?= json_encode(base_url('/api/search.php')) ?>;
    </script>
</head>
<body>
<header class="site-header">
    <div class="container header-row">
        <a class="brand" href="<?= e(base_url('/index.php')) ?>">
            <div class="brand-logo" style="color:var(--primary)">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                </svg>
            </div>
            <span style="font-family:var(--font-heading);font-weight:700;font-size:1.5rem;color:var(--text-dark)"><?= e($config['app_name']) ?></span>
        </a>
        <nav class="nav">
            <a href="<?= e(base_url('/index.php')) ?>" class="<?= isActive('index.php', $currentPage) ?>">Katalog</a>
            <a href="<?= e(base_url('/track_order.php')) ?>" class="<?= isActive('track_order.php', $currentPage) ?>">Lacak Pesanan</a>
            <a href="<?= e(base_url('/about.php')) ?>" class="<?= isActive('about.php', $currentPage) ?>">Tentang</a>
            <a href="<?= e(base_url('/contact.php')) ?>" class="<?= isActive('contact.php', $currentPage) ?>">Kontak</a>
            <a href="<?= e(base_url('/cart.php')) ?>" class="<?= isActive('cart.php', $currentPage) ?>">Keranjang (<?= cart_count() ?>)</a>
        </nav>
    </div>
</header>
<main class="<?= $currentPage === 'index.php' ? '' : 'container' ?>">
