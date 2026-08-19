<?php
include '../includes/admin_auth.php';
$lang = include '../includes/lang_fr.php';
require_once '../includes/db_connect.php';

// Récupération des activités avec jointure sur les utilisateurs
$query = "
    SELECT al.*, u.nom as user_name
    FROM activity_log al
    LEFT JOIN users u ON al.user_id = u.id
    ORDER BY al.created_at DESC
    LIMIT 100
";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal d'activité - TJ Market</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #123A72;
            --accent: #FF7A00;
            --bg: #f4f7f9;
            --white: #ffffff;
            --text: #1A1A1A;
            --text-light: #667085;
            --success: #12B76A;
            --warning: #F79009;
            --danger: #F04438;
            --info: #123A72;
            --sidebar-width: 260px;
            --radius: 16px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            margin: 0;
            display: flex;
            height: 100vh;
            width: 100vw;
            color: var(--text);
            overflow: hidden;
        }

        /* --- MOBILE HEADER --- */
        .mobile-header {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            z-index: 1000;
            padding: 0 20px;
            align-items: center;
            justify-content: space-between;
        }
        .menu-toggle {
            font-size: 1.8rem;
            color: var(--primary);
            cursor: pointer;
        }

        /* --- SIDEBAR STYLE (MODE CLAIR) --- */
        .sidebar {
            width: var(--sidebar-width);
            background-color: #ffffff;
            color: var(--text);
            display: flex;
            flex-direction: column;
            padding: 24px 16px;
            box-sizing: border-box;
            transition: all 0.3s ease;
            flex-shrink: 0;
            overflow-y: auto;
            border-right: 1px solid #e2e8f0;
            z-index: 1100;
        }
        .logo {
            font-size: 2.2rem;
            font-weight: 900;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 15px;
            padding-left: 10px;
            color: var(--primary);
        }
        .logo i { color: var(--accent); font-size: 3rem; }

        .menu-group { margin-bottom: 25px; }
        .menu-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 12px;
            padding-left: 12px;
            font-weight: 700;
            letter-spacing: 1.2px;
        }

        .menu-item {
            padding: 12px 16px;
            cursor: pointer;
            border-radius: 12px;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 12px;
            color: #64748b;
            text-decoration: none;
            margin-bottom: 4px;
        }
        .menu-item:hover { background-color: #f8fafc; color: var(--primary); }
        .menu-item.active { background-color: #eff6ff; color: var(--primary); font-weight: 600; box-shadow: none; }
        .menu-item i { font-size: 1.2rem; }

        .main-content { flex: 1; padding: 32px; overflow-y: auto; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        header h1 { font-size: 1.8rem; margin: 0; }

        .card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 12px; border-bottom: 2px solid #f1f5f9; color: var(--text-light); font-size: 0.85rem; text-transform: uppercase; }
        td { padding: 16px 12px; border-bottom: 1px solid #f1f5f9; font-size: 0.95rem; }

        .log-action { font-weight: 600; color: var(--primary); }
        .log-details { font-size: 0.85rem; color: #64748b; max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .log-date { font-size: 0.85rem; color: #94a3b8; }
        .log-user { display: flex; align-items: center; gap: 8px; font-weight: 500; }
        .log-user i { color: var(--accent); }

        @media (max-width: 1024px) {
            .sidebar { width: 85px; padding: 24px 12px; }
            .logo span, .menu-item span, .menu-label { display: none; }
            .sidebar { align-items: center; }
            .menu-item { justify-content: center; width: 54px; height: 54px; padding: 0; }
            .logo { padding-left: 0; justify-content: center; }
        }

        @media (max-width: 768px) {
            .mobile-header { display: flex; }
            .sidebar {
                position: fixed;
                left: -260px;
                top: 0;
                bottom: 0;
                width: 260px !important;
                transition: left 0.3s ease;
            }
            .sidebar.open {
                left: 0;
                box-shadow: 10px 0 30px rgba(0,0,0,0.1);
            }
            .sidebar.open .logo span, .sidebar.open .menu-item span, .sidebar.open .menu-label {
                display: block;
            }
            .main-content {
                padding: 80px 20px 20px;
            }
            header h1 { font-size: 1.5rem; }

            /* Table transformation for mobile logs */
            thead { display: none; }
            table, tbody, tr, td { display: block; width: 100%; box-sizing: border-box; }
            tr { padding: 16px; border-bottom: 8px solid #f1f5f9; position: relative; background: white; }
            td { border: none; padding: 6px 0; text-align: left; display: flex; align-items: center; gap: 10px; }
            td:before {
                content: attr(data-label);
                font-weight: 700;
                color: var(--text-light);
                font-size: 0.75rem;
                text-transform: uppercase;
                width: 100px;
                flex-shrink: 0;
            }
            .log-details { max-width: none; white-space: normal; }
            .log-user { display: inline-flex; }
        }
    </style>
</head>
<body>

    <div class="mobile-header">
        <div class="menu-toggle" onclick="toggleSidebar()">
            <i class="ri-menu-2-line"></i>
        </div>
        <div style="font-weight: 800; color: var(--primary);">Dashboard TJ</div>
        <div style="width: 30px;"></div> <!-- Spacer -->
    </div>

    <nav class="sidebar" id="sidebar">
        <div class="logo">
            <i class="ri-flashlight-fill"></i> <span><?php echo $lang['app_name']; ?></span>
        </div>

        <div class="menu-group">
            <div class="menu-label">Principal</div>
            <a href="admin.php" class="menu-item"><i class="ri-dashboard-3-line"></i> <span><?php echo $lang['dashboard']; ?></span></a>
            <a href="manage_orders.php" class="menu-item"><i class="ri-shopping-bag-3-line"></i> <span><?php echo $lang['orders']; ?></span></a>
            <a href="manage_products.php" class="menu-item"><i class="ri-box-3-line"></i> <span><?php echo $lang['products']; ?></span></a>
            <a href="manage_users.php" class="menu-item"><i class="ri-user-settings-line"></i> <span><?php echo $lang['clients']; ?></span></a>
            <a href="manage_partners.php" class="menu-item"><i class="ri-hand-heart-line"></i> <span><?php echo $lang['partners']; ?></span></a>
            <a href="manage_support.php" class="menu-item"><i class="ri-customer-service-2-line"></i> <span><?php echo $lang['customer_support']; ?></span></a>
            <a href="manage_activity.php" class="menu-item active"><i class="ri-history-line"></i> <span><?php echo $lang['activity_log']; ?></span></a>
            <a href="profile.php" class="menu-item"><i class="ri-admin-line"></i> <span><?php echo $lang['admin_profile']; ?></span></a>
        </div>

        <div class="menu-group">
            <div class="menu-label">Outils</div>
            <a href="add_product_view.php" class="menu-item"><i class="ri-add-circle-line"></i> <span><?php echo $lang['add']; ?></span></a>
            <a href="../index.html" class="menu-item"><i class="ri-store-2-line"></i> <span><?php echo $lang['shop']; ?></span></a>
        </div>

        <a href="../api/logout.php" class="menu-item" style="margin-top: auto; color: #f87171;"><i class="ri-logout-circle-r-line"></i> <span><?php echo $lang['logout']; ?></span></a>
    </nav>

    <main class="main-content">
        <header>
            <h1><?php echo $lang['activity_log']; ?></h1>
        </header>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Utilisateur</th>
                        <th>Action</th>
                        <th>Détails</th>
                        <th>IP</th>
                        <th>Durée (s)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="log-date" data-label="Date"><?php echo date('d/m/Y H:i:s', strtotime($row['created_at'])); ?></td>
                                <td class="log-user" data-label="Utilisateur">
                                    <i class="ri-user-line"></i>
                                    <?php echo htmlspecialchars($row['user_name'] ?? 'Inconnu'); ?>
                                </td>
                                <td class="log-action" data-label="Action"><?php echo htmlspecialchars($row['action']); ?></td>
                                <td class="log-details" data-label="Détails" title="<?php echo htmlspecialchars($row['details']); ?>">
                                    <?php echo htmlspecialchars($row['details']); ?>
                                </td>
                                <td data-label="IP" style="color: #94a3b8; font-family: monospace; font-size: 0.8rem;">
                                    <?php echo htmlspecialchars($row['ip_address']); ?>
                                </td>
                                <td data-label="Durée" style="text-align: center; font-weight: 600; color: var(--accent);">
                                    <?php echo $row['duration'] > 0 ? $row['duration'] . 's' : '-'; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align: center; padding: 40px; color: var(--text-light);">Aucune activité enregistrée pour le moment.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }

        // Fermer le sidebar si on clique en dehors sur mobile
        document.addEventListener('click', (e) => {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.querySelector('.menu-toggle');
            if (window.innerWidth <= 768 &&
                sidebar.classList.contains('open') &&
                !sidebar.contains(e.target) &&
                !menuToggle.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        });
    </script>
</body>
</html>
