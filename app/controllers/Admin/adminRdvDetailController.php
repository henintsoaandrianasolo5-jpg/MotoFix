<?php
// CONTROLLER ADMIN RDV DETAIL //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/rdv.php';

function adminRdvDetailController()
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
    $rdv = getRdvById($id);

    if (!$rdv) {
        redirectTo('/?url=admin/rdv');
    }

    adminView('rdv/detail', [
        'titre' => 'Détail rendez-vous',
        'rdv' => $rdv
    ]);
}
