<?php
header('Content-Type: application/json');
include '../includes/db_connect.php';
include '../includes/config.php';

// Inclure les classes de PHPMailer pour l'envoi d'email
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Vérifier si les fichiers PHPMailer existent avant de les charger (chemin corrigé)
$phpmailer_dispo = false;
if (file_exists('../PHPMailer/src/PHPMailer.php')) {
    require '../PHPMailer/src/Exception.php';
    require '../PHPMailer/src/PHPMailer.php';
    require '../PHPMailer/src/SMTP.php';
    $phpmailer_dispo = true;
}

// session_start() est déjà géré dans db_connect.php

// 1. Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$order_id = isset($data['id']) ? intval($data['id']) : 0;
$user_id = $_SESSION['user_id'];

// 2. Vérifier si la commande appartient à l'utilisateur ET si elle est encore en attente
$stmt = $conn->prepare("SELECT status FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if ($row['status'] !== 'completed' && $row['status'] !== 'cancelled') {
        // 3. Procéder à l'annulation (préciser que c'est le client)
        $stmt_update = $conn->prepare("UPDATE orders SET status = 'cancelled', cancelled_by = 'client' WHERE id = ?");
        $stmt_update->bind_param("i", $order_id);
        if ($stmt_update->execute()) {
            // --- ENVOI DE L'EMAIL DE NOTIFICATION À L'ADMIN ---
            if ($phpmailer_dispo) {
                try {
                    $mail = new PHPMailer(true);

                    // Paramètres du serveur (depuis config.php)
                    $mail->isSMTP();
                    $mail->Host       = SMTP_HOST;
                    $mail->SMTPAuth   = true;
                    $mail->Username   = SMTP_USERNAME;
                    $mail->Password   = SMTP_PASSWORD;
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = SMTP_PORT;
                    $mail->CharSet    = 'UTF-8';

                    // Destinataires
                    $mail->setFrom(SMTP_USERNAME, 'TJ Market Bot');
                    $mail->addAddress(ADMIN_EMAIL);

                    // Contenu
                    $mail->isHTML(true);
                    $mail->Subject = 'Annulation Commande TJ Market #' . $order_id;
                    $mail->Body    = "<h1>Commande Annulée (#{$order_id})</h1><p>Le client a annulé la commande #{$order_id}.</p><p>Veuillez vérifier votre tableau de bord.</p>";

                    $mail->send();
                } catch (Exception $e) {
                    // On ignore l'erreur d'envoi d'email pour ne pas bloquer l'annulation pour le client
                }
            }
            echo json_encode(['success' => true, 'message' => 'Commande annulée avec succès.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur technique lors de l\'annulation.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Impossible d\'annuler : la commande est déjà traitée ou annulée.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Commande introuvable ou accès refusé.']);
}
?>
