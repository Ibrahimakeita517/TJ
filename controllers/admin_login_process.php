<?php
header('Content-Type: application/json');
include '../includes/db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);

$telephone = $data['telephone'] ?? '';
$password = $data['password'] ?? '';

if (empty($telephone) || empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Champs requis manquants.']);
    exit;
}

$stmt = $conn->prepare("SELECT id, nom, password, is_admin FROM users WHERE telephone = ?");
$stmt->bind_param("s", $telephone);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    // Vérification du mot de passe (en clair ou haché pour compatibilité)
    if ($password === $user['password'] || password_verify($password, $user['password'])) {
        // Vérifier si l'utilisateur est un admin
        if ($user['is_admin']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nom'];
            $_SESSION['is_admin'] = true;

            // Log de l'activité
            logActivity($conn, 'Connexion Admin', 'Connexion réussie à l\'interface d\'administration');

            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Accès refusé. Vous n\'êtes pas un administrateur.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Mot de passe incorrect.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Aucun compte trouvé avec ce numéro.']);
}

$stmt->close();
$conn->close();
?>
