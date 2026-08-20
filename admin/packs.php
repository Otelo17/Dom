<?php
// ==========================================
// 1. TRAITEMENT PHP & ACTIONS CRUD
// ==========================================
// require_once '../config/db.php'; // Décommentez pour la BDD

// Traitement de l'ajout ou modification d'un pack
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_pack'])) {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $description = $_POST['description'];
    // Vérification des cases à cocher pour les affichages
    $affiche_accueil = isset($_POST['affiche_accueil']) ? 1 : 0;
    $affiche_page_packs = isset($_POST['affiche_page_packs']) ? 1 : 0;

    /*
    Exemple de requête SQL (INSERT ou UPDATE) :
    if (empty($_POST['pack_id'])) {
        $stmt = $pdo->prepare("INSERT INTO packs (nom, prix, description, affiche_accueil, affiche_page_packs) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prix, $description, $affiche_accueil, $affiche_page_packs]);
    } else {
        $stmt = $pdo->prepare("UPDATE packs SET nom=?, prix=?, description=?, affiche_accueil=?, affiche_page_packs=? WHERE id=?");
        $stmt->execute([$nom, $prix, $description, $affiche_accueil, $affiche_page_packs, $_POST['pack_id']]);
    }
    */
}

// Données de démonstration (Prêtes à remplacer par un SELECT * FROM packs)
$packs = [
    [
        'id' => 1,
        'nom' => 'Pack Mensuel Famille',
        'prix' => '85.00',
        'description' => '25kg Riz, 5L Huile, Sucre, Lait et Farine',
        'affiche_accueil' => 1,
        'affiche_page_packs' => 1
    ],
    [
        'id' => 2,
        'nom' => 'Pack Étudiant Essentiel',
        'prix' => '30.00',
        'description' => 'Pâtes, Sauce tomate, Huile, Biscuits, Boissons',
        'affiche_accueil' => 0,
        'affiche_page_packs' => 1
    ],
    [
        'id' => 3,
        'nom' => 'Pack Petit-Déjeuner DOM',
        'prix' => '25.00',
        'description' => 'Café, Lait en poudre, Pain, Beurre, Jam',
        'affiche_accueil' => 1,
        'affiche_page_packs' => 0
    ]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DOM Admin - Gestion des Packs</title>
  
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <link rel="stylesheet" href="../bootstrap-icons/bootstrap-icons.css">
  
  <style>
    :root {
      --dom-blue: #0047BA;
      --dom-blue-dark: #002366;
      --dom-yellow: #FFCC00;
      --sidebar-width: 260px;
    }

    body { background-color: #f4f6fb; font-family: system-ui, -apple-system, sans-serif; }

    .admin-sidebar {
      width: var(--sidebar-width);
      min-height: 100vh;
      background-color: var(--dom-blue-dark);
      position: fixed;
      top: 0; left: 0; z-index: 1000;
    }

    .sidebar-brand { padding: 1.5rem; font-weight: 800; color: #fff; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }

    .admin-menu a {
      display: flex; align-items: center; gap: 0.85rem;
      padding: 0.75rem 1.25rem; color: rgba(255, 255, 255, 0.75);
      text-decoration: none; font-size: 0.9rem; font-weight: 500;
    }

    .admin-menu a:hover, .admin-menu a.active {
      color: #fff; background-color: rgba(255, 255, 255, 0.1);
      border-left: 4px solid var(--dom-yellow);
    }

    .admin-menu .section-title {
      font-size: 0.68rem; text-transform: uppercase;
      letter-spacing: 0.08em; color: rgba(255, 255, 255, 0.4);
      padding: 1rem 1.25rem 0.25rem; font-weight: 700;
    }

    .main-wrapper { margin-left: var(--sidebar-width); padding: 2rem; }
    .table-card { border: none; border-radius: 1rem; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.05); }
    .form-switch .form-check-input { width: 2.5em; height: 1.25em; cursor: pointer; }
  </style>
</head>
<body>

  <!-- SIDEBAR -->
  <aside class="admin-sidebar">
    <div class="sidebar-brand d-flex align-items-center justify-content-between">
      <span><i class="bi bi-shield-lock-fill text-warning me-2"></i>DOM Admin</span>
    </div>
    <nav class="admin-menu mt-2">
      <span class="section-title">Général</span>
      <a href="index.php"><i class="bi bi-speedometer2"></i> Tableau de bord</a>

      <span class="section-title">Gestion Ventes</span>
      <a href="commandes.php"><i class="bi bi-receipt"></i> Commandes</a>
      <a href="livraisons.php"><i class="bi bi-truck"></i> Livraisons</a>
      <a href="paiements.php"><i class="bi bi-credit-card"></i> Paiements</a>

      <span class="section-title">Catalogue</span>
      <a href="produits.php"><i class="bi bi-box-seam"></i> Produits</a>
      <a href="packs.php" class="active"><i class="bi bi-boxes"></i> Packs & Provisions</a>
      <a href="categories.php"><i class="bi bi-grid"></i> Catégories</a>
      <a href="marques.php"><i class="bi bi-tags"></i> Marques</a>

      <span class="section-title">Utilisateurs</span>
      <a href="clients.php"><i class="bi bi-people"></i> Clients</a>
      <a href="fidelite.php"><i class="bi bi-star"></i> Programme Fidélité</a>

      <hr class="border-secondary my-3 opacity-25">
      <a href="../index.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Voir le site</a>
      <a href="../logout.php" class="text-danger"><i class="bi bi-power"></i> Déconnexion</a>
    </nav>
  </aside>

  <!-- CONTENU PRINCIPAL -->
  <main class="main-wrapper">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="fw-bold m-0">Gestion des Packs & Offres</h3>
        <p class="text-muted small m-0">Créez vos ensembles de produits et contrôlez leur visibilité sur le site</p>
      </div>
      
      <button class="btn btn-primary rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#modalPack" onclick="resetForm()">
        <i class="bi bi-plus-lg me-1"></i> Créer un Pack
      </button>
    </div>

    <!-- TABLEAU DE GESTION DES PACKS -->
    <div class="card table-card bg-white p-4">
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Nom du Pack</th>
              <th>Prix</th>
              <th>Description</th>
              <th>Visibilité Accueil</th>
              <th>Visibilité Page Packs</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($packs as $pack): ?>
            <tr>
              <td>#<?= $pack['id'] ?></td>
              <td class="fw-bold"><?= htmlspecialchars($pack['nom']) ?></td>
              <td>$<?= number_format($pack['prix'], 2) ?></td>
              <td class="text-muted small" style="max-width: 250px;"><?= htmlspecialchars($pack['description']) ?></td>
              
              <!-- Badge & Interrupteur Accueil -->
              <td>
                <span class="badge <?= $pack['affiche_accueil'] ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>">
                  <i class="bi bi-house me-1"></i><?= $pack['affiche_accueil'] ? 'Visible' : 'Masqué' ?>
                </span>
              </td>

              <!-- Badge & Interrupteur Page Packs -->
              <td>
                <span class="badge <?= $pack['affiche_page_packs'] ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' ?>">
                  <i class="bi bi-grid me-1"></i><?= $pack['affiche_page_packs'] ? 'Visible' : 'Masqué' ?>
                </span>
              </td>

              <!-- Actions CRUD -->
              <td class="text-end">
                <button class="btn btn-sm btn-light text-primary me-1" 
                        onclick='editPack(<?= json_encode($pack) ?>)' 
                        data-bs-toggle="modal" 
                        data-bs-target="#modalPack" 
                        title="Éditer le pack">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <a href="packs.php?action=delete&id=<?= $pack['id'] ?>" 
                   class="btn btn-sm btn-light text-danger" 
                   onclick="return confirm('Supprimer ce pack ?');" 
                   title="Supprimer">
                  <i class="bi bi-trash"></i>
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </main>

  <!-- MODAL UNIQUE (CREATION & EDITION) -->
  <div class="modal fade" id="modalPack" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content rounded-4 border-0">
        
        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title fw-bold" id="modalTitle">Créer un Pack</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <form action="packs.php" method="POST" enctype="multipart/form-data">
          <div class="modal-body">
            <input type="hidden" name="pack_id" id="pack_id">

            <div class="row g-3 mb-3">
              <div class="col-md-8">
                <label class="form-label small fw-bold">Nom du Pack</label>
                <input type="text" name="nom" id="pack_nom" class="form-control" placeholder="Ex: Pack Mensuel Famille" required>
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-bold">Prix ($)</label>
                <input type="number" step="0.01" name="prix" id="pack_prix" class="form-control" placeholder="0.00" required>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-bold">Description / Contenu du pack</label>
              <textarea name="description" id="pack_description" class="form-control" rows="3" placeholder="Listez les articles inclus dans ce pack..." required></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-bold">Image d'illustration</label>
              <input type="file" name="image" class="form-control">
            </div>

            <!-- CONTROLES D'AFFICHAGE ET VISIBILITE -->
            <div class="card bg-light border-0 p-3 mt-4">
              <h6 class="fw-bold mb-3"><i class="bi bi-eye me-2"></i>Emplacements d'affichage sur le site</h6>
              
              <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" name="affiche_accueil" id="pack_affiche_accueil" value="1">
                <label class="form-check-input-label fw-semibold ms-2" for="pack_affiche_accueil">
                  Afficher sur la Page d'Accueil (`index.php`)
                </label>
                <div class="text-muted small ms-2">Mettra ce pack en avant dans la section "Nos Packs Vedettes" de la page d'accueil.</div>
              </div>

              <hr class="my-2">

              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="affiche_page_packs" id="pack_affiche_page_packs" value="1">
                <label class="form-check-input-label fw-semibold ms-2" for="pack_affiche_page_packs">
                  Afficher sur la Page des Packs (`packs.php`)
                </label>
                <div class="text-muted small ms-2">Rendra ce pack visible dans la liste complète du catalogue de packs.</div>
              </div>
            </div>

          </div>

          <div class="modal-footer border-0 pt-0">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" name="save_pack" class="btn btn-primary px-4">Enregistrer</button>
          </div>
        </form>

      </div>
    </div>
  </div>

  <script src="../js/bootstrap.bundle.min.js"></script>
  <script>
    // Réinitialise le formulaire pour la création
    function resetForm() {
      document.getElementById('modalTitle').innerText = 'Créer un Pack';
      document.getElementById('pack_id').value = '';
      document.getElementById('pack_nom').value = '';
      document.getElementById('pack_prix').value = '';
      document.getElementById('pack_description').value = '';
      document.getElementById('pack_affiche_accueil').checked = true;
      document.getElementById('pack_affiche_page_packs').checked = true;
    }

    // Remplit le formulaire pour l'édition
    function editPack(pack) {
      document.getElementById('modalTitle').innerText = 'Éditer le Pack #' + pack.id;
      document.getElementById('pack_id').value = pack.id;
      document.getElementById('pack_nom').value = pack.nom;
      document.getElementById('pack_prix').value = pack.prix;
      document.getElementById('pack_description').value = pack.description;
      document.getElementById('pack_affiche_accueil').checked = pack.affiche_accueil == 1;
      document.getElementById('pack_affiche_page_packs').checked = pack.affiche_page_packs == 1;
    }
  </script>
</body>
</html>