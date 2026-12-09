/* ═══════════════════════════════════════════════════════════
   Tore 3D du hero (canvas 2D) — logo </> lumineux au centre
   Optimisé : géométrie précalculée, logo pré-rendu, 30 i/s max,
   pause hors écran / onglet caché, image fixe si mouvement réduit.
   ═══════════════════════════════════════════════════════════ */
(function () {
    'use strict';

    var canvas = document.getElementById('toreCanvas');
    if (!canvas) return;
    var ctx = canvas.getContext('2d');
    var conteneur = canvas.parentElement;
    var zoneSouris = canvas.closest('section') || conteneur;

    var R = 150, r = 40, SEG_U = 48, SEG_V = 24, FOV = 2000;
    var MS_PAR_IMAGE = 1000 / 30;
    var VITESSE = 0.00036;                 // rad/ms de rotation automatique
    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    var W = 0, H = 0, echelle = 1;

    function normaliser(v) { var m = Math.hypot(v[0], v[1], v[2]); return [v[0] / m, v[1] / m, v[2] / m]; }
    var LUMIERE = normaliser([0.3, -0.4, 1]);

    /* ── Géométrie précalculée (une seule fois) ── */
    function point(u, v) { var k = R + r * Math.cos(v); return [k * Math.cos(u), r * Math.sin(v), k * Math.sin(u)]; }
    var faces = [];
    for (var i = 0; i < SEG_U; i++) {
        var u0 = i / SEG_U * Math.PI * 2, u1 = (i + 1) / SEG_U * Math.PI * 2, um = (u0 + u1) / 2;
        for (var j = 0; j < SEG_V; j++) {
            var v0 = j / SEG_V * Math.PI * 2, v1 = (j + 1) / SEG_V * Math.PI * 2, vm = (v0 + v1) / 2;
            faces.push({
                sommets: [point(u0, v0), point(u1, v0), point(u1, v1), point(u0, v1)],
                normale: [Math.cos(vm) * Math.cos(um), Math.sin(vm), Math.cos(vm) * Math.sin(um)],
                ecran: [{ x: 0, y: 0 }, { x: 0, y: 0 }, { x: 0, y: 0 }, { x: 0, y: 0 }],
                z: 0, couleur: ''
            });
        }
    }
    var logo = { estLogo: true, z: 0, x: 0, y: 0, sc: 1 };
    var ordre = faces.concat([logo]);

    /* ── Logo </> lumineux pré-rendu (au lieu de 4 halos flous par image) ── */
    var spriteLogo;
    function creerSpriteLogo() {
        var c = document.createElement('canvas'), t = 320;
        c.width = c.height = t;
        var g = c.getContext('2d');
        g.font = '700 76px "JetBrains Mono",monospace';
        g.textAlign = 'center';
        g.textBaseline = 'middle';
        [['rgba(255,255,255,.9)', 100], ['rgba(200,220,255,.6)', 60], ['rgba(180,200,255,.4)', 160]].forEach(function (h) {
            g.shadowColor = h[0]; g.shadowBlur = h[1]; g.fillStyle = '#fff'; g.fillText('</>', t / 2, t / 2);
        });
        g.shadowBlur = 0;
        g.fillText('</>', t / 2, t / 2);
        return c;
    }
    spriteLogo = creerSpriteLogo();
    if (document.fonts) document.fonts.ready.then(function () { spriteLogo = creerSpriteLogo(); dessiner(); });

    /* ── Taille ── */
    function redimensionner() {
        W = conteneur.clientWidth; H = conteneur.clientHeight;
        echelle = Math.min(W, H) / 420;
        canvas.width = Math.round(W * dpr); canvas.height = Math.round(H * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    /* ── Souris : le tore suit légèrement le pointeur ── */
    var sourisX = 0, sourisY = 0, cibleX = 0, cibleY = 0;
    zoneSouris.addEventListener('mousemove', function (e) {
        var b = zoneSouris.getBoundingClientRect();
        cibleX = ((e.clientX - b.left) / b.width - 0.5) * 0.8;
        cibleY = ((e.clientY - b.top) / b.height - 0.5) * 0.6;
    });
    zoneSouris.addEventListener('mouseleave', function () { cibleX = cibleY = 0; });

    /* ── Rendu ── */
    var angle = 0;
    function dessiner() {
        if (!W || !H) return;
        ctx.clearRect(0, 0, W, H);
        sourisX += (cibleX - sourisX) * 0.08;
        sourisY += (cibleY - sourisY) * 0.08;

        var ry = angle + sourisX * 1.5, rx = -0.5 + sourisY * 1.2;
        var cx = Math.cos(rx), sx = Math.sin(rx), cy = Math.cos(ry), sy = Math.sin(ry);
        var mx = W / 2, my = H / 2;

        // rotation X puis Y, inline (pas d'allocation par image)
        function tourner(p, sortie) {
            var y1 = p[1] * cx - p[2] * sx, z1 = p[1] * sx + p[2] * cx;
            sortie[0] = p[0] * cy + z1 * sy; sortie[1] = y1; sortie[2] = -p[0] * sy + z1 * cy;
        }
        var t = [0, 0, 0], n = [0, 0, 0];

        for (var k = 0; k < faces.length; k++) {
            var f = faces[k], zSomme = 0;
            for (var s = 0; s < 4; s++) {
                tourner(f.sommets[s], t);
                var sc = FOV / (FOV + t[2]) * echelle;
                f.ecran[s].x = mx + t[0] * sc;
                f.ecran[s].y = my + t[1] * sc;
                zSomme += t[2];
            }
            f.z = zSomme / 4;
            tourner(f.normale, n);
            var eclairage = Math.max(0.08, (n[0] * LUMIERE[0] + n[1] * LUMIERE[1] + n[2] * LUMIERE[2]) * 0.5 + 0.5);
            var bord = 1 - Math.abs(n[2]);
            var b = Math.min(1, eclairage * 0.7 + bord * 0.3);
            var c = Math.round(b * 255), extra = bord > 0.7 ? Math.round(bord * 40) : 0;
            f.couleur = 'rgb(' + Math.min(255, c + extra) + ',' + Math.min(255, c + extra) + ',' + Math.min(255, c + extra + 10) + ')';
            f.trait = 'rgba(255,255,255,' + (b * 0.08).toFixed(3) + ')';
        }
        tourner([0, 0, 0], t);
        logo.z = t[2]; logo.sc = FOV / (FOV + t[2]) * echelle;
        logo.x = mx + t[0] * logo.sc; logo.y = my + t[1] * logo.sc;

        ordre.sort(function (a, b) { return a.z - b.z; });

        ctx.lineWidth = 0.3;
        for (var m = 0; m < ordre.length; m++) {
            var e = ordre[m];
            if (e.estLogo) {
                var taille = 160 * e.sc;
                ctx.drawImage(spriteLogo, e.x - taille / 2, e.y - taille / 2, taille, taille);
                continue;
            }
            var p = e.ecran;
            ctx.beginPath();
            ctx.moveTo(p[0].x, p[0].y); ctx.lineTo(p[1].x, p[1].y); ctx.lineTo(p[2].x, p[2].y); ctx.lineTo(p[3].x, p[3].y);
            ctx.closePath();
            ctx.fillStyle = e.couleur; ctx.fill();
            ctx.strokeStyle = e.trait; ctx.stroke();
        }
    }

    /* ── Boucle : 30 i/s max, pause si invisible ── */
    var idImage = null, precedent = 0, visible = true;
    var mouvementReduit = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function boucle(temps) {
        idImage = requestAnimationFrame(boucle);
        if (temps - precedent < MS_PAR_IMAGE) return;
        angle += Math.min(temps - precedent, 100) * VITESSE;
        precedent = temps;
        dessiner();
    }
    function demarrer() {
        if (mouvementReduit || idImage !== null || !visible || document.hidden) return;
        precedent = performance.now();
        idImage = requestAnimationFrame(boucle);
    }
    function arreter() { if (idImage !== null) { cancelAnimationFrame(idImage); idImage = null; } }

    redimensionner();
    dessiner();
    if (window.ResizeObserver) new ResizeObserver(function () { redimensionner(); dessiner(); }).observe(conteneur);
    if (window.IntersectionObserver) {
        new IntersectionObserver(function (entrees) {
            visible = entrees[0].isIntersecting;
            visible ? demarrer() : arreter();
        }).observe(conteneur);
    }
    document.addEventListener('visibilitychange', function () { document.hidden ? arreter() : demarrer(); });
    demarrer();
})();
