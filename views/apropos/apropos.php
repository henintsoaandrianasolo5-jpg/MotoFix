<?php
// VIEW APROPOS //
require_once ROOT . '/views/layouts/header.php'; ?>

<main class="apropos-page">
  <div class="container">

    <section class="apropos-hero">
      <div>
        <p class="apropos-label">MotoFix</p>
        <h1>À propos</h1>
        <p>
          MotoFix accompagne les motards pour l’entretien, les pièces, les rendez-vous atelier et le suivi des commandes.
        </p>
      </div>

      <a href="<?= url('reservation') ?>" class="btn btn-orange">Prendre rendez-vous</a>
    </section>

    <section class="apropos-grid">
      <article class="apropos-card">
        <i class="bi bi-tools"></i>
        <h2>Atelier</h2>
        <p>Réservation simple pour l’entretien et les réparations moto.</p>
      </article>

      <article class="apropos-card">
        <i class="bi bi-box-seam"></i>
        <h2>Boutique</h2>
        <p>Pièces et accessoires avec gestion du panier, paiement et livraison.</p>
      </article>

      <article class="apropos-card">
        <i class="bi bi-chat-dots"></i>
        <h2>Assistance</h2>
        <p>Un espace de discussion pour accompagner les clients.</p>
      </article>
    </section>

  </div>
</main>

<?php require_once ROOT . '/views/layouts/footer.php'; ?>
