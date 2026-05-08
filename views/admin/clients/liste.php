<?php
// VIEW ADMIN LISTE //
$clients = $clients ?? [];
$stats = $stats ?? [];
$recherche = $recherche ?? '';
?>

<section class="admin-content admin-clients-page">
  <div class="admin-head">
    <div>
      <h1>Clients</h1>
      <p class="admin-muted">Liste des clients enregistrés.</p>
    </div>
  </div>

  <div class="admin-kpis admin-kpis-small">
    <article class="admin-kpi">
      <strong class="kpi-value"><?= (int) ($stats['total_users'] ?? 0) ?></strong>
      <span class="kpi-sub">Clients</span>
    </article>
    <article class="admin-kpi">
      <strong class="kpi-value"><?= (int) ($stats['clients_commandes'] ?? 0) ?></strong>
      <span class="kpi-sub">Clients avec commandes</span>
    </article>
  </div>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Liste des clients</h2>
      <span class="admin-pill"><?= count($clients) ?> client(s)</span>
    </div>

    <?php if (!empty($recherche)): ?>
      <p class="admin-search-result">Recherche : <strong><?= htmlspecialchars($recherche) ?></strong></p>
    <?php endif; ?>

    <?php if (empty($clients)): ?>
      <p class="admin-muted">Aucun client trouvé.</p>
    <?php else: ?>
      <div class="admin-table-wrap admin-table-wrap-clients">
        <div class="admin-table admin-table-clients">
          <div class="admin-table-row head admin-table-head-clients">
            <span>ID</span>
            <span>Nom complet</span>
            <span>Email</span>
            <span>Commandes</span>
            <span>Total</span>
            <span>Dernière commande</span>
            <span>Actions</span>
          </div>

          <?php foreach ($clients as $client): ?>
              <div class="admin-table-row">
                <span data-label="ID">#<?= (int) $client['id'] ?></span>
                <span class="admin-client-name" data-label="Nom complet"><?= htmlspecialchars(trim(($client['prenom'] ?? '') . ' ' . ($client['nom'] ?? ''))) ?></span>
                <span class="admin-client-email" data-label="Email"><?= htmlspecialchars($client['email'] ?? '') ?></span>
                <span data-label="Commandes"><?= (int) ($client['total_commandes'] ?? 0) ?></span>
                <span data-label="Total"><?= number_format((float) ($client['total_depense'] ?? 0), 0, ',', ' ') ?> Ar</span>
                <span class="admin-client-last-order" data-label="Dernière commande"><?= htmlspecialchars($client['derniere_commande'] ?? '—') ?></span>
                <div class="admin-actions admin-actions-clients admin-client-actions" data-label="Actions">
                  <a class="btn btn-dark admin-btn-text" href="<?= url('admin/clients/detail') ?>&id=<?= (int) $client['id'] ?>"><i class="bi bi-eye"></i><span>Voir</span></a>
                </div>
              </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </section>
</section>
