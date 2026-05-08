<?php
// CONTROLLER ADMIN BLOG DELETE //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/blog.php';

function adminBlogDeleteController()
{
    startSessionIfNeeded();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id > 0) {
        adminDeleteBlogArticle($id);
        $_SESSION['flash_success'] = 'Article supprimé.';
    }

    redirectTo('/?url=admin/blog');
}
