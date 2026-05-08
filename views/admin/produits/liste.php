<?php
// VIEW ADMIN LISTE //
$recherche = $recherche ?? '';
?>

<section class="admin-content">
  <div class="admin-head">
    <div>
      <h1>Produits</h1>
      <p class="admin-muted">Gérez votre catalogue (prix, stock, images).</p>
    </div>

    <div class="admin-head-actions">
<a class="btn btn-orange admin-btn-text" href="/?url=admin/produits/new"><i class="bi bi-plus-circle"></i><span>Nouveau produit</span></a>
    </div>
  </div>

  <?php if (!empty($flashSuccess)): ?>
    <div class="admin-flash admin-flash-success">
      <?= htmlspecialchars($flashSuccess) ?>
    </div>
  <?php endif; ?>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Catalogue</h2>
      <span class="admin-pill"><?= is_array($produits) ? count($produits) : 0 ?> produits</span>
    </div>

    <?php if (!empty($recherche)): ?>
      <p class="admin-search-result">Recherche : <strong><?= htmlspecialchars($recherche) ?></strong></p>
    <?php endif; ?>

    <div class="admin-table-wrap admin-table-wrap-produits">
      <div class="admin-table admin-table-products">
        <div class="admin-table-row head">
          <span>Produit</span>
          <span>Référence</span>
          <span>Catégorie</span>
          <span>Marque</span>
          <span>Prix</span>
          <span>Stock</span>
          <span>Actions</span>
        </div>

        <?php if (!empty($produits)) : ?>
          <?php foreach ($produits as $p): ?>
            <div class="admin-table-row">
              <div class="admin-prod" data-label="Produit">
                <img
                  class="admin-prod-img"
                  src="/assets/img/produit/<?= htmlspecialchars($p['image'] ?? '') ?>"
                  alt=""
                >
                <strong class="admin-prod-name">
                  <?= htmlspecialchars($p['nom'] ?? '') ?>
                </strong>
              </div>

              <span data-label="Référence"><?= htmlspecialchars($p['reference'] ?? '-') ?></span>
              <span data-label="Catégorie"><?= htmlspecialchars($p['categorie'] ?? '-') ?></span>
              <span data-label="Marque"><?= htmlspecialchars($p['marque'] ?? '-') ?></span>
              <span data-label="Prix"><?= number_format((float)($p['prix'] ?? 0), 0, ',', ' ') ?> Ar</span>

              <?php $stockProduit = (int)($p['stock'] ?? 0); ?>
              <div class="admin-stock-mobile">
                <span class="admin-mobile-label">Stock :</span>
                <?php if ($stockProduit <= 0): ?>
                  <span class="admin-badge danger">Rupture</span>
                <?php elseif ($stockProduit <= 3): ?>
                  <span class="admin-badge warn"><?= $stockProduit ?> restant(s)</span>
                <?php else: ?>
                  <span class="admin-badge ok"><?= $stockProduit ?> en stock</span>
                <?php endif; ?>
              </div>

              <div class="admin-actions" data-label="Actions">
                <a class="btn btn-dark admin-product-text-btn" href="/?url=admin/produits/edit&id=<?= (int)($p['id'] ?? 0) ?>"><i class="bi bi-pencil-square"></i><span>Modifier</span></a>
                <a class="btn btn-danger-outline admin-delete-btn admin-product-text-btn" href="/?url=admin/produits/delete&id=<?= (int)($p['id'] ?? 0) ?>" onclick="return confirm('Voulez vous vraiment supprimer ce produit ?')"><i class="bi bi-trash"></i><span>Supprimer</span></a>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else : ?>
          <div class="admin-empty">Aucun produit.</div>
        <?php endif; ?>

      </div>
    </div>
  </section>
</section>
