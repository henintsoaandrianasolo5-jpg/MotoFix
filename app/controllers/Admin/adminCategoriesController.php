<?php
// CONTROLLER ADMIN CATEGORIES //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/admin/categorie.php';

function adminCategoriesController()
{
    startSessionIfNeeded();

    $categoriesProduits = adminGetCategories('produit');
    $categoriesBlog = adminGetCategories('blog');
    $tableMissing = !adminCategoriesTableExists();
    $flashSuccess = $_SESSION['flash_success'] ?? null;
    $flashError = $_SESSION['flash_error'] ?? null;

    unset($_SESSION['flash_success'], $_SESSION['flash_error']);

    adminView('categories/liste', [
        'titre' => 'Catégories',
        'categoriesProduits' => $categoriesProduits,
        'categoriesBlog' => $categoriesBlog,
        'tableMissing' => $tableMissing,
        'flashSuccess' => $flashSuccess,
        'flashError' => $flashError,
    ]);
}
