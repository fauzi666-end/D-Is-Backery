<?php
declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';
require_once __DIR__ . '/../../lib/admin.php';

$pageTitle = $pageTitle ?? 'Admin - ' . ($config['app_name'] ?? 'Toko');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e(base_url('/assets/css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-row">
        <a class="brand" href="<?= e(base_url('/admin/index.php')) ?>">Admin</a>
        <nav class="nav">
            <a href="<?= e(base_url('/admin/products.php')) ?>">Produk</a>
            <a href="<?= e(base_url('/admin/categories.php')) ?>">Kategori</a>
            <a href="<?= e(base_url('/admin/orders.php')) ?>">Pesanan</a>
            <a href="<?= e(base_url('/index.php')) ?>">Lihat Toko</a>
            <a href="<?= e(base_url('/admin/logout.php')) ?>">Logout</a>
        </nav>
    </div>
</header>
<main class="container">

