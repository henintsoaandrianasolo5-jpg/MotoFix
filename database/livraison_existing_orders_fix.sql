UPDATE commandes
SET type_livraison = 'domicile'
WHERE type_livraison IS NULL OR type_livraison = '';

UPDATE commandes
SET statut_livraison = 'en_preparation'
WHERE statut_livraison IS NULL OR statut_livraison = '';
