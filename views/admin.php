<?php
include '../includes/admin_auth.php';
$lang = include '../includes/lang_fr.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>TJ Market - Dashboard Expert</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            overflow-y: auto;
        }
        .logo {
            font-size: 2.2rem;
            font-weight: 900;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 15px;
            padding-left: 10px;
        }
        .logo i { color: var(--accent); font-size: 3rem; }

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

        .date-badge {
            color: var(--text-light); font-weight: 600; font-size: 0.9rem; background: white;
            padding: 8px 16px; border-radius: 12px; border: 1px solid #f1f5f9;
            display: flex; align-items: center; gap: 8px;
        }

        /* --- STATS CARDS --- */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; }
        .stat-card {
            background: white; padding: 24px; border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;
            display: flex; align-items: center; gap: 20px; transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card .icon {
            width: 56px; height: 56px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
        }
        .icon-revenue { background: #ecfdf5; color: var(--success); }
        .icon-orders { background: #eff6ff; color: var(--accent); }
        .icon-pending { background: #fffbeb; color: var(--warning); }
        .icon-users { background: #f5f3ff; color: #8b5cf6; }

        .stat-card .info h3 { margin: 0 0 4px 0; font-size: 1.6rem; font-weight: 800; color: #1e293b; }
        .stat-card .info p { margin: 0; color: var(--text-light); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }

        /* --- CHART CARD --- */
        .chart-card {
            background: white; padding: 32px; border-radius: 24px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;
        }
        .chart-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 32px; }
        .chart-header h2 { font-size: 1.25rem; font-weight: 800; margin: 0; color: #0f172a; }
        .chart-header p { color: var(--text-light); font-size: 0.85rem; margin: 4px 0 0 0; }
        .chart-period {
            background: #f8fafc; color: var(--text-light); padding: 8px 14px; border-radius: 10px;
            font-size: 0.75rem; font-weight: 700; display: flex; align-items: center; gap: 8px;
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
            body {
                display: block;
                height: auto;
                overflow: visible;
            }
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px;
                overflow: visible;
            }
            .main-content {
                padding: 20px;
                height: auto;
                overflow: visible;
            }
            header { flex-direction: column; align-items: flex-start; }
            .date-badge { width: 100%; justify-content: center; box-sizing: border-box; }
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
            <a href="admin.php" class="menu-item active"><i class="ri-dashboard-3-line"></i> <span><?php echo $lang['dashboard']; ?></span></a>
            <a href="manage_orders.php" class="menu-item"><i class="ri-shopping-bag-3-line"></i> <span><?php echo $lang['orders']; ?></span></a>
            <a href="manage_products.php" class="menu-item"><i class="ri-box-3-line"></i> <span><?php echo $lang['products']; ?></span></a>
            <a href="manage_users.php" class="menu-item"><i class="ri-user-settings-line"></i> <span><?php echo $lang['clients']; ?></span></a>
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
            <h1>Aperçu Général</h1>
            <div class="date-badge">
                <i class="ri-calendar-line"></i> <span id="date-text"></span>
            </div>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon icon-revenue"><i class="ri-money-cny-box-line"></i></div>
                <div class="info">
                    <h3 id="stat-revenue">0 F</h3>
                    <p>Revenu Total</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="icon icon-orders"><i class="ri-truck-line"></i></div>
                <div class="info">
                    <h3 id="stat-total-orders">0</h3>
                    <p>Commandes</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="icon icon-pending"><i class="ri-timer-2-line"></i></div>
                <div class="info">
                    <h3 id="stat-pending-orders">0</h3>
                    <p>En attente</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="icon icon-users"><i class="ri-group-line"></i></div>
                <div class="info">
                    <h3 id="stat-total-users">0</h3>
                    <p>Utilisateurs</p>
                </div>
            </div>
        </div>

        <div class="chart-card">
            <div class="chart-header">
                <div>
                    <h2>Performance des Ventes</h2>
                    <p>Chiffre d'affaires des 7 derniers jours</p>
                </div>
                <div class="chart-period">
                    <i class="ri-line-chart-line"></i> Données en direct
                </div>
            </div>
            <div style="height: 350px;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('date-text').textContent = new Date().toLocaleDateString('fr-FR', options);

            try {
                const response = await fetch('../api/get_dashboard_stats.php');
                const data = await response.json();

                if (!data.success) throw new Error(data.message);

                document.getElementById('stat-revenue').textContent = `${parseInt(data.stats.total_revenue).toLocaleString('fr-FR')} F`;
                document.getElementById('stat-total-orders').textContent = data.stats.total_orders;
                document.getElementById('stat-pending-orders').textContent = data.stats.pending_orders;
                document.getElementById('stat-total-users').textContent = data.stats.total_users;

                const ctx = document.getElementById('salesChart').getContext('2d');
                const gradient = ctx.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, 'rgba(255, 122, 0, 0.2)');
                gradient.addColorStop(1, 'rgba(255, 122, 0, 0)');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.chart.labels,
                        datasets: [{
                            label: 'Ventes',
                            data: data.chart.data,
                            borderColor: '#FF7A00',
                            borderWidth: 4,
                            backgroundColor: gradient,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#FF7A00',
                            pointBorderWidth: 3,
                            pointRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: {
                                    callback: v => v >= 1000 ? (v/1000)+'k' : v,
                                    font: { family: 'Inter', weight: '600' }
                                }
                            },
                            x: { grid: { display: false }, ticks: { font: { family: 'Inter', weight: '600' } } }
                        }
                    }
                });
            } catch (e) { console.error(e); }
        });
    </script>
</body>
</html>
