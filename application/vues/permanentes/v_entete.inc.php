<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <title>La Boutique Du Code</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="La Boutique Du Code — Scripts, outils et logiciels premium pour développeurs.">
    <script>
        // Avant tout CSS : thème sauvegardé appliqué tout de suite (pas de flash ni de transition au changement de page)
        try { var theme = localStorage.getItem('theme'); if (theme) document.documentElement.setAttribute('data-theme', theme); } catch (e) {}
        // backdrop-filter:url(#svg) n'est rendu que par Chromium : les autres gardent le verre sans déformation
        if (window.chrome) document.documentElement.classList.add('lg-refraction');
    </script>
    <?php // ?v=date de modification : le navigateur recharge le fichier dès qu'il change (pas de vieux cache)
          $version = function ($fichier) { return $fichier . '?v=' . @filemtime($fichier); }; ?>
    <link href="<?php echo $version(Chemins::STYLES . 'style.css'); ?>" rel="stylesheet">
    <link href="<?php echo $version(Chemins::STYLES . 'styleform.css'); ?>" rel="stylesheet">
    <link href="<?php echo $version(Chemins::STYLES . 'liquid.css'); ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/solid.css">
    <script src="<?php echo $version(Chemins::JS . 'theme-toggle.js'); ?>" defer></script>
    <script src="<?php echo $version(Chemins::JS . 'produit-modal.js'); ?>" defer></script>
    <script src="<?php echo $version(Chemins::JS . 'refraction.js'); ?>" defer></script>
    <script src="<?php echo $version(Chemins::JS . 'tore.js'); ?>" defer></script>
</head>
<body>

<header>
    <div class="header-inner">
        <a class="logo" href="index.php">
            <i class="uil uil-code-branch"></i>
            <span>La Boutique</span><span class="logo-accent">Du Code</span>
        </a>
        <nav id="menu_haut">
            <ul>
                <li><a href="index.php"><i class="uil uil-home-alt"></i> <span>Accueil</span></a></li>
                <li><a href="index.php?controleur=Contact&action=afficher"><i class="uil uil-envelope"></i> <span>Contact</span></a></li>
            </ul>
        </nav>
        <button class="theme-toggle" id="themeToggle" title="Changer de thème">
            <i class="uil uil-sun theme-icon-light"></i>
            <i class="uil uil-moon theme-icon-dark"></i>
        </button>
        <a class="cart-btn" href="#" title="Panier">
            <i class="uil uil-shopping-cart"></i>
            <span class="cart-count">0</span>
        </a>
    </div>
</header>
