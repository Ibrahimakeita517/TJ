<?php
// Désactiver l'affichage direct des erreurs pour ne pas corrompre le JSON
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
include '../includes/db_connect.php';

$q = isset($_GET['q']) ? $_GET['q'] : '';
$categorie = isset($_GET['categorie']) ? $_GET['categorie'] : 'Tout';
$tri = isset($_GET['tri']) ? $_GET['tri'] : 'defaut';

// Ne récupérez que ce qui est nécessaire pour l'affichage en grille (on enlève la description souvent lourde)
$sql = "SELECT id, nom, prix, poids, unite_poids, image, image2, categorie, promo, marque FROM products WHERE 1=1";
$params = [];
$types = "";

if (!empty($q)) {
    $sql .= " AND (nom LIKE ? OR description LIKE ? OR marque LIKE ?)";
    $searchTerm = "%$q%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "sss";
}

if ($categorie !== 'Tout') {
    $sql .= " AND categorie = ?";
    $params[] = $categorie;
    $types .= "s";
}

switch ($tri) {
    case 'croissant':
        $sql .= " ORDER BY prix ASC";
        break;
    case 'decroissant':
        $sql .= " ORDER BY prix DESC";
        break;
    default:
        $sql .= " ORDER BY id DESC";
        break;
}

$sql .= " LIMIT 40"; // Limite à 40 produits pour un chargement rapide

$stmt = $conn->prepare($sql);

if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();

    $products = array();
    while($row = $result->fetch_assoc()) {
        $row['id'] = intval($row['id']);
        $row['prix'] = floatval($row['prix']);
        $row['poids'] = $row['poids'] !== null ? floatval($row['poids']) : null;
        $products[] = $row;
    }

    echo json_encode($products);
    $stmt->close();
} else {
    http_response_code(500);
    echo json_encode(["error" => "Erreur de préparation de la requête : " . $conn->error]);
}

$conn->close();
?>
