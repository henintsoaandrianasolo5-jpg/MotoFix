<?php
// VIEW LIVRAISON //
require_once ROOT . '/views/layouts/header.php'; ?>

<main class="livraison-page">
  <div class="container">

    <section class="livraison-hero">
      <div>
        <p class="livraison-label">Livraison</p>
        <h1>Options de livraison</h1>
        <p>
          Choisissez la solution qui vous convient lors de la validation de votre commande.
        </p>
      </div>

      <a href="<?= url('produits') ?>" class="btn btn-orange">Voir la boutique</a>
    </section>

    <section class="livraison-grid">
      <article class="livraison-card">
        <div class="livraison-icon">
          <i class="bi bi-truck"></i>
        </div>

        <h2>Livraison à domicile</h2>
        <p>
          Votre commande est préparée puis envoyée à l’adresse indiquée au paiement.
        </p>

        <ul>
          <li>Adresse obligatoire</li>
          <li>Suivi depuis “Mes commandes”</li>
          <li>Suivi mis à jour</li>
        </ul>
      </article>

      <article class="livraison-card">
        <div class="livraison-icon">
          <i class="bi bi-shop"></i>
        </div>

        <h2>Récupération atelier</h2>
        <p>
          Vous récupérez votre commande directement chez MotoFix après préparation.
        </p>

        <ul>
          <li>Pas d’attente de livraison</li>
          <li>Retrait après confirmation</li>
          <li>Pratique pour les pièces urgentes</li>
        </ul>
      </article>
    </section>

    <section class="livraison-card livraison-suivi">
      <div>
        <h2>Suivi de commande</h2>
        <p>
          Après votre achat, vous pouvez consulter le statut de livraison dans votre espace client.
        </p>
      </div>

      <a href="<?= url('mes-commandes') ?>" class="btn btn-dark">Mes commandes</a>
    </section>

  </div>
</main>

<?php require_once ROOT . '/views/layouts/footer.php'; ?>
