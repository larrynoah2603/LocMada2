<?php
require_once 'config.php';
require_once 'auth.php';
check_admin();

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$property_id = intval($input['property_id']);
$image_path = $input['image_path'];

try {
    // Récupérer les images actuelles
    $stmt = $pdo->prepare("SELECT images FROM properties WHERE id = ?");
    $stmt->execute([$property_id]);
    $property = $stmt->fetch();
    
    if (!$property) {
        echo json_encode(['success' => false, 'error' => 'Propriété non trouvée']);
        exit();
    }
    
    // Supprimer l'image du tableau
    $images = $property['images'] ? explode(',', $property['images']) : [];
    $new_images = array_filter($images, function($img) use ($image_path) {
        return $img !== $image_path;
    });
    
    // Mettre à jour la base de données
    $stmt = $pdo->prepare("UPDATE properties SET images = ? WHERE id = ?");
    $stmt->execute([implode(',', $new_images), $property_id]);
    
    // Supprimer le fichier physique
    if (file_exists('../' . $image_path)) {
        unlink('../' . $image_path);
    }
    
    echo json_encode(['success' => true]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>