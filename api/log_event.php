<?php
header('Content-Type: application/json');
require_once '../includes/db_connect.php';

// Récupérer les données
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['action'])) {
    echo json_encode(['success' => false, 'message' => 'Action manquante']);
    exit;
}

$action = $data['action'];
$details = $data['details'] ?? '';
$duration = isset($data['duration']) ? intval($data['duration']) : 0;

logActivity($conn, $action, $details, $duration);

echo json_encode(['success' => true]);
?>
