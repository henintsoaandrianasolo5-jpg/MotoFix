<?php
// CONTROLLER PROFIL //

require_once ROOT . '/app/models/user.php';
require_once ROOT . '/app/models/commande.php';
require_once ROOT . '/app/models/rdv.php';

function profilController()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $user = $_SESSION['user'] ?? null;

    if (!$user) {
        header('Location:/?url=connexion');
        exit;
    }

    $errors = [];
    $success = [];

    if (isset($_GET['success']) && $_GET['success'] === 'profil_updated') {
        $success['profil'] = "Profil mis à jour avec succès";
    }

    $userId = (int) ($user['id'] ?? 0);

    $commandes = [];
    if ($userId > 0 && tableExists('commandes')) {
        $commandes = getCommandesByUserId($userId);
    }

    $rdvs = [];
    if ($userId > 0 && tableExists('rendez_vous')) {
        $rdvs = getRdvByUserId($userId);
    }

    $panierCount = 0;
    if (!empty($_SESSION['panier']) && is_array($_SESSION['panier'])) {
        foreach ($_SESSION['panier'] as $item) {
            $panierCount += (int) ($item['quantite'] ?? 0);
        }
    }

    $commandesEnAttente = 0;
    foreach ($commandes as $commande) {
        if (($commande['statut'] ?? '') === 'en_attente') {
            $commandesEnAttente++;
        }
    }

    $rdvEnAttente = 0;
    foreach ($rdvs as $rdv) {
        if (($rdv['statut'] ?? '') === 'en_attente') {
            $rdvEnAttente++;
        }
    }

    require_once ROOT . '/views/home/profil/profil.php';
}
