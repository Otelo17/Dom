<?php
// ==========================================
// RECUPÉRATION DES PACKS (BDD ou FALLBACK)
// ==========================================
$packs = [];

if (isset($pdo)) {
    try {
        // Requête BDD si la table existe
        $stmt = $pdo->query("SELECT * FROM packs WHERE statut = 1 ORDER BY id DESC");
        $packs_db = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($packs_db as $p) {
            // Décodage du champ JSON 'articles' depuis la BDD s'il existe
            $articles = !empty($p['articles']) ? json_decode($p['articles'], true) : [];
            $packs[] = [
                'id'          => $p['id'],
                'nom'         => $p['nom'],
                'prix'        => $p['prix'],
                'description' => $p['description'],
                'badge'       => $p['badge'] ?? 'Disponible',
                'articles'    => $articles
            ];
        }
    } catch (Exception $e) {
        $packs = [];
    }
}

// Données par défaut si la BDD n'a pas encore de données
if (empty($packs)) {
    $packs = [
        [
            'id'          => 1,
            'nom'         => 'Pack Essentiel Étudiant',
            'prix'        => 45.00,
            'badge'       => 'Économique',
            'description' => 'Le kit de survie mensuel avec toutes les denrées alimentaires de base.',
            'articles'    => [
                ['nom' => 'Sac de Riz Parfumé (25kg)', 'qte' => '1 sac', 'prix' => 22.00],
                ['nom' => 'Bidon d\'huile végétale (5L)', 'qte' => '1 bidon', 'prix' => 12.00],
                ['nom' => 'Sucre de canne (5kg)', 'qte' => '1 paquet', 'prix' => 6.00],
                ['nom' => 'Lait en poudre (500g)', 'qte' => '1 boîte', 'prix' => 5.00],
            ]
        ],
        [
            'id'          => 2,
            'nom'         => 'Pack Famille Kinshasa',
            'prix'        => 120.00,
            'badge'       => 'Populaire',
            'description' => 'Conçu pour nourrir une famille de 4 à 6 personnes pendant tout un mois.',
            'articles'    => [
                ['nom' => 'Sac de Riz Supérieur (25kg)', 'qte' => '1 sac', 'prix' => 25.00],
                ['nom' => 'Farine de Maïs (25kg)', 'qte' => '1 sac', 'prix' => 20.00],
                ['nom' => 'Bidon d\'huile raffinée (10L)', 'qte' => '1 bidon', 'prix' => 24.00],
                ['nom' => 'Carton de Sardines / Conserves', 'qte' => '1 carton (24 pcs)', 'prix' => 18.00],
                ['nom' => 'Carton de Tomate Concentrée', 'qte' => '1 carton', 'prix' => 15.00],
                ['nom' => 'Sac de Haricots Rouges (10kg)', 'qte' => '1 sac', 'prix' => 18.00],
            ]
        ],
        [
            'id'          => 3,
            'nom'         => 'Pack Petit Déjeuner',
            'prix'        => 35.00,
            'badge'       => 'Nouveau',
            'description' => 'Tout le nécessaire pour des matins complets et équilibrés.',
            'articles'    => [
                ['nom' => 'Boîte de Café soluble (200g)', 'qte' => '1 boîte', 'prix' => 6.50],
                ['nom' => 'Lait concentré sucré (6 boîtes)', 'qte' => '1 pack', 'prix' => 7.50],
                ['nom' => 'Pâte à tartiner au chocolat (750g)', 'qte' => '1 pot', 'prix' => 5.00],
                ['nom' => 'Flocons d\'Avoine / Céréales', 'qte' => '2 paquets', 'prix' => 8.00],
                ['nom' => 'Boîte de Thé noir (100 sachets)', 'qte' => '1 boîte', 'prix' => 8.00],
            ]
        ],
        [
            'id'          => 4,
            'nom'         => 'Pack Épicerie & Hygiène',
            'prix'        => 85.00,
            'badge'       => 'Complet',
            'description' => 'Combinaison idéale de produits alimentaires et d\'entretien ménager.',
            'articles'    => [
                ['nom' => 'Sac de Riz (25kg)', 'qte' => '1 sac', 'prix' => 22.00],
                ['nom' => 'Carton de Savon de ménage', 'qte' => '1 carton', 'prix' => 14.00],
                ['nom' => 'Paquet de Lessive en poudre (5kg)', 'qte' => '1 sac', 'prix' => 12.00],
                ['nom' => 'Bidon d\'eau de javel (5L)', 'qte' => '1 bidon', 'prix' => 7.00],
                ['nom' => 'Carton d\'Huile (12 flacons 1L)', 'qte' => '1 carton', 'prix' => 30.00],
            ]
        ]
    ];
}
?>

<!-- En-tête de la sous-page -->
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="fw-bold m-0 text-dom-blue">Packs & Provisions</h3>
    <p class="text-muted small m-0">Sélectionnez un pack complet pour vos achats mensuels à Kinshasa.</p>
  </div>
  <span class="badge bg-dom-blue-light text-dom-blue px-3 py-2 rounded-3">
    <i class="bi bi-box-seam me-1"></i> <?= count($packs) ?> Packs disponibles
  </span>
</div>

<!-- Liste des Packs -->
<div class="row g-4 mb-5">
  <?php foreach ($packs as $pack): ?>
    <div class="col-12 col-md-6 col-xl-4">
      <div class="card card-custom p-4 h-100 d-flex flex-column justify-content-between bg-white border-0 shadow-sm rounded-4">
        <div>
          <!-- Badge et Icone -->
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge bg-warning-subtle text-dark border border-warning px-2 py-1 rounded-2 fw-semibold">
              <?= htmlspecialchars($pack['badge']) ?>
            </span>
            <div class="bg-dom-blue-light text-dom-blue p-2 rounded-circle">
              <i class="bi bi-box-seam fs-4"></i>
            </div>
          </div>

          <!-- Titre & Description -->
          <h5 class="fw-bold text-dark mb-2"><?= htmlspecialchars($pack['nom']) ?></h5>
          <p class="text-muted small mb-3"><?= htmlspecialchars($pack['description']) ?></p>
          
          <!-- Nombre d'articles -->
          <div class="d-flex align-items-center gap-2 mb-3 text-secondary small">
            <i class="bi bi-card-checklist text-primary"></i>
            <span><strong><?= count($pack['articles']) ?></strong> produits inclus dans ce pack</span>
          </div>
        </div>

        <div>
          <hr class="text-muted opacity-25 my-3">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <small class="text-muted">Prix total</small>
            <h4 class="text-dom-blue fw-bold m-0">$<?= number_format($pack['prix'], 2) ?></h4>
          </div>

          <div class="d-flex gap-2">
            <!-- Bouton Ouverture Feuille de course -->
            <button type="button" 
                    class="btn btn-outline-secondary w-50 rounded-3 btn-sm d-flex align-items-center justify-content-center gap-1 btn-feuille"
                    data-bs-toggle="modal" 
                    data-bs-target="#modalFeuilleCourse"
                    data-pack='<?= json_encode($pack, JSON_HEX_APOS | JSON_HEX_QUOT) ?>'>
              <i class="bi bi-receipt"></i> Feuille de course
            </button>

            <!-- Bouton Commander -->
            <button class="btn btn-dom-blue w-50 rounded-3 btn-sm fw-semibold">
              <i class="bi bi-cart-plus me-1"></i> Commander
            </button>
          </div>
        </div>

      </div>
    </div>
  <?php endforeach; ?>
</div>

<!-- ========================================== -->
<!-- MODAL : FEUILLE DE COURSE ILLUSTRÉE       -->
<!-- ========================================== -->
<div class="modal fade" id="modalFeuilleCourse" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 rounded-4 shadow">
      
      <!-- En-tête style Feuille de papier -->
      <div class="modal-header bg-light border-bottom-0 pb-0 pt-4 px-4">
        <div>
          <div class="badge bg-primary text-white mb-1"><i class="bi bi-file-earmark-spreadsheet me-1"></i> Feuille de Course Officielle</div>
          <h4 class="modal-title fw-extrabold text-dark" id="modalPackTitle">Détail du Pack</h4>
          <p class="text-muted small m-0" id="modalPackDesc"></p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">
        <!-- Conteneur style Bloc-Note / Reçu -->
        <div class="p-4 rounded-3 border" style="background-color: #fdfbf7; border-left: 5px solid #0d6efd !important;">
          
          <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
            <span class="fw-bold text-uppercase text-secondary small"><i class="bi bi-list-check me-1"></i> Éléments inclus dans le panier</span>
            <span class="badge bg-success-subtle text-success border border-success" id="modalArticlesCount">0 articles</span>
          </div>

          <!-- Tableau des articles de la feuille de course -->
          <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0">
              <thead>
                <tr class="text-muted small border-bottom">
                  <th style="width: 40px;">#</th>
                  <th>Article</th>
                  <th class="text-center">Quantité / Format</th>
                  <th class="text-end">Prix Est.</th>
                </tr>
              </thead>
              <tbody id="modalFeuilleItems">
                <!-- Les articles seront injectés dynamiquement en JS -->
              </tbody>
            </table>
          </div>

          <!-- Total de la feuille de course -->
          <div class="d-flex justify-content-between align-items-center pt-3 mt-3 border-top border-2 border-secondary border-opacity-25">
            <div>
              <small class="text-muted d-block">Livraison à domicile disponible sous 24h</small>
              <strong class="text-dark small"><i class="bi bi-geo-alt-fill text-danger me-1"></i>Kinshasa, RDC</strong>
            </div>
            <div class="text-end">
              <span class="text-muted small d-block">Total Pack</span>
              <h3 class="text-dom-blue fw-bold m-0" id="modalPackTotal">$0.00</h3>
            </div>
          </div>

        </div>
      </div>

      <div class="modal-footer border-0 pt-0 px-4 pb-4">
        <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Fermer</button>
        <button type="button" class="btn btn-dom-blue rounded-3 px-4"><i class="bi bi-cart-check me-1"></i> Valider cette liste</button>
      </div>

    </div>
  </div>
</div>

<!-- ========================================== -->
<!-- SCRIPT JS : INJECTION DYNAMIQUE           -->
<!-- ========================================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  const feuilleButtons = document.querySelectorAll('.btn-feuille');
  
  feuilleButtons.forEach(button => {
    button.addEventListener('click', function () {
      const pack = JSON.parse(this.getAttribute('data-pack'));
      
      document.getElementById('modalPackTitle').textContent = pack.nom;
      document.getElementById('modalPackDesc').textContent = pack.description;
      document.getElementById('modalPackTotal').textContent = '$' + parseFloat(pack.prix).toFixed(2);
      document.getElementById('modalArticlesCount').textContent = pack.articles.length + ' articles';
      
      const tbody = document.getElementById('modalFeuilleItems');
      tbody.innerHTML = '';
      
      pack.articles.forEach((item, index) => {
        const tr = document.createElement('tr');
        tr.className = 'border-bottom border-light';
        tr.innerHTML = `
          <td class="text-muted fw-bold">${index + 1}.</td>
          <td>
            <div class="fw-semibold text-dark">${item.nom}</div>
          </td>
          <td class="text-center">
            <span class="badge bg-light text-dark border px-2 py-1">${item.qte}</span>
          </td>
          <td class="text-end fw-bold text-secondary">$${parseFloat(item.prix).toFixed(2)}</td>
        `;
        tbody.appendChild(tr);
      });
    });
  });
});
</script>