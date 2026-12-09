/* ═══════════════════════════════════════════════════════════
   Liquid glass — réfraction (Chromium uniquement)
   Chaque surface reçoit son propre filtre SVG, avec une carte de
   déplacement à SA taille en pixels (Chrome ne sait pas étirer une
   carte relative dans un backdrop-filter). Bords = lentille convexe,
   centre neutre (128). Réfraction = scale du feDisplacementMap.
   ═══════════════════════════════════════════════════════════ */
(function () {
    'use strict';

    var html = document.documentElement;
    if (!html.classList.contains('lg-refraction')) return;

    var REFRACTION = 50;   // force de la réfraction (px de déplacement max = REFRACTION / 2)
    var BISEAU = 40;       // largeur en px de la zone qui réfracte sur chaque bord
    var CIBLES = 'header,.stat,.hero-label,.btn-verre,.cat-accueil,' +
                 '.product-card,.product-modal,.panier-panel,.contact-form-wrapper,.contact-info-card,' +
                 '.login-box,.admin-stat-card,.admin-card';

    var svgNS = 'http://www.w3.org/2000/svg';
    var defs = document.createElementNS(svgNS, 'svg');
    defs.setAttribute('width', '0');
    defs.setAttribute('height', '0');
    defs.setAttribute('aria-hidden', 'true');
    defs.style.position = 'absolute';
    document.body.appendChild(defs);

    var compteur = 0;

    // Dégradé d'un axe : 255 au bord de départ -> 128 (neutre) -> 0 au bord d'arrivée, profil convexe
    function degrade(ctx, x2, y2, longueur, couleur) {
        var g = ctx.createLinearGradient(0, 0, x2, y2);
        var b = Math.min(BISEAU / longueur, 0.45);
        [[0, 255], [b * .25, 200], [b * .55, 160], [b, 128], [1 - b, 128], [1 - b * .55, 96], [1 - b * .25, 56], [1, 0]]
            .forEach(function (s) { g.addColorStop(s[0], couleur(Math.round(s[1]))); });
        return g;
    }

    function carte(l, h) {
        var c = document.createElement('canvas');
        c.width = l; c.height = h;
        var ctx = c.getContext('2d');
        ctx.fillStyle = degrade(ctx, l, 0, l, function (v) { return 'rgb(' + v + ',0,0)'; });
        ctx.fillRect(0, 0, l, h);
        ctx.globalCompositeOperation = 'lighter';
        ctx.fillStyle = degrade(ctx, 0, h, h, function (v) { return 'rgb(0,' + v + ',0)'; });
        ctx.fillRect(0, 0, l, h);
        return c.toDataURL();
    }

    function appliquer(el) {
        var l = el.offsetWidth, h = el.offsetHeight;
        if (!l || !h || (el._lgTaille === l + 'x' + h)) return;
        el._lgTaille = l + 'x' + h;
        if (!el._lgId) el._lgId = 'lg-f-' + (++compteur);

        var ancien = document.getElementById(el._lgId);
        if (ancien) ancien.remove();
        defs.insertAdjacentHTML('beforeend',
            '<filter id="' + el._lgId + '" x="0" y="0" width="' + l + '" height="' + h + '" filterUnits="userSpaceOnUse"' +
            ' primitiveUnits="userSpaceOnUse" color-interpolation-filters="sRGB">' +
            '<feImage href="' + carte(l, h) + '" x="0" y="0" width="' + l + '" height="' + h + '" preserveAspectRatio="none" result="carte"/>' +
            '<feDisplacementMap in="SourceGraphic" in2="carte" scale="' + REFRACTION + '" xChannelSelector="R" yChannelSelector="G"/>' +
            '</filter>');
        el.style.setProperty('--lg-filtre', 'url(#' + el._lgId + ')');
    }

    var observateur = window.ResizeObserver ? new ResizeObserver(function (entrees) {
        entrees.forEach(function (e) { appliquer(e.target); });
    }) : null;

    document.querySelectorAll(CIBLES).forEach(function (el) {
        appliquer(el);
        if (observateur) observateur.observe(el);
    });
})();
