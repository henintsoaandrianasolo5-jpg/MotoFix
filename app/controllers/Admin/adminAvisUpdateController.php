<?php
// CONTROLLER ADMIN AVIS UPDATE //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/avis.php';

function adminAvisUpdateController()
{
    startSessionIfNeeded();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectTo('/?url=admin/avis');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $statut = trim($_POST['statut'] ?? 'en_attente');

    $statutsOk = ['en_attente', 'valide', 'refuse'];

    if ($id > 0 && in_array($statut, $statutsOk, true)) {
        adminUpdateAvisStatut($id, $statut);
    }

    redirectTo('/?url=admin/avis');
}
