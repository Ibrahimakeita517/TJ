<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/head.php'; ?>
<body>
  <div class="container">
    <?php include 'includes/header.php'; ?>

    <main>
      <div class="contenu-principal">
        <div id="checkoutPage" class="checkout-container content-page">
          <h2><i class="ri-secure-payment-line"></i> Finaliser votre commande</h2>

          <div class="checkout-layout">
            <!-- Récapitulatif -->
            <div class="checkout-summary-card">
              <h3><i class="ri-file-list-3-line"></i> Récapitulatif</h3>
              <div class="summary-items">
                <ul id="listePanierCheckout"></ul>
              </div>
              <div class="summary-footer">
                <div class="total-row">
                  <span>Total à payer</span>
                  <span id="totalCheckout" class="total-price">0</span>
                </div>
                <div class="currency">FCFA</div>
              </div>
            </div>

            <!-- Formulaire -->
            <div class="checkout-form-card">
              <section class="checkout-section">
                <h3><i class="ri-map-pin-2-line"></i> Adresse de Livraison</h3>

                <!-- Choix du mode d'adresse -->
                <div class="form-group address-mode-selector">
                    <label>Comment voulez-vous indiquer votre adresse ?</label>
                    <div class="address-mode-options">
                        <label class="mode-option">
                            <input type="radio" name="address_mode" value="form" checked>
                            <div class="mode-box">
                                <i class="ri-edit-2-line"></i>
                                <span>Formulaire</span>
                            </div>
                        </label>
                        <label class="mode-option">
                            <input type="radio" name="address_mode" value="vocal">
                            <div class="mode-box">
                                <i class="ri-mic-line"></i>
                                <span>Description Vocale</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Champs pour le formulaire classique -->
                <div id="address-form-fields" class="form-row">
                    <div class="form-group">
                        <label for="quartier">Quartier</label>
                        <div class="input-icon-wrapper">
                            <i class="ri-building-line"></i>
                            <input type="text" id="quartier" name="quartier" placeholder="Ex: Badalabougou">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="rue">Rue</label>
                        <div class="input-icon-wrapper">
                            <i class="ri-road-map-line"></i>
                            <input type="text" id="rue" name="rue" placeholder="Ex: Rue 123">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="porte">Porte</label>
                        <div class="input-icon-wrapper">
                            <i class="ri-door-line"></i>
                            <input type="text" id="porte" name="porte" placeholder="Ex: Porte 456">
                        </div>
                    </div>
                </div>

                <!-- Champ pour la description vocale -->
                <div id="address-vocal-field" style="display: none;">
                   <div class="vocal-record-container">
                       <p class="vocal-instruction">Décrivez votre adresse à haute voix (quartier, points de repère...).</p>
                       <button type="button" id="btn-record-address" class="btn-record">
                           <i class="ri-mic-line"></i>
                           <span>Appuyez pour enregistrer</span>
                       </button>
                       <div id="record-status" class="record-status"></div>
                       <audio id="audio-playback" controls style="display: none; width: 100%; margin-top: 15px;"></audio>
                   </div>
                </div>

                <div class="form-group">
                    <label for="telephone">Numéro de téléphone (pour le livreur)</label>
                    <div class="input-icon-wrapper">
                        <i class="ri-phone-line"></i>
                        <input type="tel" id="telephone" name="telephone" placeholder="Ex: 76000000">
                    </div>
                </div>
              </section>

              <section class="checkout-section">
                <h3><i class="ri-wallet-3-line"></i> Mode de Paiement</h3>
                <div class="payment-options-grid">
                  <label class="payment-card">
                    <input type="radio" name="paiement" value="livraison" checked>
                    <div class="payment-card-content">
                        <i class="ri-hand-coin-line"></i>
                        <div class="payment-info">
                            <span class="payment-title">À la livraison</span>
                            <span class="payment-desc">Espèces ou Mobile Money</span>
                        </div>
                        <i class="ri-checkbox-circle-fill check-icon"></i>
                    </div>
                  </label>
                  <label class="payment-card">
                    <input type="radio" name="paiement" value="retrait">
                    <div class="payment-card-content">
                        <i class="ri-store-2-line"></i>
                        <div class="payment-info">
                            <span class="payment-title">Au retrait</span>
                            <span class="payment-desc">En magasin (Bamako)</span>
                        </div>
                        <i class="ri-checkbox-circle-fill check-icon"></i>
                    </div>
                  </label>
                </div>
              </section>

              <button id="btn-valider" class="btn-checkout-confirm">
                <i class="ri-check-double-line"></i> Confirmer la commande
              </button>
              <div id="confirmationMessage"></div>
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 20px;">
            <button onclick="location.href='cart.php'" class="btn-checkout-back" style="margin-top: 0;">
              <i class="ri-arrow-left-s-line"></i> Modifier mon panier
            </button>
            <button onclick="location.href='index.php'" class="btn-retour" style="margin-top: 0;">
              <i class="ri-store-2-line"></i> Retour à la boutique
            </button>
          </div>
        </div>
      </div>
    </main>

    <?php include 'includes/footer.php'; ?>
  </div>
</body>
</html>