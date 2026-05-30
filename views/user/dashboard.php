<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
Auth::requireUser();
require_once __DIR__ . '/../../models/Pet.php';
require_once __DIR__ . '/../../models/AdoptionRequest.php';
require_once __DIR__ . '/../../models/Favorite.php';
require_once __DIR__ . '/../../database/Database.php';

$user   = Auth::user();
$db     = Database::getInstance();
$reqM   = new AdoptionRequest();
$favM   = new Favorite();

$myRequests = $reqM->getAll(['user_id' => $user['id']], 1);
$myFavs     = $favM->getUserFavorites($user['id']);
$reqStats   = [
  'total'    => $reqM->getCount(['user_id' => $user['id']]),
  'pending'  => $db->count("SELECT COUNT(*) FROM adoption_requests WHERE user_id=? AND status='Pending'",  [$user['id']]),
  'approved' => $db->count("SELECT COUNT(*) FROM adoption_requests WHERE user_id=? AND status='Approved'",[$user['id']]),
];
$availablePets = (new Pet())->getAll(['status' => 'Available'], 1, 6);
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Dashboard — PawsHome</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
  <style>
    .user-layout { display:flex; min-height:100vh; }
    .user-sidebar { width:240px; background:var(--card-bg); border-right:1px solid var(--border);
                    padding:24px 0; position:fixed; top:0; left:0; height:100vh; overflow-y:auto; z-index:100; }
    .user-main   { margin-left:240px; flex:1; }
    .u-nav-link  { display:flex; align-items:center; gap:10px; padding:11px 24px;
                   color:var(--text-muted); font-weight:600; font-size:.88rem; transition:var(--transition); }
    .u-nav-link:hover, .u-nav-link.active { color:var(--primary); background:rgba(249,115,22,.08); }
    .u-nav-link i { font-size:1rem; width:18px; text-align:center; }
    @media(max-width:768px){ .user-sidebar{display:none} .user-main{margin-left:0} }
  </style>
</head>
<body>

<div class="user-layout">
  <!-- Sidebar -->
  <aside class="user-sidebar">
    <!-- Brand -->
    <div class="px-6 pb-4 mb-2" style="padding:0 24px 16px;border-bottom:1px solid var(--border)">
      <a href="<?= APP_URL ?>/views/public/index.php"
         style="font-size:1.2rem;font-weight:800;color:var(--text);text-decoration:none">
        🐾 Paws<span style="color:var(--primary)">Home</span>
      </a>
    </div>
    <!-- User Card -->
    <div class="text-center py-4" style="border-bottom:1px solid var(--border)">
      <div class="profile-avatar mx-auto"><?= strtoupper(substr($user['name'],0,1)) ?></div>
      <div style="font-weight:800;font-size:.95rem"><?= htmlspecialchars($user['name']) ?></div>
      <div style="color:var(--text-muted);font-size:.78rem"><?= htmlspecialchars($user['email']) ?></div>
    </div>
    <!-- Nav -->
    <nav style="padding:12px 0">
      <div style="font-size:.68rem;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);padding:8px 24px 4px">Menu</div>
      <a href="dashboard.php" class="u-nav-link active"><i class="bi bi-grid-1x2"></i>Dashboard</a>
      <a href="<?= APP_URL ?>/views/public/pets.php" class="u-nav-link"><i class="bi bi-search-heart"></i>Browse Pets</a>
      <a href="favorites.php" class="u-nav-link"><i class="bi bi-heart"></i>My Favourites
        <span style="margin-left:auto;background:var(--primary);color:#fff;border-radius:10px;font-size:.68rem;padding:1px 7px;font-weight:800"><?= count($myFavs) ?></span>
      </a>
      <a href="requests.php" class="u-nav-link"><i class="bi bi-file-earmark-text"></i>My Requests
        <?php if ($reqStats['pending']): ?>
        <span style="margin-left:auto;background:var(--warning);color:#fff;border-radius:10px;font-size:.68rem;padding:1px 7px;font-weight:800"><?= $reqStats['pending'] ?></span>
        <?php endif; ?>
      </a>
      <a href="profile.php" class="u-nav-link"><i class="bi bi-person"></i>Profile</a>
      <div style="border-top:1px solid var(--border);margin:8px 0"></div>
      <a href="logout.php" class="u-nav-link" style="color:var(--danger)"><i class="bi bi-box-arrow-right"></i>Logout</a>
    </nav>
  </aside>

  <!-- Main -->
  <div class="user-main">
    <!-- Top Bar -->
    <div style="background:var(--card-bg);border-bottom:1px solid var(--border);padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:99">
      <h2 style="font-size:1.1rem;font-weight:800;margin:0">My Dashboard</h2>
      <div class="d-flex align-items-center gap-2">
        <button class="dark-toggle" id="darkToggle"><i class="bi bi-moon-fill"></i></button>
        <a href="<?= APP_URL ?>/views/public/pets.php" class="btn btn-primary-custom btn-sm">
          <i class="bi bi-search-heart me-1"></i>Find a Pet
        </a>
      </div>
    </div>

    <div style="padding:28px">
      <!-- Welcome -->
      <div class="card mb-4" style="background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;border:none">
        <div class="card-body d-flex align-items-center gap-4">
          <div style="font-size:3rem">🐾</div>
          <div>
            <h3 style="font-weight:800;margin:0">Hello, <?= htmlspecialchars(explode(' ',$user['name'])[0]) ?>!</h3>
            <p style="opacity:.9;margin:4px 0 0;font-size:.95rem">Welcome to your adoption hub. Here's your activity summary.</p>
          </div>
        </div>
      </div>

      <!-- Stats -->
      <div class="row g-3 mb-4">
        <div class="col-4">
          <div class="stat-card orange">
            <div class="stat-icon"><i class="bi bi-file-earmark-text-fill"></i></div>
            <div class="stat-info">
              <div class="stat-value"><?= $reqStats['total'] ?></div>
              <div class="stat-label">Total Requests</div>
            </div>
          </div>
        </div>
        <div class="col-4">
          <div class="stat-card blue">
            <div class="stat-icon"><i class="bi bi-clock-fill"></i></div>
            <div class="stat-info">
              <div class="stat-value"><?= $reqStats['pending'] ?></div>
              <div class="stat-label">Pending</div>
            </div>
          </div>
        </div>
        <div class="col-4">
          <div class="stat-card green">
            <div class="stat-icon"><i class="bi bi-heart-fill"></i></div>
            <div class="stat-info">
              <div class="stat-value"><?= count($myFavs) ?></div>
              <div class="stat-label">Favourites</div>
            </div>
          </div>
        </div>
      </div>

      <!-- My Requests (recent 3) -->
      <?php if (!empty($myRequests)): ?>
      <div class="card mb-4">
        <div class="card-header justify-content-between">
          <span><i class="bi bi-file-earmark-text me-2" style="color:var(--primary)"></i>Recent Requests</span>
          <a href="requests.php" class="btn btn-sm btn-outline-custom">View All</a>
        </div>
        <div class="table-responsive">
          <table class="custom-table">
            <thead><tr><th>Pet</th><th>Status</th><th>Submitted</th><th></th></tr></thead>
            <tbody>
              <?php foreach (array_slice($myRequests,0,3) as $r): ?>
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <img src="<?= APP_URL ?>/uploads/pets/<?= htmlspecialchars($r['pet_image']) ?>"
                         onerror="this.onerror=null;this.src='<?= APP_URL ?>/assets/images/default-pet.jpg'"
                         class="pet-thumb" alt="">
                    <div>
                      <div class="fw-800"><?= htmlspecialchars($r['pet_name']) ?></div>
                      <div class="text-muted" style="font-size:.75rem"><?= $r['category'] ?></div>
                    </div>
                  </div>
                </td>
                <td><span class="badge-custom badge-<?= strtolower($r['status']) ?>"><?= $r['status'] ?></span></td>
                <td style="font-size:.78rem;color:var(--text-muted)"><?= date('M j, Y',strtotime($r['created_at'])) ?></td>
                <td><a href="<?= APP_URL ?>/views/public/pet-detail.php?id=<?= $r['pet_id'] ?>" class="btn btn-sm btn-outline-custom"><i class="bi bi-eye"></i></a></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>

      <!-- Available Pets -->
      <div class="card">
        <div class="card-header justify-content-between">
          <span><i class="bi bi-heart me-2" style="color:var(--primary)"></i>Available Pets</span>
          <a href="<?= APP_URL ?>/views/public/pets.php" class="btn btn-sm btn-outline-custom">Browse All</a>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <?php foreach ($availablePets as $pet): ?>
            <div class="col-sm-6 col-lg-4">
              <div class="pet-card">
                <div class="pet-card-img-wrapper">
                  <img src="<?= APP_URL ?>/uploads/pets/<?= htmlspecialchars($pet['image']) ?>"
                       onerror="this.onerror=null;this.src='<?= APP_URL ?>/assets/images/default-pet.jpg'"
                       class="pet-card-img" alt="<?= htmlspecialchars($pet['name']) ?>" loading="lazy">
                  <div class="pet-card-overlay">
                    <a href="<?= APP_URL ?>/views/public/pet-detail.php?id=<?= $pet['id'] ?>" class="btn btn-primary-custom btn-sm">View</a>
                  </div>
                </div>
                <div class="pet-card-body">
                  <div class="pet-card-name"><?= htmlspecialchars($pet['name']) ?></div>
                  <div class="pet-card-breed"><?= htmlspecialchars($pet['breed']) ?></div>
                  <div class="pet-meta">
                    <div class="pet-meta-item"><i class="bi bi-calendar3"></i><?= $pet['age'] ?> yrs</div>
                    <div class="pet-meta-item"><i class="bi bi-tag"></i><?= $pet['category'] ?></div>
                  </div>
                  <a href="<?= APP_URL ?>/views/public/pet-detail.php?id=<?= $pet['id'] ?>"
                     class="btn btn-primary-custom btn-sm w-100">Adopt Me</a>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>const APP_URL='<?= APP_URL ?>';</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
