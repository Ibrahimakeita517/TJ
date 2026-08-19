<?php
include '../includes/admin_auth.php';
$lang = include '../includes/lang_fr.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>TJ Market - Gestion des Produits</title>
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

        /* --- CONTENU PRINCIPAL --- */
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

        .header-actions { display: flex; gap: 12px; align-items: center; flex-grow: 1; justify-content: flex-end; }

        .search-box { position: relative; width: 100%; max-width: 350px; }
        .search-box i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-light); font-size: 1.2rem; }
        .search-box input {
            width: 100%; padding: 12px 16px 12px 48px;
            border: 1px solid #e2e8f0; border-radius: 12px;
            background: white; outline: none; transition: all 0.2s;
            font-family: inherit; font-size: 0.95rem;
        }
        .search-box input:focus { border-color: var(--accent); box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }

        .btn-primary {
            background: var(--accent); color: white; padding: 12px 20px;
            border-radius: 12px; text-decoration: none; font-weight: 700;
            display: flex; align-items: center; gap: 8px; transition: all 0.2s;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.2);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3); }

        /* --- TABLE / CARD SYSTEM --- */
        .table-card {
            background: white; border-radius: 20px; border: 1px solid #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            overflow-x: auto; /* Permet le scroll horizontal sur le tableau si besoin */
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

        .prod-info { display: flex; align-items: center; gap: 16px; }
        .prod-img { width: 50px; height: 50px; border-radius: 12px; object-fit: cover; border: 1px solid #f1f5f9; background: white; }
        .prod-name { font-weight: 700; color: #1e293b; font-size: 0.95rem; }
        .prod-id { font-size: 0.75rem; color: var(--text-light); }

        .cat-badge {
            display: inline-flex; align-items: center; padding: 4px 12px;
            border-radius: 8px; font-size: 0.75rem; font-weight: 700;
            background: #eff6ff; color: var(--accent); text-transform: capitalize;
        }

        .price-tag { font-weight: 800; color: #0f172a; font-size: 1rem; }

        .actions { display: flex; gap: 8px; justify-content: flex-end; }
        .btn-action {
            width: 38px; height: 38px; border-radius: 10px; border: none;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.2s; font-size: 1.1rem;
        }
        .btn-edit { background: #f0f9ff; color: var(--info); }
        .btn-edit:hover { background: var(--info); color: white; }
        .btn-delete { background: #fef2f2; color: var(--danger); }
        .btn-delete:hover { background: var(--danger); color: white; }

        /* --- RESPONSIVE LOGIC --- */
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
            .header-actions { width: 100%; flex-direction: column; }
            .search-box { max-width: none; }
            .btn-primary { width: 100%; justify-content: center; }

            /* Grid transformation for mobile */
            thead { display: none; }
            table, tbody, tr, td { display: block; width: 100%; box-sizing: border-box; }
            tr {
                padding: 16px; border-bottom: 8px solid #f1f5f9;
                position: relative; background: white;
            }
            td { border: none; padding: 8px 0; text-align: left; }

            .prod-info { margin-bottom: 8px; }
            .cat-badge { margin-top: 4px; }
            .price-tag { font-size: 1.2rem; }

            .actions {
                position: absolute; top: 16px; right: 16px;
                flex-direction: column; gap: 10px;
            }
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
            <a href="manage_products.php" class="menu-item active"><i class="ri-box-3-line"></i> <span><?php echo $lang['products']; ?></span></a>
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
            <h1><?php echo $lang['manage_products']; ?></h1>
            <div class="header-actions">
                <div class="search-box">
                    <i class="ri-search-2-line"></i>
                    <input type="text" id="productSearchInput" onkeyup="searchProducts()" placeholder="<?php echo $lang['search']; ?>...">
                </div>
                <a href="add_product_view.php" class="btn-primary"><i class="ri-add-line"></i> <?php echo $lang['add_product']; ?></a>
            </div>
        </header>

        <div class="table-card">
            <table class="product-table">
                <thead>
                    <tr>
                        <th><?php echo $lang['name']; ?></th>
                        <th><?php echo $lang['price']; ?> (FCFA)</th>
                        <th><?php echo $lang['category']; ?></th>
                        <th style="text-align: right;"><?php echo $lang['actions']; ?></th>
                    </tr>
                </thead>
                <tbody id="productListBody">
                    <!-- Chargement dynamique via JS -->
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

        document.addEventListener('DOMContentLoaded', loadProducts);

        async function loadProducts() {
            const tbody = document.getElementById('productListBody');
            tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding:60px;"><i class="ri-loader-4-line ri-spin" style="font-size:2.5rem; color:var(--accent);"></i><p style="margin-top:10px; color:var(--text-light);">Chargement du catalogue...</p></td></tr>';

            try {
                const response = await fetch('../api/get_products.php');
                const products = await response.json();

                tbody.innerHTML = '';
                if (products.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding:60px;">Aucun produit trouvé.</td></tr>';
                    return;
                }

                products.forEach(p => {
                    const tr = document.createElement('tr');
                    tr.setAttribute('data-product-id', p.id);

                    // Correction robuste du chemin de l'image
                    let imagePath = p.image;
                    if (imagePath && !imagePath.startsWith('http')) {
                        // Nettoyer les éventuels slashes au début
                        if (imagePath.startsWith('/')) imagePath = imagePath.substring(1);

                        // Si le chemin commence par "img/", on ajoute "../" car on est dans le dossier "views/"
                        if (imagePath.startsWith('img/')) {
                            imagePath = '../' + imagePath;
                        }
                        // Si c'est juste un nom de fichier, on suppose qu'il est dans ../img/
                        else if (!imagePath.startsWith('../')) {
                            imagePath = '../img/' + imagePath;
                        }
                    }

                    tr.innerHTML = `
                        <td>
                            <div class="prod-info">
                                <img src="${imagePath}" class="prod-img" onerror="this.src='https://placehold.co/100x100?text=TJ+Market'">
                                <div>
                                    <div class="prod-name">${p.nom}</div>
                                    <div class="prod-id">Réf: #SG-${p.id.toString().padStart(4, '0')}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="price-tag">${parseInt(p.prix).toLocaleString('fr-FR')} F</div>
                        </td>
                        <td>
                            <span class="cat-badge"><i class="ri-bookmark-fill" style="margin-right:5px; font-size:0.6rem;"></i> ${p.categorie}</span>
                        </td>
                        <td>
                            <div class="actions">
                                <button class="btn-action btn-edit" onclick="editProduct(${p.id})" title="Modifier">
                                    <i class="ri-edit-line"></i>
                                </button>
                                <button class="btn-action btn-delete" onclick="deleteProduct(${p.id})" title="Supprimer">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </div>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            } catch (error) {
                tbody.innerHTML = `<tr><td colspan="4" style="color:var(--danger); text-align:center; padding:40px;">Erreur réseau : ${error.message}</td></tr>`;
            }
        }

        function searchProducts() {
            const filter = document.getElementById('productSearchInput').value.toLowerCase();
            const rows = document.getElementById('productListBody').getElementsByTagName('tr');

            for (let row of rows) {
                const name = row.querySelector('.prod-name')?.textContent.toLowerCase() || "";
                const cat = row.querySelector('.cat-badge')?.textContent.toLowerCase() || "";
                row.style.display = (name.includes(filter) || cat.includes(filter)) ? "" : "none";
            }
        }

        function editProduct(id) { window.location.href = `edit_product.php?id=${id}`; }

        async function deleteProduct(id) {
            if (!confirm('🚨 Souhaitez-vous vraiment supprimer ce produit ?')) return;

            try {
                const response = await fetch('../controllers/delete_product.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                });
                const result = await response.json();

                if (result.success) {
                    const row = document.querySelector(`tr[data-product-id="${id}"]`);
                    row.style.transition = "all 0.3s ease";
                    row.style.opacity = "0";
                    row.style.transform = "translateX(20px)";
                    setTimeout(() => row.remove(), 300);
                } else {
                    alert('Erreur: ' + result.message);
                }
            } catch (error) {
                alert('Erreur technique: ' + error.message);
            }
        }
    </script>
</body>
</html>
