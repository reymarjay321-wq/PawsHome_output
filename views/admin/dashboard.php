<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
Auth::requireAdmin();

require_once __DIR__ . '/../../models/Pet.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/AdoptionRequest.php';

$petM  = new Pet();
$userM = new User();
$reqM  = new AdoptionRequest();

$petStats  = $petM->getStats();
$reqStats  = $reqM->getStats();
$userCount = $userM->getCount();
$recentPets = $petM->getRecent(5);
$recentReqs = $reqM->getAll(['status' => ''], 1);
$recentReqs = array_slice($recentReqs, 0, 5);
$catStats  = $petM->getCategoryStats();
$pageTitle = 'Dashboard';
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — PawsHome Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<div class="admin-wrapper">
  <?php include __DIR__ . '/../partials/sidebar.php'; ?>

  <div class="main-content" id="mainContent">
    <?php include __DIR__ . '/../partials/topnav.php'; ?>

    <div class="content-area">

      <!-- Welcome Banner -->
      <div class="card welcome-banner mb-4">
        <div class="card-body d-flex align-items-center gap-4 py-4">
          <div class="welcome-banner-icon">🐾</div>
          <div>
            <h2 class="welcome-banner-title">Welcome back, <?= htmlspecialchars(explode(' ', Auth::admin()['name'])[0]) ?>!</h2>
            <p class="welcome-banner-sub">Here's what's happening with <?= htmlspecialchars(APP_NAME) ?> today.</p>
          </div>
          <div class="ms-auto d-none d-md-block text-end">
            <div class="welcome-banner-date"><?= date('l, F j, Y') ?></div>
            <div class="welcome-banner-clock" id="liveClock"></div>
          </div>
        </div>
      </div>

      <!-- Stat Cards -->
      <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3 fade-up stagger-1">
          <div class="stat-card orange">
            <div class="stat-icon"><i class="bi bi-heart-fill"></i></div>
            <div class="stat-info">
              <div class="stat-value"><?= $petStats['total'] ?></div>
              <div class="stat-label">Total Pets</div>
              <div class="stat-change" class="text-primary-custom">
                <i class="bi bi-arrow-up-right"></i> <?= $petStats['available'] ?> available
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3 fade-up stagger-2">
          <div class="stat-card green">
            <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-info">
              <div class="stat-value"><?= $petStats['adopted'] ?></div>
              <div class="stat-label">Pets Adopted</div>
              <div class="stat-change" style="color:var(--success)">
                <i class="bi bi-arrow-up-right"></i>
                <?= $petStats['total'] > 0 ? round(($petStats['adopted'] / $petStats['total']) * 100) : 0 ?>% adoption rate
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3 fade-up stagger-3">
          <div class="stat-card blue">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div class="stat-info">
              <div class="stat-value"><?= $userCount ?></div>
              <div class="stat-label">Registered Users</div>
              <div class="stat-change" style="color:var(--secondary)">
                <i class="bi bi-person-plus-fill"></i> <?= $reqStats['total'] ?> total requests
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3 fade-up stagger-4">
          <div class="stat-card purple">
            <div class="stat-icon"><i class="bi bi-file-earmark-check-fill"></i></div>
            <div class="stat-info">
              <div class="stat-value"><?= $reqStats['pending'] ?></div>
              <div class="stat-label">Pending Requests</div>
              <div class="stat-change" style="color:var(--accent)">
                <i class="bi bi-clock-fill"></i> Needs review
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4">
        <!-- Recent Pets -->
        <div class="col-lg-7">
          <div class="card">
            <div class="card-header justify-content-between">
              <span><i class="bi bi-heart me-2 text-primary-custom"></i>Recent Pets</span>
              <a href="<?= APP_URL ?>/views/admin/pets.php" class="btn btn-sm btn-outline-custom">View All</a>
            </div>
            <div class="card-body p-0">
              <table class="custom-table">
                <thead>
                  <tr>
                    <th></th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Added</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($recentPets as $p): ?>
                  <tr>
                    <td>
                      <img src="<?= APP_URL ?>/uploads/pets/<?= htmlspecialchars($p['image']) ?>"
                           onerror="this.onerror=null;this.src='<?= APP_URL ?>/assets/images/default-pet.jpg'"
                           class="pet-thumb" alt="<?= htmlspecialchars($p['name']) ?>">
                    </td>
                    <td>
                      <div class="fw-800"><?= htmlspecialchars($p['name']) ?></div>
                      <div class="text-muted" class="text-xs text-muted"><?= htmlspecialchars($p['breed']) ?></div>
                    </td>
                    <td><span class="badge bg-light text-dark"><?= $p['category'] ?></span></td>
                    <td>
                      <span class="badge-custom badge-<?= strtolower($p['adoption_status']) ?>">
                        <?= $p['adoption_status'] ?>
                      </span>
                    </td>
                    <td class="text-xs text-muted">
                      <?= date('M j', strtotime($p['created_at'])) ?>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                  <?php if (empty($recentPets)): ?>
                  <tr><td colspan="5" class="text-center text-muted py-4">No pets added yet.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Quick Stats Sidebar -->
        <div class="col-lg-5">
          <!-- Category Breakdown -->
          <div class="card mb-4">
            <div class="card-header">
              <i class="bi bi-pie-chart me-2" class="text-primary-custom"></i>Pet Categories
            </div>
            <div class="card-body">
              <?php
              $totalPets = $petStats['total'] ?: 1;
              $catColors = ['Dog'=>'#f97316','Cat'=>'#8b5cf6','Bird'=>'#0ea5e9','Rabbit'=>'#22c55e','Fish'=>'#06b6d4','Hamster'=>'#f59e0b','Other'=>'#64748b'];
              foreach ($catStats as $cat):
                $pct = round(($cat['count'] / $totalPets) * 100);
                $color = $catColors[$cat['category']] ?? '#64748b';
              ?>
              <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                  <span class="cat-bar-label"><?= htmlspecialchars($cat['category']) ?></span>
                  <span class="cat-bar-count"><?= $cat['count'] ?> (<?= $pct ?>%)</span>
                </div>
                <div class="cat-bar-track">
                  <div class="cat-bar-fill" style="background:<?= $color ?>;width:<?= $pct ?>%"></div>
                </div>
              </div>
              <?php endforeach; ?>
              <?php if (empty($catStats)): ?>
                <p class="text-muted text-center py-3">No data yet.</p>
              <?php endif; ?>
            </div>
          </div>

          <!-- Quick Actions -->
          <div class="card">
            <div class="card-header">
              <i class="bi bi-lightning-fill me-2" class="text-primary-custom"></i>Quick Actions
            </div>
            <div class="card-body d-grid gap-2">
              <a href="<?= APP_URL ?>/views/admin/pets.php" class="btn btn-primary-custom">
                <i class="bi bi-plus-circle me-2"></i>Add New Pet
              </a>
              <a href="<?= APP_URL ?>/views/admin/adoptions.php" class="btn btn-outline-custom">
                <i class="bi bi-file-earmark-text me-2"></i>Review Requests
                <?php if ($reqStats['pending'] > 0): ?>
                  <span class="badge bg-danger ms-1"><?= $reqStats['pending'] ?></span>
                <?php endif; ?>
              </a>
              <a href="<?= APP_URL ?>/views/admin/users.php" class="btn btn-outline-custom">
                <i class="bi bi-people me-2"></i>Manage Users
              </a>
              <a href="<?= APP_URL ?>/views/admin/reports.php" class="btn btn-outline-custom">
                <i class="bi bi-bar-chart me-2"></i>View Reports
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Adoption Requests -->
      <div class="card mt-4">
        <div class="card-header justify-content-between">
          <span><i class="bi bi-file-earmark-text me-2" class="text-primary-custom"></i>Recent Adoption Requests</span>
          <a href="<?= APP_URL ?>/views/admin/adoptions.php" class="btn btn-sm btn-outline-custom">View All</a>
        </div>
        <div class="table-responsive">
          <table class="custom-table">
            <thead>
              <tr>
                <th>User</th>
                <th>Pet</th>
                <th>Category</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentReqs as $r): ?>
              <tr>
                <td>
                  <div class="fw-800"><?= htmlspecialchars($r['user_name']) ?></div>
                  <div class="text-muted" class="text-xs text-muted"><?= htmlspecialchars($r['user_email']) ?></div>
                </td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <img src="<?= APP_URL ?>/uploads/pets/<?= htmlspecialchars($r['pet_image']) ?>"
                         onerror="this.onerror=null;this.src='<?= APP_URL ?>/assets/images/default-pet.jpg'"
                         class="pet-thumb" alt="">
                    <strong><?= htmlspecialchars($r['pet_name']) ?></strong>
                  </div>
                </td>
                <td><span class="badge bg-light text-dark"><?= $r['category'] ?></span></td>
                <td>
                  <span class="badge-custom badge-<?= strtolower($r['status']) ?>">
                    <?= $r['status'] ?>
                  </span>
                </td>
                <td class="text-xs text-muted">
                  <?= date('M j, Y', strtotime($r['created_at'])) ?>
                </td>
                <td>
                  <a href="<?= APP_URL ?>/views/admin/adoptions.php" class="btn btn-sm btn-primary-custom">
                    <i class="bi bi-eye"></i>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($recentReqs)): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">No adoption requests yet.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div><!-- /content-area -->
  </div><!-- /main-content -->
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const APP_URL = '<?= APP_URL ?>';

// Live clock
function updateClock() {
  const el = document.getElementById('liveClock');
  if (el) el.textContent = new Date().toLocaleTimeString('en-US', {hour:'2-digit', minute:'2-digit'});
}
updateClock();
setInterval(updateClock, 1000);
</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
