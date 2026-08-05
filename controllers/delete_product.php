<?php
header('Content-Type: application/json');
include '../includes/db_connect.php';

// Uniquement les requêtes POST sont autorisées
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? null;

if (!$id) {
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'ID du produit manquant.']);
    exit;
}

$id = intval($id);

try {
    // 1. Récupérer les chemins des images avant de supprimer l'enregistrement
    $stmt_select = $conn->prepare("SELECT image, image2 FROM products WHERE id = ?");
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
    $product = $result->fetch_assoc();
    $stmt_select->close();

    if ($product) {
        // 2. Supprimer le produit de la base de données
        $stmt_delete = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt_delete->bind_param("i", $id);
        
        if ($stmt_delete->execute()) {
            logActivity($conn, 'Suppression Produit', "Produit ID: $id supprimé");
            // 3. Si la suppression réussit, supprimer les fichiers image du serveur
            if ($product['image'] && file_exists($product['image'])) {
                unlink($product['image']);
            }
            if ($product['image2'] && file_exists($product['image2'])) {
                unlink($product['image2']);
            }
            echo json_encode(['success' => true, 'message' => 'Produit supprimé avec succès.']);
        } else {
            throw new Exception('Erreur lors de la suppression dans la base de données.');
        }
        $stmt_delete->close();
    } else {
        throw new Exception('Produit non trouvé.');
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>
