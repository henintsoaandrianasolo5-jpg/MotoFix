<?php
// CONTROLLER ADMIN PRODUITS //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/admin/produit.php';

function adminProduitsController()
{
    startSessionIfNeeded();

    $produits = adminGetAllProduits();
    $recherche = trim($_GET['recherche'] ?? '');

    if ($recherche !== '') {
        $produits = array_filter($produits, function ($produit) use ($recherche) {
            $texte = strtolower(
                ($produit['nom'] ?? '') . ' ' .
                ($produit['reference'] ?? '') . ' ' .
                ($produit['categorie'] ?? '') . ' ' .
                ($produit['marque'] ?? '') . ' ' .
                ($produit['prix'] ?? '') . ' ' .
                ($produit['stock'] ?? '')
            );

            return strpos($texte, strtolower($recherche)) !== false;
        });
    }

    $flashSuccess = $_SESSION['flash_success'] ?? null;

    unset($_SESSION['flash_success']);

    adminView('produits/liste', [
        'titre' => 'Produits',
        'produits' => $produits,
        'flashSuccess' => $flashSuccess,
        'recherche' => $recherche,
    ]);
}
