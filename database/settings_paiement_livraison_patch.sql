CREATE TABLE IF NOT EXISTS site_settings (
  setting_key VARCHAR(100) PRIMARY KEY,
  setting_value TEXT NULL
);

INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES
('logo_text_moto', 'MOTO'),
('logo_text_fix', 'FIX'),
('logo_image', ''),
('nav_accueil', 'Accueil'),
('nav_boutique', 'Boutique'),
('nav_services', 'Services'),
('nav_reservation', 'Réservation'),
('nav_blog', 'Blog'),
('nav_contact', 'Contact');

ALTER TABLE commandes
  ADD COLUMN type_livraison VARCHAR(50) NOT NULL DEFAULT 'domicile',
  ADD COLUMN statut_livraison VARCHAR(50) NOT NULL DEFAULT 'en_preparation';
