<section class="content">
    <h2><i class="uil uil-list-ul"></i> Gestion des categories</h2>

    <?php if (isset($messageCategorie)) { ?>
        <p class="message"><?php echo $messageCategorie; ?></p>
    <?php } ?>

    <h3><i class="uil uil-plus-circle"></i> Ajouter une categorie</h3>
    <form method="post" action="index.php?controleur=Admin&action=ajouterCategorie">
        <div class="form-row">
            <input type="text" name="libelleCategorie" id="libelleCategorie" placeholder="Nom de la categorie" required />
            <input type="submit" value="Ajouter" />
        </div>
    </form>

    <div id="formModifCategorie" style="display:none;">
        <h3><i class="uil uil-pen"></i> Modifier une categorie</h3>
        <form method="post" action="index.php?controleur=Admin&action=modifierCategorie">
            <input type="hidden" name="idCategorie" id="modifIdCategorie" />
            <div class="form-row">
                <input type="text" name="libelleCategorie" id="modifLibelleCategorie" required />
                <input type="submit" value="Enregistrer" />
                <button type="button" class="btn-annuler" onclick="document.getElementById('formModifCategorie').style.display='none';">Annuler</button>
            </div>
        </form>
    </div>

    <h3><i class="uil uil-list-ol"></i> Liste des categories</h3>
    <table>
        <thead>
            <tr><th>ID</th><th>Libelle</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php
                        foreach ($lesCategories as $uneCategorie) { ?>
                <tr>
                    <td><?php echo $uneCategorie->id; ?></td>
                    <td><?php echo $uneCategorie->libelle; ?></td>
                    <td>
                        <button class="btn-edit" onclick="remplirModifCategorie(<?php echo $uneCategorie->id; ?>, '<?php echo addslashes($uneCategorie->libelle); ?>')">
                            <i class="uil uil-pen"></i> Modifier
                        </button>
                        <a class="btn-danger" href="index.php?controleur=Admin&action=supprimerCategorie&libelle=<?php echo $uneCategorie->libelle; ?>"
                           onclick="return confirm('Supprimer la categorie <?php echo $uneCategorie->libelle; ?> ?');">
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
function remplirModifCategorie(id, libelle) {
    document.getElementById('formModifCategorie').style.display = 'block';
    document.getElementById('modifIdCategorie').value = id;
    document.getElementById('modifLibelleCategorie').value = libelle;
    document.getElementById('formModifCategorie').scrollIntoView({behavior: 'smooth'});
}
</script>
