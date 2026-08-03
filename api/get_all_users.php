<?php
header('Content-Type: application/json');
include '../includes/db_connect.php';

try {
    // La colonne s'appelle date_creation dans la table 'users'
    $result = $conn->query("SELECT id, nom, telephone, date_creation AS created_at FROM users ORDER BY id DESC");
    $users = [];
    if ($result) {
        while($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }
    echo json_encode($users);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>
