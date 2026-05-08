<?php
// VIEW PANIER //
require_once ROOT . '/views/layouts/header.php'; ?>

<?php
$panier = $panier ?? [];
$panierError = $panierError ?? null;
$panierSuccess = $panierSuccess ?? null;

$total = 0;
foreach ($panier as $item) {
    $total += ((float)($item['prix'] ?? 0) * (int)($item['quantite'] ?? 0));
}
?>

<main class="cart-page">
    <div class="container">

        <div class="cart-breadcrumb">
            <a href="/index.php">Accueil</a>
            <span>›</span>
            <a href="/?url=produits">Boutique</a>
            <span>›</span>
            <span>Panier</span>
        </div>

        <section class="cart-header">
            <div>
                <h1>Mon panier</h1>
                <p>Vérifiez vos articles avant de continuer.</p>
            </div>

            <div class="cart-header-actions">
                <a href="/?url=produits" class="btn btn-dark">
                    Continuer mes achats
                </a>

                <?php if (!empty($panier)) : ?>
                    <a href="/?url=panier&action=vider"
                       class="btn btn-dark"
                       onclick="return confirm('Voulez-vous vraiment vider tout le panier ?');">
                        Retirer tout
                    </a>
                <?php endif; ?>
            </div>
        </section>

        <?php if (!empty($panierError)) : ?>
            <p class="cart-alert-error"><?= htmlspecialchars($panierError) ?></p>
        <?php endif; ?>

        <?php if (!empty($panierSuccess)) : ?>
            <p class="cart-alert-success"><?= htmlspecialchars($panierSuccess) ?></p>
        <?php endif; ?>

        <div class="cart-layout">

            <section class="cart-list-card">
                <?php if (!empty($panier)) : ?>
                    <div class="cart-list">
                        <?php foreach ($panier as $item) : ?>
                            <?php
                            $id = (int)($item['id'] ?? 0);
                            $nom = $item['nom'] ?? 'Produit';
                            $image = $item['image'] ?? 'default.jpg';
                            $categorie = $item['categorie'] ?? 'Pièce moto';
                            $prix = (float)($item['prix'] ?? 0);
                            $quantite = (int)($item['quantite'] ?? 1);
                            $stock = (int)($item['stock'] ?? 0);
                            $sousTotal = $prix * $quantite;
                            ?>

                            <article class="cart-item">
                                <div class="cart-item-image">
                                    <img
                                        src="/assets/img/produit/<?= htmlspecialchars($image) ?>"
                                        alt="<?= htmlspecialchars($nom) ?>"
                                    >
                                </div>

                                <div class="cart-item-info">
                                    <p class="cart-item-category"><?= htmlspecialchars($categorie) ?></p>
                                    <h3><?= htmlspecialchars($nom) ?></h3>

                                    <div class="cart-item-meta">
                                        <span class="cart-item-price">
                                            <?= number_format($prix, 0, ',', ' ') ?> Ar
                                        </span>
                                        <?php if ($stock > 0) : ?>
                                            <span class="cart-item-stock"><?= $stock ?> en stock</span>
                                        <?php else : ?>
                                            <span class="cart-item-stock out-stock">Rupture</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="cart-item-qty">
                                    <label for="qty-<?= $id ?>">Qté</label>

                                    <form
                                        id="qty-form-<?= $id ?>"
                                        action="?url=panier&action=quantite&id=<?= $id ?>"
                                        method="post"
                                        class="cart-qty-form"
                                    >
                                        <input
                                            id="qty-<?= $id ?>"
                                            name="quantite"
                                            type="number"
                                            min="1"
                                            max="<?= $stock ?>"
                                            value="<?= $quantite ?>"
                                        >
                                    </form>
                                </div>

                                <div class="cart-item-total">
                                    <span>Sous-total</span>
                                    <strong><?= number_format($sousTotal, 0, ',', ' ') ?> Ar</strong>
                                </div>

                                <div class="cart-item-actions">
                                    <a href="?url=produit&id=<?= $id ?>" class="btn btn-dark">
                                        Voir
                                    </a>

                                    <a href="?url=panier&action=retirer&id=<?= $id ?>"
                                       class="btn btn-dark cart-remove-btn"
                                       onclick="return confirm('Retirer cet article du panier ?');">
                                        Retirer
                                    </a>

                                    <button
                                        type="submit"
                                        form="qty-form-<?= $id ?>"
                                        class="btn btn-orange cart-update-btn"
                                    >
                                        Mettre à jour
                                    </button>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <div class="cart-empty">
                        <h2>Votre panier est vide</h2>
                        <p>Ajoutez des pièces moto pour commencer votre commande.</p>
                        <a href="?url=produits" class="btn btn-orange">
                            Aller à la boutique
                        </a>
                    </div>
                <?php endif; ?>
            </section>

            <aside class="cart-summary-card">
                <h2>Résumé</h2>

                <div class="cart-summary-line">
                    <span>Sous-total</span>
                    <span><?= number_format($total, 0, ',', ' ') ?> Ar</span>
                </div>

                <div class="cart-summary-line">
                    <span>Livraison</span>
                    <span>Calculée à l’étape suivante</span>
                </div>

                <div class="cart-summary-line total">
                    <span>Total estimé</span>
                    <span><?= number_format($total, 0, ',', ' ') ?> Ar</span>
                </div>

                <div class="cart-summary-actions">
                    <a href="<?= url('commande') ?>" class="btn btn-orange">Passer à la commande</a>
                    <a href="?url=services" class="btn btn-dark">Besoin d’installation ?</a>
                </div>

                <div class="cart-summary-note">
                    <p>💡 MotoFix peut aussi installer vos pièces en atelier sur rendez-vous.</p>
                </div>
            </aside>

        </div>
    </div>
</main>

<?php require_once ROOT . '/views/layouts/footer.php'; ?>
