<?php
// CONTROLLER ADMIN RDV DELETE //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/rdv.php';

function adminRdvDeleteController()
{
    startSessionIfNeeded();

    $user = $_SESSION['user'] ?? null;
    if (!$user) {
        redirectTo('/?url=connexion');
    }

    if (($user['role'] ?? 'user') !== 'admin') {
        redirectTo('/?url=profil');
    }

    $id = (int) ($_GET['id'] ?? 0);

    if ($id > 0) {
        deleteRdv($id);
    }

    redirectTo('/?url=admin/rdv');
}
