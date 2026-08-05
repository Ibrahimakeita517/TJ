<?php
// Désactiver l'affichage direct des erreurs pour ne pas corrompre le JSON
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

try {
    require_once '../includes/db_connect.php';

    if (!isset($_POST['nom']) || !isset($_POST['telephone']) || !isset($_POST['password'])) {
        echo json_encode(['success' => false, 'message' => 'Veuillez remplir tous les champs.']);
        exit;
    }

    $nom = trim($_POST['nom']);
    $telephone = trim($_POST['telephone']);
    $password_raw = $_POST['password'];

    if (empty($nom) || empty($telephone) || empty($password_raw)) {
        echo json_encode(['success' => false, 'message' => 'Tous les champs sont obligatoires.']);
        exit;
    }

    // Vérifier si le téléphone existe déjà
    $stmt_check = $conn->prepare("SELECT id FROM users WHERE telephone = ?");
    $stmt_check->bind_param("s", $telephone);
    $stmt_check->execute();
    $check = $stmt_check->get_result();

    if ($check->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Ce numéro de téléphone est déjà utilisé.']);
        $stmt_check->close();
        exit;
    }
    $stmt_check->close();

    // Hachage du mot de passe
    $password_hashed = password_hash($password_raw, PASSWORD_DEFAULT);

    // Insertion
    $stmt = $conn->prepare("INSERT INTO users (nom, telephone, password, is_admin) VALUES (?, ?, ?, 0)");
    if (!$stmt) {
        throw new Exception("Erreur de préparation : " . $conn->error);
    }

    $stmt->bind_param("sss", $nom, $telephone, $password_hashed);

    if ($stmt->execute()) {
        $new_id = $stmt->insert_id;

        // Connexion automatique
        $_SESSION['user_id'] = $new_id;
        $_SESSION['user_name'] = $nom;
        $_SESSION['is_admin'] = false;

        logActivity($conn, 'Inscription', "Nouvel utilisateur: $nom");

        echo json_encode([
            'success' => true,
            'message' => 'Inscription réussie !',
            'user' => [
                'nom' => $nom,
                'isAdmin' => false
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement.']);
    }
    $stmt->close();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
}
$conn->close();
?>
