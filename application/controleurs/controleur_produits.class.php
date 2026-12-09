<?php

class ControleurProduits
{
    public function __construct()
    {
    }

    public function afficher()
    {
        $libelleCategorie = isset($_REQUEST['categorie']) ? $_REQUEST['categorie'] : '';

        VariablesGlobales::$libelleCategorie = $libelleCategorie;
        VariablesGlobales::$lesProduits = GestionBoutique::getLesProduitsByCategorie($libelleCategorie);
        VariablesGlobales::$lesCategories = GestionBoutique::getLesCategories();

        if (empty($libelleCategorie) || empty(VariablesGlobales::$lesProduits)) {
            require Chemins::VUES . 'v_erreur404.inc.php';
        } else {
            require Chemins::VUES_PERMANENTES . 'v_produits.inc.php';
        }
    }
}
