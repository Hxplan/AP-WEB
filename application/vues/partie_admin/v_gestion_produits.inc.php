<section class="content">
    <h2><i class="uil uil-box"></i> Gestion des produits</h2>

    <?php if (isset($messageProduit)) { 
        $isError = (strpos($messageProduit, '⚠️') !== false);
    ?>
        <div class="message <?php echo $isError ? 'message-danger' : 'message-success'; ?>" style="padding:15px; border-radius:8px; margin-bottom:20px; border:1px solid <?php echo $isError ? '#e74c3c' : '#2ecc71'; ?>; background:<?php echo $isError ? 'rgba(231, 76, 60, 0.1)' : 'rgba(46, 204, 113, 0.1)'; ?>;">
            <?php echo $messageProduit; ?>
        </div>
    <?php } ?>

    <?php if (isset($GLOBALS['heroku_notice'])) { ?>
        <div class="message message-info" style="padding:15px; border-radius:8px; margin-bottom:20px; border:1px solid #3498db; background:rgba(52, 152, 219, 0.1); color:#fff;">
            <?php echo $GLOBALS['heroku_notice']; ?>
        </div>
    <?php } ?>

    <h3><i class="uil uil-plus-circle"></i> Ajouter un produit</h3>
    <form method="post" action="index.php?controleur=Admin&action=ajouterProduit" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nomProduit">Nom du produit</label>
            <input type="text" name="nomProduit" id="nomProduit" placeholder="Ex: AutoDeploy Pro" required />
        </div>
        <div class="form-group">
            <label for="descriptionProduit">Description courte</label>
            <input type="text" name="descriptionProduit" id="descriptionProduit" placeholder="Description courte du produit" required />
        </div>
        <div class="form-group">
            <label for="descriptionLongue">Description détaillée</label>
            <textarea name="descriptionLongue" id="descriptionLongue" placeholder="Description complète du produit (visible dans la fiche produit)"></textarea>
        </div>
        <div class="form-group">
            <label for="prixProduit">Prix (EUR)</label>
            <input type="number" name="prixProduit" id="prixProduit" step="0.01" min="0" placeholder="19.99" required />
        </div>
        <div class="form-group">
            <label for="imageProduit"><i class="uil uil-link"></i> Lien direct de l'IMAGE (URL)</label>
            <input type="text" name="imageProduit" id="imageProduit" placeholder="Ex: https://imgur.com/image.png" />
        </div>
        <div class="form-group">
            <label for="imageUpload"><i class="uil uil-image-upload"></i> Ou uploader une image</label>
            <input type="file" name="imageUpload" id="imageUpload" accept="image/*" class="file-input" />
        </div>
        <div class="form-group">
            <label for="fichierProduit"><i class="uil uil-file-upload-alt"></i> Ou uploader un FICHIER (ZIP, RAR, etc.)</label>
            <input type="file" name="fichierProduit" id="fichierProduit" class="file-input" />
        </div>
        <div class="form-group">
            <label for="lienProduit"><i class="uil uil-link"></i> Lien direct du FICHIER (Mega, Drive, etc.)</label>
            <input type="text" name="lienProduit" id="lienProduit" placeholder="https://..." />
        </div>
        <div class="form-group">
            <label for="idCategorie">Catégorie</label>
            <select name="idCategorie" id="idCategorie" required>
                <?php
                                foreach ($lesCategories as $uneCategorie) { ?>
                    <option value="<?php echo $uneCategorie->id; ?>"><?php echo $uneCategorie->libelle; ?></option>
                <?php } ?>
            </select>
        </div>
        <input type="submit" value="Ajouter" />
    </form>

    <div id="formModifProduit" style="display:none;">
        <h3><i class="uil uil-pen"></i> Modifier un produit</h3>
        <form method="post" action="index.php?controleur=Admin&action=modifierProduit" enctype="multipart/form-data">
            <input type="hidden" name="idProduit" id="modifIdProduit" />
            <div class="form-group">
                <label for="modifNomProduit">Nom</label>
                <input type="text" name="nomProduit" id="modifNomProduit" required />
            </div>
            <div class="form-group">
                <label for="modifDescriptionProduit">Description courte</label>
                <input type="text" name="descriptionProduit" id="modifDescriptionProduit" required />
            </div>
            <div class="form-group">
                <label for="modifDescriptionLongue">Description détaillée</label>
                <textarea name="descriptionLongue" id="modifDescriptionLongue"></textarea>
            </div>
            <div class="form-group">
                <label for="modifPrixProduit">Prix (EUR)</label>
                <input type="number" name="prixProduit" id="modifPrixProduit" step="0.01" min="0" required />
            </div>
            <div class="form-group">
                <label for="modifImageProduit"><i class="uil uil-link"></i> Lien direct de l'IMAGE (URL)</label>
                <input type="text" name="imageProduit" id="modifImageProduit" />
            </div>
            <div class="form-group">
                <label for="modifImageUpload"><i class="uil uil-image-upload"></i> Ou uploader une image</label>
                <input type="file" name="imageUpload" id="modifImageUpload" accept="image/*" class="file-input" />
            </div>
            <div class="form-group">
                <label for="modifFichierProduit"><i class="uil uil-file-upload-alt"></i> Ou uploader un FICHIER</label>
                <input type="file" name="fichierProduit" id="modifFichierProduit" class="file-input" />
            </div>
            <div class="form-group">
                <label for="modifLienProduit"><i class="uil uil-link"></i> Lien direct du FICHIER (Mega, Drive, etc.)</label>
                <input type="text" name="lienProduit" id="modifLienProduit" placeholder="https://..." />
            </div>
            <div class="form-group">
                <label for="modifIdCategorie">Catégorie</label>
                <select name="idCategorie" id="modifIdCategorie" required>
                    <?php foreach ($lesCategories as $uneCategorie) { ?>
                        <option value="<?php echo $uneCategorie->id; ?>"><?php echo $uneCategorie->libelle; ?></option>
                    <?php } ?>
                </select>
            </div>
            <input type="submit" value="Enregistrer" />
            <button type="button" class="btn-annuler" onclick="document.getElementById('formModifProduit').style.display='none';">Annuler</button>
        </form>
    </div>

    <h3><i class="uil uil-list-ol"></i> Liste des produits</h3>
    <table>
        <thead>
            <tr><th>ID</th><th>Nom</th><th>Description</th><th>Prix</th><th>Image</th><th>Fichier</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php
                        foreach ($lesProduits as $unProduit) { ?>
                <tr>
                    <td><?php echo $unProduit->id; ?></td>
                    <td><?php echo $unProduit->nom; ?></td>
                    <td><?php echo $unProduit->description; ?></td>
                    <td><?php echo $unProduit->prix; ?> &euro;</td>
                    <td><?php echo $unProduit->image; ?></td>
                    <td>
                        <?php if (!empty($unProduit->fichier)) { 
                            $fileUrl = (strpos($unProduit->fichier, 'public/uploads/') === 0) ? $unProduit->fichier : 'public/uploads/produits/' . $unProduit->fichier;
                        ?>
                            <a href="<?php echo $fileUrl; ?>" class="btn-edit" target="_blank"><i class="uil uil-file-download"></i> Fichier</a>
                        <?php } else { ?>
                            <span style="color:var(--t4)">—</span>
                        <?php } ?>
                    </td>
                    <td>
                        <button class="btn-edit" onclick="remplirFormulaireModif(<?php echo $unProduit->id; ?>,'<?php echo addslashes($unProduit->nom); ?>','<?php echo addslashes($unProduit->description); ?>','<?php echo $unProduit->prix; ?>','<?php echo addslashes($unProduit->image); ?>',<?php echo $unProduit->idCategorie; ?>,'<?php echo addslashes(isset($unProduit->description_longue) ? $unProduit->description_longue : ''); ?>', '<?php echo addslashes($unProduit->fichier); ?>')">
                            <i class="uil uil-pen"></i> Modifier
                        </button>
                        <a class="btn-danger" href="index.php?controleur=Admin&action=supprimerProduit&id=<?php echo $unProduit->id; ?>"
                           onclick="return confirm('Supprimer le produit <?php echo addslashes($unProduit->nom); ?> ?');">
                            <i class="uil uil-trash-alt"></i> Supprimer
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <p><a class="back-link" href="index.php?controleur=Admin&action=afficherIndex"><i class="uil uil-arrow-left"></i> Retour</a></p>
</section>

<script>
function remplirFormulaireModif(id, nom, description, prix, image, idCategorie, descLongue, fichier) {
    document.getElementById('formModifProduit').style.display = 'block';
    document.getElementById('modifIdProduit').value = id;
    document.getElementById('modifNomProduit').value = nom;
    document.getElementById('modifDescriptionProduit').value = description;
    document.getElementById('modifPrixProduit').value = prix;
    document.getElementById('modifImageProduit').value = image;
    document.getElementById('modifIdCategorie').value = idCategorie;
    document.getElementById('modifDescriptionLongue').value = descLongue || '';
    
    // Remplir le lien du fichier s'il commence par http
    if (fichier && (fichier.startsWith('http://') || fichier.startsWith('https://'))) {
        document.getElementById('modifLienProduit').value = fichier;
    } else {
        document.getElementById('modifLienProduit').value = '';
    }
    
    document.getElementById('formModifProduit').scrollIntoView({behavior: 'smooth'});
}
</script>
