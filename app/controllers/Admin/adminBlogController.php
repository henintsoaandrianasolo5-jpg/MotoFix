<?php
// CONTROLLER ADMIN BLOG //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/blog.php';

function adminBlogController()
{
    startSessionIfNeeded();

    $articles = adminGetBlogArticles();
    $recherche = trim($_GET['recherche'] ?? '');

    if ($recherche !== '') {
        $articles = array_filter($articles, function ($article) use ($recherche) {
            $texte = strtolower(
                ($article['titre'] ?? '') . ' ' .
                ($article['categorie'] ?? '') . ' ' .
                ($article['resume'] ?? '') . ' ' .
                ($article['statut'] ?? '')
            );

            return strpos($texte, strtolower($recherche)) !== false;
        });
    }

    $tableMissing = !blogTableExists();
    $flashSuccess = $_SESSION['flash_success'] ?? null;
    unset($_SESSION['flash_success']);

    adminView('blog/liste', [
        'titre' => 'Blog',
        'articles' => $articles,
        'tableMissing' => $tableMissing,
        'flashSuccess' => $flashSuccess,
        'recherche' => $recherche
    ]);
}
