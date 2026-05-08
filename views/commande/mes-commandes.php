<?php
// VIEW MES COMMANDES //
$commandes = $commandes ?? [];
?>

<section class="mes-commandes-page container">
  <div class="mes-commandes-head mes-commandes-head-actions">
    <div>
      <h1>Mes commandes</h1>
      <p>Retrouvez l’historique et le statut de vos commandes.</p>
    </div>

    <a href="<?= url('livraison') ?>" class="btn btn-dark">Options de livraison</a>
  </div>

  <?php if (empty($commandes)): ?>
    <div class="mes-commandes-card">
      <p>Vous n’avez encore passé aucune commande.</p>
      <a href="<?= url('produits') ?>" class="btn btn-orange">Découvrir les produits</a>
    </div>
  <?php else: ?>
    <div class="mes-commandes-list">
      <?php foreach ($commandes as $commande): ?>
        <article class="mes-commandes-card">
          <div class="mes-commandes-row">
            <div>
              <h2>Commande #<?= (int) $commande['id'] ?></h2>
              <p class="mes-commandes-muted">
                Passée le <?= htmlspecialchars($commande['created_at']) ?>
              </p>
            </div>

            <div class="mes-commandes-right">
              <span class="commande-badge">
                <?= htmlspecialchars(getCommandeStatutLabel($commande['statut'] ?? null)) ?>
              </span>
            </div>
          </div>

          <div class="mes-commandes-infos">
            <p><strong>Paiement :</strong> <?= htmlspecialchars(getPaymentModeLabel($commande['mode_paiement'] ?? null)) ?></p>
            <p><strong>Statut paiement :</strong> <?= htmlspecialchars(getPaiementStatutLabel($commande['statut_paiement'] ?? null)) ?></p>
            <p><strong>Livraison :</strong> <?= htmlspecialchars(getLivraisonStatutLabel($commande['statut_livraison'] ?? null)) ?></p>
            <p><strong>Total :</strong> <?= number_format((float) $commande['total'], 0, ',', ' ') ?> Ar</p>
          </div>

          <div class="mes-commandes-actions">
            <a href="<?= url('mes-commandes/detail') ?>&id=<?= (int) $commande['id'] ?>" class="btn btn-dark">
              Voir le détail
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
