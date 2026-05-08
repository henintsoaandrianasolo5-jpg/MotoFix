<?php
// MIDDLEWARE //

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;
if (!$user) {
    header('Location:/?url=connexion');
    exit;
}

if (($user['role'] ?? 'user') === 'admin') {
    return;
}

header('Location:/?url=profil');
exit;
