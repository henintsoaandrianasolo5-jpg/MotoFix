<?php
// VIEW CONNEXION //
require_once ROOT . "/views/layouts/header.php"; ?>

<?php
$errors = $errors ?? [];
$success = $success ?? [];
?>

<?php if (!empty($success["ok"])) : ?>
    <div class="auth-alert-success auth-page-toast">
        <?= htmlspecialchars($success["ok"]) ?>
    </div>
<?php endif; ?>

<main class="auth-center-page auth-page-login">

    <div class="container">
        <section class="auth-center-wrap">
            <div class="auth-center-card">
                <div class="auth-center-top">
                    <div class="auth-logo-mini">
                        <span class="brand-moto">MOTO</span><span class="brand-fix">FIX</span>
                    </div>
                </div>

                <p class="auth-center-subtitle">
                    Connectez-vous à votre espace MotoFix.
                </p>

                <?php if (!empty($errors["login"])) : ?>
                    <div class="auth-alert auth-alert-error">
                        <?= htmlspecialchars($errors["login"]) ?>
                    </div>
                <?php endif; ?>

                <form action="/?url=connexion" method="post" class="auth-center-form">
                    <div class="auth-field">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="exemple@email.com"
                            value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                            required
                        >
                        <?php if (!empty($errors["email"])) : ?>
                            <small style="color:#ffb3b3;">
                                <?= htmlspecialchars($errors["email"]) ?>
                            </small>
                        <?php endif; ?>
                    </div>

                    <div class="auth-field">
                        <label for="password">Mot de passe</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Votre mot de passe"
                            required
                        >
                        <?php if (!empty($errors["password"])) : ?>
                            <small style="color:#ffb3b3;">
                                <?= htmlspecialchars($errors["password"]) ?>
                            </small>
                        <?php endif; ?>
                    </div>

                    <div class="auth-center-row">
                        <label class="auth-check">
                            <input type="checkbox" name="remember" value="1">
                            <span>Se souvenir de moi</span>
                        </label>

                        <a href="<?= url('contact') ?>" class="auth-link">Mot de passe oublié ?</a>
                    </div>

                    <button type="submit" class="btn btn-orange auth-center-submit">
                        Se connecter
                    </button>
                </form>

                <div class="auth-center-divider">
                    <span>ou</span>
                </div>

                <a href="/?url=inscription" class="btn btn-dark auth-center-alt-btn">
                    Créer un compte
                </a>
            </div>
        </section>
    </div>
</main>

<?php require_once ROOT . "/views/layouts/footer.php"; ?>
