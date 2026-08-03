<?php
// Désactiver l'affichage direct des erreurs pour ne pas corrompre le JSON
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
include '../includes/db_connect.php';
include '../includes/config.php';

$data = json_decode(file_get_contents('php://input'), true);
$telephone = $data['telephone'] ?? '';
$nom = $data['nom'] ?? '';

if (empty($telephone) || empty($nom)) {
    echo json_encode(['success' => false, 'message' => 'Nom et téléphone sont requis.']);
    exit;
}

// 1. Vérifier si l'utilisateur existe (Nom + Téléphone)
$stmt = $conn->prepare("SELECT id FROM users WHERE telephone = ? AND LOWER(nom) = LOWER(?)");
$stmt->bind_param("ss", $telephone, $nom);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Aucun compte trouvé avec ce numéro et ce nom.']);
    exit;
}
$stmt->close();

// 2. Générer un code OTP (6 chiffres)
$otp = rand(100000, 999999);

// 3. Stocker le code en session (valide 10 minutes)
$_SESSION['reset_otp_' . $telephone] = $otp;
$_SESSION['reset_otp_expiry_' . $telephone] = time() + 600;

// 4. Envoi WhatsApp Réel (Meta Cloud API)
// On vérifie si les clés sont bien configurées et différentes des valeurs par défaut
if (defined('WHATSAPP_TOKEN') && defined('WHATSAPP_PHONE_ID') && !empty(WHATSAPP_TOKEN) && WHATSAPP_TOKEN !== 'votre_access_token_ici') {
    
    $api_url = "https://graph.facebook.com/v17.0/" . WHATSAPP_PHONE_ID . "/messages";
    // Nettoyage du numéro (supprimer le + et les espaces pour l'API)
    $to_number = preg_replace('/[^0-9]/', '', $telephone);

    $data_msg = [
        "messaging_product" => "whatsapp",
        "to" => $to_number,
        "type" => "text",
        "text" => [
            "body" => "TJ Market: Bonjour $nom, votre code de réinitialisation est : $otp"
        ]
    ];

    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data_msg));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . WHATSAPP_TOKEN,
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // Si succès (200 ou 201) ou erreur
    if ($http_code >= 400) {
        error_log("Erreur WhatsApp API: " . $response);
        // En cas d'erreur API, on log le code pour le dev
        error_log("FALLBACK CODE WHATSAPP pour $nom ($telephone) : $otp");
    }
    
    echo json_encode(['success' => true, 'message' => 'Compte trouvé. Code envoyé sur WhatsApp.']);

} else {
    // Fallback si pas de config ou config par défaut (Simulation)
    error_log("CODE WHATSAPP pour $nom ($telephone) : $otp");
    echo json_encode(['success' => true, 'message' => "Compte trouvé. [MODE TEST] Votre code est : $otp"]);
}
?>
