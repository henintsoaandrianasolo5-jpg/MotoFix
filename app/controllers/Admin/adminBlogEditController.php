<?php
// CONTROLLER ADMIN BLOG EDIT //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/blog.php';

function adminBlogEditController()
{
    $id = (int) ($_GET['id'] ?? 0);
    $article = adminGetBlogArticleById($id);

    if (!$article) {
        redirectTo('/?url=admin/blog');
    }

    adminView('blog/form', [
        'titre' => 'Modifier article',
        'article' => $article,
        'errors' => [],
        'categories' => adminGetBlogCategories()
    ]);
}
