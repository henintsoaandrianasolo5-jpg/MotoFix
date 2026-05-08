<?php
// CONTROLLER ADMIN CATEGORIES CREATE //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/admin/categorie.php';

function adminCategoriesCreateController()
{
    startSessionIfNeeded();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectTo('/?url=admin/categories');
    }

    $type = trim($_POST['type'] ?? '');
    $nom = trim($_POST['nom'] ?? '');

    if (!in_array($type, ['produit', 'blog'], true)) {
        $_SESSION['flash_error'] = 'Type de catégorie invalide.';
        redirectTo('/?url=admin/categories');
    }

    if ($nom === '') {
        $_SESSION['flash_error'] = 'Le nom de la catégorie est requis.';
        redirectTo('/?url=admin/categories');
    }

    if (!adminCreateCategory($type, $nom)) {
        $_SESSION['flash_error'] = 'Impossible d’ajouter la catégorie.';
        redirectTo('/?url=admin/categories');
    }

    $_SESSION['flash_success'] = 'Catégorie enregistrée.';

    redirectTo('/?url=admin/categories');
}
