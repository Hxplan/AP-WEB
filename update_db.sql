USE dealmeida_zikboutik;
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE produit;
TRUNCATE TABLE categorie;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO categorie (id, libelle) VALUES
(1, 'Scripts'),
(2, 'Tools'),
(3, 'Logiciels');

INSERT INTO produit (id, description, prix, image, idCategorie, fichier, description_longue) VALUES
(1, 'Script Test Gratuit', 0.00, 'produit.png', 1, NULL, 'Ceci est un script de test gratuit pour LaBoutiqueDuCode.'),
(2, 'Script Test Payant', 10.00, 'produit.png', 1, NULL, 'Ceci est un script de test premium (payant) pour LaBoutiqueDuCode.'),
(3, 'Tool Test Gratuit', 0.00, 'produit.png', 2, NULL, 'Ceci est un tool de test gratuit.'),
(4, 'Tool Test Payant', 10.00, 'produit.png', 2, NULL, 'Ceci est un tool de test premium.'),
(5, 'Logiciel Test Gratuit', 0.00, 'produit.png', 3, NULL, 'Logiciel test gratuit.'),
(6, 'Logiciel Test Payant', 10.00, 'produit.png', 3, NULL, 'Logiciel test premium.');
