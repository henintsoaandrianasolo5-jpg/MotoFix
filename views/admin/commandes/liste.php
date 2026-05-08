<?php
// VIEW ADMIN LISTE //
$commandes = $commandes ?? [];
$flashSuccess = $flashSuccess ?? null;
$recherche = $recherche ?? '';
?>

<section class="admin-content">
  <div class="admin-head">
    <div>
      <h1>Commandes</h1>
      <p class="admin-muted">Liste des commandes clients.</p>
    </div>

    <?php if (!empty($flashSuccess)): ?>
      <div class="admin-flash admin-flash-success">
        <?= htmlspecialchars($flashSuccess) ?>
      </div>
    <?php endif; ?>
  </div>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Liste</h2>
      <span class="admin-pill"><?= count($commandes) ?> commande(s)</span>
    </div>

    <?php if (!empty($recherche)): ?>
      <p class="admin-search-result">Recherche : <strong><?= htmlspecialchars($recherche) ?></strong></p>
    <?php endif; ?>

    <?php if (empty($commandes)): ?>
      <p class="admin-muted">Aucune commande pour le moment.</p>
    <?php else: ?>
      <div class="admin-table-wrap admin-table-wrap-commandes">
        <div class="admin-table admin-table-orders">
          <div class="admin-table-row head">
            <span>ID</span>
            <span>Client</span>
            <span>Paiement</span>
            <span>Statut</span>
            <span>Total</span>
            <span>Date</span>
            <span>Action</span>
          </div>

          <?php foreach ($commandes as $commande): ?>
            <div class="admin-table-row">
              <span data-label="ID">#<?= (int) $commande['id'] ?></span>
              <span data-label="Client">
                <?= htmlspecialchars($commande['nom_client']) ?><br>
                <small><?= htmlspecialchars($commande['email_client']) ?></small>
              </span>
              <span data-label="Paiement">
                <?= htmlspecialchars(getPaymentModeLabel($commande['mode_paiement'] ?? null)) ?><br>
                <small><?= htmlspecialchars(getPaiementStatutLabel($commande['statut_paiement'] ?? null)) ?></small>
              </span>
              <span data-label="Statut"><?= htmlspecialchars(getCommandeStatutLabel($commande['statut'] ?? null)) ?></span>
              <span data-label="Total"><?= number_format((float) $commande['total'], 0, ',', ' ') ?> Ar</span>
              <span data-label="Date"><?= htmlspecialchars($commande['created_at']) ?></span>
              <div class="admin-actions admin-actions-commandes" data-label="Action">
                <a class="btn btn-dark admin-btn-text" href="<?= url('admin/commandes/detail') ?>&id=<?= (int) $commande['id'] ?>"><i class="bi bi-eye"></i><span>Voir</span></a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </section>
</section>
