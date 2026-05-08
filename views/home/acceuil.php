<?php
// VIEW ACCEUIL //
require_once ROOT . '/views/layouts/header.php'; ?>


<main class="home-screen">
    <div class="container home-shell">

        <?php // HERO // ?>
        <section class="hero-panel">
            <div class="hero-left">
                <h1 class="hero-title">RÉPAREZ. ÉQUIPEZ. ROULEZ.</h1>
                <p class="hero-subtitle">
                    Pièces détachées et réparation moto au meilleur prix
                </p>

                <div class="hero-buttons">
                    <a href="/?url=produits" class="btn btn-orange">
                        BOUTIQUE
                    </a>
                    <a href="/?url=reservation" class="btn btn-dark">
                        PRENDRE RDV
                    </a>
                </div>
            </div>

            <div class="hero-right">

                <img src="/assets/img/hero/Backgrounds.jpg" alt="Moto sportive en garage">
            </div>
        </section>

        <?php // PIECES MOTO // ?>
        <section class="parts-panel">
            <div class="section-top">
                <h2>PIÈCES MOTO</h2>
                <p>Achetez des pièces compatibles avec votre modèle</p>
            </div>

            <div class="parts-grid">
                <article class="part-card">
                    <div class="part-text">
                        <h3>Moteur</h3>
                        <small>Pièces moteur & entretien</small>
                        <a href="/?url=produits" class="mini-btn">VOIR</a>
                    </div>
                    <div class="part-img">
                        <img src="/assets/img/produit/Moteur.jpg" alt="Pièces moteur">
                    </div>
                </article>

                <article class="part-card">
                    <div class="part-text">
                        <h3>Freinage</h3>
                        <small>Disques, plaquettes, kits</small>
                        <a href="/?url=produits" class="mini-btn">VOIR</a>
                    </div>
                    <div class="part-img">
                        <img src="/assets/img/produit/disk.jpg" alt="Freinage moto">
                    </div>
                </article>

                <article class="part-card">
                    <div class="part-text">
                        <h3>Pneus</h3>
                        <small>Pneus route et sport</small>
                        <a href="/?url=produits" class="mini-btn">VOIR</a>
                    </div>
                    <div class="part-img">
                        <img src="/assets/img/produit/pneu.jpg" alt="Pneus moto">
                    </div>
                </article>

                <article class="part-card">
                    <div class="part-text">
                        <h3>Batterie</h3>
                        <small>Batteries et accessoires</small>
                        <a href="/?url=produits" class="mini-btn">VOIR</a>
                    </div>
                    <div class="part-img">
                        <img src="/assets/img/produit/Batterie.jpg" alt="Batterie moto">
                    </div>
                </article>

                <article class="part-card">
                    <div class="part-text">
                        <h3>Accessoires</h3>
                        <small>Équipement pilote & moto</small>
                        <a href="/?url=produits" class="mini-btn">VOIR</a>
                    </div>
                    <div class="part-img">
                        <img src="/assets/img/produit/Accessoires.avif" alt="Accessoires moto">
                    </div>
                </article>
            </div>
        </section>

<?php // SERVICES EN VEDETTE // ?>
<section class="home-featured-services">
    <div class="section-top">
        <h2>Services en vedette</h2>
        <p>Des prestations atelier rapides et fiables pour garder votre moto au top.</p>
    </div>

    <div class="featured-services-grid">
        <article class="featured-service-card">
            <div class="featured-service-icon">
                <i class="bi bi-tools"></i>
            </div>
            <div class="featured-service-body">
                <h3>Révision / Diagnostic</h3>
                <p>Contrôle général, vérifications moteur, sécurité et diagnostic rapide.</p>
                <ul>
                    <li>Inspection multi-points</li>
                    <li>Diagnostic de base</li>
                    <li>Conseils entretien</li>
                </ul>
            </div>
            <div class="featured-service-footer">
                <a href="/?url=services" class="btn btn-dark">Voir service</a>
                <a href="/?url=reservation" class="btn btn-orange">Réserver</a>
            </div>
        </article>

        <article class="featured-service-card">
            <div class="featured-service-icon">
                <i class="bi bi-shield-check"></i>
            </div>
            <div class="featured-service-body">
                <h3>Freinage & sécurité</h3>
                <p>Contrôle et remplacement plaquettes, disques et éléments de sécurité.</p>
                <ul>
                    <li>Plaquettes / disques</li>
                    <li>Contrôle usure</li>
                    <li>Essai sécurité</li>
                </ul>
            </div>
            <div class="featured-service-footer">
                <a href="/?url=services" class="btn btn-dark">Voir service</a>
                <a href="/?url=reservation" class="btn btn-orange">Réserver</a>
            </div>
        </article>

        <article class="featured-service-card">
            <div class="featured-service-icon">
                <i class="bi bi-lightning-charge"></i>
            </div>
            <div class="featured-service-body">
                <h3>Batterie & électricité</h3>
                <p>Tests batterie, recharge, remplacement et vérification du système électrique.</p>
                <ul>
                    <li>Test batterie</li>
                    <li>Charge / remplacement</li>
                    <li>Contrôle tension</li>
                </ul>
            </div>
            <div class="featured-service-footer">
                <a href="/?url=services" class="btn btn-dark">Voir service</a>
                <a href="/?url=reservation" class="btn btn-orange">Réserver</a>
            </div>
        </article>
    </div>
</section>

<?php // POURQUOI CHOISIR MOTOFIX // ?>
<section class="why-motofix-section">
    <div class="section-top">
        <h2>Pourquoi choisir MotoFix</h2>
        <p>Un service fiable, rapide et pensé pour votre moto.</p>
    </div>

    <div class="why-motofix-grid">
        <article class="why-card">
            <div class="why-card-icon">
                <i class="bi bi-tools"></i>
            </div>
            <h3>Techniciens qualifiés</h3>
            <p>Des interventions réalisées avec méthode et précision pour garantir la sécurité et la performance.</p>
        </article>

        <article class="why-card">
            <div class="why-card-icon">
                <i class="bi bi-shield-check"></i>
            </div>
            <h3>Pièces de qualité</h3>
            <p>Nous sélectionnons des composants fiables et adaptés à votre usage route, sport ou quotidien.</p>
        </article>

        <article class="why-card">
            <div class="why-card-icon">
                <i class="bi bi-lightning-charge"></i>
            </div>
            <h3>Intervention rapide</h3>
            <p>Diagnostic clair, prise en charge efficace et délais optimisés selon la disponibilité des pièces.</p>
        </article>

        <article class="why-card">
            <div class="why-card-icon">
                <i class="bi bi-headset"></i>
            </div>
            <h3>Support & suivi client</h3>
            <p>Un accompagnement avant et après service pour répondre à vos questions et besoins.</p>
        </article>
    </div>
</section>

        <?php $avisValides = $avisValides ?? []; ?>
<?php // AVIS CLIENTS // ?>
<section class="home-reviews home-reviews-dynamic">
    <div class="section-top home-reviews-header">
        <div>
            <h2>AVIS CLIENTS</h2>
            <p>Avis clients MotoFix</p>
        </div>

        <div class="home-reviews-actions" data-review-controls>
            <a href="<?= url('avis') ?>" class="btn btn-orange home-review-add">Laisser un avis</a>
            <button type="button" class="review-nav-btn" data-review-prev aria-label="Avis précédent">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button type="button" class="review-nav-btn" data-review-next aria-label="Avis suivant">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>

    <?php if (empty($avisValides)): ?>
        <div class="home-reviews-empty">
            <div class="home-review-stars">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
            </div>
            <h3>Aucun avis pour le moment.</h3>

            <a href="<?= url('avis') ?>" class="btn btn-orange">Laisser un avis</a>
        </div>
    <?php else: ?>
        <div class="home-reviews-carousel" data-review-slider>
            <div class="home-reviews-viewport" data-review-viewport>
                <div class="home-reviews-track">
                    <?php foreach ($avisValides as $avis): ?>
                        <article class="home-review-card">
                            <div class="home-review-top">
                                <div class="home-review-avatar home-review-initial">
                                    <?= strtoupper(substr(trim($avis['prenom'] ?? 'C'), 0, 1)) ?>
                                </div>

                                <div class="home-review-head">
                                    <div class="home-review-stars">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <?php if ($i <= (int) ($avis['note'] ?? 5)): ?>
                                                <i class="bi bi-star-fill"></i>
                                            <?php else: ?>
                                                <i class="bi bi-star"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </div>
                                    <h3><?= htmlspecialchars(trim(($avis['prenom'] ?? '') . ' ' . ($avis['nom'] ?? ''))) ?></h3>
                                    <small>Client MotoFix</small>
                                </div>
                            </div>

                            <p>
                                <?= nl2br(htmlspecialchars($avis['message'] ?? '')) ?>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="home-reviews-dots" data-review-dots></div>
    <?php endif; ?>
</section>

<script>
(function () {
    const slider = document.querySelector("[data-review-slider]");
    if (!slider) {
        return;
    }

    const track = slider.querySelector(".home-reviews-track");
    const prevBtn = document.querySelector("[data-review-prev]");
    const nextBtn = document.querySelector("[data-review-next]");
    const dotsWrap = document.querySelector("[data-review-dots]");

    if (!track || !dotsWrap) {
        return;
    }

    let pageCount = 1;

    function getStep() {
        return track.clientWidth;
    }

    function getCurrentPage() {
        const step = getStep();

        if (step <= 0) {
            return 0;
        }

        return Math.round(track.scrollLeft / step);
    }

    function buildDots() {
        const step = getStep();

        if (step <= 0) {
            return;
        }

        pageCount = Math.max(1, Math.ceil(track.scrollWidth / step));
        dotsWrap.innerHTML = "";

        for (let i = 0; i < pageCount; i++) {
            const dot = document.createElement("button");

            dot.type = "button";
            dot.className = "review-dot";
            dot.setAttribute("aria-label", "Aller à la page " + (i + 1));

            dot.addEventListener("click", function () {
                track.scrollTo({
                    left: i * step,
                    behavior: "smooth"
                });
            });

            dotsWrap.appendChild(dot);
        }

        updateDots();
    }

    function updateDots() {
        const currentPage = getCurrentPage();
        const dots = dotsWrap.querySelectorAll(".review-dot");

        dots.forEach(function (dot, index) {
            if (index === currentPage) {
                dot.classList.add("is-active");
            } else {
                dot.classList.remove("is-active");
            }
        });

        if (prevBtn) {
            prevBtn.disabled = currentPage <= 0;
        }

        if (nextBtn) {
            nextBtn.disabled = currentPage >= pageCount - 1;
        }
    }

    function goToPage(direction) {
        const step = getStep();
        const currentPage = getCurrentPage();
        const nextPage = Math.max(0, Math.min(pageCount - 1, currentPage + direction));

        track.scrollTo({
            left: nextPage * step,
            behavior: "smooth"
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener("click", function () {
            goToPage(-1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener("click", function () {
            goToPage(1);
        });
    }

    track.addEventListener("scroll", updateDots, { passive: true });
    window.addEventListener("resize", buildDots);

    buildDots();
})();
</script>


<?php // APPEL A L'ACTION FINAL // ?>
<section class="home-cta-panel">
    <div class="home-cta-content">
        <p class="home-cta-label"></p>
        <h2>Besoin d’une réparation ou d’une pièce moto ?</h2>
        <p>
            Prenez rendez-vous avec notre atelier pour une réparation, un diagnostic ou un suivi de votre moto.
        </p>
    </div>

    <div class="home-cta-actions">
        <a href="/?url=reservation" class="btn btn-orange">Prendre rendez-vous</a>
    </div>
</section>

    </div>
</main>

<?php require_once ROOT . '/views/layouts/footer.php'; ?>
