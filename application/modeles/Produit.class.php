<?php
class Produit
{
    private $image;
    private $editeur;
    private $nom;
    private $categorie;
    private $prix;

    public function __construct($image, $editeur, $nom, $categorie, $prix)
    {
        $this->image = $image;
        $this->editeur = $editeur;
        $this->nom = $nom;
        $this->categorie = $categorie;
        $this->prix = $prix;
    }

    public function getImage() { return $this->image; }
    public function getEditeur() { return $this->editeur; }
    public function getNom() { return $this->nom; }
    public function getCategorie() { return $this->categorie; }
    public function getPrix() { return $this->prix; }
}
?>
