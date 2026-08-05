<?php
header('Content-Type: application/json');
require_once '../includes/db_connect.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Méthode non autorisée.");
    }

    $type = $_POST['partner_type'] ?? '';
    $nom = $_POST['nom'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    if (empty($type) || empty($nom) || empty($telephone) || empty($email)) {
        throw new Exception("Veuillez remplir tous les champs obligatoires.");
    }

    $stmt = $conn->prepare("INSERT INTO partners (type, nom, telephone, email, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $type, $nom, $telephone, $email, $message);

    if ($stmt->execute()) {
        logActivity($conn, 'Demande Partenariat', "Nouveau partenaire ($type): $nom");
        echo json_encode(['success' => true, 'message' => 'Votre demande a été envoyée avec succès ! Notre équipe vous contactera très bientôt.']);
    } else {
        throw new Exception("Erreur lors de l'enregistrement : " . $conn->error);
    }

    $stmt->close();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
$conn->close();
?>