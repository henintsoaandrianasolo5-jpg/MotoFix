ALTER TABLE categories
  ADD COLUMN type VARCHAR(30) NOT NULL DEFAULT 'produit' AFTER id;

ALTER TABLE categories
  ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE categories
  ADD UNIQUE KEY unique_type_nom (type, nom);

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
