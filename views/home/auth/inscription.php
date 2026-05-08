<?php
// VIEW INSCRIPTION //
require_once ROOT . "/views/layouts/header.php"; ?>

<?php
$errors = $errors ?? [];
$success = $success ?? [];
?>

<main class="auth-center-page auth-page-register">
    <div class="container auth-center-wrap">
        <div class="auth-center-card">
            <div class="auth-center-top">
                <div class="auth-logo-mini">
                    <span class="brand-moto">MOTO</span><span class="brand-fix">FIX</span>
                </div>
            </div>

            <p class="auth-center-subtitle">
                Créez votre compte pour suivre vos commandes et gérer vos réservations atelier.
            </p>

            <?php if (!empty($success["inscription"])) : ?>
                <div class="auth-alert auth-alert-success">
                    <?= htmlspecialchars($success["inscription"]) ?>
                </div>
            <?php endif; ?>

            <form method="post" class="auth-center-form" action="/?url=inscription">
                <div class="auth-two-cols">
                    <div class="auth-field">
                        <label for="nom">Nom</label>
                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            placeholder="Votre nom"
                            value="<?= htmlspecialchars($_POST["nom"] ?? "") ?>"
                        >
                        <?php if (!empty($errors["nom"])) : ?>
                            <small style="color:#ffb3b3;"><?= htmlspecialchars($errors["nom"]) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="auth-field">
                        <label for="prenom">Prénom</label>
                        <input
                            type="text"
                            id="prenom"
                            name="prenom"
                            placeholder="Votre prénom"
                            value="<?= htmlspecialchars($_POST["prenom"] ?? "") ?>"
                        >
                        <?php if (!empty($errors["prenom"])) : ?>
                            <small style="color:#ffb3b3;"><?= htmlspecialchars($errors["prenom"]) ?></small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="auth-field">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="exemple@email.com"
                        value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                    >
                    <?php if (!empty($errors["email"])) : ?>
                        <small style="color:#ffb3b3;"><?= htmlspecialchars($errors["email"]) ?></small>
                    <?php endif; ?>
                </div>

                <div class="auth-field">
                    <label for="password">Mot de passe</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Entrer votre mot de passe"
                    >
                    <?php if (!empty($errors["password"])) : ?>
                        <small style="color:#ffb3b3;"><?= htmlspecialchars($errors["password"]) ?></small>
                    <?php endif; ?>
                </div>

                <div class="auth-field">
                    <label for="password_confirm">Confirmer le mot de passe</label>
                    <input
                        type="password"
                        id="password_confirm"
                        name="password_confirm"
                        placeholder="Entrer votre mot de passe confirmation"
                    >
                    <?php if (!empty($errors["password_confirm"])) : ?>
                        <small style="color:#ffb3b3;"><?= htmlspecialchars($errors["password_confirm"]) ?></small>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-orange auth-center-submit">
                    S’inscrire
                </button>
            </form>

            <div class="auth-center-divider">
                <span>ou</span>
            </div>

            <a href="/?url=connexion" class="btn btn-dark auth-center-alt-btn">
                Se connecter
            </a>
        </div>
    </div>
</main>

<?php require_once ROOT . "/views/layouts/footer.php"; ?>
