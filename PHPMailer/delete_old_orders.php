<?php
header('Content-Type: application/json');
include 'db_connect.php';

// On simule l'authentification admin ici (à adapter selon ton système réel admin_api_auth.php)
// include 'admin_api_auth.php'; 
session_start();

// Vérification basique si l'utilisateur est connecté (à renforcer avec isAdmin si possible)
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Accès non autorisé.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

// Récupérer le nombre de jours (par défaut 90 jours si non spécifié)
$data = json_decode(file_get_contents('php://input'), true);
$days = isset($data['days']) ? intval($data['days']) : 90;

if ($days < 30) {
    // Sécurité : on empêche de supprimer des commandes trop récentes par erreur
    echo json_encode(['success' => false, 'message' => 'Par sécurité, impossible de supprimer les commandes de moins de 30 jours.']);
    exit;
}

try {
    // 1. On sélectionne les commandes vieilles ET terminées/annulées (pas les "pending")
    // La date de commande doit être inférieure à MAINTENANT - X jours
    $query = "DELETE FROM orders 
              WHERE date_commande < DATE_SUB(NOW(), INTERVAL ? DAY) 
              AND status IN ('completed', 'cancelled')";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $days);
    $stmt->execute();
    
    $deleted_count = $stmt->affected_rows;
    $stmt->close();

    // Note : Grâce aux clés étrangères (ON DELETE CASCADE) dans la base de données,
    // les lignes correspondantes dans 'order_items' devraient être supprimées automatiquement.
    // Sinon, il faudrait faire une requête DELETE sur order_items avant.

    echo json_encode(['success' => true, 'message' => "$deleted_count anciennes commandes ont été supprimées avec succès."]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur SQL : ' . $e->getMessage()]);
}

$conn->close();
?>