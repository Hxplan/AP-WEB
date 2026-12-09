<section class="categories-bar">
    <div class="container">
        <div class="cat-header">
            <h2>Categories</h2>
            <span class="cat-line"></span>
        </div>
        <nav class="cat-nav">
            <?php
            $catIcons = [
                'Scripts' => 'uil-file-alt',
                'Tools' => 'uil-wrench',
                'Logiciels' => 'uil-desktop'
            ];
            foreach (VariablesGlobales::$lesCategories as $uneCategorie) {
                $icon = isset($catIcons[$uneCategorie->libelle]) ? $catIcons[$uneCategorie->libelle] : 'uil-folder';
            ?>
            <a class="cat-card" href="index.php?controleur=Produits&action=afficher&categorie=<?php echo $uneCategorie->libelle; ?>">
                <i class="uil <?php echo $icon; ?>"></i>
                <span><?php echo $uneCategorie->libelle; ?></span>
                <i class="uil uil-arrow-right cat-arrow"></i>
            </a>
            <?php } ?>
        </nav>
    </div>
</section>
