<?php
// VIEW MODIFIER //
require_once ROOT . '/views/layouts/header.php'; ?>

<?php
$errors = $errors ?? [];
$success = $success ?? [];

$nom = $user['nom'] ?? '';
$prenom = $user['prenom'] ?? '';
$email = $user['email'] ?? '';
$currentAvatar = $user['avatar'] ?? '';

$initials = strtoupper(substr($prenom, 0, 1) . substr($nom, 0, 1));
if (trim($initials) === '') {
    $initials = 'MF';
}

$allowedAvatars = ['avatar-1.png', 'avatar-2.png', 'avatar-3.png', 'avatar-4.png'];

$avatarPreviewUrl = null;
if (!empty($currentAvatar)) {
    if (strpos($currentAvatar, 'avatar-') === 0) {
        $avatarPreviewUrl = '/assets/img/avatars/' . $currentAvatar;
    } else {
        $avatarPreviewUrl = '/assets/img/uploads/avatars/' . $currentAvatar;
    }
}
?>

<main class="profil-page">
    <div class="container">

        <section class="profil-card">
            <div class="profil-card-head">
                <h2>Informations du compte</h2>
            </div>

            <?php if (!empty($errors['global'])) : ?>
                <div class="auth-alert auth-alert-error">
                    <?= htmlspecialchars($errors['global']) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success['profil'])) : ?>
                <div class="auth-alert auth-alert-success">
                    <?= htmlspecialchars($success['profil']) ?>
                </div>
            <?php endif; ?>

            <form action="/?url=modifier" method="post" class="auth-center-form" enctype="multipart/form-data">

                <div class="auth-two-cols">
                    <div class="auth-field">
                        <label for="nom">Nom</label>
                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            value="<?= htmlspecialchars($_POST['nom'] ?? $nom) ?>"
                            placeholder="Votre nom">
                        <?php if (!empty($errors['nom'])) : ?>
                            <small style="color:#ffb3b3;"><?= htmlspecialchars($errors['nom']) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="auth-field">
                        <label for="prenom">Prénom</label>
                        <input
                            type="text"
                            id="prenom"
                            name="prenom"
                            value="<?= htmlspecialchars($_POST['prenom'] ?? $prenom) ?>"
                            placeholder="Votre prénom">
                        <?php if (!empty($errors['prenom'])) : ?>
                            <small style="color:#ffb3b3;"><?= htmlspecialchars($errors['prenom']) ?></small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="auth-field">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($_POST['email'] ?? $email) ?>"
                        placeholder="exemple@email.com">
                    <?php if (!empty($errors['email'])) : ?>
                        <small style="color:#ffb3b3;"><?= htmlspecialchars($errors['email']) ?></small>
                    <?php endif; ?>
                </div>


                <div class="auth-field">
                    <label for="photo_profil">Importer une photo (JPG / JPEG / PNG)</label>

                    <label for="photo_profil" class="custom-file-label">
                        <i class="bi bi-camera"></i>
                        <span id="file-label-text">Choisir une image</span>
                    </label>

                    <input
                        type="file"
                        id="photo_profil"
                        name="photo_profil"
                        accept=".jpg, .jpeg, .png, image/jpeg, image/png"
                        hidden
                    >

                    <small id="selected-file-name" class="file-help">
                        Taille max : 2 Mo • Formats : JPG, JPEG, PNG
                    </small>

                    <?php if (!empty($errors['photo_profil'])) : ?>
                        <small style="color:#ffb3b3;"><?= htmlspecialchars($errors['photo_profil']) ?></small>
                    <?php endif; ?>
                </div>

                <div class="auth-field">
                    <label>Ou choisir un avatar</label>

                    <div class="profil-avatar-grid">
                        <?php foreach ($allowedAvatars as $avatarItem) : ?>
                            <label class="profil-avatar-choice">
                                <input
                                    type="radio"
                                    name="avatar"
                                    value="<?= htmlspecialchars($avatarItem) ?>"
                                    <?= (($_POST['avatar'] ?? $currentAvatar) === $avatarItem) ? 'checked' : '' ?>
                                >
                                <span class="profil-avatar-choice-img">
                                    <img src="/assets/img/avatars/<?= htmlspecialchars($avatarItem) ?>" alt="Avatar">
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!empty($errors['avatar'])) : ?>
                        <small style="color:#ffb3b3;"><?= htmlspecialchars($errors['avatar']) ?></small>
                    <?php endif; ?>
                </div>

                <button type="submit" name="profil_submit" value="1" class="btn btn-orange auth-center-submit">
                    Enregistrer les modifications
                </button>
            </form>

            <div class="profil-side-actions" style="margin-top: 0.625rem;">
                <a href="/?url=profil" class="btn btn-dark">Retour au profil</a>
            </div>
        </section>

    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('photo_profil');
    const labelText = document.getElementById('file-label-text');
    const fileNameText = document.getElementById('selected-file-name');

    if (!input) return;

    input.addEventListener('change', function () {
        if (this.files && this.files.length > 0) {
            const file = this.files[0];
            labelText.innerHTML = 'Image sélectionnée <i class="bi bi-check-circle-fill"></i>';
            fileNameText.textContent = 'Fichier : ' + file.name;
        } else {
            labelText.textContent = 'Choisir une image';
            fileNameText.textContent = 'Taille max : 5 Mo • Formats : JPG, JPEG, PNG';
        }
    });
});
</script>

<?php require_once ROOT . '/views/layouts/footer.php'; ?>
