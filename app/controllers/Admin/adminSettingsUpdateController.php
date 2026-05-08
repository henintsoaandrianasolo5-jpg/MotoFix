<?php
// CONTROLLER ADMIN SETTINGS UPDATE //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/settings.php';

function adminSettingsUpdateController()
{
    startSessionIfNeeded();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectTo('/?url=admin/settings');
    }

    $keys = [
        'logo_text_moto',
        'logo_text_fix',
        'nav_accueil',
        'nav_boutique',
        'nav_services',
        'nav_reservation',
        'nav_blog',
        'nav_contact'
    ];

    foreach ($keys as $key) {
        saveSetting($key, trim($_POST[$key] ?? ''));
    }

    if (!empty($_FILES['logo_image']['name'])) {
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'];
        $mime = $_FILES['logo_image']['type'] ?? '';

        if (in_array($mime, $allowed, true)) {
            $uploadDir = ROOT . '/assets/img/uploads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $extension = pathinfo($_FILES['logo_image']['name'], PATHINFO_EXTENSION);
            $fileName = 'logo-' . time() . '.' . $extension;
            $destination = $uploadDir . '/' . $fileName;

            if (move_uploaded_file($_FILES['logo_image']['tmp_name'], $destination)) {
                saveSetting('logo_image', '/assets/img/uploads/' . $fileName);
            }
        }
    }

    if (isset($_POST['remove_logo_image'])) {
        saveSetting('logo_image', '');
    }

    $_SESSION['flash_success'] = 'Paramètres du site mis à jour.';
    redirectTo('/?url=admin/settings');
}
