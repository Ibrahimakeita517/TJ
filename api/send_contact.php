<?php
session_start();
include '../includes/db_connect.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter pour envoyer un message.', 'require_login' => true]);
    exit;
}

// Récupérer les données POST
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    // Si ce n'est pas du JSON, essayer le POST classique
    $data = $_POST;
}

$nom = isset($data['nom']) ? trim($data['nom']) : '';
$contact = isset($data['contact']) ? trim($data['contact']) : '';
$message = isset($data['message']) ? trim($data['message']) : '';

if (empty($nom) || empty($contact) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Veuillez remplir tous les champs.']);
    exit;
}

// Préparer la requête
$stmt = $conn->prepare("INSERT INTO contact_messages (nom, contact, message) VALUES (?, ?, ?)");
if ($stmt) {
    $stmt->bind_param("sss", $nom, $contact, $message);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Votre message a été envoyé avec succès !']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'envoi du message.']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données.']);
}
?>