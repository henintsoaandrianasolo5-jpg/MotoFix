<?php
// VIEW ADMIN EDIT //
$client = $client ?? [];
$errors = $errors ?? [];
?>

<section class="admin-content admin-client-edit-page">
  <div class="admin-head">
    <div>
      <h1>Modifier client</h1>
      <p class="admin-muted">Modification simple du client.</p>
    </div>

    <div class="admin-head-actions">
      <a class="btn btn-dark admin-btn-text" href="<?= url('admin/clients') ?>"><i class="bi bi-arrow-left"></i><span>Retour</span></a>
    </div>
  </div>

  <section class="admin-card">
    <form action="<?= url('admin/clients/update') ?>" method="post" class="gestion-form">
      <input type="hidden" name="id" value="<?= (int) ($client['id'] ?? 0) ?>">

      <div class="admin-field">
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($client['prenom'] ?? '') ?>">
        <?php if (!empty($errors['prenom'])): ?>
          <small><?= htmlspecialchars($errors['prenom']) ?></small>
        <?php endif; ?>
      </div>

      <div class="admin-field">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($client['nom'] ?? '') ?>">
        <?php if (!empty($errors['nom'])): ?>
          <small><?= htmlspecialchars($errors['nom']) ?></small>
        <?php endif; ?>
      </div>

      <div class="admin-field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($client['email'] ?? '') ?>">
        <?php if (!empty($errors['email'])): ?>
          <small><?= htmlspecialchars($errors['email']) ?></small>
        <?php endif; ?>
      </div>

      <div class="admin-form-actions">
        <button type="submit" class="btn btn-success admin-update-btn"><i class="bi bi-check2-circle"></i><span>Enregistrer</span></button>
        <a href="<?= url('admin/clients/detail') ?>&id=<?= (int) ($client['id'] ?? 0) ?>" class="btn btn-dark">Annuler</a>
      </div>
    </form>
  </section>
</section>
