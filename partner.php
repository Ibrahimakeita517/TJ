<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/head.php'; ?>
<body>
  <div class="container">
    <?php include 'includes/header.php'; ?>

    <main>
      <div class="contenu-principal">
        <div class="contact-container content-page" style="max-width: 800px; margin: 0 auto;">
          <div class="contact-form-card" style="width: 100%;">
            <div class="contact-header">
              <span class="badge">Partenariat TJ Market</span>
              <h1>Devenez Partenaire</h1>
              <p>Remplissez ce formulaire et notre équipe vous contactera sous 24h pour discuter des opportunités.</p>
            </div>

            <form id="partnerForm" class="modern-form">
              <div class="form-row">
                <div class="form-group">
                  <label for="partner_type">Type de partenariat</label>
                  <div class="select-wrapper">
                    <select id="partner_type" name="partner_type" required>
                      <option value="" disabled selected>Choisissez une option</option>
                      <option value="vendeur">Vendre sur TJ Market</option>
                      <option value="livreur">Devenir partenaire de livraison</option>
                      <option value="promotion">Faire la promotion de produits</option>
                    </select>
                    <i class="ri-arrow-down-s-line"></i>
                  </div>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="nom">Nom complet</label>
                  <div class="input-with-icon">
                    <i class="ri-user-line"></i>
                    <input type="text" id="nom" name="nom" placeholder="Votre nom et prénom" required>
                  </div>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="telephone">Numéro de téléphone</label>
                  <div class="input-with-icon">
                    <i class="ri-phone-line"></i>
                    <input type="tel" id="telephone" name="telephone" placeholder="Ex: +223 00 00 00 00" required>
                  </div>
                </div>
                <div class="form-group">
                  <label for="email">Adresse Email</label>
                  <div class="input-with-icon">
                    <i class="ri-mail-line"></i>
                    <input type="email" id="email" name="email" placeholder="votre@email.com" required>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label for="message">Parlez-nous un peu de votre activité (optionnel)</label>
                <textarea id="message" name="message" rows="4" placeholder="Ex: J'ai une boutique de vêtements, je possède une moto..."></textarea>
              </div>

              <button type="submit" class="btn-primary-modern" style="width: 100%; justify-content: center;">
                <i class="ri-send-plane-fill"></i> Envoyer ma demande
              </button>
            </form>

            <div id="partnerResponse" style="margin-top: 20px; display: none;"></div>

            <button onclick="location.href='index.php'" class="btn-retour" style="width: 100%; margin-top: 20px;">
              <i class="ri-arrow-left-line"></i> Retour à la boutique
            </button>
          </div>
        </div>
      </div>
    </main>

    <?php include 'includes/footer.php'; ?>
  </div>

  <script>
    document.getElementById('partnerForm').addEventListener('submit', function(e) {
      e.preventDefault();

      const formData = new FormData(this);
      const responseDiv = document.getElementById('partnerResponse');

      // Animation du bouton
      const btn = this.querySelector('button');
      const originalBtnContent = btn.innerHTML;
      btn.innerHTML = '<i class="ri-loader-4-line ri-spin"></i> Envoi en cours...';
      btn.disabled = true;

      fetch('api/save_partner.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if(data.success) {
          responseDiv.innerHTML = `
            <div class="alert alert-success" style="padding: 20px; background: #e8f5e9; color: #2e7d32; border-radius: 12px; border-left: 5px solid #4caf50;">
              <i class="ri-checkbox-circle-line"></i> ${data.message}
            </div>`;
          this.reset();
        } else {
          responseDiv.innerHTML = `
            <div class="alert alert-danger" style="padding: 20px; background: #ffebee; color: #c62828; border-radius: 12px; border-left: 5px solid #f44336;">
              <i class="ri-error-warning-line"></i> ${data.message}
            </div>`;
        }
        responseDiv.style.display = 'block';
      })
      .catch(error => {
        responseDiv.innerHTML = '<div class="alert alert-danger">Une erreur est survenue. Veuillez réessayer.</div>';
        responseDiv.style.display = 'block';
      })
      .finally(() => {
        btn.innerHTML = originalBtnContent;
        btn.disabled = false;
      });
    });

    // Pré-sélectionner le type si passé en URL
    const urlParams = new URLSearchParams(window.location.search);
    const type = urlParams.get('type');
    if (type) {
      document.getElementById('partner_type').value = type;
    }
  </script>
</body>
</html>