<?php
// VIEW CHAT //
$messages = $messages ?? [];
$tableMissing = $tableMissing ?? false;
$chatSuccess = $_SESSION['chat_success'] ?? null;
unset($_SESSION['chat_success']);
?>

<section class="chat-page container">
  <div class="chat-page-head">
    <h1>Assistance MotoFix</h1>
    <p>Discutez simplement avec l’équipe MotoFix.</p>
  </div>

  <?php if (!empty($chatSuccess)): ?>
    <div class="chat-success"><?= htmlspecialchars($chatSuccess) ?></div>
  <?php endif; ?>

  <?php if ($tableMissing): ?>
    <div class="chat-alert">Module indisponible.</div>
  <?php endif; ?>

  <div class="chat-box">
    <div class="chat-messages">
      <?php if (empty($messages)): ?>
        <p class="chat-empty">Aucun message pour le moment. Envoyez votre première demande.</p>
      <?php else: ?>
        <?php foreach ($messages as $message): ?>
          <div class="chat-bubble <?= ($message['sender_role'] ?? '') === 'client' ? 'client' : 'admin' ?>">
            <p><?= nl2br(htmlspecialchars($message['message'] ?? '')) ?></p>
            <small><?= htmlspecialchars($message['created_at'] ?? '') ?></small>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <form action="<?= url('chat/send') ?>" method="post" class="chat-form">
      <select name="sujet">
        <option value="Commande">Commande</option>
        <option value="Rendez-vous">Rendez-vous</option>
        <option value="Produit">Produit</option>
        <option value="Paiement">Paiement</option>
        <option value="Autre">Autre</option>
      </select>

      <textarea name="message" rows="3" placeholder="Écrivez votre message..." required></textarea>
      <button type="submit" class="btn btn-orange">Envoyer</button>
    </form>
  </div>
</section>
