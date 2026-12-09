/* ═══════════════════════════════════════════
   Product Detail Modal
   ═══════════════════════════════════════════ */
(function() {
    'use strict';

    var overlay = document.getElementById('productModalOverlay');
    var modal = document.getElementById('productModal');
    if (!overlay || !modal) return;

    var closeBtn = document.getElementById('productModalClose');
    var modalImage = document.getElementById('productModalImage');
    var modalCat = document.getElementById('productModalCat');
    var modalTitle = document.getElementById('productModalTitle');
    var modalDesc = document.getElementById('productModalDesc');
    var modalPrice = document.getElementById('productModalPrice');
    var modalFichier = document.getElementById('productModalFichier');
    var modalCartBtn = document.getElementById('productModalCartBtn');
    var modalFreeBtn = document.getElementById('productModalFreeBtn');

    var currentProduct = null;

    function openModal(card) {
        var data = {
            id: card.dataset.id,
            nom: card.dataset.nom,
            description: card.dataset.description,
            descriptionLongue: card.dataset.descriptionLongue,
            prix: parseFloat(card.dataset.prix),
            categorie: card.dataset.categorie,
            image: card.dataset.image,
            fichier: card.dataset.fichier
        };
        currentProduct = data;

        // Fill modal
        modalCat.textContent = data.categorie;
        modalTitle.textContent = data.nom;
        modalDesc.textContent = data.descriptionLongue || data.description;

        if (data.prix === 0) {
            modalPrice.textContent = 'Gratuit';
            modalPrice.classList.add('free');
            modalCartBtn.style.display = 'none';
            modalFreeBtn.style.display = 'inline-flex';
        } else {
            modalPrice.textContent = data.prix.toFixed(2) + ' €';
            modalPrice.classList.remove('free');
            modalCartBtn.style.display = 'inline-flex';
            modalFreeBtn.style.display = 'none';
        }

        if (data.image) {
            modalImage.style.backgroundImage = "url('" + data.image + "')";
            modalImage.classList.remove('no-image');
        } else {
            modalImage.style.backgroundImage = 'none';
            modalImage.classList.add('no-image');
            modalImage.innerHTML = '<i class="uil uil-box"></i>';
        }

        if (data.fichier) {
            modalFichier.style.display = 'flex';
        } else {
            modalFichier.style.display = 'none';
        }

        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';

        // Animate in
        requestAnimationFrame(function() {
            modal.classList.add('animate-in');
        });
    }

    function closeModal() {
        modal.classList.remove('animate-in');
        modal.classList.add('animate-out');
        setTimeout(function() {
            overlay.classList.remove('open');
            modal.classList.remove('animate-out');
            document.body.style.overflow = '';
            if (!currentProduct || !currentProduct.image) {
                modalImage.innerHTML = '';
            }
        }, 300);
    }

    // Click on product card (but not the cart button)
    document.addEventListener('click', function(e) {
        // Don't open modal when clicking cart button
        if (e.target.closest('.btn-cart')) return;

        var card = e.target.closest('.product-card');
        if (card) {
            e.preventDefault();
            openModal(card);
        }
    });

    closeBtn.addEventListener('click', closeModal);
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) closeModal();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && overlay.classList.contains('open')) closeModal();
    });

    // Add to cart from modal
    modalCartBtn.addEventListener('click', function() {
        if (!currentProduct) return;
        addToCartFromModal(currentProduct);
        closeModal();
    });

    // Free download
    modalFreeBtn.addEventListener('click', function() {
        if (!currentProduct) return;
        addToCartFromModal(currentProduct);
        closeModal();
    });

    function addToCartFromModal(product) {
        // Dispatch custom event for the cart
        var event = new CustomEvent('addToCart', {
            detail: {
                id: product.id,
                nom: product.nom,
                cat: product.categorie,
                prix: product.prix,
                fichier: product.fichier
            }
        });
        document.dispatchEvent(event);
    }

    function showFreeDownloadConfirmation(product) {
        // Create a notification
        var notif = document.createElement('div');
        notif.className = 'notification notification-success';
        notif.innerHTML = '<i class="uil uil-check-circle"></i> <span><strong>' + product.nom + '</strong> obtenu gratuitement !</span>';
        document.body.appendChild(notif);
        requestAnimationFrame(function() {
            notif.classList.add('show');
        });
        setTimeout(function() {
            notif.classList.remove('show');
            setTimeout(function() { notif.remove(); }, 300);
        }, 3000);
    }
})();
