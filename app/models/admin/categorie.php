<?php
// MODEL ADMIN CATEGORIE //

require_once ROOT . '/database/data-base.php';

function adminCategoriesTableExists(): bool
{
    return tableExists('categories');
}

function adminCategoriesTypeColumnExists(): bool
{
    if (!adminCategoriesTableExists()) {
        return false;
    }

    $query = "SHOW COLUMNS FROM categories LIKE 'type'";
    $request = Db()->prepare($query);
    $request->execute();

    return (bool) $request->fetch();
}

function adminGetCategories(string $type): array
{
    if (!adminCategoriesTableExists() || !adminCategoriesTypeColumnExists()) {
        return [];
    }

    $query = "
        SELECT *
        FROM categories
        WHERE type = :type
        ORDER BY nom ASC
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'type' => $type
    ]);

    return $request->fetchAll() ?: [];
}

function adminGetCategoryNames(string $type): array
{
    if (!adminCategoriesTableExists() || !adminCategoriesTypeColumnExists()) {
        return [];
    }

    $query = "
        SELECT nom
        FROM categories
        WHERE type = :type
        ORDER BY nom ASC
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'type' => $type
    ]);

    return $request->fetchAll(PDO::FETCH_COLUMN) ?: [];
}

function adminCategoryExists(string $type, string $nom): bool
{
    if (!adminCategoriesTableExists() || !adminCategoriesTypeColumnExists()) {
        return false;
    }

    $query = "
        SELECT id
        FROM categories
        WHERE type = :type AND LOWER(nom) = LOWER(:nom)
        LIMIT 1
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'type' => $type,
        'nom' => $nom
    ]);

    return (bool) $request->fetch();
}

function adminCreateCategory(string $type, string $nom): bool
{
    if (!adminCategoriesTableExists() || !adminCategoriesTypeColumnExists()) {
        return false;
    }

    if (adminCategoryExists($type, $nom)) {
        return true;
    }

    $query = "
        INSERT INTO categories (type, nom)
        VALUES (:type, :nom)
    ";

    $request = Db()->prepare($query);

    try {
        return $request->execute([
            'type' => $type,
            'nom' => $nom
        ]);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            return true;
        }

        return false;
    }
}

function adminDeleteCategory(int $id): bool
{
    if (!adminCategoriesTableExists()) {
        return false;
    }

    $query = "DELETE FROM categories WHERE id = :id";
    $request = Db()->prepare($query);

    return $request->execute([
        'id' => $id
    ]);
}
