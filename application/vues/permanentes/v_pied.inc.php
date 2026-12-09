<footer>
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-brand">
                <a href="index.php?controleur=Admin&action=afficherIndex" class="footer-logo" title="Administration">
                    <i class="uil uil-code-branch"></i>
                    <span>La Boutique</span><span class="logo-accent">Du Code</span>
                </a>
                <p class="footer-tagline">Scripts, outils et logiciels premium conçus pour les développeurs exigeants qui veulent repousser leurs limites.</p>
            </div>
            <div class="footer-links">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="index.php"><i class="uil uil-home-alt"></i> Accueil</a></li>
                    <li><a href="index.php?controleur=Contact&action=afficher"><i class="uil uil-envelope"></i> Contact</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Catégories</h4>
                <ul>
                    <?php if (!empty(VariablesGlobales::$lesCategories)) {
                        foreach (VariablesGlobales::$lesCategories as $cat) { ?>
                    <li><a href="index.php?controleur=Produits&action=afficher&categorie=<?php echo $cat->libelle; ?>"><?php echo $cat->libelle; ?></a></li>
                    <?php }
                    } ?>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> La Boutique Du Code &mdash; AP | PHP Objet</p>
        </div>
    </div>
</footer>

<?php require Chemins::VUES_PERMANENTES . 'v_resume_panier.inc.php'; ?>

</body>
</html>
