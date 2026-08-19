<?php
header('Content-Type: application/json');
include '../includes/db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id']) || !isset($data['status'])) {
    echo json_encode(['success' => false, 'message' => 'Données incomplètes.']);
    exit;
}

$id = intval($data['id']);
$status = $conn->real_escape_string($data['status']);

// Si c'est une annulation par l'admin, on le précise
$cancelled_by_sql = "";
if ($status === 'cancelled') {
    $cancelled_by_sql = ", cancelled_by = 'admin'";
}

$sql = "UPDATE orders SET status = '$status' $cancelled_by_sql WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    logActivity($conn, 'Mise à jour Commande', "Statut de la commande #$id changé en: $status");
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}
$conn->close();
?>
