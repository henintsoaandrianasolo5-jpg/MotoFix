<?php
// CONFIG //

define("ROOT", dirname(__DIR__));

function url(string $route = ''): string {
    $route = ltrim($route, '/');
    return '/?url=' . $route;
}

function isActive(string $route): bool {
    $current = $_GET['url'] ?? '';
    return $current === $route;
}

function isActiveIn(array $routes): bool {
    $current = $_GET['url'] ?? '';
    return in_array($current, $routes, true);
}
