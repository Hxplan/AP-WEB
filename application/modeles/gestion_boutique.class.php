<?php

require_once Chemins::MODELES . 'ModelePDO.class.php';

/**
 * Modèle de la boutique : hérite de ModelePDO (connexion + requêtes génériques)
 */
class GestionBoutique extends ModelePDO
{

    #region Catégories

    public static function getLesCategories()
    {
        return parent::getLesTuplesByTable("Categorie");
    }

    public static function getNbCategories()
    {
        return parent::getNbTuplesByTable("Categorie");
    }

    public static function getCategorieById($id)
    {
        return parent::getLeTupleTableById("Categorie", $id);
    }

    public static function ajouterCategorie($libelleCateg)
    {
        parent::executerRequete("INSERT INTO Categorie(libelle) VALUES(:libelle)", ['libelle' => $libelleCateg]);
    }

    public static function supprimerCategorie($libelleCateg)
    {
        parent::executerRequete("DELETE FROM Categorie WHERE libelle = :libelle", ['libelle' => $libelleCateg]);
    }

    public static function modifierCategorie($id, $libelle)
    {
        parent::executerRequete("UPDATE Categorie SET libelle = :libelle WHERE id = :id", ['id' => $id, 'libelle' => $libelle]);
    }

    #endregion

    #region Produits

    public static function getLesProduits()
    {
        return parent::getLesTuplesByTable("Produit");
    }

    public static function getNbProduits()
    {
        return parent::getNbTuplesByTable("Produit");
    }

    public static function getProduitById($idProduit)
    {
        return parent::getLeTupleTableById("Produit", $idProduit);
    }

    /**
     * Catégories avec leur nombre de produits (page d'accueil)
     */
    public static function getCategoriesAvecNbProduits()
    {
        return parent::getLesTuples(
            "SELECT C.id, C.libelle, COUNT(P.id) AS nbProduits
             FROM Categorie C LEFT JOIN Produit P ON P.idCategorie = C.id
             GROUP BY C.id, C.libelle
             ORDER BY C.id"
        );
    }

    /**
     * Derniers produits ajoutés, avec le libellé de leur catégorie
     */
    public static function getDerniersProduits($nombre)
    {
        return parent::getLesTuples(
            "SELECT P.*, C.libelle AS libelleCategorie
             FROM Produit P INNER JOIN Categorie C ON P.idCategorie = C.id
             ORDER BY P.id DESC
             LIMIT :nb",
            ['nb' => (int)$nombre]
        );
    }

    public static function getLesProduitsByCategorie($libelleCategorie)
    {
        return parent::getLesTuples(
            "SELECT P.*, C.libelle as libelleCategorie
             FROM Produit P
             INNER JOIN Categorie C ON P.idCategorie = C.id
             WHERE C.libelle = :libCateg
             LIMIT 100",
            ['libCateg' => $libelleCategorie]
        );
    }

    public static function ajouterProduit($nomProduit, $description, $prix, $image, $idCategorie, $fichier = null, $descriptionLongue = null)
    {
        parent::executerRequete(
            "INSERT INTO Produit(nom, description, prix, image, idCategorie, fichier, description_longue)
             VALUES(:nom, :description, :prix, :image, :idCategorie, :fichier, :descLongue)",
            ['nom' => $nomProduit, 'description' => $description, 'prix' => $prix, 'image' => $image,
             'idCategorie' => $idCategorie, 'fichier' => $fichier, 'descLongue' => $descriptionLongue]
        );
    }

    public static function supprimerProduit($nomProduit)
    {
        parent::executerRequete("DELETE FROM Produit WHERE nom = :nom", ['nom' => $nomProduit]);
    }

    /**
     * Supprime un produit via la PROCEDURE STOCKEE _deleteProduitById
     */
    public static function supprimerProduitById($idProduit)
    {
        parent::executerProcedure('_deleteProduitById', [(int)$idProduit]);
    }

    public static function modifierProduit($id, $nom, $description, $prix, $image, $idCategorie, $fichier = null, $descriptionLongue = null)
    {
        parent::executerRequete(
            "UPDATE Produit SET nom = :nom, description = :description,
             prix = :prix, image = :image, idCategorie = :idCategorie,
             fichier = :fichier, description_longue = :descLongue
             WHERE id = :id",
            ['id' => $id, 'nom' => $nom, 'description' => $description, 'prix' => $prix, 'image' => $image,
             'idCategorie' => $idCategorie, 'fichier' => $fichier, 'descLongue' => $descriptionLongue]
        );
    }

    #endregion

    #region Administrateurs (session + cookie)

    /**
     * Vérifie si le login et le mot de passe correspondent à un administrateur
     */
    public static function isAdminOK($login, $passe)
    {
        return parent::getLeTuple(
            "SELECT id FROM Utilisateur WHERE login = :login AND passe = :passe AND isAdmin = 1",
            ['login' => $login, 'passe' => sha1($passe)]
        ) !== false;
    }

    /**
     * Jeton de connexion automatique (cookie) : dépend du login ET du hash du mot de passe,
     * donc impossible à fabriquer sans accès à la base et invalidé si le mot de passe change
     */
    public static function getJetonAdmin($login)
    {
        $tuple = parent::getLeTuple(
            "SELECT SHA1(CONCAT(login, ':', passe)) AS jeton FROM Utilisateur WHERE login = :login AND isAdmin = 1",
            ['login' => $login]
        );
        return $tuple ? $tuple->jeton : null;
    }

    public static function isJetonAdminOK($login, $jeton)
    {
        $jetonAttendu = self::getJetonAdmin($login);
        return $jetonAttendu !== null && hash_equals($jetonAttendu, (string)$jeton);
    }

    #endregion

    #region Clients et commandes (procédures / fonctions stockées + triggers)

    public static function getClientByEmail($email)
    {
        return parent::getLeTuple("SELECT * FROM client WHERE email = :email ORDER BY id LIMIT 1", ['email' => $email]);
    }

    /**
     * Nombre de commandes d'un client (FONCTION STOCKEE _selectNbCommandesByClient_FS)
     */
    public static function getNbCommandesClient($idClient)
    {
        return (int)parent::getResultatFonction('_selectNbCommandesByClient_FS', [(int)$idClient]);
    }

    /**
     * Ajoute un client et retourne son id
     */
    public static function ajouterClient($nom, $prenom, $rue, $codePostal, $ville, $tel, $email)
    {
        parent::executerRequete(
            "INSERT INTO client (nom, prenom, rue, codePostal, ville, tel, email)
             VALUES (:nom, :prenom, :rue, :cp, :ville, :tel, :email)",
            ['nom' => $nom, 'prenom' => $prenom, 'rue' => $rue, 'cp' => (int)$codePostal,
             'ville' => $ville, 'tel' => $tel, 'email' => $email]
        );
        $id = (int)self::$pdoCnxBase->lastInsertId();
        // idClient est utilisé par les procédures existantes (_selectClients)
        parent::executerRequete("UPDATE client SET idClient = id WHERE id = :id", ['id' => $id]);
        return $id;
    }

    /**
     * Crée une commande "en attente de règlement" (PROCEDURE STOCKEE d'action avec paramètre OUT).
     * Déclenche le trigger _before_insert_COMMANDE_verifPaiement (refus si une commande n'est pas réglée).
     */
    public static function creerCommande($idClient)
    {
        parent::executerRequete("CALL _insertCommande(:idClient, @idCommande)", ['idClient' => (int)$idClient])->closeCursor();
        return (int)parent::getLeTuple("SELECT @idCommande AS id")->id;
    }

    /**
     * Ajoute un produit à une commande (PROCEDURE STOCKEE).
     * Déclenche les triggers de vérification et de décrémentation du stock.
     */
    public static function ajouterLigneCommande($idCommande, $idProduit, $quantite)
    {
        parent::executerProcedure('_insertLigneCommande', [(int)$idCommande, (int)$idProduit, (int)$quantite]);
    }

    public static function changerReglementCommande($idCommande, $enAttente)
    {
        parent::executerProcedure('_updateReglementCommande', [(int)$idCommande, $enAttente ? 1 : 0]);
    }

    /**
     * Supprime une commande (le trigger supprime les lignes et remet le stock)
     */
    public static function supprimerCommande($idCommande)
    {
        parent::executerProcedure('_deleteCommande', [(int)$idCommande]);
    }

    /**
     * Total d'une commande (FONCTION STOCKEE _getTotalCommande)
     */
    public static function getTotalCommande($idCommande)
    {
        return (float)parent::getResultatFonction('_getTotalCommande', [(int)$idCommande]);
    }

    #endregion

    #region Statistiques visiteurs

    public static function enregistrerVisite($page = 'index')
    {
        $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown';
        parent::executerRequete("INSERT INTO visite (ip, page, date_visite) VALUES (:ip, :page, NOW())", ['ip' => $ip, 'page' => $page]);
    }

    public static function getVisitesParJour($nbJours = 7)
    {
        return parent::getLesTuples(
            "SELECT DATE(date_visite) as jour, COUNT(*) as nb
             FROM visite
             WHERE date_visite >= DATE_SUB(NOW(), INTERVAL :nb DAY)
             GROUP BY DATE(date_visite)
             ORDER BY jour ASC",
            ['nb' => (int)$nbJours]
        );
    }

    public static function getVisitesToday()
    {
        return parent::getLeTuple("SELECT COUNT(*) as nb FROM visite WHERE DATE(date_visite) = CURDATE()")->nb;
    }

    public static function getVisitesTotal()
    {
        return parent::getLeTuple("SELECT COUNT(*) as nb FROM visite")->nb;
    }

    public static function getVisiteursUniques()
    {
        return parent::getLeTuple("SELECT COUNT(DISTINCT ip) as nb FROM visite")->nb;
    }

    #endregion
}
?>
