<?php
// VIEW AVIS //
$avis = $avis ?? [];
$tableMissing = $tableMissing ?? false;
?>

<section class="avis-page container">
  <div class="avis-page-head">
    <h1>Mon avis MotoFix</h1>
    <p>Partagez votre expérience avec MotoFix.</p>
  </div>

  <?php if (!empty($_SESSION['auth_success'])): ?>
    <div class="auth-alert-success">
      <?= htmlspecialchars($_SESSION['auth_success']) ?>
    </div>
    <?php unset($_SESSION['auth_success']); ?>
  <?php endif; ?>

  <?php if ($tableMissing): ?>
    <div class="auth-alert-warning">
      Module indisponible.
    </div>
  <?php endif; ?>

  <section class="avis-form-card">
    <h2>Laisser un avis</h2>

    <form action="<?= url('avis/create') ?>" method="post" class="avis-form">
      <label for="note">Note</label>
      <select name="note" id="note">
        <option value="5">5 étoiles</option>
        <option value="4">4 étoiles</option>
        <option value="3">3 étoiles</option>
        <option value="2">2 étoiles</option>
        <option value="1">1 étoile</option>
      </select>

      <label for="message">Message</label>
      <textarea name="message" id="message" rows="5" placeholder="Écrivez votre avis..." required></textarea>

      <button type="submit" class="btn btn-orange">Envoyer mon avis</button>
    </form>
  </section>

  <section class="avis-form-card">
    <h2>Mes avis</h2>

    <?php if (empty($avis)): ?>
      <p class="avis-muted">Vous n’avez pas encore laissé d’avis.</p>
    <?php else: ?>
      <div class="avis-list">
        <?php foreach ($avis as $item): ?>
          <article class="avis-item">
            <div class="avis-stars"><?= str_repeat('★', (int) $item['note']) ?></div>
            <p><?= nl2br(htmlspecialchars($item['message'])) ?></p>
            <small>Statut : <?= htmlspecialchars($item['statut']) ?></small>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</section>
