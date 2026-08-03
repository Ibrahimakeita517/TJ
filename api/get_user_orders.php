<?php
// Désactiver l'affichage direct des erreurs pour ne pas corrompre le JSON
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
include '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401); // Unauthorized
    echo json_encode(['success' => false, 'message' => 'Utilisateur non connecté.']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // 1. Récupérer les commandes de l'utilisateur connecté
    $sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $commandes = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $order_id = $row['id'];
            
            // 2. Récupérer les articles pour chaque commande
            $sql_items = "SELECT * FROM order_items WHERE order_id = ?";
            $stmt_items = $conn->prepare($sql_items);
            
            if ($stmt_items) {
                $stmt_items->bind_param("i", $order_id);
                $stmt_items->execute();
                $result_items = $stmt_items->get_result();
                
                $items = [];
                while ($item = $result_items->fetch_assoc()) {
                    $items[] = $item;
                }
                $stmt_items->close();
                
                $row['items'] = $items;
            } else {
                $row['items'] = [];
            }

            $commandes[] = $row;
        }
        echo json_encode($commandes);
    }
    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>
