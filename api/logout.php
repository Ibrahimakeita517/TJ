<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/db_connect.php';
logActivity($conn, 'Déconnexion', "L'utilisateur s'est déconnecté");

// Nettoyage de la session
session_unset();
session_destroy();

// Déterminer si c'est une requête Fetch/AJAX
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
$acceptJson = isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;

if ($isAjax || $acceptJson) {
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
} else {
    // Si clic direct depuis l'admin (views/), on redirige vers le login admin ou l'accueil
    // On essaie de retourner à l'accueil par défaut
    header('Location: ../index.html');
}
exit;
?>
