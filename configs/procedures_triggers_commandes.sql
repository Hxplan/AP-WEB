-- =====================================================================
-- AP2 - Application Windows : gestion des commandes
-- Procédures stockées (consultation + action), fonction stockée, triggers
-- A exécuter dans phpMyAdmin / HeidiSQL (script avec DELIMITER)
-- =====================================================================

DELIMITER $$

-- ---------------------------------------------------------------------
-- FONCTION STOCKEE paramétrée : total TTC d'une commande
-- ---------------------------------------------------------------------
DROP FUNCTION IF EXISTS `_getTotalCommande`$$
CREATE FUNCTION `_getTotalCommande`(paramIdCommande INT) RETURNS DECIMAL(10,2)
    READS SQL DATA
    DETERMINISTIC
BEGIN
    DECLARE total DECIMAL(10,2);
    SET total = (SELECT COALESCE(SUM(P.prix * L.quantiteCom), 0)
                 FROM lignedecommande L
                 JOIN produit P ON P.id = L.idProduit
                 WHERE L.idCommande = paramIdCommande);
    RETURN total;
END$$

-- ---------------------------------------------------------------------
-- PROCEDURES STOCKEES de CONSULTATION paramétrées
-- ---------------------------------------------------------------------

-- Liste des commandes, filtrée par nom / prénom du client (recherche avancée)
DROP PROCEDURE IF EXISTS `_selectCommandesByRecherche`$$
CREATE PROCEDURE `_selectCommandesByRecherche`(IN paramRecherche VARCHAR(50))
BEGIN
    SELECT C.id AS Numero,
           C.date AS Date,
           CONCAT(UPPER(CL.nom), ' ', CL.prenom) AS Client,
           (SELECT COALESCE(SUM(L.quantiteCom), 0) FROM lignedecommande L WHERE L.idCommande = C.id) AS Articles,
           _getTotalCommande(C.id) AS Total,
           IF(C.attenteDeReglement = 1, 'En attente', 'Réglée') AS Statut,
           CL.id AS idClient
    FROM commande C
    JOIN client CL ON CL.id = C.idCli
    WHERE CONCAT(CL.nom, ' ', CL.prenom) LIKE CONCAT('%', paramRecherche, '%')
       OR CONCAT(CL.prenom, ' ', CL.nom) LIKE CONCAT('%', paramRecherche, '%')
    ORDER BY C.id DESC;
END$$

-- Lignes d'une commande
DROP PROCEDURE IF EXISTS `_selectLignesByCommande`$$
CREATE PROCEDURE `_selectLignesByCommande`(IN paramIdCommande INT)
BEGIN
    SELECT P.id AS idProduit,
           P.nom AS Produit,
           P.prix AS PrixUnitaire,
           L.quantiteCom AS Quantite,
           P.prix * L.quantiteCom AS SousTotal
    FROM lignedecommande L
    JOIN produit P ON P.id = L.idProduit
    WHERE L.idCommande = paramIdCommande
    ORDER BY P.nom;
END$$

-- ---------------------------------------------------------------------
-- PROCEDURES STOCKEES d'ACTION paramétrées
-- ---------------------------------------------------------------------

-- Crée une commande (en attente de règlement) et renvoie son numéro.
-- Déclenche _before_insert_COMMANDE_verifPaiement.
DROP PROCEDURE IF EXISTS `_insertCommande`$$
CREATE PROCEDURE `_insertCommande`(IN paramIdClient INT, OUT paramIdCommande INT)
BEGIN
    INSERT INTO commande (date, idClient, idCli, attenteDeReglement)
    VALUES (DATE_FORMAT(NOW(), '%Y-%m-%d'), paramIdClient, paramIdClient, 1);
    SET paramIdCommande = LAST_INSERT_ID();
    -- idCommande est utilisé par les fonctions _selectNbCommandesByClient*
    UPDATE commande SET idCommande = paramIdCommande WHERE id = paramIdCommande;
END$$

-- Ajoute un produit à une commande (cumule la quantité si déjà présent).
-- Déclenche les triggers de vérification / mise à jour du stock.
DROP PROCEDURE IF EXISTS `_insertLigneCommande`$$
CREATE PROCEDURE `_insertLigneCommande`(IN paramIdCommande INT, IN paramIdProduit INT, IN paramQuantite INT)
BEGIN
    DECLARE qteDejaCommandee INT DEFAULT 0;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    IF paramQuantite IS NULL OR paramQuantite <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La quantité doit être supérieure à 0';
    END IF;

    START TRANSACTION;
    SELECT COALESCE(SUM(quantiteCom), 0) INTO qteDejaCommandee
    FROM lignedecommande
    WHERE idCommande = paramIdCommande AND idProduit = paramIdProduit;

    -- La suppression remet le stock (trigger AFTER DELETE), l'insertion le revérifie et le décrémente
    DELETE FROM lignedecommande WHERE idCommande = paramIdCommande AND idProduit = paramIdProduit;
    INSERT INTO lignedecommande (idCommande, idProduit, quantite, quantiteCom)
    VALUES (paramIdCommande, paramIdProduit, qteDejaCommandee + paramQuantite, qteDejaCommandee + paramQuantite);
    COMMIT;
END$$

-- Retire un produit d'une commande (le trigger remet le stock)
DROP PROCEDURE IF EXISTS `_deleteLigneCommande`$$
CREATE PROCEDURE `_deleteLigneCommande`(IN paramIdCommande INT, IN paramIdProduit INT)
BEGIN
    DELETE FROM lignedecommande WHERE idCommande = paramIdCommande AND idProduit = paramIdProduit;
END$$

-- Passe une commande en "réglée" (0) ou "en attente" (1)
DROP PROCEDURE IF EXISTS `_updateReglementCommande`$$
CREATE PROCEDURE `_updateReglementCommande`(IN paramIdCommande INT, IN paramAttente TINYINT)
BEGIN
    UPDATE commande SET attenteDeReglement = paramAttente WHERE id = paramIdCommande;
END$$

-- Supprime une commande (le trigger supprime ses lignes et remet le stock)
DROP PROCEDURE IF EXISTS `_deleteCommande`$$
CREATE PROCEDURE `_deleteCommande`(IN paramIdCommande INT)
BEGIN
    DELETE FROM commande WHERE id = paramIdCommande;
END$$

-- ---------------------------------------------------------------------
-- TRIGGERS
-- ---------------------------------------------------------------------

-- Refuse une ligne si le produit n'existe pas ou si le stock est insuffisant.
-- S'exécute AVANT le trigger existant qui décrémente le stock.
DROP TRIGGER IF EXISTS `_before_insert_LIGNEDECOMMANDE_verifStock`$$
CREATE TRIGGER `_before_insert_LIGNEDECOMMANDE_verifStock`
BEFORE INSERT ON lignedecommande
FOR EACH ROW
PRECEDES `_before_insert_LIGNEDECOMMANDE_updateQteStockProduit`
BEGIN
    DECLARE myStock INT;
    DECLARE myQte INT;
    DECLARE myMessage VARCHAR(128);

    SET myQte = COALESCE(NEW.quantiteCom, NEW.quantite, 1);
    SET myStock = (SELECT qteStockProduit FROM produit WHERE id = NEW.idProduit);

    IF myStock IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Produit inexistant';
    END IF;
    IF myStock < myQte THEN
        SET myMessage = CONCAT('Stock insuffisant : il reste ', myStock, ' exemplaire(s)');
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = myMessage;
    END IF;
END$$

-- Remet en stock les quantités d'une ligne supprimée
DROP TRIGGER IF EXISTS `_after_delete_LIGNEDECOMMANDE_restaurerStock`$$
CREATE TRIGGER `_after_delete_LIGNEDECOMMANDE_restaurerStock`
AFTER DELETE ON lignedecommande
FOR EACH ROW
BEGIN
    UPDATE produit
    SET qteStockProduit = qteStockProduit + COALESCE(OLD.quantiteCom, OLD.quantite, 0)
    WHERE id = OLD.idProduit;
END$$

-- Supprime les lignes d'une commande avant la commande (pas de FK en cascade)
DROP TRIGGER IF EXISTS `_before_delete_COMMANDE_supprimerLignes`$$
CREATE TRIGGER `_before_delete_COMMANDE_supprimerLignes`
BEFORE DELETE ON commande
FOR EACH ROW
BEGIN
    DELETE FROM lignedecommande WHERE idCommande = OLD.id;
END$$

DELIMITER ;
