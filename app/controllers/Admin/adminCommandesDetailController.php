<?php
// CONTROLLER ADMIN COMMANDES DETAIL //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/commande.php';

function adminCommandesDetailController()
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

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location:' . url('admin/commandes'));
        exit;
    }

    $commande = getCommandeById($id);

    if (!$commande) {
        header('Location:' . url('admin/commandes'));
        exit;
    }

    $items = getCommandeItems($id);
    $flashSuccess = $_SESSION['flash_success'] ?? null;
    unset($_SESSION['flash_success']);

    adminView('commandes/detail', [
        'titre' => 'Détail commande',
        'commande' => $commande,
        'items' => $items,
        'flashSuccess' => $flashSuccess
    ]);
}
