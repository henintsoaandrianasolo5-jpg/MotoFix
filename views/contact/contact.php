<?php
// VIEW CONTACT //
require_once ROOT . '/views/layouts/header.php'; ?>

<main class="contact-page">
    <div class="container">

        <section class="contact-hero">
            <div class="contact-hero-left">
                <p class="contact-label">MotoFix</p>
                <h1>Contact & support</h1>
                <p class="contact-subtitle">
                    Une question sur une pièce, une réservation atelier ou une commande ?
                    Contactez-nous et nous vous répondrons rapidement.
                </p>
            </div>

            <div class="contact-hero-actions">
                <a href="/?url=services" class="btn btn-orange">Voir les services</a>
                <a href="/?url=produits" class="btn btn-dark">Voir la boutique</a>
            </div>
        </section>

        <div class="contact-layout">

            <section class="contact-main">
                <div class="contact-card">
                    <div class="contact-card-head">
                        <h2>Envoyer un message</h2>
                    </div>

                    <form class="contact-form" action="#" method="post">
                        <div class="contact-form-grid">
                            <div class="contact-field">
                                <label for="nom">Nom</label>
                                <input type="text" id="nom" name="nom" placeholder="Votre nom">
                            </div>

                            <div class="contact-field">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" placeholder="email@example.com">
                            </div>
                        </div>

                        <div class="contact-form-grid">
                            <div class="contact-field">
                                <label for="telephone">Téléphone</label>
                                <input type="text" id="telephone" name="telephone" placeholder="+261 XX XX XXX XX">
                            </div>

                            <div class="contact-field">
                                <label for="sujet">Sujet</label>
                                <select id="sujet" name="sujet">
                                    <option value="">Choisir un sujet</option>
                                    <option>Réservation atelier</option>
                                    <option>Pièce moto</option>
                                    <option>Commande</option>
                                    <option>Support général</option>
                                </select>
                            </div>
                        </div>

                        <div class="contact-field">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="6" placeholder="Décrivez votre besoin..."></textarea>
                        </div>

                        <div class="contact-form-actions">
                            <button type="submit" class="btn btn-orange">Envoyer</button>
                        </div>
                    </form>
                </div>
            </section>

            <aside class="contact-side">
                <div class="contact-card">
                    <div class="contact-card-head">
                        <h2>Informations</h2>
                    </div>

                    <div class="contact-info-list">
                        <div class="contact-info-item">
                            <span class="contact-info-icon"><i class="bi bi-envelope"></i></span>
                            <div>
                                <h3>Email</h3>
                                <p>support@motofix.fr</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <span class="contact-info-icon"><i class="bi bi-telephone"></i></span>
                            <div>
                                <h3>Téléphone</h3>
                                <p>+261 34 92 656 58</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <span class="contact-info-icon"><i class="bi bi-geo-alt"></i></span>
                            <div>
                                <h3>Adresse atelier</h3>
                                <p>Antananarivo, Madagascar</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <span class="contact-info-icon"><i class="bi bi-clock-history"></i></span>
                            <div>
                                <h3>Horaires</h3>
                                <p>Lun - Sam : 08:00 à 18:00</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="contact-card">
                    <div class="contact-card-head">
                        <h2>Besoin rapide ?</h2>
                    </div>

                    <div class="contact-quick-links">
                        <a href="/?url=reservation">Prendre un rendez-vous atelier</a>
                        <a href="/?url=services">Voir les services disponibles</a>
                        <a href="/?url=produits">Chercher une pièce</a>
                        <a href="/?url=panier">Voir mon panier</a>
                    </div>
                </div>
            </aside>

        </div>
    </div>
</main>

<?php require_once ROOT . '/views/layouts/footer.php'; ?>
