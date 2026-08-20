<?php
// ==========================================
// 1. ROUTAGE & SÉCURITÉ DE LA PAGE
// ==========================================
$page = $_GET['page'] ?? 'dashboard';

// Liste blanche des modules autorisés (évite les failles d'inclusion)
$allowed_pages = [
    'dashboard'  => 'Tableau de bord',
    'commandes'  => 'Commandes',
    'livraisons' => 'Livraisons',
    'paiements'  => 'Paiements',
    'produits'   => 'Produits',
    'packs'      => 'Packs & Provisions',
    'categories' => 'Catégories',
    'marques'    => 'Marques',
    'clients'    => 'Clients',
    'fidelite'   => 'Programme Fidélité'
];

if (!array_key_exists($page, $allowed_pages)) {
    $page = 'dashboard';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DOM Admin - <?= $allowed_pages[$page] ?></title>
  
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

    /* Sidebar Fixe */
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
      transition: all 0.2s;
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
    .card-kpi, .table-card { border: none; border-radius: 1rem; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.05); }
    .kpi-icon { width: 48px; height: 48px; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
  </style>
</head>
<body>

  <!-- SIDEBAR UNIQUE ET PERMANENTE -->
  <aside class="admin-sidebar">
    <div class="sidebar-brand d-flex align-items-center justify-content-between">
      <span><i class="bi bi-shield-lock-fill text-warning me-2"></i>DOM Admin</span>
    </div>

    <nav class="admin-menu mt-2">
      <span class="section-title">Général</span>
      <a href="index.php?page=dashboard" class="<?= $page === 'dashboard' ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i> Tableau de bord
      </a>

      <span class="section-title">Gestion Ventes</span>
      <a href="index.php?page=commandes" class="<?= $page === 'commandes' ? 'active' : '' ?>">
        <i class="bi bi-receipt"></i> Commandes
      </a>
      <a href="index.php?page=livraisons" class="<?= $page === 'livraisons' ? 'active' : '' ?>">
        <i class="bi bi-truck"></i> Livraisons
      </a>
      <a href="index.php?page=paiements" class="<?= $page === 'paiements' ? 'active' : '' ?>">
        <i class="bi bi-credit-card"></i> Paiements
      </a>

      <span class="section-title">Catalogue</span>
      <a href="index.php?page=produits" class="<?= $page === 'produits' ? 'active' : '' ?>">
        <i class="bi bi-box-seam"></i> Produits
      </a>
      <a href="index.php?page=packs" class="<?= $page === 'packs' ? 'active' : '' ?>">
        <i class="bi bi-boxes"></i> Packs & Provisions
      </a>
      <a href="index.php?page=categories" class="<?= $page === 'categories' ? 'active' : '' ?>">
        <i class="bi bi-grid"></i> Catégories
      </a>
      <a href="index.php?page=marques" class="<?= $page === 'marques' ? 'active' : '' ?>">
        <i class="bi bi-tags"></i> Marques
      </a>

      <span class="section-title">Utilisateurs</span>
      <a href="index.php?page=clients" class="<?= $page === 'clients' ? 'active' : '' ?>">
        <i class="bi bi-people"></i> Clients
      </a>
      <a href="index.php?page=fidelite" class="<?= $page === 'fidelite' ? 'active' : '' ?>">
        <i class="bi bi-star"></i> Programme Fidélité
      </a>

      <hr class="border-secondary my-3 opacity-25">
      <a href="../index.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Voir le site</a>
      <a href="../logout.php" class="text-danger"><i class="bi bi-power"></i> Déconnexion</a>
    </nav>
  </aside>

  <!-- ZONE DE CONTENU DYNAMIQUE -->
  <main class="main-wrapper">
    <?php
      // Charge le sous-fichier correspondant ou une page par défaut
      $file_path = $page . '.php';
      
      if ($page !== 'dashboard_view' && file_exists($file_path)) {
          include $file_path;
      } else {
          // Vue Dashboard par défaut
          include 'dashboard_view.php';
      }
    ?>
  </main>

  <script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>