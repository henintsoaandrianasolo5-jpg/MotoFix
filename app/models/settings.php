<?php
// MODEL SETTINGS //

require_once ROOT . '/database/data-base.php';
require_once ROOT . '/app/models/user.php';

function settingsTableExists(): bool
{
    return tableExists('site_settings');
}

function getSetting(string $key, string $default = ''): string
{
    if (!settingsTableExists()) {
        return $default;
    }

    $query = "SELECT setting_value FROM site_settings WHERE setting_key = :setting_key LIMIT 1";
    $request = Db()->prepare($query);
    $request->execute([
        'setting_key' => $key
    ]);

    $value = $request->fetchColumn();

    if ($value === false || $value === null || $value === '') {
        return $default;
    }

    return (string) $value;
}

function getSiteSettings(): array
{
    return [
        'logo_text_moto' => getSetting('logo_text_moto', 'MOTO'),
        'logo_text_fix' => getSetting('logo_text_fix', 'FIX'),
        'logo_image' => getSetting('logo_image', ''),
        'nav_accueil' => getSetting('nav_accueil', 'Accueil'),
        'nav_boutique' => getSetting('nav_boutique', 'Boutique'),
        'nav_services' => getSetting('nav_services', 'Services'),
        'nav_reservation' => getSetting('nav_reservation', 'Réservation'),
        'nav_blog' => getSetting('nav_blog', 'Blog'),
        'nav_contact' => getSetting('nav_contact', 'Contact'),
    ];
}

function saveSetting(string $key, string $value): bool
{
    if (!settingsTableExists()) {
        return false;
    }

    $query = "
        INSERT INTO site_settings (setting_key, setting_value)
        VALUES (:setting_key, :setting_value)
        ON DUPLICATE KEY UPDATE setting_value = :setting_value_update
    ";

    $request = Db()->prepare($query);

    return $request->execute([
        'setting_key' => $key,
        'setting_value' => $value,
        'setting_value_update' => $value
    ]);
}
