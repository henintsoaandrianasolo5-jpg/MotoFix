<?php
// CONTROLLER ADMIN PRODUITS UPDATE //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/admin/produit.php';

function adminProduitsUpdateController()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectTo('/?url=admin/produits');
    }

    $id = (int) ($_POST['id'] ?? 0);

    if ($id <= 0) {
        redirectTo('/?url=admin/produits');
    }

    $produit = adminGetProduitById($id);

    if (!$produit) {
        redirectTo('/?url=admin/produits');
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

    $imageName = $produit['image'] ?? null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $newImageName = adminUploadProduitImage($_FILES['image'], $errors);

        if ($newImageName !== null) {
            if (!empty($imageName)) {
                adminDeleteProduitImage($imageName);
            }

            $imageName = $newImageName;
        }
    }

    $produitForm = [
        'id' => $id,
        'nom' => $nom,
        'reference' => $reference,
        'categorie' => $categorie,
        'marque' => $marque,
        'prix' => $prix,
        'stock' => $stock,
        'image' => $imageName,
        'description' => $description,
    ];

    if (!empty($errors)) {
        adminView('produits/edit', [
            'titre' => 'Modifier produit',
            'produit' => $produitForm,
            'errors' => $errors,
            'categories' => adminGetProduitCategories(),
        ]);
        return;
    }

    $updated = adminUpdateProduit($id, [
        'nom' => $nom,
        'reference' => $reference,
        'categorie' => $categorie,
        'marque' => $marque,
        'prix' => (int) $prix,
        'stock' => (int) $stock,
        'image' => $imageName,
        'description' => $description,
    ]);

    if (!$updated) {
        adminView('produits/edit', [
            'titre' => 'Modifier produit',
            'produit' => $produitForm,
            'errors' => ['general' => 'Impossible de modifier le produit.'],
            'categories' => adminGetProduitCategories(),
        ]);
        return;
    }

    startSessionIfNeeded();
    $_SESSION['flash_success'] = 'Produit modifié avec succès.';

    redirectTo('/?url=admin/produits');
}
