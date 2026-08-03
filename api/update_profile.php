<?php
// Désactiver l'affichage direct des erreurs pour ne pas corrompre le JSON
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
include '../includes/db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non connecté']);
    exit;
}

$user_id = $_SESSION['user_id'];
$nom = $conn->real_escape_string($data['nom']);
$current_password = $data['current_password'] ?? '';
$new_password = $data['new_password'] ?? '';

// Vérification de base
if (empty($nom)) {
    echo json_encode(['success' => false, 'message' => 'Le nom ne peut pas être vide.']);
    exit;
}

$update_pass = false;

// Si l'utilisateur veut changer de mot de passe
if (!empty($new_password)) {
    if (empty($current_password)) {
        echo json_encode(['success' => false, 'message' => 'Mot de passe actuel requis pour changer de mot de passe.']);
        exit;
    }
    
    // Vérifier le mot de passe actuel
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();
    
    if (!$user || !password_verify($current_password, $user['password'])) { // Vérification sécurisée
        echo json_encode(['success' => false, 'message' => 'Mot de passe actuel incorrect.']);
        exit;
    }
    
    $password_to_save = password_hash($new_password, PASSWORD_DEFAULT);
    $update_pass = true;
}

if ($update_pass) {
    $stmt = $conn->prepare("UPDATE users SET nom = ?, password = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nom, $password_to_save, $user_id);
} else {
    $stmt = $conn->prepare("UPDATE users SET nom = ? WHERE id = ?");
    $stmt->bind_param("si", $nom, $user_id);
}

if ($stmt->execute()) {
    $_SESSION['user_name'] = $nom; // Mettre à jour la session avec le nouveau nom
    echo json_encode(['success' => true, 'message' => 'Profil mis à jour avec succès.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour.']);
}
$stmt->close();
$conn->close();
?>
