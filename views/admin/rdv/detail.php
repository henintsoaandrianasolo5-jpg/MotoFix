<?php
// VIEW ADMIN DETAIL //
$rdv = $rdv ?? [];
?>

<section class="admin-content">
  <div class="admin-head">
    <div>
      <h1>Détail rendez-vous</h1>
      <p class="admin-muted">Demande #<?= (int) ($rdv['id'] ?? 0) ?></p>
    </div>

    <div class="admin-head-actions">
      <a class="btn btn-dark admin-btn-text" href="<?= url('admin/rdv') ?>"><i class="bi bi-arrow-left"></i><span>Retour</span></a>
    </div>
  </div>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Informations client</h2>
      <span class="admin-pill"><?= htmlspecialchars(getRdvStatutLabel($rdv['statut'] ?? null)) ?></span>
    </div>

    <div class="admin-detail-grid">
      <p><strong>Nom :</strong> <?= htmlspecialchars(($rdv['prenom'] ?? '') . ' ' . ($rdv['nom'] ?? '')) ?></p>
      <p><strong>Téléphone :</strong> <?= htmlspecialchars($rdv['telephone'] ?? '') ?></p>
      <p><strong>Email :</strong> <?= htmlspecialchars($rdv['email'] ?? 'Non renseigné') ?></p>
      <p><strong>Moto :</strong> <?= htmlspecialchars(($rdv['marque'] ?? '') . ' ' . ($rdv['modele'] ?? '')) ?></p>
      <p><strong>Service :</strong> <?= htmlspecialchars($rdv['service'] ?? '') ?></p>
      <p><strong>Date :</strong> <?= htmlspecialchars(($rdv['date_souhaitee'] ?? '') . ' ' . ($rdv['heure_souhaitee'] ?? '')) ?></p>
      <p><strong>Priorité :</strong> <?= htmlspecialchars(getRdvUrgenceLabel($rdv['urgence'] ?? '')) ?></p>
    </div>
  </section>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Problème indiqué</h2>
    </div>

    <p class="admin-long-text">
      <?= nl2br(htmlspecialchars($rdv['probleme'] ?? 'Aucun détail.')) ?>
    </p>
  </section>

  <section class="admin-card admin-rdv-actions-card">
    <div class="admin-card-head">
      <h2>Actions</h2>
    </div>

    <div class="admin-rdv-detail-actions">
      <form action="<?= url('admin/rdv/update-statut') ?>" method="post" class="gestion-status-form gestion-status-form-detail">
        <input type="hidden" name="id" value="<?= (int) ($rdv['id'] ?? 0) ?>">
        <select name="statut">
          <option value="en_attente" <?= (($rdv['statut'] ?? '') === 'en_attente') ? 'selected' : '' ?>>En attente</option>
          <option value="confirme" <?= (($rdv['statut'] ?? '') === 'confirme') ? 'selected' : '' ?>>Confirmé</option>
          <option value="termine" <?= (($rdv['statut'] ?? '') === 'termine') ? 'selected' : '' ?>>Terminé</option>
          <option value="annule" <?= (($rdv['statut'] ?? '') === 'annule') ? 'selected' : '' ?>>Annulé</option>
        </select>
        <button type="submit" class="btn btn-success admin-update-btn"><i class="bi bi-check2-circle"></i><span>Mettre à jour</span></button>
      </form>

      <a class="btn btn-danger-outline admin-delete-btn" href="<?= url('admin/rdv/delete') ?>&id=<?= (int) ($rdv['id'] ?? 0) ?>" onclick="return confirm('Supprimer ce rendez-vous ?')"><i class="bi bi-trash"></i><span>Supprimer</span></a>
    </div>
  </section>
</section>
