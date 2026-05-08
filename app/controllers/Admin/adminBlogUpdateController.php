<?php
// CONTROLLER ADMIN BLOG UPDATE //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/blog.php';

function adminBlogUpdateController()
{
    startSessionIfNeeded();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectTo('/?url=admin/blog');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $article = adminGetBlogArticleById($id);

    if (!$article) {
        redirectTo('/?url=admin/blog');
    }

    $titre = trim($_POST['titre'] ?? '');
    $categorie = trim($_POST['categorie'] ?? '');
    if ($categorie === '') {
        $categorie = 'Atelier';
    }
    $resume = trim($_POST['resume'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    $statut = trim($_POST['statut'] ?? 'brouillon');
    $image = $article['image'] ?? '';

    if (!in_array($statut, ['brouillon', 'publie'], true)) {
        $statut = 'brouillon';
    }

    if (!empty($_FILES['image_file']['name'])) {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $mime = $_FILES['image_file']['type'] ?? '';

        if (in_array($mime, $allowed, true)) {
            $uploadDir = ROOT . '/assets/img/blog';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $extension = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
            $fileName = 'blog-' . time() . '.' . $extension;

            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $uploadDir . '/' . $fileName)) {
                $image = $fileName;
            }
        }
    }

    if ($titre !== '' && $resume !== '' && $contenu !== '') {
        adminUpdateBlogArticle($id, [
            'titre' => $titre,
            'categorie' => $categorie,
            'resume' => $resume,
            'contenu' => $contenu,
            'image' => $image,
            'statut' => $statut
        ]);

        $_SESSION['flash_success'] = 'Article mis à jour.';
    }

    redirectTo('/?url=admin/blog');
}
