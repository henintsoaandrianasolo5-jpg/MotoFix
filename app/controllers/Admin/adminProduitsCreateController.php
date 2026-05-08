<?php
// CONTROLLER ADMIN PRODUITS CREATE //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/admin/produit.php';

function adminProduitsCreateController()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectTo('/?url=admin/produits/new');
    }

    $nom = trim($_POST['nom'] ?? '');
    $reference = trim($_POST['reference'] ?? '');
    $categorie = trim($_POST['categorie'] ?? '');
    $marque = trim($_POST['marque'] ?? '');
    $prix = trim($_POST['prix'] ?? '');
    $prix = str_replace([' ', '.'], '', $prix);
    $stock = trim($_POST['stock'] ?? '0');
    $description = trim($_POST['description'] ?? '');

    $errors = [];

    if ($nom === '') {
        $errors['nom'] = 'Le nom du produit est requis.';
    }

    if ($reference === '') {
        $errors['reference'] = 'La référence est requise.';
    }

    if ($categorie === '') {
        $errors['categorie'] = 'La catégorie est requise.';
    }

    if ($marque === '') {
        $errors['marque'] = 'La marque est requise.';
    }

    if ($prix === '' || !ctype_digit($prix)) {
        $errors['prix'] = 'Le prix doit être un nombre entier en Ariary.';
    }

    if ($stock === '' || !ctype_digit($stock)) {
        $errors['stock'] = 'Le stock doit être un entier positif.';
    }

    $imageName = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $imageName = adminUploadProduitImage($_FILES['image'], $errors);
    }

    if (!empty($errors)) {
        adminView('produits/new', [
            'titre' => 'Nouveau produit',
            'errors' => $errors,
            'categories' => adminGetProduitCategories(),
            'old' => [
                'nom' => $nom,
                'reference' => $reference,
                'categorie' => $categorie,
                'marque' => $marque,
                'prix' => $prix,
                'stock' => $stock,
                'description' => $description,
            ],
        ]);
        return;
    }

    $created = adminInsertProduit([
        'nom' => $nom,
        'reference' => $reference,
        'categorie' => $categorie,
        'marque' => $marque,
        'prix' => (int) $prix,
        'stock' => (int) $stock,
        'image' => $imageName,
        'description' => $description,
    ]);

    if (!$created) {
        adminView('produits/new', [
            'titre' => 'Nouveau produit',
            'errors' => ['general' => "Impossible d'ajouter le produit."],
            'categories' => adminGetProduitCategories(),
            'old' => [
                'nom' => $nom,
                'reference' => $reference,
                'categorie' => $categorie,
                'marque' => $marque,
                'prix' => $prix,
                'stock' => $stock,
                'description' => $description,
            ],
        ]);
        return;
    }

    startSessionIfNeeded();
    $_SESSION['flash_success'] = 'Produit ajouté avec succès.';

    redirectTo('/?url=admin/produits');
}
