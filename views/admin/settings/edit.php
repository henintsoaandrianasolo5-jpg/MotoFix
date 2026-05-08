<?php
// VIEW ADMIN EDIT //
$settings = $settings ?? [];
$tableMissing = $tableMissing ?? false;
$flashSuccess = $flashSuccess ?? null;
?>

<section class="admin-content">
  <div class="admin-head">
    <div>
      <h1>Paramètres du site</h1>
      <p class="admin-muted">Paramètres du site.</p>
    </div>
  </div>

  <?php if ($tableMissing): ?>
    <div class="admin-flash admin-flash-warning">
      Configuration indisponible.
    </div>
  <?php endif; ?>

  <?php if (!empty($flashSuccess)): ?>
    <div class="admin-flash admin-flash-success"><?= htmlspecialchars($flashSuccess) ?></div>
  <?php endif; ?>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Logo et navigation</h2>
    </div>

    <form action="<?= url('admin/settings/update') ?>" method="post" enctype="multipart/form-data" class="gestion-form">
      <div class="admin-form-grid">
        <div class="admin-field">
          <label>Logo texte gauche</label>
          <input type="text" name="logo_text_moto" value="<?= htmlspecialchars($settings['logo_text_moto'] ?? 'MOTO') ?>">
        </div>

        <div class="admin-field">
          <label>Logo texte droite</label>
          <input type="text" name="logo_text_fix" value="<?= htmlspecialchars($settings['logo_text_fix'] ?? 'FIX') ?>">
        </div>

        <div class="admin-field full">
          <label>Logo image</label>
          <input type="file" name="logo_image" accept="image/*">
          <?php if (!empty($settings['logo_image'])): ?>
            <small>Logo actuel : <?= htmlspecialchars($settings['logo_image']) ?></small><br>
            <label class="admin-check">
              <input type="checkbox" name="remove_logo_image" value="1"> Supprimer l’image logo
            </label>
          <?php endif; ?>
        </div>

        <div class="admin-field">
          <label>Menu Accueil</label>
          <input type="text" name="nav_accueil" value="<?= htmlspecialchars($settings['nav_accueil'] ?? 'Accueil') ?>">
        </div>

        <div class="admin-field">
          <label>Menu Boutique</label>
          <input type="text" name="nav_boutique" value="<?= htmlspecialchars($settings['nav_boutique'] ?? 'Boutique') ?>">
        </div>

        <div class="admin-field">
          <label>Menu Services</label>
          <input type="text" name="nav_services" value="<?= htmlspecialchars($settings['nav_services'] ?? 'Services') ?>">
        </div>

        <div class="admin-field">
          <label>Menu Réservation</label>
          <input type="text" name="nav_reservation" value="<?= htmlspecialchars($settings['nav_reservation'] ?? 'Réservation') ?>">
        </div>

        <div class="admin-field">
          <label>Menu Blog</label>
          <input type="text" name="nav_blog" value="<?= htmlspecialchars($settings['nav_blog'] ?? 'Blog') ?>">
        </div>

        <div class="admin-field">
          <label>Menu Contact</label>
          <input type="text" name="nav_contact" value="<?= htmlspecialchars($settings['nav_contact'] ?? 'Contact') ?>">
        </div>
      </div>

      <div class="admin-form-actions">
        <button type="submit" class="btn btn-success admin-update-btn"><i class="bi bi-check2-circle"></i><span>Enregistrer</span></button>
      </div>
    </form>
  </section>
</section>
