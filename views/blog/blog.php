<?php
// VIEW BLOG //
require_once ROOT . '/views/layouts/header.php'; ?>

<?php
$articles = $articles ?? [];
$tableMissing = $tableMissing ?? false;
$categories = $categories ?? [];
?>

<main class="blog-page">
    <div class="container">

        <section class="blog-hero">
            <div class="blog-hero-left">
                <p class="blog-label">MotoFix</p>
                <h1>Blog & conseils moto</h1>
                <p class="blog-subtitle">
                    Conseils, entretien et actualités moto.
                </p>
            </div>

            <div class="blog-hero-actions">
                <a href="<?= url('services') ?>" class="btn btn-orange">Nos services</a>
                <a href="<?= url('produits') ?>" class="btn btn-dark">Boutique</a>
            </div>
        </section>

        <form action="/index.php" method="get" class="blog-filters">
            <input type="hidden" name="url" value="blog">

            <div class="blog-filter-group">
                <label for="blog_categorie">Catégorie</label>
                <select id="blog_categorie" name="categorie">
                    <option value="">Toutes</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat) ?>" <?= (($_GET['categorie'] ?? '') === $cat) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="blog-filter-group">
                <label for="blog_recherche">Recherche</label>
                <input type="text" id="blog_recherche" name="recherche" placeholder="Ex: freinage, entretien..." value="<?= htmlspecialchars($_GET['recherche'] ?? '') ?>">
            </div>

            <button type="submit" class="blog-filter-btn">Filtrer</button>
        </form>

        <?php if (!empty($categories)): ?>
            <div class="blog-category-links">
                <a href="/?url=blog" class="<?= empty($_GET['categorie']) ? 'active' : '' ?>">Toutes</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="/?url=blog&categorie=<?= urlencode($cat) ?>" class="<?= (($_GET['categorie'] ?? '') === $cat) ? 'active' : '' ?>">
                        <?= htmlspecialchars($cat) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($tableMissing): ?>
            <div class="blog-empty-card">
                <p>Aucun article disponible.</p>
            </div>
        <?php elseif (empty($articles)): ?>
            <div class="blog-empty-card">
                <h2>Aucun article pour le moment.</h2>
                <p>Revenez bientôt pour lire nos conseils moto.</p>
            </div>
        <?php else: ?>
            <section class="blog-grid">
                <?php foreach ($articles as $article): ?>
                    <?php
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
                    <article class="blog-card">
                        <div class="blog-card-image">
                            <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($article['titre']) ?>">
                            <span class="blog-badge"><?= htmlspecialchars($categorieArticle) ?></span>
                        </div>

                        <div class="blog-card-body">
                            <h2><?= htmlspecialchars($article['titre']) ?></h2>
                            <p><?= htmlspecialchars($article['resume']) ?></p>
                            <a href="<?= url('blog-detail') ?>&id=<?= (int) $article['id'] ?>" class="blog-link">Lire l’article</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>

    </div>
</main>

<?php require_once ROOT . '/views/layouts/footer.php'; ?>
