<?php
$img_dir = __DIR__ . '/../img/';
$files = scandir($img_dir);

echo "Optimisation des images dans : $img_dir\n";

foreach ($files as $file) {
    if ($file === '.' || $file === '..') continue;

    $path = $img_dir . $file;
    if (!is_file($path)) continue;

    $info = getimagesize($path);
    if (!$info) {
        echo "Fichier $file n'est pas une image valide.\n";
        continue;
    }

    $mime = $info['mime'];
    $filesize = filesize($path);
    echo "Traitement de $file ($mime, " . round($filesize / 1024, 2) . " KB)... ";

    $image = null;
    switch ($mime) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($path);
            break;
        case 'image/png':
            $image = imagecreatefrompng($path);
            break;
        case 'image/webp':
            $image = imagecreatefromwebp($path);
            break;
    }

    if ($image) {
        $filename_no_ext = pathinfo($file, PATHINFO_FILENAME);
        $webp_path = $img_dir . $filename_no_ext . '.webp';

        // On compresse en WebP (qualité 80)
        if (imagewebp($image, $webp_path, 80)) {
            $new_size = filesize($webp_path);
            echo "Optimisé/Converti en WebP (" . round($new_size / 1024, 2) . " KB). Gain: " . round((1 - ($new_size / $filesize)) * 100, 2) . "%\n";

            // Si l'extension originale n'était pas .webp, on peut supprimer l'original après s'être assuré que la DB sera mise à jour ou que le code gère le fallback.
            // Pour l'instant, on garde les deux.
        }
        imagedestroy($image);
    } else {
        echo "Erreur lors de la création de la ressource image.\n";
    }
}
?>
