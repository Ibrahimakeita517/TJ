<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/head.php'; ?>
<body>
  <div class="container">
    <?php include 'includes/header.php'; ?>

    <main>
      <div class="contenu-principal">
        <div id="profilPage" class="profil-container content-page">
          <div class="profil-header-modern">
            <div class="profil-avatar">
              <i class="ri-user-fill"></i>
            </div>
            <div class="profil-intro">
              <h2>Mon Profil</h2>
              <p>Gérez vos informations personnelles et la sécurité de votre compte</p>
            </div>
          </div>

          <div class="profil-grid-modern">
            <!-- Section Informations Générales -->
            <div class="profil-section-card">
              <h3><i class="ri-information-line"></i> Informations Générales</h3>
              <div class="profil-form-body">
                <div class="form-group">
                    <label><i class="ri-user-3-line"></i> Nom complet</label>
                    <input type="text" id="profilNom" placeholder="Votre nom complet">
                </div>
                <div class="form-group">
                    <label><i class="ri-phone-line"></i> Numéro de téléphone</label>
                    <div class="input-lock-wrapper">
                        <input type="tel" id="profilTelephone" readonly>
                        <i class="ri-lock-2-line lock-icon"></i>
                    </div>
                    <small class="helper-text">Le numéro de téléphone est lié à votre compte et ne peut être modifié.</small>
                </div>
              </div>
            </div>

            <!-- Section Sécurité -->
            <div class="profil-section-card">
              <h3><i class="ri-shield-keyhole-line"></i> Sécurité & Mot de passe</h3>
              <div class="profil-form-body">
                <div class="form-group">
                    <label>Mot de passe actuel</label>
                    <div class="password-wrapper-modern">
                        <i class="ri-lock-password-line input-icon"></i>
                        <input type="password" id="profilOldPass" placeholder="Requis pour toute modification">
                        <i class="ri-eye-line toggle-password" onclick="togglePassword('profilOldPass')"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label>Nouveau mot de passe</label>
                    <div class="password-wrapper-modern">
                        <i class="ri-key-2-line input-icon"></i>
                        <input type="password" id="profilNewPass" placeholder="Laisser vide si inchangé">
                        <i class="ri-eye-line toggle-password" onclick="togglePassword('profilNewPass')"></i>
                    </div>
                </div>
              </div>
            </div>
          </div>

          <div class="profil-actions-modern">
            <button id="btn-save-profil" class="btn-primary-modern">
              <i class="ri-save-3-line"></i> Enregistrer les modifications
            </button>
          </div>

          <button onclick="location.href='index.php'" class="btn-retour"><i class="ri-arrow-left-line"></i> Retour à la boutique</button>
        </div>
      </div>
    </main>

    <?php include 'includes/footer.php'; ?>
  </div>
</body>
</html>