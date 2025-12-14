<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
check_admin();

// Statistiques
$total_properties = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$available_properties = $pdo->query("SELECT COUNT(*) FROM properties WHERE status = 'disponible'")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'client'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Admin - ImmoMad</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/licence/assets/css/custom.css">
    <style>
        /* Ajout animations et styles personnalisés */
        .sidebar-link {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: linear-gradient(90deg, rgba(255,255,255,0.1) 0%, transparent 100%);
            border-left-color: #60a5fa;
        }
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .action-btn {
            transition: all 0.3s ease;
        }
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .gradient-sidebar {
            background: linear-gradient(180deg, #1e3a5f 0%, #0f2744 100%);
        }
    </style>
</head>
<body class="bg-slate-50">
    <!-- Sidebar -->
    <div class="flex">
        <!-- Sidebar avec gradient et meilleur design -->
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
                <a href="dashboard.php" class="sidebar-link active flex items-center py-3 px-4 rounded-lg mb-1">
                    <i class="fas fa-th-large mr-3 text-blue-400"></i>
                    <span>Tableau de bord</span>
                </a>
                <a href="properties.php" class="sidebar-link flex items-center py-3 px-4 rounded-lg mb-1 hover:text-white text-gray-300">
                    <i class="fas fa-home mr-3 text-gray-400"></i>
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
            <!-- Header amélioré avec avatar -->
            <header class="bg-white shadow-sm border-b border-gray-100">
                <div class="flex justify-between items-center px-8 py-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Tableau de bord</h2>
                        <p class="text-sm text-gray-500">Bienvenue sur votre espace d'administration</p>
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

            <!-- Statistiques -->
            <div class="p-8">
                <!-- Cartes statistiques avec gradients et animations -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="stat-card bg-white p-6 rounded-2xl shadow-sm border border-gray-100 overflow-hidden relative">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-500/10 to-transparent rounded-full -mr-10 -mt-10"></div>
                        <div class="flex items-center relative">
                            <div class="p-4 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg shadow-blue-500/30">
                                <i class="fas fa-home text-white text-2xl"></i>
                            </div>
                            <div class="ml-5">
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Total Propriétés</h3>
                                <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $total_properties; ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-white p-6 rounded-2xl shadow-sm border border-gray-100 overflow-hidden relative">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-emerald-500/10 to-transparent rounded-full -mr-10 -mt-10"></div>
                        <div class="flex items-center relative">
                            <div class="p-4 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-lg shadow-emerald-500/30">
                                <i class="fas fa-check-circle text-white text-2xl"></i>
                            </div>
                            <div class="ml-5">
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Disponibles</h3>
                                <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $available_properties; ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-white p-6 rounded-2xl shadow-sm border border-gray-100 overflow-hidden relative">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-amber-500/10 to-transparent rounded-full -mr-10 -mt-10"></div>
                        <div class="flex items-center relative">
                            <div class="p-4 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl shadow-lg shadow-amber-500/30">
                                <i class="fas fa-users text-white text-2xl"></i>
                            </div>
                            <div class="ml-5">
                                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wide">Utilisateurs</h3>
                                <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $total_users; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section actions rapides améliorée -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-bolt text-gray-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">Actions rapides</h3>
                    </div>
                    <div class="flex flex-wrap gap-4">
                        <a href="properties.php?action=add" class="action-btn inline-flex items-center bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl font-medium">
                            <i class="fas fa-plus-circle mr-2"></i>
                            Ajouter une propriété
                        </a>
                        <a href="users.php" class="action-btn inline-flex items-center bg-gradient-to-r from-emerald-500 to-emerald-600 text-white px-6 py-3 rounded-xl font-medium">
                            <i class="fas fa-user-cog mr-2"></i>
                            Gérer les utilisateurs
                        </a>
                        <a href="properties.php" class="action-btn inline-flex items-center bg-white border-2 border-gray-200 text-gray-700 px-6 py-3 rounded-xl font-medium hover:border-gray-300">
                            <i class="fas fa-list mr-2"></i>
                            Voir toutes les propriétés
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
