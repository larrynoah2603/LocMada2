<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$success = '';
$error = '';

if (isset($_POST['send_message'])) {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $subject = sanitize_input($_POST['subject']);
    $message = sanitize_input($_POST['message']);
    
    // Ici vous intégrerez un système d'envoi d'email
    // Pour l'instant, simulation
    $success = "Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - ImmoMad</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome 6.5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/licence/assets/css/custom.css">
    <style>
        /* Styles améliorés */
        .hero-gradient {
            background: linear-gradient(135deg, #1e40af 0%, #7c3aed 50%, #db2777 100%);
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
        .input-group {
            position: relative;
        }
        .input-icon {
            transition: all 0.3s ease;
        }
        .input-group:focus-within .input-icon {
            color: #2563eb;
            transform: scale(1.1);
        }
        .contact-card {
            transition: all 0.3s ease;
        }
        .contact-card:hover {
            transform: translateY(-5px);
        }
        .form-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        }
        .alert-success {
            animation: slideIn 0.5s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .map-placeholder {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
        }
    </style>
</head>
<body class="bg-gray-50">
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
                    <a href="properties.php" class="nav-link text-gray-600 hover:text-blue-600 flex items-center gap-2">
                        <i class="fas fa-building text-sm"></i> Propriétés
                    </a>
                    <a href="contact.php" class="nav-link active text-blue-600 font-semibold flex items-center gap-2">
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
    <section class="hero-gradient text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        </div>
        
        <div class="container mx-auto px-6 text-center relative z-10">
            <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full text-sm mb-4">
                <i class="fas fa-headset"></i> Support disponible 24/7
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Contactez-<span class="text-yellow-300">nous</span></h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto">Nous sommes là pour vous aider dans votre recherche immobilière. N'hésitez pas à nous contacter.</p>
        </div>
    </section>

    <!-- Contact Section amélioré -->
    <section class="py-16 -mt-8 relative z-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Formulaire de contact -->
                <div class="form-card rounded-2xl shadow-xl p-8 border border-gray-100">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-paper-plane text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Envoyez-nous un message</h2>
                            <p class="text-gray-500 text-sm">Nous vous répondrons dans les plus brefs délais</p>
                        </div>
                    </div>
                    
                    <?php if ($success): ?>
                    <div class="alert-success bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-green-800 px-6 py-4 rounded-xl mb-6 flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-white"></i>
                        </div>
                        <div>
                            <p class="font-medium">Message envoyé !</p>
                            <p class="text-sm text-green-600"><?php echo $success; ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                    <div class="bg-gradient-to-r from-red-50 to-pink-50 border border-red-200 text-red-800 px-6 py-4 rounded-xl mb-6 flex items-center gap-3">
                        <div class="w-10 h-10 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-times text-white"></i>
                        </div>
                        <p><?php echo $error; ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="input-group">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-user mr-1 text-blue-600"></i> Nom complet *
                                </label>
                                <div class="relative">
                                    <i class="fas fa-user input-icon absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                    <input type="text" name="name" required 
                                           placeholder="Votre nom complet"
                                           class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                </div>
                            </div>
                            
                            <div class="input-group">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-envelope mr-1 text-purple-600"></i> Email *
                                </label>
                                <div class="relative">
                                    <i class="fas fa-at input-icon absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                    <input type="email" name="email" required 
                                           placeholder="votre@email.com"
                                           class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                </div>
                            </div>
                            
                            <div class="md:col-span-2 input-group">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-tag mr-1 text-pink-600"></i> Sujet *
                                </label>
                                <div class="relative">
                                    <i class="fas fa-bookmark input-icon absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                    <input type="text" name="subject" required 
                                           placeholder="Objet de votre message"
                                           class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                </div>
                            </div>
                            
                            <div class="md:col-span-2 input-group">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-comment-alt mr-1 text-green-600"></i> Message *
                                </label>
                                <div class="relative">
                                    <textarea name="message" rows="5" required 
                                              placeholder="Décrivez votre demande en détail..."
                                              class="w-full p-4 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" name="send_message" 
                                class="w-full btn-shine bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 rounded-xl hover:shadow-lg transition-all font-medium mt-6 flex items-center justify-center gap-2">
                            <i class="fas fa-paper-plane"></i> Envoyer le message
                        </button>
                    </form>
                </div>
                
                <!-- Informations de contact -->
                <div class="space-y-6">
                    <div class="form-card rounded-2xl shadow-xl p-8 border border-gray-100">
                        <div class="flex items-center gap-3 mb-8">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-address-book text-white text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">Nos coordonnées</h2>
                                <p class="text-gray-500 text-sm">Plusieurs moyens de nous joindre</p>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="contact-card flex items-start gap-4 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-1">Adresse</h3>
                                    <p class="text-gray-600">Ivandry, Antananarivo 101<br>Madagascar</p>
                                </div>
                            </div>
                            
                            <div class="contact-card flex items-start gap-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100">
                                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-phone-alt text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-1">Téléphone</h3>
                                    <p class="text-gray-600">+261 34 02 030 010<br>+261 20 22 000 00</p>
                                </div>
                            </div>
                            
                            <div class="contact-card flex items-start gap-4 p-4 bg-gradient-to-r from-purple-50 to-violet-50 rounded-xl border border-purple-100">
                                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-envelope text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-1">Email</h3>
                                    <p class="text-gray-600">contact@immomad.mg<br>info@immomad.mg</p>
                                </div>
                            </div>
                            
                            <div class="contact-card flex items-start gap-4 p-4 bg-gradient-to-r from-orange-50 to-amber-50 rounded-xl border border-orange-100">
                                <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-clock text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-1">Horaires d'ouverture</h3>
                                    <p class="text-gray-600">Lun - Ven: 8h00 - 18h00<br>Sam: 9h00 - 13h00</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Carte placeholder -->
                    <div class="map-placeholder rounded-2xl h-56 flex items-center justify-center shadow-lg overflow-hidden relative">
                        <div class="absolute inset-0 flex items-center justify-center flex-col gap-3">
                            <div class="w-16 h-16 bg-white/80 backdrop-blur-sm rounded-full flex items-center justify-center shadow-lg">
                                <i class="fas fa-map-marked-alt text-3xl text-blue-600"></i>
                            </div>
                            <span class="text-gray-600 font-medium bg-white/80 backdrop-blur-sm px-4 py-2 rounded-full">
                                <i class="fas fa-location-dot mr-2"></i>Carte localisation
                            </span>
                        </div>
                    </div>
                    
                    <!-- Réseaux sociaux -->
                    <div class="form-card rounded-2xl shadow-xl p-6 border border-gray-100">
                        <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-share-alt text-pink-600"></i> Suivez-nous
                        </h3>
                        <div class="flex gap-3">
                            <a href="#" class="flex-1 flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3 rounded-xl hover:shadow-lg transition-all">
                                <i class="fab fa-facebook-f"></i> Facebook
                            </a>
                            <a href="#" class="flex-1 flex items-center justify-center gap-2 bg-gradient-to-r from-pink-500 to-rose-600 text-white py-3 rounded-xl hover:shadow-lg transition-all">
                                <i class="fab fa-instagram"></i> Instagram
                            </a>
                            <a href="#" class="flex-1 flex items-center justify-center gap-2 bg-gradient-to-r from-sky-400 to-sky-500 text-white py-3 rounded-xl hover:shadow-lg transition-all">
                                <i class="fab fa-twitter"></i> Twitter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <span class="inline-block bg-blue-100 text-blue-600 px-4 py-2 rounded-full text-sm font-medium mb-4">
                    <i class="fas fa-question-circle mr-2"></i>FAQ
                </span>
                <h2 class="text-3xl font-bold text-gray-800">Questions fréquentes</h2>
            </div>
            
            <div class="max-w-3xl mx-auto space-y-4">
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-100">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2 mb-2">
                        <i class="fas fa-chevron-right text-blue-600"></i> Comment puis-je réserver une propriété ?
                    </h3>
                    <p class="text-gray-600 pl-6">Vous pouvez réserver en ligne via notre plateforme ou nous contacter directement par téléphone pour organiser une visite.</p>
                </div>
                
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-100">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2 mb-2">
                        <i class="fas fa-chevron-right text-purple-600"></i> Quels documents sont nécessaires pour louer ?
                    </h3>
                    <p class="text-gray-600 pl-6">Généralement, une pièce d'identité, une preuve de revenus et des références sont demandées.</p>
                </div>
                
                <div class="bg-gray-50 rounded-xl p-6 border border-gray-100">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2 mb-2">
                        <i class="fas fa-chevron-right text-pink-600"></i> Puis-je visiter les propriétés avant de réserver ?
                    </h3>
                    <p class="text-gray-600 pl-6">Oui, absolument ! Nous organisons des visites sur rendez-vous selon vos disponibilités.</p>
                </div>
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
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-pink-600 transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-sky-500 transition-colors">
                            <i class="fab fa-twitter"></i>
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
                        <li class="flex items-center gap-3"><i class="fas fa-phone text-blue-500"></i> +261 33 02 003 10</li>
                        <li class="flex items-center gap-3"><i class="fas fa-envelope text-purple-500"></i> contact@immomad.mg</li>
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

    <!-- Inclure les modals -->
    <?php include '../includes/modals.php'; ?>
</body>
</html>
