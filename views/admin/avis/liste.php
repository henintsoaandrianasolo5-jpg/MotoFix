<?php
// VIEW ADMIN LISTE //
$avis = $avis ?? [];
$tableMissing = $tableMissing ?? false;
$recherche = $recherche ?? '';
?>

<section class="admin-content">
  <div class="admin-head">
    <div>
      <h1>Avis clients</h1>
      <p class="admin-muted">Avis clients.</p>
    </div>
  </div>

  <?php if ($tableMissing): ?>
    <div class="admin-flash admin-flash-warning">
      Module indisponible.
    </div>
  <?php endif; ?>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Liste des avis</h2>
      <span class="admin-pill"><?= count($avis) ?> avis</span>
    </div>

    <?php if (!empty($recherche)): ?>
      <p class="admin-search-result">Recherche : <strong><?= htmlspecialchars($recherche) ?></strong></p>
    <?php endif; ?>

    <?php if (empty($avis)): ?>
      <p class="admin-muted">Aucun avis pour le moment.</p>
    <?php else: ?>
      <div class="admin-table-wrap admin-table-wrap-avis">
        <div class="admin-table admin-table-avis">
          <div class="admin-table-row head">
            <span>Client</span>
            <span>Note</span>
            <span>Avis</span>
            <span>Statut</span>
            <span>Action</span>
          </div>

          <?php foreach ($avis as $item): ?>
            <div class="admin-table-row">
              <span data-label="Client">
                <?= htmlspecialchars(trim(($item['prenom'] ?? '') . ' ' . ($item['nom'] ?? ''))) ?><br>
                <small><?= htmlspecialchars($item['email'] ?? '') ?></small>
              </span>

              <span data-label="Note"><?= str_repeat('★', (int) $item['note']) ?></span>

              <span data-label="Avis"><?= htmlspecialchars($item['message'] ?? '') ?></span>

              <span data-label="Statut">
                <span class="admin-badge neutral"><?= htmlspecialchars($item['statut'] ?? '') ?></span>
              </span>

              <div class="admin-actions admin-avis-actions" data-label="Action">
                <form action="<?= url('admin/avis/update') ?>" method="post" class="gestion-status-form">
                  <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                  <select name="statut" class="admin-select-small">
                    <option value="en_attente" <?= (($item['statut'] ?? '') === 'en_attente') ? 'selected' : '' ?>>En attente</option>
                    <option value="valide" <?= (($item['statut'] ?? '') === 'valide') ? 'selected' : '' ?>>Valide</option>
                    <option value="refuse" <?= (($item['statut'] ?? '') === 'refuse') ? 'selected' : '' ?>>Refusé</option>
                  </select>
                  <button type="submit" class="btn btn-success admin-btn-text admin-avis-ok"><i class="bi bi-check2-circle"></i><span>OK</span></button>
                </form>

                <a class="btn btn-danger-outline admin-delete-btn" href="<?= url('admin/avis/delete') ?>&id=<?= (int) $item['id'] ?>" onclick="return confirm('Supprimer cet avis ?')"><i class="bi bi-trash"></i><span>Supprimer</span></a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </section>
</section>
