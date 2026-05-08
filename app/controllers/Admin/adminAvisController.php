<?php
// CONTROLLER ADMIN AVIS //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/avis.php';

function adminAvisController()
{
    startSessionIfNeeded();

    $avis = adminGetAllAvis();
    $recherche = trim($_GET['recherche'] ?? '');

    if ($recherche !== '') {
        $avis = array_filter($avis, function ($item) use ($recherche) {
            $texte = strtolower(
                ($item['id'] ?? '') . ' ' .
                ($item['nom'] ?? '') . ' ' .
                ($item['prenom'] ?? '') . ' ' .
                ($item['email'] ?? '') . ' ' .
                ($item['message'] ?? '') . ' ' .
                ($item['note'] ?? '') . ' ' .
                ($item['statut'] ?? '')
            );

            return strpos($texte, strtolower($recherche)) !== false;
        });
    }

    $tableMissing = !avisTableExists();

    adminView('avis/liste', [
        'titre' => 'Avis clients',
        'avis' => $avis,
        'tableMissing' => $tableMissing,
        'recherche' => $recherche
    ]);
}
