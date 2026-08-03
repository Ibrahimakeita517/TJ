<?php
// Fichier: c:\laragon\www\TJ Market\get_orders.php

header('Content-Type: application/json');
// Autoriser les requêtes venant du JavaScript
header("Access-Control-Allow-Origin: *"); 

include '../includes/db_connect.php';

try {
    // 1. Récupérer toutes les commandes
    $sql = "SELECT 
                o.*, 
                u.nom as user_nom 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.id DESC";
    $result = $conn->query($sql);

    $commandes = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $order_id = $row['id'];
            
            // 2. Récupérer les articles (produits) pour chaque commande
            $sql_items = "SELECT * FROM order_items WHERE order_id = ?";
            $stmt_items = $conn->prepare($sql_items);
            
            if ($stmt_items) {
                $stmt_items->bind_param("i", $order_id);
                $stmt_items->execute();
                $result_items = $stmt_items->get_result();
                
                $items = [];
                while ($item = $result_items->fetch_assoc()) {
                    $items[] = $item;
                }
                $stmt_items->close();
                
                $row['items'] = $items;
            } else {
                $row['items'] = [];
            }

            $commandes[] = $row;
        }
        
        // Renvoyer la réponse JSON propre
        echo json_encode($commandes);
    } else {
        throw new Exception("Erreur lors de la requête SQL : " . $conn->error);
    }

} catch (Exception $e) {
    // En cas d'erreur, on force le code 500 mais on renvoie du JSON, pas du HTML
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>
