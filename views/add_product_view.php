<?php include '../includes/admin_auth.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>TJ Market - Ajouter un Produit</title>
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
            width: 100%;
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
            height: 100vh;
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

        /* --- MAIN CONTENT --- */
        .main-content {
            flex: 1;
            padding: 32px;
            display: flex;
            flex-direction: column;
            gap: 28px;
            height: 100vh;
            overflow-y: auto;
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
            body { display: block; overflow: auto; height: auto; }
            .sidebar { width: 100%; height: auto; position: relative; padding: 15px; }
            .main-content { padding: 20px; height: auto; overflow: visible; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full-width { grid-column: span 1; }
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
            <a href="manage_users.php" class="menu-item"><i class="ri-user-settings-line"></i> <span>Clients</span></a>
        </div>

        <div class="menu-group">
            <div class="menu-label">Outils</div>
            <a href="add_product_view.php" class="menu-item active"><i class="ri-add-circle-line"></i> <span>Ajouter</span></a>
            <a href="../index.html" class="menu-item"><i class="ri-store-2-line"></i> <span>La Boutique</span></a>
        </div>

        <a href="../api/logout.php" class="menu-item" style="margin-top: auto; color: #f87171;"><i class="ri-logout-circle-r-line"></i> <span>Déconnexion</span></a>
    </nav>

    <main class="main-content">
        <header>
            <h1>Nouveau Produit</h1>
            <a href="manage_products.php" class="btn-back">
                <i class="ri-arrow-left-line"></i> Catalogue
            </a>
        </header>

        <div class="form-card">
            <div class="type-select-container">
                <label><i class="ri-list-settings-line"></i> Type de produit</label>
                <select id="product_mode" onchange="toggleFields()" style="margin-top:8px; padding-left:16px;">
                    <option value="alimentation">🍎 Alimentaire (Poids/Unité)</option>
                    <option value="divers">📦 Divers (Marque/Modèle)</option>
                </select>
            </div>

            <form id="addProductForm" enctype="multipart/form-data">
                <div class="form-section-title"><i class="ri-information-line"></i> Informations de base</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="categorie">Catégorie Boutique</label>
                        <div class="input-wrapper">
                            <i class="ri-bookmark-3-line"></i>
                            <select name="categorie_principale" required>
                                <option value="alimentation">Alimentation</option>
                                <option value="sante">Santé</option>
                                <option value="beaute">Beauté</option>
                                <option value="accessoire">Accessoires</option>
                                <option value="vetement">Mode</option>
                                <option value="electronique">Électronique</option>
                                <option value="electromenager">Électroménager</option>
                                <option value="maison">Maison</option>
                                <option value="decoration">Déco</option>
                                <option value="sports">Sports</option>
                                <option value="bricolage">Brico</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Tag / Sous-catégorie</label>
                        <div class="input-wrapper">
                            <i class="ri-price-tag-3-line"></i>
                            <input type="text" name="sous_categorie" placeholder="Ex: Céréales, Smartphones...">
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label>Nom du produit</label>
                        <div class="input-wrapper">
                            <i class="ri-shopping-bag-2-line"></i>
                            <input type="text" name="nom" placeholder="Ex: Riz Basmati 5kg" required>
                        </div>
                    </div>

                    <div id="alimentaire-fields" class="form-grid full-width" style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                        <div class="form-group">
                            <label>Poids / Quantité</label>
                            <div class="input-wrapper">
                                <i class="ri-scales-3-line"></i>
                                <input type="number" step="0.01" name="poids" placeholder="Ex: 5">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Unité (kg, L, g, ml)</label>
                            <div class="input-wrapper">
                                <i class="ri-compasses-2-line"></i>
                                <input type="text" name="unite_poids" placeholder="Ex: kg">
                            </div>
                        </div>
                    </div>

                    <div id="divers-fields" class="form-group full-width" style="display:none;">
                        <label>Marque</label>
                        <div class="input-wrapper">
                            <i class="ri-focus-3-line"></i>
                            <input type="text" name="marque" placeholder="Ex: Samsung, Nike...">
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label>Description détaillée</label>
                        <textarea name="description" rows="4" placeholder="Points forts, caractéristiques techniques..."></textarea>
                    </div>

                    <div class="form-group">
                        <label>Prix (FCFA)</label>
                        <div class="input-wrapper">
                            <i class="ri-money-cfa-circle-line"></i>
                            <input type="number" name="prix" placeholder="Ex: 22500" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Promotion (%)</label>
                        <div class="input-wrapper">
                            <i class="ri-percent-line"></i>
                            <input type="number" name="promo" placeholder="Badge (ex: 10)">
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label>Image du produit</label>
                        <div class="input-wrapper">
                            <i class="ri-image-add-line"></i>
                            <input type="file" name="image" accept="image/*" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="ri-add-line"></i> Créer le produit
                </button>
            </form>
            <div id="responseMessage"></div>
        </div>
    </main>

    <script>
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
            msg.innerHTML = '<i class="ri-loader-4-line ri-spin"></i> Création du produit...';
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
                msg.innerHTML = `<i class="ri-error-warning-line"></i> Erreur réseau`;
                btn.disabled = false;
            }
        });
    </script>
</body>
</html>
