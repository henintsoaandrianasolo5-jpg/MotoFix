<?php
// CONTROLLER ADMIN AVIS DELETE //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/avis.php';

function adminAvisDeleteController()
{
    startSessionIfNeeded();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id > 0) {
        adminDeleteAvis($id);
    }

    redirectTo('/?url=admin/avis');
}
