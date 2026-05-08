<?php
// VIEW CHECKOUT //
if (!empty($checkoutSuccess)): ?>
    <div class="checkout-alert-success">
        <?= htmlspecialchars($checkoutSuccess) ?>
    </div>
<?php endif; ?>

<?php
$checkoutSuccess = $checkoutSuccess ?? null;
$errors = $errors ?? [];
$panier = $panier ?? ($_SESSION['panier'] ?? []);
$total = 0;

foreach ($panier as $item) {
    $total += (float) $item['prix'] * (int) $item['quantite'];
}
?>

<section class="checkout-page container">
  <div class="checkout-grid">
    <div class="checkout-form-card">
      <h1>Finaliser la commande</h1>
      <p class="checkout-muted">Remplissez vos informations et choisissez votre mode de paiement.</p>

      <?php if (!empty($errors['general'])): ?>
        <div class="checkout-alert-error">
          <?= htmlspecialchars($errors['general']) ?>
        </div>
      <?php endif; ?>

      <form action="<?= url('commande') ?>" method="post" class="checkout-form" id="checkoutPaymentForm">
        <div class="checkout-field">
          <label for="nom">Nom complet</label>
          <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
          <?php if (!empty($errors['nom'])): ?>
            <small class="checkout-error"><?= htmlspecialchars($errors['nom']) ?></small>
          <?php endif; ?>
        </div>

        <div class="checkout-field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
          <?php if (!empty($errors['email'])): ?>
            <small class="checkout-error"><?= htmlspecialchars($errors['email']) ?></small>
          <?php endif; ?>
        </div>

        <div class="checkout-field">
          <label for="telephone">Numéro de téléphone</label>
          <input type="text" id="telephone" name="telephone" placeholder="Ex : 034 00 000 00" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
          <?php if (!empty($errors['telephone'])): ?>
            <small class="checkout-error"><?= htmlspecialchars($errors['telephone']) ?></small>
          <?php endif; ?>
        </div>

        <div class="checkout-field">
          <label for="adresse">Adresse</label>
          <textarea id="adresse" name="adresse" rows="4"><?= htmlspecialchars($_POST['adresse'] ?? '') ?></textarea>
          <?php if (!empty($errors['adresse'])): ?>
            <small class="checkout-error"><?= htmlspecialchars($errors['adresse']) ?></small>
          <?php endif; ?>
        </div>

        <div class="checkout-field">
          <label for="type_livraison">Livraison</label>
          <select id="type_livraison" name="type_livraison">
            <option value="domicile" <?= (($_POST['type_livraison'] ?? 'domicile') === 'domicile') ? 'selected' : '' ?>>Livraison à domicile</option>
            <option value="atelier" <?= (($_POST['type_livraison'] ?? '') === 'atelier') ? 'selected' : '' ?>>Récupération atelier</option>
          </select>
          <a href="<?= url('livraison') ?>" class="checkout-help-link">Voir les options de livraison</a>

          <?php if (!empty($errors['type_livraison'])): ?>
            <small class="checkout-error"><?= htmlspecialchars($errors['type_livraison']) ?></small>
          <?php endif; ?>
        </div>

        <div class="checkout-field">
          <label>Mode de paiement</label>

          <div class="payment-methods payment-methods-logos">
            <label class="payment-method-card">
              <input type="radio" name="mode_paiement" value="mvola" <?= (($_POST['mode_paiement'] ?? '') === 'mvola') ? 'checked' : '' ?>>
              <span class="payment-method-content">
                <img src="/assets/img/payments/MVOLA.png" alt="MVola">
              </span>
            </label>

            <label class="payment-method-card">
              <input type="radio" name="mode_paiement" value="orange_money" <?= (($_POST['mode_paiement'] ?? '') === 'orange_money') ? 'checked' : '' ?>>
              <span class="payment-method-content">
                <img src="/assets/img/payments/ORANGE.png" alt="Orange Money">
              </span>
            </label>

            <label class="payment-method-card">
              <input type="radio" name="mode_paiement" value="airtel_money" <?= (($_POST['mode_paiement'] ?? '') === 'airtel_money') ? 'checked' : '' ?>>
              <span class="payment-method-content">
                <img src="/assets/img/payments/AIRTEL.png" alt="Airtel Money">
              </span>
            </label>
          </div>

          <?php if (!empty($errors['mode_paiement'])): ?>
            <small class="checkout-error"><?= htmlspecialchars($errors['mode_paiement']) ?></small>
          <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-orange">Payer et confirmer</button>

        <div class="payment-checking" id="paymentChecking">
          <div class="payment-checking-box">
            <div class="payment-checking-loader"></div>
            <strong>Vérification du paiement...</strong>
            <span>Veuillez patienter quelques secondes.</span>
          </div>
        </div>
      </form>
    </div>

    <aside class="checkout-summary-card">
      <h2>Résumé de la commande</h2>

      <div class="checkout-summary-list">
        <?php foreach ($panier as $item): ?>
          <div class="checkout-summary-item">
            <div>
              <strong><?= htmlspecialchars($item['nom']) ?></strong>
              <p>Quantité : <?= (int) $item['quantite'] ?></p>
            </div>
            <div>
              <?= number_format((float) $item['prix'] * (int) $item['quantite'], 0, ',', ' ') ?> Ar
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="checkout-total">
        <span>Total</span>
        <strong><?= number_format($total, 0, ',', ' ') ?> Ar</strong>
      </div>
    </aside>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('checkoutPaymentForm');
  const checking = document.getElementById('paymentChecking');

  if (!form || !checking) {
    return;
  }

  form.addEventListener('submit', function (event) {
    if (!form.checkValidity()) {
      return;
    }

    event.preventDefault();
    checking.classList.add('show');

    setTimeout(function () {
      form.submit();
    }, 1500);
  });
});
</script>
