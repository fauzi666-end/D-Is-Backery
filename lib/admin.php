<?php
declare(strict_types=1);

function admin_is_logged_in(): bool
{
    return !empty($_SESSION['admin']['id']);
}

function admin_user_id(): int
{
    return (int)($_SESSION['admin']['id'] ?? 0);
}

function admin_login(int $id, string $username): void
{
    session_regenerate_id(true);
    $_SESSION['admin'] = [
        'id' => $id,
        'username' => $username,
    ];
}

function admin_logout(): void
{
    unset($_SESSION['admin']);
}

function admin_require_login(): void
{
    if (!admin_is_logged_in()) {
        redirect('/admin/login.php');
    }
}

