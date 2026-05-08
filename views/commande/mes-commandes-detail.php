<?php
// VIEW MES COMMANDES DETAIL //
$commande = $commande ?? null;
$items = $items ?? [];
?>

<section class="mes-commandes-page container">
  <div class="mes-commandes-head">
    <h1>Détail de la commande #<?= (int) ($commande['id'] ?? 0) ?></h1>
    <p>Suivi de votre commande et résumé des articles.</p>
  </div>

  <div class="mes-commandes-card">
    <div class="mes-commandes-infos">
      <p><strong>Statut :</strong> <?= htmlspecialchars(getCommandeStatutLabel($commande['statut'] ?? null)) ?></p>
      <p><strong>Paiement :</strong> <?= htmlspecialchars(getPaymentModeLabel($commande['mode_paiement'] ?? null)) ?></p>
      <p><strong>Numéro paiement :</strong> <?= htmlspecialchars(maskPaymentPhone($commande['telephone_client'] ?? null)) ?></p>
      <p><strong>Statut paiement :</strong> <?= htmlspecialchars(getPaiementStatutLabel($commande['statut_paiement'] ?? null)) ?></p>
            <p><strong>Livraison :</strong> <?= htmlspecialchars(getLivraisonStatutLabel($commande['statut_livraison'] ?? null)) ?></p>
      <p><strong>Référence paiement :</strong> <?= htmlspecialchars($commande['reference_paiement'] ?? '') ?></p>
      <p><strong>Type livraison :</strong> <?= htmlspecialchars(getLivraisonTypeLabel($commande['type_livraison'] ?? null)) ?></p>
      <p><strong>Statut livraison :</strong> <?= htmlspecialchars(getLivraisonStatutLabel($commande['statut_livraison'] ?? null)) ?></p>
      <p><strong>Total :</strong> <?= number_format((float) ($commande['total'] ?? 0), 0, ',', ' ') ?> Ar</p>
      <p><strong>Adresse :</strong> <?= nl2br(htmlspecialchars($commande['adresse_client'] ?? '')) ?></p>
    </div>
  </div>

  <div class="mes-commandes-card">
    <h2>Articles commandés</h2>

    <?php if (empty($items)): ?>
      <p>Aucun article trouvé.</p>
    <?php else: ?>
      <div class="mes-commandes-items">
        <?php foreach ($items as $item): ?>
          <div class="mes-commandes-item">
            <div>
              <strong><?= htmlspecialchars($item['nom_produit']) ?></strong>
              <p>Quantité : <?= (int) $item['quantite'] ?></p>
            </div>

            <div class="mes-commandes-item-right">
              <p><?= number_format((float) $item['prix_unitaire'], 0, ',', ' ') ?> Ar</p>
              <strong><?= number_format((float) $item['sous_total'], 0, ',', ' ') ?> Ar</strong>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="mes-commandes-actions">
      <a href="<?= url('mes-commandes') ?>" class="btn btn-dark">Retour à mes commandes</a>
    </div>
  </div>
</section>
