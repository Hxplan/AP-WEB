<?php

session_start();
ob_start();

require_once 'configs/chemins.class.php';
require_once Chemins::CONFIGS . 'mysql_config.class.php';
require_once Chemins::MODELES . 'gestion_boutique.class.php';
require_once Chemins::CONFIGS . 'variables_globales.class.php';

// Appel Ajax (ex : panier) : réponse JSON seule, sans entête ni pied de page
$estAjax = isset($_REQUEST['ajax']);

require_once Chemins::CONTROLEURS . 'controleur_categories.class.php';
$controleurCategories = new ControleurCategories();
$controleurCategories->afficher();

// Track visit
$page = isset($_REQUEST['controleur']) ? $_REQUEST['controleur'] : 'accueil';
if (!$estAjax)
    GestionBoutique::enregistrerVisite($page);

// Reconnexion automatique via cookie : le jeton doit correspondre au login ET au mot de passe en base
if (!isset($_SESSION['login_admin']) && isset($_COOKIE['login_admin'], $_COOKIE['jeton_admin'])
    && GestionBoutique::isJetonAdminOK($_COOKIE['login_admin'], $_COOKIE['jeton_admin']))
    $_SESSION['login_admin'] = $_COOKIE['login_admin'];

if (!$estAjax)
    require Chemins::VUES_PERMANENTES . 'v_entete.inc.php';

if (!isset($_REQUEST['controleur'])) {
    require_once Chemins::CONTROLEURS . 'controleur_accueil.class.php';
    (new ControleurAccueil())->afficher();
} else {
    // Index réduit : seuls les contrôleurs / actions existants sont acceptés
    $nomControleur = preg_replace('/[^A-Za-z]/', '', $_REQUEST['controleur']);
    $classeControleur = 'Controleur' . $nomControleur;
    $fichierControleur = Chemins::CONTROLEURS . 'controleur_' . strtolower($nomControleur) . '.class.php';
    $action = $_REQUEST['action'] ?? '';

    if (is_file($fichierControleur)) {
        require_once $fichierControleur;
    }
    $objetControleur = class_exists($classeControleur) ? new $classeControleur() : null;
    if ($objetControleur && $action !== '' && is_callable([$objetControleur, $action])) {
        $objetControleur->$action();
    } else {
        require Chemins::VUES . 'v_erreur404.inc.php';
    }
}

if (!$estAjax)
    require Chemins::VUES_PERMANENTES . 'v_pied.inc.php';

?>
