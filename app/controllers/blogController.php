<?php
// CONTROLLER BLOG //

require_once ROOT . '/app/models/blog.php';

function blogController()
{
    $categorie = trim($_GET['categorie'] ?? '');
    $recherche = trim($_GET['recherche'] ?? '');

    $articles = getBlogArticlesFiltres($categorie, $recherche);
    $categories = getBlogCategories();
    $tableMissing = !blogTableExists();

    require_once ROOT . '/views/blog/blog.php';
}
