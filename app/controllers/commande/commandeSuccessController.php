<?php
// CONTROLLER COMMANDE SUCCESS //

require_once ROOT . '/app/models/commande.php';

function commandeSuccessController()
{
    $id = (int) ($_GET['id'] ?? 0);
    $commande = null;

    if ($id > 0) {
        $commande = getCommandeById($id);
    }

    view('commande/success', [
        'titre' => 'Commande validée',
        'commande' => $commande
    ]);
}
