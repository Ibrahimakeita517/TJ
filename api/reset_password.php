<?php
// Désactiver l'affichage direct des erreurs pour ne pas corrompre le JSON
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
include '../includes/db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$telephone = $data['telephone'] ?? '';
$otp = $data['otp'] ?? '';
$new_password = $data['new_password'] ?? '';

if (empty($telephone) || empty($otp) || empty($new_password)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis.']);
    exit;
}

// 1. Vérifier le code OTP en session
$session_otp = $_SESSION['reset_otp_' . $telephone] ?? null;
$session_expiry = $_SESSION['reset_otp_expiry_' . $telephone] ?? 0;

if (!$session_otp || $session_otp != $otp) {
    echo json_encode(['success' => false, 'message' => 'Code incorrect.']);
    exit;
}

if (time() > $session_expiry) {
    echo json_encode(['success' => false, 'message' => 'Le code a expiré. Veuillez recommencer.']);
    exit;
}

// 2. Mettre à jour le mot de passe (en clair à la demande de l'utilisateur)
$hashed_password = $new_password;
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE telephone = ?");
$stmt->bind_param("ss", $hashed_password, $telephone);

if ($stmt->execute()) {
    logActivity($conn, 'Réinitialisation MDP', "Mot de passe réinitialisé pour le téléphone: $telephone");
    // Nettoyer la session OTP pour éviter la réutilisation
    unset($_SESSION['reset_otp_' . $telephone]);
    unset($_SESSION['reset_otp_expiry_' . $telephone]);
    echo json_encode(['success' => true, 'message' => 'Mot de passe réinitialisé avec succès. Connectez-vous.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour du mot de passe.']);
}
$stmt->close();
$conn->close();
?>
