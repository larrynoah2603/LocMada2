<?php
require_once 'config.php';
require_once 'functions.php';

header('Content-Type: application/json');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['success' => false, 'error' => 'ID invalide']);
    exit();
}

$property_id = intval($_GET['id']);

try {
    $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
    $stmt->execute([$property_id]);
    $property = $stmt->fetch();
    
    if (!$property) {
        echo json_encode(['success' => false, 'error' => 'Propriété non trouvée']);
        exit();
    }
    
    // Convertir les images en tableau
    $property['images'] = $property['images'] ? explode(',', $property['images']) : [];
    
    echo json_encode(['success' => true, 'property' => $property]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Erreur base de données']);
}
?>