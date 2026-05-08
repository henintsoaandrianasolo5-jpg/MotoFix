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
