<?php
    // Données préparées par ControleurAccueil::afficher() : $nbProduits, $nbCategories, $lesCategories, $lesNouveautes
    $iconesCategories = ['Scripts' => 'uil-file-alt', 'Tools' => 'uil-wrench', 'Logiciels' => 'uil-desktop'];
    $urlCategorie = function ($libelle) { return 'index.php?controleur=Produits&action=afficher&categorie=' . urlencode($libelle); };
?>
<section class="accueil-hero">
    <div class="accueil-hero-texte">
        <span class="hero-label"><i class="uil uil-bolt-alt"></i> <?php echo $nbProduits; ?> outils prêts à l'emploi</span>
        <h1 class="accueil-titre">Le code dont vous avez besoin,<br><span>déjà écrit.</span></h1>
        <p class="accueil-desc">Scripts, outils et logiciels testés en production. Téléchargez, intégrez, livrez.</p>
        <div class="accueil-actions">
            <a href="<?php echo $urlCategorie('Scripts'); ?>" class="btn-main">Parcourir le catalogue</a>
            <a href="#categories" class="btn-verre">Voir les catégories</a>
        </div>
        <div class="hero-stats">
            <div class="stat"><strong><?php echo $nbProduits; ?></strong><span>Produits</span></div>
            <div class="stat"><strong><?php echo $nbCategories; ?></strong><span>Catégories</span></div>
            <div class="stat"><strong>24/7</strong><span>Support</span></div>
        </div>
    </div>

    <div class="accueil-hero-visuel" aria-hidden="true">
        <div class="tore"><canvas id="toreCanvas"></canvas></div>
    </div>
</section>

<section class="accueil-section" id="categories">
    <div class="accueil-section-tete">
        <h2>Catégories</h2>
    </div>
    <div class="cats-accueil">
        <?php foreach ($lesCategories as $uneCategorie) {
            $icone = $iconesCategories[$uneCategorie->libelle] ?? 'uil-folder'; ?>
        <a class="cat-accueil" href="<?php echo $urlCategorie($uneCategorie->libelle); ?>">
            <span class="cat-accueil-icone"><i class="uil <?php echo $icone; ?>"></i></span>
            <h3><?php echo htmlspecialchars($uneCategorie->libelle); ?></h3>
            <p><?php echo $uneCategorie->nbProduits; ?> produit(s)</p>
            <span class="cat-accueil-fleche">Explorer <i class="uil uil-arrow-right"></i></span>
        </a>
        <?php } ?>
    </div>
</section>

<section class="accueil-section">
    <div class="accueil-section-tete">
        <h2>Derniers ajouts</h2>
        <a class="lien-tout" href="<?php echo $urlCategorie('Scripts'); ?>">Tout voir <i class="uil uil-arrow-right"></i></a>
    </div>
    <div class="products-grid">
        <?php foreach ($lesNouveautes as $unProduit) {
            $image = $unProduit->image;
            $estUrl = !empty($image) && preg_match('#^https?://#', $image);
            $cheminImage = $estUrl ? $image : 'public/images/produits/' . strtolower($unProduit->libelleCategorie) . '/' . $image;
            $aImage = !empty($image) && ($estUrl || is_file($cheminImage)); ?>
        <a class="product-card" href="<?php echo $urlCategorie($unProduit->libelleCategorie); ?>"
           data-id="<?php echo $unProduit->id; ?>" data-nom="<?php echo htmlspecialchars($unProduit->nom ?? '', ENT_QUOTES); ?>">
            <?php if ($aImage) { ?>
            <div class="product-img" style="background-image:url('<?php echo htmlspecialchars($cheminImage, ENT_QUOTES); ?>');"></div>
            <?php } else { ?>
            <div class="product-img product-img-default"><i class="uil uil-box"></i></div>
            <?php } ?>
            <div class="product-body">
                <span class="product-cat"><?php echo htmlspecialchars($unProduit->libelleCategorie); ?></span>
                <h3><?php echo htmlspecialchars($unProduit->nom ?? ''); ?></h3>
                <p class="product-desc"><?php echo htmlspecialchars($unProduit->description ?? ''); ?></p>
                <div class="product-action">
                    <span class="product-price"><?php echo $unProduit->prix; ?> &euro;</span>
                    <button type="button" class="btn-cart" title="Ajouter au panier"><i class="uil uil-shopping-cart-alt"></i></button>
                </div>
            </div>
        </a>
        <?php } ?>
    </div>
</section>
