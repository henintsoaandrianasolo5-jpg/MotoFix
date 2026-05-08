<?php
// CONTROLLER ADMIN CLIENTS EDIT //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/user.php';

if (!function_exists('adminClientsCheck')) {
function adminClientsCheck()
{
    startSessionIfNeeded();

    $user = $_SESSION['user'] ?? null;
    if (!$user) {
        redirectTo('/?url=connexion');
    }

    if (($user['role'] ?? 'user') !== 'admin') {
        redirectTo('/?url=profil');
    }
}
}

function adminClientsEditController()
{
    adminClientsCheck();

    $id = (int) ($_GET['id'] ?? 0);
    $client = adminGetClientById($id);

    if (!$client) {
        redirectTo('/?url=admin/clients');
    }

    $errors = [];

    adminView('clients/edit', [
        'titre' => 'Modifier client',
        'client' => $client,
        'errors' => $errors
    ]);
}
