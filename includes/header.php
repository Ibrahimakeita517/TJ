    <header>
      <div class="header-main-container">
        <!-- Ligne supérieure : Logo et Actions -->
        <div class="header-top-row">
          <a href="index.php" class="logo">TJ<span>Market</span></a>

          <div class="header-actions">
            <!-- Loupe mobile -->
            <div class="action-item mobile-search-trigger" id="mobile-search-toggle">
              <i class="ri-search-line"></i>
            </div>

            <!-- Compte Utilisateur -->
            <div class="action-item user-account" id="user-menu">
              <i class="ri-user-line"></i>
              <div class="action-text-wrapper">
                <span class="action-label">Mon Compte</span>
                <span id="user-name-display" class="action-value">Se connecter</span>
              </div>
            </div>

            <!-- Suivi Commandes (Desktop) -->
            <div class="action-item" id="history-link-desktop" onclick="location.href='orders.php'" style="display: none;">
              <i class="ri-history-line"></i>
              <div class="action-text-wrapper">
                <span class="action-label">Mes Commandes</span>
                <span class="action-value">Suivi</span>
              </div>
            </div>

            <!-- Déconnexion (Desktop) -->
            <div class="action-item" id="btn-logout" style="display: none; cursor: pointer;">
              <i class="ri-logout-box-r-line"></i>
              <div class="action-text-wrapper">
                <span class="action-label">Quitter</span>
                <span class="action-value">Déconnexion</span>
              </div>
            </div>

            <!-- Espace Admin (Desktop) -->
            <a href="views/admin.php" id="admin-link-desktop" class="action-item" style="display: none;">
              <i class="ri-shield-star-line"></i>
              <div class="action-text-wrapper">
                <span class="action-label">Administration</span>
                <span class="action-value">Tableau de bord</span>
              </div>
            </a>

            <!-- Panier -->
            <div class="action-item cart-item" id="header-cart-desktop" onclick="location.href='cart.php'">
              <div class="cart-icon-wrapper">
                <i class="ri-shopping-cart-line"></i>
                <span class="cart-badge" id="cart-counter-badge">0</span>
              </div>
              <div class="action-text-wrapper">
                <span class="action-label">Panier</span>
                <span class="cart-counter action-value" id="cart-counter-desktop">0 article(s)</span>
              </div>
            </div>

            <!-- Menu Hamburger Mobile -->
            <button id="btn-menu-mobile" class="hamburger-btn">
              <i class="ri-menu-line"></i>
            </button>
          </div>
        </div>

        <!-- Ligne de Recherche (Amazon/Alibaba style) -->
        <div class="header-search-row">
          <form class="search-container" id="searchForm" role="search">
            <div class="search-input-group">
              <i class="ri-search-line search-inner-icon"></i>
              <input type="search" id="searchInput" name="q" placeholder="Rechercher un produit, une marque ou une catégorie..." autocomplete="off">
            </div>
            <div id="searchSuggestions" class="search-suggestions"></div>
          </form>
        </div>
      </div>

      <!-- Menu Mobile (Caché par défaut) -->
      <div class="menu-overlay" id="menu-overlay"></div>
      <div class="nav-menu" id="nav-menu">
        <div class="mobile-menu-header" style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
            <h3 id="mobile-greeting" style="color: var(--primary-color);">Bienvenue</h3>
        </div>
        <a href="index.php" class="mobile-nav-link">
            <i class="ri-home-4-line"></i> <span>Accueil</span>
        </a>
        <a href="cart.php" class="mobile-nav-link">
            <i class="ri-shopping-cart-line"></i> <span>Mon Panier</span>
        </a>
        <a href="contact.php" class="mobile-nav-link">
            <i class="ri-customer-service-2-line"></i> <span>Contact</span>
        </a>
        <a href="about.php" class="mobile-nav-link">
            <i class="ri-information-line"></i> <span>À Propos</span>
        </a>
        <a href="orders.php" class="mobile-nav-link" id="history-link" style="display: none;">
          <i class="ri-history-line"></i> <span>Suivi Commandes</span>
        </a>
        <a href="profile.php" class="mobile-nav-link" id="profile-link-mobile" style="display: none;">
          <i class="ri-user-settings-line"></i> <span>Mon Profil</span>
        </a>
        <a href="views/admin.php" id="admin-link" style="display: none;" class="mobile-nav-link">
          <i class="ri-shield-star-line"></i> <span>Administration</span>
        </a>
        <a href="#" class="mobile-nav-link logout-btn" id="btn-logout-mobile" onclick="logout(); fermerMenuMobile(); return false;" style="display: none;">
          <i class="ri-logout-box-r-line"></i> <span>Déconnexion</span>
        </a>
      </div>

      <!-- Barre des Catégories -->
      <div class="categories-bar">
        <button class="btn-all-categories btn-filtre active" data-categorie="Tout">
          <i class="ri-grid-fill"></i> <span>Toutes les catégories</span>
        </button>
        <div class="categories-scroll">
          <button class="btn-filtre" data-categorie="alimentation">Alimentation</button>
          <button class="btn-filtre" data-categorie="sante">Santé</button>
          <button class="btn-filtre" data-categorie="beaute">Beauté</button>
          <button class="btn-filtre" data-categorie="vetement">Mode</button>
          <button class="btn-filtre" data-categorie="electronique">Électronique</button>
          <button class="btn-filtre" data-categorie="electromenager">Électroménager</button>
          <button class="btn-filtre" data-categorie="maison">Maison</button>
          <button class="btn-filtre" data-categorie="accessoire">Accessoires</button>
          <button class="btn-filtre" data-categorie="sports">Sports</button>
          <button class="btn-filtre" data-categorie="bricolage">Brico</button>
          <button class="btn-filtre" data-categorie="decoration">Déco</button>
        </div>
      </div>
    </header>