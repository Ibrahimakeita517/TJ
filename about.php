<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/head.php'; ?>
<body>
  <div class="container">
    <?php include 'includes/header.php'; ?>

    <main>
      <div class="contenu-principal">
        <div id="aboutPage" class="about-container content-page">

          <!-- Section Hero : Impact Visuel -->
          <div class="about-hero-modern">
            <div class="hero-badge">TJ Market - Excellence & Confiance</div>
            <h1>Révolutionner le commerce <br><span>au service du Mali</span></h1>
            <p>TJ Market n'est pas qu'une boutique en ligne. C'est un engagement quotidien pour vous offrir le meilleur de la technologie et des produits essentiels avec une sécurité totale.</p>
            <div class="hero-stats">
              <div class="stat-item">
                <span class="stat-number">10k+</span>
                <span class="stat-desc">Clients Heureux</span>
              </div>
              <div class="stat-item">
                <span class="stat-number">24h</span>
                <span class="stat-desc">Délai Livraison</span>
              </div>
              <div class="stat-item">
                <span class="stat-number">100%</span>
                <span class="stat-desc">Paiement Sécurisé</span>
              </div>
            </div>
          </div>

          <!-- Section : Pourquoi nous faire confiance ? -->
          <div class="trust-section" id="engagement">
            <h2 class="section-title-modern">Nos Engagements Sécurité</h2>
            <div class="trust-grid">
              <div class="trust-card">
                <div class="trust-icon"><i class="ri-shield-user-line"></i></div>
                <h4>Produits Vérifiés</h4>
                <p>Chaque article sur notre plateforme passe par un contrôle qualité rigoureux avant d'être mis en vente.</p>
              </div>
              <div class="trust-card">
                <div class="trust-icon"><i class="ri-secure-payment-line"></i></div>
                <h4>Transaction Protégée</h4>
                <p>Vos paiements Orange Money, Moov ou en espèces sont tracés et sécurisés pour une sérénité totale.</p>
              </div>
              <div class="trust-card">
                <div class="trust-icon"><i class="ri-customer-service-2-line"></i></div>
                <h4>Support à Bamako</h4>
                <p>Notre équipe est basée au Mali. En cas de problème, nous intervenons physiquement et immédiatement.</p>
              </div>
            </div>
          </div>

          <!-- Section : Comment ça marche ? (Processus) -->
          <div class="process-section" id="livraison">
            <h2 class="section-title-modern">Votre Parcours Achat</h2>
            <div class="process-steps">
              <div class="step">
                <div class="step-num">01</div>
                <h5>Commande</h5>
                <p>Sélectionnez vos produits et validez votre panier en 1 clic.</p>
              </div>
              <div class="step-arrow"><i class="ri-arrow-right-s-line"></i></div>
              <div class="step">
                <div class="step-num">02</div>
                <h5>Validation</h5>
                <p>Notre équipe prépare votre colis avec soin dans nos entrepôts.</p>
              </div>
              <div class="step-arrow"><i class="ri-arrow-right-s-line"></i></div>
              <div class="step">
                <div class="step-num">03</div>
                <h5>Livraison</h5>
                <p>Recevez votre commande chez vous ou au bureau en un temps record.</p>
              </div>
            </div>
          </div>

          <!-- Section : Notre Vision -->
          <div class="vision-card-modern">
            <div class="vision-content">
              <h3>Notre Vision du Commerce</h3>
              <p>"Nous croyons que chaque malien mérite d'accéder à la qualité internationale sans payer le prix fort, tout en bénéficiant d'un service après-vente local et humain."</p>
              <div class="vision-author">— L'équipe Fondatrice de TJ Market</div>
            </div>
          </div>

          <!-- Section : Carrières (Nouveau) -->
          <div class="trust-section" id="carrieres" style="background: var(--bg-gray); border-radius: 20px; padding: 40px; margin-bottom: 40px;">
            <h2 class="section-title-modern">Rejoignez l'Aventure</h2>
            <p style="text-align: center; max-width: 700px; margin: 0 auto 30px;">Vous souhaitez participer à la transformation du e-commerce au Mali ? Nous recherchons toujours des talents passionnés.</p>
            <div style="text-align: center;">
                <button onclick="location.href='contact.php?sujet=emploi'" class="btn-primary-modern">Voir nos opportunités</button>
            </div>
          </div>

          <div class="about-final-cta">
            <button onclick="location.href='index.php'" class="btn-primary-modern">Commencer mes achats</button>
            <button onclick="location.href='contact.php'" class="btn-retour" style="margin-top: 0;">Besoin d'aide ?</button>
          </div>

        </div>
      </div>
    </main>

    <?php include 'includes/footer.php'; ?>
  </div>
</body>
</html>