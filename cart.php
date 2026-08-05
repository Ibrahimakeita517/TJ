<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/head.php'; ?>
<body>
  <div class="container">
    <?php include 'includes/header.php'; ?>

    <main>
      <div class="contenu-principal">
        <div id="cartPage" class="cart-container content-page">
          <h2><i class="ri-shopping-cart-2-line"></i> Mon Panier</h2>
          <div id="panierContent">
            <ul id="listePanier"></ul>
            <div class="panier-actions">
              <p class="total">Total : <span id="total">0</span> FCFA</p>
              <button id="btn-vider-panier" class="btn-secondary">Vider le panier</button>
              <button id="btn-go-checkout" class="btn-main-action" onclick="ouvrirPageCheckout(); return false;">Passer à la caisse</button>
            </div>
          </div>
          <button onclick="location.href='index.php'" class="btn-retour"><i class="ri-arrow-left-line"></i> Retour à la boutique</button>
        </div>
      </div>
    </main>

    <?php include 'includes/footer.php'; ?>
  </div>
</body>
</html>