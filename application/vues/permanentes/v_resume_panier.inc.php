<aside class="panier-panel" id="panierPanel">
    <div class="panier-header">
        <h3><i class="uil uil-shopping-bag"></i> Mon Panier</h3>
        <button class="panier-close" id="panierClose"><i class="uil uil-times"></i></button>
    </div>
    <div class="panier-body" id="panierBody">
        <div class="panier-empty">
            <i class="uil uil-shopping-cart-alt"></i>
            <p>Votre panier est vide</p>
            <span>Ajoutez des produits pour commencer</span>
        </div>
    </div>
    <div class="panier-footer" id="panierFooter">
        <div class="panier-total">
            <span>Total</span>
            <strong id="panierTotal">0.00 &euro;</strong>
        </div>
        <button class="panier-vider" id="panierVider" type="button" disabled><i class="uil uil-trash-alt"></i> Vider le panier</button>
        <button class="panier-checkout" id="panierCheckout" disabled>Passer commande</button>
    </div>
</aside>
<div class="panier-overlay" id="panierOverlay"></div>

<script>
/*
 * Panier : l'état est conservé côté serveur (classe Panier en session).
 * Chaque action appelle ControleurPanier en Ajax (fetch) et réaffiche la réponse JSON.
 */
(function(){
    var URL_PANIER = 'index.php?controleur=Panier&ajax=1&action=';

    var panel = document.getElementById('panierPanel');
    var overlay = document.getElementById('panierOverlay');
    var cartBtn = document.querySelector('.cart-btn');
    var closeBtn = document.getElementById('panierClose');
    var body = document.getElementById('panierBody');
    var footer = document.getElementById('panierFooter');
    var totalEl = document.getElementById('panierTotal');
    var countEl = document.querySelector('.cart-count');
    var checkoutBtn = document.getElementById('panierCheckout');
    var viderBtn = document.getElementById('panierVider');
    var etat = { lignes: [], total: 0, nbArticles: 0 };

    function open(){ panel.classList.add('open'); overlay.classList.add('open'); }
    function close(){ panel.classList.remove('open'); overlay.classList.remove('open'); render(); }

    if(cartBtn) cartBtn.addEventListener('click', function(e){ e.preventDefault(); open(); });
    if(closeBtn) closeBtn.addEventListener('click', close);
    if(overlay) overlay.addEventListener('click', close);

    // Échappe le texte injecté dans le HTML (noms de produits venant de la base)
    function esc(texte){
        var div = document.createElement('div');
        div.textContent = texte == null ? '' : String(texte);
        return div.innerHTML;
    }

    function euros(montant){ return Number(montant).toFixed(2) + ' &euro;'; }

    // ── Appels Ajax vers ControleurPanier ──
    function appeler(action, donnees, methode){
        var options = { method: methode || 'POST', credentials: 'same-origin' };
        if (donnees) options.body = new URLSearchParams(donnees);
        return fetch(URL_PANIER + action, options).then(function(r){
            if (!r.ok) throw new Error('Erreur serveur (' + r.status + ')');
            return r.json();
        });
    }

    function majPanier(action, donnees){
        return appeler(action, donnees).then(function(reponse){
            etat = reponse;
            render();
            if (reponse.message && !reponse.ok) showNotification(reponse.message);
            return reponse;
        }).catch(function(err){ showNotification(err.message); });
    }

    // ── Affichage du panier ──
    function render(){
        footer.style.display = '';
        countEl.textContent = etat.nbArticles;
        totalEl.innerHTML = euros(etat.total);
        checkoutBtn.disabled = viderBtn.disabled = etat.lignes.length === 0;
        checkoutBtn.textContent = etat.lignes.length && etat.total === 0 ? 'Obtenir gratuitement' : 'Passer commande';

        if (!etat.lignes.length){
            body.innerHTML = '<div class="panier-empty"><i class="uil uil-shopping-cart-alt"></i><p>Votre panier est vide</p><span>Ajoutez des produits pour commencer</span></div>';
            return;
        }

        body.innerHTML = etat.lignes.map(function(l){
            return '<div class="panier-item">' +
                '<div class="panier-item-info">' +
                    '<strong>' + esc(l.nom) + '</strong>' +
                    '<span class="panier-item-cat">' + euros(l.prix) + ' / unité</span>' +
                '</div>' +
                '<div class="panier-item-right">' +
                    '<div class="panier-qte">' +
                        '<button type="button" data-action="moins" data-id="' + l.id + '" aria-label="Retirer un">&minus;</button>' +
                        '<input type="number" min="1" max="99" value="' + l.quantite + '" data-id="' + l.id + '" aria-label="Quantité">' +
                        '<button type="button" data-action="plus" data-id="' + l.id + '" aria-label="Ajouter un">+</button>' +
                    '</div>' +
                    '<span class="panier-item-price">' + euros(l.sousTotal) + '</span>' +
                    '<button class="panier-item-remove" data-action="retirer" data-id="' + l.id + '" aria-label="Supprimer"><i class="uil uil-trash-alt"></i></button>' +
                '</div>' +
            '</div>';
        }).join('');
    }

    function quantiteDe(id){
        var ligne = etat.lignes.filter(function(l){ return String(l.id) === String(id); })[0];
        return ligne ? ligne.quantite : 0;
    }

    // Boutons + / − / supprimer (délégation d'événement)
    body.addEventListener('click', function(e){
        var btn = e.target.closest('[data-action]');
        if (!btn || !btn.dataset.id) return;
        var id = btn.dataset.id;
        if (btn.dataset.action === 'plus') majPanier('modifier', { id: id, quantite: quantiteDe(id) + 1 });
        if (btn.dataset.action === 'moins') majPanier('modifier', { id: id, quantite: quantiteDe(id) - 1 });
        if (btn.dataset.action === 'retirer') majPanier('retirer', { id: id });
    });

    // Saisie directe de la quantité
    body.addEventListener('change', function(e){
        if (!e.target.matches('.panier-qte input')) return;
        var qte = parseInt(e.target.value, 10);
        if (isNaN(qte) || qte < 0) qte = 1;
        majPanier('modifier', { id: e.target.dataset.id, quantite: Math.min(qte, 99) });
    });

    viderBtn.addEventListener('click', function(){
        if (confirm('Vider le panier ?')) majPanier('vider');
    });

    // ── Ajout au panier (cartes produits + fenêtre détail) ──
    function ajouter(id, nom){
        majPanier('ajouter', { id: id, quantite: 1 }).then(function(reponse){
            if (reponse && reponse.ok){
                open();
                showNotification(nom + ' ajouté au panier');
            }
        });
    }

    document.addEventListener('click', function(e){
        var btn = e.target.closest('.btn-cart');
        if(!btn) return;
        e.preventDefault();
        e.stopPropagation();
        var card = btn.closest('.product-card');
        if(card) ajouter(card.dataset.id, card.dataset.nom || 'Produit');
    });

    document.addEventListener('addToCart', function(e){
        ajouter(e.detail.id, e.detail.nom);
    });

    // ── Commande : formulaire client avec contrôles JavaScript ──
    var REGLES = {
        nom:        { regex: /^[A-Za-zÀ-ÖØ-öø-ÿ][A-Za-zÀ-ÖØ-öø-ÿ' -]{1,29}$/, message: 'Nom invalide (lettres uniquement)' },
        prenom:     { regex: /^[A-Za-zÀ-ÖØ-öø-ÿ][A-Za-zÀ-ÖØ-öø-ÿ' -]{1,29}$/, message: 'Prénom invalide (lettres uniquement)' },
        email:      { regex: /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/, message: 'Email invalide' },
        rue:        { regex: /^.{3,255}$/, message: 'Adresse obligatoire' },
        codePostal: { regex: /^\d{5}$/, message: '5 chiffres' },
        ville:      { regex: /^.{2,255}$/, message: 'Ville obligatoire' },
        tel:        { regex: /^0[1-9](\s?\d{2}){4}$/, message: 'Ex : 06 12 34 56 78' }
    };
    var LIBELLES = { nom: 'Nom', prenom: 'Prénom', email: 'Email', rue: 'Adresse', codePostal: 'Code postal', ville: 'Ville', tel: 'Téléphone' };

    function afficherFormulaire(){
        footer.style.display = 'none';
        var champs = Object.keys(LIBELLES).map(function(c){
            return '<div class="commande-champ">' +
                '<label for="cmd_' + c + '">' + LIBELLES[c] + '</label>' +
                '<input id="cmd_' + c + '" name="' + c + '" type="' + (c === 'email' ? 'email' : 'text') + '" autocomplete="' + autocompletion(c) + '">' +
                '<small class="commande-erreur" data-erreur="' + c + '"></small>' +
            '</div>';
        }).join('');
        body.innerHTML = '<form class="commande-form" id="commandeForm" novalidate>' +
            '<h4>Vos coordonnées</h4>' +
            '<p class="commande-info" id="commandeInfoClient"></p>' +
            champs +
            '<div class="commande-recap">Total : <strong>' + euros(etat.total) + '</strong></div>' +
            '<button type="submit" class="panier-checkout">Valider la commande</button>' +
            '<button type="button" class="panier-vider" id="commandeRetour">Retour au panier</button>' +
        '</form>';

        var form = document.getElementById('commandeForm');
        document.getElementById('commandeRetour').addEventListener('click', render);

        // Validation à la volée
        form.addEventListener('input', function(e){ if (e.target.name) validerChamp(e.target); });

        // Ajax : client déjà connu ? (fonction stockée _selectNbCommandesByClient_FS côté serveur)
        form.email.addEventListener('blur', function(){
            var info = document.getElementById('commandeInfoClient');
            info.textContent = '';
            if (!REGLES.email.regex.test(form.email.value.trim())) return;
            appeler('verifierClient&email=' + encodeURIComponent(form.email.value.trim()), null, 'GET').then(function(r){
                info.textContent = r.existe
                    ? 'Bon retour ! Vous avez déjà passé ' + r.nbCommandes + ' commande(s) avec cet email.'
                    : 'Nouveau client : bienvenue !';
            }).catch(function(){});
        });

        form.addEventListener('submit', function(e){
            e.preventDefault();
            var valide = true;
            Object.keys(REGLES).forEach(function(c){ valide = validerChamp(form[c]) && valide; });
            if (!valide) return;
            commander(form);
        });
        form.nom.focus();
    }

    function autocompletion(champ){
        return { nom: 'family-name', prenom: 'given-name', email: 'email', rue: 'street-address',
                 codePostal: 'postal-code', ville: 'address-level2', tel: 'tel' }[champ];
    }

    function validerChamp(input){
        var ok = REGLES[input.name].regex.test(input.value.trim());
        afficherErreur(input.name, ok ? '' : REGLES[input.name].message);
        return ok;
    }

    function afficherErreur(champ, message){
        var el = body.querySelector('[data-erreur="' + champ + '"]');
        if (el) el.textContent = message;
        var input = document.getElementById('cmd_' + champ);
        if (input) input.classList.toggle('invalide', !!message);
    }

    function commander(form){
        var bouton = form.querySelector('[type=submit]');
        bouton.disabled = true;
        bouton.textContent = 'Envoi…';
        appeler('commander', new FormData(form)).then(function(r){
            if (!r.ok){
                // Message d'un contrôle serveur ou d'un trigger (ex : commande précédente non réglée)
                Object.keys(r.erreurs || {}).forEach(function(c){ afficherErreur(c, r.erreurs[c]); });
                showNotification(r.message);
                bouton.disabled = false;
                bouton.textContent = 'Valider la commande';
                return;
            }
            etat = { lignes: [], total: 0, nbArticles: 0 };
            countEl.textContent = '0';
            afficherConfirmation(r);
        }).catch(function(err){
            showNotification(err.message);
            bouton.disabled = false;
            bouton.textContent = 'Valider la commande';
        });
    }

    function afficherConfirmation(r){
        var liens = r.liens.map(function(item){
            var lien;
            if (item.fichier){
                var url = (item.fichier.indexOf('http') === 0 || item.fichier.indexOf('/') !== -1) ? item.fichier : 'public/uploads/produits/' + item.fichier;
                lien = '<a href="' + esc(url) + '" target="_blank" rel="noopener" download class="commande-lien"><i class="uil uil-download-alt"></i></a>';
            } else {
                lien = '<span class="commande-bientot" title="Fichier non configuré"><i class="uil uil-hourglass"></i> Bientôt dispo.</span>';
            }
            return '<li><span>' + esc(item.nom) + '</span>' + lien + '</li>';
        }).join('');
        body.innerHTML = '<div class="commande-ok">' +
            '<i class="uil uil-check-circle"></i>' +
            '<h3>' + esc(r.message) + '</h3>' +
            '<p>Voici vos liens de téléchargement :</p>' +
            '<ul>' + liens + '</ul>' +
            '<button class="btn-main" id="commandeTerminer" style="width:100%">Terminer</button>' +
        '</div>';
        document.getElementById('commandeTerminer').addEventListener('click', close);
    }

    checkoutBtn.addEventListener('click', function(){
        if (etat.lignes.length) afficherFormulaire();
    });

    function showNotification(text, type) {
        type = type || 'info';
        var notif = document.createElement('div');
        notif.className = 'notification notification-' + type;
        var icon = type === 'success' ? 'uil-check-circle' : 'uil-shopping-cart-alt';
        notif.innerHTML = '<i class="uil ' + icon + '"></i> <span>' + esc(text) + '</span>';
        document.body.appendChild(notif);
        requestAnimationFrame(function() {
            notif.classList.add('show');
        });
        setTimeout(function() {
            notif.classList.remove('show');
            setTimeout(function() { notif.remove(); }, 300);
        }, 3000);
    }

    // L'ancien panier localStorage n'est plus utilisé
    try { localStorage.removeItem('panier'); } catch(e) {}

    // État initial du panier (session)
    appeler('afficher', null, 'GET').then(function(r){ etat = r; render(); }).catch(function(){});
})();
</script>
