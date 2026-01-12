<?php
declare(strict_types=1);

if (!isset($config) || !is_array($config)) {
    $config = require __DIR__ . '/config.php';
}

$db = $config['db'];

$dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $db['host'], $db['name'], $db['charset']);

try {
    $pdo = new PDO($dsn, $db['user'], $db['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Gagal koneksi database. Periksa konfigurasi DB di config/config.php.';
    exit;
}

return $pdo;
