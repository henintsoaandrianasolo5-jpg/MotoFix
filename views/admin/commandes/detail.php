<?php
// VIEW ADMIN DETAIL //
$commande = $commande ?? null;
$items = $items ?? [];
$flashSuccess = $flashSuccess ?? null;
?>

<section class="admin-content">
  <div class="admin-head">
    <div>
      <h1>Détail commande</h1>
      <p class="admin-muted">Commande #<?= (int) ($commande['id'] ?? 0) ?></p>
    </div>

    <div class="admin-head-actions">
      <a class="btn btn-dark admin-btn-text" href="<?= url('admin/commandes') ?>"><i class="bi bi-arrow-left"></i><span>Retour</span></a>
    </div>
  </div>

  <?php if (!empty($flashSuccess)): ?>
    <div class="admin-flash admin-flash-success" style="margin-bottom: 1rem;">
      <?= htmlspecialchars($flashSuccess) ?>
    </div>
  <?php endif; ?>

  <section class="admin-card" style="margin-bottom: 1.5rem;">
    <div class="admin-card-head">
      <h2>Informations client</h2>
      <span class="admin-pill"><?= htmlspecialchars(getCommandeStatutLabel($commande['statut'] ?? null)) ?></span>
    </div>

    <div class="order-detail-grid">
      <p><strong>Nom :</strong> <?= htmlspecialchars($commande['nom_client'] ?? '') ?></p>
      <p><strong>Email :</strong> <?= htmlspecialchars($commande['email_client'] ?? '') ?></p>
      <p><strong>Téléphone :</strong> <?= htmlspecialchars($commande['telephone_client'] ?? '') ?></p>
      <p><strong>Adresse :</strong> <?= nl2br(htmlspecialchars($commande['adresse_client'] ?? '')) ?></p>
      <p><strong>Mode de paiement :</strong> <?= htmlspecialchars(getPaymentModeLabel($commande['mode_paiement'] ?? null)) ?></p>
      <p><strong>Numéro paiement :</strong> <?= htmlspecialchars(maskPaymentPhone($commande['telephone_client'] ?? null)) ?></p>
      <p><strong>Statut paiement :</strong> <?= htmlspecialchars(getPaiementStatutLabel($commande['statut_paiement'] ?? null)) ?></p>
      <p><strong>Référence paiement :</strong> <?= htmlspecialchars($commande['reference_paiement'] ?? '') ?></p>
      <p><strong>Type livraison :</strong> <?= htmlspecialchars(getLivraisonTypeLabel($commande['type_livraison'] ?? null)) ?></p>
      <p><strong>Statut livraison :</strong> <?= htmlspecialchars(getLivraisonStatutLabel($commande['statut_livraison'] ?? null)) ?></p>
      <p><strong>Total :</strong> <?= number_format((float) ($commande['total'] ?? 0), 0, ',', ' ') ?> Ar</p>
    </div>
  </section>

  <section class="admin-card" style="margin-bottom: 1.5rem;">
    <div class="admin-card-head">
      <h2>Produits</h2>
    </div>

    <?php if (empty($items)): ?>
      <p class="admin-muted">Aucun article.</p>
    <?php else: ?>
      <div class="admin-table-wrap">
        <div class="admin-table admin-table-order-items">
          <div class="admin-table-row head">
            <span>Produit</span>
            <span>Prix unitaire</span>
            <span>Quantité</span>
            <span>Sous-total</span>
          </div>

          <?php foreach ($items as $item): ?>
            <div class="admin-table-row">
              <span data-label="Produit"><?= htmlspecialchars($item['nom_produit']) ?></span>
              <span data-label="Prix unitaire"><?= number_format((float) $item['prix_unitaire'], 0, ',', ' ') ?> Ar</span>
              <span data-label="Quantité"><?= (int) $item['quantite'] ?></span>
              <span data-label="Sous-total"><?= number_format((float) $item['sous_total'], 0, ',', ' ') ?> Ar</span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </section>

  <section class="admin-card">
    <div class="admin-card-head">
      <h2>Changer le statut</h2>
    </div>

    <form action="<?= url('admin/commandes/update-statut') ?>" method="post" class="gestion-form">
      <input type="hidden" name="id" value="<?= (int) ($commande['id'] ?? 0) ?>">

      <div class="admin-form-grid">
        <div class="admin-field">
          <label for="statut">Statut commande</label>
          <select name="statut" id="statut">
            <option value="en_attente" <?= (($commande['statut'] ?? '') === 'en_attente') ? 'selected' : '' ?>>En attente</option>
            <option value="confirmee" <?= (($commande['statut'] ?? '') === 'confirmee') ? 'selected' : '' ?>>Confirmée</option>
            <option value="expediee" <?= (($commande['statut'] ?? '') === 'expediee') ? 'selected' : '' ?>>Expédiée</option>
            <option value="livree" <?= (($commande['statut'] ?? '') === 'livree') ? 'selected' : '' ?>>Livrée</option>
            <option value="annulee" <?= (($commande['statut'] ?? '') === 'annulee') ? 'selected' : '' ?>>Annulée</option>
          </select>
        </div>

        <div class="admin-field">
          <label for="statut_paiement">Statut paiement</label>
          <select name="statut_paiement" id="statut_paiement">
            <option value="en_attente" <?= (($commande['statut_paiement'] ?? '') === 'en_attente') ? 'selected' : '' ?>>En attente</option>
            <option value="paye" <?= (($commande['statut_paiement'] ?? '') === 'paye') ? 'selected' : '' ?>>Payé</option>
            <option value="echoue" <?= (($commande['statut_paiement'] ?? '') === 'echoue') ? 'selected' : '' ?>>Échoué</option>
            <option value="rembourse" <?= (($commande['statut_paiement'] ?? '') === 'rembourse') ? 'selected' : '' ?>>Remboursé</option>
          </select>
        </div>

        <div class="admin-field">
          <label for="type_livraison">Type livraison</label>
          <select name="type_livraison" id="type_livraison">
            <option value="domicile" <?= (($commande['type_livraison'] ?? '') === 'domicile') ? 'selected' : '' ?>>Livraison à domicile</option>
            <option value="atelier" <?= (($commande['type_livraison'] ?? '') === 'atelier') ? 'selected' : '' ?>>Récupération atelier</option>
          </select>
        </div>

        <div class="admin-field">
          <label for="statut_livraison">Statut livraison</label>
          <select name="statut_livraison" id="statut_livraison">
            <option value="en_preparation" <?= (($commande['statut_livraison'] ?? '') === 'en_preparation') ? 'selected' : '' ?>>En préparation</option>
            <option value="expediee" <?= (($commande['statut_livraison'] ?? '') === 'expediee') ? 'selected' : '' ?>>Expédiée</option>
            <option value="en_livraison" <?= (($commande['statut_livraison'] ?? '') === 'en_livraison') ? 'selected' : '' ?>>En livraison</option>
            <option value="livree" <?= (($commande['statut_livraison'] ?? '') === 'livree') ? 'selected' : '' ?>>Livrée</option>
            <option value="annulee" <?= (($commande['statut_livraison'] ?? '') === 'annulee') ? 'selected' : '' ?>>Annulée</option>
          </select>
        </div>
      </div>

      <div class="admin-form-actions">
        <button type="submit" class="btn btn-success admin-update-btn"><i class="bi bi-check2-circle"></i><span>Mettre à jour</span></button>
      </div>
    </form>
  </section>
</section>
