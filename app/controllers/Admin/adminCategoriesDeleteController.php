<?php
// CONTROLLER ADMIN CATEGORIES DELETE //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/admin/categorie.php';

function adminCategoriesDeleteController()
{
    startSessionIfNeeded();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        redirectTo('/?url=admin/categories');
    }

    adminDeleteCategory($id);

    $_SESSION['flash_success'] = 'Catégorie supprimée.';

    redirectTo('/?url=admin/categories');
}
