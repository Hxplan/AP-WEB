<?php

/**
 * Panier stocké en session : [idProduit => quantité].
 * Les prix sont toujours relus en base (jamais fournis par le navigateur).
 */
class Panier
{
    const QUANTITE_MAX = 99;

    public function __construct()
    {
        if (!isset($_SESSION['panier']) || !is_array($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }
    }

    /**
     * Ajoute un produit (cumule la quantité s'il est déjà dans le panier)
     * @return bool false si le produit n'existe pas
     */
    public function ajouterProduit($idProduit, $quantite = 1)
    {
        $idProduit = (int)$idProduit;
        if ($quantite < 1 || !GestionBoutique::getProduitById($idProduit)) {
            return false;
        }
        $actuelle = $_SESSION['panier'][$idProduit] ?? 0;
        $_SESSION['panier'][$idProduit] = min(self::QUANTITE_MAX, $actuelle + (int)$quantite);
        return true;
    }

    /**
     * Fixe la quantité d'un produit (0 ou moins = retrait)
     */
    public function modifierQuantite($idProduit, $quantite)
    {
        $idProduit = (int)$idProduit;
        if (!isset($_SESSION['panier'][$idProduit])) {
            return;
        }
        if ((int)$quantite <= 0) {
            $this->retirerProduit($idProduit);
        } else {
            $_SESSION['panier'][$idProduit] = min(self::QUANTITE_MAX, (int)$quantite);
        }
    }

    public function retirerProduit($idProduit)
    {
        unset($_SESSION['panier'][(int)$idProduit]);
    }

    public function vider()
    {
        $_SESSION['panier'] = [];
    }

    public function estVide()
    {
        return count($_SESSION['panier']) === 0;
    }

    /**
     * Nombre total d'articles (somme des quantités)
     */
    public function getNbArticles()
    {
        return array_sum($_SESSION['panier']);
    }

    /**
     * @return array [idProduit => quantité]
     */
    public function getQuantites()
    {
        return $_SESSION['panier'];
    }

    /**
     * Lignes détaillées du panier (produit lu en base + quantité + sous-total).
     * Un produit supprimé de la base entre-temps est retiré du panier.
     */
    public function getLignes()
    {
        $lignes = [];
        foreach ($_SESSION['panier'] as $idProduit => $quantite) {
            $produit = GestionBoutique::getProduitById($idProduit);
            if (!$produit) {
                $this->retirerProduit($idProduit);
                continue;
            }
            $lignes[] = [
                'id' => (int)$produit->id,
                'nom' => $produit->nom,
                'prix' => (float)$produit->prix,
                'quantite' => $quantite,
                'sousTotal' => round((float)$produit->prix * $quantite, 2),
                'fichier' => $produit->fichier,
            ];
        }
        return $lignes;
    }

    public function getTotal()
    {
        return round(array_sum(array_column($this->getLignes(), 'sousTotal')), 2);
    }
}
?>
