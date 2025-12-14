<?php
require_once 'config.php';
require_once 'functions.php';

// Vérification de l'authentification
function check_auth() {
    if (!is_logged_in()) {
        redirect('../client/index.php');
    }
}

function check_admin() {
    if (!is_admin()) {
        redirect('../client/index.php');
    }
}

// Connexion utilisateur
if (isset($_POST['login'])) {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
        
        if ($user['role'] === 'admin') {
            redirect('../admin/dashboard.php');
        } else {
            redirect('../client/index.php');
        }
    } else {
        $error = "Identifiants incorrects";
    }
}

// Inscription utilisateur
if (isset($_POST['register'])) {
    $username = sanitize_input($_POST['username']);
    $email = sanitize_input($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = sanitize_input($_POST['full_name']);
    $phone = sanitize_input($_POST['phone']);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name, phone) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, $full_name, $phone]);
        
        $_SESSION['success'] = "Compte créé avec succès. Connectez-vous.";
        redirect('../client/index.php');
    } catch(PDOException $e) {
        $error = "Erreur lors de l'inscription: " . $e->getMessage();
    }
}
?>