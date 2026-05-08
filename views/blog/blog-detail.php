<?php
// VIEW BLOG DETAIL //
require_once ROOT . '/views/layouts/header.php'; ?>

<?php
$article = $article ?? [];
$categorieArticle = trim($article['categorie'] ?? '');
if ($categorieArticle === '') {
    $categorieArticle = 'Atelier';
}

$imageBlog = trim($article['image'] ?? '');
$imagePath = ROOT . '/assets/img/blog/' . $imageBlog;
$imageUrl = '/assets/img/hero/Backgrounds.jpg';

if ($imageBlog !== '' && file_exists($imagePath)) {
    $imageUrl = '/assets/img/blog/' . $imageBlog;
}
?>

<main class="blog-detail-page">
    <div class="container">

        <div class="detail-breadcrumb">
            <a href="/">Accueil</a>
            <span>›</span>
            <a href="<?= url('blog') ?>">Blog</a>
            <span>›</span>
            <span><?= htmlspecialchars($article['titre'] ?? '') ?></span>
        </div>

        <article class="blog-detail-card">
            <div class="blog-detail-image">
                <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($article['titre']) ?>">
                <span class="blog-badge"><?= htmlspecialchars($categorieArticle) ?></span>
            </div>

            <div class="blog-detail-body">
                <div class="blog-meta">
                    <span><?= htmlspecialchars(date('d/m/Y', strtotime($article['created_at'] ?? date('Y-m-d')))) ?></span>
                </div>

                <h1><?= htmlspecialchars($article['titre'] ?? '') ?></h1>
                <p class="blog-detail-resume"><?= htmlspecialchars($article['resume'] ?? '') ?></p>

                <div class="blog-detail-content">
                    <p><?= nl2br(htmlspecialchars($article['contenu'] ?? '')) ?></p>
                </div>

                <div class="blog-detail-actions">
                    <a href="<?= url('blog') ?>" class="btn btn-dark">Retour au blog</a>
                    <a href="<?= url('reservation') ?>" class="btn btn-orange">Prendre rendez-vous</a>
                </div>
            </div>
        </article>

    </div>
</main>

<?php require_once ROOT . '/views/layouts/footer.php'; ?>
