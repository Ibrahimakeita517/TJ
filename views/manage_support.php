<?php
include '../includes/admin_auth.php';
$lang = include '../includes/lang_fr.php';
include '../includes/db_connect.php';

// Marquer comme lu si demandé
if (isset($_GET['mark_read'])) {
    $id = intval($_GET['mark_read']);
    $conn->query("UPDATE contact_messages SET lu = 1 WHERE id = $id");
    header("Location: manage_support.php");
    exit;
}

// Supprimer si demandé
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM contact_messages WHERE id = $id");
    header("Location: manage_support.php");
    exit;
}

// Récupérer les messages
$result = $conn->query("SELECT * FROM contact_messages ORDER BY date_envoi DESC");
$messages = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TJ Market - <?php echo $lang['customer_support']; ?></title>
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
            --sidebar-width: 260px;
            --radius: 16px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            margin: 0;
            display: flex;
            height: 100vh;
            color: var(--text);
            overflow: hidden;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--primary);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 24px 16px;
            box-sizing: border-box;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .logo {
            padding-left: 12px;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            font-size: 1.4rem;
        }
        .logo i { color: var(--accent); font-size: 2rem; }

        .menu-group { margin-bottom: 25px; }
        .menu-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #64748b;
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
            color: #94a3b8;
            text-decoration: none;
            margin-bottom: 4px;
        }
        .menu-item:hover { background-color: rgba(255,255,255,0.05); color: white; }
        .menu-item.active { background-color: var(--accent); color: white; font-weight: 600; box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3); }
        .menu-item i { font-size: 1.25rem; }

        .main-content {
            flex: 1;
            padding: 32px;
            overflow-y: auto;
            box-sizing: border-box;
        }

        header { margin-bottom: 30px; }
        header h1 { font-size: 1.8rem; margin: 0; color: #0f172a; }

        .message-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border-left: 5px solid #cbd5e1;
            transition: all 0.3s ease;
        }
        .message-card.unread { border-left-color: var(--accent); background-color: #fffaf5; }

        .message-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; }
        .user-info h3 { margin: 0; font-size: 1.1rem; }
        .user-info p { margin: 5px 0 0 0; color: var(--text-light); font-size: 0.9rem; }
        .message-date { color: var(--text-light); font-size: 0.8rem; }

        .message-body { background: #f8fafc; padding: 15px; border-radius: 8px; margin-bottom: 15px; white-space: pre-wrap; }

        .message-actions { display: flex; gap: 10px; }
        .btn {
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        .btn-read { background: #e0f2fe; color: #0369a1; }
        .btn-delete { background: #fee2e2; color: #b91c1c; }
        .btn-reply { background: var(--primary); color: white; }

        .badge-unread {
            background: var(--accent);
            color: white;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 1024px) {
            .sidebar { width: 85px; padding: 24px 12px; }
            .logo span, .menu-item span, .menu-label { display: none; }
            .sidebar { align-items: center; }
            .menu-item { justify-content: center; width: 54px; height: 54px; padding: 0; }
            .logo { padding-left: 0; justify-content: center; }
        }

        @media (max-width: 768px) {
            body { display: block; height: auto; overflow: visible; }
            .sidebar { width: 100%; height: auto; position: relative; padding: 15px; overflow: visible; }
            .main-content { padding: 20px; height: auto; overflow: visible; }
        }
    </style>
</head>
<body>
    <nav class="sidebar">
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
            <a href="manage_support.php" class="menu-item active"><i class="ri-customer-service-2-line"></i> <span><?php echo $lang['customer_support']; ?></span></a>
            <a href="manage_activity.php" class="menu-item"><i class="ri-history-line"></i> <span><?php echo $lang['activity_log']; ?></span></a>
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
            <h1><?php echo $lang['customer_support']; ?> (Messages)</h1>
        </header>

        <?php if (empty($messages)): ?>
            <div style="text-align: center; padding: 50px; background: white; border-radius: 16px;">
                <i class="ri-mail-open-line" style="font-size: 3rem; color: #cbd5e1;"></i>
                <p>Aucun message reçu pour le moment.</p>
            </div>
        <?php else: ?>
            <?php foreach ($messages as $msg): ?>
                <div class="message-card <?php echo $msg['lu'] ? '' : 'unread'; ?>">
                    <div class="message-header">
                        <div class="user-info">
                            <h3><?php echo htmlspecialchars($msg['nom']); ?> <?php if (!$msg['lu']) echo '<span class="badge-unread">Nouveau</span>'; ?></h3>
                            <p><i class="ri-contacts-book-line"></i> <?php echo htmlspecialchars($msg['contact']); ?></p>
                        </div>
                        <div class="message-date">
                            <i class="ri-time-line"></i> <?php echo date('d/m/Y H:i', strtotime($msg['date_envoi'])); ?>
                        </div>
                    </div>
                    <div class="message-body"><?php echo htmlspecialchars($msg['message']); ?></div>
                    <div class="message-actions">
                        <?php if (!$msg['lu']): ?>
                            <a href="?mark_read=<?php echo $msg['id']; ?>" class="btn btn-read"><i class="ri-check-line"></i> Marquer comme lu</a>
                        <?php endif; ?>
                        <a href="tel:<?php echo htmlspecialchars($msg['contact']); ?>" class="btn btn-reply"><i class="ri-phone-line"></i> Appeler</a>
                        <a href="?delete=<?php echo $msg['id']; ?>" class="btn btn-delete" onclick="return confirm('Supprimer ce message ?')"><i class="ri-delete-bin-line"></i> Supprimer</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>
</html>