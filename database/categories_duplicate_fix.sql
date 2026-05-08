ALTER TABLE categories
  DROP INDEX nom_unique;

ALTER TABLE categories
  ADD UNIQUE KEY unique_type_nom (type, nom);
