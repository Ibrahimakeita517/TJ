    <footer>
        <div class="footer-links">
            <div class="footer-column">
                <h3>Pour mieux nous connaître</h3>
                <ul>
                    <li><a href="about.php">À propos de TJ Market</a></li>
                    <li><a href="about.php#carrieres">Carrières</a></li>
                    <li><a href="about.php#engagement">Notre engagement</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Gagnez de l'argent</h3>
                <ul>
                    <li><a href="partner.php?type=vendeur">Vendez sur TJ Market</a></li>
                    <li><a href="partner.php?type=livreur">Devenez un partenaire de livraison</a></li>
                    <li><a href="partner.php?type=promotion">Faites la promotion de vos produits</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Besoin d'aide ?</h3>
                <ul>
                    <li><a href="contact.php">Nous contacter</a></li>
                    <li><a href="orders.php">Suivre vos commandes</a></li>
                    <li><a href="about.php#livraison">Tarifs et options de livraison</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Contact & Réseaux</h3>
                <ul class="footer-contact">
                    <li><i class="ri-phone-line"></i> <span>+223 83 22 16 96</span></li>
                    <li><i class="ri-mail-line"></i> <span>contact@tjmarket.com</span></li>
                </ul>
                <div class="footer-socials">
                  <a href="#" aria-label="Facebook"><i class="ri-facebook-fill"></i></a>
                  <a href="#" aria-label="Instagram"><i class="ri-instagram-line"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="logo-footer">TJ <i>Market</i></div>
            <p>&copy; 2024 TJ Market Bamako. Tous droits réservés.</p>
        </div>
    </footer>

    <!-- Bouton Retour en haut -->
    <button id="btn-back-to-top" title="Retour en haut">
      <i class="ri-arrow-up-line"></i>
    </button>

    <!-- Fenêtre Modale de Confirmation (OTP) -->
    <div id="otpModal" class="modal">
      <div class="modal-content">
        <h3><i class="ri-lock-password-line"></i> Confirmation de paiement</h3>
        <p>Un code de validation a été envoyé au <strong id="confirmTel"></strong>.</p>
        <p class="code-simulation">Code reçu (simulation) : <strong id="testCode" style="color: #d32f2f;"></strong></p>
        <input type="text" id="otpInput" placeholder="Entrez le code à 4 chiffres" maxlength="4">
        <button id="btn-verify-otp">Confirmer le paiement</button>
        <button id="btn-close-modal" class="btn-secondary">Annuler</button>
      </div>
    </div>

    <!-- 🔐 Fenêtre Modale d'Authentification (Login/Register) -->
    <div id="authModal" class="modal">
      <div class="modal-content" style="max-width: 450px;">
        <div style="text-align: right; margin-bottom: 10px;">
          <i class="ri-close-line" onclick="fermerAuthModal()" style="font-size: 1.5rem; cursor: pointer;"></i>
        </div>

        <div class="auth-tabs">
          <button id="tab-login" class="active" onclick="switchAuthTab('login')">Se connecter</button>
          <button id="tab-register" onclick="switchAuthTab('register')">S'inscrire</button>
        </div>

        <!-- Formulaire Connexion -->
        <form id="loginForm">
          <div class="form-group">
            <label>Numéro de téléphone</label>
            <input type="tel" id="loginTelephone" required placeholder="Votre numéro de téléphone">
          </div>
          <div class="form-group">
            <label>Mot de passe</label>
            <div class="password-wrapper">
              <input type="password" id="loginPassword" required placeholder="Votre mot de passe">
              <i class="ri-eye-line toggle-password" onclick="togglePassword('loginPassword')"></i>
            </div>
          </div>
          <a href="#" onclick="openResetPasswordModal()" class="forgot-password-link">Mot de passe oublié ?</a>
          <button type="submit" id="btn-login-submit">Connexion</button>
        </form>

        <!-- Formulaire Inscription -->
        <form id="registerForm" style="display: none;">
          <div class="form-group">
            <label>Nom complet</label>
            <input type="text" id="regNom" required placeholder="Votre nom">
          </div>
          <div class="form-group">
            <label>Numéro de téléphone</label>
            <input type="tel" id="regTelephone" required placeholder="Votre numéro de téléphone">
          </div>
          <div class="form-group">
            <label>Mot de passe</label>
            <div class="password-wrapper">
              <input type="password" id="regPassword" required placeholder="Créer un mot de passe">
              <i class="ri-eye-line toggle-password" onclick="togglePassword('regPassword')"></i>
            </div>
          </div>
          <button type="submit" id="btn-register-submit">Créer mon compte</button>
        </form>
      </div>
    </div>

    <!-- 🔑 Fenêtre Modale de Réinitialisation de Mot de Passe -->
    <div id="resetPasswordModal" class="modal">
      <div class="modal-content" style="max-width: 450px;">
        <div style="text-align: right; margin-bottom: 10px;">
          <i class="ri-close-line" onclick="closeResetPasswordModal()" style="font-size: 1.5rem; cursor: pointer;"></i>
        </div>

        <!-- Étape 1: Demander le numéro -->
        <div id="resetStep1">
          <h3>Réinitialiser le mot de passe</h3>
          <p>Entrez votre nom et numéro pour vérifier votre compte.</p>
          <form id="requestResetForm">
            <div class="form-group">
              <input type="text" id="resetNom" required placeholder="Votre nom d'utilisateur">
            </div>
            <div class="form-group">
              <input type="tel" id="resetTelephone" required placeholder="Votre numéro de téléphone">
            </div>
            <button type="submit">Envoyer le code</button>
          </form>
        </div>

        <!-- Étape 2: Entrer le code et le nouveau mdp -->
        <div id="resetStep2" style="display: none;">
          <h3>Vérifier le code</h3>
          <p>Un code de réinitialisation a été envoyé.</p>
          <form id="doResetForm">
            <div class="form-group"><input type="text" id="resetOtp" required placeholder="Code à 6 chiffres"></div>
            <div class="form-group"><input type="password" id="resetNewPassword" required placeholder="Nouveau mot de passe"></div>
            <button type="submit">Changer le mot de passe</button>
          </form>
        </div>

      </div>
    </div>

  <script src="script.js"></script>