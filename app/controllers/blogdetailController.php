<?php
// CONTROLLER BLOGDETAIL //

require_once ROOT . '/app/models/blog.php';

function blogDetailController()
{
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $article = getBlogArticlePublieById($id);

    if (!$article) {
        http_response_code(404);
        echo 'Article introuvable';
        return;
    }

    require_once ROOT . '/views/blog/blog-detail.php';
}
