<section class="page-section">
    <div class="container">
        <div class="section-header">
            <div class="section-header-left">
                <h2><i class="uil uil-box"></i> <?php echo VariablesGlobales::$libelleCategorie; ?></h2>
                <p class="subtitle"><?php echo count(VariablesGlobales::$lesProduits); ?> produit(s) disponible(s)</p>
            </div>
            <div class="section-cats">
                <?php
                $catIcons = [
                    'Scripts' => 'uil-file-alt',
                    'Tools' => 'uil-wrench',
                    'Logiciels' => 'uil-desktop'
                ];
                foreach (VariablesGlobales::$lesCategories as $uneCategorie) {
                    $icon = isset($catIcons[$uneCategorie->libelle]) ? $catIcons[$uneCategorie->libelle] : 'uil-folder';
                    $active = ($uneCategorie->libelle === VariablesGlobales::$libelleCategorie) ? ' active' : '';
                ?>
                <a class="section-cat-link<?php echo $active; ?>" href="index.php?controleur=Produits&action=afficher&categorie=<?php echo $uneCategorie->libelle; ?>">
                    <i class="uil <?php echo $icon; ?>"></i>
                    <?php echo $uneCategorie->libelle; ?>
                </a>
                <?php } ?>
            </div>
        </div>
        <div class="products-grid">
        <?php
        $lesProduits = VariablesGlobales::$lesProduits;
        $catLower = strtolower(VariablesGlobales::$libelleCategorie);
        foreach ($lesProduits as $unProduit) {
            $image = $unProduit->image;

            // Imgur transformer: convert page link to direct image link
            if (!empty($image) && strpos($image, 'imgur.com/') !== false) {
                if (strpos($image, 'i.imgur.com/') === false && !preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $image)) {
                    // Extract ID and append .png (works for most Imgur single images)
                    $image = preg_replace('/https?:\/\/(www\.)?imgur\.com\/(a\/|gallery\/)?([a-zA-Z0-9]+).*/', 'https://i.imgur.com/$3.png', $image);
                }
            }

            $isUrl = !empty($image) && (strpos($image, 'http://') === 0 || strpos($image, 'https://') === 0);
            $imgPath = $isUrl ? $image : 'public/images/produits/' . $catLower . '/' . $image;
            if (!$isUrl && !empty($image) && strpos($image, 'public/') === 0) {
                $imgPath = $image;
            }
            // Image locale absente (ex : produit.png jamais uploadé) -> icône par défaut au lieu d'un cadre vide
            $hasImage = !empty($image) && ($isUrl || is_file($imgPath));
            $descLongue = !empty($unProduit->description_longue) ? $unProduit->description_longue : $unProduit->description;
        ?>
            <article class="product-card"
                data-id="<?php echo $unProduit->id; ?>"
                data-nom="<?php echo htmlspecialchars($unProduit->nom ?? '', ENT_QUOTES); ?>"
                data-description="<?php echo htmlspecialchars($unProduit->description ?? '', ENT_QUOTES); ?>"
                data-description-longue="<?php echo htmlspecialchars($descLongue ?? '', ENT_QUOTES); ?>"
                data-prix="<?php echo $unProduit->prix; ?>"
                data-categorie="<?php echo htmlspecialchars(VariablesGlobales::$libelleCategorie, ENT_QUOTES); ?>"
                data-image="<?php echo $hasImage ? htmlspecialchars($imgPath, ENT_QUOTES) : ''; ?>"
                data-fichier="<?php echo htmlspecialchars($unProduit->fichier ?? '', ENT_QUOTES); ?>"
            >
                <?php if ($hasImage) { ?>
                <div class="product-img" style="background-image:url('<?php echo $imgPath; ?>');"></div>
                <?php } else { ?>
                <div class="product-img product-img-default">
                    <i class="uil uil-box"></i>
                </div>
                <?php } ?>
                <div class="product-body">
                    <span class="product-cat"><?php echo VariablesGlobales::$libelleCategorie; ?></span>
                    <h3><?php echo $unProduit->nom; ?></h3>
                    <p class="product-desc"><?php echo $unProduit->description; ?></p>
                    <div class="product-action">
                        <span class="product-price"><?php echo $unProduit->prix; ?> &euro;</span>
                        <a class="btn-cart" href="#" title="Ajouter au panier">
                            <i class="uil uil-shopping-cart-alt"></i>
                        </a>
                    </div>
                </div>
            </article>
        <?php } ?>
        </div>
    </div>
</section>

<!-- Product Detail Modal -->
<div class="product-modal-overlay" id="productModalOverlay">
    <div class="product-modal" id="productModal">
        <button class="product-modal-close" id="productModalClose"><i class="uil uil-times"></i></button>
        <div class="product-modal-content">
            <div class="product-modal-image" id="productModalImage"></div>
            <div class="product-modal-info">
                <span class="product-modal-cat" id="productModalCat"></span>
                <h2 class="product-modal-title" id="productModalTitle"></h2>
                <p class="product-modal-desc" id="productModalDesc"></p>
                <div class="product-modal-meta">
                    <div class="product-modal-price" id="productModalPrice"></div>
                    <div class="product-modal-fichier" id="productModalFichier" style="display:none;">
                        <i class="uil uil-file-download-alt"></i> <span>Fichier inclus</span>
                    </div>
                </div>
                <div class="product-modal-actions">
                    <button class="btn-modal-cart" id="productModalCartBtn">
                        <i class="uil uil-shopping-cart-alt"></i> Ajouter au panier
                    </button>
                    <button class="btn-modal-free" id="productModalFreeBtn" style="display:none;">
                        <i class="uil uil-download-alt"></i> Obtenir gratuitement
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
