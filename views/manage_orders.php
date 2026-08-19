<?php
include '../includes/admin_auth.php';
$lang = include '../includes/lang_fr.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>TJ Market - Commandes</title>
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

        .btn-refresh {
            background: var(--white); border: 1px solid #e2e8f0; padding: 10px 20px;
            cursor: pointer; border-radius: 12px; font-weight: 600;
            display: flex; align-items: center; gap: 8px; transition: all 0.2s; color: var(--text);
        }
        .btn-refresh:hover { background: #f1f5f9; border-color: #cbd5e1; }

        /* --- ORDERS GRID --- */
        .orders-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
        }

        .order-card {
            background: white; border-radius: 20px; padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer; position: relative;
        }
        .order-card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border-color: var(--accent); }

        .card-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; }
        .order-number { font-weight: 800; color: #1e293b; font-size: 1.1rem; }

        .status-badge {
            padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        .badge-pending { background: #fffbeb; color: #92400e; }
        .badge-completed { background: #ecfdf5; color: #065f46; }
        .badge-cancelled { background: #fef2f2; color: #991b1b; }

        .card-price { font-size: 1.5rem; font-weight: 800; color: var(--accent); margin: 12px 0; }

        .card-info {
            display: flex; align-items: center; gap: 10px; font-size: 0.9rem;
            color: var(--text-light); margin-bottom: 8px; font-weight: 500;
        }
        .card-info i { font-size: 1.1rem; color: #94a3b8; }

        /* --- MODAL STYLE --- */
        .modal {
            display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%;
            background-color: rgba(15, 23, 42, 0.7); align-items: center; justify-content: center; backdrop-filter: blur(4px);
        }
        .modal-content {
            background-color: white; padding: 32px; border-radius: 24px; width: 90%; max-width: 600px;
            max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .close-btn { position: absolute; top: 20px; right: 24px; font-size: 1.5rem; cursor: pointer; color: #94a3b8; transition: color 0.2s; }
        .close-btn:hover { color: var(--danger); }

        .detail-section { margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid #f1f5f9; }
        .detail-section h3 { font-size: 1rem; color: #1e293b; margin-top: 0; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .detail-section h3 i { color: var(--accent); }

        .product-item { display: flex; justify-content: space-between; padding: 12px 0; font-weight: 500; color: #475569; }

        .action-buttons { display: flex; gap: 12px; margin-top: 24px; }
        .btn {
            flex: 1; padding: 14px; border: none; border-radius: 12px; cursor: pointer; font-weight: 700;
            transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-deliver { background-color: var(--success); color: white; }
        .btn-cancel { background-color: #f1f5f9; color: var(--danger); }
        .btn-print { background-color: var(--accent); color: white; }
        .btn:hover { transform: translateY(-2px); filter: brightness(1.1); }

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
            .btn-refresh { width: 100%; justify-content: center; }
            .action-buttons { flex-direction: column; gap: 10px; }
            .btn { width: 100%; }
            .modal-content { padding: 20px; width: 95%; }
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
            <a href="manage_orders.php" class="menu-item active"><i class="ri-shopping-bag-3-line"></i> <span><?php echo $lang['orders']; ?></span></a>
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
            <h1>Gestion des Commandes</h1>
            <button class="btn-refresh" onclick="chargerCommandes()"><i class="ri-refresh-line"></i> Actualiser</button>
        </header>

        <div id="ordersGrid" class="orders-grid">
            <p>Chargement des commandes...</p>
        </div>
    </main>

    <!-- MODALE DE DÉTAILS -->
    <div id="detailModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="fermerModal()"><i class="ri-close-line"></i></span>
            <h2 id="modalTitle" style="margin-top:0; font-weight:800; font-size:1.5rem;">Commande #</h2>
            
            <div class="detail-section">
                <h3><i class="ri-user-3-line"></i> Informations Client</h3>
                <p style="margin:5px 0;"><strong>Nom:</strong> <span id="modalNomClient"></span></p>
                <p style="margin:5px 0;"><strong>Téléphone:</strong> <span id="modalTel"></span></p>
                <div id="modalAdresseContainer"></div>
            </div>

            <div class="detail-section">
                <h3><i class="ri-shopping-cart-2-line"></i> Articles commandés</h3>
                <div id="modalProduits"></div>
                <div style="text-align: right; font-size: 1.4rem; font-weight: 800; margin-top: 20px; color: var(--accent);">
                    Total: <span id="modalTotal"></span> F
                </div>
            </div>

            <div class="action-buttons">
                <button class="btn btn-deliver" onclick="changerStatut('completed')"><i class="ri-checkbox-circle-line"></i> Livré</button>
                <button class="btn btn-cancel" onclick="changerStatut('cancelled')"><i class="ri-close-circle-line"></i> Annuler</button>
                <button class="btn btn-print" onclick="imprimerFacture()"><i class="ri-printer-line"></i> Facture</button>
            </div>
        </div>
    </div>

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

        let commandesActuelles = [];
        let commandeSelectionneeId = null;

        document.addEventListener('DOMContentLoaded', chargerCommandes);

        async function chargerCommandes() {
            const grid = document.getElementById('ordersGrid');
            grid.innerHTML = '<div style="grid-column: 1/-1; text-align:center; padding:60px;"><i class="ri-loader-4-line ri-spin" style="font-size:2.5rem; color:var(--accent);"></i><p style="margin-top:10px; color:var(--text-light);">Chargement des commandes...</p></div>';

            try {
                const response = await fetch('../api/get_orders.php');
                const data = await response.json();

                if (data.success === false) throw new Error(data.message);
                commandesActuelles = data;
                grid.innerHTML = '';

                if (data.length === 0) {
                    grid.innerHTML = '<div style="grid-column: 1/-1; text-align:center; padding:50px; color:#94a3b8;"><i class="ri-inbox-line" style="font-size:3rem;"></i><p>Aucune commande pour le moment.</p></div>';
                    return;
                }

                data.forEach(cmd => {
                    let badgeClass, statusLabel;
                    switch (cmd.status) {
                        case 'completed':
                            badgeClass = 'badge-completed';
                            statusLabel = 'Livré';
                            break;
                        case 'cancelled':
                            badgeClass = 'badge-cancelled';
                            statusLabel = cmd.cancelled_by === 'client' ? 'Annulé (Client)' : 'Annulé (Admin)';
                            break;
                        default:
                            badgeClass = 'badge-pending';
                            statusLabel = 'En attente';
                    }
                    const date = new Date(cmd.date_commande).toLocaleDateString('fr-FR');

                    const card = document.createElement('div');
                    card.className = `order-card`;
                    card.onclick = () => ouvrirModal(cmd.id);

                    const adresseInfo = cmd.adresse_vocale
                        ? `<i class="ri-mic-fill" style="color:var(--danger)"></i> Commande vocale`
                        : `<i class="ri-map-pin-2-line"></i> ${cmd.quartier || 'N/A'}`;

                    card.innerHTML = `
                        <div class="card-header">
                            <span class="order-number">#${cmd.id}</span>
                            <span class="status-badge ${badgeClass}">${statusLabel}</span>
                        </div>
                        <div class="card-price">${parseInt(cmd.total).toLocaleString('fr-FR')} F</div>
                        <div class="card-info"><i class="ri-user-smile-line"></i> ${cmd.user_nom || 'Client invité'}</div>
                        <div class="card-info"><i class="ri-phone-fill"></i> ${cmd.telephone}</div>
                        <div class="card-info">${adresseInfo}</div>
                        <div class="card-info" style="margin-top:10px; font-size:0.8rem;"><i class="ri-calendar-event-line"></i> ${date}</div>
                    `;
                    grid.appendChild(card);
                });

            } catch (error) {
                grid.innerHTML = '<p style="color:red; padding:20px;">Erreur: ' + error.message + '</p>';
            }
        }

        function ouvrirModal(id) {
            const cmd = commandesActuelles.find(c => c.id == id);
            if (!cmd) return;
            commandeSelectionneeId = id;
            document.getElementById('modalTitle').textContent = `Commande #${cmd.id}`;
            document.getElementById('modalNomClient').textContent = cmd.user_nom || 'Client invité';
            document.getElementById('modalTel').textContent = cmd.telephone;

            const adresseContainer = document.getElementById('modalAdresseContainer');
            if (cmd.adresse_vocale) {
                adresseContainer.innerHTML = `
                    <p style="margin-bottom:8px;"><strong>Adresse vocale :</strong></p>
                    <audio controls src="../${cmd.adresse_vocale}" style="width: 100%; border-radius: 8px;"></audio>
                `;
            } else {
                adresseContainer.innerHTML = `<p><strong>Adresse:</strong> ${cmd.quartier || 'N/A'}, ${cmd.rue || ''}, Porte ${cmd.porte || ''}</p>`;
            }

            document.getElementById('modalTotal').textContent = parseInt(cmd.total).toLocaleString('fr-FR');
            const container = document.getElementById('modalProduits');
            container.innerHTML = '';
            cmd.items.forEach(item => {
                const div = document.createElement('div');
                div.className = 'product-item';
                div.innerHTML = `<span>${item.quantite}x ${item.product_nom}</span><span style="color:#1e293b; font-weight:700;">${(item.prix_unitaire * item.quantite).toLocaleString('fr-FR')} F</span>`;
                container.appendChild(div);
            });
            document.getElementById('detailModal').style.display = 'flex';
        }

        function fermerModal() { document.getElementById('detailModal').style.display = 'none'; }

        async function changerStatut(nouveauStatut) {
            if (!confirm("Changer le statut de cette commande ?")) return;
            try {
                const res = await fetch('../controllers/update_order_status.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ id: commandeSelectionneeId, status: nouveauStatut })
                });
                const data = await res.json();
                if(data.success) {
                    fermerModal();
                    chargerCommandes();
                }
            } catch (e) { alert("Erreur de connexion"); }
        }

        function imprimerFacture() {
            if (!commandeSelectionneeId) return;
            const cmd = commandesActuelles.find(c => c.id == commandeSelectionneeId);
            const printWindow = window.open('', '_blank');
            let itemsHtml = '';
            cmd.items.forEach(item => {
                itemsHtml += `<tr><td>${item.product_nom}</td><td>${item.quantite}</td><td>${item.prix_unitaire} F</td><td>${item.prix_unitaire * item.quantite} F</td></tr>`;
            });
            const content = `<html><head><style>body{font-family:'Inter', sans-serif;padding:40px;color:#1e293b} table{width:100%;border-collapse:collapse;margin-top:20px} th,td{border-bottom:1px solid #eee;padding:12px;text-align:left} th{background:#f8fafc;font-weight:700;color:#64748b;text-transform:uppercase;font-size:12px} .total{text-align:right;font-size:24px;font-weight:800;margin-top:40px;color:#3b82f6}</style></head><body><h1 style="margin-bottom:5px;">TJ Market</h1><p style="color:#64748b;margin-bottom:30px">Facture Officielle #${cmd.id}</p><p><strong>Client:</strong> ${cmd.user_nom || 'Client invité'}</p><p><strong>Téléphone:</strong> ${cmd.telephone}</p><table><thead><tr><th>Désignation</th><th>Qté</th><th>Prix Unit.</th><th>Sous-total</th></tr></thead><tbody>${itemsHtml}</tbody></table><div class="total">Total: ${parseInt(cmd.total).toLocaleString()} FCFA</div><p style="margin-top:50px;font-size:12px;color:#94a3b8;text-align:center">Merci de votre confiance sur TJ Market !</p><script>window.print()<\/script></body></html>`;
            printWindow.document.write(content);
            printWindow.document.close();
        }
    </script>
</body>
</html>
