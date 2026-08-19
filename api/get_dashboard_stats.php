<?php
header('Content-Type: application/json');
include '../includes/db_connect.php';

try {
    // 1. Statistiques générales
    $stats_query = "
        SELECT
            (SELECT COUNT(*) FROM orders) as total_orders,
            (SELECT SUM(total) FROM orders WHERE status = 'completed') as total_revenue,
            (SELECT COUNT(*) FROM orders WHERE status = 'pending') as pending_orders,
            (SELECT COUNT(*) FROM users) as total_users
    ";
    $stats_result = $conn->query($stats_query);
    $stats = $stats_result->fetch_assoc();
    $stats['total_revenue'] = $stats['total_revenue'] ?? 0; // Gérer le cas où il n'y a pas de revenus

    // 2. Ventes des 7 derniers jours pour le graphique
    // On inclut les commandes 'completed' ET 'pending' pour le CA prévisionnel,
    // ou seulement 'completed' selon votre choix. Ici, on prend tout ce qui n'est pas annulé.
    $sales_query = "
        SELECT DATE(date_commande) as order_date, SUM(total) as daily_total
        FROM orders
        WHERE date_commande >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
        AND status != 'cancelled'
        GROUP BY DATE(date_commande)
        ORDER BY order_date ASC
    ";
    $sales_result = $conn->query($sales_query);
    $sales_data = [];
    while($row = $sales_result->fetch_assoc()) {
        $sales_data[$row['order_date']] = (float)$row['daily_total'];
    }

    // Préparer les données pour le graphique, en s'assurant que les jours sans vente ont une valeur de 0
    $chart_labels = [];
    $chart_data = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $chart_labels[] = date('d/m', strtotime($date)); // Format JJ/MM
        $chart_data[] = $sales_data[$date] ?? 0;
    }

    // Combiner toutes les données dans la réponse
    echo json_encode([
        'success' => true,
        'stats' => $stats,
        'chart' => ['labels' => $chart_labels, 'data' => $chart_data]
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>
