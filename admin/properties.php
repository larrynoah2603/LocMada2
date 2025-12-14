<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
check_admin();

// Messages
$success = '';
$error = '';

// AJOUTER une propriété
if (isset($_POST['add_property'])) {
    $title = sanitize_input($_POST['title']);
    $description = sanitize_input($_POST['description']);
    $price = floatval($_POST['price']);
    $type = $_POST['type'];
    $location = sanitize_input($_POST['location']);
    $city = sanitize_input($_POST['city']);
    $district = sanitize_input($_POST['district'] ?? '');
    $surface_area = floatval($_POST['surface_area'] ?? 0);
    $bedrooms = intval($_POST['bedrooms'] ?? 0);
    $bathrooms = intval($_POST['bathrooms'] ?? 0);
    $amenities = isset($_POST['amenities']) ? implode(',', $_POST['amenities']) : '';
    $status = $_POST['status'];
    
    // Gestion des images
    $images = [];
    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['images']['error'][$key] === 0) {
                $file = [
                    'name' => $_FILES['images']['name'][$key],
                    'tmp_name' => $tmp_name,
                    'error' => $_FILES['images']['error'][$key]
                ];
                $image_path = upload_image($file);
                if ($image_path) {
                    $images[] = $image_path;
                }
            }
        }
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO properties (title, description, price, type, location, city, district, surface_area, bedrooms, bathrooms, images, amenities, status, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $price, $type, $location, $city, $district, $surface_area, $bedrooms, $bathrooms, implode(',', $images), $amenities, $status, $_SESSION['user_id']]);
        
        $success = "Propriété ajoutée avec succès !";
    } catch(PDOException $e) {
        $error = "Erreur lors de l'ajout: " . $e->getMessage();
        error_log("Erreur ajout propriété: " . $e->getMessage());
    }
}

// MODIFIER une propriété
if (isset($_POST['edit_property'])) {
    $property_id = intval($_POST['property_id']);
    $title = sanitize_input($_POST['title']);
    $description = sanitize_input($_POST['description']);
    $price = floatval($_POST['price']);
    $type = $_POST['type'];
    $location = sanitize_input($_POST['location']);
    $city = sanitize_input($_POST['city']);
    $district = sanitize_input($_POST['district'] ?? '');
    $surface_area = floatval($_POST['surface_area'] ?? 0);
    $bedrooms = intval($_POST['bedrooms'] ?? 0);
    $bathrooms = intval($_POST['bathrooms'] ?? 0);
    $amenities = isset($_POST['amenities']) ? implode(',', $_POST['amenities']) : '';
    $status = $_POST['status'];
    
    try {
        // Si nouvelles images
        $new_images = [];
        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['images']['error'][$key] === 0) {
                    $file = [
                        'name' => $_FILES['images']['name'][$key],
                        'tmp_name' => $tmp_name
                    ];
                    $image_path = upload_image($file);
                    if ($image_path) {
                        $new_images[] = $image_path;
                    }
                }
            }
        }
        
        // Récupérer anciennes images
        $stmt = $pdo->prepare("SELECT images FROM properties WHERE id = ?");
        $stmt->execute([$property_id]);
        $old_property = $stmt->fetch();
        $old_images = $old_property['images'] ? explode(',', $old_property['images']) : [];
        
        // Combiner images
        $all_images = array_merge($old_images, $new_images);
        
        $stmt = $pdo->prepare("UPDATE properties SET title = ?, description = ?, price = ?, type = ?, location = ?, city = ?, district = ?, surface_area = ?, bedrooms = ?, bathrooms = ?, images = ?, amenities = ?, status = ? WHERE id = ?");
        $stmt->execute([$title, $description, $price, $type, $location, $city, $district, $surface_area, $bedrooms, $bathrooms, implode(',', $all_images), $amenities, $status, $property_id]);
        
        $success = "Propriété modifiée avec succès !";
    } catch(PDOException $e) {
        $error = "Erreur lors de la modification: " . $e->getMessage();
    }
}

// SUPPRIMER une propriété
if (isset($_GET['delete'])) {
    $property_id = intval($_GET['delete']);
    
    try {
        $stmt = $pdo->prepare("DELETE FROM properties WHERE id = ?");
        $stmt->execute([$property_id]);
        $success = "Propriété supprimée avec succès !";
    } catch(PDOException $e) {
        $error = "Erreur lors de la suppression: " . $e->getMessage();
    }
}

// RÉCUPÉRER toutes les propriétés
try {
    $stmt = $pdo->query("
        SELECT p.*, u.username as owner_name 
        FROM properties p 
        LEFT JOIN users u ON p.user_id = u.id 
        ORDER BY p.created_at DESC
    ");
    $properties = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = "Erreur lors du chargement des propriétés: " . $e->getMessage();
    $properties = [];
}

// RÉCUPÉRER une propriété pour modification
$edit_property = null;
if (isset($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $edit_property = $stmt->fetch();
    } catch(PDOException $e) {
        $error = "Erreur lors du chargement de la propriété: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Propriétés - ImmoMad Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/licence/assets/css/custom.css">
    <style>
        /* Styles personnalisés cohérents */
        .sidebar-link {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: linear-gradient(90deg, rgba(255,255,255,0.1) 0%, transparent 100%);
            border-left-color: #60a5fa;
        }
        .gradient-sidebar {
            background: linear-gradient(180deg, #1e3a5f 0%, #0f2744 100%);
        }
        .form-input {
            transition: all 0.3s ease;
        }
        .form-input:focus {
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }
        .table-row {
            transition: all 0.2s ease;
        }
        .table-row:hover {
            background-color: #f8fafc;
        }
        .alert-slide {
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .checkbox-card {
            transition: all 0.2s ease;
        }
        .checkbox-card:hover {
            background-color: #f1f5f9;
        }
        .checkbox-card:has(input:checked) {
            background-color: #eff6ff;
            border-color: #3b82f6;
        }
    </style>
</head>
<body class="bg-slate-50">
    <!-- Sidebar -->
    <div class="flex">
        <div class="gradient-sidebar text-white w-64 min-h-screen shadow-xl">
            <div class="p-6 border-b border-white/10">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-building text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">ImmoMad</h1>
                        <span class="text-xs text-blue-300">Panel Admin</span>
                    </div>
                </div>
            </div>
            <nav class="mt-6 px-3">
                <p class="px-4 text-xs font-semibold text-blue-300 uppercase tracking-wider mb-3">Menu principal</p>
                <a href="dashboard.php" class="sidebar-link flex items-center py-3 px-4 rounded-lg mb-1 hover:text-white text-gray-300">
                    <i class="fas fa-th-large mr-3 text-gray-400"></i>
                    <span>Tableau de bord</span>
                </a>
                <a href="properties.php" class="sidebar-link active flex items-center py-3 px-4 rounded-lg mb-1">
                    <i class="fas fa-home mr-3 text-blue-400"></i>
                    <span>Propriétés</span>
                </a>
                <a href="users.php" class="sidebar-link flex items-center py-3 px-4 rounded-lg mb-1 hover:text-white text-gray-300">
                    <i class="fas fa-users mr-3 text-gray-400"></i>
                    <span>Utilisateurs</span>
                </a>
            </nav>
        </div>

        <!-- Main content -->
        <div class="flex-1">
            <!-- Header amélioré -->
            <header class="bg-white shadow-sm border-b border-gray-100">
                <div class="flex justify-between items-center px-8 py-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Gestion des Propriétés</h2>
                        <p class="text-sm text-gray-500">Ajoutez et gérez vos biens immobiliers</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-3 bg-gray-50 rounded-full py-2 px-4">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                            <span class="font-medium text-gray-700"><?php echo $_SESSION['full_name']; ?></span>
                        </div>
                        <a href="../includes/logout.php" class="flex items-center space-x-2 text-red-500 hover:text-red-600 hover:bg-red-50 px-4 py-2 rounded-lg transition-all">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Déconnexion</span>
                        </a>
                    </div>
                </div>
            </header>

            <!-- Messages d'alerte améliorés -->
            <?php if ($success): ?>
            <div class="alert-slide flex items-center bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 px-6 py-4 m-6 rounded-r-lg" role="alert">
                <i class="fas fa-check-circle text-emerald-500 mr-3 text-lg"></i>
                <span class="font-medium"><?php echo $success; ?></span>
                <button onclick="this.parentElement.remove()" class="ml-auto text-emerald-500 hover:text-emerald-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <?php endif; ?>

            <?php if ($error): ?>
            <div class="alert-slide flex items-center bg-red-50 border-l-4 border-red-500 text-red-700 px-6 py-4 m-6 rounded-r-lg" role="alert">
                <i class="fas fa-exclamation-circle text-red-500 mr-3 text-lg"></i>
                <span class="font-medium"><?php echo $error; ?></span>
                <button onclick="this.parentElement.remove()" class="ml-auto text-red-500 hover:text-red-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <?php endif; ?>

            <div class="p-8">
                <!-- Formulaire amélioré avec meilleur design -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 mb-8">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-<?php echo $edit_property ? 'amber' : 'blue'; ?>-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-<?php echo $edit_property ? 'edit' : 'plus'; ?> text-<?php echo $edit_property ? 'amber' : 'blue'; ?>-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">
                            <?php echo $edit_property ? 'Modifier la propriété' : 'Ajouter une propriété'; ?>
                        </h3>
                    </div>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <?php if ($edit_property): ?>
                            <input type="hidden" name="property_id" value="<?php echo $edit_property['id']; ?>">
                            <input type="hidden" name="edit_property" value="1">
                        <?php else: ?>
                            <input type="hidden" name="add_property" value="1">
                        <?php endif; ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Titre -->
                            <div class="md:col-span-2">
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-tag text-gray-400 mr-2"></i>
                                    Titre <span class="text-red-500 ml-1">*</span>
                                </label>
                                <input type="text" name="title" required 
                                       value="<?php echo $edit_property ? htmlspecialchars($edit_property['title']) : ''; ?>"
                                       class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                       placeholder="Ex: Belle villa à Ivandry">
                            </div>
                            
                            <!-- Description -->
                            <div class="md:col-span-2">
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-align-left text-gray-400 mr-2"></i>
                                    Description
                                </label>
                                <textarea name="description" rows="4" 
                                          class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none resize-none"
                                          placeholder="Décrivez la propriété..."><?php echo $edit_property ? htmlspecialchars($edit_property['description']) : ''; ?></textarea>
                            </div>
                            
                            <!-- Prix -->
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-money-bill-wave text-gray-400 mr-2"></i>
                                    Prix (Ar/mois) <span class="text-red-500 ml-1">*</span>
                                </label>
                                <input type="number" name="price" required min="0" step="1000"
                                       value="<?php echo $edit_property ? $edit_property['price'] : ''; ?>"
                                       class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                       placeholder="Ex: 1500000">
                            </div>
                            
                            <!-- Type -->
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-building text-gray-400 mr-2"></i>
                                    Type <span class="text-red-500 ml-1">*</span>
                                </label>
                                <select name="type" required class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                                    <option value="">Choisir un type</option>
                                    <option value="appartement" <?php echo ($edit_property && $edit_property['type'] == 'appartement') ? 'selected' : ''; ?>>Appartement</option>
                                    <option value="maison" <?php echo ($edit_property && $edit_property['type'] == 'maison') ? 'selected' : ''; ?>>Maison</option>
                                    <option value="villa" <?php echo ($edit_property && $edit_property['type'] == 'villa') ? 'selected' : ''; ?>>Villa</option>
                                    <option value="terrain" <?php echo ($edit_property && $edit_property['type'] == 'terrain') ? 'selected' : ''; ?>>Terrain</option>
                                    <option value="commercial" <?php echo ($edit_property && $edit_property['type'] == 'commercial') ? 'selected' : ''; ?>>Commercial</option>
                                </select>
                            </div>
                            
                            <!-- Ville -->
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-city text-gray-400 mr-2"></i>
                                    Ville <span class="text-red-500 ml-1">*</span>
                                </label>
                                <input type="text" name="city" required 
                                       value="<?php echo $edit_property ? htmlspecialchars($edit_property['city']) : ''; ?>"
                                       class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                       placeholder="Ex: Antananarivo">
                            </div>
                            
                            <!-- Quartier -->
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                                    Quartier <span class="text-red-500 ml-1">*</span>
                                </label>
                                <input type="text" name="location" required 
                                       value="<?php echo $edit_property ? htmlspecialchars($edit_property['location']) : ''; ?>"
                                       class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                       placeholder="Ex: Ivandry">
                            </div>
                            
                            <!-- Arrondissement -->
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-map text-gray-400 mr-2"></i>
                                    Arrondissement
                                </label>
                                <input type="text" name="district" 
                                       value="<?php echo $edit_property ? htmlspecialchars($edit_property['district']) : ''; ?>"
                                       class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                       placeholder="Ex: Analamanga">
                            </div>
                            
                            <!-- Surface -->
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-ruler-combined text-gray-400 mr-2"></i>
                                    Surface (m²)
                                </label>
                                <input type="number" step="0.01" name="surface_area" 
                                       value="<?php echo $edit_property ? $edit_property['surface_area'] : ''; ?>"
                                       class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                       placeholder="Ex: 120">
                            </div>
                            
                            <!-- Chambres -->
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-bed text-gray-400 mr-2"></i>
                                    Chambres
                                </label>
                                <input type="number" name="bedrooms" 
                                       value="<?php echo $edit_property ? $edit_property['bedrooms'] : ''; ?>"
                                       class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                       placeholder="Ex: 3">
                            </div>
                            
                            <!-- Salles de bain -->
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-bath text-gray-400 mr-2"></i>
                                    Salles de bain
                                </label>
                                <input type="number" name="bathrooms" 
                                       value="<?php echo $edit_property ? $edit_property['bathrooms'] : ''; ?>"
                                       class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                       placeholder="Ex: 2">
                            </div>
                            
                            <!-- Commodités avec design cartes -->
                            <div class="md:col-span-2">
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-concierge-bell text-gray-400 mr-2"></i>
                                    Commodités
                                </label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    <?php
                                    $all_amenities = [
                                        'wifi' => ['icon' => 'fa-wifi', 'label' => 'Wifi'],
                                        'parking' => ['icon' => 'fa-car', 'label' => 'Parking'],
                                        'piscine' => ['icon' => 'fa-swimming-pool', 'label' => 'Piscine'],
                                        'climatisation' => ['icon' => 'fa-snowflake', 'label' => 'Climatisation'],
                                        'chauffage' => ['icon' => 'fa-fire', 'label' => 'Chauffage'],
                                        'cuisine_equipee' => ['icon' => 'fa-utensils', 'label' => 'Cuisine équipée'],
                                        'jardin' => ['icon' => 'fa-tree', 'label' => 'Jardin'],
                                        'terrasse' => ['icon' => 'fa-umbrella-beach', 'label' => 'Terrasse']
                                    ];
                                    $current_amenities = $edit_property ? explode(',', $edit_property['amenities']) : [];
                                    ?>
                                    <?php foreach ($all_amenities as $key => $amenity): ?>
                                    <label class="checkbox-card flex items-center p-3 border border-gray-200 rounded-xl cursor-pointer">
                                        <input type="checkbox" name="amenities[]" value="<?php echo $key; ?>"
                                               <?php echo in_array($key, $current_amenities) ? 'checked' : ''; ?>
                                               class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500 mr-3">
                                        <i class="fas <?php echo $amenity['icon']; ?> text-gray-500 mr-2"></i>
                                        <span class="text-sm text-gray-700"><?php echo $amenity['label']; ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <!-- Statut -->
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-info-circle text-gray-400 mr-2"></i>
                                    Statut
                                </label>
                                <select name="status" class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                                    <option value="disponible" <?php echo ($edit_property && $edit_property['status'] == 'disponible') ? 'selected' : ''; ?>>Disponible</option>
                                    <option value="loué" <?php echo ($edit_property && $edit_property['status'] == 'loué') ? 'selected' : ''; ?>>Loué</option>
                                    <option value="en_attente" <?php echo ($edit_property && $edit_property['status'] == 'en_attente') ? 'selected' : ''; ?>>En attente</option>
                                </select>
                            </div>
                            
                            <!-- Upload images amélioré -->
                           <!-- Images - Section améliorée -->
<div class="md:col-span-2">
    <div class="border-2 border-dashed border-gray-300 rounded-2xl p-6 hover:border-blue-500 transition-colors">
        <label class="block text-gray-700 mb-4 text-lg font-semibold">
            <i class="fas fa-images mr-2 text-blue-500"></i>Galerie d'images
        </label>
        
        <!-- Zone de drop -->
        <div id="dropZone" class="mb-4 p-8 bg-gray-50 rounded-xl text-center cursor-pointer hover:bg-blue-50 transition-colors">
            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
            <p class="text-gray-600 mb-2">
                <span class="font-semibold text-blue-600">Glissez-déposez</span> vos images ici
            </p>
            <p class="text-gray-500 text-sm">ou cliquez pour sélectionner</p>
            <input type="file" name="images[]" multiple accept="image/*" 
                   class="hidden" id="fileInput" onchange="previewImages(this)">
            <p class="text-xs text-gray-400 mt-2">JPG, PNG, GIF jusqu'à 5MB par image</p>
        </div>
        
        <!-- Aperçu des images sélectionnées -->
        <div id="imagePreview" class="grid grid-cols-4 gap-3 mb-4"></div>
        
        <!-- Images actuelles (si édition) -->
        <?php if ($edit_property && !empty($edit_property['images'])): ?>
        <div class="mt-6 pt-6 border-t border-gray-200">
            <label class="block text-gray-700 mb-3 font-semibold">
                <i class="fas fa-photo-video mr-2 text-green-500"></i>Images actuelles
            </label>
            <div class="flex flex-wrap gap-3">
                <?php 
                $images = explode(',', $edit_property['images']);
                foreach ($images as $index => $image): 
                ?>
                <div class="relative group">
                    <img src="../<?php echo $image; ?>" 
                         alt="Image <?php echo $index + 1; ?>" 
                         class="w-24 h-24 object-cover rounded-lg border-2 border-gray-200 group-hover:border-blue-500 transition-all">
                    
                    <!-- Bouton supprimer -->
                    <div class="absolute top-1 right-1 hidden group-hover:block">
                        <button type="button" onclick="removeExistingImage(<?php echo $edit_property['id']; ?>, '<?php echo $image; ?>', this)"
                                class="bg-red-500 text-white p-1 rounded-full hover:bg-red-600 transition-colors"
                                title="Supprimer cette image">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                    </div>
                    
                    <!-- Checkbox pour garder l'image -->
                    <div class="absolute bottom-1 left-1">
                        <input type="checkbox" 
                               name="keep_images[]" 
                               value="<?php echo $image; ?>" 
                               checked 
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <p class="text-sm text-gray-500 mt-2">
                Décochez pour supprimer les images que vous ne voulez plus
            </p>
        </div>
        <?php endif; ?>
    </div>
</div>
                        </div>
                        
                        <div class="mt-8 flex items-center space-x-3">
                            <button type="submit" class="inline-flex items-center bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl font-medium hover:from-blue-600 hover:to-blue-700 transition-all shadow-lg shadow-blue-500/30">
                                <i class="fas fa-save mr-2"></i>
                                <?php echo $edit_property ? 'Modifier' : 'Ajouter'; ?> la propriété
                            </button>
                            
                            <?php if ($edit_property): ?>
                                <a href="properties.php" class="inline-flex items-center bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-medium hover:bg-gray-200 transition-all">
                                    <i class="fas fa-times mr-2"></i>
                                    Annuler
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Liste des propriétés améliorée -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-list text-gray-600"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">Liste des Propriétés</h3>
                                <p class="text-sm text-gray-500"><?php echo count($properties); ?> propriété(s) enregistrée(s)</p>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (empty($properties)): ?>
                        <div class="text-center py-12">
                            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-home text-4xl text-gray-400"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-600 mb-2">Aucune propriété trouvée</h4>
                            <p class="text-gray-500 mb-4">Commencez par ajouter votre première propriété !</p>
                            <a href="properties.php?action=add" class="inline-flex items-center bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl font-medium">
                                <i class="fas fa-plus mr-2"></i>Ajouter une propriété
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto rounded-xl border border-gray-100">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-100">
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Image</th>
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Titre</th>
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Type</th>
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Ville</th>
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Prix</th>
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Statut</th>
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php foreach ($properties as $property): ?>
                                    <tr class="table-row">
                                        <td class="py-4 px-4">
                                            <span class="text-sm font-medium text-gray-500">#<?php echo $property['id']; ?></span>
                                        </td>
                                        <td class="py-4 px-4">
                                            <?php if (!empty($property['images'])): 
                                                $images = explode(',', $property['images']);
                                            ?>
                                            <img src="../<?php echo $images[0]; ?>" 
                                                 alt="<?php echo $property['title']; ?>"
                                                 class="w-14 h-14 object-cover rounded-xl border-2 border-gray-100">
                                            <?php else: ?>
                                            <div class="w-14 h-14 bg-gray-100 rounded-xl flex items-center justify-center">
                                                <i class="fas fa-home text-gray-400"></i>
                                            </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="font-semibold text-gray-800"><?php echo htmlspecialchars($property['title']); ?></span>
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold bg-blue-50 text-blue-700">
                                                <i class="fas fa-building mr-1"></i>
                                                <?php echo ucfirst($property['type']); ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center text-sm text-gray-600">
                                                <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                                                <?php echo htmlspecialchars($property['city']); ?>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="font-bold text-gray-800"><?php echo number_format($property['price'], 0, ',', ' '); ?> <span class="text-xs font-normal text-gray-500">Ar</span></span>
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold 
                                                <?php 
                                                switch($property['status']) {
                                                    case 'disponible': echo 'bg-emerald-100 text-emerald-700'; break;
                                                    case 'loué': echo 'bg-red-100 text-red-700'; break;
                                                    case 'en_attente': echo 'bg-amber-100 text-amber-700'; break;
                                                    default: echo 'bg-gray-100 text-gray-700';
                                                }
                                                ?>">
                                                <i class="fas fa-<?php echo $property['status'] == 'disponible' ? 'check-circle' : ($property['status'] == 'loué' ? 'lock' : 'clock'); ?> mr-1"></i>
                                                <?php echo ucfirst(str_replace('_', ' ', $property['status'])); ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center text-sm text-gray-600">
                                                <i class="fas fa-calendar text-gray-400 mr-2"></i>
                                                <?php echo date('d/m/Y', strtotime($property['created_at'])); ?>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center space-x-2">
                                                <a href="properties.php?edit=<?php echo $property['id']; ?>" 
                                                   class="w-9 h-9 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-100 transition-all"
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="properties.php?delete=<?php echo $property['id']; ?>" 
                                                   class="w-9 h-9 bg-red-50 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-100 transition-all"
                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette propriété ?')"
                                                   title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

 <script>
        // Auto-dismiss alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);
        
// Gestion du drag & drop
const dropZone = document.getElementById('dropZone');
const fileInput = document.getElementById('fileInput');
const imagePreview = document.getElementById('imagePreview');

dropZone.addEventListener('click', () => fileInput.click());

dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.classList.add('bg-blue-50', 'border-blue-500');
});

dropZone.addEventListener('dragleave', () => {
    dropZone.classList.remove('bg-blue-50', 'border-blue-500');
});

dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.classList.remove('bg-blue-50', 'border-blue-500');
    fileInput.files = e.dataTransfer.files;
    previewImages(fileInput);
});

// Prévisualisation des images
function previewImages(input) {
    imagePreview.innerHTML = '';
    
    if (input.files) {
        Array.from(input.files).forEach((file, index) => {
            if (!file.type.match('image.*')) return;
            
            const reader = new FileReader();
            reader.onload = (e) => {
                const div = document.createElement('div');
                div.className = 'relative group';
                div.innerHTML = `
                    <img src="${e.target.result}" 
                         alt="Preview ${index + 1}" 
                         class="w-full h-24 object-cover rounded-lg border">
                    <button type="button" 
                            onclick="removeImage(${index})"
                            class="absolute top-1 right-1 bg-red-500 text-white p-1 rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                `;
                imagePreview.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }
}

// Supprimer une image de la prévisualisation
function removeImage(index) {
    const dt = new DataTransfer();
    const files = fileInput.files;
    
    for (let i = 0; i < files.length; i++) {
        if (i !== index) dt.items.add(files[i]);
    }
    
    fileInput.files = dt.files;
    previewImages(fileInput);
}

// Supprimer une image existante via AJAX
function removeExistingImage(propertyId, imagePath, button) {
    if (confirm('Supprimer cette image ?')) {
        fetch('../includes/remove_image.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                property_id: propertyId,
                image_path: imagePath
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                button.closest('.relative').remove();
                alert('Image supprimée avec succès');
            } else {
                alert('Erreur: ' + data.error);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur de connexion');
        });
    }
}

    </script>
</body>
</html>
