<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function money(int|float $amount): string
{
    return 'Rp ' . number_format((float)$amount, 0, ',', '.');
}

function base_url(string $path = ''): string
{
    global $config;
    $base = rtrim((string)($config['base_url'] ?? ''), '/');
    if ($path === '') {
        return $base;
    }
    return $base . '/' . ltrim($path, '/');
}

function asset_url(?string $path): string
{
    $p = trim((string)$path);
    if ($p === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $p)) {
        return $p;
    }
    return base_url('/' . ltrim($p, '/'));
}

function asset_ver_url(?string $path): string
{
    $p = trim((string)$path);
    if ($p === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $p)) {
        return $p;
    }
    $abs = realpath(__DIR__ . '/../' . ltrim($p, '/')) ?: '';
    $v = ($abs && is_file($abs)) ? (string)filemtime($abs) : '';
    $url = asset_url($p);
    if ($v === '') {
        return $url;
    }
    return strpos($url, '?') !== false ? ($url . '&v=' . $v) : ($url . '?v=' . $v);
}

function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_validate(?string $token): bool
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        return false;
    }
    $t = (string)$token;
    if ($t === '') {
        return false;
    }
    return hash_equals((string)$_SESSION['csrf_token'], $t);
}

function flash_set(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function flash_get(string $key): ?string
{
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }
    $message = (string)$_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $message;
}

function cart_get(): array
{
    $cart = $_SESSION['cart'] ?? [];
    if (!is_array($cart)) {
        return [];
    }
    $clean = [];
    foreach ($cart as $productId => $qty) {
        $pid = (int)$productId;
        $q = (int)$qty;
        if ($pid > 0 && $q > 0) {
            $clean[$pid] = $q;
        }
    }
    return $clean;
}

function cart_set(array $cart): void
{
    $clean = [];
    foreach ($cart as $productId => $qty) {
        $pid = (int)$productId;
        $q = (int)$qty;
        if ($pid > 0 && $q > 0) {
            $clean[$pid] = $q;
        }
    }
    $_SESSION['cart'] = $clean;
}

function cart_clear(): void
{
    unset($_SESSION['cart']);
}

function cart_count(): int
{
    $count = 0;
    foreach (cart_get() as $qty) {
        $count += (int)$qty;
    }
    return $count;
}

function qs(array $params): string
{
    $clean = [];
    foreach ($params as $k => $v) {
        if ($v === null) {
            continue;
        }
        if (is_string($v) && trim($v) === '') {
            continue;
        }
        $clean[$k] = $v;
    }
    return http_build_query($clean);
}
