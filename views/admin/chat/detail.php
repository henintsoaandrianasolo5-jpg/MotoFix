<?php
// VIEW ADMIN DETAIL //
$client = $client ?? [];
$messages = $messages ?? [];
?>

<section class="admin-content">
  <div class="admin-head">
    <div>
      <h1>Conversation</h1>
      <p class="admin-muted"><?= htmlspecialchars(trim(($client['prenom'] ?? '') . ' ' . ($client['nom'] ?? ''))) ?></p>
    </div>

    <div class="admin-head-actions">
      <a class="btn btn-dark admin-btn-text" href="/?url=admin/chat"><i class="bi bi-arrow-left"></i><span>Retour</span></a>
    </div>
  </div>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Messages</h2>
      <span class="admin-pill"><?= htmlspecialchars($client['email'] ?? '') ?></span>
    </div>

    <div class="admin-chat-messages">
      <?php if (empty($messages)): ?>
        <p class="admin-muted">Aucun message.</p>
      <?php else: ?>
        <?php foreach ($messages as $message): ?>
          <div class="chat-bubble <?= ($message['sender_role'] ?? '') === 'admin' ? 'admin' : 'client' ?>">
            <p><?= nl2br(htmlspecialchars($message['message'] ?? '')) ?></p>
            <small><?= htmlspecialchars($message['created_at'] ?? '') ?></small>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <form action="/?url=admin/chat/send" method="post" class="chat-form admin-chat-form">
      <input type="hidden" name="user_id" value="<?= (int) ($client['id'] ?? 0) ?>">
      <textarea name="message" rows="3" placeholder="Répondre au client..." required></textarea>
      <button type="submit" class="btn btn-orange">Envoyer</button>
    </form>
  </section>
</section>
