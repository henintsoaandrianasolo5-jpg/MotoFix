<?php
// VIEW ADMIN LISTE //
$categoriesProduits = $categoriesProduits ?? [];
$categoriesBlog = $categoriesBlog ?? [];
$tableMissing = $tableMissing ?? false;
$flashSuccess = $flashSuccess ?? null;
$flashError = $flashError ?? null;
?>

<section class="admin-content">
  <div class="admin-head">
    <div>
      <h1>Catégories</h1>
      <p class="admin-muted">Gestion des catégories produits et blog.</p>
    </div>
  </div>

  <?php if ($tableMissing): ?>
    <div class="admin-flash admin-flash-warning">Importez le patch SQL des catégories.</div>
  <?php endif; ?>

  <?php if (!empty($flashSuccess)): ?>
    <div class="admin-flash admin-flash-success"><?= htmlspecialchars($flashSuccess) ?></div>
  <?php endif; ?>

  <?php if (!empty($flashError)): ?>
    <div class="admin-flash admin-flash-warning"><?= htmlspecialchars($flashError) ?></div>
  <?php endif; ?>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Ajouter une catégorie</h2>
      <span class="admin-pill">Produits / Blog</span>
    </div>

    <form action="<?= url('admin/categories/create') ?>" method="post" class="admin-form">
      <div class="admin-form-grid admin-category-form-grid">
        <div class="admin-field">
          <label for="type">Type</label>
          <select id="type" name="type" required>
            <option value="produit">Produit</option>
            <option value="blog">Blog</option>
          </select>
        </div>

        <div class="admin-field">
          <label for="nom">Nom de la catégorie</label>
          <input type="text" id="nom" name="nom" placeholder="Ex : Freinage" required>
        </div>
      </div>

      <div class="admin-form-actions">
        <button type="submit" class="btn btn-orange">
          <i class="bi bi-plus-circle"></i> Ajouter
        </button>
      </div>
    </form>
  </section>

  <div class="admin-category-grid">
    <section class="admin-card">
      <div class="admin-card-head">
        <h2>Produits</h2>
        <span class="admin-pill"><?= count($categoriesProduits) ?> catégorie(s)</span>
      </div>

      <?php if (empty($categoriesProduits)): ?>
        <p class="admin-muted">Aucune catégorie produit.</p>
      <?php else: ?>
        <div class="admin-category-list">
          <?php foreach ($categoriesProduits as $cat): ?>
            <div class="admin-category-row">
              <span><?= htmlspecialchars($cat['nom']) ?></span>
              <a class="btn btn-danger-outline admin-delete-btn" href="<?= url('admin/categories/delete') ?>&id=<?= (int) $cat['id'] ?>" onclick="return confirm('Supprimer cette catégorie ?')">
                <i class="bi bi-trash"></i><span>Supprimer</span>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="admin-card">
      <div class="admin-card-head">
        <h2>Blog</h2>
        <span class="admin-pill"><?= count($categoriesBlog) ?> catégorie(s)</span>
      </div>

      <?php if (empty($categoriesBlog)): ?>
        <p class="admin-muted">Aucune catégorie blog.</p>
      <?php else: ?>
        <div class="admin-category-list">
          <?php foreach ($categoriesBlog as $cat): ?>
            <div class="admin-category-row">
              <span><?= htmlspecialchars($cat['nom']) ?></span>
              <a class="btn btn-danger-outline admin-delete-btn" href="<?= url('admin/categories/delete') ?>&id=<?= (int) $cat['id'] ?>" onclick="return confirm('Supprimer cette catégorie ?')">
                <i class="bi bi-trash"></i><span>Supprimer</span>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </div>
</section>
