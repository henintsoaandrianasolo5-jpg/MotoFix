<section class="admin-content">

  <div class="admin-head">
    <div>
      <h1>Dashboard</h1>
      <p class="admin-muted">Vue d’ensemble MotoFix.</p>
    </div>
  </div>

  <div class="admin-kpis">
    <article class="admin-kpi">
      <div class="admin-kpi-top">
        <span class="kpi-label">Chiffre d’affaires</span>
        <span class="kpi-chip ok"><i class="bi bi-cash-stack"></i> Total</span>
      </div>
      <strong class="kpi-value"><?= number_format((float) $stats['ventes'], 0, ',', ' ') ?> Ar</strong>
      <span class="kpi-sub">Commandes enregistrées</span>
    </article>

    <article class="admin-kpi">
      <div class="admin-kpi-top">
        <span class="kpi-label">Commandes</span>
        <span class="kpi-chip pending">Actives</span>
      </div>
      <strong class="kpi-value"><?= (int) $stats['commandes'] ?></strong>
      <span class="kpi-sub">Total base</span>
    </article>

    <article class="admin-kpi">
      <div class="admin-kpi-top">
        <span class="kpi-label">Produits</span>
        <span class="kpi-chip neutral">Catalogue</span>
      </div>
      <strong class="kpi-value"><?= (int) $stats['produits'] ?></strong>
      <span class="kpi-sub">Produits disponibles</span>
    </article>

    <article class="admin-kpi">
      <div class="admin-kpi-top">
        <span class="kpi-label">Rendez-vous</span>
        <span class="kpi-chip warn"><i class="bi bi-calendar-check"></i> Atelier</span>
      </div>
      <strong class="kpi-value"><?= (int) $stats['rdv'] ?></strong>
      <span class="kpi-sub">Demandes reçues</span>
    </article>
  </div>

  <div class="admin-grid">
    <section class="admin-card">
      <div class="admin-card-head">
        <h2>Stock faible</h2>
        <span class="admin-pill"><?= (int) $stats['stock_faible'] ?> alerte(s)</span>
      </div>

      <?php if (empty($lowStockProduits)): ?>
        <p class="admin-muted">Aucun produit en stock faible.</p>
      <?php else: ?>
        <div class="admin-list">
          <?php foreach ($lowStockProduits as $produit): ?>
            <div class="admin-row">
              <span><?= htmlspecialchars($produit['nom']) ?></span>
              <span class="admin-badge warn"><?= (int) $produit['stock'] ?> restant(s)</span>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="admin-card admin-card-wide">
      <div class="admin-card-head">
        <h2>Dernières commandes</h2>
        <a class="admin-link" href="<?= url('admin/commandes') ?>">Voir tout</a>
      </div>

      <?php if (empty($recentCommandes)): ?>
        <p class="admin-muted">Aucune commande pour le moment.</p>
      <?php else: ?>
        <div class="admin-table-wrap admin-table-wrap-dashboard admin-dashboard-table-wrap">
          <div class="admin-table admin-table-dashboard-orders">
            <div class="admin-table-row head">
              <span>#ID</span>
              <span>Client</span>
              <span>Montant</span>
              <span>Statut</span>
            </div>

            <?php foreach ($recentCommandes as $commande): ?>
              <div class="admin-table-row">
                <span data-label="#ID">#<?= (int) $commande['id'] ?></span>
                <span data-label="Client"><?= htmlspecialchars($commande['nom_client']) ?></span>
                <span data-label="Montant"><?= number_format((float) $commande['total'], 0, ',', ' ') ?> Ar</span>
                <span data-label="Statut"><span class="admin-badge pending"><?= htmlspecialchars(getCommandeStatutLabel($commande['statut'] ?? null)) ?></span></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </section>
  </div>
</section>
