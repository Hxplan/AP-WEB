<?php

require_once Chemins::MODELES . 'Panier.class.php';

/**
 * Contrôleur du panier : toutes les actions répondent en JSON (appels Ajax, paramètre ajax=1)
 * URL : index.php?controleur=Panier&action=xxx&ajax=1
 */
class ControleurPanier
{
    private $panier;

    public function __construct()
    {
        $this->panier = new Panier();
    }

    #region Gestion du panier

    public function afficher()
    {
        $this->repondreAvecPanier();
    }

    public function ajouter()
    {
        $quantite = isset($_POST['quantite']) ? (int)$_POST['quantite'] : 1;
        if (!$this->panier->ajouterProduit($_POST['id'] ?? 0, $quantite)) {
            $this->repondreAvecPanier('Produit introuvable', false);
            return;
        }
        $this->repondreAvecPanier();
    }

    public function modifier()
    {
        $this->panier->modifierQuantite($_POST['id'] ?? 0, $_POST['quantite'] ?? 0);
        $this->repondreAvecPanier();
    }

    public function retirer()
    {
        $this->panier->retirerProduit($_POST['id'] ?? 0);
        $this->repondreAvecPanier();
    }

    public function vider()
    {
        $this->panier->vider();
        $this->repondreAvecPanier();
    }

    #endregion

    #region Commande

    /**
     * Vérifie (Ajax) si un email correspond déjà à un client.
     * Ne renvoie aucune donnée personnelle : seulement l'existence et le nombre de commandes.
     */
    public function verifierClient()
    {
        $email = trim($_GET['email'] ?? '');
        $client = filter_var($email, FILTER_VALIDATE_EMAIL) ? GestionBoutique::getClientByEmail($email) : false;
        $this->repondreJson([
            'existe' => $client !== false,
            'nbCommandes' => $client ? GestionBoutique::getNbCommandesClient($client->id) : 0,
        ]);
    }

    /**
     * Enregistre la commande du panier :
     *  - _insertCommande        -> trigger _before_insert_COMMANDE_verifPaiement (commande non réglée = refus)
     *  - _insertLigneCommande   -> triggers verifStock + updateQteStockProduit
     *  - _getTotalCommande      -> fonction stockée
     */
    public function commander()
    {
        if ($this->panier->estVide()) {
            $this->repondreJson(['ok' => false, 'message' => 'Votre panier est vide.']);
            return;
        }

        $client = $this->lireClient();
        $erreurs = $this->validerClient($client);
        if ($erreurs) {
            $this->repondreJson(['ok' => false, 'message' => 'Vérifiez le formulaire.', 'erreurs' => $erreurs]);
            return;
        }

        try {
            $clientExistant = GestionBoutique::getClientByEmail($client['email']);
            $idClient = $clientExistant
                ? (int)$clientExistant->id
                : GestionBoutique::ajouterClient($client['nom'], $client['prenom'], $client['rue'], $client['codePostal'],
                                                 $client['ville'], $client['tel'], $client['email']);
            $idCommande = GestionBoutique::creerCommande($idClient);
        } catch (PDOException $e) {
            $this->repondreJson(['ok' => false, 'message' => GestionBoutique::getMessageErreur($e)]);
            return;
        }

        try {
            foreach ($this->panier->getQuantites() as $idProduit => $quantite) {
                GestionBoutique::ajouterLigneCommande($idCommande, $idProduit, $quantite);
            }
        } catch (PDOException $e) {
            // Annule la commande incomplète : le trigger remet en stock les lignes déjà ajoutées
            GestionBoutique::supprimerCommande($idCommande);
            $this->repondreJson(['ok' => false, 'message' => GestionBoutique::getMessageErreur($e)]);
            return;
        }

        $total = GestionBoutique::getTotalCommande($idCommande);
        $gratuite = $total == 0;
        if ($gratuite) {
            GestionBoutique::changerReglementCommande($idCommande, false);
        }

        $liens = array_map(function ($ligne) {
            return ['nom' => $ligne['nom'], 'fichier' => $ligne['fichier']];
        }, $this->panier->getLignes());
        $this->panier->vider();

        $this->repondreJson([
            'ok' => true,
            'idCommande' => $idCommande,
            'total' => $total,
            'message' => $gratuite
                ? "Commande n°$idCommande : vos produits gratuits sont disponibles !"
                : "Commande n°$idCommande de " . number_format($total, 2, ',', ' ') . " € enregistrée, en attente de règlement.",
            'liens' => $liens,
            'nbArticles' => 0,
        ]);
    }

    private function lireClient()
    {
        $champs = ['nom', 'prenom', 'email', 'rue', 'codePostal', 'ville', 'tel'];
        $client = [];
        foreach ($champs as $champ) {
            $client[$champ] = trim($_POST[$champ] ?? '');
        }
        return $client;
    }

    /**
     * Contrôles de saisie côté serveur (les mêmes regex qu'en JavaScript)
     * @return array [champ => message]
     */
    private function validerClient(array $client)
    {
        $erreurs = [];
        if (!preg_match("/^[\p{L}][\p{L}' -]{1,29}$/u", $client['nom'])) $erreurs['nom'] = 'Nom invalide';
        if (!preg_match("/^[\p{L}][\p{L}' -]{1,29}$/u", $client['prenom'])) $erreurs['prenom'] = 'Prénom invalide';
        if (!filter_var($client['email'], FILTER_VALIDATE_EMAIL) || strlen($client['email']) > 50) $erreurs['email'] = 'Email invalide';
        if ($client['rue'] === '' || mb_strlen($client['rue']) > 255) $erreurs['rue'] = 'Adresse obligatoire';
        if (!preg_match('/^\d{5}$/', $client['codePostal'])) $erreurs['codePostal'] = '5 chiffres';
        if ($client['ville'] === '' || mb_strlen($client['ville']) > 255) $erreurs['ville'] = 'Ville obligatoire';
        if (!preg_match('/^0[1-9](\s?\d{2}){4}$/', $client['tel'])) $erreurs['tel'] = 'Téléphone invalide (ex : 06 12 34 56 78)';
        return $erreurs;
    }

    #endregion

    #region Réponses JSON

    private function repondreAvecPanier($message = null, $ok = true)
    {
        $this->repondreJson([
            'ok' => $ok,
            'message' => $message,
            'lignes' => $this->panier->getLignes(),
            'total' => $this->panier->getTotal(),
            'nbArticles' => $this->panier->getNbArticles(),
        ]);
    }

    private function repondreJson(array $donnees)
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($donnees);
    }

    #endregion
}
?>
