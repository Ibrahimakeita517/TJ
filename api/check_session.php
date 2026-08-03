<?php
// Désactiver l'affichage direct des erreurs pour ne pas corrompre le JSON
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
include '../includes/db_connect.php';

if (isset($_SESSION['user_id'])) {
    $isAdmin = !empty($_SESSION['is_admin']);
    echo json_encode([
        'isLoggedIn' => true, 
        'user' => [
            'nom' => $_SESSION['user_name'],
            'isAdmin' => $isAdmin
        ]
    ]);
} else {
    echo json_encode(['isLoggedIn' => false]);
}
?>
