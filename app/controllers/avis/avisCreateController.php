<?php
// CONTROLLER AVIS CREATE //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/avis.php';

function avisCreateController()
{
    startSessionIfNeeded();

    if (empty($_SESSION['user'])) {
        $_SESSION['auth_message'] = 'Connectez-vous pour laisser un avis.';
        redirectTo('/?url=connexion');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectTo('/?url=avis');
    }

    $userId = (int) ($_SESSION['user']['id'] ?? 0);
    $note = (int) ($_POST['note'] ?? 5);
    $message = trim($_POST['message'] ?? '');

    if ($note < 1) {
        $note = 1;
    }

    if ($note > 5) {
        $note = 5;
    }

    if ($message !== '') {
        createAvis($userId, $note, $message);
        $_SESSION['auth_success'] = 'Votre avis a été envoyé.';
    }

    redirectTo('/?url=avis');
}
