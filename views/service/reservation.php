<?php
// VIEW RESERVATION //
require_once ROOT . '/views/layouts/header.php'; ?>
<?php
$dateMinReservation = date('Y-m-d');
$dateMaxReservation = date('Y-m-d', strtotime('+6 months'));
?>

<main class="reservation-page">
    <div class="container">

        <section class="reservation-hero">
            <div class="reservation-hero-content">
                <h1>Prendre rendez-vous pour un reparation</h1>
                <p>
                    Réservez une intervention atelier en quelques minutes.
                    Indiquez votre moto et le service souhaité.
                </p>
            </div>

            <div class="reservation-hero-actions">
                <a href="/index.php?url=services" class="btn btn-dark">Retour services</a>
                <a href="/index.php?url=produits" class="btn btn-orange">Voir la boutique</a>
            </div>
        </section>

        <div class="reservation-layout">

            <section class="reservation-form-card">
                <?php if (!empty($successMessage)): ?>
                    <div class="reservation-success-box">
                        <strong>Demande envoyée</strong>
                        <p><?= htmlspecialchars($successMessage) ?></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors['general'])): ?>
                    <div class="checkout-alert-error"><?= htmlspecialchars($errors['general']) ?></div>
                <?php endif; ?>
                <div class="reservation-card-head">
                    <h2>Formulaire de réservation</h2>
                    <p>Nous vous recontactons pour confirmer la disponibilité.</p>
                </div>

                <form action="/index.php?url=reservation" method="post" class="reservation-form">
                    <div class="reservation-grid">
                        <div class="reservation-field">
                            <label for="nom">Nom</label>
                            <input type="text" id="nom" name="nom" placeholder="Votre nom" value="<?= old($_POST, 'nom') ?>">
                            <?php if (!empty($errors['nom'])): ?><small class="checkout-error"><?= htmlspecialchars($errors['nom']) ?></small><?php endif; ?>
                        </div>

                        <div class="reservation-field">
                            <label for="prenom">Prénom</label>
                            <input type="text" id="prenom" name="prenom" placeholder="Votre prénom" value="<?= old($_POST, 'prenom') ?>">
                            <?php if (!empty($errors['prenom'])): ?><small class="checkout-error"><?= htmlspecialchars($errors['prenom']) ?></small><?php endif; ?>
                        </div>

                        <div class="reservation-field">
                            <label for="telephone">Téléphone</label>
                            <input type="tel" id="telephone" name="telephone" placeholder="+261 XX XX XXX XX" value="<?= old($_POST, 'telephone') ?>">
                            <?php if (!empty($errors['telephone'])): ?><small class="checkout-error"><?= htmlspecialchars($errors['telephone']) ?></small><?php endif; ?>
                        </div>

                        <div class="reservation-field">
                            <label for="email">Email (optionnel)</label>
                            <input type="email" id="email" name="email" placeholder="exemple@gmail.com" value="<?= old($_POST, 'email') ?>">
                            <?php if (!empty($errors['email'])): ?><small class="checkout-error"><?= htmlspecialchars($errors['email']) ?></small><?php endif; ?>
                        </div>

                        <div class="reservation-field">
                            <label for="marque">Marque moto</label>
                            <select id="marque" name="marque">
                                <option value="">Choisir une marque</option>
                                <?php $selectedMarque = $_POST['marque'] ?? ''; ?>
                                <option <?= $selectedMarque === 'Yamaha' ? 'selected' : '' ?>>Yamaha</option>
                                <option <?= $selectedMarque === 'Honda' ? 'selected' : '' ?>>Honda</option>
                                <option <?= $selectedMarque === 'Kawasaki' ? 'selected' : '' ?>>Kawasaki</option>
                                <option <?= $selectedMarque === 'Suzuki' ? 'selected' : '' ?>>Suzuki</option>
                                <option <?= $selectedMarque === 'KTM' ? 'selected' : '' ?>>KTM</option>
                                <option <?= $selectedMarque === 'BMW' ? 'selected' : '' ?>>BMW</option>
                                <option <?= $selectedMarque === 'Autre' ? 'selected' : '' ?>>Autre</option>
                            </select>
                            <?php if (!empty($errors['marque'])): ?><small class="checkout-error"><?= htmlspecialchars($errors['marque']) ?></small><?php endif; ?>
                        </div>

                        <div class="reservation-field">
                            <label for="modele">Modèle</label>
                            <input type="text" id="modele" name="modele" placeholder="Ex: MT-07, Ninja 400..." value="<?= old($_POST, 'modele') ?>">
                        </div>

                        <div class="reservation-field">
                            <label for="service">Service souhaité</label>
                            <select id="service" name="service">
                                <option value="">Choisir un service</option>
                                <?php $selectedService = $_POST['service'] ?? ''; ?>
                                <option <?= $selectedService === 'Entretien général' ? 'selected' : '' ?>>Entretien général</option>
                                <option <?= $selectedService === 'Pneus & roues' ? 'selected' : '' ?>>Pneus & roues</option>
                                <option <?= $selectedService === 'Freinage' ? 'selected' : '' ?>>Freinage</option>
                                <option <?= $selectedService === 'Batterie & électricité' ? 'selected' : '' ?>>Batterie & électricité</option>
                                <option <?= $selectedService === 'Diagnostic moteur' ? 'selected' : '' ?>>Diagnostic moteur</option>
                                <option <?= $selectedService === 'Réparation sur mesure' ? 'selected' : '' ?>>Réparation sur mesure</option>
                            </select>
                            <?php if (!empty($errors['service'])): ?><small class="checkout-error"><?= htmlspecialchars($errors['service']) ?></small><?php endif; ?>
                        </div>

                        <div class="reservation-field">
                            <label for="urgence">Priorité</label>
                            <select id="urgence" name="urgence">
                                <?php $selectedUrgence = $_POST['urgence'] ?? 'standard'; ?>
                                <option value="standard" <?= $selectedUrgence === 'standard' ? 'selected' : '' ?>>Standard</option>
                                <option <?= $selectedUrgence === 'rapide' ? 'selected' : '' ?>>Rapide</option>
                                <option <?= $selectedUrgence === 'urgent' ? 'selected' : '' ?>>Urgent</option>
                            </select>
                        </div>

                        <div class="reservation-field">
                            <label for="date_souhaitee">Date souhaitée</label>
                            <input type="date" id="date_souhaitee" name="date_souhaitee" value="<?= old($_POST, 'date_souhaitee') ?>" min="<?= $dateMinReservation ?>" max="<?= $dateMaxReservation ?>">
                            <?php if (!empty($errors['date_souhaitee'])): ?><small class="checkout-error"><?= htmlspecialchars($errors['date_souhaitee']) ?></small><?php endif; ?>
                        </div>

                        <div class="reservation-field">
                            <label for="heure_souhaitee">Heure souhaitée</label>
                            <input type="time" id="heure_souhaitee" name="heure_souhaitee" value="<?= old($_POST, 'heure_souhaitee') ?>">
                            <?php if (!empty($errors['heure_souhaitee'])): ?><small class="checkout-error"><?= htmlspecialchars($errors['heure_souhaitee']) ?></small><?php endif; ?>
                        </div>

                        <div class="reservation-field reservation-field-full">
                            <label for="probleme">Description / problème</label>
                            <textarea id="probleme" name="probleme" rows="5" placeholder="Décrivez le problème, bruit, panne, pièce à installer, etc."><?= old($_POST, 'probleme') ?></textarea>
                        </div>
                    </div>

                    <div class="reservation-form-actions">
                        <button type="submit" class="btn btn-orange">Envoyer la demande</button>
                        <a href="?url=services" class="btn btn-dark">Annuler</a>
                    </div>
                </form>
            </section>

            <aside class="reservation-side-card">
                <h2>Informations utiles</h2>

                <div class="reservation-info-list">
                    <div class="reservation-info-item">
                        <span class="reservation-info-icon"><i class="bi-clock-history" ></i></span>
                        <div>
                            <h3>Temps de confirmation</h3>
                            <p>Nous confirmons généralement votre rendez-vous rapidement après réception.</p>
                        </div>
                    </div>

                    <div class="reservation-info-item">
                        <span class="reservation-info-icon"><i class="bi-geo-alt"></i></span>
                        <div>
                            <h3>Atelier MotoFix</h3>
                            <p>Ajoutez plus tard l’adresse, les horaires et les informations de contact atelier.</p>
                        </div>
                    </div>

                    <div class="reservation-info-item">
                        <span class="reservation-info-icon"><i class="bi-receipt" ></i></span>
                        <div>
                            <h3>Diagnostic & devis</h3>
                            <p>Un devis peut être établi avant réparation selon le type d’intervention.</p>
                        </div>
                    </div>
                </div>

                <div class="reservation-side-box">
                    <h3>Préparer votre visite</h3>
                    <ul>
                        <li>Précisez la marque et le modèle</li>
                        <li>Décrivez le problème observé</li>
                        <li>Indiquez si la moto démarre ou non</li>
                    </ul>
                </div>

                <a href="/?url=produits" class="btn btn-dark reservation-side-btn">
                    Besoin d’une pièce d’abord ?
                </a>
            </aside>

        </div>
    </div>
</main>

<?php require_once ROOT . '/views/layouts/footer.php'; ?>
