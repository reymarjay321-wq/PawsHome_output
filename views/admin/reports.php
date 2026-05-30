<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
Auth::requireAdmin();
require_once __DIR__ . '/../../models/Pet.php';
require_once __DIR__ . '/../../models/AdoptionRequest.php';
require_once __DIR__ . '/../../database/Database.php';

$db   = Database::getInstance();
$petM = new Pet();
$reqM = new AdoptionRequest();

$petStats = $petM->getStats();
$reqStats = $reqM->getStats();
$catStats = $petM->getCategoryStats();

// Monthly adoptions (last 6 months)
$monthlyData = $db->fetchAll(
  "SELECT DATE_FORMAT(created_at,'%b %Y') as month, COUNT(*) as count
   FROM adoption_requests WHERE status='Completed'
   AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
   GROUP BY YEAR(created_at), MONTH(created_at)
   ORDER BY created_at ASC"
);

// Top breeds
$topBreeds = $db->fetchAll(
  "SELECT breed, COUNT(*) as count FROM pets GROUP BY breed ORDER BY count DESC LIMIT 5"
);

$pageTitle = 'Reports & Analytics';
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reports — PawsHome Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="admin-wrapper">
  <?php include __DIR__ . '/../partials/sidebar.php'; ?>
  <div class="main-content" id="mainContent">
    <?php include __DIR__ . '/../partials/topnav.php'; ?>
    <div class="content-area">

      <!-- Summary Cards -->
      <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
          <div class="stat-card orange">
            <div class="stat-icon"><i class="bi bi-heart-fill"></i></div>
            <div class="stat-info">
              <div class="stat-value"><?= $petStats['total'] ?></div>
              <div class="stat-label">Total Pets</div>
            </div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card green">
            <div class="stat-icon"><i class="bi bi-house-heart-fill"></i></div>
            <div class="stat-info">
              <div class="stat-value"><?= $petStats['adopted'] ?></div>
              <div class="stat-label">Adopted</div>
            </div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card blue">
            <div class="stat-icon"><i class="bi bi-file-earmark-fill"></i></div>
            <div class="stat-info">
              <div class="stat-value"><?= $reqStats['total'] ?></div>
              <div class="stat-label">Total Requests</div>
            </div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card purple">
            <div class="stat-icon"><i class="bi bi-percent"></i></div>
            <div class="stat-info">
              <?php $rate = $petStats['total'] > 0 ? round(($petStats['adopted']/$petStats['total'])*100) : 0; ?>
              <div class="stat-value"><?= $rate ?>%</div>
              <div class="stat-label">Adoption Rate</div>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4">
        <!-- Category Pie Chart -->
        <div class="col-md-5">
          <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart me-2" style="color:var(--primary)"></i>Pets by Category</div>
            <div class="card-body d-flex align-items-center justify-content-center">
              <canvas id="catChart" style="max-height:280px"></canvas>
            </div>
          </div>
        </div>

        <!-- Status Doughnut -->
        <div class="col-md-4">
          <div class="card h-100">
            <div class="card-header"><i class="bi bi-circle-half me-2" style="color:var(--primary)"></i>Adoption Status</div>
            <div class="card-body d-flex align-items-center justify-content-center">
              <canvas id="statusChart" style="max-height:280px"></canvas>
            </div>
          </div>
        </div>

        <!-- Top Breeds -->
        <div class="col-md-3">
          <div class="card h-100">
            <div class="card-header"><i class="bi bi-trophy me-2" style="color:var(--primary)"></i>Top Breeds</div>
            <div class="card-body">
              <?php foreach ($topBreeds as $i => $b): ?>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span style="font-size:.85rem;font-weight:700">
                  <span style="color:var(--primary)">#<?= $i+1 ?></span> <?= htmlspecialchars($b['breed']) ?>
                </span>
                <span class="badge" style="background:var(--primary-light);color:var(--primary)"><?= $b['count'] ?></span>
              </div>
              <?php endforeach; ?>
              <?php if (empty($topBreeds)): ?>
                <p class="text-muted text-center">No data yet.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Monthly Completions Chart -->
      <?php if (!empty($monthlyData)): ?>
      <div class="card mt-4">
        <div class="card-header"><i class="bi bi-bar-chart me-2" style="color:var(--primary)"></i>Monthly Completed Adoptions</div>
        <div class="card-body">
          <canvas id="monthlyChart" style="max-height:260px"></canvas>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const APP_URL = '<?= APP_URL ?>';

// Category chart
const catData = <?= json_encode(array_values($catStats)) ?>;
new Chart(document.getElementById('catChart'), {
  type: 'pie',
  data: {
    labels: catData.map(c => c.category),
    datasets: [{ data: catData.map(c => c.count),
      backgroundColor: ['#f97316','#8b5cf6','#0ea5e9','#22c55e','#06b6d4','#f59e0b','#64748b'],
      borderWidth: 2, borderColor: '#fff' }]
  },
  options: { plugins: { legend: { position: 'bottom' } } }
});

// Status chart
new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: {
    labels: ['Available','Pending','Adopted'],
    datasets: [{ data: [<?= $petStats['available'] ?>,<?= $petStats['pending'] ?>,<?= $petStats['adopted'] ?>],
      backgroundColor: ['#22c55e','#f59e0b','#64748b'], borderWidth: 2, borderColor: '#fff' }]
  },
  options: { cutout: '65%', plugins: { legend: { position: 'bottom' } } }
});

// Monthly chart
<?php if (!empty($monthlyData)): ?>
const monthlyData = <?= json_encode($monthlyData) ?>;
new Chart(document.getElementById('monthlyChart'), {
  type: 'bar',
  data: {
    labels: monthlyData.map(m => m.month),
    datasets: [{ label: 'Adoptions Completed', data: monthlyData.map(m => m.count),
      backgroundColor: 'rgba(249,115,22,0.15)', borderColor: '#f97316',
      borderWidth: 2, borderRadius: 8 }]
  },
  options: { scales: { y: { beginAtZero:true, ticks:{stepSize:1} } }, plugins:{legend:{display:false}} }
});
<?php endif; ?>
</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
