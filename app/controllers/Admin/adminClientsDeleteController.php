<?php
// CONTROLLER ADMIN CLIENTS DELETE //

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

function adminClientsDeleteController()
{
    adminClientsCheck();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id > 0) {
        adminDeleteClient($id);
    }

    redirectTo('/?url=admin/clients');
}
