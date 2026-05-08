SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';


CREATE TABLE `commandes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `nom_client` varchar(255) NOT NULL,
  `email_client` varchar(255) NOT NULL,
  `telephone_client` varchar(50) DEFAULT NULL,
  `adresse_client` text DEFAULT NULL,
  `statut` enum('en_attente','confirmee','expediee','livree','annulee') NOT NULL DEFAULT 'en_attente',
  `mode_paiement` varchar(50) DEFAULT NULL,
  `statut_paiement` varchar(50) NOT NULL DEFAULT 'en_attente',
  `reference_paiement` varchar(100) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_commandes_user_id` (`user_id`),
  CONSTRAINT `fk_commandes_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `commande_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `commande_id` int(11) NOT NULL,
  `produit_id` int(11) DEFAULT NULL,
  `nom_produit` varchar(255) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quantite` int(11) NOT NULL DEFAULT 1,
  `sous_total` decimal(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `idx_commande_items_commande_id` (`commande_id`),
  KEY `idx_commande_items_produit_id` (`produit_id`),
  CONSTRAINT `fk_commande_items_commande`
    FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_commande_items_produit`
    FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE IF NOT EXISTS `rendez_vous` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `telephone` varchar(50) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `marque` varchar(100) NOT NULL,
  `modele` varchar(100) DEFAULT NULL,
  `service` varchar(150) NOT NULL,
  `urgence` varchar(30) NOT NULL DEFAULT 'standard',
  `date_souhaitee` date NOT NULL,
  `heure_souhaitee` time NOT NULL,
  `probleme` text DEFAULT NULL,
  `statut` varchar(30) NOT NULL DEFAULT 'en_attente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_rendez_vous_user_id` (`user_id`),
  CONSTRAINT `fk_rendez_vous_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE IF NOT EXISTS rendez_vous (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  telephone VARCHAR(50) NOT NULL,
  email VARCHAR(150) NULL,
  marque VARCHAR(100) NOT NULL,
  modele VARCHAR(100) NULL,
  service VARCHAR(150) NOT NULL,
  urgence VARCHAR(50) DEFAULT 'standard',
  date_souhaitee DATE NOT NULL,
  heure_souhaitee TIME NOT NULL,
  probleme TEXT NULL,
  statut VARCHAR(50) DEFAULT 'en_attente',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS chat_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  sender_role VARCHAR(20) NOT NULL,
  sujet VARCHAR(100) DEFAULT 'Assistance',
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS avis (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  note INT NOT NULL DEFAULT 5,
  message TEXT NOT NULL,
  statut VARCHAR(20) NOT NULL DEFAULT 'en_attente',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);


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


UPDATE commandes
SET type_livraison = 'domicile'
WHERE type_livraison IS NULL OR type_livraison = '';

UPDATE commandes
SET statut_livraison = 'en_preparation'
WHERE statut_livraison IS NULL OR statut_livraison = '';


CREATE TABLE IF NOT EXISTS blog_articles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(255) NOT NULL,
  categorie VARCHAR(100) NOT NULL DEFAULT 'Conseils',
  resume TEXT NOT NULL,
  contenu TEXT NOT NULL,
  image VARCHAR(255) DEFAULT '',
  statut VARCHAR(20) NOT NULL DEFAULT 'brouillon',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type VARCHAR(30) NOT NULL,
  nom VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_type_nom (type, nom)
);

INSERT IGNORE INTO categories (type, nom) VALUES
('produit', 'Freinage'),
('produit', 'Pneus'),
('produit', 'Batterie'),
('produit', 'Accessoires'),
('produit', 'Moteur'),
('blog', 'Entretien'),
('blog', 'Freinage'),
('blog', 'Pièces'),
('blog', 'Atelier'),
('blog', 'Conseils');
