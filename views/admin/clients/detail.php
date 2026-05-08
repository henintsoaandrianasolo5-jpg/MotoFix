<?php
// VIEW ADMIN DETAIL //
$client = $client ?? [];
$commandes = $commandes ?? [];
?>

<section class="admin-content admin-client-detail-page">
  <div class="admin-head">
    <div>
      <h1>Détail client</h1>
      <p class="admin-muted"><?= htmlspecialchars(trim(($client['prenom'] ?? '') . ' ' . ($client['nom'] ?? ''))) ?></p>
    </div>

    <div class="admin-head-actions">
      <a class="btn btn-dark admin-btn-text" href="<?= url('admin/clients') ?>"><i class="bi bi-arrow-left"></i><span>Retour</span></a>
      <a class="btn btn-edit admin-edit-btn" href="<?= url('admin/clients/edit') ?>&id=<?= (int) $client['id'] ?>"><i class="bi bi-pencil-square"></i><span>Modifier</span></a>
      <a class="btn btn-danger-outline admin-delete-btn" href="<?= url('admin/clients/delete') ?>&id=<?= (int) $client['id'] ?>" onclick="return confirm('Supprimer ce client ?')"><i class="bi bi-trash"></i><span>Supprimer</span></a>
    </div>
  </div>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Informations</h2>
    </div>

    <div class="admin-detail-grid">
      <p class="admin-detail-item"><strong>Nom :</strong> <span><?= htmlspecialchars($client['nom'] ?? '') ?></span></p>
      <p class="admin-detail-item"><strong>Prénom :</strong> <span><?= htmlspecialchars($client['prenom'] ?? '') ?></span></p>
      <p class="admin-detail-item"><strong>Email :</strong> <span><?= htmlspecialchars($client['email'] ?? '') ?></span></p>
      <p class="admin-detail-item"><strong>Commandes :</strong> <span><?= (int) ($client['total_commandes'] ?? 0) ?></span></p>
      <p class="admin-detail-item"><strong>Total dépensé :</strong> <span><?= number_format((float) ($client['total_depense'] ?? 0), 0, ',', ' ') ?> Ar</span></p>
      <p class="admin-detail-item"><strong>Dernière commande :</strong> <span><?= htmlspecialchars($client['derniere_commande'] ?? '—') ?></span></p>
    </div>
  </section>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Commandes du client</h2>
      <span class="admin-pill"><?= count($commandes) ?> commande(s)</span>
    </div>

    <?php if (empty($commandes)): ?>
      <p class="admin-muted">Aucune commande pour ce client.</p>
    <?php else: ?>
      <div class="admin-table-wrap admin-table-wrap-client-orders">
        <div class="admin-table admin-table-client-orders">
          <div class="admin-table-row head">
            <span>ID</span>
            <span>Total</span>
            <span>Statut</span>
            <span>Paiement</span>
            <span>Date</span>
            <span>Action</span>
          </div>

          <?php foreach ($commandes as $commande): ?>
            <div class="admin-table-row">
              <span data-label="ID">#<?= (int) $commande['id'] ?></span>
              <span data-label="Total"><?= number_format((float) ($commande['total'] ?? 0), 0, ',', ' ') ?> Ar</span>
              <span class="admin-client-order-status" data-label="Statut"><?= htmlspecialchars(getCommandeStatutLabel($commande['statut'] ?? null)) ?></span>
              <span class="admin-client-order-payment" data-label="Paiement"><?= htmlspecialchars(getPaiementStatutLabel($commande['statut_paiement'] ?? null)) ?></span>
              <span class="admin-client-order-date" data-label="Date"><?= htmlspecialchars($commande['created_at'] ?? '') ?></span>
              <span class="admin-client-order-action" data-label="Action"><a class="btn btn-dark admin-btn-text" href="<?= url('admin/commandes/detail') ?>&id=<?= (int) $commande['id'] ?>"><i class="bi bi-eye"></i><span>Voir</span></a></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </section>
</section>
