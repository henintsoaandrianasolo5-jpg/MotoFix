<?php
// CONTROLLER ADMIN COMMANDES UPDATE STATUT //

require_once ROOT . '/app/models/commande.php';

function adminCommandesUpdateStatutController()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location:' . url('admin/commandes'));
        exit;
    }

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

    $id = (int) ($_POST['id'] ?? 0);
    $statut = trim($_POST['statut'] ?? '');
    $statutPaiement = trim($_POST['statut_paiement'] ?? 'en_attente');
    $typeLivraison = trim($_POST['type_livraison'] ?? 'domicile');
    $statutLivraison = trim($_POST['statut_livraison'] ?? 'en_preparation');

    $allowedStatuts = ['en_attente', 'confirmee', 'expediee', 'livree', 'annulee'];
    $allowedPaiements = ['en_attente', 'paye', 'echoue', 'rembourse'];
    $allowedTypesLivraison = ['domicile', 'atelier'];
    $allowedStatutsLivraison = ['en_preparation', 'expediee', 'en_livraison', 'livree', 'annulee'];

    if (
        $id <= 0 ||
        !in_array($statut, $allowedStatuts, true) ||
        !in_array($statutPaiement, $allowedPaiements, true) ||
        !in_array($typeLivraison, $allowedTypesLivraison, true) ||
        !in_array($statutLivraison, $allowedStatutsLivraison, true)
    ) {
        $_SESSION['flash_success'] = 'Mise à jour impossible.';
        header('Location:' . url('admin/commandes'));
        exit;
    }

    updateCommandeStatut($id, $statut);
    updateCommandePaiementLivraison($id, $statutPaiement, $typeLivraison, $statutLivraison);
    $_SESSION['flash_success'] = 'Commande, paiement et livraison mis à jour.';

    header('Location:' . url('admin/commandes/detail') . '&id=' . $id);
    exit;
}
