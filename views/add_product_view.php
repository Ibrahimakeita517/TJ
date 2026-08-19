<?php
include '../includes/admin_auth.php';
$lang = include '../includes/lang_fr.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo $lang['app_name']; ?> - <?php echo $lang['add_product']; ?></title>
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
            --sidebar-width: 260px;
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

        /* --- MAIN CONTENT --- */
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
        header { display: flex; justify-content: space-between; align-items: center; }
        header h1 { font-size: 1.85rem; font-weight: 800; margin: 0; color: #0f172a; letter-spacing: -0.5px; }

        .btn-back {
            text-decoration: none;
            color: var(--text-light);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 10px;
            transition: all 0.2s;
            background: white;
            border: 1px solid #e2e8f0;
        }
        .btn-back:hover { color: var(--accent); border-color: var(--accent); background: #f0f9ff; }

        .form-card {
            background: var(--white);
            padding: 32px;
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            max-width: 900px;
            border: 1px solid #f1f5f9;
        }

        .form-section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin: 24px 0 16px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-section-title:first-child { margin-top: 0; }
        .form-section-title i { color: var(--accent); }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group { margin-bottom: 20px; }
        .form-group.full-width { grid-column: span 2; }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 1.1rem;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 16px;
            padding-left: 42px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            box-sizing: border-box;
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.2s;
            background-color: #f8fafc;
            color: var(--text);
        }
        textarea { padding-left: 16px; }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--accent);
            background-color: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        input[type="file"] { padding: 8px; padding-left: 42px; cursor: pointer; }

        .btn-submit {
            background: var(--accent);
            color: white;
            padding: 16px 24px;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 700;
            width: 100%;
            transition: all 0.3s;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.2);
        }

        .btn-submit:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3);
        }

        #responseMessage {
            margin-top: 20px;
            padding: 16px;
            border-radius: 12px;
            display: none;
            font-weight: 600;
            text-align: center;
        }
        .success { background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .error { background-color: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        .type-select-container {
            background: #eff6ff; padding: 15px; border-radius: 16px; border: 1px solid rgba(59, 130, 246, 0.1);
            margin-bottom: 24px;
        }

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
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full-width { grid-column: span 1; }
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
            <i class="ri-flashlight-fill"></i> <span>TJ Market</span>
        </div>

        <div class="menu-group">
            <div class="menu-label"><?php echo $lang['dashboard']; ?></div>
            <a href="admin.php" class="menu-item"><i class="ri-dashboard-3-line"></i> <span><?php echo $lang['dashboard']; ?></span></a>
            <a href="manage_orders.php" class="menu-item"><i class="ri-shopping-bag-3-line"></i> <span><?php echo $lang['orders']; ?></span></a>
            <a href="manage_products.php" class="menu-item"><i class="ri-box-3-line"></i> <span><?php echo $lang['products']; ?></span></a>
            <a href="manage_users.php" class="menu-item"><i class="ri-user-settings-line"></i> <span><?php echo $lang['clients']; ?></span></a>
            <a href="manage_partners.php" class="menu-item"><i class="ri-hand-heart-line"></i> <span><?php echo $lang['partners']; ?></span></a>
            <a href="manage_support.php" class="menu-item"><i class="ri-customer-service-2-line"></i> <span><?php echo $lang['customer_support']; ?></span></a>
            <a href="manage_activity.php" class="menu-item"><i class="ri-history-line"></i> <span><?php echo $lang['activity_log']; ?></span></a>
            <a href="profile.php" class="menu-item"><i class="ri-admin-line"></i> <span><?php echo $lang['admin_profile']; ?></span></a>
        </div>

        <div class="menu-group">
            <div class="menu-label"><?php echo $lang['add']; ?></div>
            <a href="add_product_view.php" class="menu-item active"><i class="ri-add-circle-line"></i> <span><?php echo $lang['add']; ?></span></a>
            <a href="../index.html" class="menu-item"><i class="ri-store-2-line"></i> <span><?php echo $lang['shop']; ?></span></a>
        </div>

        <a href="../api/logout.php" class="menu-item" style="margin-top: auto; color: #f87171;"><i class="ri-logout-circle-r-line"></i> <span><?php echo $lang['logout']; ?></span></a>
    </nav>

    <main class="main-content">
        <header>
            <h1><?php echo $lang['new_product']; ?></h1>
            <a href="manage_products.php" class="btn-back">
                <i class="ri-arrow-left-line"></i> <?php echo $lang['catalogue']; ?>
            </a>
        </header>

        <div class="form-card">
            <div class="type-select-container">
                <label><i class="ri-list-settings-line"></i> <?php echo $lang['product_type']; ?></label>
                <select id="product_mode" onchange="toggleFields()" style="margin-top:8px; padding-left:16px;">
                    <option value="alimentation">🍎 <?php echo $lang['food_type']; ?></option>
                    <option value="divers">📦 <?php echo $lang['misc_type']; ?></option>
                </select>
            </div>

            <form id="addProductForm" enctype="multipart/form-data">
                <div class="form-section-title"><i class="ri-information-line"></i> <?php echo $lang['basic_info']; ?></div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="categorie"><?php echo $lang['shop_category']; ?></label>
                        <div class="input-wrapper">
                            <i class="ri-bookmark-3-line"></i>
                            <select name="categorie_principale" required>
                                <option value="alimentation"><?php echo $lang['cat_alimentation']; ?></option>
                                <option value="sante"><?php echo $lang['cat_sante']; ?></option>
                                <option value="beaute"><?php echo $lang['cat_beaute']; ?></option>
                                <option value="accessoire"><?php echo $lang['cat_accessoires']; ?></option>
                                <option value="vetement"><?php echo $lang['cat_mode']; ?></option>
                                <option value="electronique"><?php echo $lang['cat_electronique']; ?></option>
                                <option value="electromenager"><?php echo $lang['cat_electromenager']; ?></option>
                                <option value="maison"><?php echo $lang['cat_maison']; ?></option>
                                <option value="decoration"><?php echo $lang['cat_decoration']; ?></option>
                                <option value="sports"><?php echo $lang['cat_sports']; ?></option>
                                <option value="bricolage"><?php echo $lang['cat_bricolage']; ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label><?php echo $lang['tag_subcat']; ?></label>
                        <div class="input-wrapper">
                            <i class="ri-price-tag-3-line"></i>
                            <input type="text" name="sous_categorie" placeholder="Ex: Céréales, Smartphones...">
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label><?php echo $lang['product_name']; ?></label>
                        <div class="input-wrapper">
                            <i class="ri-shopping-bag-2-line"></i>
                            <input type="text" name="nom" placeholder="Ex: Riz Basmati 5kg" required>
                        </div>
                    </div>

                    <div id="alimentaire-fields" class="form-grid full-width" style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                        <div class="form-group">
                            <label><?php echo $lang['weight_quantity']; ?></label>
                            <div class="input-wrapper">
                                <i class="ri-scales-3-line"></i>
                                <input type="number" step="0.01" name="poids" placeholder="Ex: 5">
                            </div>
                        </div>
                        <div class="form-group">
                            <label><?php echo $lang['unit']; ?> (kg, L, g, ml)</label>
                            <div class="input-wrapper">
                                <i class="ri-compasses-2-line"></i>
                                <input type="text" name="unite_poids" placeholder="Ex: kg">
                            </div>
                        </div>
                    </div>

                    <div id="divers-fields" class="form-group full-width" style="display:none;">
                        <label><?php echo $lang['brand']; ?></label>
                        <div class="input-wrapper">
                            <i class="ri-focus-3-line"></i>
                            <input type="text" name="marque" placeholder="Ex: Samsung, Nike...">
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label><?php echo $lang['detailed_description']; ?></label>
                        <textarea name="description" rows="4" placeholder="Points forts, caractéristiques techniques..."></textarea>
                    </div>

                    <div class="form-group">
                        <label><?php echo $lang['price']; ?> (FCFA)</label>
                        <div class="input-wrapper">
                            <i class="ri-money-cfa-circle-line"></i>
                            <input type="number" name="prix" placeholder="Ex: 22500" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label><?php echo $lang['promo_percent']; ?></label>
                        <div class="input-wrapper">
                            <i class="ri-percent-line"></i>
                            <input type="number" name="promo" placeholder="Badge (ex: 10)">
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label><?php echo $lang['image']; ?></label>
                        <div class="input-wrapper">
                            <i class="ri-image-add-line"></i>
                            <input type="file" name="image" accept="image/*" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="ri-add-line"></i> <?php echo $lang['create_product']; ?>
                </button>
            </form>
            <div id="responseMessage"></div>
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

        function toggleFields() {
            const mode = document.getElementById('product_mode').value;
            const alim = document.getElementById('alimentaire-fields');
            const div = document.getElementById('divers-fields');

            if (mode === 'alimentation') {
                alim.style.display = 'grid';
                div.style.display = 'none';
            } else {
                alim.style.display = 'none';
                div.style.display = 'block';
            }
        }

        document.getElementById('addProductForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const msg = document.getElementById('responseMessage');
            const btn = e.target.querySelector('button');

            msg.style.display = 'block';
            msg.className = '';
            msg.innerHTML = `<i class="ri-loader-4-line ri-spin"></i> <?php echo $lang['creating_product']; ?>`;
            btn.disabled = true;

            const formData = new FormData(e.target);
            try {
                const res = await fetch('../controllers/add_product.php', { method: 'POST', body: formData });
                const data = await res.json();
                if (data.success) {
                    msg.className = 'success';
                    msg.innerHTML = `<i class="ri-checkbox-circle-line"></i> \${data.message}`;
                    e.target.reset();
                    setTimeout(() => window.location.href = 'manage_products.php', 1500);
                } else {
                    msg.className = 'error';
                    msg.innerHTML = `<i class="ri-error-warning-line"></i> \${data.message}`;
                    btn.disabled = false;
                }
            } catch (err) {
                msg.className = 'error';
                msg.innerHTML = `<i class="ri-error-warning-line"></i> <?php echo $lang['network_error']; ?>`;
                btn.disabled = false;
            }
        });
    </script>
</body>
</html>
