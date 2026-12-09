/* ═══════════════════════════════════════════
   Theme Toggle — Dark / Light
   ═══════════════════════════════════════════ */
(function() {
    'use strict';

    var toggle = document.getElementById('themeToggle');
    if (!toggle) return;

    var html = document.documentElement;
    // Le thème sauvegardé est déjà appliqué par le script en tête de page (v_entete)

    toggle.addEventListener('click', function() {
        var current = html.getAttribute('data-theme') || 'dark';
        var next = current === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        localStorage.setItem('theme', next);
    });
})();
