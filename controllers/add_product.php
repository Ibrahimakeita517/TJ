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
        $info = getimagesize($_FILES['image']['tmp_name']);
        if ($info) {
            $new_filename = uniqid('prod_', true) . '.webp';
            $target_file = $target_dir . $new_filename;

            $source = null;
            if ($info['mime'] === 'image/jpeg') $source = imagecreatefromjpeg($_FILES['image']['tmp_name']);
            elseif ($info['mime'] === 'image/png') $source = imagecreatefrompng($_FILES['image']['tmp_name']);
            elseif ($info['mime'] === 'image/webp') $source = imagecreatefromwebp($_FILES['image']['tmp_name']);

            if ($source && imagewebp($source, $target_file, 80)) {
                $image_path = "img/" . $new_filename;
                imagedestroy($source);
            } else {
                // Fallback si la conversion échoue
                $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
                $new_filename = uniqid('prod_', true) . '.' . $ext;
                $target_file = $target_dir . $new_filename;
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image_path = "img/" . $new_filename;
                }
            }
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'L\'image principale n\'est pas valide.']);
            exit;
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'L\'image principale est obligatoire.']);
        exit;
    }

    $image2_path = '';
    if (isset($_FILES['image2']) && $_FILES['image2']['error'] === UPLOAD_ERR_OK) {
        $info2 = getimagesize($_FILES['image2']['tmp_name']);
        if ($info2) {
            $new_filename2 = uniqid('prod_hover_', true) . '.webp';
            $target_file2 = $target_dir . $new_filename2;

            $source2 = null;
            if ($info2['mime'] === 'image/jpeg') $source2 = imagecreatefromjpeg($_FILES['image2']['tmp_name']);
            elseif ($info2['mime'] === 'image/png') $source2 = imagecreatefrompng($_FILES['image2']['tmp_name']);
            elseif ($info2['mime'] === 'image/webp') $source2 = imagecreatefromwebp($_FILES['image2']['tmp_name']);

            if ($source2 && imagewebp($source2, $target_file2, 80)) {
                $image2_path = "img/" . $new_filename2;
                imagedestroy($source2);
            } else {
                $ext2 = strtolower(pathinfo($_FILES["image2"]["name"], PATHINFO_EXTENSION));
                $new_filename2 = uniqid('prod_hover_', true) . '.' . $ext2;
                $target_file2 = $target_dir . $new_filename2;
                if (move_uploaded_file($_FILES["image2"]["tmp_name"], $target_file2)) {
                    $image2_path = "img/" . $new_filename2;
                }
            }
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
