<?php
// CONTROLLER ADMIN CLIENTS DETAIL //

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

function adminClientsDetailController()
{
    adminClientsCheck();

    $id = (int) ($_GET['id'] ?? 0);
    $client = adminGetClientById($id);

    if (!$client) {
        redirectTo('/?url=admin/clients');
    }

    $commandes = adminGetCommandesByClientId($id);

    adminView('clients/detail', [
        'titre' => 'Détail client',
        'client' => $client,
        'commandes' => $commandes
    ]);
}
