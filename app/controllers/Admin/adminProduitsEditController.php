<?php
// CONTROLLER ADMIN PRODUITS EDIT //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/admin/produit.php';
require_once ROOT . '/app/models/admin/produit.php';

function adminProduitsEditController()
{
    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        redirectTo('/?url=admin/produits');
    }

    $produit = adminGetProduitById($id);

    if (!$produit) {
        redirectTo('/?url=admin/produits');
    }

    adminView('produits/edit', [
        'titre' => 'Modifier produit',
        'produit' => $produit,
        'errors' => [],
        'categories' => adminGetProduitCategories(),
    ]);
}
