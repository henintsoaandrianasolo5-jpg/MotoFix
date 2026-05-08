<?php
// VIEW ADMIN FORM //
$categories = $categories ?? [];
$article = $article ?? null;
$isEdit = !empty($article);
$action = $isEdit ? url('admin/blog/update') : url('admin/blog/create');
?>

<section class="admin-content">
  <div class="admin-head">
    <div>
      <h1><?= $isEdit ? 'Modifier article' : 'Nouvel article' ?></h1>
      <p class="admin-muted">Remplissez les informations de l’article.</p>
    </div>

    <div class="admin-head-actions">
      <a href="<?= url('admin/blog') ?>" class="btn btn-dark">Retour</a>
    </div>
  </div>

  <section class="admin-card">
    <form action="<?= $action ?>" method="post" enctype="multipart/form-data" class="admin-form">
      <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= (int) $article['id'] ?>">
      <?php endif; ?>

      <div class="admin-form-grid">
        <div class="admin-field">
          <label>Titre</label>
          <input type="text" name="titre" value="<?= htmlspecialchars($article['titre'] ?? '') ?>" required>
        </div>

        <div class="admin-field">
          <label>Catégorie</label>
          <select name="categorie">
            <option value="">Choisir une catégorie</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= htmlspecialchars($cat) ?>" <?= (($article['categorie'] ?? '') === $cat) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="admin-field">
          <label>Statut</label>
          <select name="statut">
            <option value="brouillon" <?= (($article['statut'] ?? '') === 'brouillon') ? 'selected' : '' ?>>Brouillon</option>
            <option value="publie" <?= (($article['statut'] ?? '') === 'publie') ? 'selected' : '' ?>>Publié</option>
          </select>
        </div>
<div class="admin-field full">
          <label>Image de l’article</label>
          <input type="file" name="image_file" accept="image/*">
        </div>

        <div class="admin-field full">
          <label>Résumé</label>
          <textarea name="resume" rows="3" required><?= htmlspecialchars($article['resume'] ?? '') ?></textarea>
        </div>

        <div class="admin-field full">
          <label>Contenu</label>
          <textarea name="contenu" rows="9" required><?= htmlspecialchars($article['contenu'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="admin-form-actions">
        <button type="submit" class="btn btn-success admin-update-btn"><i class="bi bi-check2-circle"></i><span>Enregistrer</span></button>
      </div>
    </form>
  </section>
</section>
