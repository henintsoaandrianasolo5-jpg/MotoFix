<?php
// VIEW ADMIN LISTE //
$rdvs = $rdvs ?? [];
$stats = $stats ?? [];
$tableMissing = $tableMissing ?? false;
$recherche = $recherche ?? '';
?>

<section class="admin-content">
  <div class="admin-head">
    <div>
      <h1>Rendez-vous</h1>
      <p class="admin-muted">Demandes de rendez-vous.</p>
    </div>
  </div>

  <?php if ($tableMissing): ?>
    <div class="admin-flash admin-flash-warning">La table rendez_vous est introuvable.</div>
  <?php endif; ?>

  <div class="admin-kpis admin-kpis-small">
    <article class="admin-kpi"><strong class="kpi-value"><?= (int) ($stats['total'] ?? 0) ?></strong><span class="kpi-sub">Demandes</span></article>
    <article class="admin-kpi"><strong class="kpi-value"><?= (int) ($stats['en_attente'] ?? 0) ?></strong><span class="kpi-sub">En attente</span></article>
    <article class="admin-kpi"><strong class="kpi-value"><?= (int) ($stats['confirme'] ?? 0) ?></strong><span class="kpi-sub">Confirmés</span></article>
    <article class="admin-kpi"><strong class="kpi-value"><?= (int) ($stats['termine'] ?? 0) ?></strong><span class="kpi-sub">Terminés</span></article>
  </div>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Liste des rendez-vous</h2>
      <span class="admin-pill"><?= count($rdvs) ?> rendez-vous</span>
    </div>

    <?php if (!empty($recherche)): ?>
      <p class="admin-search-result">Recherche : <strong><?= htmlspecialchars($recherche) ?></strong></p>
    <?php endif; ?>

    <?php if (empty($rdvs)): ?>
      <p class="admin-muted">Aucun rendez-vous enregistré pour le moment.</p>
    <?php else: ?>
      <div class="admin-table-wrap admin-table-wrap-rdv">
        <div class="admin-table admin-table-rdv">
          <div class="admin-table-row head">
            <span>ID</span>
            <span>Client</span>
            <span>Téléphone</span>
            <span>Service</span>
            <span>Date</span>
            <span>Priorité</span>
            <span>Statut</span>
            <span>Action</span>
          </div>

          <?php foreach ($rdvs as $rdv): ?>
            <div class="admin-table-row">
              <span data-label="ID">#<?= (int) $rdv['id'] ?></span>
              <span data-label="Client">
                <?= htmlspecialchars(trim(($rdv['prenom'] ?? '') . ' ' . ($rdv['nom'] ?? ''))) ?><br>
                <small><?= htmlspecialchars($rdv['marque'] ?? '') ?> <?= htmlspecialchars($rdv['modele'] ?? '') ?></small>
              </span>
              <span data-label="Téléphone"><?= htmlspecialchars($rdv['telephone'] ?? '') ?></span>
              <span data-label="Service"><?= htmlspecialchars($rdv['service'] ?? '') ?></span>
              <span data-label="Date"><?= htmlspecialchars(($rdv['date_souhaitee'] ?? '') . ' ' . ($rdv['heure_souhaitee'] ?? '')) ?></span>
              <span data-label="Priorité">
                <span class="admin-badge <?= ($rdv['urgence'] ?? '') === 'urgent' ? 'warn' : 'neutral' ?>">
                  <?= htmlspecialchars(getRdvUrgenceLabel($rdv['urgence'] ?? '')) ?>
                </span>
              </span>
              <span data-label="Statut">
                <span class="admin-badge pending"><?= htmlspecialchars(getRdvStatutLabel($rdv['statut'] ?? null)) ?></span>
              </span>
              <div class="admin-actions admin-actions-rdv" data-label="Action">
                <a class="btn btn-dark admin-btn-text" href="<?= url('admin/rdv/detail') ?>&id=<?= (int) $rdv['id'] ?>"><i class="bi bi-eye"></i><span>Voir</span></a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </section>
</section>
