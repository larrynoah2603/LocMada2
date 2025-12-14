<?php
// includes/modals.php
?>

<!-- Modal Connexion -->
<div id="loginModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg w-full max-w-md">
            <div class="flex justify-between items-center p-6 border-b">
                <h3 class="text-xl font-semibold">Connexion à votre compte</h3>
                <button onclick="closeLoginModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
            
            <form method="POST" action="../includes/auth.php" class="p-6">
                <input type="hidden" name="login" value="1">
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-2">
                        <i class="fas fa-user mr-2"></i>Nom d'utilisateur ou Email
                    </label>
                    <input type="text" name="username" required 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="Entrez votre nom d'utilisateur ou email">
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-medium mb-2">
                        <i class="fas fa-lock mr-2"></i>Mot de passe
                    </label>
                    <input type="password" name="password" required 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="Entrez votre mot de passe">
                </div>
                
                <button type="submit" 
                        class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                    <i class="fas fa-sign-in-alt mr-2"></i>Se connecter
                </button>
                
                <div class="mt-4 text-center text-sm text-gray-600">
                    Pas encore de compte ? 
                    <button type="button" onclick="switchToRegister()" class="text-blue-600 hover:text-blue-800 font-medium">
                        Créer un compte
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Inscription -->
<div id="registerModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg w-full max-w-md">
            <div class="flex justify-between items-center p-6 border-b">
                <h3 class="text-xl font-semibold">Créer un compte</h3>
                <button onclick="closeRegisterModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
            
            <form method="POST" action="../includes/auth.php" class="p-6">
                <input type="hidden" name="register" value="1">
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-2">
                        <i class="fas fa-user-circle mr-2"></i>Nom complet *
                    </label>
                    <input type="text" name="full_name" required 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="Votre nom complet">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-2">
                        <i class="fas fa-at mr-2"></i>Nom d'utilisateur *
                    </label>
                    <input type="text" name="username" required 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="Choisissez un nom d'utilisateur">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-2">
                        <i class="fas fa-envelope mr-2"></i>Adresse email *
                    </label>
                    <input type="email" name="email" required 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="votre@email.com">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-medium mb-2">
                        <i class="fas fa-phone mr-2"></i>Téléphone
                    </label>
                    <input type="tel" name="phone" 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="+261 34 00 000 00">
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-medium mb-2">
                        <i class="fas fa-key mr-2"></i>Mot de passe *
                    </label>
                    <input type="password" name="password" required 
                           class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="Créez un mot de passe sécurisé">
                    <p class="text-xs text-gray-500 mt-1">Minimum 6 caractères</p>
                </div>
                
                <button type="submit" 
                        class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition-colors font-medium">
                    <i class="fas fa-user-plus mr-2"></i>Créer mon compte
                </button>
                
                <div class="mt-4 text-center text-sm text-gray-600">
                    Déjà un compte ? 
                    <button type="button" onclick="switchToLogin()" class="text-blue-600 hover:text-blue-800 font-medium">
                        Se connecter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Détails Propriété -->
<div id="propertyModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center p-6 border-b sticky top-0 bg-white">
                <h3 class="text-xl font-semibold">Détails de la propriété</h3>
                <button onclick="closePropertyModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
            
            <div class="p-6" id="propertyModalContent">
                <!-- Le contenu sera chargé dynamiquement en JavaScript -->
            </div>
        </div>
    </div>
</div>

<script>
// Fonctions pour gérer les modals - version corrigée
function openLoginModal() {
    console.log('Opening login modal');
    const modal = document.getElementById('loginModal');
    if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    } else {
        console.error('Login modal not found');
    }
}

function closeLoginModal() {
    console.log('Closing login modal');
    const modal = document.getElementById('loginModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
}

function openRegisterModal() {
    console.log('Opening register modal');
    const modal = document.getElementById('registerModal');
    if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    } else {
        console.error('Register modal not found');
    }
}

function closeRegisterModal() {
    console.log('Closing register modal');
    const modal = document.getElementById('registerModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
}

function openPropertyModal() {
    console.log('Opening property modal');
    const modal = document.getElementById('propertyModal');
    if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    } else {
        console.error('Property modal not found');
    }
}

function closePropertyModal() {
    console.log('Closing property modal');
    const modal = document.getElementById('propertyModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
}

// Navigation entre modals
function switchToRegister() {
    console.log('Switching to register');
    closeLoginModal();
    setTimeout(openRegisterModal, 300);
}

function switchToLogin() {
    console.log('Switching to login');
    closeRegisterModal();
    setTimeout(openLoginModal, 300);
}

// Fonction pour charger les détails d'une propriété avec AJAX
function loadPropertyDetails(propertyId) {
    console.log('Chargement détails pour propriété:', propertyId);
    const modalContent = document.getElementById('propertyModalContent');
    if (!modalContent) {
        console.error('Contenu modal non trouvé');
        return;
    }
    
    // Afficher loader
    modalContent.innerHTML = `
        <div class="text-center py-12">
            <div class="animate-spin rounded-full h-16 w-16 border-b-2 border-blue-600 mx-auto mb-4"></div>
            <p class="text-gray-600 text-lg">Chargement des détails...</p>
        </div>
    `;
    
    openPropertyModal();
    
    // Appel AJAX pour récupérer les vraies données
    fetch(`../includes/get_property_details.php?id=${propertyId}`)
        .then(response => {
            if (!response.ok) throw new Error('Erreur réseau');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                displayPropertyDetails(data.property);
            } else {
                modalContent.innerHTML = `
                    <div class="text-center py-12">
                        <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                        <p class="text-gray-600">${data.error || 'Erreur lors du chargement'}</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            modalContent.innerHTML = `
                <div class="text-center py-12">
                    <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                    <p class="text-gray-600">Erreur de connexion au serveur</p>
                </div>
            `;
        });
}

// Fonction pour afficher les détails
function displayPropertyDetails(property) {
    const modalContent = document.getElementById('propertyModalContent');
    
    // Préparer les images
    let imagesHTML = '';
    let mainImage = '';
    let galleryHTML = '';
    
    if (property.images && property.images.length > 0) {
        // Image principale
        mainImage = property.images[0];
        
        // Galerie d'images
        property.images.forEach((image, index) => {
            imagesHTML += `
                <div class="cursor-pointer" onclick="changeMainImage('${image}', ${index})">
                    <img src="../${image}" alt="Image ${index + 1}" 
                         class="w-full h-20 object-cover rounded-lg border-2 border-transparent hover:border-blue-500 transition-all">
                </div>
            `;
            
            galleryHTML += `
                <div class="hidden gallery-image" data-index="${index}">
                    <img src="../${image}" alt="Image ${index + 1}" class="w-full h-auto rounded-lg">
                </div>
            `;
        });
    } else {
        mainImage = 'assets/images/default-property.jpg';
        imagesHTML = `
            <div class="col-span-4">
                <div class="w-full h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                    <i class="fas fa-home text-gray-400"></i>
                </div>
            </div>
        `;
    }
    
    // Préparer les commodités
    let amenitiesHTML = '';
    const amenitiesIcons = {
        'wifi': '<i class="fas fa-wifi mr-2"></i> WiFi',
        'parking': '<i class="fas fa-car mr-2"></i> Parking',
        'piscine': '<i class="fas fa-swimming-pool mr-2"></i> Piscine',
        'climatisation': '<i class="fas fa-snowflake mr-2"></i> Climatisation',
        'chauffage': '<i class="fas fa-fire mr-2"></i> Chauffage',
        'cuisine_equipee': '<i class="fas fa-utensils mr-2"></i> Cuisine équipée',
        'jardin': '<i class="fas fa-tree mr-2"></i> Jardin',
        'terrasse': '<i class="fas fa-umbrella-beach mr-2"></i> Terrasse'
    };
    
    if (property.amenities) {
        property.amenities.split(',').forEach(amenity => {
            if (amenitiesIcons[amenity]) {
                amenitiesHTML += `
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800 mr-2 mb-2">
                        ${amenitiesIcons[amenity]}
                    </span>
                `;
            }
        });
    }
    
    // HTML complet
    modalContent.innerHTML = `
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Galerie d'images -->
            <div>
                <!-- Image principale -->
                <div class="relative rounded-2xl overflow-hidden mb-4 shadow-lg">
                    <img id="mainPropertyImage" src="../${mainImage}" 
                         alt="${property.title}" 
                         class="w-full h-96 object-cover transition-all duration-300"
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'">
                    
                    <!-- Badges -->
                    <div class="absolute top-4 left-4">
                        <span class="bg-blue-600 text-white px-3 py-1 rounded-lg font-semibold text-sm">
                            ${property.type.charAt(0).toUpperCase() + property.type.slice(1)}
                        </span>
                    </div>
                    <div class="absolute top-4 right-4">
                        <span class="bg-green-500 text-white px-3 py-1 rounded-lg font-semibold text-sm">
                            <i class="fas fa-check mr-1"></i>Disponible
                        </span>
                    </div>
                </div>
                
                <!-- Miniatures -->
                <div class="grid grid-cols-4 gap-2">
                    ${imagesHTML}
                </div>
                
                <!-- Galerie complète (cachée) -->
                <div id="fullGallery" class="hidden">
                    ${galleryHTML}
                </div>
                
                <!-- Bouton voir plus d'images -->
                ${property.images && property.images.length > 4 ? `
                <div class="text-center mt-4">
                    <button onclick="openGallery()" class="text-blue-600 hover:text-blue-800 font-medium">
                        <i class="fas fa-images mr-2"></i>Voir toutes les photos (${property.images.length})
                    </button>
                </div>
                ` : ''}
            </div>
            
            <!-- Détails -->
            <div>
                <!-- En-tête -->
                <div class="mb-6">
                    <h3 class="text-3xl font-bold text-gray-800 mb-2">${property.title}</h3>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-2xl font-bold text-blue-600">
                                ${new Intl.NumberFormat('fr-FR').format(property.price)} Ar/mois
                            </span>
                            <span class="text-gray-500 ml-2">Loyer mensuel</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                            <span class="text-gray-700">${property.location}, ${property.city}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Caractéristiques -->
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="text-center p-4 bg-gray-50 rounded-xl">
                        <i class="fas fa-bed text-blue-500 text-2xl mb-2"></i>
                        <div class="font-bold text-lg">${property.bedrooms || '0'}</div>
                        <div class="text-gray-600 text-sm">Chambres</div>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-xl">
                        <i class="fas fa-bath text-blue-500 text-2xl mb-2"></i>
                        <div class="font-bold text-lg">${property.bathrooms || '0'}</div>
                        <div class="text-gray-600 text-sm">Salles de bain</div>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-xl">
                        <i class="fas fa-ruler-combined text-blue-500 text-2xl mb-2"></i>
                        <div class="font-bold text-lg">${property.surface_area || '0'} m²</div>
                        <div class="text-gray-600 text-sm">Surface</div>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="mb-6">
                    <h4 class="font-bold text-lg mb-2 text-gray-800">
                        <i class="fas fa-align-left mr-2 text-blue-500"></i>Description
                    </h4>
                    <p class="text-gray-600 leading-relaxed">${property.description || 'Aucune description disponible.'}</p>
                </div>
                
                <!-- Commodités -->
                ${amenitiesHTML ? `
                <div class="mb-6">
                    <h4 class="font-bold text-lg mb-2 text-gray-800">
                        <i class="fas fa-star mr-2 text-blue-500"></i>Équipements
                    </h4>
                    <div class="flex flex-wrap">
                        ${amenitiesHTML}
                    </div>
                </div>
                ` : ''}
                
                <!-- Actions -->
                <div class="flex space-x-4">
                    <button class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-xl hover:shadow-lg transition-all font-medium text-lg">
                        <i class="fas fa-phone mr-2"></i>Contacter
                    </button>
                    <button onclick="toggleFavorite(${property.id}, event)" 
                            class="bg-gray-100 text-gray-600 px-6 py-3 rounded-xl hover:bg-gray-200 transition-colors font-medium text-lg group">
                        <i class="far fa-heart group-hover:text-red-500 transition-colors"></i>
                    </button>
                </div>
                
                <!-- Informations supplémentaires -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-alt mr-2 text-blue-500"></i>
                            <span>Ajoutée le: ${new Date(property.created_at).toLocaleDateString('fr-FR')}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-building mr-2 text-blue-500"></i>
                            <span>Type: ${property.type.charAt(0).toUpperCase() + property.type.slice(1)}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-city mr-2 text-blue-500"></i>
                            <span>Ville: ${property.city}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-location-dot mr-2 text-blue-500"></i>
                            <span>Quartier: ${property.location}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Fonction toggleFavorite manquante - ajoutée
function toggleFavorite(propertyId, event) {
    event.preventDefault();
    event.stopPropagation();
    
    const button = event.currentTarget;
    const icon = button.querySelector('i');
    
    if (icon.classList.contains('far')) {
        icon.classList.remove('far');
        icon.classList.add('fas', 'text-red-500');
        // AJAX pour ajouter aux favoris
        console.log('Ajouter aux favoris:', propertyId);
    } else {
        icon.classList.remove('fas', 'text-red-500');
        icon.classList.add('far');
        // AJAX pour retirer des favoris
        console.log('Retirer des favoris:', propertyId);
    }
}

// Fonctions utilitaires pour la galerie
function changeMainImage(imageUrl, index) {
    const mainImg = document.getElementById('mainPropertyImage');
    if (mainImg) {
        mainImg.src = '../' + imageUrl;
    }
    
    // Mettre en évidence la miniature sélectionnée
    document.querySelectorAll('.cursor-pointer img').forEach((img, i) => {
        img.classList.remove('border-blue-500', 'border-2');
        if (i === index) {
            img.classList.add('border-blue-500', 'border-2');
        }
    });
}

function openGallery() {
    // Implémenter une galerie lightbox
    alert('Galerie complète - À implémenter');
}

// Fermer les modals en cliquant à l'extérieur ou avec Echap
document.addEventListener('click', function(event) {
    const loginModal = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');
    const propertyModal = document.getElementById('propertyModal');
    
    if (event.target === loginModal) {
        closeLoginModal();
    }
    if (event.target === registerModal) {
        closeRegisterModal();
    }
    if (event.target === propertyModal) {
        closePropertyModal();
    }
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeLoginModal();
        closeRegisterModal();
        closePropertyModal();
    }
});

// Initialisation - Vérifier que les fonctions sont disponibles
console.log('Modals functions loaded:', {
    openLoginModal: typeof openLoginModal,
    closeLoginModal: typeof closeLoginModal,
    openRegisterModal: typeof openRegisterModal,
    closeRegisterModal: typeof closeRegisterModal,
    openPropertyModal: typeof openPropertyModal,
    closePropertyModal: typeof closePropertyModal,
    loadPropertyDetails: typeof loadPropertyDetails,
    toggleFavorite: typeof toggleFavorite
});
</script>