<?php
// CONTROLLER ADMIN COMMANDES //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/commande.php';

function adminCommandesController()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $user = $_SESSION['user'] ?? null;
    if (!$user) {
        header('Location:' . url('connexion'));
        exit;
    }

    if (($user['role'] ?? 'user') !== 'admin') {
        header('Location:' . url('profil'));
        exit;
    }

    $commandes = getAllCommandes();
    $recherche = trim($_GET['recherche'] ?? '');

    if ($recherche !== '') {
        $commandes = array_filter($commandes, function ($commande) use ($recherche) {
            $texte = strtolower(
                ($commande['id'] ?? '') . ' ' .
                ($commande['nom_client'] ?? '') . ' ' .
                ($commande['email_client'] ?? '') . ' ' .
                ($commande['total'] ?? '') . ' ' .
                ($commande['statut'] ?? '') . ' ' .
                ($commande['mode_paiement'] ?? '') . ' ' .
                ($commande['statut_paiement'] ?? '') . ' ' .
                ($commande['statut_livraison'] ?? '') . ' ' .
                ($commande['created_at'] ?? '')
            );

            return strpos($texte, strtolower($recherche)) !== false;
        });
    }

    $flashSuccess = $_SESSION['flash_success'] ?? null;
    unset($_SESSION['flash_success']);

    adminView('commandes/liste', [
        'titre' => 'Commandes',
        'commandes' => $commandes,
        'flashSuccess' => $flashSuccess,
        'recherche' => $recherche
    ]);
}
