<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DOM - Inscription</title>
  <!-- Bootstrap et Icônes en local (Hors ligne) -->
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <link rel="stylesheet" href="../bootstrap-icons/bootstrap-icons.css">
  <!-- Votre CSS personnalisé -->
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 py-4">

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10 col-xl-9">
        
        <!-- Carte principale -->
        <div class="login-card bg-white p-3 shadow-lg">
          <div class="row g-0 h-100">
            
            <!-- Panneau de gauche (Branding) -->
            <div class="col-md-6 d-none d-md-block h-100">
              <div class="login-left-panel d-flex flex-column justify-content-between text-white p-5 h-100">
                <div>
                  <i class="bi bi-asterisk fs-3"></i>
                </div>
                
                <div>
                  <p class="mb-2 fw-medium text-white-50">Rejoignez-nous</p>
                  <h2 class="fw-bold">Créez votre compte et faites-vous livrer vos provisions en un clic.</h2>
                </div>
              </div>
            </div>

            <!-- Panneau de droite (Formulaire) -->
            <div class="col-md-6 d-flex align-items-center justify-content-center">
              <div class="login-form-wrapper w-100 p-4 p-md-5">
                
                <!-- Logo DOM -->
                <div class="text-center text-md-start mb-4">
                  <img src="IMG-20260712-WA0000.jpg" alt="DOM Logo" class="login-logo">
                </div>

                <h3 class="fw-bold mb-2">Créer un compte</h3>
                <p class="text-muted small mb-4">Rejoignez dom pour gérer vos commandes et provisions facilement.</p>

                <!-- Formulaire d'inscription -->
                <form id="registerForm">
                  <div class="mb-3">
                    <label for="username" class="form-label fw-bold small">Nom d'utilisateur</label>
                    <input type="text" class="form-control custom-input" id="username" placeholder="Votre nom d'utilisateur" required>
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

                  <button type="submit" class="btn btn-dom-blue w-100 fw-bold py-2 mb-4">S'inscrire</button>
                </form>

                <!-- Séparateur -->
                <div class="d-flex align-items-center my-4">
                  <hr class="flex-grow-1 text-muted">
                  <span class="px-3 text-muted small">ou s'inscrire avec</span>
                  <hr class="flex-grow-1 text-muted">
                </div>

                <!-- Boutons Réseaux Sociaux -->
                <div class="d-flex gap-2 justify-content-center mb-4">
                  <button class="btn btn-social flex-grow-1"><i class="bi bi-google text-danger"></i></button>
                  <button class="btn btn-social flex-grow-1"><i class="bi bi-facebook text-primary"></i></button>
                  <button class="btn btn-social flex-grow-1"><i class="bi bi-apple"></i></button>
                </div>

                <!-- Lien vers la connexion -->
                <div class="text-center small">
                  <span class="text-muted">Déjà un compte ?</span> 
                  <a href="../index.php" class="text-dom-blue fw-bold text-decoration-none">Se connecter</a>
                </div>

              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Bootstrap JS et Script perso en local -->
  <script src="../js/bootstrap.bundle.min.js"></script>
  <script src="../js/inscription.js"></script>
</body>
</html>