<?php

/**
 * Classe mère d'accès à la base de données (PDO).
 * Factorise la connexion et les requêtes génériques ; les classes métier en héritent.
 */
abstract class ModelePDO
{
    #region Champs statiques

    protected static $pdoCnxBase = null;
    protected static $pdoStResults = null;
    protected static $requete = "";
    protected static $resultat = null;

    #endregion

    #region Connexion

    /**
     * Ouvre la connexion PDO (une seule fois par requête HTTP)
     */
    public static function seConnecter()
    {
        if (!isset(self::$pdoCnxBase)) {
            try {
                self::$pdoCnxBase = new PDO('mysql:host=' . MysqlConfig::$SERVEUR . ';dbname=' .
                    MysqlConfig::$BASE, MysqlConfig::$UTILISATEUR, MysqlConfig::$MOT_DE_PASSE);

                self::$pdoCnxBase->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$pdoCnxBase->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
                self::$pdoCnxBase->query("SET CHARACTER SET utf8");
            } catch (Exception $e) {
                echo 'Erreur : ' . $e->getMessage() . '<br />';
                echo 'Code : ' . $e->getCode();
            }
        }
    }

    public static function seDeconnecter()
    {
        self::$pdoCnxBase = null;
    }

    #endregion

    #region Requêtes génériques (factorisation)

    /**
     * Prépare et exécute une requête paramétrée
     * @param string $requete Requête SQL avec marqueurs :nom
     * @param array $parametres Tableau ['nom' => valeur]
     * @return PDOStatement
     */
    protected static function executerRequete($requete, array $parametres = [])
    {
        self::seConnecter();
        self::$requete = $requete;
        self::$pdoStResults = self::$pdoCnxBase->prepare($requete);
        foreach ($parametres as $nom => $valeur) {
            self::$pdoStResults->bindValue($nom, $valeur, is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        self::$pdoStResults->execute();
        return self::$pdoStResults;
    }

    /**
     * Retourne tous les tuples d'une requête SELECT paramétrée
     */
    protected static function getLesTuples($requete, array $parametres = [])
    {
        self::$resultat = self::executerRequete($requete, $parametres)->fetchAll();
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }

    /**
     * Retourne le premier tuple d'une requête SELECT paramétrée (false si aucun)
     */
    protected static function getLeTuple($requete, array $parametres = [])
    {
        self::$resultat = self::executerRequete($requete, $parametres)->fetch();
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }

    protected static function getLesTuplesByTable($table)
    {
        return self::getLesTuples("SELECT * FROM $table");
    }

    public static function getLeTupleTableById($table, $id)
    {
        return self::getLeTuple("SELECT * FROM $table WHERE id = :id", ['id' => $id]);
    }

    protected static function getNbTuplesByTable($table)
    {
        return self::getLeTuple("SELECT COUNT(*) AS nbTuples FROM $table")->nbTuples;
    }

    #endregion

    #region Procédures et fonctions stockées

    /**
     * Construit "CALL nomProcedure(:p0, :p1, ...)" et les paramètres associés
     */
    private static function construireAppel($nom, array $valeurs)
    {
        $marqueurs = [];
        $parametres = [];
        foreach (array_values($valeurs) as $i => $valeur) {
            $marqueurs[] = ":p$i";
            $parametres["p$i"] = $valeur;
        }
        return [$nom . '(' . implode(', ', $marqueurs) . ')', $parametres];
    }

    /**
     * Appelle une PROCEDURE STOCKEE de consultation et retourne ses tuples
     */
    protected static function getLesTuplesProcedure($nomProcedure, array $valeurs = [])
    {
        [$appel, $parametres] = self::construireAppel($nomProcedure, $valeurs);
        return self::getLesTuples("CALL $appel", $parametres);
    }

    /**
     * Appelle une PROCEDURE STOCKEE d'action
     */
    protected static function executerProcedure($nomProcedure, array $valeurs = [])
    {
        [$appel, $parametres] = self::construireAppel($nomProcedure, $valeurs);
        self::executerRequete("CALL $appel", $parametres)->closeCursor();
    }

    /**
     * Appelle une FONCTION STOCKEE et retourne sa valeur
     */
    protected static function getResultatFonction($nomFonction, array $valeurs = [])
    {
        [$appel, $parametres] = self::construireAppel($nomFonction, $valeurs);
        return self::getLeTuple("SELECT $appel AS resultat", $parametres)->resultat;
    }

    /**
     * Message lisible d'une erreur SQL (ex : message SIGNAL d'un trigger)
     */
    public static function getMessageErreur(PDOException $e)
    {
        return $e->errorInfo[2] ?? $e->getMessage();
    }

    #endregion
}
?>
