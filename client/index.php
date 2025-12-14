<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Récupérer les propriétés récentes
$stmt = $pdo->query("SELECT * FROM properties WHERE status = 'disponible' ORDER BY created_at DESC LIMIT 6");
$recent_properties = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Immobilier Madagascar - Accueil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome 6.5 pour icônes modernes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/licence/assets/css/custom.css">
    <style>
        /* Animations et effets visuels améliorés */
        .hero-gradient {
            background: linear-gradient(135deg, #1e40af 0%, #7c3aed 50%, #db2777 100%);
        }
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .btn-shine {
            position: relative;
            overflow: hidden;
        }
        .btn-shine::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            transition: 0.5s;
        }
        .btn-shine:hover::after {
            left: 100%;
        }
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #2563eb, #7c3aed);
            transition: width 0.3s ease;
        }
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }
        .feature-icon {
            transition: transform 0.3s ease;
        }
        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }
        .search-bar {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        .pulse-dot {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .stat-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.7) 100%);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="bg-gray-50 <?php echo is_logged_in() ? 'user-logged-in' : ''; ?>"> 
    <!-- Header amélioré avec effets de navigation -->
    <header class="bg-white/95 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center group">
                    <div class="bg-gradient-to-br from-blue-600 to-purple-600 p-2 rounded-xl mr-3 transition-transform group-hover:scale-110">
                        <i class="fas fa-building text-white text-xl"></i>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">ImmoMad</span>
                </div>
                
                <div class="hidden md:flex space-x-8">
                    <a href="index.php" class="nav-link active text-blue-600 font-semibold flex items-center gap-2">
                        <i class="fas fa-home text-sm"></i> Accueil
                    </a>
                    <a href="properties.php" class="nav-link text-gray-600 hover:text-blue-600 flex items-center gap-2">
                        <i class="fas fa-building text-sm"></i> Propriétés
                    </a>
                    <a href="contact.php" class="nav-link text-gray-600 hover:text-blue-600 flex items-center gap-2">
                        <i class="fas fa-envelope text-sm"></i> Contact
                    </a>
                </div>
                
                <div class="flex items-center space-x-4">
                    <?php if (is_logged_in()): ?>
                        <div class="flex items-center gap-2 bg-gray-100 px-3 py-2 rounded-full">
                            <i class="fas fa-user-circle text-blue-600"></i>
                            <span class="text-gray-700 text-sm"><?php echo $_SESSION['full_name']; ?></span>
                        </div>
                        <a href="../admin/dashboard.php" class="btn-shine bg-gradient-to-r from-blue-600 to-purple-600 text-white px-5 py-2 rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
                            <i class="fas fa-tachometer-alt"></i> Tableau de bord
                        </a>
                    <?php else: ?>
                        <button onclick="openLoginModal()" class="text-gray-600 hover:text-blue-600 flex items-center gap-2 transition-colors">
                            <i class="fas fa-sign-in-alt"></i> Connexion
                        </button>
                        <button onclick="openRegisterModal()" class="btn-shine bg-gradient-to-r from-blue-600 to-purple-600 text-white px-5 py-2 rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
                            <i class="fas fa-user-plus"></i> Inscription
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section avec design moderne et animations -->
    <section class="hero-gradient text-white py-24 relative overflow-hidden">
        <!-- Éléments décoratifs -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        </div>
        
        <div class="container mx-auto px-6 text-center relative z-10">
            <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full text-sm mb-6">
                <span class="pulse-dot w-2 h-2 bg-green-400 rounded-full"></span>
                Plus de 500 propriétés disponibles
            </div>
            
            <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                Trouvez Votre Maison <br>
                <span class="text-yellow-300">de Rêve</span> à Madagascar
            </h1>
            <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto">
                Découvrez les meilleures propriétés à louer dans toute l'île avec notre plateforme moderne et intuitive
            </p>
            
            <!-- Barre de recherche améliorée -->
            <div class="search-bar rounded-2xl p-3 shadow-2xl max-w-4xl mx-auto">
                <div class="flex flex-col md:flex-row gap-3">
                    <div class="flex-1 relative">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" placeholder="Rechercher par ville..." class="w-full pl-12 pr-4 py-4 text-gray-800 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                    <div class="relative">
                        <i class="fas fa-home absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <select class="pl-12 pr-8 py-4 text-gray-800 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 appearance-none bg-white">
                            <option value="">Type de propriété</option>
                            <option value="appartement">Appartement</option>
                            <option value="maison">Maison</option>
                            <option value="villa">Villa</option>
                        </select>
                    </div>
                    <div class="relative">
                        <i class="fas fa-coins absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="number" placeholder="Budget max" class="pl-12 pr-4 py-4 text-gray-800 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 w-full md:w-40">
                    </div>
                    <button class="btn-shine bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-xl hover:shadow-lg transition-all flex items-center justify-center gap-2 font-medium">
                        <i class="fas fa-search"></i> Rechercher
                    </button>
                </div>
            </div>
            
            <!-- Statistiques rapides -->
            <div class="grid grid-cols-3 gap-4 max-w-2xl mx-auto mt-12">
                <div class="stat-card rounded-xl p-4">
                    <div class="text-3xl font-bold text-blue-600">500+</div>
                    <div class="text-sm text-gray-600">Propriétés</div>
                </div>
                <div class="stat-card rounded-xl p-4">
                    <div class="text-3xl font-bold text-purple-600">1200+</div>
                    <div class="text-sm text-gray-600">Clients satisfaits</div>
                </div>
                <div class="stat-card rounded-xl p-4">
                    <div class="text-3xl font-bold text-pink-600">15+</div>
                    <div class="text-sm text-gray-600">Villes couvertes</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section services avec icônes FontAwesome -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <span class="inline-block bg-blue-100 text-blue-600 px-4 py-2 rounded-full text-sm font-medium mb-4">
                    <i class="fas fa-star mr-2"></i>Nos Services
                </span>
                <h2 class="text-3xl font-bold text-gray-800">Pourquoi nous choisir ?</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="feature-card text-center p-8 rounded-2xl border border-gray-100 hover:border-blue-200 hover:shadow-xl transition-all">
                    <div class="feature-icon inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl mb-6">
                        <i class="fas fa-shield-alt text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Sécurité garantie</h3>
                    <p class="text-gray-600">Toutes nos propriétés sont vérifiées et sécurisées pour votre tranquillité d'esprit.</p>
                </div>
                
                <div class="feature-card text-center p-8 rounded-2xl border border-gray-100 hover:border-purple-200 hover:shadow-xl transition-all">
                    <div class="feature-icon inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl mb-6">
                        <i class="fas fa-headset text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Support 24/7</h3>
                    <p class="text-gray-600">Notre équipe est disponible à tout moment pour répondre à vos questions.</p>
                </div>
                
                <div class="feature-card text-center p-8 rounded-2xl border border-gray-100 hover:border-pink-200 hover:shadow-xl transition-all">
                    <div class="feature-icon inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl mb-6">
                        <i class="fas fa-bolt text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Réservation rapide</h3>
                    <p class="text-gray-600">Processus de réservation simple et rapide en quelques clics.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Propriétés récentes avec cartes améliorées -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center mb-12">
                <div>
                    <span class="inline-block bg-blue-100 text-blue-600 px-4 py-2 rounded-full text-sm font-medium mb-4">
                        <i class="fas fa-clock mr-2"></i>Nouveautés
                    </span>
                    <h2 class="text-3xl font-bold text-gray-800">Propriétés Récentes</h2>
                </div>
                <a href="properties.php" class="hidden md:flex items-center gap-2 text-blue-600 hover:text-blue-700 font-medium">
                    Voir tout <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($recent_properties as $property): ?>
                <div class="card-hover bg-white rounded-2xl shadow-lg overflow-hidden group">
                    <div class="relative overflow-hidden">
                        <?php 
                        $images = !empty($property['images']) ? explode(',', $property['images']) : [];
                        $main_image = !empty($images) ? '../' . $images[0] : '../assets/images/default.jpg';
                        ?>
                        <img src="<?php echo $main_image; ?>" 
                             alt="<?php echo $property['title']; ?>" 
                             class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500">
                        
                        <!-- Overlay gradient -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        
                        <!-- Badge prix -->
                        <div class="absolute top-4 right-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-xl font-bold shadow-lg">
                            <?php echo number_format($property['price'], 0, ',', ' '); ?> Ar
                            <span class="text-xs font-normal opacity-80">/mois</span>
                        </div>
                        
                        <!-- Badge type -->
                        <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-gray-800 px-3 py-1 rounded-lg text-sm font-medium flex items-center gap-1">
                            <i class="fas fa-home text-blue-600 text-xs"></i>
                            <?php echo ucfirst($property['type'] ?? 'Maison'); ?>
                        </div>
                        
                        <!-- Localisation en bas -->
                        <div class="absolute bottom-4 left-4 text-white flex items-center gap-2">
                            <i class="fas fa-map-marker-alt"></i>
                            <span class="text-sm"><?php echo $property['location'] . ', ' . $property['city']; ?></span>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-4 group-hover:text-blue-600 transition-colors">
                            <?php echo $property['title']; ?>
                        </h3>
                        
                        <!-- Caractéristiques -->
                        <div class="flex justify-between items-center py-4 border-y border-gray-100 mb-4">
                            <div class="flex items-center gap-2 text-gray-600">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-bed text-blue-600 text-sm"></i>
                                </div>
                                <span class="text-sm font-medium"><?php echo $property['bedrooms']; ?> Ch.</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-600">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-bath text-purple-600 text-sm"></i>
                                </div>
                                <span class="text-sm font-medium"><?php echo $property['bathrooms']; ?> SdB</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-600">
                                <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-vector-square text-pink-600 text-sm"></i>
                                </div>
                                <span class="text-sm font-medium"><?php echo $property['surface_area']; ?> m²</span>
                            </div>
                        </div>
                        
                        <button class="w-full btn-shine bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-xl hover:shadow-lg transition-all font-medium flex items-center justify-center gap-2">
                            <i class="fas fa-eye"></i> Voir les détails
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-12 md:hidden">
                <a href="properties.php" class="inline-flex items-center gap-2 bg-white text-blue-600 border-2 border-blue-600 px-8 py-3 rounded-xl hover:bg-blue-50 font-medium transition-colors">
                    <i class="fas fa-th-large"></i> Voir toutes les propriétés
                </a>
            </div>
        </div>
    </section>

    <!-- Modals pour connexion/inscription -->
    <?php include '../includes/modals.php'; ?>

    <!-- Footer amélioré -->
    <footer class="bg-gray-900 text-white pt-16 pb-8">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg-gradient-to-br from-blue-600 to-purple-600 p-2 rounded-xl">
                            <i class="fas fa-building text-white text-xl"></i>
                        </div>
                        <span class="text-xl font-bold">ImmoMad</span>
                    </div>
                    <p class="text-gray-400 mb-6">Votre partenaire de confiance pour la location immobilière à Madagascar.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-pink-600 transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-400 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold mb-6 flex items-center gap-2">
                        <i class="fas fa-link text-blue-500"></i> Liens rapides
                    </h4>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="#" class="hover:text-white hover:pl-2 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs"></i> Accueil</a></li>
                        <li><a href="#" class="hover:text-white hover:pl-2 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs"></i> Propriétés</a></li>
                        <li><a href="#" class="hover:text-white hover:pl-2 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs"></i> Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-6 flex items-center gap-2">
                        <i class="fas fa-phone-alt text-green-500"></i> Contact
                    </h4>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-center gap-3">
                            <i class="fas fa-phone text-blue-500"></i> +261 34 00 000 00
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-envelope text-purple-500"></i> contact@immomad.mg
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-map-marker-alt text-pink-500"></i> Antananarivo, Madagascar
                        </li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-6 flex items-center gap-2">
                        <i class="fas fa-paper-plane text-yellow-500"></i> Newsletter
                    </h4>
                    <p class="text-gray-400 mb-4 text-sm">Recevez nos dernières offres</p>
                    <div class="flex">
                        <input type="email" placeholder="Votre email" class="flex-1 px-4 py-3 rounded-l-xl bg-gray-800 border border-gray-700 focus:outline-none focus:border-blue-500 text-sm">
                        <button class="bg-gradient-to-r from-blue-600 to-purple-600 px-4 py-3 rounded-r-xl hover:opacity-90 transition-opacity">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center text-gray-500 text-sm">
                <p>&copy; <?php echo date('Y'); ?> ImmoMad. Tous droits réservés. <i class="fas fa-heart text-red-500 mx-1"></i> Made in Madagascar</p>
            </div>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
</body>
</html>
