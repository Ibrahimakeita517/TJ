<?php
include '../includes/db_connect.php';

$mapping = [
    'Céréales' => 'alimentation',
    'Épicerie' => 'alimentation',
    'Boissons' => 'alimentation',
    'Santé' => 'sante',
    'Beauté' => 'beaute',
    'Accessoires' => 'accessoire',
    'Vêtements' => 'vetement',
    'Maison' => 'maison',
    'Décoration' => 'decoration',
    'Sports' => 'sports',
    'Bricolage' => 'bricolage'
];

echo "Début de la migration des catégories...<br>";

foreach ($mapping as $old => $new) {
    $stmt = $conn->prepare("UPDATE products SET categorie = ? WHERE categorie = ?");
    $stmt->bind_param("ss", $new, $old);
    $stmt->execute();
    echo "Migration de '$old' vers '$new' : " . $stmt->affected_rows . " produits mis à jour.<br>";
    $stmt->close();
}

echo "Migration terminée.";
$conn->close();
?>
