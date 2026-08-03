<?php
header('Content-Type: application/json');
include 'db_connect.php';

session_start();

// 1. Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$order_id = isset($data['id']) ? intval($data['id']) : 0;
$user_id = $_SESSION['user_id'];

// 2. Vérifier si la commande appartient à l'utilisateur ET si elle est encore en attente
$stmt = $conn->prepare("SELECT status FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if ($row['status'] === 'pending') {
        // 3. Procéder à l'annulation
        $stmt_update = $conn->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
        $stmt_update->bind_param("i", $order_id);
        if ($stmt_update->execute()) {
            echo json_encode(['success' => true, 'message' => 'Commande annulée avec succès.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur technique lors de l\'annulation.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Impossible d\'annuler : la commande est déjà traitée ou annulée.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Commande introuvable ou accès refusé.']);
}
?>