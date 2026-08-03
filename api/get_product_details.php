<?php
// Fichier: c:\laragon\www\TJ Market\get_product_details.php

header('Content-Type: application/json');
include '../includes/db_connect.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de produit manquant.']);
    exit;
}

$id = intval($id);

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($product = $result->fetch_assoc()) {
    echo json_encode($product);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Produit non trouvé.']);
}

$stmt->close();
$conn->close();
?>
