<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
check_admin();

// Messages
$success = '';
$error = '';

// Ajouter un utilisateur
if (isset($_POST['add_user'])) {
    $username = sanitize_input($_POST['username']);
    $email = sanitize_input($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = sanitize_input($_POST['full_name']);
    $phone = sanitize_input($_POST['phone']);
    $role = sanitize_input($_POST['role']);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name, phone, role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, $full_name, $phone, $role]);
        
        $success = "Utilisateur ajouté avec succès";
    } catch(PDOException $e) {
        $error = "Erreur lors de l'ajout: " . $e->getMessage();
    }
}

// Modifier un utilisateur
if (isset($_POST['edit_user'])) {
    $user_id = $_POST['user_id'];
    $username = sanitize_input($_POST['username']);
    $email = sanitize_input($_POST['email']);
    $full_name = sanitize_input($_POST['full_name']);
    $phone = sanitize_input($_POST['phone']);
    $role = sanitize_input($_POST['role']);
    
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, password = ?, full_name = ?, phone = ?, role = ? WHERE id = ?");
        $stmt->execute([$username, $email, $password, $full_name, $phone, $role, $user_id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, full_name = ?, phone = ?, role = ? WHERE id = ?");
        $stmt->execute([$username, $email, $full_name, $phone, $role, $user_id]);
    }
    
    $success = "Utilisateur modifié avec succès";
}

// Supprimer un utilisateur
if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    
    if ($user_id != 1) {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $success = "Utilisateur supprimé avec succès";
        } catch(PDOException $e) {
            $error = "Erreur lors de la suppression: " . $e->getMessage();
        }
    } else {
        $error = "Impossible de supprimer l'administrateur principal";
    }
}

// Récupérer tous les utilisateurs
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

// Récupérer un utilisateur pour modification
$edit_user = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_user = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs - ImmoMad Admin</title>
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
                <a href="properties.php" class="sidebar-link flex items-center py-3 px-4 rounded-lg mb-1 hover:text-white text-gray-300">
                    <i class="fas fa-home mr-3 text-gray-400"></i>
                    <span>Propriétés</span>
                </a>
                <a href="users.php" class="sidebar-link active flex items-center py-3 px-4 rounded-lg mb-1">
                    <i class="fas fa-users mr-3 text-blue-400"></i>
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
                        <h2 class="text-2xl font-bold text-gray-800">Gestion des Utilisateurs</h2>
                        <p class="text-sm text-gray-500">Gérez les comptes utilisateurs de la plateforme</p>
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
                        <div class="w-10 h-10 bg-<?php echo $edit_user ? 'amber' : 'blue'; ?>-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-<?php echo $edit_user ? 'user-edit' : 'user-plus'; ?> text-<?php echo $edit_user ? 'amber' : 'blue'; ?>-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">
                            <?php echo $edit_user ? 'Modifier l\'utilisateur' : 'Ajouter un utilisateur'; ?>
                        </h3>
                    </div>
                    
                    <form method="POST" action="">
                        <?php if ($edit_user): ?>
                            <input type="hidden" name="user_id" value="<?php echo $edit_user['id']; ?>">
                            <input type="hidden" name="edit_user" value="1">
                        <?php else: ?>
                            <input type="hidden" name="add_user" value="1">
                        <?php endif; ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-id-card text-gray-400 mr-2"></i>
                                    Nom complet <span class="text-red-500 ml-1">*</span>
                                </label>
                                <input type="text" name="full_name" required 
                                       value="<?php echo $edit_user ? $edit_user['full_name'] : ''; ?>"
                                       class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                       placeholder="Ex: Jean Dupont">
                            </div>
                            
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-user text-gray-400 mr-2"></i>
                                    Nom d'utilisateur <span class="text-red-500 ml-1">*</span>
                                </label>
                                <input type="text" name="username" required 
                                       value="<?php echo $edit_user ? $edit_user['username'] : ''; ?>"
                                       class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                       placeholder="Ex: jdupont">
                            </div>
                            
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-envelope text-gray-400 mr-2"></i>
                                    Email <span class="text-red-500 ml-1">*</span>
                                </label>
                                <input type="email" name="email" required 
                                       value="<?php echo $edit_user ? $edit_user['email'] : ''; ?>"
                                       class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                       placeholder="Ex: jean@email.com">
                            </div>
                            
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-phone text-gray-400 mr-2"></i>
                                    Téléphone
                                </label>
                                <input type="tel" name="phone" 
                                       value="<?php echo $edit_user ? $edit_user['phone'] : ''; ?>"
                                       class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                       placeholder="Ex: +261 34 00 000 00">
                            </div>
                            
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-lock text-gray-400 mr-2"></i>
                                    Mot de passe <?php echo $edit_user ? '' : '<span class="text-red-500 ml-1">*</span>'; ?>
                                </label>
                                <input type="password" name="password" 
                                       <?php echo $edit_user ? '' : 'required'; ?>
                                       class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                       placeholder="<?php echo $edit_user ? 'Laisser vide pour ne pas modifier' : '••••••••'; ?>">
                            </div>
                            
                            <div>
                                <label class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-user-tag text-gray-400 mr-2"></i>
                                    Rôle <span class="text-red-500 ml-1">*</span>
                                </label>
                                <select name="role" required class="form-input w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                                    <option value="client" <?php echo ($edit_user && $edit_user['role'] == 'client') ? 'selected' : ''; ?>>Client</option>
                                    <option value="admin" <?php echo ($edit_user && $edit_user['role'] == 'admin') ? 'selected' : ''; ?>>Administrateur</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mt-8 flex items-center space-x-3">
                            <button type="submit" class="inline-flex items-center bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl font-medium hover:from-blue-600 hover:to-blue-700 transition-all shadow-lg shadow-blue-500/30">
                                <i class="fas fa-save mr-2"></i>
                                <?php echo $edit_user ? 'Modifier' : 'Ajouter'; ?> l'utilisateur
                            </button>
                            
                            <?php if ($edit_user): ?>
                                <a href="users.php" class="inline-flex items-center bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-medium hover:bg-gray-200 transition-all">
                                    <i class="fas fa-times mr-2"></i>
                                    Annuler
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Liste des utilisateurs améliorée -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-users text-gray-600"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">Liste des Utilisateurs</h3>
                                <p class="text-sm text-gray-500"><?php echo count($users); ?> utilisateur(s) enregistré(s)</p>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (empty($users)): ?>
                        <div class="text-center text-gray-500 py-12">
                            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-users text-4xl text-gray-400"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-600 mb-2">Aucun utilisateur trouvé</h4>
                            <p class="text-gray-500">Commencez par ajouter un utilisateur</p>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto rounded-xl border border-gray-100">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-100">
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Utilisateur</th>
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Contact</th>
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Rôle</th>
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date d'inscription</th>
                                        <th class="py-4 px-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php foreach ($users as $user): ?>
                                    <tr class="table-row">
                                        <td class="py-4 px-4">
                                            <span class="text-sm font-medium text-gray-500">#<?php echo $user['id']; ?></span>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mr-3">
                                                    <span class="text-white font-semibold text-sm"><?php echo strtoupper(substr($user['full_name'], 0, 1)); ?></span>
                                                </div>
                                                <div>
                                                    <div class="font-semibold text-gray-800"><?php echo $user['full_name']; ?></div>
                                                    <div class="text-sm text-gray-500">@<?php echo $user['username']; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="text-sm">
                                                <div class="flex items-center text-gray-700">
                                                    <i class="fas fa-envelope text-gray-400 mr-2 text-xs"></i>
                                                    <?php echo $user['email']; ?>
                                                </div>
                                                <div class="flex items-center text-gray-500 mt-1">
                                                    <i class="fas fa-phone text-gray-400 mr-2 text-xs"></i>
                                                    <?php echo $user['phone'] ?: 'Non renseigné'; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold 
                                                <?php echo $user['role'] == 'admin' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700'; ?>">
                                                <i class="fas fa-<?php echo $user['role'] == 'admin' ? 'crown' : 'user'; ?> mr-1"></i>
                                                <?php echo $user['role'] == 'admin' ? 'Admin' : 'Client'; ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center text-sm text-gray-600">
                                                <i class="fas fa-calendar text-gray-400 mr-2"></i>
                                                <?php echo date('d/m/Y', strtotime($user['created_at'])); ?>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center space-x-2">
                                                <a href="users.php?edit=<?php echo $user['id']; ?>" 
                                                   class="w-9 h-9 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-100 transition-all"
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <?php if ($user['id'] != 1): ?>
                                                <a href="users.php?delete=<?php echo $user['id']; ?>" 
                                                   class="w-9 h-9 bg-red-50 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-100 transition-all"
                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')"
                                                   title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                                <?php endif; ?>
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
    </script>
</body>
</html>
