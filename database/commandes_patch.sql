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
