<?php
include __DIR__ . '/../includes/db_connect.php';

$sql1 = "UPDATE products SET image = REPLACE(image, '.jpg', '.webp'), image2 = REPLACE(image2, '.jpg', '.webp')";
$sql2 = "UPDATE products SET image = REPLACE(image, '.png', '.webp'), image2 = REPLACE(image2, '.png', '.webp')";
$sql3 = "UPDATE products SET image = REPLACE(image, '.jpeg', '.webp'), image2 = REPLACE(image2, '.jpeg', '.webp')";

$conn->query($sql1);
$conn->query($sql2);
$conn->query($sql3);

echo "Mise à jour globale vers WebP terminée dans la base de données.\n";
?>
