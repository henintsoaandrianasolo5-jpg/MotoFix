<?php
// MODEL ADMIN PRODUIT //

require_once ROOT . '/database/data-base.php';

function adminGetAllProduits()
{
    $query = 'SELECT * FROM produits ORDER BY id DESC';
    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll();
}

function adminGetProduitById($id)
{
    $query = 'SELECT * FROM produits WHERE id = :id LIMIT 1';
    $request = Db()->prepare($query);
    $request->execute([
        'id' => $id,
    ]);

    return $request->fetch();
}

function adminInsertProduit($data)
{
    $query = 'INSERT INTO produits (nom, reference, categorie, marque, prix, stock, image, description)
              VALUES (:nom, :reference, :categorie, :marque, :prix, :stock, :image, :description)';
    $request = Db()->prepare($query);

    return $request->execute([
        'nom' => $data['nom'],
        'reference' => $data['reference'],
        'categorie' => $data['categorie'],
        'marque' => $data['marque'],
        'prix' => $data['prix'],
        'stock' => $data['stock'],
        'image' => $data['image'],
        'description' => $data['description'],
    ]);
}

function adminUpdateProduit($id, $data)
{
    $query = 'UPDATE produits
              SET nom = :nom,
                  reference = :reference,
                  categorie = :categorie,
                  marque = :marque,
                  prix = :prix,
                  stock = :stock,
                  image = :image,
                  description = :description
              WHERE id = :id';
    $request = Db()->prepare($query);

    return $request->execute([
        'id' => $id,
        'nom' => $data['nom'],
        'reference' => $data['reference'],
        'categorie' => $data['categorie'],
        'marque' => $data['marque'],
        'prix' => $data['prix'],
        'stock' => $data['stock'],
        'image' => $data['image'],
        'description' => $data['description'],
    ]);
}

function adminDeleteProduit($id)
{
    $query = 'DELETE FROM produits WHERE id = :id';
    $request = Db()->prepare($query);

    return $request->execute([
        'id' => $id,
    ]);
}

function adminUploadProduitImage(array $file, array &$errors): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $errors['image'] = "Erreur lors de l'upload de l'image.";
        return null;
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    $originalName = $file['name'] ?? '';
    $tmpName = $file['tmp_name'] ?? '';
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions, true)) {
        $errors['image'] = 'Formats autorisés : jpg, jpeg, png, webp.';
        return null;
    }

    $uploadDir = ROOT . '/assets/img/produit/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $imageName = uniqid('produit_', true) . '.' . $extension;
    $destination = $uploadDir . $imageName;

    if (!move_uploaded_file($tmpName, $destination)) {
        $errors['image'] = "Impossible d'enregistrer l'image.";
        return null;
    }

    return $imageName;
}

function adminDeleteProduitImage(?string $imageName): void
{
    if (empty($imageName)) {
        return;
    }

    $imagePath = ROOT . '/assets/img/produit/' . $imageName;

    if (is_file($imagePath)) {
        @unlink($imagePath);
    }
}


function adminGetProduitCategories(): array
{
    if (tableExists('categories')) {
        $check = Db()->prepare("SHOW COLUMNS FROM categories LIKE 'type'");
        $check->execute();

        if ($check->fetch()) {
            $query = "
                SELECT nom
                FROM categories
                WHERE type = 'produit'
                ORDER BY nom ASC
            ";

            $request = Db()->prepare($query);
            $request->execute();

            $categories = $request->fetchAll(PDO::FETCH_COLUMN) ?: [];

            if (!empty($categories)) {
                return $categories;
            }
        }
    }

    $query = "
        SELECT DISTINCT categorie
        FROM produits
        WHERE categorie IS NOT NULL AND categorie != ''
        ORDER BY categorie ASC
    ";

    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll(PDO::FETCH_COLUMN) ?: [];
}
