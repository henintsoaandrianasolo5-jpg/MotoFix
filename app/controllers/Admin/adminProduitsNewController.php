<?php
// CONTROLLER ADMIN PRODUITS NEW //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/admin/produit.php';

function adminProduitsNewController()
{
    adminView('produits/new', [
        'titre' => 'Nouveau produit',
        'errors' => [],
        'categories' => adminGetProduitCategories(),
        'old' => [],
    ]);
}
