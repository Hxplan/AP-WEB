<?php

/**
 * Page d'accueil : prépare les données puis affiche la vue (la vue n'appelle pas le modèle)
 */
class ControleurAccueil
{
    public function __construct()
    {
    }

    public function afficher()
    {
        $nbProduits = GestionBoutique::getNbProduits();
        $nbCategories = GestionBoutique::getNbCategories();
        $lesCategories = GestionBoutique::getCategoriesAvecNbProduits();
        $lesNouveautes = GestionBoutique::getDerniersProduits(4);
        require Chemins::VUES . 'v_accueil.inc.php';
    }
}
?>
