<?php
// Fichier: c:\laragon\www\SuguGo\controllers\update_product.php

header('Content-Type: application/json');
include '../includes/admin_api_auth.php';
include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

// --- Récupération des données ---
$id = $_POST['id'] ?? null;
$nom = $_POST['nom'] ?? '';
$prix = $_POST['prix'] ?? '';
$description = $_POST['description'] ?? null;
$marque = $_POST['marque'] ?? null;
$poids = $_POST['poids'] ?? null;
$unite_poids = $_POST['unite_poids'] ?? null;
$categorie = $_POST['categorie'] ?? '';
$promo = $_POST['promo'] ?? null;

// --- Validation ---
if (empty($id) || empty($nom) || empty($prix) || empty($categorie)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID, nom, prix et catégorie sont obligatoires.']);
    exit;
}

// Rendre null si les champs optionnels sont vides
$poids = ($poids === '') ? null : $poids;
$description = ($description === '') ? null : $description;
$marque = ($marque === '') ? null : $marque;
$unite_poids = ($unite_poids === '') ? null : $unite_poids;
$promo = ($promo === '') ? null : $promo;

// --- Logique de mise à jour ---
try {
    // 1. Récupérer les chemins des anciennes images
    $stmt_select = $conn->prepare("SELECT image, image2 FROM products WHERE id = ?");
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
    $old_product = $result->fetch_assoc();
    $stmt_select->close();

    if (!$old_product) {
        throw new Exception("Produit non trouvé.");
    }

    $image1_path = $old_product['image'];
    $image2_path = $old_product['image2'];

    // Fonction d'upload avec optimisation WebP
    function uploadImage($file, $target_dir, $old_path) {
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $info = getimagesize($file["tmp_name"]);
        if ($info === false) {
            return ['success' => false, 'message' => 'Le fichier n\'est pas une image valide.'];
        }

        $new_filename = uniqid('prod_', true) . '.webp';
        $target_file = $target_dir . $new_filename;

        $source = null;
        if ($info['mime'] === 'image/jpeg') $source = imagecreatefromjpeg($file["tmp_name"]);
        elseif ($info['mime'] === 'image/png') $source = imagecreatefrompng($file["tmp_name"]);
        elseif ($info['mime'] === 'image/webp') $source = imagecreatefromwebp($file["tmp_name"]);

        $success = false;
        if ($source && imagewebp($source, $target_file, 80)) {
            $success = true;
            imagedestroy($source);
        } else {
            // Fallback
            $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
            $new_filename = uniqid('prod_', true) . '.' . $ext;
            $target_file = $target_dir . $new_filename;
            $success = move_uploaded_file($file["tmp_name"], $target_file);
        }

        if ($success) {
            if ($old_path && file_exists('../' . $old_path)) {
                unlink('../' . $old_path);
            }
            return ['success' => true, 'path' => 'img/' . $new_filename];
        } else {
            return ['success' => false, 'message' => 'Erreur lors de l\'upload ou de la conversion.'];
        }
    }

    $target_dir = "../img/";

    // 2. Traiter la nouvelle image principale si elle a été fournie
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload1 = uploadImage($_FILES['image'], $target_dir, $image1_path);
        if (!$upload1['success']) throw new Exception($upload1['message']);
        $image1_path = $upload1['path'];
    }

    // 3. Traiter la nouvelle image de survol si elle a été fournie
    if (isset($_FILES['image2']) && $_FILES['image2']['error'] === UPLOAD_ERR_OK) {
        $upload2 = uploadImage($_FILES['image2'], $target_dir, $image2_path);
        if (!$upload2['success']) throw new Exception($upload2['message']);
        $image2_path = $upload2['path'];
    }

    // 4. Mettre à jour la base de données
    $stmt_update = $conn->prepare(
        "UPDATE products SET nom=?, prix=?, poids=?, unite_poids=?, categorie=?, description=?, marque=?, promo=?, image=?, image2=? WHERE id=?"
    );
    $stmt_update->bind_param("sddsssssssi", $nom, $prix, $poids, $unite_poids, $categorie, $description, $marque, $promo, $image1_path, $image2_path, $id);

    if ($stmt_update->execute()) {
        logActivity($conn, 'Mise à jour Produit', "Produit '$nom' (ID: $id) mis à jour");
        echo json_encode(['success' => true, 'message' => 'Produit mis à jour avec succès !']);
    } else {
        throw new Exception('Erreur lors de la mise à jour de la base de données: ' . $stmt_update->error);
    }

    $stmt_update->close();

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>
