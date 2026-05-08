<?php
// VIEW ADMIN EDIT //
$categories = $categories ?? [];
$errors = $errors ?? [];
$produit = $produit ?? [];
?>

<section class="admin-content">
  <div class="admin-head">
    <div>
      <h1>Modifier produit</h1>
      <p class="admin-muted">Mettez à jour les informations du produit.</p>
    </div>

    <div class="admin-head-actions">
      <a class="btn btn-dark admin-btn-text" href="/?url=admin/produits"><i class="bi bi-arrow-left"></i><span>Retour</span></a>
    </div>
  </div>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Édition</h2>
      <span class="admin-pill">Produit #<?= (int) ($produit['id'] ?? 0) ?></span>
    </div>

    <?php if (!empty($errors['general'])): ?>
      <p style="margin-bottom:1rem; color:#ff8b8b;">
        <?= e($errors['general']) ?>
      </p>
    <?php endif; ?>

    <form action="/?url=admin/produits/update" method="post" enctype="multipart/form-data" class="admin-form">
      <input type="hidden" name="id" value="<?= (int) ($produit['id'] ?? 0) ?>">

      <div class="admin-form-grid">
        <div class="admin-field">
          <label for="nom">Nom du produit</label>
          <input type="text" id="nom" name="nom" value="<?= e($produit['nom'] ?? '') ?>">
          <?php if (!empty($errors['nom'])): ?>
            <small class="admin-error"><?= e($errors['nom']) ?></small>
          <?php endif; ?>
        </div>

        <div class="admin-field">
          <label for="reference">Référence</label>
          <input type="text" id="reference" name="reference" value="<?= e($produit['reference'] ?? '') ?>">
          <?php if (!empty($errors['reference'])): ?>
            <small class="admin-error"><?= e($errors['reference']) ?></small>
          <?php endif; ?>
        </div>

        <div class="admin-field">
          <label for="categorie">Catégorie</label>
          <select id="categorie" name="categorie">
            <option value="">Choisir une catégorie</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= e($cat) ?>" <?= (($produit['categorie'] ?? '') === $cat) ? 'selected' : '' ?>>
                <?= e($cat) ?>
              </option>
            <?php endforeach; ?>
          </select>
<?php if (!empty($errors['categorie'])): ?>
            <small class="admin-error"><?= e($errors['categorie']) ?></small>
          <?php endif; ?>
        </div>

        <div class="admin-field">
          <label for="marque">Marque</label>
          <input type="text" id="marque" name="marque" value="<?= e($produit['marque'] ?? '') ?>">
          <?php if (!empty($errors['marque'])): ?>
            <small class="admin-error"><?= e($errors['marque']) ?></small>
          <?php endif; ?>
        </div>

        <div class="admin-field">
          <label for="prix">Prix (Ar)</label>
          <input type="text" id="prix" name="prix" placeholder="Ex : 120000" inputmode="numeric" value="<?= e((string) ($produit['prix'] ?? '')) ?>">
          <small class="admin-help">Écris le prix en Ariary sans symbole. Exemple : 120000.</small>
          <?php if (!empty($errors['prix'])): ?>
            <small class="admin-error"><?= e($errors['prix']) ?></small>
          <?php endif; ?>
        </div>

        <div class="admin-field">
          <label for="stock">Stock</label>
          <input type="number" id="stock" name="stock" min="0" value="<?= e((string) ($produit['stock'] ?? '0')) ?>">
          <?php if (!empty($errors['stock'])): ?>
            <small class="admin-error"><?= e($errors['stock']) ?></small>
          <?php endif; ?>
        </div>

        <div class="admin-field">
          <label for="image">Nouvelle image</label>
          <input type="file" id="image" name="image" accept="image/*">
          <?php if (!empty($errors['image'])): ?>
            <small class="admin-error"><?= e($errors['image']) ?></small>
          <?php endif; ?>

          <?php if (!empty($produit['image'])): ?>
            <div style="margin-top:.75rem;">
              <img
                src="/assets/img/produit/<?= e($produit['image']) ?>"
                alt=""
                style="width:6.25rem;height:6.25rem;object-fit:cover;border-radius:0.75rem;border:0.0625rem solid rgba(255,255,255,.08);"
              >
            </div>
          <?php endif; ?>
        </div>

        <div class="admin-field admin-field-full">
          <label for="description">Description</label>
          <textarea id="description" name="description" rows="6"><?= e($produit['description'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="admin-form-actions">
        <a class="btn btn-dark" href="/?url=admin/produits">Annuler</a>
        <button type="submit" class="btn btn-orange">
          <i class="bi bi-check-lg"></i> Mettre à jour
        </button>
      </div>
    </form>
  </section>
</section>
