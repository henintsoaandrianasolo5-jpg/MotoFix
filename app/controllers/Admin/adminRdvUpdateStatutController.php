<?php
// CONTROLLER ADMIN RDV UPDATE STATUT //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/rdv.php';

function adminRdvUpdateStatutController()
{
    startSessionIfNeeded();

    $user = $_SESSION['user'] ?? null;
    if (!$user) {
        redirectTo('/?url=connexion');
    }

    if (($user['role'] ?? 'user') !== 'admin') {
        redirectTo('/?url=profil');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectTo('/?url=admin/rdv');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $statut = trim($_POST['statut'] ?? 'en_attente');
    $statutsOk = ['en_attente', 'confirme', 'termine', 'annule'];

    if ($id > 0 && in_array($statut, $statutsOk, true)) {
        updateRdvStatut($id, $statut);
    }

    redirectTo('/?url=admin/rdv');
}
