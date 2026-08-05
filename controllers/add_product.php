<?php
include '../includes/admin_auth.php';
include '../includes/db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $prix = $_POST['prix'] ?? '';
    $categorie = $_POST['categorie_principale'] ?? '';
    $description = $_POST['description'] ?? null;
    $marque = $_POST['marque'] ?? null;
    $poids = $_POST['poids'] ?? null;
    $unite_poids = $_POST['unite_poids'] ?? null;
    $promo = $_POST['promo'] ?? null;

    if (empty($nom) || empty($prix) || empty($categorie)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nom, prix et catégorie sont requis.']);
        exit;
    }

    $poids = ($poids === '') ? null : $poids;
    $unite_poids = ($unite_poids === '') ? null : $unite_poids;
    $description = ($description === '') ? null : $description;
    $marque = ($marque === '') ? null : $marque;
    $promo = ($promo === '') ? null : $promo;

    $target_dir = "../img/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $new_filename = uniqid('prod_', true) . '.' . $ext;
        $target_file = $target_dir . $new_filename;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = "img/" . $new_filename;
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Erreur upload image principale.']);
            exit;
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'L\'image principale est obligatoire.']);
        exit;
    }

    $image2_path = '';
    if (isset($_FILES['image2']) && $_FILES['image2']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES["image2"]["name"], PATHINFO_EXTENSION));
        $new_filename = uniqid('prod_hover_', true) . '.' . $ext;
        $target_file = $target_dir . $new_filename;
        if (move_uploaded_file($_FILES["image2"]["tmp_name"], $target_file)) {
            $image2_path = "img/" . $new_filename;
        }
    }

    try {
        $stmt = $conn->prepare("INSERT INTO products (nom, prix, poids, unite_poids, categorie, description, marque, promo, image, image2) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sddsssssss", $nom, $prix, $poids, $unite_poids, $categorie, $description, $marque, $promo, $image_path, $image2_path);
        
        if ($stmt->execute()) {
            logActivity($conn, 'Ajout Produit', "Produit '$nom' ajouté (ID: " . $conn->insert_id . ")");
            echo json_encode(['success' => true, 'message' => 'Produit ajouté avec succès !']);
        } else {
            throw new Exception($stmt->error);
        }
        $stmt->close();
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Erreur base de données: ' . $e->getMessage()]);
    }
    
    $conn->close();
    exit;
}
?>
