<?php
// MODEL PRODUIT //

require_once ROOT . '/database/data-base.php';

function getAllProduits()
{
    $query = "SELECT * FROM produits ORDER BY id DESC";
    $request = Db()->prepare($query);
    $request->execute();
    return $request->fetchAll();
}

function getProduitById($id)
{
    $query = "SELECT * FROM produits WHERE id = :id LIMIT 1";
    $request = Db()->prepare($query);
    $request->execute([
        'id' => $id
    ]);
    return $request->fetch();
}

function getStockProduit($id): int
{
    $query = "SELECT stock FROM produits WHERE id = :id LIMIT 1";
    $request = Db()->prepare($query);
    $request->execute([
        'id' => $id
    ]);

    $stock = $request->fetchColumn();

    return (int) $stock;
}

function updateStockProduit($id, $stock): bool
{
    $query = "UPDATE produits SET stock = :stock WHERE id = :id";
    $request = Db()->prepare($query);

    return $request->execute([
        'id' => $id,
        'stock' => $stock
    ]);
}


function getProduitCategories(): array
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

function getProduitMarques(): array
{
    $query = "
        SELECT DISTINCT marque
        FROM produits
        WHERE marque IS NOT NULL AND marque != ''
        ORDER BY marque ASC
    ";

    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll(PDO::FETCH_COLUMN) ?: [];
}
