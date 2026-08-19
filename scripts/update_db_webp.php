<?php
include __DIR__ . '/../includes/db_connect.php';

$res = $conn->query("SELECT id, image, image2 FROM products");
while ($row = $res->fetch_assoc()) {
    $updates = [];

    if ($row['image'] && strpos($row['image'], '.webp') === false) {
        $path = __DIR__ . '/../' . $row['image'];
        $webp_path = pathinfo($path, PATHINFO_DIRNAME) . '/' . pathinfo($path, PATHINFO_FILENAME) . '.webp';
        if (file_exists($webp_path)) {
            $new_path = 'img/' . pathinfo($path, PATHINFO_FILENAME) . '.webp';
            $updates[] = "image = '$new_path'";
        }
    }

    if ($row['image2'] && strpos($row['image2'], '.webp') === false) {
        $path = __DIR__ . '/../' . $row['image2'];
        $webp_path = pathinfo($path, PATHINFO_DIRNAME) . '/' . pathinfo($path, PATHINFO_FILENAME) . '.webp';
        if (file_exists($webp_path)) {
            $new_path = 'img/' . pathinfo($path, PATHINFO_FILENAME) . '.webp';
            $updates[] = "image2 = '$new_path'";
        }
    }

    if (!empty($updates)) {
        $sql = "UPDATE products SET " . implode(', ', $updates) . " WHERE id = " . $row['id'];
        if ($conn->query($sql)) {
            echo "Produit ID {$row['id']} mis à jour vers WebP.\n";
        }
    }
}
echo "Mise à jour DB terminée.\n";
?>
