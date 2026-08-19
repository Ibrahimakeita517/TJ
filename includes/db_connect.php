<?php
// Fichier: c:\laragon\www\SuguGo\includes\db_connect.php

// Démarrer la session PHP avec des paramètres de sécurité renforcés
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 86400,
        'path' => '/',
        'domain' => '',
        'secure' => false, // Mettre à true si vous passez en HTTPS
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Protection contre la fixation de session
if (!isset($_SESSION['last_regeneration'])) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
} elseif (time() - $_SESSION['last_regeneration'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

// En-têtes pour autoriser les requêtes cross-origin (utile pour le développement)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sugugo_db"; // Nom de la base de données existante

// Connexion au serveur MySQL
$conn = new mysqli($servername, $username, $password);

// Vérifier si la base existe sans déclencher d'erreur fatale
$result = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$dbname'");

if ($result->num_rows == 0) {
    // La base n'existe pas, on la crée
    $conn->query("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
}

// Maintenant on sélectionne la base
$conn->select_db($dbname);

// Vérifier la connexion finale
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["error" => "Connexion impossible : " . $conn->connect_error]);
  exit();
}

// S'assurer que les données sont échangées en UTF-8 (mb4 pour compatibilité totale avec SQL)
$conn->set_charset("utf8mb4");

// --- CRÉATION DES TABLES SI ELLES N'EXISTENT PAS ---

// Table des produits
$conn->query("
    CREATE TABLE IF NOT EXISTS `products` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `nom` VARCHAR(255) NOT NULL,
        `prix` DECIMAL(10, 2) NOT NULL,
        `description` TEXT,
        `categorie` VARCHAR(100),
        `image` VARCHAR(255),
        `image2` VARCHAR(255),
        `promo` INT(3),
        `marque` VARCHAR(100),
        `poids` DECIMAL(10, 2),
        `unite_poids` VARCHAR(50),
        `date_ajout` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

// Table des utilisateurs
$conn->query("
    CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `nom` VARCHAR(255) NOT NULL,
        `telephone` VARCHAR(50) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `is_admin` TINYINT(1) DEFAULT 0,
        `date_creation` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

// Migration : Ajouter is_admin si elle n'existe pas (au cas où la table était déjà là)
$check_admin = $conn->query("SHOW COLUMNS FROM `users` LIKE 'is_admin'");
if ($check_admin && $check_admin->num_rows == 0) {
    $conn->query("ALTER TABLE `users` ADD `is_admin` TINYINT(1) DEFAULT 0 AFTER `password`;");
}

// Table des commandes
$conn->query("
    CREATE TABLE IF NOT EXISTS `orders` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT,
        `quartier` VARCHAR(255),
        `rue` VARCHAR(255),
        `porte` VARCHAR(255),
        `adresse_vocale` VARCHAR(255),
        `telephone` VARCHAR(50) NOT NULL,
        `methode_paiement` VARCHAR(50),
        `total` DECIMAL(10, 2) NOT NULL,
        `status` VARCHAR(50) DEFAULT 'pending',
        `date_commande` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

// Migration : Ajouter cancelled_by si elle n'existe pas
$check_cancelled_by = $conn->query("SHOW COLUMNS FROM `orders` LIKE 'cancelled_by'");
if ($check_cancelled_by && $check_cancelled_by->num_rows == 0) {
    $conn->query("ALTER TABLE `orders` ADD `cancelled_by` VARCHAR(50) DEFAULT NULL AFTER `status`;");
}

// Migration : Ajouter created_at aux produits si elle n'existe pas
$check_prod_date = $conn->query("SHOW COLUMNS FROM `products` LIKE 'created_at'");
if ($check_prod_date && $check_prod_date->num_rows == 0) {
    $conn->query("ALTER TABLE `products` ADD `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `promo`;");
}

// Table des articles de commande
$conn->query("
    CREATE TABLE IF NOT EXISTS `order_items` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `order_id` INT NOT NULL,
        `product_nom` VARCHAR(255) NOT NULL,
        `quantite` INT NOT NULL,
        `prix_unitaire` DECIMAL(10, 2) NOT NULL,
        FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

// Table pour les tokens de réinitialisation de mot de passe
$conn->query("
    CREATE TABLE IF NOT EXISTS `password_resets` (
        `telephone` VARCHAR(50) NOT NULL PRIMARY KEY,
        `token` VARCHAR(255) NOT NULL,
        `expires` BIGINT NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

// Table des activités (Journal)
$conn->query("
    CREATE TABLE IF NOT EXISTS `activity_log` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT,
        `action` VARCHAR(255) NOT NULL,
        `details` TEXT,
        `ip_address` VARCHAR(45),
        `duration` INT DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

// Migration pour ajouter la colonne duration si elle n'existe pas
$check_duration = $conn->query("SHOW COLUMNS FROM `activity_log` LIKE 'duration'");
if ($check_duration && $check_duration->num_rows == 0) {
    $conn->query("ALTER TABLE `activity_log` ADD `duration` INT DEFAULT 0 AFTER `ip_address`;");
}

/**
 * Enregistre une activité dans le journal
 */
function logActivity($conn, $action, $details = null, $duration = 0) {
    if (!$conn) return;

    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $details = $details ?? '';
    $duration = intval($duration);

    $query = "INSERT INTO activity_log (user_id, action, details, ip_address, duration) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->bind_param("isssi", $user_id, $action, $details, $ip, $duration);
        $stmt->execute();
        $stmt->close();
    }
}

// Table des partenaires
$conn->query("
    CREATE TABLE IF NOT EXISTS `partners` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `type` VARCHAR(50) NOT NULL,
        `nom` VARCHAR(100) NOT NULL,
        `telephone` VARCHAR(20) NOT NULL,
        `email` VARCHAR(100) NOT NULL,
        `message` TEXT,
        `date_demande` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

// Table des messages de contact
$conn->query("
    CREATE TABLE IF NOT EXISTS `contact_messages` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `nom` VARCHAR(100) NOT NULL,
        `contact` VARCHAR(100) NOT NULL,
        `message` TEXT NOT NULL,
        `date_envoi` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `lu` TINYINT(1) DEFAULT 0
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");
