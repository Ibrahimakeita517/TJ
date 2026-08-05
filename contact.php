<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/head.php'; ?>
<body>
  <div class="container">
    <?php include 'includes/header.php'; ?>

    <main>
      <div class="contenu-principal">
        <div id="contactPage" class="contact-container content-page">
          <h2><i class="ri-mail-send-line"></i> Nous Contacter</h2>
          <p class="contact-intro">Une question ? Besoin d'un devis ? Notre équipe vous répond sous 24h.</p>

          <div class="contact-grid">
            <!-- Colonne Info -->
            <div class="contact-info-cards">
              <div class="info-card">
                <i class="ri-phone-fill"></i>
                <div class="info-content">
                  <h4>Téléphone</h4>
                  <p>+223 00 00 00 00</p>
                </div>
              </div>
              <div class="info-card">
                <i class="ri-mail-fill"></i>
                <div class="info-content">
                  <h4>Email</h4>
                  <p>contact@tjmarket.com</p>
                </div>
              </div>
              <div class="info-card">
                <i class="ri-map-pin-2-fill"></i>
                <div class="info-content">
                  <h4>Adresse</h4>
                  <p>Grand Marché, Bamako, Mali</p>
                </div>
              </div>
              <div class="info-card">
                <i class="ri-time-fill"></i>
                <div class="info-content">
                  <h4>Horaires</h4>
                  <p>Lun - Sam : 08h - 20h</p>
                </div>
              </div>
            </div>

            <!-- Colonne Formulaire -->
            <form id="contactForm" class="contact-form-modern">
              <div class="form-group">
                <label><i class="ri-user-3-line"></i> Nom complet</label>
                <input type="text" id="contactNom" required placeholder="Votre nom complet">
              </div>
              <div class="form-group">
                <label><i class="ri-phone-line"></i> Téléphone / Email</label>
                <input type="text" id="contactContact" required placeholder="Comment vous recontacter ?">
              </div>
              <div class="form-group">
                <label><i class="ri-message-3-line"></i> Votre Message</label>
                <textarea id="contactMessage" rows="5" required placeholder="Dites-nous tout..."></textarea>
              </div>
              <button type="submit" id="btn-envoyer-contact">
                <span>Envoyer le message</span>
                <i class="ri-send-plane-fill"></i>
              </button>
            </form>
          </div>

          <!-- 🗺️ Carte Google Maps -->
          <div class="map-container-modern">
            <h3><i class="ri-map-2-line"></i> Notre Emplacement</h3>
            <div class="map-wrapper">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d249165.6309837866!2d-8.081703449999999!3d12.612349!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xe51cd10e274206b%3A0x746546e596430d72!2sBamako%2C%20Mali!5e0!3m2!1sfr!2sfr!4v1709220000000!5m2!1sfr!2sfr" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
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