<section class="checkout-success container">
  <div class="checkout-success-card checkout-success-card--enhanced">
    <div class="checkout-success-hero">
      <div class="checkout-success-icon" aria-hidden="true">
        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="32" cy="32" r="30" fill="rgba(255, 61, 46, 0.12)" stroke="rgba(255, 61, 46, 0.35)" stroke-width="2"/>
          <path d="M32 17.5C31.1716 17.5 30.5 18.1716 30.5 19V33.3787L24.4393 39.4393C23.8536 40.0251 23.8536 40.9749 24.4393 41.5607C25.0251 42.1464 25.9749 42.1464 26.5607 41.5607L33.0607 35.0607C33.342 34.7793 33.5 34.3978 33.5 34V19C33.5 18.1716 32.8284 17.5 32 17.5Z" fill="#ff5a2a"/>
          <circle cx="32" cy="46" r="2.5" fill="#ff5a2a"/>
        </svg>
      </div>

      <div class="checkout-success-hero-content">
        <span class="checkout-success-badge">Paiement en vérification</span>
        <h1>Commande reçue</h1>
        <p class="checkout-muted">Votre commande a bien été enregistrée. Votre paiement est actuellement en cours de vérification.</p>
      </div>
    </div>

    <?php if (!empty($commande)): ?>
      <div class="checkout-success-grid">
        <div class="checkout-success-detail-card">
          <span class="checkout-success-label">Numéro de commande</span>
          <strong>#<?= (int) $commande['id'] ?></strong>
          <small>Commande enregistrée avec succès.</small>
        </div>

        <div class="checkout-success-detail-card">
          <span class="checkout-success-label">Méthode de paiement</span>
          <strong><?= htmlspecialchars(getPaymentModeLabel($commande['mode_paiement'] ?? null)) ?></strong>
          <small>Canal choisi pour le règlement.</small>
        </div>

        <div class="checkout-success-detail-card">
          <span class="checkout-success-label">Numéro masqué</span>
          <strong><?= htmlspecialchars(maskPaymentPhone($commande['telephone_client'] ?? null)) ?></strong>
          <small>Numéro utilisé pour le paiement.</small>
        </div>

        <div class="checkout-success-detail-card">
          <span class="checkout-success-label">Référence</span>
          <strong><?= htmlspecialchars($commande['reference_paiement'] ?? 'Non définie') ?></strong>
          <small>Conservez cette référence si besoin.</small>
        </div>
      </div>

      <div class="checkout-success-status-row">
        <div class="checkout-success-status-box">
          <span class="checkout-success-label">Statut paiement</span>
          <strong><?= htmlspecialchars(getPaiementStatutLabel($commande['statut_paiement'] ?? null)) ?></strong>
        </div>
        <div class="checkout-success-status-box">
          <span class="checkout-success-label">Statut commande</span>
          <strong><?= htmlspecialchars(getCommandeStatutLabel($commande['statut'] ?? null)) ?></strong>
        </div>
      </div>
    <?php endif; ?>

    <div class="checkout-success-next-step">
      <h2>Prochaine étape</h2>
      <p>Votre commande sera confirmée après vérification du paiement. Vous pourrez suivre son évolution dans votre espace client.</p>
    </div>

    <div class="checkout-success-actions">
      <a href="<?= url('mes-commandes') ?>" class="btn btn-orange">Mes commandes</a>
      <a href="<?= url('produits') ?>" class="btn btn-dark">Retour à la boutique</a>
    </div>
  </div>
</section>
