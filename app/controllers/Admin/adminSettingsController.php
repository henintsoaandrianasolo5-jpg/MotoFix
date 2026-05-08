<?php
// CONTROLLER ADMIN SETTINGS //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/settings.php';

function adminSettingsController()
{
    startSessionIfNeeded();

    $settings = getSiteSettings();
    $tableMissing = !settingsTableExists();
    $flashSuccess = $_SESSION['flash_success'] ?? null;
    unset($_SESSION['flash_success']);

    adminView('settings/edit', [
        'titre' => 'Paramètres',
        'settings' => $settings,
        'tableMissing' => $tableMissing,
        'flashSuccess' => $flashSuccess
    ]);
}
