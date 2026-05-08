<?php
// VIEW ADMIN LISTE //
$articles = $articles ?? [];
$tableMissing = $tableMissing ?? false;
$flashSuccess = $flashSuccess ?? null;
$recherche = $recherche ?? '';
?>

<section class="admin-content">
  <div class="admin-head">
    <div>
      <h1>Blog</h1>
      <p class="admin-muted">Gestion des articles.</p>
    </div>

    <div class="admin-head-actions">
      <a href="<?= url('admin/blog/new') ?>" class="btn btn-orange admin-btn-text"><i class="bi bi-plus-circle"></i><span>Nouvel article</span></a>
    </div>
  </div>

  <?php if ($tableMissing): ?>
    <div class="admin-flash admin-flash-warning">Blog indisponible.</div>
  <?php endif; ?>

  <?php if (!empty($flashSuccess)): ?>
    <div class="admin-flash admin-flash-success"><?= htmlspecialchars($flashSuccess) ?></div>
  <?php endif; ?>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Articles</h2>
      <span class="admin-pill"><?= count($articles) ?> article(s)</span>
    </div>

    <?php if (!empty($recherche)): ?>
      <p class="admin-search-result">Recherche : <strong><?= htmlspecialchars($recherche) ?></strong></p>
    <?php endif; ?>

    <?php if (empty($articles)): ?>
      <p class="admin-muted">Aucun article pour le moment.</p>
    <?php else: ?>
      <div class="admin-table-wrap">
        <div class="admin-table admin-table-blog">
          <div class="admin-table-row head">
            <span>Titre</span>
            <span>Catégorie</span>
            <span>Statut</span>
            <span>Date</span>
            <span>Action</span>
          </div>

          <?php foreach ($articles as $article): ?>
            <div class="admin-table-row">
              <span data-label="Titre"><?= htmlspecialchars($article['titre']) ?></span>
              <span data-label="Catégorie"><?= htmlspecialchars($article['categorie']) ?></span>
              <span data-label="Statut">
                <span class="admin-badge neutral"><?= htmlspecialchars($article['statut']) ?></span>
              </span>
              <span data-label="Date"><?= htmlspecialchars($article['created_at']) ?></span>
              <div class="admin-actions" data-label="Action">
                <a href="<?= url('admin/blog/edit') ?>&id=<?= (int) $article['id'] ?>" class="btn btn-dark">Modifier</a>
                <a href="<?= url('admin/blog/delete') ?>&id=<?= (int) $article['id'] ?>" class="btn btn-danger-outline admin-delete-btn" onclick="return confirm('Supprimer cet article ?')"><i class="bi bi-trash"></i><span>Supprimer</span></a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </section>
</section>
