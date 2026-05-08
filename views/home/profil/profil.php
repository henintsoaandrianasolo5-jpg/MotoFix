<?php
// VIEW PROFIL //
require_once ROOT . '/views/layouts/header.php'; ?>

<?php
$errors = $errors ?? [];
$success = $success ?? [];
$commandes = $commandes ?? [];
$rdvs = $rdvs ?? [];

$nom = $user['nom'] ?? '';
$prenom = $user['prenom'] ?? '';
$email = $user['email'] ?? '';

$initials = strtoupper(substr($prenom, 0, 1) . substr($nom, 0, 1));
if (trim($initials) === '') {
    $initials = 'MF';
}

$avatar = $user['avatar'] ?? null;
$avatarUrl = null;

if (!empty($avatar)) {
    if (strpos($avatar, 'avatar-') === 0) {
        $avatarUrl =  '/assets/img/avatars/' . $avatar;
    } else {
        $avatarUrl =  '/assets/img/uploads/avatars/' . $avatar;
    }
}

if (!empty($avatarUrl)) {
    $avatarUrl .= '?v=' . time();
}

$totalCommandes = count($commandes);
$totalRdv = count($rdvs);
$panierCount = $panierCount ?? 0;
$commandesEnAttente = $commandesEnAttente ?? 0;
$rdvEnAttente = $rdvEnAttente ?? 0;
?>

<main class="profil-page">
    <div class="container">

        <?php if (!empty($success['profil'])) : ?>
            <div class="auth-alert auth-alert-success" style="margin-bottom: 1rem;">
                <?= htmlspecialchars($success['profil']) ?>
            </div>
        <?php endif; ?>

        <section class="profil-hero">
            <div class="profil-hero-left">
                <div class="profil-avatar">
                    <?php if (!empty($avatarUrl)) : ?>
                        <img src="<?= htmlspecialchars($avatarUrl) ?>" alt="Avatar de profil">
                    <?php else : ?>
                        <?= htmlspecialchars($initials) ?>
                    <?php endif; ?>
                </div>

                <div class="profil-hero-text">
                    <p class="profil-label">Espace client</p>
                    <h1><?= htmlspecialchars(trim($prenom . ' ' . $nom)) ?: 'Utilisateur MotoFix' ?></h1>
                    <p class="profil-subtitle">
                        Retrouvez ici vos commandes, vos rendez-vous et vos informations.
                    </p>
                </div>
            </div>

            <div class="profil-hero-actions">
                <a href="<?= url('mes-commandes') ?>" class="btn btn-orange">Mes commandes</a>
                <a href="<?= url('livraison') ?>" class="btn btn-dark">Livraison</a>
                <a href="<?= url('deconnexion') ?>" class="btn btn-dark">Déconnexion</a>
            </div>
        </section>

        <section class="profil-stats">
            <div class="profil-stat-card">
                <span class="profil-stat-title">Commandes</span>
                <strong><?= (int) $totalCommandes ?></strong>
                <small><?= (int) $commandesEnAttente ?> en attente</small>
            </div>

            <div class="profil-stat-card">
                <span class="profil-stat-title">Rendez-vous</span>
                <strong><?= (int) $totalRdv ?></strong>
                <small><?= (int) $rdvEnAttente ?> en attente</small>
            </div>

            <div class="profil-stat-card">
                <span class="profil-stat-title">Panier</span>
                <strong><?= (int) $panierCount ?></strong>
                <small>Article(s)</small>
            </div>

            <div class="profil-stat-card">
                <span class="profil-stat-title">Compte</span>
                <strong>Actif</strong>
                <small>Client MotoFix</small>
            </div>
        </section>

        <section class="profil-layout">
            <div class="profil-main">

                <div class="profil-card">
                    <div class="profil-card-head">
                        <h2>Rendez-vous récents</h2>
                        <a href="<?= url('reservation') ?>" class="btn btn-dark profil-mini-btn">Réserver</a>
                    </div>

                    <div class="profil-rdv-list">
                        <?php if (empty($rdvs)) : ?>
                            <div class="profil-rdv-item">
                                <div class="profil-rdv-left">
                                    <span class="profil-rdv-badge pending">Aucun</span>
                                    <h3>Pas encore de rendez-vous</h3>
                                    <p>Vos demandes de rendez-vous s’afficheront ici.</p>
                                </div>

                                <div class="profil-rdv-meta">
                                    <div>
                                        <span>Date</span>
                                        <strong>—</strong>
                                    </div>
                                    <div>
                                        <span>Heure</span>
                                        <strong>—</strong>
                                    </div>
                                </div>
                            </div>
                        <?php else : ?>
                            <?php foreach (array_slice($rdvs, 0, 3) as $rdv) : ?>
                                <?php
                                $rdvStatut = $rdv['statut'] ?? 'en_attente';
                                $rdvClass = ($rdvStatut === 'confirme' || $rdvStatut === 'termine') ? 'confirmed' : 'pending';
                                ?>
                                <div class="profil-rdv-item">
                                    <div class="profil-rdv-left">
                                        <span class="profil-rdv-badge <?= htmlspecialchars($rdvClass) ?>">
                                            <?= htmlspecialchars(getRdvStatutLabel($rdvStatut)) ?>
                                        </span>
                                        <h3><?= htmlspecialchars($rdv['service'] ?? 'Service MotoFix') ?></h3>
                                        <p>
                                            <?= htmlspecialchars(trim(($rdv['marque'] ?? '') . ' ' . ($rdv['modele'] ?? ''))) ?: 'Véhicule non précisé' ?>
                                        </p>
                                    </div>

                                    <div class="profil-rdv-meta">
                                        <div>
                                            <span>Date</span>
                                            <strong><?= htmlspecialchars($rdv['date_souhaitee'] ?? '—') ?></strong>
                                        </div>
                                        <div>
                                            <span>Heure</span>
                                            <strong><?= htmlspecialchars($rdv['heure_souhaitee'] ?? '—') ?></strong>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="profil-card">
                    <div class="profil-card-head">
                        <h2>Commandes récentes</h2>
                        <a href="<?= url('mes-commandes') ?>" class="btn btn-dark profil-mini-btn">Voir tout</a>
                    </div>

                    <div class="profil-orders-list">
                        <?php if (empty($commandes)) : ?>
                            <div class="profil-order-item">
                                <div>
                                    <h3>Aucune commande</h3>
                                    <p>Quand vous commanderez, ça s’affichera ici.</p>
                                </div>
                                <div class="profil-order-right">
                                    <strong>—</strong>
                                    <span class="profil-order-status preparing">Vide</span>
                                </div>
                            </div>
                        <?php else : ?>
                            <?php foreach (array_slice($commandes, 0, 4) as $commande) : ?>
                                <?php
                                $statut = $commande['statut'] ?? 'en_attente';
                                $statusClass = ($statut === 'livree' || $statut === 'confirmee') ? 'delivered' : 'preparing';
                                ?>
                                <a class="profil-order-item profil-order-link" href="<?= url('mes-commandes/detail') ?>&id=<?= (int) $commande['id'] ?>">
                                    <div>
                                        <h3>Commande #<?= (int) $commande['id'] ?></h3>
                                        <p><?= htmlspecialchars(getPaymentModeLabel($commande['mode_paiement'] ?? null)) ?> · <?= htmlspecialchars($commande['created_at'] ?? '') ?></p>
                                    </div>
                                    <div class="profil-order-right">
                                        <strong><?= number_format((float) ($commande['total'] ?? 0), 0, ',', ' ') ?> Ar</strong>
                                        <span class="profil-order-status <?= htmlspecialchars($statusClass) ?>">
                                            <?= htmlspecialchars(getCommandeStatutLabel($statut)) ?>
                                        </span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <aside class="profil-side">
                <div class="profil-card">
                    <div class="profil-card-head">
                        <h2>Informations</h2>
                        <a href="<?= url('modifier') ?>" class="btn btn-dark profil-mini-btn">Modifier</a>
                    </div>

                    <div class="profil-info-list">
                        <div class="profil-info-row">
                            <span>Nom</span>
                            <strong><?= htmlspecialchars($nom) ?></strong>
                        </div>

                        <div class="profil-info-row">
                            <span>Prénom</span>
                            <strong><?= htmlspecialchars($prenom) ?></strong>
                        </div>

                        <div class="profil-info-row">
                            <span>Email</span>
                            <strong><?= htmlspecialchars($email) ?></strong>
                        </div>
                    </div>

                    <div class="profil-side-actions">
                        <a href="<?= url('panier') ?>" class="btn btn-orange">Voir mon panier</a>
                        <a href="<?= url('contact') ?>" class="btn btn-dark">Support</a>
                    </div>
                </div>

                <div class="profil-card">
                    <div class="profil-card-head">
                        <h2>Liens rapides</h2>
                    </div>

                    <div class="profil-quick-links">
                        <a href="<?= url('produits') ?>">Boutique</a>
                        <a href="<?= url('mes-commandes') ?>">Mes commandes</a>
                        <a href="<?= url('reservation') ?>">Réserver un service</a>
                        <a href="<?= url('contact') ?>">Contact</a>
                    </div>
                </div>
            </aside>
        </section>
    </div>
</main>

<?php require_once ROOT . '/views/layouts/footer.php'; ?>
