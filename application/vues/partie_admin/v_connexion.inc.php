<section class="content">
    <h2><i class="uil uil-lock"></i> Administration La Boutique Du Code</h2>
    <p class="subtitle">Accès réservé aux administrateurs du site.</p>
    <div class="login-box">
        <form action="index.php?controleur=Admin&action=verifierConnexion" method="POST">
            <label for="login"><i class="uil uil-user"></i> Login</label>
            <input type="text" name="login" id="login" placeholder="Identifiant" required />
            <label for="passe"><i class="uil uil-key-skeleton-alt"></i> Mot de passe</label>
            <input type="password" name="passe" id="passe" placeholder="••••••••" required />
            <div class="checkbox-row">
                <input type="checkbox" name="connexion_auto" id="connexion_auto" />
                <label for="connexion_auto" class="enligne">Connexion automatique</label>
            </div>
            <input type="submit" value="Se connecter" />
        </form>
    </div>
</section>
