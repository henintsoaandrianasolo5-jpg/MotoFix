<?php
// VIEW LISTE //
require_once ROOT . '/views/layouts/header.php'; ?>

<main class="services-page">
    <div class="container">

        <section class="services-hero">
            <div class="services-hero-content">
                <h1>Services MotoFix</h1>
                <p>
                    Entretien, diagnostic et réparations moto par des techniciens qualifiés.
                    Réservez rapidement votre intervention.
                </p>
            </div>

            <div class="services-hero-actions">
                <a href="/?url=reservation" class="btn btn-orange">Prendre rendez-vous</a>
                <a href="/?url=produits" class="btn btn-dark">Voir la boutique</a>
            </div>
        </section>

<section class="services-grid services-grid-visual services-grid-premium">

    <article class="service-visual-card service-premium-card">
        <div class="service-visual-image service-premium-image">
            <img src="/assets/img/services/entretien.jpg" alt="Entretien moto">

            <div class="service-image-overlay">
                <span class="service-visual-badge">Atelier</span>
                <div class="service-overlay-meta">
                    <span class="service-overlay-time"><i class="bi bi-clock"></i> 45 min</span>
                </div>
            </div>
        </div>

        <div class="service-visual-body">
            <h2>Entretien général</h2>
            <p>Entretien complet pour garder votre moto fiable et performante.</p>

            <ul class="service-visual-list">
                <li>Vidange moteur</li>
                <li>Remplacement filtres</li>
                <li>Contrôle sécurité</li>
            </ul>

            <div class="service-visual-footer">
                <div class="service-price-wrap">
                    <span class="service-price-label">À partir de</span>
                    <span class="service-price">35Ar</span>
                </div>
                <a href="/?url=reservation" class="btn btn-orange service-visual-btn">
                    Prendre RDV
                </a>
            </div>
        </div>
    </article>

    <article class="service-visual-card service-premium-card">
        <div class="service-visual-image service-premium-image">
            <img src="/assets/img/services/montage-pneu.jpg" alt="Pneus moto">

            <div class="service-image-overlay">
                <span class="service-visual-badge">Populaire</span>
                <div class="service-overlay-meta">
                    <span class="service-overlay-time"><i class="bi bi-clock"></i> 30 min</span>
                </div>
            </div>
        </div>

        <div class="service-visual-body">
            <h2>Pneus & roues</h2>
            <p>Montage et contrôle des pneus pour une conduite stable et sécurisée.</p>

            <ul class="service-visual-list">
                <li>Montage pneu</li>
                <li>Équilibrage roue</li>
                <li>Contrôle pression</li>
            </ul>

            <div class="service-visual-footer">
                <div class="service-price-wrap">
                    <span class="service-price-label">À partir de</span>
                    <span class="service-price">25Ar</span>
                </div>
                <a href="?url=reservation" class="btn btn-orange service-visual-btn">
                    Prendre RDV
                </a>
            </div>
        </div>
    </article>

    <article class="service-visual-card service-premium-card">
        <div class="service-visual-image service-premium-image">
            <img src="/assets/img/services/entretien-frein.jpg" alt="Freinage moto">

            <div class="service-image-overlay">
                <span class="service-visual-badge">Sécurité</span>
                <div class="service-overlay-meta">
                    <span class="service-overlay-time"><i class="bi bi-clock"></i> 1h</span>
                </div>
            </div>
        </div>

        <div class="service-visual-body">
            <h2>Freinage</h2>
            <p>Contrôle et remplacement des éléments de freinage pour votre sécurité.</p>

            <ul class="service-visual-list">
                <li>Plaquettes</li>
                <li>Disques</li>
                <li>Liquide de frein</li>
            </ul>

            <div class="service-visual-footer">
                <div class="service-price-wrap">
                    <span class="service-price-label">À partir de</span>
                    <span class="service-price">40Ar</span>
                </div>
                <a href="?url=reservation" class="btn btn-orange service-visual-btn">
                    Prendre RDV
                </a>
            </div>
        </div>
    </article>

    <article class="service-visual-card service-premium-card">
        <div class="service-visual-image service-premium-image">
            <img src="/assets/img/services/diagnostic.jpg" alt="Batterie moto">

            <div class="service-image-overlay">
                <span class="service-visual-badge">Rapide</span>
                <div class="service-overlay-meta">
                    <span class="service-overlay-time"><i class="bi bi-clock"></i> 20 min</span>
                </div>
            </div>
        </div>

        <div class="service-visual-body">
            <h2>Batterie & électricité</h2>
            <p>Diagnostic électrique et batterie pour éviter les pannes de démarrage.</p>

            <ul class="service-visual-list">
                <li>Test batterie</li>
                <li>Remplacement batterie</li>
                <li>Diagnostic charge</li>
            </ul>

            <div class="service-visual-footer">
                <div class="service-price-wrap">
                    <span class="service-price-label">À partir de</span>
                    <span class="service-price">20Ar</span>
                </div>
                <a href="?url=reservation" class="btn btn-orange service-visual-btn">
                    Prendre RDV
                </a>
            </div>
        </div>
    </article>

    <article class="service-visual-card service-premium-card">
        <div class="service-visual-image service-premium-image">
            <img src="/assets/img/services/repa-moteur.jpg" alt="Diagnostic moteur">

            <div class="service-image-overlay">
                <span class="service-visual-badge">Diagnostic</span>
                <div class="service-overlay-meta">
                    <span class="service-overlay-time"><i class="bi bi-clock"></i> 30 min</span>
                </div>
            </div>
        </div>

        <div class="service-visual-body">
            <h2>Diagnostic moteur</h2>
            <p>Analyse des symptômes moteur avec proposition de solution adaptée.</p>

            <ul class="service-visual-list">
                <li>Diagnostic de panne</li>
                <li>Contrôle injection</li>
                <li>Compte rendu atelier</li>
            </ul>

            <div class="service-visual-footer">
                <div class="service-price-wrap">
                    <span class="service-price-label">À partir de</span>
                    <span class="service-price">30Ar</span>
                </div>
                <a href="/index.php?url=reservation" class="btn btn-orange service-visual-btn">
                    Prendre RDV
                </a>
            </div>
        </div>
    </article>

    <article class="service-visual-card service-premium-card">
        <div class="service-visual-image service-premium-image">
            <img src="/assets/img/services/mecanique-motos.jpg" alt="Réparation sur mesure">

            <div class="service-image-overlay">
                <span class="service-visual-badge">Sur devis</span>
                <div class="service-overlay-meta">
                    <span class="service-overlay-time"><i class="bi bi-tools"></i> Variable</span>
                </div>
            </div>
        </div>

        <div class="service-visual-body">
            <h2>Réparation sur mesure</h2>
            <p>Intervention personnalisée selon la panne, avec devis avant travaux.</p>

            <ul class="service-visual-list">
                <li>Devis atelier</li>
                <li>Main d’œuvre</li>
                <li>Suivi réparation</li>
            </ul>

            <div class="service-visual-footer">
                <div class="service-price-wrap">
                    <span class="service-price-label">Tarif</span>
                    <span class="service-price">Sur devis</span>
                </div>
                <a href="/?url=reservation" class="btn btn-orange service-visual-btn">
                    Prendre RDV
                </a>
            </div>
        </div>
    </article>

</section>

        <section class="services-cta">
            <div class="services-cta-content">
                <h2>Besoin d’un rendez-vous rapide ?</h2>
                <p>
                    Indiquez votre moto et le type d’intervention souhaité.
                    Nous vous recontactons pour confirmer la disponibilité.
                </p>
            </div>

            <a href="?url=reservation" class="btn btn-orange">
                Prendre rendez-vous
            </a>
        </section>

    </div>
</main>

<?php require_once ROOT . '/views/layouts/footer.php'; ?>
