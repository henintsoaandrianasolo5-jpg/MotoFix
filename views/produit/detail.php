<?php
// VIEW DETAIL //
require_once ROOT . '/views/layouts/header.php'; ?>

<main class="product-detail-page">
    <div class="container">

        <div class="detail-breadcrumb">
            <a href="/index.php">Accueil</a>
            <span>›</span>
            <a href="/?url=produits">Boutique</a>
            <span>›</span>
            <span><?= htmlspecialchars($produit['nom']) ?></span>
        </div>

        <section class="product-detail-card">
            <div class="product-detail-media">
                <div class="product-detail-image">
                    <img
                        src="/assets/img/produit/<?= htmlspecialchars($produit['image']) ?>"
                        alt="<?= htmlspecialchars($produit['nom']) ?>"
                    >
                    <span class="detail-badge"><?= htmlspecialchars($produit['categorie']) ?></span>
                </div>
            </div>

            <div class="product-detail-content">
                <p class="detail-category"><?= htmlspecialchars($produit['categorie']) ?></p>
                <h1><?= htmlspecialchars($produit['nom']) ?></h1>

                <div class="detail-meta-row">
                    <span class="detail-price">
                        <?= number_format((float)$produit['prix'], 0, ',', ' ') ?> Ar
                    </span>

                    <?php if ((int)($produit['stock'] ?? 0) > 0) : ?>
                        <span class="detail-stock in-stock"><?= (int)$produit['stock'] ?> en stock</span>
                    <?php else : ?>
                        <span class="detail-stock">Rupture de stock</span>
                    <?php endif; ?>
                </div>

                <p class="detail-description">
                    <?= htmlspecialchars($produit['description']) ?>
                </p>

                <div class="detail-infos">
                    <div class="detail-info-item">
                        <span class="label">Marque</span>
                        <span class="value"><?= htmlspecialchars($produit['marque']) ?></span>
                    </div>
                    <div class="detail-info-item">
                        <span class="label">Référence</span>
                        <span class="value"><?= htmlspecialchars($produit['reference'] ?? '' ) ?></span>
                    </div>
                    <div class="detail-info-item">
                        <span class="label">Livraison</span>
                        <span class="value">24h - 72h</span>
                    </div>
                    <div class="detail-info-item">
                        <span class="label">Garantie</span>
                        <span class="value">Selon fabricant</span>
                    </div>
                </div>

                <form class="detail-actions" action="/index.php" method="get">
                    <input type="hidden" name="url" value="panier">
                    <input type="hidden" name="action" value="ajouter">
                    <input type="hidden" name="id" value="<?= (int)$produit['id'] ?>">
                    <input type="hidden" name="redirect" value="detail">

                    <div class="qty-box">
                        <label for="qty">Quantité</label>
                        <input type="number" id="qty" name="quantite" min="1" max="<?= (int)($produit['stock'] ?? 0) ?>" value="1">
                    </div>

                    <?php if ((int)($produit['stock'] ?? 0) > 0) : ?>
                        <button type="submit" class="btn btn-orange">Ajouter au panier</button>
                    <?php else : ?>
                        <span class="btn btn-dark product-disabled">Indisponible</span>
                    <?php endif; ?>
                    <a href="/?url=produits" class="btn btn-dark">Retour boutique</a>
                </form>

                <?php if (!empty($_SESSION['panier_success'])) : ?>
                    <p class="detail-cart-success"><?= htmlspecialchars($_SESSION['panier_success']) ?></p>
                    <?php unset($_SESSION['panier_success']); ?>
                <?php endif; ?>

                <?php if (!empty($_SESSION['panier_error'])) : ?>
                    <p class="detail-cart-error"><?= htmlspecialchars($_SESSION['panier_error']) ?></p>
                    <?php unset($_SESSION['panier_error']); ?>
                <?php endif; ?>
            </div>
        </section>

        <section class="detail-extra">
            <div class="detail-extra-card">
                <h2>Description</h2>
                <p>
                    Cette pièce est sélectionnée pour offrir un excellent compromis entre performance, durabilité
                    et compatibilité. Elle convient particulièrement aux motos sportives et aux utilisateurs
                    recherchant une conduite plus précise et sécurisée.
                </p>
            </div>

            <div class="detail-extra-card">
                <h2>Conseil MotoFix</h2>
                <p>
                    Pour une performance optimale, nous recommandons une vérification de montage et de compatibilité
                    avant installation. Notre service atelier peut vous accompagner pour la pose.
                </p>
                <a href="/?url=services" class="mini-btn">Prendre rendez-vous</a>
            </div>
        </section>

    </div>
</main>

<?php require_once ROOT . '/views/layouts/footer.php'; ?>
