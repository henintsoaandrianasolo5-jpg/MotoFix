<?php
// CONTROLLER ADMIN PRODUITS DELETE //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/admin/produit.php';

function adminProduitsDeleteController()
{
    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        redirectTo('/?url=admin/produits');
    }

    $produit = adminGetProduitById($id);

    if ($produit) {
        if (!empty($produit['image'])) {
            adminDeleteProduitImage($produit['image']);
        }

        adminDeleteProduit($id);

        startSessionIfNeeded();
        $_SESSION['flash_success'] = 'Produit supprimé avec succès.';
    }

    redirectTo('/?url=admin/produits');
}
