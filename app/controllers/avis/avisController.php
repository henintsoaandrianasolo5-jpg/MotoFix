<?php
// CONTROLLER AVIS //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/avis.php';

function avisController()
{
    startSessionIfNeeded();

    if (empty($_SESSION['user'])) {
        $_SESSION['auth_message'] = 'Connectez-vous pour laisser un avis.';
        redirectTo('/?url=connexion');
    }

    $userId = (int) ($_SESSION['user']['id'] ?? 0);
    $avis = getAvisByUser($userId);
    $tableMissing = !avisTableExists();

    view('avis/avis', [
        'avis' => $avis,
        'tableMissing' => $tableMissing
    ]);
}
