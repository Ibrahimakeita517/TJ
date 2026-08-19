<?php
// Désactiver l'affichage direct des erreurs pour ne pas corrompre le JSON
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
include '../includes/db_connect.php';
include '../includes/config.php';

// Inclure les classes de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Vérifier si les fichiers PHPMailer existent avant de les charger
$phpmailer_dispo = false;
if (file_exists('../PHPMailer/src/PHPMailer.php')) {
    require '../PHPMailer/src/Exception.php';
    require '../PHPMailer/src/PHPMailer.php';
    require '../PHPMailer/src/SMTP.php';
    $phpmailer_dispo = true;
}

// Vérifier si l'utilisateur est connecté (Sécurité fondamentale)
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['message' => 'Veuillez vous connecter pour passer commande.']);
    exit;
}

// Récupérer les données JSON envoyées par le client
if (!isset($_POST['orderData'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Données de commande manquantes.']);
    exit;
}
$data = json_decode($_POST['orderData']);

// Validation simple des données reçues
if (!isset($data->customer) || !isset($data->items) || !isset($data->total)) {
    http_response_code(400); // Bad Request
    echo json_encode(['message' => 'Données de commande invalides.']);
    exit;
}

$customer = $data->customer;
$items = $data->items;
$total = floatval($data->total);
$audio_path_for_db = null;

// Gérer l'upload du fichier audio avec vérifications de sécurité
if (isset($_FILES['audio_address']) && $_FILES['audio_address']['error'] === UPLOAD_ERR_OK) {

    // 1. Vérifier la taille (Max 5Mo)
    if ($_FILES['audio_address']['size'] > 5 * 1024 * 1024) {
        http_response_code(400);
        echo json_encode(['message' => 'Le fichier audio est trop volumineux (max 5Mo).']);
        exit;
    }

    // 2. Vérifier l'extension (Seulement webm/ogg/mp3/m4a)
    $allowed_extensions = ['webm', 'ogg', 'mp3', 'm4a'];
    $file_info = pathinfo($_FILES['audio_address']['name']);
    $file_extension = isset($file_info['extension']) ? strtolower($file_info['extension']) : 'webm';

    // Sécurité supplémentaire : vérifier le type MIME
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $_FILES['audio_address']['tmp_name']);
    finfo_close($finfo);

    $allowed_mimes = ['audio/webm', 'audio/ogg', 'audio/mpeg', 'audio/mp4', 'video/webm', 'application/octet-stream'];
    if (!in_array($mime_type, $allowed_mimes)) {
        http_response_code(400);
        echo json_encode(['message' => 'Format audio non supporté (MIME: '.$mime_type.').']);
        exit;
    }

    // fallback si l'extension est manquante ou non autorisée mais que le MIME est ok
    if (!in_array($file_extension, $allowed_extensions)) {
        $file_extension = 'webm';
    }

    $audio_dir = '../uploads/audio/';
    if (!is_dir($audio_dir)) {
        mkdir($audio_dir, 0755, true);
    }

    // Nom de fichier sécurisé
    $audio_filename = 'order_' . bin2hex(random_bytes(8)) . '_' . time() . '.' . $file_extension;
    $audio_target_path = $audio_dir . $audio_filename;

    if (move_uploaded_file($_FILES['audio_address']['tmp_name'], $audio_target_path)) {
        $audio_path_for_db = 'uploads/audio/' . $audio_filename;
    }
}

// Démarrer une transaction pour assurer l'intégrité des données
$conn->begin_transaction();

try {
    // Récupérer l'ID de l'utilisateur depuis la session, si connecté
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    // 1. Insérer dans la table `orders`
    // On ajoute le user_id à la commande
    $stmt = $conn->prepare("INSERT INTO orders (user_id, quartier, rue, porte, adresse_vocale, telephone, methode_paiement, total, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("issssssd", $user_id, $customer->quartier, $customer->rue, $customer->porte, $audio_path_for_db, $customer->telephone, $customer->paiement, $total);
    $stmt->execute();
    $order_id = $conn->insert_id; // Récupérer l'ID de la commande qui vient d'être créée
    $stmt->close();

    logActivity($conn, 'Nouvelle Commande', "Commande #$order_id passée pour un montant de $total FCFA");

    // 2. Insérer chaque article dans la table `order_items`
    $stmt_items = $conn->prepare("INSERT INTO order_items (order_id, product_nom, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");
    foreach ($items as $item) {
        $stmt_items->bind_param("isid", $order_id, $item->nom, $item->quantite, $item->prix);
        $stmt_items->execute();
    }
    $stmt_items->close();

    // Si tout s'est bien passé, on valide la transaction
    $conn->commit();

    // --- ENVOI DE L'EMAIL DE NOTIFICATION À L'ADMIN ---
    if ($phpmailer_dispo) {
    try {
        $mail = new PHPMailer(true);

        //Paramètres du serveur
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        //Destinataires
        $mail->setFrom(SMTP_USERNAME, 'TJ Market Bot');
        $mail->addAddress(ADMIN_EMAIL); // L'email de l'admin défini dans config.php

        //Contenu
        $mail->isHTML(true);
        $mail->Subject = 'Nouvelle Commande TJ Market #' . $order_id;
        
        // Construction du corps de l'email
        $body = "<h1>Nouvelle Commande Reçue (#{$order_id})</h1>";
        $body .= "<p>Une nouvelle commande d'un montant de <strong>{$total} FCFA</strong> a été passée.</p>";
        $body .= "<h2>Détails Client</h2>";
        
        // Affichage conditionnel de l'adresse
        if (!empty($audio_path_for_db)) {
            // Créer une URL complète pour le fichier audio
            $audio_url = rtrim(SITE_URL, '/') . '/' . $audio_path_for_db;
            $body .= "<ul><li><strong>Adresse (Audio) :</strong> <a href='{$audio_url}'>Écouter l'enregistrement</a></li>";
        } elseif (!empty($customer->quartier)) {
            $body .= "<ul><li><strong>Adresse (Formulaire) :</strong> " . htmlspecialchars($customer->quartier) . ", " . htmlspecialchars($customer->rue) . ", Porte " . htmlspecialchars($customer->porte) . "</li>";
        } else {
            $body .= "<ul><li><strong>Adresse :</strong> Non spécifiée.</li>";
        }
        $body .= "<li><strong>Téléphone:</strong> " . htmlspecialchars($customer->telephone) . "</li></ul>";
        $body .= "<h2>Articles Commandés</h2><table border='1' cellpadding='5' style='border-collapse: collapse; width: 100%;'><tr><th>Produit</th><th>Qté</th><th>Total</th></tr>";
        foreach ($items as $item) {
            $body .= "<tr><td>" . htmlspecialchars($item->nom) . "</td><td>" . $item->quantite . "</td><td>" . ($item->prix * $item->quantite) . " FCFA</td></tr>";
        }
        $body .= "</table>";
        $body .= "<p style='margin-top: 20px; text-align: center;'><a href='" . SITE_URL . "/manage_orders.php' style='padding: 10px 20px; background-color: #febd69; color: #111; text-decoration: none; border-radius: 5px;'>Voir la commande dans l'admin</a></p>";
        $mail->Body = $body;
        $mail->send();

    } catch (Exception $e) {
        // L'email n'a pas pu être envoyé, mais la commande est bien créée.
        // On peut enregistrer cette erreur quelque part si besoin, mais on ne bloque pas le client.
        // error_log("Erreur PHPMailer: {$mail->ErrorInfo}");
    }
    }

    echo json_encode(['message' => 'Commande créée avec succès', 'order_id' => $order_id]);

} catch (mysqli_sql_exception $exception) {
    // En cas d'erreur, on annule tout
    $conn->rollback();
    http_response_code(500); // Internal Server Error
    echo json_encode([
        'message' => 'Erreur lors de la création de la commande.',
        'error_detail' => $exception->getMessage()
    ]);
}

$conn->close();
?>
