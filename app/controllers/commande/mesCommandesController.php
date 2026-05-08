<?php
// CONTROLLER MES COMMANDES //

require_once ROOT . '/app/models/commande.php';

function mesCommandesController()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $user = $_SESSION['user'] ?? null;

    if (!$user) {
        header('Location:' . url('connexion'));
        exit;
    }

    $commandes = getCommandesByUserId((int) $user['id']);

    view('commande/mes-commandes', [
        'titre' => 'Mes commandes',
        'commandes' => $commandes
    ]);
}
