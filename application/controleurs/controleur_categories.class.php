<?php
class ControleurCategories
{
    public function __construct()
    {
    }
    public function afficher()
    {
        VariablesGlobales::$lesCategories = GestionBoutique::getLesCategories();
    }
}
