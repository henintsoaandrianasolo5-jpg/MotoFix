<?php
// CONTROLLER ADMIN BLOG NEW //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/blog.php';

function adminBlogNewController()
{
    adminView('blog/form', [
        'titre' => 'Nouvel article',
        'article' => null,
        'errors' => [],
        'categories' => adminGetBlogCategories()
    ]);
}
