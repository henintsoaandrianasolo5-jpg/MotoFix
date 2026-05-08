<?php
// VIEW LISTE //
require_once ROOT . '/views/layouts/header.php'; ?>

<main class="shop-page">
    <div class="container">

        <section class="shop-hero">
            <div class="shop-hero-content">
                <h1>Boutique MotoFix</h1>
                <p>Pièces moto, accessoires et composants sélectionnés pour performance et fiabilité.</p>
            </div>

            <div class="shop-hero-actions">
                <a href="/?url=services" class="btn btn-dark">Réparation / Services</a>
                <a href="/?url=panier" class="btn btn-orange">Voir panier</a>
            </div>
        </section>

        <?php if (!empty($_SESSION['panier_error'])) : ?>
            <p class="shop-stock-message error"><?= htmlspecialchars($_SESSION['panier_error']) ?></p>
            <?php unset($_SESSION['panier_error']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['panier_success'])) : ?>
            <p class="shop-stock-message success"><?= htmlspecialchars($_SESSION['panier_success']) ?></p>
            <?php unset($_SESSION['panier_success']); ?>
        <?php endif; ?>

        <form action="/index.php" method="get" class="shop-filters">
            <input type="hidden" name="url" value="produits">

            <div class="shop-filter-group">
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="">Toutes</option>
                    <?php foreach (($categories ?? []) as $cat): ?>
                        <option value="<?= htmlspecialchars($cat) ?>" <?= (($_GET['categorie'] ?? '') === $cat) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="shop-filter-group">
                <label for="marque">Marque</label>
                <select id="marque" name="marque">
                    <option value="">Toutes</option>
                    <?php foreach (($marques ?? []) as $m): ?>
                        <option value="<?= htmlspecialchars($m) ?>" <?= (($_GET['marque'] ?? '') === $m) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="shop-filter-group">
                <label for="recherche">Recherche</label>
                <input
                    type="text"
                    id="recherche"
                    name="recherche"
                    placeholder="Ex: disque, batterie, pneu..."
                    value="<?= htmlspecialchars($_GET['recherche'] ?? '') ?>"
                >
            </div>

            <button type="submit" class="shop-filter-btn">Filtrer</button>
        </form>

        <?php if (!empty($categories)): ?>
            <div class="shop-category-links">
                <a href="/?url=produits" class="<?= empty($_GET['categorie']) ? 'active' : '' ?>">Toutes</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="/?url=produits&categorie=<?= urlencode($cat) ?>" class="<?= (($_GET['categorie'] ?? '') === $cat) ? 'active' : '' ?>">
                        <?= htmlspecialchars($cat) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <section class="shop-grid">

            <?php if (!empty($produitsFiltres)) : ?>
                <?php foreach ($produitsFiltres as $produit) : ?>
                    <article class="product-card">
                        <div class="product-card-image">
                            <img
                                src="/assets/img/produit/<?= htmlspecialchars($produit['image']) ?>"
                                alt="<?= htmlspecialchars($produit['nom']) ?>"
                            >
                            <span class="product-badge">MotoFix</span>
                        </div>

                        <div class="product-card-body">
                            <h3><?= htmlspecialchars($produit['nom']) ?></h3>

                            <p class="product-category">
                                <?= htmlspecialchars($produit['categorie'] ?? 'Pièce moto') ?>
                                <?php if (!empty($produit['marque'])) : ?>
                                    • <?= htmlspecialchars($produit['marque']) ?>
                                <?php endif; ?>
                            </p>

                            <div class="product-meta">
                                <span class="product-price">
                                    <?= number_format((float)$produit['prix'], 0, ',', ' ') ?> Ar
                                </span>

                                <?php if ((int)($produit['stock'] ?? 0) > 0) : ?>
                                    <span class="product-stock in-stock"><?= (int)$produit['stock'] ?> en stock</span>
                                <?php else : ?>
                                    <span class="product-stock out-stock">Rupture</span>
                                <?php endif; ?>
                            </div>

                            <div class="product-actions">
                                <a href="?url=produit&id=<?= (int)$produit['id'] ?>" class="btn btn-dark">
                                    Voir détail
                                </a>

                                <?php if ((int)($produit['stock'] ?? 0) > 0) : ?>
                                    <a href="/?url=panier&action=add&id=<?= (int)$produit['id'] ?>&redirect=produits" class="btn btn-orange">
                                        Ajouter
                                    </a>
                                <?php else : ?>
                                    <span class="btn btn-dark product-disabled">Indisponible</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>

            <?php else : ?>
                <div class="product-card" style="grid-column: 1 / -1;">
                    <div class="product-card-body">
                        <h3>Aucun produit trouvé</h3>
                        <p class="product-category">
                            Essayez une autre catégorie, marque ou mot-clé.
                        </p>
                        <div class="product-actions">
                            <a href="/?url=produits" class="btn btn-dark">
                                Réinitialiser les filtres
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </section>
    </div>
</main>

<?php require_once ROOT . '/views/layouts/footer.php'; ?>
