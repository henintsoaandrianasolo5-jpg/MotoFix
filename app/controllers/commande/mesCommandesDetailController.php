<?php
// CONTROLLER MES COMMANDES DETAIL //

require_once ROOT . '/app/models/commande.php';

function mesCommandesDetailController()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $user = $_SESSION['user'] ?? null;

    if (!$user) {
        header('Location:' . url('connexion'));
        exit;
    }

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location:' . url('mes-commandes'));
        exit;
    }

    $commande = getCommandeByIdAndUserId($id, (int) $user['id']);

    if (!$commande) {
        header('Location:' . url('mes-commandes'));
        exit;
    }

    $items = getCommandeItems($id);

    view('commande/mes-commandes-detail', [
        'titre' => 'Détail de la commande',
        'commande' => $commande,
        'items' => $items
    ]);
}
