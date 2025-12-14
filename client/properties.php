<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Messages
$success = '';
$error = '';

// Récupérer les filtres
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$type_filter = isset($_GET['type']) ? sanitize_input($_GET['type']) : '';
$city_filter = isset($_GET['city']) ? sanitize_input($_GET['city']) : '';
$price_min = isset($_GET['price_min']) ? (float)$_GET['price_min'] : 0;
$price_max = isset($_GET['price_max']) ? (float)$_GET['price_max'] : 100000000;
$bedrooms = isset($_GET['bedrooms']) ? (int)$_GET['bedrooms'] : 0;

// Construire la requête avec filtres
$sql = "SELECT * FROM properties WHERE status = 'disponible'";
$params = [];

if (!empty($search)) {
    $sql .= " AND (title LIKE ? OR description LIKE ? OR location LIKE ? OR city LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

if (!empty($type_filter)) {
    $sql .= " AND type = ?";
    $params[] = $type_filter;
}

if (!empty($city_filter)) {
    $sql .= " AND city = ?";
    $params[] = $city_filter;
}

if ($price_min > 0) {
    $sql .= " AND price >= ?";
    $params[] = $price_min;
}

if ($price_max < 100000000) {
    $sql .= " AND price <= ?";
    $params[] = $price_max;
}

if ($bedrooms > 0) {
    $sql .= " AND bedrooms >= ?";
    $params[] = $bedrooms;
}

$sql .= " ORDER BY created_at DESC";

// Exécuter la requête
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll();

// Récupérer les villes distinctes pour le filtre
$cities_stmt = $pdo->query("SELECT DISTINCT city FROM properties WHERE status = 'disponible' ORDER BY city");
$cities = $cities_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toutes les Propriétés - ImmoMad</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome 6.5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/licence/assets/css/custom.css">
    <style>
        /* Styles améliorés */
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
        .filter-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        }
        .input-icon {
            transition: all 0.3s ease;
        }
        .input-group:focus-within .input-icon {
            color: #2563eb;
            transform: scale(1.1);
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .favorite-btn {
            transition: all 0.3s ease;
        }
        .favorite-btn:hover {
            transform: scale(1.2);
        }
        .favorite-btn.active i {
            color: #ef4444;
        }
    </style>
</head>
<body class="bg-gray-50 <?php echo is_logged_in() ? 'user-logged-in' : '' ; ?>">
    <!-- Header amélioré -->
    <header class="bg-white/95 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center group">
                    <a href="index.php" class="flex items-center">
                        <div class="bg-gradient-to-br from-blue-600 to-purple-600 p-2 rounded-xl mr-3 transition-transform group-hover:scale-110">
                            <i class="fas fa-building text-white text-xl"></i>
                        </div>
                        <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">ImmoMad</span>
                    </a>
                </div>
                
                <div class="hidden md:flex space-x-8">
                    <a href="index.php" class="nav-link text-gray-600 hover:text-blue-600 flex items-center gap-2">
                        <i class="fas fa-home text-sm"></i> Accueil
                    </a>
                    <a href="properties.php" class="nav-link active text-blue-600 font-semibold flex items-center gap-2">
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
                        <?php if (is_admin()): ?>
                            <a href="../admin/dashboard.php" class="btn-shine bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        <?php endif; ?>
                        <a href="../includes/logout.php" class="text-gray-600 hover:text-red-600 transition-colors flex items-center gap-2">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    <?php else: ?>
                        <a href="index.php#login" class="text-gray-600 hover:text-blue-600 flex items-center gap-2">
                            <i class="fas fa-sign-in-alt"></i> Connexion
                        </a>
                        <a href="index.php#register" class="btn-shine bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
                            <i class="fas fa-user-plus"></i> Inscription
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section amélioré -->
    <section class="hero-gradient text-white py-16 relative overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        </div>
        
        <div class="container mx-auto px-6 text-center relative z-10">
            <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full text-sm mb-4">
                <i class="fas fa-search"></i> Explorer notre catalogue
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Trouvez la Propriété <span class="text-yellow-300">Parfaite</span></h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto">Découvrez notre sélection de biens immobiliers à travers Madagascar</p>
        </div>
    </section>

    <!-- Filtres améliorés -->
    <section class="py-8 -mt-8 relative z-20">
        <div class="container mx-auto px-6">
            <div class="filter-card rounded-2xl p-6 shadow-xl border border-gray-100">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-filter text-white"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Filtrer les propriétés</h2>
                </div>
                
                <form method="GET" action="" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Recherche -->
                    <div class="input-group">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-search mr-1 text-blue-600"></i> Recherche
                        </label>
                        <div class="relative">
                            <i class="fas fa-magnifying-glass input-icon absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                                   placeholder="Nom, lieu, description..."
                                   class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                    </div>
                    
                    <!-- Type -->
                    <div class="input-group">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-home mr-1 text-purple-600"></i> Type
                        </label>
                        <div class="relative">
                            <i class="fas fa-building input-icon absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <select name="type" class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 appearance-none bg-white">
                                <option value="">Tous les types</option>
                                <option value="appartement" <?php echo $type_filter == 'appartement' ? 'selected' : ''; ?>>Appartement</option>
                                <option value="maison" <?php echo $type_filter == 'maison' ? 'selected' : ''; ?>>Maison</option>
                                <option value="villa" <?php echo $type_filter == 'villa' ? 'selected' : ''; ?>>Villa</option>
                                <option value="terrain" <?php echo $type_filter == 'terrain' ? 'selected' : ''; ?>>Terrain</option>
                                <option value="commercial" <?php echo $type_filter == 'commercial' ? 'selected' : ''; ?>>Commercial</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Ville -->
                    <div class="input-group">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-map-marker-alt mr-1 text-pink-600"></i> Ville
                        </label>
                        <div class="relative">
                            <i class="fas fa-city input-icon absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <select name="city" class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 appearance-none bg-white">
                                <option value="">Toutes les villes</option>
                                <?php foreach ($cities as $city): ?>
                                    <option value="<?php echo $city['city']; ?>" 
                                        <?php echo $city_filter == $city['city'] ? 'selected' : ''; ?>>
                                        <?php echo $city['city']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Chambres -->
                    <div class="input-group">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-bed mr-1 text-green-600"></i> Chambres min.
                        </label>
                        <div class="relative">
                            <i class="fas fa-bed input-icon absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <select name="bedrooms" class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 appearance-none bg-white">
                                <option value="0">Toutes</option>
                                <option value="1" <?php echo $bedrooms == 1 ? 'selected' : ''; ?>>1+</option>
                                <option value="2" <?php echo $bedrooms == 2 ? 'selected' : ''; ?>>2+</option>
                                <option value="3" <?php echo $bedrooms == 3 ? 'selected' : ''; ?>>3+</option>
                                <option value="4" <?php echo $bedrooms == 4 ? 'selected' : ''; ?>>4+</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Prix -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-coins mr-1 text-yellow-600"></i> Fourchette de prix (Ar/mois)
                        </label>
                        <div class="flex gap-4">
                            <div class="flex-1 relative">
                                <i class="fas fa-arrow-down input-icon absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="number" name="price_min" value="<?php echo $price_min > 0 ? $price_min : ''; ?>" 
                                       placeholder="Prix min" 
                                       class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 transition-all">
                            </div>
                            <div class="flex-1 relative">
                                <i class="fas fa-arrow-up input-icon absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="number" name="price_max" value="<?php echo $price_max < 100000000 ? $price_max : ''; ?>" 
                                       placeholder="Prix max" 
                                       class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 transition-all">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Boutons -->
                    <div class="md:col-span-2 flex gap-4 items-end">
                        <button type="submit" class="flex-1 btn-shine bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-3 rounded-xl hover:shadow-lg transition-all font-medium flex items-center justify-center gap-2">
                            <i class="fas fa-search"></i> Appliquer les filtres
                        </button>
                        <a href="properties.php" class="flex-1 bg-gray-100 text-gray-700 px-8 py-3 rounded-xl hover:bg-gray-200 transition-colors font-medium flex items-center justify-center gap-2">
                            <i class="fas fa-rotate-left"></i> Réinitialiser
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Résultats améliorés -->
    <section class="py-12">
        <div class="container mx-auto px-6">
            <!-- En-tête résultats -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold">
                        <?php echo count($properties); ?>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Propriétés trouvées</h2>
                        <p class="text-sm text-gray-500">Résultats correspondant à vos critères</p>
                    </div>
                </div>
                
                <!-- Tri -->
                <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-xl border border-gray-200">
                    <i class="fas fa-sort text-gray-400"></i>
                    <span class="text-gray-600 text-sm">Trier par :</span>
                    <select class="border-none bg-transparent focus:outline-none text-gray-800 font-medium">
                        <option value="newest">Plus récentes</option>
                        <option value="price_asc">Prix croissant</option>
                        <option value="price_desc">Prix décroissant</option>
                    </select>
                </div>
            </div>

            <!-- Liste des propriétés -->
            <?php if (empty($properties)): ?>
                <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-home-lg text-4xl text-gray-400"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Aucune propriété trouvée</h3>
                    <p class="text-gray-500 mb-8 max-w-md mx-auto">Essayez de modifier vos critères de recherche ou réinitialisez les filtres pour voir toutes les propriétés disponibles.</p>
                    <a href="properties.php" class="inline-flex items-center gap-2 btn-shine bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-3 rounded-xl hover:shadow-lg transition-all font-medium">
                        <i class="fas fa-rotate-left"></i> Voir toutes les propriétés
                    </a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php foreach ($properties as $property): ?>
                    <div class="card-hover bg-white rounded-2xl shadow-lg overflow-hidden group property-card"
                         data-type="<?php echo $property['type']; ?>"
                         data-price="<?php echo $property['price']; ?>"
                         data-bedrooms="<?php echo $property['bedrooms']; ?>">
                        
                        <!-- Image -->
                        <div class="relative overflow-hidden">
                            <?php 
                            $images = !empty($property['images']) ? explode(',', $property['images']) : [];
                            $main_image = !empty($images) ? $images[0] : 'https://via.placeholder.com/400x300?text=ImmoMad';
                            ?>
                            <img src="<?php echo $main_image; ?>" 
                                 alt="<?php echo $property['title']; ?>" 
                                 class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500">
                            
                            <!-- Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                            
                            <!-- Badge prix -->
                            <div class="absolute top-4 right-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-xl font-bold shadow-lg">
                                <?php echo number_format($property['price'], 0, ',', ' '); ?> Ar
                                <span class="text-xs font-normal opacity-80">/mois</span>
                            </div>
                            
                            <!-- Badge type -->
                            <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-gray-800 px-3 py-1 rounded-lg text-sm font-medium flex items-center gap-1">
                                <i class="fas fa-home text-blue-600 text-xs"></i>
                                <?php echo ucfirst($property['type']); ?>
                            </div>
                            
                            <!-- Badge statut -->
                            <div class="absolute bottom-4 left-4 bg-green-500 text-white px-3 py-1 rounded-lg text-sm font-medium flex items-center gap-1">
                                <i class="fas fa-check-circle"></i> Disponible
                            </div>
                            
                            <!-- Bouton favori -->
                            <?php if (is_logged_in()): ?>
                            <button onclick="toggleFavorite(<?php echo $property['id']; ?>, event)" 
                                    class="favorite-btn absolute bottom-4 right-4 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-lg hover:bg-white">
                                <i class="far fa-heart text-gray-600"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Contenu -->
                        <div class="p-6">
                            <!-- Titre et localisation -->
                            <h3 class="text-xl font-bold text-gray-800 mb-2 truncate group-hover:text-blue-600 transition-colors">
                                <?php echo $property['title']; ?>
                            </h3>
                            <p class="text-gray-500 mb-4 flex items-center gap-2">
                                <i class="fas fa-map-marker-alt text-blue-600"></i>
                                <span class="truncate"><?php echo $property['location'] . ', ' . $property['city']; ?></span>
                            </p>
                            
                            <!-- Caractéristiques -->
                            <div class="flex justify-between items-center py-4 border-y border-gray-100 mb-4">
                                <div class="flex items-center gap-2 text-gray-600">
                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-bed text-blue-600 text-sm"></i>
                                    </div>
                                    <span class="text-sm font-medium"><?php echo $property['bedrooms'] ?: '0'; ?> ch.</span>
                                </div>
                                <div class="flex items-center gap-2 text-gray-600">
                                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-bath text-purple-600 text-sm"></i>
                                    </div>
                                    <span class="text-sm font-medium"><?php echo $property['bathrooms'] ?: '0'; ?> sdb</span>
                                </div>
                                <div class="flex items-center gap-2 text-gray-600">
                                    <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-vector-square text-pink-600 text-sm"></i>
                                    </div>
                                    <span class="text-sm font-medium"><?php echo $property['surface_area'] ?: '0'; ?> m²</span>
                                </div>
                            </div>
                            
                            <!-- Description courte -->
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                <?php 
                                $description = strip_tags($property['description']);
                                echo strlen($description) > 100 ? substr($description, 0, 100) . '...' : $description;
                                ?>
                            </p>
                            
                            <!-- Actions -->
                            <button onclick="loadPropertyDetails(<?php echo $property['id']; ?>)" 
                                    class="w-full btn-shine bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-xl hover:shadow-lg transition-all font-medium flex items-center justify-center gap-2">
                                <i class="fas fa-eye"></i> Voir les détails
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pagination améliorée -->
                <div class="mt-12 flex justify-center">
                    <nav class="flex items-center gap-2">
                        <a href="#" class="w-10 h-10 flex items-center justify-center text-gray-500 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-blue-300 transition-all">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        <a href="#" class="w-10 h-10 flex items-center justify-center text-white bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl font-medium shadow-lg">1</a>
                        <a href="#" class="w-10 h-10 flex items-center justify-center text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-blue-300 transition-all">2</a>
                        <a href="#" class="w-10 h-10 flex items-center justify-center text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-blue-300 transition-all">3</a>
                        <span class="px-2 text-gray-400">...</span>
                        <a href="#" class="w-10 h-10 flex items-center justify-center text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-blue-300 transition-all">10</a>
                        <a href="#" class="w-10 h-10 flex items-center justify-center text-gray-500 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-blue-300 transition-all">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Newsletter améliorée -->
    <section class="hero-gradient text-white py-16 relative overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        </div>
        
        <div class="container mx-auto px-6 text-center relative z-10">
            <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full text-sm mb-4">
                <i class="fas fa-bell"></i> Restez informé
            </div>
            <h2 class="text-3xl font-bold mb-4">Ne manquez pas les nouvelles propriétés</h2>
            <p class="text-blue-100 mb-8 max-w-xl mx-auto">Inscrivez-vous à notre newsletter pour recevoir les dernières offres directement dans votre boîte mail</p>
            <div class="max-w-lg mx-auto flex gap-3">
                <div class="flex-1 relative">
                    <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="email" placeholder="Votre adresse email" class="w-full pl-12 pr-4 py-4 rounded-xl text-gray-800 focus:ring-2 focus:ring-yellow-400">
                </div>
                <button class="bg-yellow-400 text-gray-900 px-8 py-4 rounded-xl hover:bg-yellow-300 transition-colors font-bold flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i> S'inscrire
                </button>
            </div>
        </div>
    </section>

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
                    <div class="flex space-x-3">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-blue-600 transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-sky-500 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-pink-600 transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold mb-6 flex items-center gap-2">
                        <i class="fas fa-link text-blue-500"></i> Liens rapides
                    </h4>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="index.php" class="hover:text-white hover:pl-2 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs"></i> Accueil</a></li>
                        <li><a href="properties.php" class="hover:text-white hover:pl-2 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs"></i> Propriétés</a></li>
                        <li><a href="contact.php" class="hover:text-white hover:pl-2 transition-all flex items-center gap-2"><i class="fas fa-chevron-right text-xs"></i> Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-6 flex items-center gap-2">
                        <i class="fas fa-phone-alt text-green-500"></i> Contact
                    </h4>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-center gap-3"><i class="fas fa-phone text-blue-500"></i> +261 34 00 000 00</li>
                        <li class="flex items-center gap-3"><i class="fas fa-envelope text-purple-500"></i> contact@immomad.mg</li>
                        <li class="flex items-center gap-3"><i class="fas fa-map-marker-alt text-pink-500"></i> Antananarivo, Madagascar</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-6 flex items-center gap-2">
                        <i class="fas fa-share-alt text-yellow-500"></i> Suivez-nous
                    </h4>
                    <p class="text-gray-400 text-sm mb-4">Rejoignez notre communauté sur les réseaux sociaux pour ne rien manquer.</p>
                    <div class="flex gap-2">
                        <a href="#" class="px-4 py-2 bg-gray-800 rounded-lg text-sm hover:bg-blue-600 transition-colors flex items-center gap-2">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="#" class="px-4 py-2 bg-gray-800 rounded-lg text-sm hover:bg-pink-600 transition-colors flex items-center gap-2">
                            <i class="fab fa-instagram"></i> Instagram
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center text-gray-500 text-sm">
                <p>&copy; <?php echo date('Y'); ?> ImmoMad. Tous droits réservés. <i class="fas fa-heart text-red-500 mx-1"></i> Made in Madagascar</p>
            </div>
        </div>
    </footer>

    <!-- Inclure les modals -->
    <?php include '../includes/modals.php'; ?>

    <script>
    function toggleFavorite(propertyId, event) {
        event.stopPropagation();
        const btn = event.currentTarget;
        const icon = btn.querySelector('i');
        
        icon.classList.toggle('far');
        icon.classList.toggle('fas');
        icon.classList.toggle('text-red-500');
        btn.classList.toggle('active');
        
        // Animation
        btn.style.transform = 'scale(1.3)';
        setTimeout(() => btn.style.transform = '', 200);
        
        console.log('Toggle favorite:', propertyId);
    }

    // Animation au scroll
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.property-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                }
            });
        }, { threshold: 0.1 });

        cards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(card);
        });
    });
    </script>
</body>
</html>
