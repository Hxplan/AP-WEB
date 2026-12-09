<section class="content contact-section">
    <div class="contact-header">
        <h2><i class="uil uil-envelope-heart"></i> Contactez-nous</h2>
        <p class="subtitle">Une question, une suggestion ou un problème ? N'hésitez pas à nous écrire.</p>
    </div>

    <?php if (isset($messageContact)) { ?>
        <div class="contact-success">
            <i class="uil uil-check-circle"></i>
            <p><?php echo $messageContact; ?></p>
        </div>
    <?php } ?>

    <div class="contact-layout">
        <div class="contact-form-wrapper">
            <form method="post" action="index.php?controleur=Contact&action=envoyer" class="contact-form">
                <div class="form-group">
                    <label for="contactNom"><i class="uil uil-user"></i> Votre nom</label>
                    <input type="text" name="nom" id="contactNom" placeholder="Jean Dupont" required />
                </div>
                <div class="form-group">
                    <label for="contactEmail"><i class="uil uil-envelope"></i> Votre email</label>
                    <input type="text" name="email" id="contactEmail" placeholder="jean@exemple.com" required />
                </div>
                <div class="form-group">
                    <label for="contactMessage"><i class="uil uil-comment-alt-lines"></i> Votre message</label>
                    <textarea name="message" id="contactMessage" placeholder="Décrivez votre demande..." rows="6" required></textarea>
                </div>
                <input type="submit" value="Envoyer le message" />
            </form>
        </div>

        <div class="contact-info">
            <div class="contact-info-card">
                <i class="uil uil-clock"></i>
                <div>
                    <h4>Réponse rapide</h4>
                    <p>Nous répondons sous 24h en moyenne</p>
                </div>
            </div>
            <div class="contact-info-card">
                <i class="uil uil-shield-check"></i>
                <div>
                    <h4>Support sécurisé</h4>
                    <p>Vos données sont protégées</p>
                </div>
            </div>
            <div class="contact-info-card">
                <i class="uil uil-headphones"></i>
                <div>
                    <h4>Assistance 24/7</h4>
                    <p>Support disponible à tout moment</p>
                </div>
            </div>
        </div>
    </div>
</section>
