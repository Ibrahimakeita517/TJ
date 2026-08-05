<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/head.php'; ?>
<body>
  <div class="container">
    <?php include 'includes/header.php'; ?>

    <main>
      <div class="contenu-principal">
        <div id="historiquePage" class="historique-container content-page">
          <h2><i class="ri-file-list-3-line"></i> Mes Commandes Récentes</h2>
          <div id="listeHistorique"></div>
          <button onclick="location.href='index.php'" class="btn-retour"><i class="ri-arrow-left-line"></i> Retour à la boutique</button>
        </div>
      </div>
    </main>

    <?php include 'includes/footer.php'; ?>
  </div>
</body>
</html>