<?php
// Désactiver l'affichage direct des erreurs pour ne pas corrompre le JSON
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

try {
    require_once '../includes/db_connect.php';

    if (!isset($_POST['telephone']) || !isset($_POST['password'])) {
        echo json_encode(['success' => false, 'message' => 'Téléphone et mot de passe requis.']);
        exit;
    }

    $telephone = $_POST['telephone'];
    $password = $_POST['password'];

    // Utilisation d'une requête préparée
    $stmt = $conn->prepare("SELECT * FROM users WHERE telephone = ?");
    if (!$stmt) {
        throw new Exception("Erreur de préparation : " . $conn->error);
    }

    $stmt->bind_param("s", $telephone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Vérifie si le mot de passe correspond
        if ($password === $user['password'] || password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nom'];
            $_SESSION['is_admin'] = (!empty($user['is_admin']) && $user['is_admin'] == 1);

            logActivity($conn, 'Connexion Client', "Utilisateur connecté: " . $user['nom']);

            echo json_encode([
                'success' => true,
                'message' => 'Connexion réussie',
                'user' => [
                    'nom' => $user['nom'],
                    'isAdmin' => $_SESSION['is_admin']
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Mot de passe incorrect.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucun compte trouvé avec ce numéro.']);
    }
    $stmt->close();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
}
$conn->close();
?>
