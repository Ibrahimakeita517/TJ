<?php
$img_dir = __DIR__ . '/../img/';
$files = scandir($img_dir);

echo "Nettoyage des fichiers originaux (jpg/png) ayant une version webp...\n";

foreach ($files as $file) {
    if ($file === '.' || $file === '..') continue;

    $path = $img_dir . $file;
    if (!is_file($path)) continue;

    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
        $webp_path = $img_dir . pathinfo($file, PATHINFO_FILENAME) . '.webp';
        if (file_exists($webp_path)) {
            if (unlink($path)) {
                echo "Supprimé : $file\n";
            }
        }
    }
}
echo "Nettoyage terminé.\n";
?>
