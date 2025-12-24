<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireRole(?string $role = null): array
{
    if (!isset($_SESSION['user'])) {
        header('Location: index.php');
        exit;
    }

    if ($role && ($_SESSION['user']['role'] ?? null) !== $role) {
        header('Location: index.php');
        exit;
    }

    return $_SESSION['user'];
}

function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
