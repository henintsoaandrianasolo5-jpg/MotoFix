<?php
// VIEW ADMIN LISTE //
$conversations = $conversations ?? [];
$tableMissing = $tableMissing ?? false;
?>

<section class="admin-content">
  <div class="admin-head">
    <div>
      <h1>Messages</h1>
      <p class="admin-muted">Conversations clients.</p>
    </div>
  </div>

  <?php if ($tableMissing): ?>
    <div class="admin-flash admin-flash-warning">
      Module indisponible.
    </div>
  <?php endif; ?>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Conversations</h2>
      <span class="admin-pill"><?= count($conversations) ?> conversation(s)</span>
    </div>

    <?php if (empty($conversations)): ?>
      <p class="admin-muted">Aucun message pour le moment.</p>
    <?php else: ?>
      <div class="admin-table-wrap admin-table-wrap-chat">
        <div class="admin-table admin-table-chat">
          <div class="admin-table-row head">
            <span>Client</span>
            <span>Email</span>
            <span>Messages</span>
            <span>Nouveaux</span>
            <span>Date</span>
            <span>Action</span>
          </div>

          <?php foreach ($conversations as $conversation): ?>
            <div class="admin-table-row">
              <span data-label="Client">
                <?php
                  $nomClient = trim(($conversation['prenom'] ?? '') . ' ' . ($conversation['nom'] ?? ''));
                  if ($nomClient === '') {
                      $nomClient = 'Client #' . (int) ($conversation['user_id'] ?? 0);
                  }
                ?>
                <?= htmlspecialchars($nomClient) ?>
              </span>
              <span data-label="Email"><?= htmlspecialchars(($conversation['email'] ?? '') !== '' ? $conversation['email'] : '-') ?></span>
              <span data-label="Messages"><?= (int) ($conversation['total_messages'] ?? 0) ?></span>
              <span data-label="Nouveaux">
                <?php if ((int) ($conversation['unread_count'] ?? 0) > 0): ?>
                  <span class="admin-badge warn"><?= (int) $conversation['unread_count'] ?> nouveau(x)</span>
                <?php else: ?>
                  <span class="admin-badge neutral">0</span>
                <?php endif; ?>
              </span>
              <span data-label="Date"><?= htmlspecialchars($conversation['last_message_date'] ?? '') ?></span>
              <div class="admin-actions" data-label="Action">
                <a class="btn btn-dark admin-btn-text" href="/?url=admin/chat/detail&user_id=<?= (int) $conversation['user_id'] ?>"><i class="bi bi-eye"></i><span>Voir</span></a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </section>
</section>
