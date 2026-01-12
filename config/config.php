<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '/';
$dir = str_replace('\\', '/', dirname($scriptName));
$dir = ($dir === '/' || $dir === '.' || $dir === '\\') ? '' : rtrim($dir, '/');
if (preg_match('#/admin$#', $dir)) {
    $dir = dirname($dir);
    $dir = str_replace('\\', '/', $dir);
    $dir = ($dir === '/' || $dir === '.' || $dir === '\\') ? '' : rtrim($dir, '/');
}

return [
    'app_name' => "D'Is Backery",
    'base_url' => $scheme . '://' . $host . $dir,
    'db' => [
        'host' => '127.0.0.1',
        'name' => 'toko_web',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
];
