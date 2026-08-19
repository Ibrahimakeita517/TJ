<?php
include '../includes/admin_auth.php';
$lang = include '../includes/lang_fr.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>TJ Market - Mon Profil Admin</title>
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

        .profile-container {
            max-width: 800px;
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .card {
            background: white;
            padding: 32px;
            border-radius: 24px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #f1f5f9;
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 24px;
            font-size: 1.25rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-light);
        }

        .form-group input {
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(255, 122, 0, 0.1);
        }

        .form-group input[readonly] {
            background-color: #f8fafc;
            cursor: not-allowed;
        }

        .password-input-wrapper {
            position: relative;
        }

        .password-input-wrapper i {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--text-light);
        }

        .btn-save {
            background: var(--accent);
            color: white;
            padding: 14px 28px;
            border-radius: 12px;
            border: none;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.2s;
            margin-top: 10px;
            width: fit-content;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(255, 122, 0, 0.3);
        }

        .btn-save:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        #message {
            padding: 16px;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            display: none;
        }

        #message.success {
            display: block;
            background: #ecfdf5;
            color: var(--success);
            border: 1px solid #d1fae5;
        }

        #message.error {
            display: block;
            background: #fef2f2;
            color: var(--danger);
            border: 1px solid #fee2e2;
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
            .btn-save { width: 100%; }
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
            <a href="manage_activity.php" class="menu-item"><i class="ri-history-line"></i> <span><?php echo $lang['activity_log']; ?></span></a>
            <a href="profile.php" class="menu-item active"><i class="ri-admin-line"></i> <span><?php echo $lang['admin_profile']; ?></span></a>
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
            <h1><?php echo $lang['admin_profile']; ?></h1>
        </header>

        <div class="profile-container">
            <div id="message"></div>

            <div class="card">
                <h2><i class="ri-user-settings-line" style="color: var(--accent)"></i> Informations Générales</h2>
                <form id="profileForm">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nom complet</label>
                            <input type="text" id="adminNom" required placeholder="Votre nom complet">
                        </div>
                        <div class="form-group">
                            <label>Numéro de téléphone (Identifiant)</label>
                            <input type="tel" id="adminTel" readonly title="Le numéro de téléphone ne peut pas être modifié">
                        </div>
                    </div>

                    <h2 style="margin-top: 32px;"><i class="ri-lock-password-line" style="color: var(--accent)"></i> Sécurité</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Mot de passe actuel</label>
                            <div class="password-input-wrapper">
                                <input type="password" id="currentPass" placeholder="Requis pour changer de mot de passe">
                                <i class="ri-eye-line" onclick="togglePass('currentPass')"></i>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Nouveau mot de passe</label>
                            <div class="password-input-wrapper">
                                <input type="password" id="newPass" placeholder="Laisser vide pour ne pas changer">
                                <i class="ri-eye-line" onclick="togglePass('newPass')"></i>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-save" id="btnSave">
                        <i class="ri-save-line"></i> Enregistrer les modifications
                    </button>
                </form>
            </div>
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

        function togglePass(id) {
            const input = document.getElementById(id);
            const icon = input.nextElementSibling;
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('ri-eye-line', 'ri-eye-off-line');
            } else {
                input.type = 'password';
                icon.classList.replace('ri-eye-off-line', 'ri-eye-line');
            }
        }

        function showMsg(text, type) {
            const msg = document.getElementById('message');
            msg.textContent = text;
            msg.className = type;
            setTimeout(() => { msg.style.display = 'none'; }, 5000);
        }

        document.addEventListener('DOMContentLoaded', async () => {
            // Charger les infos actuelles
            try {
                const res = await fetch('../api/get_profile.php');
                const data = await res.json();
                if (data.success) {
                    document.getElementById('adminNom').value = data.user.nom;
                    document.getElementById('adminTel').value = data.user.telephone;
                } else {
                    showMsg(data.message, 'error');
                }
            } catch (e) {
                console.error(e);
                showMsg('Erreur lors du chargement du profil', 'error');
            }

            // Gérer la soumission du formulaire
            document.getElementById('profileForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = document.getElementById('btnSave');
                btn.disabled = true;
                btn.innerHTML = '<i class="ri-loader-4-line ri-spin"></i> Enregistrement...';

                const payload = {
                    nom: document.getElementById('adminNom').value,
                    current_password: document.getElementById('currentPass').value,
                    new_password: document.getElementById('newPass').value
                };

                try {
                    const res = await fetch('../api/update_profile.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    const data = await res.json();

                    if (data.success) {
                        showMsg(data.message, 'success');
                        document.getElementById('currentPass').value = '';
                        document.getElementById('newPass').value = '';
                    } else {
                        showMsg(data.message, 'error');
                    }
                } catch (e) {
                    showMsg('Erreur réseau ou serveur', 'error');
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="ri-save-line"></i> Enregistrer les modifications';
                }
            });
        });
    </script>
</body>
</html>
