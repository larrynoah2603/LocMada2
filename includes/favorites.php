<?php
require_once 'config.php';
require_once 'auth.php';
check_auth();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $property_id = $input['property_id'];
    $user_id = $_SESSION['user_id'];
    
    try {
        // Vérifier si déjà en favori
        $stmt = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND property_id = ?");
        $stmt->execute([$user_id, $property_id]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Supprimer des favoris
            $stmt = $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND property_id = ?");
            $stmt->execute([$user_id, $property_id]);
            echo json_encode(['success' => true, 'action' => 'removed']);
        } else {
            // Ajouter aux favoris
            $stmt = $pdo->prepare("INSERT INTO favorites (user_id, property_id) VALUES (?, ?)");
            $stmt->execute([$user_id, $property_id]);
            echo json_encode(['success' => true, 'action' => 'added']);
        }
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
?>