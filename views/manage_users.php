<?php include '../includes/admin_auth.php'; ?>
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

        /* --- SIDEBAR STYLE --- */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--primary);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 24px 16px;
            box-sizing: border-box;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 32px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-left: 10px;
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

        /* --- CONTENT --- */
        .main-content {
            flex: 1;
            padding: 32px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 28px;
            min-height: 0;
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

        .btn-whatsapp {
            display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px;
            background: #ecfdf5; color: #065f46; border-radius: 10px;
            text-decoration: none; font-weight: 700; font-size: 0.85rem; transition: all 0.2s;
        }
        .btn-whatsapp:hover { background: #10b981; color: white; transform: translateY(-2px); }

        /* --- RESPONSIVE --- */
        @media (max-width: 1024px) {
            .sidebar { width: 85px; padding: 24px 12px; }
            .logo span, .menu-item span, .menu-label { display: none; }
            .sidebar { align-items: center; }
            .menu-item { justify-content: center; width: 54px; height: 54px; padding: 0; }
            .logo { padding-left: 0; justify-content: center; }
        }

        @media (max-width: 768px) {
            body { height: auto; overflow: auto; display: block; }
            .main-content { padding: 20px; height: auto; overflow: visible; }
            header { flex-direction: column; align-items: flex-start; }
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

    <nav class="sidebar">
        <div class="logo">
            <i class="ri-flashlight-fill"></i> <span>TJ Market</span>
        </div>

        <div class="menu-group">
            <div class="menu-label">Principal</div>
            <a href="admin.php" class="menu-item"><i class="ri-dashboard-3-line"></i> <span>Tableau de bord</span></a>
            <a href="manage_orders.php" class="menu-item"><i class="ri-shopping-bag-3-line"></i> <span>Commandes</span></a>
            <a href="manage_products.php" class="menu-item"><i class="ri-box-3-line"></i> <span>Produits</span></a>
            <a href="manage_users.php" class="menu-item active"><i class="ri-user-settings-line"></i> <span>Clients</span></a>
        </div>

        <div class="menu-group">
            <div class="menu-label">Outils</div>
            <a href="add_product_view.php" class="menu-item"><i class="ri-add-circle-line"></i> <span>Ajouter</span></a>
            <a href="../index.html" class="menu-item"><i class="ri-store-2-line"></i> <span>La Boutique</span></a>
        </div>

        <a href="../api/logout.php" class="menu-item" style="margin-top: auto; color: #f87171;"><i class="ri-logout-circle-r-line"></i> <span>Déconnexion</span></a>
    </nav>

    <main class="main-content">
        <header>
            <h1>Liste des Clients</h1>
            <div class="user-count-badge">
                <i class="ri-group-line" style="color:var(--accent)"></i>
                <span id="user-count">0</span> Membres inscrits
            </div>
        </header>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Téléphone</th>
                        <th>Inscription</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody id="userListBody">
                    <!-- Chargement JS -->
                </tbody>
            </table>
        </div>
    </main>

    <script>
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
                        <td style="color:var(--text-light); font-size:0.9rem;">
                            ${date}
                        </td>
                        <td style="text-align: right;">
                            <a href="https://wa.me/${cleanTel}" target="_blank" class="btn-whatsapp">
                                <i class="ri-whatsapp-line"></i> <span>WhatsApp</span>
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
