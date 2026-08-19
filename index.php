<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/head.php'; ?>
<body>
  <div class="container">
    <?php include 'includes/header.php'; ?>

    <main>
      <div class="contenu-principal">
        <div id="listeProduits" class="grid-produits"></div>

        <div id="detailProduit" class="detail-container" style="display: none;">
          <button onclick="fermerPageDetail()" class="btn-retour"><i class="ri-arrow-left-line"></i> Retour aux résultats</button>
          <div class="detail-content">
            <div class="detail-image-section">
              <div id="zoomContainer" class="zoom-container">
                <img id="detailImg" src="" alt="">
              </div>
            </div>
            <div class="detail-info-section">
              <span id="detailCategorie" class="detail-category-tag"></span>
              <h2 id="detailNom"></h2>
              <div class="detail-prix-container">
                <div id="detailPrix"></div>
                <div id="detailPromoBadge" class="badge-promo-detail" style="display: none;"></div>
              </div>
              <div class="detail-meta">
                <p id="detailMarqueContainer" style="display: none;"><i class="ri-bookmark-3-line"></i> Marque : <strong id="detailMarque"></strong></p>
                <p id="detailPoids" style="display: none;"><i class="ri-scales-3-line"></i> Poids : <strong id="detailPoidsValeur"></strong></p>
                <p id="detailVerifiedContainer" class="verified-badge" style="margin-top: 10px; font-weight: 500;">
                  <i class="ri-checkbox-circle-fill"></i> Verified • <span id="detailVerifiedTime">1 an</span>
                </p>
                <p><i class="ri-truck-line"></i> Livraison : <span style="color:var(--success); font-weight:600;">Disponible (24h-48h)</span></p>
              </div>
              <h3 class="detail-section-titre">À propos de ce produit</h3>
              <p class="description" id="detailDescription"></p>
              <button id="btn-ajout-detail" class="btn-main-action">
                <i class="ri-shopping-cart-2-line"></i> Ajouter au panier
              </button>
            </div>
          </div>
        </div>
      </div>
    </main>

    <?php include 'includes/footer.php'; ?>
  </div>
</body>
</html>