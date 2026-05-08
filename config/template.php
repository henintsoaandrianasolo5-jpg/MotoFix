<?php
// CONFIG //

function startSessionIfNeeded(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function redirectTo(string $url): void
{
    header('Location:' . $url);
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function old(array $source, string $key, string $default = ''): string
{
    return e($source[$key] ?? $default);
}

function view(string $path, array $data = []): void
{
    extract($data);

    require_once ROOT . '/views/layouts/app-header.php';
    require_once ROOT . '/views/' . $path . '.php';
    require_once ROOT . '/views/layouts/app-footer.php';
}

function adminView(string $path, array $data = []): void
{
    extract($data);

    require_once ROOT . '/app/middlewares/adminAuthMiddleware.php';
    require_once ROOT . '/views/admin/layouts/admin-header.php';
    require_once ROOT . '/views/admin/' . $path . '.php';
    require_once ROOT . '/views/admin/layouts/admin-footer.php';
}
