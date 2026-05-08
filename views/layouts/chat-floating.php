<?php
// LAYOUT CHAT FLOATING //
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$chatUser = $_SESSION['user'] ?? null;
$isChatConnected = !empty($chatUser);
?>
<div class="chat-floating">
  <button type="button" class="chat-floating-btn" id="chatFloatingBtn" aria-label="Discussion">
    <i class="bi bi-chat-dots-fill"></i>
  </button>

  <div class="chat-floating-box" id="chatFloatingBox">
    <div class="chat-floating-head">
      <strong>Assistance MotoFix</strong>
      <button type="button" id="chatFloatingClose" aria-label="Fermer">×</button>
    </div>

    <div class="chat-floating-body">
      <?php if (!$isChatConnected): ?>
        <p>Connectez-vous pour discuter avec nous.</p>
        <a href="<?= url('connexion') ?>" class="btn btn-orange">Se connecter</a>
      <?php else: ?>
        <p>Besoin d’aide ? Envoyez un message.</p>
        <a href="<?= url('chat') ?>" class="btn btn-orange">Discussion</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  var btn = document.getElementById("chatFloatingBtn");
  var box = document.getElementById("chatFloatingBox");
  var close = document.getElementById("chatFloatingClose");

  if (!btn || !box) {
    return;
  }

  btn.addEventListener("click", function () {
    box.classList.toggle("show");
  });

  if (close) {
    close.addEventListener("click", function () {
      box.classList.remove("show");
    });
  }
});
</script>
