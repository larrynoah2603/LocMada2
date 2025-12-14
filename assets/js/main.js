// assets/js/main.js - Fonctions spécifiques au projet ImmoMad

/**
 * Gestion des favoris - Ajoute/retire une propriété des favoris
 * @param {number} propertyId - ID de la propriété
 * @param {Event} event - Événement de clic
 */
 function toggleFavorite(propertyId, event) {
    // Utiliser l'événement passé en paramètre
    const clickedElement = event || window.event;
    const heartBtn = clickedElement.target.closest('button');
    
    if (!heartBtn) return;
    
    // Vérifier si l'utilisateur est connecté
    if (!isUserLoggedIn()) {
        if (typeof openLoginModal === 'function') {
            openLoginModal();
        }
        return;
    }
    
    const heartIcon = heartBtn.querySelector('i');
    if (!heartIcon) return;
    
    // Animation visuelle immédiate pour un feedback rapide
    heartIcon.classList.toggle('far');
    heartIcon.classList.toggle('fas');
    heartIcon.classList.toggle('text-red-500');
    
    // Appel AJAX pour sauvegarder en base de données
    fetch('../includes/favorites.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            property_id: propertyId,
            action: 'toggle'
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Erreur réseau');
        }
        return response.json();
    })
    .then(data => {
        if (!data.success) {
            // Annuler les changements visuels en cas d'erreur
            heartIcon.classList.toggle('far');
            heartIcon.classList.toggle('fas');
            heartIcon.classList.toggle('text-red-500');
            showNotification('Erreur lors de la mise à jour des favoris', 'error');
        } else {
            // Feedback de succès
            const action = data.action === 'added' ? 'ajoutée aux' : 'retirée des';
            showNotification(`Propriété ${action} favoris`, 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        // Annuler les changements visuels en cas d'erreur
        heartIcon.classList.toggle('far');
        heartIcon.classList.toggle('fas');
        heartIcon.classList.toggle('text-red-500');
        showNotification('Erreur de connexion', 'error');
    });
}

/**
 * Vérifie si l'utilisateur est connecté
 * @returns {boolean}
 */
function isUserLoggedIn() {
    return document.body.classList.contains('user-logged-in');
}

/**
 * Affiche une notification à l'utilisateur
 * @param {string} message - Message à afficher
 * @param {string} type - Type de notification (success, error, warning)
 */
function showNotification(message, type = 'info') {
    // Créer l'élément de notification
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 transform transition-transform duration-300 ${
        type === 'success' ? 'bg-green-500 text-white' :
        type === 'error' ? 'bg-red-500 text-white' :
        type === 'warning' ? 'bg-yellow-500 text-gray-800' :
        'bg-blue-500 text-white'
    }`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${
                type === 'success' ? 'fa-check-circle' :
                type === 'error' ? 'fa-exclamation-circle' :
                type === 'warning' ? 'fa-exclamation-triangle' :
                'fa-info-circle'
            } mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    // Ajouter au DOM
    document.body.appendChild(notification);
    
    // Auto-suppression après 5 secondes
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 5000);
}

/**
 * Affiche un indicateur de chargement sur un élément
 * @param {HTMLElement} element - Élément à modifier
 */
function showLoading(element) {
    if (element) {
        const originalText = element.getAttribute('data-original-text') || element.innerHTML;
        element.setAttribute('data-original-text', originalText);
        element.disabled = true;
        
        if (element.tagName === 'BUTTON' || (element.type && element.type === 'submit')) {
            element.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Chargement...';
        }
    }
}

/**
 * Cache l'indicateur de chargement sur un élément
 * @param {HTMLElement} element - Élément à modifier
 */
function hideLoading(element) {
    if (element) {
        element.disabled = false;
        const originalText = element.getAttribute('data-original-text');
        if (originalText) {
            element.innerHTML = originalText;
        }
    }
}

/**
 * Formate un prix pour l'affichage
 * @param {number} price - Prix à formater
 * @returns {string} Prix formaté
 */
function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR').format(price) + ' Ar';
}

/**
 * Formate l'entrée utilisateur dans les champs prix
 * @param {string} value - Valeur à formater
 * @returns {string} Valeur formatée
 */
function formatPriceInput(value) {
    // Supprimer tous les espaces existants
    const cleanValue = value.toString().replace(/\s/g, '');
    // Formater avec des espaces tous les 3 chiffres
    return cleanValue.replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
}

/**
 * Validation d'email
 * @param {string} email - Email à valider
 * @returns {boolean}
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Validation de téléphone (format Madagascar)
 * @param {string} phone - Numéro à valider
 * @returns {boolean}
 */
function isValidPhone(phone) {
    const phoneRegex = /^(\+261|0)[\s-]?[32-38][\s-]?(\d{2}[\s-]?){3}$/;
    return phoneRegex.test(phone.replace(/\s/g, ''));
}

/**
 * Confirmation pour les actions critiques
 * @param {string} message - Message de confirmation
 * @param {function} callback - Fonction à exécuter si confirmé
 */
function confirmAction(message, callback) {
    if (confirm(message)) {
        if (typeof callback === 'function') {
            callback();
        }
    }
}

/**
 * Copie du texte dans le presse-papier
 * @param {string} text - Texte à copier
 */
function copyToClipboard(text) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => {
            showNotification('Copié dans le presse-papier', 'success');
        }).catch(err => {
            console.error('Erreur de copie:', err);
            showNotification('Erreur lors de la copie', 'error');
        });
    } else {
        // Fallback pour les anciens navigateurs
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        try {
            document.execCommand('copy');
            showNotification('Copié dans le presse-papier', 'success');
        } catch (err) {
            console.error('Erreur de copie:', err);
            showNotification('Erreur lors de la copie', 'error');
        }
        document.body.removeChild(textArea);
    }
}

/**
 * Initialisation quand le DOM est chargé
 */
document.addEventListener('DOMContentLoaded', function() {
    console.log('ImmoMad - Initialisation du site');
    
    // Auto-submit des filtres sur les pages de propriétés
    const filterSelects = document.querySelectorAll('select[name="type"], select[name="city"], select[name="bedrooms"]');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            if (this.form) {
                showLoading(this);
                this.form.submit();
            }
        });
    });
    
    // CORRECTION : Recherche avec debounce - vérification améliorée
    const searchInputs = document.querySelectorAll('input[name="search"]');
    if (searchInputs.length > 0) {
        searchInputs.forEach(searchInput => {
            let searchTimeout;
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    if (this.form) {
                        showLoading(this);
                        this.form.submit();
                    }
                }, 800); // 800ms de délai
            });
        });
    }
    
    // Animation au scroll pour les cartes propriétés
    const animatedElements = document.querySelectorAll('.property-card, .fade-in');
    if (animatedElements.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    // Optionnel: arrêter d'observer après animation
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });
        
        animatedElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    }
    
    // Gestion des messages flash (auto-disparition après 5 secondes)
    setTimeout(() => {
        const alerts = document.querySelectorAll('[role="alert"]');
        alerts.forEach(alert => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.parentNode.removeChild(alert);
                }
            }, 500);
        });
    }, 5000);
    
    // Amélioration UX pour les formulaires - désactivation pendant le submit
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        // Sauvegarder le texte original des boutons submit
        const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
        if (submitBtn && !submitBtn.hasAttribute('data-original-text')) {
            submitBtn.setAttribute('data-original-text', submitBtn.innerHTML);
        }
        
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"], input[type="submit"]');
            if (submitBtn) {
                showLoading(submitBtn);
                
                // Réactiver le bouton après 10s maximum au cas où
                setTimeout(() => {
                    hideLoading(submitBtn);
                }, 10000);
            }
        });
    });
    
    // Gestion des champs de prix avec formatage
    const priceInputs = document.querySelectorAll('input[type="number"][name*="price"]');
    priceInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value) {
                this.value = formatPriceInput(this.value);
            }
        });
        
        input.addEventListener('focus', function() {
            this.value = this.value.replace(/\s/g, '');
        });
    });
    
    // Amélioration mobile : fermer le menu au clic sur un lien
    const navLinks = document.querySelectorAll('nav a');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            // Fermer les menus mobiles si nécessaire
            const mobileMenu = document.querySelector('.mobile-menu');
            if (mobileMenu && mobileMenu.classList.contains('open')) {
                mobileMenu.classList.remove('open');
            }
        });
    });
    
    console.log('ImmoMad - Initialisation terminée');
});

/**
 * Gestion des erreurs globales
 */
window.addEventListener('error', function(e) {
    console.error('Erreur JavaScript:', e.error);
    // En production, vous pourriez envoyer cette erreur à un service de tracking
});

/**
 * Gestion des promesses rejetées non catchées
 */
window.addEventListener('unhandledrejection', function(e) {
    console.error('Promesse rejetée non gérée:', e.reason);
    e.preventDefault();
});