let produits = []; // La liste des produits sera chargée depuis le backend
let currentFilters = {
    q: '',
    categorie: 'Tout'
};

// Chargement du panier depuis le LocalStorage (mémoire du navigateur)
const panier = JSON.parse(localStorage.getItem('tjmarket_panier')) || {};
let mediaRecorder;
let audioChunks = [];
let audioBlob = null; // Pour stocker le fichier audio final

const historique = JSON.parse(localStorage.getItem('tjmarket_historique')) || [];
let codeValidationActuel = ""; // Pour stocker le code OTP temporairement
let isLoggedIn = false; // État de connexion
let currentUser = null;
let pageRefreshIntervalId = null; // ID pour les intervalles de rafraîchissement automatique

function getRelativeTime(dateString) {
    if (!dateString) return "1 j";

    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.max(0, Math.floor((now - date) / 1000));
    const diffInDays = Math.floor(diffInSeconds / 86400);

    // 1. Affichage en JOURS (pour moins d'une semaine)
    if (diffInDays < 7) {
        return diffInDays === 0 ? "1 j" : `${diffInDays} j`;
    }

    // 2. Affichage en SEMAINES (pour moins d'un mois / 30 jours)
    if (diffInDays < 30) {
        const diffInWeeks = Math.floor(diffInDays / 7);
        return `${diffInWeeks} ${diffInWeeks > 1 ? 'semaines' : 'semaine'}`;
    }

    // 3. Affichage en MOIS (pour moins d'un an / 365 jours)
    if (diffInDays < 365) {
        const diffInMonths = Math.floor(diffInDays / 30);
        return `${diffInMonths} mois`;
    }

    // 4. Affichage en ANS
    const diffInYears = Math.floor(diffInDays / 365);
    return `${diffInYears} ${diffInYears > 1 ? 'ans' : 'an'}`;
}

// --- FONCTIONS DE SÉCURITÉ ---
function escapeHTML(str) {
    if (!str) return "";
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

document.addEventListener('DOMContentLoaded', () => {
  const isHomePage = !!document.getElementById('listeProduits');
  const isCartPage = !!document.getElementById('cartPage');
  const isOrdersPage = !!document.getElementById('historiquePage');
  const isProfilePage = !!document.getElementById('profilPage');
  const isCheckoutPage = !!document.getElementById('checkoutPage');
  const isContactPage = !!document.getElementById('contactPage');

  // Actions communes
  checkSession();
  afficherPanier(); // Pour les compteurs header

  // Actions spécifiques à la page
  if (isHomePage) {
    fetchProducts();
  } else if (isCartPage) {
    afficherPanier();
  } else if (isOrdersPage) {
    rafraichirHistorique();
  } else if (isProfilePage) {
    ouvrirPageProfil();
  } else if (isCheckoutPage) {
    initialiserCheckout();
  }

  // --- Gestion du tiroir de filtres mobile ---
  const openFilterBtn = document.getElementById('open-filter-sidebar');
  const closeFilterBtn = document.getElementById('close-filter-sidebar');
  const filterSidebar = document.getElementById('filter-sidebar');

  if (openFilterBtn && filterSidebar) {
    openFilterBtn.addEventListener('click', () => filterSidebar.classList.add('open'));
  }
  if (closeFilterBtn && filterSidebar) {
    closeFilterBtn.addEventListener('click', () => filterSidebar.classList.remove('open'));
  }
  // Fermer si on clique en dehors sur mobile
  document.addEventListener('click', (e) => {
    if (filterSidebar && e.target === filterSidebar) filterSidebar.classList.remove('open');
  });

  // --- Gestion du bouton Mon Compte (Ouvrir modale auth ou profil) ---
  const userMenu = document.getElementById('user-menu');
  if (userMenu) {
    userMenu.addEventListener('click', () => {
      if (isLoggedIn) {
        ouvrirPageProfil();
      } else {
        ouvrirAuthModal();
      }
    });
  }

  // Recharge avec Debounce (attendre que l'utilisateur arrête de taper)
  let timeoutRecherche;
  const searchInput = document.getElementById('searchInput');
  const btnClear = document.getElementById('btnClearSearch');

  searchInput.addEventListener('input', () => {
    clearTimeout(timeoutRecherche);
    timeoutRecherche = setTimeout(() => {
        rechercherProduit();
        afficherSuggestions();
    }, 300); // Délai réduit pour plus de réactivité
    verifierInputRecherche();
  });

  // Fermer les suggestions si on clique ailleurs
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.search-container')) {
      document.getElementById('searchSuggestions').style.display = 'none';
    }
  });

  // --- Gestion du mode d'adresse (Formulaire / Vocal) ---
  const addressModeRadios = document.querySelectorAll('input[name="address_mode"]');
  addressModeRadios.forEach(radio => {
      radio.addEventListener('change', toggleAddressFields);
  });

  // --- Logique d'enregistrement vocal ---
  const btnRecord = document.getElementById('btn-record-address');
  if (btnRecord) {
      btnRecord.addEventListener('click', toggleRecording);
  }

  // --- Menu Hamburger Mobile ---
  const btnMenu = document.getElementById('btn-menu-mobile');
  const navMenu = document.getElementById('nav-menu');
  const overlay = document.getElementById('menu-overlay');

  if (btnMenu && navMenu) {
    btnMenu.addEventListener('click', () => {
      navMenu.classList.add('show');
      overlay.classList.add('show');
    });

    overlay.addEventListener('click', () => {
        navMenu.classList.remove('show');
        overlay.classList.remove('show');
    });

    window.fermerMenuMobile = () => {
        navMenu.classList.remove('show');
        overlay.classList.remove('show');
    };
  }

  // Bouton Rechercher (Loupe)
  const btnSearch = document.getElementById('btnSearch');
  if (btnSearch) {
    btnSearch.addEventListener('click', rechercherProduit);
  }

  // Bouton Effacer Recherche (Croix)
  if (btnClear) {
    btnClear.addEventListener('click', () => {
      searchInput.value = "";
      verifierInputRecherche();
      rechercherProduit();
    });
  }

  const btnValider = document.getElementById('btn-valider');
  if (btnValider) {
    btnValider.addEventListener('click', validerCommande);
  }

  // Scroll vers le panier au clic sur le bouton flottant (supprimé car bouton retiré)
  const btnFloating = document.getElementById('btn-floating-panier');
  if (btnFloating) {
    btnFloating.addEventListener('click', () => {
      ouvrirPageCart();
    });
  }

  // Bouton vider le panier
  const btnVider = document.getElementById('btn-vider-panier');
  if (btnVider) {
    btnVider.addEventListener('click', viderPanier);
  }

  // Bouton passer à la caisse
  const btnCheckout = document.getElementById('btn-go-checkout');
  if (btnCheckout) {
    btnCheckout.addEventListener('click', ouvrirPageCheckout);
  }

  // --- Gestion de la Modale OTP ---
  const modal = document.getElementById('otpModal');
  const btnClose = document.getElementById('btn-close-modal');
  const btnVerify = document.getElementById('btn-verify-otp');

  if (btnClose) {
    btnClose.addEventListener('click', () => {
      modal.style.display = 'none';
    });
  }

  if (btnVerify) {
    btnVerify.addEventListener('click', () => {
      const inputCode = document.getElementById('otpInput').value;
      if (inputCode === codeValidationActuel) {
        modal.style.display = 'none';
        finaliserCommande();
      } else {
        return;
      }
    });
  }

  // Fermer la modale si on clique en dehors
  window.onclick = (event) => { if (event.target == modal) modal.style.display = "none"; };

  // --- Zoom Loupe sur l'image détail ---
  const zoomContainer = document.getElementById('zoomContainer');
  const zoomImg = document.getElementById('detailImg');

  if (zoomContainer && zoomImg) {
    zoomContainer.addEventListener('mousemove', (e) => {
      const { left, top, width, height } = zoomContainer.getBoundingClientRect();
      const x = e.clientX - left;
      const y = e.clientY - top;
      const xPercent = (x / width) * 100;
      const yPercent = (y / height) * 100;

      zoomImg.style.transformOrigin = `${xPercent}% ${yPercent}%`;
      zoomImg.style.transform = "scale(2)";
    });

    zoomContainer.addEventListener('mouseleave', () => {
      zoomImg.style.transformOrigin = "center center";
      zoomImg.style.transform = "scale(1)";
    });
  }

  // Gestion du formulaire de contact
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      if (!isLoggedIn) {
        ouvrirAuthModal();
        return;
      }

      const nom = document.getElementById('contactNom').value;
      const contact = document.getElementById('contactContact').value;
      const message = document.getElementById('contactMessage').value;
      const btn = document.getElementById('btn-envoyer-contact');

      if (btn) btn.disabled = true;

      try {
        const response = await fetch('api/send_contact.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ nom, contact, message })
        });
        const data = await response.json();

        if (data.success) {
            afficherNotification("<i class='ri-checkbox-circle-line'></i> Message envoyé !");
            e.target.reset();
            setTimeout(() => {
                location.href = 'index.php';
            }, 2000);
        } else {
            alert(data.message);
            if (btn) btn.disabled = false;
        }
      } catch (error) {
        console.error("Erreur envoi contact:", error);
        alert("Une erreur est survenue.");
        if (btn) btn.disabled = false;
      }
    });
  }


  // --- Bouton Retour en haut ---
  const btnBackToTop = document.getElementById('btn-back-to-top');

  if (btnBackToTop) {
    window.addEventListener('scroll', () => {
      // Affiche le bouton si on a scrollé de plus de 100px (plus réactif)
      btnBackToTop.style.display = window.scrollY > 100 ? 'flex' : 'none';
    });

    btnBackToTop.addEventListener('click', () => {
      // Défilement fluide personnalisé (plus lent : 1000ms)
      const duration = 1000;
      const start = window.scrollY;
      const startTime = performance.now();

      function animation(currentTime) {
        const timeElapsed = currentTime - startTime;
        const progress = Math.min(timeElapsed / duration, 1);
        
        // Fonction d'assouplissement (easeOutCubic) pour un effet naturel
        const ease = 1 - Math.pow(1 - progress, 3);
        
        window.scrollTo(0, start * (1 - ease));

        if (timeElapsed < duration) requestAnimationFrame(animation);
      }
      requestAnimationFrame(animation);
    });
  }

  // Gestionnaire de déconnexion
  const btnLogout = document.getElementById('btn-logout');
  if (btnLogout) {
    btnLogout.addEventListener('click', (e) => {
      e.stopPropagation();
      logout();
    });
  }
  
  // Gestion des formulaires Auth
  setupAuthForms();

  // Gestion des formulaires de réinitialisation de mot de passe
  setupResetPasswordForms();
  
  // Gestion Sauvegarde Profil
  const btnSaveProfil = document.getElementById('btn-save-profil');
  if (btnSaveProfil) {
      btnSaveProfil.addEventListener('click', async () => {
          const nom = document.getElementById('profilNom').value;
          const currentPassword = document.getElementById('profilOldPass').value;
          const newPassword = document.getElementById('profilNewPass').value;

          const res = await fetch('api/update_profile.php', {
              method: 'POST',
              body: JSON.stringify({ nom, current_password: currentPassword, new_password: newPassword })
          });
          const data = await res.json();
          
          if (data.success) {
              afficherNotification("<i class='ri-save-line'></i> Profil mis à jour !");
              checkSession(); // Met à jour le nom en haut à droite
              document.getElementById('profilOldPass').value = ''; // Vider les mots de passe
              document.getElementById('profilNewPass').value = '';
          } else {
              alert(data.message);
          }
      });
  }

  afficherPanier(); // Mettre à jour l'affichage du panier au chargement

  // --- SYSTÈME DE JOURNALISATION D'ACTIVITÉ ---
  initActivityTracking();
});

function initActivityTracking() {
    let sessionStartTime = Date.now();
    let lastActiveTime = Date.now();
    let isTabActive = true;

    // Détecter si l'onglet est actif
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            isTabActive = false;
            sendHeartbeat(); // Envoyer un heartbeat final quand on quitte
        } else {
            isTabActive = true;
            lastActiveTime = Date.now();
        }
    });

    // Envoyer un heartbeat toutes les 30 secondes
    setInterval(() => {
        if (isTabActive) {
            sendHeartbeat();
        }
    }, 30000);

    // Tracer les clics importants
    document.addEventListener('click', (e) => {
        const target = e.target.closest('button, a, .produit');
        if (target) {
            let action = "Clic";
            let details = target.innerText || target.getAttribute('title') || target.className;

            if (target.classList.contains('produit')) {
                action = "Vue Produit (Grille)";
                details = target.querySelector('.produit-nom').innerText;
            } else if (target.id === 'btn-ajout-detail') {
                action = "Ajout Panier (Détail)";
                details = document.getElementById('detailNom').innerText;
            } else if (target.classList.contains('btn-quick-add')) {
                action = "Ajout Panier Rapide";
                // On essaie de trouver le nom dans le parent .produit
                const p = target.closest('.produit');
                if (p) details = p.querySelector('.produit-nom').innerText;
            }

            logEvent(action, details.trim().substring(0, 100));
        }
    });

    async function sendHeartbeat() {
        const duration = Math.round((Date.now() - sessionStartTime) / 1000);
        const page = window.location.pathname.split('/').pop() || 'index.php';

        await fetch('api/log_event.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'Heartbeat',
                details: `Page: ${page}`,
                duration: duration
            })
        });
    }

    async function logEvent(action, details) {
        await fetch('api/log_event.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: action,
                details: details
            })
        });
    }

    // Log de chargement de page initial
    const page = window.location.pathname.split('/').pop() || 'index.php';
    logEvent('Visite Page', page);
}

// Cache persistant pour une rapidité absolue (même après actualisation)
let produitsCache = JSON.parse(localStorage.getItem('tj_cache_produits')) || {};

function showSkeletons() {
    const divProduits = document.getElementById('listeProduits');
    if (!divProduits) return;

    let skeletonHtml = '';
    for (let i = 0; i < 8; i++) {
        skeletonHtml += `
            <div class="produit skeleton-container">
                <div class="produit-image-wrapper skeleton skeleton-img"></div>
                <div class="produit-info">
                    <div class="skeleton skeleton-text"></div>
                    <div class="skeleton skeleton-text" style="width: 60%"></div>
                    <div class="skeleton skeleton-price"></div>
                </div>
            </div>
        `;
    }
    divProduits.innerHTML = skeletonHtml;
}

async function fetchProducts(filters = currentFilters) {
    const divProduits = document.getElementById('listeProduits');
    const loader = document.getElementById('searchLoader');

    const cacheKey = JSON.stringify(filters);

    // 1. Affichage immédiat si en cache
    if (produitsCache[cacheKey]) {
        produits = produitsCache[cacheKey];
        afficherProduits();
        if (loader) loader.style.display = 'none';
    } else {
        // 2. Sinon, afficher les "Skeletons" pour donner une impression de vitesse
        showSkeletons();
    }

    try {
        const queryParams = new URLSearchParams();
        if (filters.q) queryParams.append('q', filters.q);
        if (filters.categorie && filters.categorie !== 'Tout') queryParams.append('categorie', filters.categorie);

        const response = await fetch(`api/get_products.php?${queryParams.toString()}`);
        if (!response.ok) throw new Error('Erreur serveur');

        const data = await response.json();

        // 3. Mise à jour du cache et de l'affichage
        produits = data;
        produitsCache[cacheKey] = data;
        localStorage.setItem('tj_cache_produits', JSON.stringify(produitsCache));

        if (filters.categorie === 'Tout' && filters.q === '') {
            genererCategories();
        }

        divProduits.innerHTML = "";
        afficherProduits();
        divProduits.style.opacity = '1';
        divProduits.style.display = 'grid';

    } catch (error) {
        console.error('Erreur de chargement des produits:', error);
        if (!produitsCache[cacheKey]) {
            divProduits.innerHTML = `<div class="error-msg">Problème de connexion. Vérifiez votre internet.</div>`;
        }
    }

    if (loader) loader.style.display = 'none';
}

function sauvegarderPanier() {
  localStorage.setItem('tjmarket_panier', JSON.stringify(panier));
}

function clearPageIntervals() {
  if (pageRefreshIntervalId) {
    clearInterval(pageRefreshIntervalId);
    pageRefreshIntervalId = null;
  }
}

function afficherNotification(message) {
  let toast = document.getElementById("toast");
  // Créer l'élément s'il n'existe pas encore
  if (!toast) {
    toast = document.createElement("div");
    toast.id = "toast";
    toast.className = "toast";
    document.body.appendChild(toast);
  }
  
  toast.innerHTML = message;
  toast.className = "toast show";
  
  // Faire disparaître après 3 secondes
  setTimeout(function(){ toast.className = toast.className.replace("show", ""); }, 3000);
}

function afficherProduits() {
  const div = document.getElementById("listeProduits");
  div.innerHTML = "";

  if (produits.length === 0) {
    div.innerHTML = `
      <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
          <i class="ri-search-line" style="font-size: 4rem; color: var(--border-color); margin-bottom: 20px; display: block;"></i>
          <h3 style="color: var(--primary-color);">Aucun produit trouvé</h3>
          <p style="color: var(--text-muted); margin-bottom: 25px;">Désolé, nous n'avons trouvé aucun résultat pour votre recherche ou ce filtre.</p>
          <button onclick="resetFilters()" class="btn-filtre active" style="margin: 0 auto; display: inline-flex; padding: 12px 25px;">
              <i class="ri-refresh-line"></i> Réinitialiser les filtres
          </button>
      </div>
    `;
    return;
  }

  produits.forEach((produit) => {
    const p = document.createElement("div");
    p.className = "produit";
    p.setAttribute("data-nom", produit.nom.toLowerCase());
    p.setAttribute("data-categorie", produit.categorie);

    // Badge de promotion
    let promoBadgeHtml = '';
    if (produit.promo && produit.promo > 0) {
        promoBadgeHtml = `<div class="produit-promo-badge">-${produit.promo}%</div>`;
    }

    // Calcul prix ancien si promo
    let prixHtml = `<span class="prix-valeur">${produit.prix} FCFA</span>`;
    if (produit.promo && produit.promo > 0) {
        const prixAncien = Math.round(produit.prix / (1 - produit.promo / 100));
        prixHtml = `
            <span class="prix-ancien">${prixAncien} F</span>
            <span class="prix-valeur">${produit.prix} FCFA</span>
        `;
    }

    // Mise en évidence du texte de recherche (Sécurisé contre XSS)
    const safeNom = escapeHTML(produit.nom);
    let displayNom = safeNom;
    if (currentFilters.q) {
        const escapedFilter = currentFilters.q.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        const regex = new RegExp(`(${escapedFilter})`, 'gi');
        displayNom = safeNom.replace(regex, '<span class="highlight">$1</span>');
    }

    p.innerHTML = `
      <div class="produit-image-wrapper">
        ${promoBadgeHtml}
        <img src="${produit.image}" alt="${produit.nom}" loading="lazy">
      </div>
      <div class="produit-info">
        <h3 class="produit-nom">${displayNom}</h3>
        <div class="prix-container">
          ${prixHtml}
        </div>
        <div class="moq-info">MOQ: 1 pièce | ${Math.floor(Math.random() * 500) + 50} vendus</div>
        <div class="verified-badge">
          <i class="ri-checkbox-circle-fill"></i> Verified <span class="badge-date">• ${getRelativeTime(produit.created_at)}</span>
        </div>
      </div>
    `;

    // Rendre toute la carte cliquable vers le détail
    p.onclick = (e) => {
      if (!e.target.closest('.btn-quick-add')) {
        ouvrirPageDetail(produit.id);
      }
    };

    // Ajouter un bouton d'ajout rapide
    const btnQuickAdd = document.createElement("button");
    btnQuickAdd.className = "btn-quick-add";
    btnQuickAdd.innerHTML = '<i class="ri-add-line"></i>';
    btnQuickAdd.title = "Ajouter au panier";
    btnQuickAdd.onclick = (e) => {
      e.stopPropagation();
      ajouterAuPanier(produit.id);
    };
    p.appendChild(btnQuickAdd);

    div.appendChild(p);
  });
}

function genererCategories() {
  // Les catégories sont déjà présentes dans le HTML (index.html)
  // On s'assure juste que les clics fonctionnent sur les boutons existants
  document.querySelectorAll('.btn-filtre').forEach(btn => {
    btn.onclick = filtrerProduits;
  });
}

function filtrerProduits(e) {
  // Gestion de la classe active sur les boutons
  document.querySelectorAll('.btn-filtre').forEach(btn => btn.classList.remove('active'));
  e.currentTarget.classList.add('active');

  currentFilters.categorie = e.currentTarget.getAttribute('data-categorie');
  fetchProducts(currentFilters);

  // Fermer le menu mobile si on est sur mobile
  const navMenu = document.getElementById('nav-menu');
  if (navMenu && navMenu.classList.contains('show')) {
      navMenu.classList.remove('show');
  }
}

function verifierInputRecherche() {
  const input = document.getElementById('searchInput');
  const btnClear = document.getElementById('btnClearSearch');
  if (input.value.length > 0) {
    btnClear.style.display = 'block';
  } else {
    btnClear.style.display = 'none';
  }
}

function rechercherProduit() {
  currentFilters.q = document.getElementById('searchInput').value;
  fetchProducts(currentFilters);
}

function afficherSuggestions() {
  const input = document.getElementById('searchInput').value.toLowerCase();
  const suggestionsDiv = document.getElementById('searchSuggestions');

  if (input.length < 2) {
    suggestionsDiv.style.display = 'none';
    return;
  }

  const matches = produits.filter(p =>
    p.nom.toLowerCase().includes(input) ||
    p.categorie.toLowerCase().includes(input) ||
    (p.marque && p.marque.toLowerCase().includes(input))
  ).slice(0, 5); // Limiter à 5 suggestions

  if (matches.length > 0) {
    suggestionsDiv.innerHTML = matches.map(p => `
      <div class="suggestion-item" onclick="selectionnerSuggestion(${p.id})">
        <img src="${p.image}" alt="${p.nom}">
        <div class="suggestion-info">
          <span class="suggestion-name">${p.nom}</span>
          <span class="suggestion-category">${p.categorie}</span>
        </div>
      </div>
    `).join('');
    suggestionsDiv.style.display = 'block';
  } else {
    suggestionsDiv.style.display = 'none';
  }
}

function selectionnerSuggestion(id) {
  const produit = produits.find(p => p.id === id);
  if (produit) {
    document.getElementById('searchInput').value = produit.nom;
    document.getElementById('searchSuggestions').style.display = 'none';
    ouvrirPageDetail(id);
  }
}

window.selectionnerSuggestion = selectionnerSuggestion;

function ajouterAuPanier(id) {
  const produit = produits.find(p => p.id == id);
  if (!produit) return;

  const nom = produit.nom;
  if (panier[nom]) {
    panier[nom].quantite += 1;
  } else {
    panier[nom] = { ...produit, quantite: 1 };
  }
  sauvegarderPanier();
  afficherPanier();
}

// Rendre les fonctions accessibles globalement pour les onclick dans le HTML généré
window.ajouterAuPanier = ajouterAuPanier;
window.modifierQuantite = modifierQuantite;
window.supprimerDuPanier = supprimerDuPanier;
window.ouvrirPageDetail = ouvrirPageDetail;
window.fermerPageDetail = fermerPageDetail;
window.viderPanier = viderPanier;
window.ouvrirPageContact = ouvrirPageContact;
window.fermerPageContact = fermerPageContact;
window.ouvrirPageHistorique = ouvrirPageHistorique;
window.fermerPageHistorique = fermerPageHistorique;
window.recommander = recommander;
window.ouvrirPageCheckout = ouvrirPageCheckout;
window.fermerPageCheckout = fermerPageCheckout;
window.ouvrirPageCart = ouvrirPageCart;
window.fermerPageCart = fermerPageCart;
window.genererCategories = genererCategories;
window.ouvrirPageProfil = ouvrirPageProfil;
window.fermerPageProfil = fermerPageProfil;
window.openResetPasswordModal = openResetPasswordModal;
window.closeResetPasswordModal = closeResetPasswordModal;
window.resetFilters = resetFilters;

function resetFilters() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) searchInput.value = "";

    currentFilters = { q: '', categorie: 'Tout' };

    // UI Updates
    document.querySelectorAll('.btn-filtre').forEach(btn => btn.classList.remove('active'));
    const btnTout = document.querySelector('.btn-filtre[data-categorie="Tout"]');
    if (btnTout) btnTout.classList.add('active');

    const btnClear = document.getElementById('btnClearSearch');
    if (btnClear) btnClear.style.display = 'none';

    fetchProducts();
}


function ouvrirPageDetail(id) {
  clearPageIntervals();
  const produit = produits.find(p => p.id == id);
  if (!produit) return;
  
  // Remplir les infos
  const mainImg = document.getElementById('detailImg');
  if (mainImg) {
      mainImg.src = produit.image;
      mainImg.alt = produit.nom;
  }

  const detailNom = document.getElementById('detailNom');
  if (detailNom) detailNom.textContent = produit.nom;

  // Affichage de la catégorie
  const catElem = document.getElementById('detailCategorie');
  if (catElem) {
      catElem.textContent = produit.categorie.toUpperCase();
  }

  // Gestion du prix et de la promotion
  const prixContainer = document.getElementById('detailPrix');
  const promoBadge = document.getElementById('detailPromoBadge');

  if (prixContainer) {
      const prixAncien = Math.round(produit.prix / (1 - (produit.promo || 0) / 100));
      if (produit.promo && produit.promo > 0) {
          prixContainer.innerHTML = `<span class="prix-valeur">${produit.prix} FCFA</span> <span class="prix-ancien">${prixAncien} F</span>`;
          if (promoBadge) {
              promoBadge.textContent = `-${produit.promo}%`;
              promoBadge.style.display = 'inline-block';
          }
      } else {
          prixContainer.innerHTML = `<span class="prix-valeur">${produit.prix} FCFA</span>`;
          if (promoBadge) promoBadge.style.display = 'none';
      }
  }
  
  // Affichage de la description dynamique
  const detailDesc = document.getElementById('detailDescription');
  if (detailDesc) {
      const descTexte = produit.description ? produit.description.trim() : "";
      detailDesc.innerHTML = descTexte !== "" ? descTexte.replace(/\n/g, '<br>') : "Aucune description disponible.";
  }
  
  // Affichage de la marque
  const marqueContainer = document.getElementById('detailMarqueContainer');
  if (marqueContainer) {
      if (produit.marque) {
          const marqueElem = document.getElementById('detailMarque');
          if (marqueElem) marqueElem.textContent = produit.marque;
          marqueContainer.style.display = 'block';
      } else {
          marqueContainer.style.display = 'none';
      }
  }

  // Affichage du poids
  const poidsContainer = document.getElementById('detailPoids');
  if (poidsContainer) {
      if (produit.poids && produit.unite_poids) {
          const poidsVal = document.getElementById('detailPoidsValeur');
          if (poidsVal) poidsVal.textContent = `${produit.poids} ${produit.unite_poids}`;
          poidsContainer.style.display = 'flex';
      } else {
          poidsContainer.style.display = 'none';
      }
  }

  // Affichage de l'ancienneté Verified
  const detailVerifiedTime = document.getElementById('detailVerifiedTime');
  if (detailVerifiedTime) {
      detailVerifiedTime.textContent = getRelativeTime(produit.created_at);
  }

  // Configurer le bouton d'ajout
  const btnAjout = document.getElementById('btn-ajout-detail');
  if (btnAjout) {
      btnAjout.innerHTML = '<i class="ri-shopping-cart-2-line"></i> Ajouter au panier';
      btnAjout.onclick = () => ajouterAuPanier(id);
  }

  // Cacher les autres pages et afficher la vue détail
  const grid = document.getElementById('listeProduits');
  if (grid) grid.style.display = 'none';

  ['contactPage', 'historiquePage', 'checkoutPage', 'profilPage', 'cartPage'].forEach(idPage => {
      const p = document.getElementById(idPage);
      if (p) p.style.display = 'none';
  });

  const detailView = document.getElementById('detailProduit');
  if (detailView) {
      detailView.style.display = 'block';
      window.scrollTo({ top: 0, behavior: 'smooth' });
  }
}

function fermerPageDetail() {
  clearPageIntervals();
  document.getElementById('detailProduit').style.display = 'none';
  document.getElementById('listeProduits').style.display = 'grid';
}

function ouvrirPageContact() {
    location.href = 'contact.php';
}

function fermerPageContact() {
    location.href = 'index.php';
}

async function rafraichirHistorique() {
  const isOrdersPage = !!document.getElementById('historiquePage');
  if (!isOrdersPage) return;

  const div = document.getElementById('listeHistorique');
  
  // Pour éviter le scintillement, on ne montre "Chargement..." que la première fois.
  if (div.innerHTML === "" || div.innerHTML.includes("Chargement")) {
    div.innerHTML = "<div class='loading-spinner-container'><div class='loader' style='display:block; margin: 20px auto;'></div><p style='text-align:center;'>Chargement de vos commandes...</p></div>";
  }

  // Si on ne sait pas encore si on est connecté, on attend un peu le checkSession
  if (!isLoggedIn) {
      // Tentative de re-vérification rapide de la session au cas où le DOMContentLoaded est allé trop vite
      await checkSession();
  }

  if (!isLoggedIn) {
    div.innerHTML = `
      <div style="text-align: center; padding: 40px 20px;">
        <i class="ri-user-follow-line" style="font-size: 3rem; color: var(--border-color); margin-bottom: 15px; display: block;"></i>
        <p>Veuillez vous <a href="#" onclick="ouvrirAuthModal(); return false;" style="color: var(--secondary-color); font-weight: 700;">connecter</a> pour voir votre historique de commandes.</p>
      </div>`;
    clearPageIntervals();
    return;
  }

  try {
    const response = await fetch('api/get_user_orders.php');
    const commandes = await response.json();

    if (!response.ok) {
      throw new Error(commandes.message || "Erreur de chargement de l'historique.");
    }

    div.innerHTML = "";

    if (commandes.length === 0) {
      div.innerHTML = "<p>Aucune commande passée pour le moment.</p>";
      return;
    }

    commandes.forEach(cmd => {
      const card = document.createElement('div');
      card.className = 'commande-card';

      let articlesHtml = '<ul>';
      cmd.items.forEach(item => {
        articlesHtml += `
          <li>
            <span class="item-name">${item.quantite}x ${item.product_nom}</span>
            <span class="item-price">${item.prix_unitaire * item.quantite} F</span>
          </li>`;
      });
      articlesHtml += '</ul>';

      let statusLabel, statusClass;
      switch (cmd.status) {
          case 'completed': statusLabel = 'Livrée'; statusClass = 'status-livre'; break;
          case 'cancelled': statusLabel = 'Annulée'; statusClass = 'status-annule'; break;
          default: statusLabel = 'En attente'; statusClass = 'status-attente'; break;
      }

      // Bouton d'annulation modernisé
      let btnCancelHtml = '';
      if (cmd.status !== 'completed' && cmd.status !== 'cancelled') {
          btnCancelHtml = `<button class="btn-cancel-order" onclick="annulerCommandeUtilisateur(${cmd.id})">
              <i class="ri-close-circle-line"></i> Annuler
          </button>`;
      }

      // Détails de l'adresse modernisés
      let adresseHtml = '';
      if (cmd.adresse_vocale) {
          adresseHtml = `<div class="commande-adresse-modern">
              <div style="flex: 1;">
                <span style="display: block; font-weight: 600; margin-bottom: 5px;"><i class="ri-mic-line"></i> Adresse vocale</span>
                <audio class="audio-address-player" controls src="${cmd.adresse_vocale}"></audio>
              </div>
          </div>`;
      } else if (cmd.quartier) {
          adresseHtml = `<div class="commande-adresse-modern">
              <i class="ri-map-pin-line"></i>
              <span>${escapeHTML(cmd.quartier)}</span>
          </div>`;
      }

      card.innerHTML = `
        <div class="commande-header">
          <div class="commande-info-main">
            <span class="commande-id">Commande #${cmd.id}</span>
            <span class="commande-date"><i class="ri-calendar-event-line"></i> ${new Date(cmd.date_commande).toLocaleDateString('fr-FR', {day: 'numeric', month: 'long', year: 'numeric'})}</span>
          </div>
          <span class="commande-status ${statusClass}">${statusLabel}</span>
        </div>
        <div class="commande-details">
          ${articlesHtml}
          ${adresseHtml}
        </div>
        <div class="commande-footer">
          <div class="commande-total-box">
            <span class="total-label">Total à payer</span>
            <span class="total-amount">${cmd.total} FCFA</span>
          </div>
          ${btnCancelHtml}
        </div>
      `;
      div.appendChild(card);
    });
  } catch (error) {
    div.innerHTML = `<p style="color: red;">${error.message}</p>`;
    clearPageIntervals(); // Arrêter en cas d'erreur
  }
}

async function annulerCommandeUtilisateur(id) {
    if (!confirm("Êtes-vous sûr ? Voulez-vous vraiment annuler cette commande ?")) return;

    try {
        const response = await fetch('api/cancel_user_order.php', {
            method: 'POST',
            body: JSON.stringify({ id: id })
        });
        const data = await response.json();
        
        if (data.success) {
                    rafraichirHistorique(); // Mettre à jour l'affichage immédiatement
        } else {
            alert(data.message);
        }
    } catch (error) {
        console.error("Erreur annulation:", error);
        alert("Une erreur est survenue.");
    }
}

async function ouvrirPageHistorique() {
    location.href = 'orders.php';
}

function fermerPageHistorique() {
    location.href = 'index.php';
}

function ouvrirPageCart() {
  location.href = 'cart.php';
}

function fermerPageCart() {
  location.href = 'index.php';
}

function ouvrirPageCheckout() {
  if (!isLoggedIn) {
    ouvrirAuthModal();
    if (window.switchAuthTab) {
      window.switchAuthTab('login');
    }
    return;
  }
  if (Object.keys(panier).length === 0) {
    location.href = 'cart.php';
    return;
  }
  location.href = 'checkout.php';
}

function initialiserCheckout() {
  clearPageIntervals();
  checkSession().then(() => {
    if (!isLoggedIn) {
      ouvrirAuthModal();
      location.href = 'cart.php';
      return;
    }
    continuerInitialiserCheckout();
  });
}

function continuerInitialiserCheckout() {
  // Vérifier si le panier est vide
  if (Object.keys(panier).length === 0) {
    location.href = 'index.php';
    return;
  }

  // Remplir le récapitulatif
  const ul = document.getElementById("listePanierCheckout");
  if (!ul) return;
  ul.innerHTML = "";
  let total = 0;
  
  for (let nom in panier) {
    const item = panier[nom];
    const li = document.createElement("li");
    li.innerHTML = `<span>${item.quantite}x ${nom}</span> <span>${item.prix * item.quantite} F</span>`;
    ul.appendChild(li);
    total += item.prix * item.quantite;
  }
  
  calculerTotalCheckout(); // Calculer le total initial
}

function scrollToTop() {
  window.scrollTo(0, 0);
}

function calculerTotalCheckout() {
  let total = 0;
  for (let nom in panier) {
    total += panier[nom].prix * panier[nom].quantite;
  }
  document.getElementById("totalCheckout").textContent = total;
}

function fermerPageCheckout() {
  location.href = 'cart.php';
}

function recommander(id) {
  const commande = historique.find(c => c.id === id);
  if (commande) {
    if (confirm("Voulez-vous ajouter les articles de cette commande à votre panier actuel ?")) {
      for (let nom in commande.articles) {
        const item = commande.articles[nom];
        if (panier[nom]) {
          panier[nom].quantite += item.quantite;
        } else {
          panier[nom] = { ...item };
        }
      }
      sauvegarderPanier();
      afficherPanier();
      fermerPageHistorique(); // Retour à la boutique pour voir le panier mis à jour
    }
  }
}

function modifierQuantite(nom, delta) {
  if (panier[nom]) {
    panier[nom].quantite += delta;
    if (panier[nom].quantite <= 0) delete panier[nom];
    sauvegarderPanier();
    afficherPanier();
  }
}

function supprimerDuPanier(nom) {
  if (panier[nom]) {
    delete panier[nom];
    sauvegarderPanier();
    afficherPanier();
  }
}

function viderPanier() {
  if (Object.keys(panier).length === 0) return; // Rien à vider
  if (confirm("Voulez-vous vraiment vider tout votre panier ?")) {
    for (let member in panier) delete panier[member];
    sauvegarderPanier();
    afficherPanier();
  }
}

function afficherPanier() {
  const ul = document.getElementById("listePanier");
  if (ul) {
    ul.innerHTML = "";
  }
  let total = 0;
  let nombreArticles = 0;

  for (let nom in panier) {
    const item = panier[nom];
    if (ul) {
      const li = document.createElement("li");
      li.innerHTML = `
        <div class="panier-item-content">
          <div class="panier-header">
            <span>${nom}</span>
            <span>${item.prix * item.quantite} F</span>
          </div>
          <div class="panier-controls">
            <div class="qte-wrapper">
              <button class="btn-panier" onclick="modifierQuantite('${nom}', -1)">-</button>
              <span class="quantite" style="margin:0 10px">${item.quantite}</span>
              <button class="btn-panier" onclick="modifierQuantite('${nom}', 1)">+</button>
            </div>
            <button class="btn-supprimer" onclick="supprimerDuPanier('${nom}')" title="Supprimer"><i class="ri-delete-bin-line"></i></button>
          </div>
        </div>
      `;
      ul.appendChild(li);
    }
    total += item.prix * item.quantite;
    nombreArticles += item.quantite;
  }

  const totalElem = document.getElementById("total");
  if (totalElem) totalElem.textContent = total;
  
  // Mise à jour du compteur sur le bouton flottant (facultatif si supprimé du HTML)
  const compteurSpan = document.getElementById("compteur-panier");
  if (compteurSpan) {
    compteurSpan.textContent = nombreArticles;
    const btn = document.getElementById("btn-floating-panier");
    if (btn) {
        if (nombreArticles > 0) btn.classList.add('show');
        else btn.classList.remove('show');
    }
  }

  // Mise à jour du compteur texte dans le header
  const compteurHeader = document.getElementById("cart-counter-desktop");
  if (compteurHeader) {
    compteurHeader.textContent = `${nombreArticles} article(s)`;
  }

  // MISE À JOUR DU BADGE ORANGE (Dynamique)
  const badgeHeader = document.getElementById("cart-counter-badge");
  if (badgeHeader) {
    badgeHeader.textContent = nombreArticles;
    badgeHeader.style.display = nombreArticles > 0 ? 'flex' : 'none';
  }
}

async function toggleRecording() {
    const btnRecord = document.getElementById('btn-record-address');
    const recordStatus = document.getElementById('record-status');
    const audioPlayback = document.getElementById('audio-playback');

    // Vérifier si le micro est accessible
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        recordStatus.innerHTML = `
            <div class="micro-helper-box">
                <div class="micro-helper-header">
                    <i class="ri-mic-line"></i>
                    <span>Activez votre micro</span>
                </div>
                <p class="micro-helper-text">
                    Pour commander avec votre voix, vous devez autoriser le micro dans les réglages de votre navigateur (cliquez sur le <strong>cadenas</strong> en haut de l'écran).
                </p>
                <button onclick="window.location.reload()" class="btn-retry-micro">
                    <i class="ri-refresh-line"></i> J'ai activé, actualiser
                </button>
            </div>
        `;
        return;
    }

    // Si on n'enregistre pas, on demande l'autorisation et on démarre
    if (!mediaRecorder || mediaRecorder.state === 'inactive') {
        try {
            recordStatus.textContent = "Demande d'autorisation du micro...";

            // Demander l'accès au micro (déclenche la fenêtre du navigateur)
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });

            mediaRecorder = new MediaRecorder(stream);
            audioChunks = [];
            audioBlob = null;

            mediaRecorder.ondataavailable = event => {
                audioChunks.push(event.data);
            };

            mediaRecorder.onstop = () => {
                audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                const audioUrl = URL.createObjectURL(audioBlob);
                audioPlayback.src = audioUrl;
                audioPlayback.style.display = 'block';
                recordStatus.textContent = "✅ Enregistrement terminé. Vous pouvez l'écouter.";
                
                stream.getTracks().forEach(track => track.stop());
            };

            mediaRecorder.start();
            btnRecord.classList.add('recording');
            btnRecord.innerHTML = `<i class="ri-stop-circle-line"></i> Arrêter de parler`;
            recordStatus.textContent = "🎤 Je vous écoute... Parlez maintenant.";
            audioPlayback.style.display = 'none';
        } catch (err) {
            console.error("Erreur micro:", err);

            if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
                recordStatus.innerHTML = `
                    <div class="micro-helper-box">
                        <div class="micro-helper-header">
                            <i class="ri-mic-off-line"></i>
                            <span>Microphone bloqué</span>
                        </div>
                        <p class="micro-helper-text">
                            Vous avez refusé l'accès au micro. Pour continuer, veuillez l'autoriser dans les réglages de votre navigateur (icône <strong>cadenas</strong>).
                        </p>
                        <button onclick="toggleRecording()" class="btn-retry-micro">
                            <i class="ri-refresh-line"></i> Réessayer
                        </button>
                    </div>
                `;
            } else {
                recordStatus.innerHTML = `
                    <div class="micro-helper-box">
                        <p class="micro-helper-text">
                            <i class="ri-error-warning-line"></i> Impossible d'accéder au micro. Veuillez l'activer dans les réglages de votre téléphone.
                        </p>
                    </div>
                `;
            }
        }
    } else {
        mediaRecorder.stop();
        btnRecord.classList.remove('recording');
        btnRecord.innerHTML = `<i class="ri-mic-line"></i> Recommencer l'enregistrement`;
    }
}

function toggleAddressFields() {
    console.log("Changement de mode d'adresse détecté !"); // Ligne de débogage
    const mode = document.querySelector('input[name="address_mode"]:checked').value;
    const formFields = document.getElementById('address-form-fields');
    const vocalField = document.getElementById('address-vocal-field');

    if (mode === 'form') {
        console.log("Affichage du formulaire"); // Ligne de débogage
        formFields.style.display = 'block';
        vocalField.style.display = 'none';
    } else {
        console.log("Affichage de la description"); // Ligne de débogage
        formFields.style.display = 'none';
        vocalField.style.display = 'block';
    }
}

function validerCommande() {
  const telephone = document.getElementById("telephone").value.trim();
  const paiementRadio = document.querySelector('input[name="paiement"]:checked');
  const paiement = paiementRadio ? paiementRadio.value : null;
  const addressMode = document.querySelector('input[name="address_mode"]:checked').value;

  let isAddressValid = false;
  if (addressMode === 'form') {
      const quartier = document.getElementById("quartier").value.trim();
      if (quartier) {
          isAddressValid = true;
      }
  } else { // mode 'vocal'
      if (audioBlob) { // On vérifie si un enregistrement a été fait
          isAddressValid = true;
      }
  }

  if (!isAddressValid || !telephone || !paiement) {
    alert("Veuillez remplir tous les champs requis pour la livraison et choisir un mode de paiement.");
    return;
  }
  
  if(confirm("Confirmez-vous la commande ? Vous paierez à la réception du colis.")) {
      finaliserCommande();
  }
}

async function finaliserCommande() {
    const addressMode = document.querySelector('input[name="address_mode"]:checked').value;
    
    // 1. Créer un objet FormData pour envoyer les données et le fichier
    const formData = new FormData();

    // 2. Préparer les informations client et les articles
    let customerInfo;
    if (addressMode === 'form') {
        customerInfo = {
            quartier: document.getElementById("quartier").value.trim(),
            rue: '',
            porte: '',
            adresse_vocale: null,
            telephone: document.getElementById("telephone").value.trim(),
            paiement: document.querySelector('input[name="paiement"]:checked').value
        };
    } else { // mode 'vocal'
        if (!audioBlob) {
            alert("Veuillez enregistrer votre adresse vocale avant de commander.");
            return;
        }
        customerInfo = {
            quartier: null,
            rue: null,
            porte: null,
            adresse_vocale: 'audio_address.webm', // Nom de fichier placeholder, le vrai nom sera généré côté serveur
            telephone: document.getElementById("telephone").value.trim(),
            paiement: document.querySelector('input[name="paiement"]:checked').value
        };
        // Ajouter le fichier audio au FormData
        formData.append('audio_address', audioBlob, 'address.webm');
    }

    const orderData = {
        customer: customerInfo,
        items: Object.values(panier),
        total: parseFloat(document.getElementById("totalCheckout").textContent)
    };

    // 3. Ajouter les données JSON au FormData
    formData.append('orderData', JSON.stringify(orderData));

    try {
        // 4. Envoyer le FormData au script PHP
        const response = await fetch('api/create_order.php', {
            method: 'POST',
            // IMPORTANT: Ne pas mettre de header 'Content-Type', le navigateur le fera pour nous
            body: formData, 
        });

        const result = await response.json();

        if (!response.ok) {
            // On combine le message général et le détail technique pour un débogage plus facile
            const errorMessage = (result.message || 'Erreur du serveur.') + (result.error_detail ? `\n\nDétails techniques: ${result.error_detail}` : '');
            throw new Error(errorMessage);
        }

        // --- Si la commande est enregistrée avec succès ---
        const msg = document.getElementById("confirmationMessage");
        msg.textContent = "✅ Commande enregistrée ! On vous contactera pour la livraison.";
        msg.style.color = "#27ae60";

        // Vider le panier
        for (let member in panier) delete panier[member];
        sauvegarderPanier();
        
        // Réinitialiser l'enregistrement audio
        audioBlob = null;
        document.getElementById('audio-playback').style.display = 'none';
        document.getElementById('record-status').textContent = '';
        document.getElementById('btn-record-address').innerHTML = `<i class="ri-mic-line"></i> Démarrer l'enregistrement`;

        setTimeout(() => {
            fermerPageCheckout();
            afficherPanier();
            msg.textContent = "";
        }, 2500);

    } catch (error) {
        console.error('Erreur lors de la finalisation de la commande:', error);
        alert('Une erreur est survenue lors de la commande :\n\n' + error.message);
    }
}

// --- GESTION AUTHENTIFICATION ---

async function checkSession() {
  try {
    const response = await fetch('api/check_session.php');
    const data = await response.json();
    if (data.isLoggedIn) {
      isLoggedIn = true;
      currentUser = data.user;
      updateUserUI(true);
    } else {
      isLoggedIn = false;
      updateUserUI(false);
    }
  } catch (error) {
    console.error("Erreur vérification session", error);
  }
}

function updateUserUI(connected) {
  const nameDisplay = document.getElementById('user-name-display');
  const userAccount = document.getElementById('user-menu');
  const mobileMenuBtn = document.getElementById('btn-menu-mobile');
  const btnLogout = document.getElementById('btn-logout');
  const btnLogoutMobile = document.getElementById('btn-logout-mobile');
  const adminLink = document.getElementById('admin-link');
  const adminLinkDesktop = document.getElementById('admin-link-desktop');
  const historyLink = document.getElementById('history-link');
  const historyLinkDesktop = document.getElementById('history-link-desktop');
  const profileLinkMobile = document.getElementById('profile-link-mobile');
  const mobileGreeting = document.getElementById('mobile-greeting');
  
  if (connected && currentUser) {
    const heure = new Date().getHours();
    const salutation = (heure >= 18) ? "Bonsoir" : "Bonjour";

    nameDisplay.innerHTML = `${salutation}, ${currentUser.nom}`;
    if (mobileGreeting) mobileGreeting.textContent = `${salutation}, ${currentUser.nom}`;
    if (userAccount) userAccount.classList.add('mobile-hidden');
    if (mobileMenuBtn) mobileMenuBtn.classList.add('mobile-visible');
    if (btnLogout) btnLogout.style.display = 'flex';
    if (btnLogoutMobile) btnLogoutMobile.style.display = 'flex';
    if (historyLink) historyLink.style.display = 'flex';
    if (historyLinkDesktop) historyLinkDesktop.style.display = 'flex';
    if (profileLinkMobile) profileLinkMobile.style.display = 'flex';

    // Afficher le lien admin si l'utilisateur est un admin
    if (currentUser.isAdmin) {
      adminLink.style.display = 'flex';
      if (adminLinkDesktop) adminLinkDesktop.style.display = 'flex';
    } else {
      adminLink.style.display = 'none';
      if (adminLinkDesktop) adminLinkDesktop.style.display = 'none';
    }
  } else {
    nameDisplay.innerHTML = "Se connecter";
    if (mobileGreeting) mobileGreeting.textContent = "Bienvenue";
    if (userAccount) userAccount.classList.remove('mobile-hidden');
    if (mobileMenuBtn) mobileMenuBtn.classList.remove('mobile-visible');
    if (btnLogout) btnLogout.style.display = 'none';
    if (btnLogoutMobile) btnLogoutMobile.style.display = 'none';
    if (historyLink) historyLink.style.display = 'none';
    if (profileLinkMobile) profileLinkMobile.style.display = 'none';
    adminLink.style.display = 'none';
    if (adminLinkDesktop) adminLinkDesktop.style.display = 'none';
  }
}

function ouvrirAuthModal() {
  document.getElementById('authModal').style.display = 'flex';
}

window.fermerAuthModal = function() {
  document.getElementById('authModal').style.display = 'none';
}
window.ouvrirAuthModal = ouvrirAuthModal; // Rendre global

window.switchAuthTab = function(tab) {
  const loginForm = document.getElementById('loginForm');
  const registerForm = document.getElementById('registerForm');
  const btnLogin = document.getElementById('tab-login');
  const btnRegister = document.getElementById('tab-register');

  if (tab === 'login') {
    loginForm.style.display = 'block';
    registerForm.style.display = 'none';
    btnLogin.classList.add('active');
    btnRegister.classList.remove('active');
  } else {
    loginForm.style.display = 'none';
    registerForm.style.display = 'block';
    btnLogin.classList.remove('active');
    btnRegister.classList.add('active');
  }
}

window.togglePassword = function(fieldId) {
  const field = document.getElementById(fieldId);
  field.type = field.type === 'password' ? 'text' : 'password';
}

function setupAuthForms() {
  // Login
  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const telephone = document.getElementById('loginTelephone').value;
      const password = document.getElementById('loginPassword').value;

      const body = new URLSearchParams();
      body.append('telephone', telephone);
      body.append('password', password);

      const res = await fetch('api/login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: body
      });
      const data = await res.json();

      if (data.success) {
        await checkSession(); // Rafraîchir l'état et ATTENDRE la réponse
        fermerAuthModal();
        // Si le panier n'est pas vide, on propose d'aller à la caisse
        if (Object.keys(panier).length > 0) ouvrirPageCheckout();
      } else {
        alert(data.message);
      }
    });
  }

  // Register
  const registerForm = document.getElementById('registerForm');
  if (registerForm) {
    registerForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const nom = document.getElementById('regNom').value;
      const telephone = document.getElementById('regTelephone').value;
      const password = document.getElementById('regPassword').value;

      const body = new URLSearchParams();
      body.append('nom', nom);
      body.append('telephone', telephone);
      body.append('password', password);

      const res = await fetch('api/register.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: body
      });
      const data = await res.json();

      if (data.success) {
        await checkSession(); // Rafraîchir l'état et ATTENDRE la réponse
        fermerAuthModal();
      } else {
        alert(data.message);
      }
    });
  }
}

function setupResetPasswordForms() {
    const requestForm = document.getElementById('requestResetForm');
    const doResetForm = document.getElementById('doResetForm');

    // Étape 1: Demande de code
    if (requestForm) {
      requestForm.addEventListener('submit', async (e) => {
          e.preventDefault();
          const nom = document.getElementById('resetNom').value;
          const telephone = document.getElementById('resetTelephone').value;
          if (!telephone || !nom) return;

          const res = await fetch('api/request_password_reset.php', {
              method: 'POST',
              body: JSON.stringify({ telephone, nom })
          });
          const data = await res.json();

          if (data.success) {
              afficherNotification(data.message);
              // Passer à l'étape 2
              document.getElementById('resetStep1').style.display = 'none';
              document.getElementById('resetStep2').style.display = 'block';
          } else {
              alert(data.message || "Une erreur est survenue.");
          }
      });
    }

    // Étape 2: Envoi du code et du nouveau mot de passe
    if (doResetForm) {
      doResetForm.addEventListener('submit', async (e) => {
          e.preventDefault();
          const telephone = document.getElementById('resetTelephone').value; // On réutilise le numéro de l'étape 1
          const otp = document.getElementById('resetOtp').value;
          const new_password = document.getElementById('resetNewPassword').value;

          const res = await fetch('api/reset_password.php', {
              method: 'POST',
              body: JSON.stringify({ telephone, otp, new_password })
          });
          const data = await res.json();

          if (data.success) {
              afficherNotification(data.message);
              closeResetPasswordModal();
              ouvrirAuthModal(); // Ouvre la modale de connexion
          } else {
              alert(data.message || "Une erreur est survenue.");
          }
      });
    }
}

function openResetPasswordModal() {
    fermerAuthModal();
    document.getElementById('resetPasswordModal').style.display = 'flex';
}
function closeResetPasswordModal() {
    document.getElementById('resetPasswordModal').style.display = 'none';
}

async function logout() {
  clearPageIntervals();
  await fetch('api/logout.php');
  isLoggedIn = false;
  currentUser = null;
  updateUserUI(false);

  // Si on est sur une page spécifique qui nécessite d'être connecté (comme le checkout ou le profil), on redirige vers l'accueil
  const currentPath = window.location.pathname;
  if (currentPath.includes('checkout.php') || currentPath.includes('profile.php') || currentPath.includes('orders.php')) {
      location.href = 'index.php';
  } else {
      // Sinon on rafraîchit simplement la page pour mettre à jour l'affichage
      location.reload();
  }
}

async function ouvrirPageProfil() {
    const isProfilePage = !!document.getElementById('profilPage');
    if (!isProfilePage) {
        location.href = 'profile.php';
        return;
    }

    clearPageIntervals();
    
    // Charger les infos
    try {
        const res = await fetch('api/get_profile.php');
        const data = await res.json();
        if(data.success) {
            document.getElementById('profilNom').value = data.user.nom;
            document.getElementById('profilTelephone').value = data.user.telephone;
        }
    } catch(e) {
        console.error("Erreur chargement profil", e);
    }
}

function fermerPageProfil() {
    location.href = 'index.php';
}
