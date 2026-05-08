<?php
// CONTROLLER PRODUIT //

require_once ROOT . '/app/models/produit.php';

function produitsController()
{
    $produits = getAllProduits();
    $categories = getProduitCategories();
    $marques = getProduitMarques();

    $categorie = trim($_GET['categorie'] ?? '');
    $marque = trim($_GET['marque'] ?? '');
    $recherche = trim($_GET['recherche'] ?? '');

    $produitsFiltres = array_filter($produits, function ($p) use ($categorie, $marque, $recherche) {

        if ($categorie !== '' && strtolower($p['categorie']) !== strtolower($categorie)) {
            return false;
        }

        if ($marque !== '' && strtolower($p['marque']) !== strtolower($marque)) {
            return false;
        }

        if ($recherche !== '') {
            $needle = strtolower($recherche);

            $haystack = strtolower(
                ($p['nom'] ?? '') . ' ' .
                ($p['categorie'] ?? '') . ' ' .
                ($p['marque'] ?? '')
            );

            if (strpos($haystack, $needle) === false) {
                return false;
            }
        }

        return true;
    });

    $produitsFiltres = array_values($produitsFiltres);

    require_once ROOT . '/views/produit/liste.php';
}

function produitDetailController()
{
    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        http_response_code(404);
        echo "Produit introuvable";
        exit;
    }

    $produit = getProduitById($id);

    if (!$produit) {
        http_response_code(404);
        echo "Produit introuvable";
        exit;
    }

    require_once ROOT . '/views/produit/detail.php';
}
