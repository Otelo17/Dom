<?php
// ==========================================
// DONNÉES / STATISTIQUES DU DASHBOARD
// ==========================================
// TODO: Remplacez ces variables par vos requêtes SQL (ex: $pdo->query(...))
$total_commandes  = 24;
$chiffre_affaires = 1450.00;
$total_produits   = 128;
$total_clients    = 45;

// Aperçu des dernières commandes ou produits
$sample_products = [
    ['id' => 1, 'nom' => 'Sac de Riz 25kg', 'prix' => '35.00', 'categorie' => 'Provisions', 'stock' => 45],
    ['id' => 2, 'nom' => 'Bidon d\'huile 5L', 'prix' => '12.50', 'categorie' => 'Épicerie', 'stock' => 18],
    ['id' => 3, 'nom' => 'Pack Essentiel Famille', 'prix' => '50.00', 'categorie' => 'Packs', 'stock' => 10],
];
?>

<!-- En-tête du Dashboard -->
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="fw-bold m-0">Tableau de bord</h3>
    <p class="text-muted small m-0">Bienvenue sur votre espace d'administration DOM</p>
  </div>
  
  <button class="btn btn-primary bg-dom-blue rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#modalAddProduct">
    <i class="bi bi-plus-lg me-1"></i> Nouveau Produit
  </button>
</div>

<!-- Cartes Statistiques (KPI) -->
<div class="row g-3 mb-4">
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-kpi p-3 bg-white">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <span class="text-muted small fw-semibold">Commandes</span>
          <h3 class="fw-bold m-0 mt-1"><?= $total_commandes ?></h3>
        </div>
        <div class="kpi-icon bg-primary bg-opacity-10 text-primary">
          <i class="bi bi-bag-check"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-kpi p-3 bg-white">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <span class="text-muted small fw-semibold">Revenus Totaux</span>
          <h3 class="fw-bold m-0 mt-1">$<?= number_format($chiffre_affaires, 2) ?></h3>
        </div>
        <div class="kpi-icon bg-success bg-opacity-10 text-success">
          <i class="bi bi-currency-dollar"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-kpi p-3 bg-white">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <span class="text-muted small fw-semibold">Produits en Stock</span>
          <h3 class="fw-bold m-0 mt-1"><?= $total_produits ?></h3>
        </div>
        <div class="kpi-icon bg-warning bg-opacity-10 text-warning">
          <i class="bi bi-box-seam"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card card-kpi p-3 bg-white">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <span class="text-muted small fw-semibold">Clients Inscrits</span>
          <h3 class="fw-bold m-0 mt-1"><?= $total_clients ?></h3>
        </div>
        <div class="kpi-icon bg-info bg-opacity-10 text-info">
          <i class="bi bi-people"></i>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Tableau récapitulatif -->
<div class="card table-card bg-white p-4 mb-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold m-0"><i class="bi bi-list-stars text-primary me-2"></i>Aperçu Rapide du Catalogue</h5>
    <a href="index.php?page=produits" class="btn btn-sm btn-outline-secondary">Voir tout &rarr;</a>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Produit</th>
          <th>Prix</th>
          <th>Catégorie</th>
          <th>Stock</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($sample_products as $item): ?>
        <tr>
          <td>#<?= $item['id'] ?></td>
          <td class="fw-bold"><?= htmlspecialchars($item['nom']) ?></td>
          <td>$<?= number_format($item['prix'], 2) ?></td>
          <td><span class="badge bg-light text-dark border"><?= $item['categorie'] ?></span></td>
          <td>
            <span class="badge <?= $item['stock'] > 20 ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' ?>">
              <?= $item['stock'] ?> en stock
            </span>
          </td>
          <td class="text-end">
            <a href="index.php?page=produits&edit=<?= $item['id'] ?>" class="btn btn-sm btn-light text-primary me-1">
              <i class="bi bi-pencil-square"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Rapide : Ajouter un produit -->
<div class="modal fade" id="modalAddProduct" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold">Ajouter un produit</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="index.php?page=produits" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label small fw-bold">Nom du produit</label>
            <input type="text" name="nom" class="form-control" required placeholder="Ex: Cartons de Lait">
          </div>
          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label small fw-bold">Prix ($)</label>
              <input type="number" step="0.01" name="prix" class="form-control" required placeholder="0.00">
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Stock</label>
              <input type="number" name="stock" class="form-control" required placeholder="10">
            </div>
          </div>
        </div>
        <div class="modal-footer border-0 pt-0">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" name="btn_add_product" class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>