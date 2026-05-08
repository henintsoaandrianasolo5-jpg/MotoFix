<?php
// CONTROLLER ADMIN RDV //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/rdv.php';

function adminRdvController()
{
    startSessionIfNeeded();

    $user = $_SESSION['user'] ?? null;
    if (!$user) {
        redirectTo('/?url=connexion');
    }

    if (($user['role'] ?? 'user') !== 'admin') {
        redirectTo('/?url=profil');
    }

    $rdvs = getAllRdv();
    $recherche = trim($_GET['recherche'] ?? '');

    if ($recherche !== '') {
        $rdvs = array_filter($rdvs, function ($rdv) use ($recherche) {
            $texte = strtolower(
                ($rdv['id'] ?? '') . ' ' .
                ($rdv['nom'] ?? '') . ' ' .
                ($rdv['prenom'] ?? '') . ' ' .
                ($rdv['email'] ?? '') . ' ' .
                ($rdv['telephone'] ?? '') . ' ' .
                ($rdv['marque'] ?? '') . ' ' .
                ($rdv['modele'] ?? '') . ' ' .
                ($rdv['statut'] ?? '') . ' ' .
                ($rdv['urgence'] ?? '') . ' ' .
                ($rdv['date_souhaitee'] ?? '') . ' ' . ($rdv['heure_souhaitee'] ?? '')
            );

            return strpos($texte, strtolower($recherche)) !== false;
        });
    }

    $stats = [
        'total' => countRdv(),
        'en_attente' => countRdvByStatut('en_attente'),
        'confirme' => countRdvByStatut('confirme'),
        'termine' => countRdvByStatut('termine'),
    ];

    adminView('rdv/liste', [
        'titre' => 'Rendez-vous',
        'rdvs' => $rdvs,
        'stats' => $stats,
        'tableMissing' => !tableExists('rendez_vous'),
        'recherche' => $recherche,
    ]);
}
