<?php

class ControleurAdmin
{
    public function __construct()
    {
    }

    #region Préparation des vues (MVC : seules ces méthodes interrogent le modèle)

    /**
     * Tableau de bord : statistiques produits, catégories et visites
     */
    private function vueIndex()
    {
        $nbProduits = GestionBoutique::getNbProduits();
        $nbCategories = GestionBoutique::getNbCategories();
        $lesCategories = GestionBoutique::getLesCategories();
        $visitesToday = GestionBoutique::getVisitesToday();
        $visitesTotal = GestionBoutique::getVisitesTotal();
        $visiteursUniques = GestionBoutique::getVisiteursUniques();
        $visitesParJour = GestionBoutique::getVisitesParJour(7);
        $produitsParCategorie = [];
        foreach ($lesCategories as $cat) {
            $produitsParCategorie[$cat->libelle] = GestionBoutique::getLesProduitsByCategorie($cat->libelle);
        }
        require Chemins::VUES_ADMIN . 'v_index_admin.inc.php';
    }

    private function vueCategories($messageCategorie = null)
    {
        $lesCategories = GestionBoutique::getLesCategories();
        require Chemins::VUES_ADMIN . 'v_gestion_categories.inc.php';
    }

    private function vueProduits($messageProduit = null)
    {
        $lesCategories = GestionBoutique::getLesCategories();
        $lesProduits = GestionBoutique::getLesProduits();
        require Chemins::VUES_ADMIN . 'v_gestion_produits.inc.php';
    }

    #endregion

    public function afficherIndex()
    {
        if (isset($_SESSION['login_admin'])) {
            $this->checkHerokuNotice();
            $this->vueIndex();
        } else {
            require Chemins::VUES_ADMIN . 'v_connexion.inc.php';
        }
    }

    public function verifierConnexion()
    {
        if (GestionBoutique::isAdminOK($_POST['login'], $_POST['passe'])) {
            $_SESSION['login_admin'] = $_POST['login'];

            if (isset($_POST['connexion_auto'])) {
                // Le login seul ne suffit pas : le jeton est vérifié en base à chaque reconnexion
                $expiration = time() + 7 * 24 * 3600;
                setcookie('login_admin', $_POST['login'], $expiration, "", "", false, true);
                setcookie('jeton_admin', GestionBoutique::getJetonAdmin($_POST['login']), $expiration, "", "", false, true);
            }

            $this->vueIndex();
        } else {
            require Chemins::VUES_ADMIN . 'v_acces_interdit.inc.php';
        }
    }

    public function seDeconnecter()
    {
        $_SESSION = array();
        session_destroy();
        setcookie('login_admin', '', time() - 3600);
        setcookie('jeton_admin', '', time() - 3600);
        header('Location: index.php');
        exit;
    }

    public function afficherGestionCategories()
    {
        if (isset($_SESSION['login_admin'])) {
            $this->vueCategories($messageCategorie ?? null);
        } else {
            require Chemins::VUES_ADMIN . 'v_acces_interdit.inc.php';
        }
    }

    public function ajouterCategorie()
    {
        if (isset($_SESSION['login_admin'])) {
            $libelleCategorie = $_POST['libelleCategorie'];
            GestionBoutique::ajouterCategorie($libelleCategorie);
            $messageCategorie = "Catégorie '$libelleCategorie' ajoutée avec succès.";
            $this->vueCategories($messageCategorie ?? null);
        } else {
            require Chemins::VUES_ADMIN . 'v_acces_interdit.inc.php';
        }
    }

    public function supprimerCategorie()
    {
        if (isset($_SESSION['login_admin'])) {
            $libelleCategorie = $_REQUEST['libelle'];
            GestionBoutique::supprimerCategorie($libelleCategorie);
            $messageCategorie = "Catégorie '$libelleCategorie' supprimée.";
            $this->vueCategories($messageCategorie ?? null);
        } else {
            require Chemins::VUES_ADMIN . 'v_acces_interdit.inc.php';
        }
    }

    public function modifierCategorie()
    {
        if (isset($_SESSION['login_admin'])) {
            $id = $_POST['idCategorie'];
            $libelle = $_POST['libelleCategorie'];
            GestionBoutique::modifierCategorie($id, $libelle);
            $messageCategorie = "Catégorie '$libelle' modifiée avec succès.";
            $this->vueCategories($messageCategorie ?? null);
        } else {
            require Chemins::VUES_ADMIN . 'v_acces_interdit.inc.php';
        }
    }

    public function afficherGestionProduits()
    {
        if (isset($_SESSION['login_admin'])) {
            $this->checkHerokuNotice();
            $this->vueProduits($messageProduit ?? null);
        } else {
            require Chemins::VUES_ADMIN . 'v_acces_interdit.inc.php';
        }
    }

    public function ajouterProduit()
    {
        if (isset($_SESSION['login_admin'])) {
            $nomProduit = $_POST['nomProduit'];
            $description = $_POST['descriptionProduit'];
            $prix = $_POST['prixProduit'];
            $image = $_POST['imageProduit'];
            $idCategorie = $_POST['idCategorie'];
            $descriptionLongue = isset($_POST['descriptionLongue']) ? $_POST['descriptionLongue'] : null;

            // File upload or Link
            $fichier = !empty($_POST['lienProduit']) ? $_POST['lienProduit'] : null;
            $resUpload = $this->handleFileUpload($_FILES['fichierProduit'], $idCategorie);
            if (is_array($resUpload)) {
                $errorMsg = $resUpload['error'];
            } else if ($resUpload !== null) {
                $fichier = $resUpload;
            }

            // Image upload
            if (isset($_FILES['imageUpload']) && $_FILES['imageUpload']['error'] === UPLOAD_ERR_OK) {
                $image = $this->handleImageUpload($_FILES['imageUpload'], $idCategorie);
            }

            GestionBoutique::ajouterProduit($nomProduit, $description, $prix, $image, $idCategorie, $fichier, $descriptionLongue);
            
            if (isset($errorMsg)) {
                $messageProduit = "⚠️ Produit ajouté MAIS le fichier a échoué : $errorMsg";
            } else {
                $messageProduit = "✅ Produit '$nomProduit' ajouté avec succès.";
            }
            $this->vueProduits($messageProduit ?? null);
        } else {
            require Chemins::VUES_ADMIN . 'v_acces_interdit.inc.php';
        }
    }

    public function modifierProduit()
    {
        if (isset($_SESSION['login_admin'])) {
            $id = $_POST['idProduit'];
            $nom = $_POST['nomProduit'];
            $description = $_POST['descriptionProduit'];
            $prix = $_POST['prixProduit'];
            $image = $_POST['imageProduit'];
            $idCategorie = $_POST['idCategorie'];
            $descriptionLongue = isset($_POST['descriptionLongue']) ? $_POST['descriptionLongue'] : null;

            // File upload or Link
            $existingProduct = GestionBoutique::getProduitById($id);
            $fichier = $existingProduct ? $existingProduct->fichier : null;
            
            // If manual link is provided, it takes priority over existing file
            if (!empty($_POST['lienProduit'])) {
                $fichier = $_POST['lienProduit'];
            }
            
            $resUpload = $this->handleFileUpload($_FILES['fichierProduit'], $idCategorie);
            if (is_array($resUpload)) {
                $errorMsg = $resUpload['error'];
            } else if ($resUpload !== null) {
                $fichier = $resUpload;
            }

            // Image upload
            $image = $existingProduct ? $existingProduct->image : $_POST['imageProduit'];
            if (isset($_FILES['imageUpload']) && $_FILES['imageUpload']['error'] === UPLOAD_ERR_OK) {
                $image = $this->handleImageUpload($_FILES['imageUpload'], $idCategorie);
            }

            GestionBoutique::modifierProduit($id, $nom, $description, $prix, $image, $idCategorie, $fichier, $descriptionLongue);
            
            if (isset($errorMsg)) {
                $messageProduit = "⚠️ Produit modifié MAIS l'upload a échoué : $errorMsg";
            } else {
                $messageProduit = "✅ Produit '$nom' modifié avec succès.";
            }

            $this->vueProduits($messageProduit ?? null);
        } else {
            require Chemins::VUES_ADMIN . 'v_acces_interdit.inc.php';
        }
    }

    public function supprimerProduit()
    {
        if (isset($_SESSION['login_admin'])) {
            $idProduit = $_REQUEST['id'];
            $produit = GestionBoutique::getProduitById($idProduit);
            $nomProduit = $produit ? $produit->nom : '?';
            GestionBoutique::supprimerProduitById($idProduit);
            $messageProduit = "Produit '$nomProduit' supprimé.";
            $this->vueProduits($messageProduit ?? null);
        } else {
            require Chemins::VUES_ADMIN . 'v_acces_interdit.inc.php';
        }
    }

    /**
     * Handle file upload for products
     */
    private function handleFileUpload($file, $idCategorie)
    {
        if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $msg = "Erreur PHP " . $file['error'];
            if ($file['error'] === 1 || $file['error'] === 2) $msg = "Le fichier est trop volumineux pour le serveur (max 1024Mo).";
            return ['error' => $msg];
        }

        $uploadDir = 'public/uploads/produits/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $safeName = uniqid('file_') . '.' . $ext;
        $dest = $uploadDir . $safeName;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return $safeName;
        }
        return ['error' => "Impossible de déplacer le fichier vers le dossier final."];
    }

    /**
     * Handle image upload for products
     */
    private function handleImageUpload($file, $idCategorie)
    {
        // Get category name for folder
        $cat = GestionBoutique::getCategorieById($idCategorie);
        $catName = $cat ? strtolower($cat->libelle) : 'misc';

        $uploadDir = 'public/images/produits/' . $catName . '/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $safeName = uniqid('img_') . '.' . $ext;
        $dest = $uploadDir . $safeName;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return $safeName;
        }
        return $file['name'];
    }

    /**
     * Check if running on Heroku and set a notice for the user
     */
    private function checkHerokuNotice()
    {
        if (getenv('DYNO')) {
            $GLOBALS['heroku_notice'] = "💡 **Note sur l'hébergement Heroku :** Le système de fichiers est temporaire. Pour que vos images et fichiers restent accessibles, utilisez des **liens externes** (Imgur, Google Drive, etc.) dans les champs prévus à cet effet plutôt que de les uploader directement.";
        }
    }
}
