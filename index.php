<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DOM - Vos provisions livrées chez vous</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Feuille de style personnalisée -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Header -->
  <header class="bg-white border-bottom sticky-top py-2 px-4">
    <div class="container-fluid d-flex align-items-center justify-content-between">
      
      <!-- Logo -->
      <a href="#" class="d-flex align-items-center text-decoration-none text-dom-blue fw-bold fs-3">
        <i class="bi bi-house-door-fill text-warning me-2"></i> dom
      </a>

      <!-- Barre de recherche -->
      <div class="flex-grow-1 mx-4" style="max-width: 600px;">
        <div class="input-group">
          <input type="text" class="form-control bg-light border-end-0" placeholder="Rechercher un produit, un pack...">
          <button class="btn btn-dom-blue px-4" type="button">
            <i class="bi bi-search"></i>
          </button>
        </div>
      </div>

      <!-- Actions Droite -->
      <div class="d-flex align-items-center gap-4 text-secondary small">
        <div class="dropdown cursor-pointer">
          <i class="bi bi-geo-alt-fill text-dom-blue me-1"></i>
          <span class="fw-medium text-dark">Kinshasa, Gombe</span>
          <i class="bi bi-chevron-down ms-1"></i>
        </div>
        
        <div class="position-relative cursor-pointer">
          <i class="bi bi-cart3 fs-4 text-dom-blue"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            2
          </span>
        </div>

        <div class="cursor-pointer">
          <i class="bi bi-person-circle fs-3 text-dom-blue"></i>
        </div>
      </div>

    </div>
  </header>

  <!-- Main Layout -->
  <div class="container-fluid py-4 px-4">
    <div class="row g-4">
      
      <!-- Sidebar Left -->
      <aside class="col-lg-3 col-xl-2">
        <div class="sidebar-card text-white shadow-sm mb-3">
          
          <!-- Item Accueil actif -->
          <a href="#" class="sidebar-item-active mb-3">
            <i class="bi bi-house-door-fill fs-5"></i>
            <span>Accueil</span>
          </a>
 
          <div class="sidebar-menu">
            <!-- MON COMPTE -->
            <div class="text-uppercase fw-bold mb-2 px-2 sidebar-heading">Mon Compte</div>
            <a href="#"><i class="bi bi-journal-text"></i> Mes commandes</a>
            <a href="#"><i class="bi bi-heart"></i> Favoris</a>
            <a href="#"><i class="bi bi-geo-alt"></i> Adresses</a>
            <a href="#"><i class="bi bi-star"></i> Fidélité & Bonus</a>
            <a href="#"><i class="bi bi-credit-card"></i> Moyens de paiement</a>
            <a href="#"><i class="bi bi-gear"></i> Paramètres</a>

            <!-- SERVICE PRINCIPAL -->
            <div class="text-uppercase fw-bold mt-3 mb-2 px-2 sidebar-heading">Service Principal</div>
            <a href="#"><i class="bi bi-box-seam"></i> Packs & Provisions</a>
            <a href="#"><i class="bi bi-grid-fill"></i> Catégories</a>
            <a href="#"><i class="bi bi-basket-fill"></i> Produits</a>

            <!-- AUTRES SERVICES -->
            <div class="text-uppercase fw-bold mt-3 mb-2 px-2 sidebar-heading">Autres Services (Bientôt)</div>
            <a href="#"><i class="bi bi-plus-circle-fill"></i> Pharmacie</a>
            <a href="#"><i class="bi bi-cup-hot-fill"></i> Restaurants</a>
            <a href="#"><i class="bi bi-car-front-fill"></i> Transport</a>
            <a href="#"><i class="bi bi-file-earmark-text-fill"></i> Paiement de factures</a>
          </div>

        </div>

        <!-- Banner Promo Sidebar -->
        <div class="bg-dom-blue-light rounded-4 p-3 text-center border border-primary-subtle">
          <h6 class="fw-bold text-dom-blue mb-1">Livraison rapide</h6>
          <p class="text-muted small mb-2">en 24h partout dans Kinshasa</p>
          <div class="my-2">
            <i class="bi bi-truck fs-1 text-dom-blue"></i>
          </div>
          <button class="btn btn-dom-blue btn-sm w-100 rounded-3 mt-1">En savoir plus</button>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="col-lg-9 col-xl-10">
        
        <!-- Hero Banner -->
        <div class="hero-banner text-white p-4 p-md-5 mb-4 position-relative overflow-hidden d-flex align-items-center justify-content-between">
          <div class="z-1 hero-text-container">
            <h1 class="fw-extrabold display-6 mb-2">Vos provisions,<br>livrées chez vous</h1>
            <p class="text-white-50 small mb-4">Commandez vos packs ou produits et faites-vous livrer rapidement.</p>
            <button class="btn btn-dom-yellow rounded-3 px-4 py-2">Découvrir les packs</button>
          </div>
          <div class="bg-white bg-opacity-20 border border-white border-opacity-25 text-center p-3 rounded-4 d-none d-md-block">
            <small class="text-white-50 d-block">Livraison</small>
            <span class="fw-bold fs-5">en 24h</span>
          </div>
        </div>

        <!-- Badges Réassurance -->
        <div class="row g-3 mb-4">
          <div class="col-6 col-md-3">
            <div class="card card-custom p-3 d-flex flex-row align-items-center gap-3 bg-white h-100">
              <i class="bi bi-gift text-dom-blue fs-2"></i>
              <div>
                <strong class="d-block small">Large choix</strong>
                <small class="text-muted badge-subtext">Produits de qualité</small>
              </div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="card card-custom p-3 d-flex flex-row align-items-center gap-3 bg-white h-100">
              <i class="bi bi-tag text-danger fs-2"></i>
              <div>
                <strong class="d-block small">Prix compétitifs</strong>
                <small class="text-muted badge-subtext">Meilleures offres</small>
              </div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="card card-custom p-3 d-flex flex-row align-items-center gap-3 bg-white h-100">
              <i class="bi bi-shield-check text-success fs-2"></i>
              <div>
                <strong class="d-block small">Paiement sécurisé</strong>
                <small class="text-muted badge-subtext">100% sécurisé</small>
              </div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="card card-custom p-3 d-flex flex-row align-items-center gap-3 bg-white h-100">
              <i class="bi bi-truck text-warning fs-2"></i>
              <div>
                <strong class="d-block small">Livraison rapide</strong>
                <small class="text-muted badge-subtext">À domicile</small>
              </div>
            </div>
          </div>
        </div>

        <!-- Section Nos Packs -->
        <section class="mb-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold m-0">Nos Packs</h5>
            <a href="#" class="text-dom-blue fw-semibold text-decoration-none small">Voir tous les packs &rarr;</a>
          </div>

          <div class="row g-3">
            <!-- Pack 1 -->
            <div class="col-12 col-sm-6 col-xl-3">
              <div class="card card-custom p-3 h-100 d-flex flex-column justify-content-between bg-white">
                <div>
                  <div class="bg-light rounded-3 p-4 text-center text-muted mb-3">
                    <i class="bi bi-box-seam fs-1"></i>
                  </div>
                  <h6 class="fw-bold mb-1">Pack Essentiel</h6>
                  <p class="text-muted small">Les produits de base pour vos besoins quotidiens.</p>
                </div>
                <div>
                  <h5 class="text-dom-blue fw-bold mb-2">$50.00</h5>
                  <button class="btn btn-dom-blue w-100 rounded-3">Commander</button>
                </div>
              </div>
            </div>

            <!-- Pack 2 -->
            <div class="col-12 col-sm-6 col-xl-3">
              <div class="card card-custom p-3 h-100 d-flex flex-column justify-content-between bg-white">
                <div>
                  <div class="bg-light rounded-3 p-4 text-center text-muted mb-3">
                    <i class="bi bi-box-seam fs-1"></i>
                  </div>
                  <h6 class="fw-bold mb-1">Pack Complément</h6>
                  <p class="text-muted small">Complétez vos besoins avec plus de choix.</p>
                </div>
                <div>
                  <h5 class="text-dom-blue fw-bold mb-2">$100.00</h5>
                  <button class="btn btn-dom-blue w-100 rounded-3">Commander</button>
                </div>
              </div>
            </div>

            <!-- Pack 3 -->
            <div class="col-12 col-sm-6 col-xl-3">
              <div class="card card-custom p-3 h-100 d-flex flex-column justify-content-between bg-white">
                <div>
                  <div class="bg-light rounded-3 p-4 text-center text-muted mb-3">
                    <i class="bi bi-box-seam fs-1"></i>
                  </div>
                  <h6 class="fw-bold mb-1">Pack Complet</h6>
                  <p class="text-muted small">Le pack idéal pour toute la famille.</p>
                </div>
                <div>
                  <h5 class="text-dom-blue fw-bold mb-2">$150.00</h5>
                  <button class="btn btn-dom-blue w-100 rounded-3">Commander</button>
                </div>
              </div>
            </div>

            <!-- Pack 4 -->
            <div class="col-12 col-sm-6 col-xl-3">
              <div class="card card-custom p-3 h-100 d-flex flex-column justify-content-between bg-white">
                <div>
                  <div class="bg-light rounded-3 p-4 text-center text-muted mb-3">
                    <i class="bi bi-box-seam fs-1"></i>
                  </div>
                  <h6 class="fw-bold mb-1">Pack Sélection</h6>
                  <p class="text-muted small">Choisissez vos produits et recevez des bonus.</p>
                </div>
                <div>
                  <small class="text-muted d-block badge-subtext">À partir de</small>
                  <h5 class="text-dom-blue fw-bold mb-2">$200.00</h5>
                  <button class="btn btn-dom-blue w-100 rounded-3">Commander</button>
                </div>
              </div>
            </div>

          </div>
        </section>

        <!-- Bottom Widgets -->
        <div class="row g-3">
          <div class="col-12 col-md-4">
            <div class="card card-custom p-3 bg-white d-flex flex-row justify-content-between align-items-center">
              <div>
                <small class="text-muted d-block">Solde fidélité</small>
                <h4 class="text-dom-blue fw-bold m-0">1 250 pts</h4>
                <a href="#" class="small text-dom-blue text-decoration-none fw-semibold">Voir mon compte &rarr;</a>
              </div>
              <div class="bg-dom-blue-light p-3 rounded-circle text-dom-blue">
                <i class="bi bi-star fs-4"></i>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-4">
            <div class="card card-custom p-3 bg-white d-flex flex-row justify-content-between align-items-center">
              <div>
                <small class="text-muted d-block">Mes commandes</small>
                <h5 class="fw-bold m-0">2 en cours</h5>
                <a href="#" class="small text-dom-blue text-decoration-none fw-semibold">Voir mes commandes &rarr;</a>
              </div>
              <div class="bg-dom-blue-light p-3 rounded-circle text-dom-blue">
                <i class="bi bi-receipt fs-4"></i>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-4">
            <div class="card card-custom p-3 bg-white d-flex flex-row justify-content-between align-items-center">
              <div>
                <strong class="d-block small">Besoin d'aide ?</strong>
                <small class="text-muted d-block">Contactez notre support</small>
                <small class="text-muted badge-subtext">Nous sommes là pour vous aider</small>
              </div>
              <div class="bg-dom-blue-light p-3 rounded-circle text-dom-blue">
                <i class="bi bi-headset fs-4"></i>
              </div>
            </div>
          </div>
        </div>

      </main>
    </div>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>