<?php
include '../includes/admin_auth.php';
$lang = include '../includes/lang_fr.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>TJ Market - Clients</title>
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

        /* --- CONTENT --- */
        .main-content {
            flex: 1;
            padding: 32px;
            overflow-y: auto;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            gap: 28px;
            height: 100vh;
            box-sizing: border-box;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        header h1 { font-size: 1.85rem; font-weight: 800; margin: 0; color: #0f172a; letter-spacing: -0.5px; }

        .user-count-badge {
            background: white; padding: 8px 16px; border-radius: 12px; font-weight: 700;
            font-size: 0.9rem; border: 1px solid #f1f5f9; display: flex; align-items: center; gap: 8px;
        }

        /* --- TABLE CARD --- */
        .table-card {
            background: white; border-radius: 20px; border: 1px solid #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden;
        }

        table { width: 100%; border-collapse: collapse; }
        th {
            background: #f8fafc; padding: 16px 24px; text-align: left;
            font-size: 0.75rem; text-transform: uppercase; font-weight: 700;
            color: var(--text-light); letter-spacing: 0.05em; border-bottom: 1px solid #f1f5f9;
        }
        td { padding: 16px 24px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f8fafc; }

        .user-info { display: flex; align-items: center; gap: 12px; }
        .user-avatar {
            width: 40px; height: 40px; background: #eff6ff; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: var(--accent); font-weight: 800; font-size: 1rem;
        }
        .user-name { font-weight: 700; color: #1e293b; font-size: 0.95rem; }
        .user-id { font-size: 0.75rem; color: var(--text-light); }

        .tel-link { font-family: monospace; font-weight: 600; color: #1e293b; text-decoration: none; }

        .btn-tel {
            display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px;
            background: #f0f9ff; color: #0369a1; border-radius: 10px;
            text-decoration: none; font-weight: 700; font-size: 0.85rem; transition: all 0.2s;
        }
        .btn-tel:hover { background: #0ea5e9; color: white; transform: translateY(-2px); }

        /* --- RESPONSIVE --- */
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
            .user-count-badge { width: 100%; justify-content: center; box-sizing: border-box; }

            /* Grid transformation for mobile */
            thead { display: none; }
            table, tbody, tr, td { display: block; width: 100%; box-sizing: border-box; }
            tr { padding: 16px; border-bottom: 8px solid #f1f5f9; position: relative; background: white; }
            td { border: none; padding: 8px 0; text-align: left; }
            td:last-child { text-align: right; margin-top: 10px; }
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
            <a href="manage_users.php" class="menu-item active"><i class="ri-user-settings-line"></i> <span><?php echo $lang['clients']; ?></span></a>
            <a href="manage_partners.php" class="menu-item"><i class="ri-hand-heart-line"></i> <span><?php echo $lang['partners']; ?></span></a>
            <a href="manage_support.php" class="menu-item"><i class="ri-customer-service-2-line"></i> <span><?php echo $lang['customer_support']; ?></span></a>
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
            <h1><?php echo $lang['manage_users']; ?></h1>
            <div class="user-count-badge">
                <i class="ri-group-line" style="color:var(--accent)"></i>
                <span id="user-count">0</span> Membres inscrits
            </div>
        </header>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th><?php echo $lang['clients']; ?></th>
                        <th><?php echo $lang['phone']; ?></th>
                        <th>Mot de passe</th>
                        <th><?php echo $lang['date_joined']; ?></th>
                        <th style="text-align: right;"><?php echo $lang['actions']; ?></th>
                    </tr>
                </thead>
                <tbody id="userListBody">
                    <!-- Chargement JS -->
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

        document.addEventListener('DOMContentLoaded', loadUsers);

        async function loadUsers() {
            const tbody = document.getElementById('userListBody');
            tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding:60px;"><i class="ri-loader-4-line ri-spin" style="font-size:2.5rem; color:var(--accent);"></i></td></tr>';

            try {
                const response = await fetch('../api/get_all_users.php');
                const users = await response.json();

                if (!Array.isArray(users)) throw new Error("Données invalides");

                document.getElementById('user-count').textContent = users.length;
                tbody.innerHTML = '';

                if (users.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding:60px; color:var(--text-light);">Aucun client enregistré.</td></tr>';
                    return;
                }

                users.forEach(user => {
                    const tr = document.createElement('tr');
                    const date = user.created_at ? new Date(user.created_at).toLocaleDateString('fr-FR', { day:'numeric', month:'short' }) : 'N/A';
                    const initial = user.nom.charAt(0).toUpperCase();

                    let cleanTel = user.telephone.replace(/\D/g, '');
                    if (cleanTel.length === 8) cleanTel = '223' + cleanTel;

                    tr.innerHTML = `
                        <td>
                            <div class="user-info">
                                <div class="user-avatar">${initial}</div>
                                <div>
                                    <div class="user-name">${user.nom}</div>
                                    <div class="user-id">ID: #${user.id}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="tel:${user.telephone}" class="tel-link">${user.telephone}</a>
                        </td>
                        <td style="font-family: monospace; font-weight: 600; color: var(--accent);">
                            ${user.password}
                        </td>
                        <td style="color:var(--text-light); font-size:0.9rem;">
                            ${date}
                        </td>
                        <td style="text-align: right;">
                            <a href="tel:${user.telephone}" class="btn-tel">
                                <i class="ri-phone-line"></i> <span>Appeler</span>
                            </a>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            } catch (error) {
                tbody.innerHTML = `<tr><td colspan="4" style="color:var(--danger); text-align:center; padding:40px;">Erreur: ${error.message}</td></tr>`;
            }
        }
    </script>
</body>
</html>
