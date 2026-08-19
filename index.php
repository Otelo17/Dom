<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DOM - Connexion</title>
  <!-- Bootstrap 5 CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 py-4">

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10 col-xl-9">
        
        <!-- Carte principale -->
        <div class="login-card bg-white p-3 shadow-lg">
          <div class="row g-0 h-100">
            
            <!-- Panneau de gauche (Branding & Image) -->
            <div class="col-md-6 d-none d-md-block h-100">
              <div class="login-left-panel d-flex flex-column justify-content-between text-white p-5 h-100">
                <!-- Icône ou petit logo en haut à gauche -->
                <div>
                  <i class="bi bi-asterisk fs-3"></i>
                </div>
                
                <!-- Texte d'accroche -->
                <div>
                  <p class="mb-2 fw-medium text-white-50">Gagnez du temps</p>
                  <h2 class="fw-bold">Accédez à votre espace personnel pour commander vos provisions en toute simplicité.</h2>
                </div>
              </div>
            </div>

            <!-- Panneau de droite (Formulaire) -->
            <div class="col-md-6 d-flex align-items-center justify-content-center">
              <div class="login-form-wrapper w-100 p-4 p-md-5">
                
                <!-- Logo DOM -->
                <div class="text-center text-md-start mb-4">
                  <img src="assets/images/IMG-20260712-WA0000-removebg-preview.png" alt="DOM Logo" class="login-logo">
                </div>

                <h3 class="fw-bold mb-2">Se connecter</h3>
                <p class="text-muted small mb-4">Accédez à vos commandes, vos adresses et vos favoris n'importe où, n'importe quand.</p>

                <!-- Formulaire -->
                <form id="loginForm">
                  <div class="mb-3">
                    <label for="text" class="form-label fw-bold small">Votre nom d'utilisateur</label>
                    <input type="text" class="form-control custom-input" id="text" placeholder="user123" required>
                  </div>
                  
                  <div class="mb-4 position-relative">
                    <label for="password" class="form-label fw-bold small">Mot de passe</label>
                    <div class="input-group">
                      <input type="password" class="form-control custom-input border-end-0" id="password" placeholder="••••••••••" required>
                      <span class="input-group-text bg-white border-start-0 cursor-pointer" id="togglePassword">
                        <i class="bi bi-eye text-muted"></i>
                      </span>
                    </div>
                  </div>

                  <button type="submit" class="btn btn-dom-blue w-100 fw-bold py-2 mb-4">Se connecter</button>
                </form>

                <!-- Séparateur -->
                <div class="d-flex align-items-center my-4">
                  <hr class="flex-grow-1 text-muted">
                  <span class="px-3 text-muted small">ou continuer avec</span>
                  <hr class="flex-grow-1 text-muted">
                </div>

                <!-- Boutons Réseaux Sociaux -->
                <div class="d-flex gap-2 justify-content-center mb-4">
                  <button class="btn btn-social flex-grow-1"><i class="bi bi-google text-danger"></i></button>
                  <button class="btn btn-social flex-grow-1"><i class="bi bi-facebook text-primary"></i></button>
                  <button class="btn btn-social flex-grow-1"><i class="bi bi-apple"></i></button>
                </div>

                <!-- Lien d'inscription -->
                <div class="text-center small">
                  <span class="text-muted">Pas encore de compte ?</span> 
                  <a href="pages/inscription.php" class="text-dom-blue fw-bold text-decoration-none">S'inscrire</a>
                </div>

              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/connexion.js"></script>
</body>
</html>