<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
Auth::requireUser();
require_once __DIR__ . '/../../models/AdoptionRequest.php';
$user   = Auth::user();
$reqM   = new AdoptionRequest();
$page   = max(1,(int)($_GET['page'] ?? 1));
$reqs   = $reqM->getAll(['user_id' => $user['id']], $page);
$total  = $reqM->getCount(['user_id' => $user['id']]);
$paging = paginate($total, $page);
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>My Requests — PawsHome</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
  <style>
    .user-layout{display:flex;min-height:100vh}
    .user-sidebar{width:240px;background:var(--card-bg);border-right:1px solid var(--border);padding:24px 0;position:fixed;top:0;left:0;height:100vh;overflow-y:auto;z-index:100}
    .user-main{margin-left:240px;flex:1}
    .u-nav-link{display:flex;align-items:center;gap:10px;padding:11px 24px;color:var(--text-muted);font-weight:600;font-size:.88rem;transition:var(--transition)}
    .u-nav-link:hover,.u-nav-link.active{color:var(--primary);background:rgba(249,115,22,.08)}
    .u-nav-link i{font-size:1rem;width:18px;text-align:center}
    @media(max-width:768px){.user-sidebar{display:none}.user-main{margin-left:0}}
  </style>
</head>
<body>
<div class="user-layout">
  <aside class="user-sidebar">
    <div style="padding:0 24px 16px;border-bottom:1px solid var(--border)">
      <a href="<?= APP_URL ?>/views/public/index.php" style="font-size:1.2rem;font-weight:800;color:var(--text);text-decoration:none">🐾 Paws<span style="color:var(--primary)">Home</span></a>
    </div>
    <div class="text-center py-4" style="border-bottom:1px solid var(--border)">
      <div class="profile-avatar mx-auto"><?= strtoupper(substr($user['name'],0,1)) ?></div>
      <div style="font-weight:800;font-size:.95rem"><?= htmlspecialchars($user['name']) ?></div>
    </div>
    <nav style="padding:12px 0">
      <a href="dashboard.php" class="u-nav-link"><i class="bi bi-grid-1x2"></i>Dashboard</a>
      <a href="<?= APP_URL ?>/views/public/pets.php" class="u-nav-link"><i class="bi bi-search-heart"></i>Browse Pets</a>
      <a href="favorites.php" class="u-nav-link"><i class="bi bi-heart"></i>My Favourites</a>
      <a href="requests.php" class="u-nav-link active"><i class="bi bi-file-earmark-text-fill"></i>My Requests</a>
      <a href="profile.php" class="u-nav-link"><i class="bi bi-person"></i>Profile</a>
      <div style="border-top:1px solid var(--border);margin:8px 0"></div>
      <a href="logout.php" class="u-nav-link" style="color:var(--danger)"><i class="bi bi-box-arrow-right"></i>Logout</a>
    </nav>
  </aside>

  <div class="user-main">
    <div style="background:var(--card-bg);border-bottom:1px solid var(--border);padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:99">
      <h2 style="font-size:1.1rem;font-weight:800;margin:0">📋 My Adoption Requests</h2>
      <button class="dark-toggle" id="darkToggle"><i class="bi bi-moon-fill"></i></button>
    </div>

    <div style="padding:28px">
      <?php if (empty($reqs)): ?>
      <div class="empty-state">
        <i class="bi bi-file-earmark-text"></i>
        <h5>No requests yet</h5>
        <p>You haven't submitted any adoption requests. Browse pets to get started!</p>
        <a href="<?= APP_URL ?>/views/public/pets.php" class="btn btn-primary-custom mt-2">Find a Pet</a>
      </div>
      <?php else: ?>

      <!-- Status Legend -->
      <div class="d-flex gap-2 flex-wrap mb-4">
        <?php foreach (['Pending'=>'badge-pending','Approved'=>'badge-approved','Rejected'=>'badge-rejected','Completed'=>'badge-completed'] as $s => $cls): ?>
        <span class="badge-custom <?= $cls ?>"><?= $s ?></span>
        <?php endforeach; ?>
      </div>

      <div class="row g-4">
        <?php foreach ($reqs as $r): ?>
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <div class="d-flex gap-4 align-items-start flex-wrap">
                <img src="<?= APP_URL ?>/uploads/pets/<?= htmlspecialchars($r['pet_image']) ?>"
                     onerror="this.onerror=null;this.src='<?= APP_URL ?>/assets/images/default-pet.jpg'"
                     style="width:80px;height:80px;object-fit:cover;border-radius:12px;flex-shrink:0" alt="">
                <div style="flex:1;min-width:0">
                  <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                    <h5 style="font-weight:800;margin:0"><?= htmlspecialchars($r['pet_name']) ?></h5>
                    <span class="badge-custom badge-<?= strtolower($r['status']) ?>"><?= $r['status'] ?></span>
                  </div>
                  <div class="text-muted" style="font-size:.85rem;margin-bottom:8px"><?= $r['category'] ?></div>
                  <?php if ($r['message']): ?>
                  <p style="font-size:.85rem;color:var(--text-muted);margin-bottom:8px;font-style:italic">
                    "<?= htmlspecialchars($r['message']) ?>"
                  </p>
                  <?php endif; ?>
                  <?php if ($r['admin_notes']): ?>
                  <div class="p-2 rounded" style="background:#fef9c3;font-size:.82rem">
                    <strong>Admin Note:</strong> <?= htmlspecialchars($r['admin_notes']) ?>
                  </div>
                  <?php endif; ?>
                  <div class="text-muted mt-2" style="font-size:.75rem">
                    Submitted <?= date('F j, Y \a\t g:i A', strtotime($r['created_at'])) ?>
                    <?php if ($r['reviewed_at']): ?>
                    · Reviewed <?= date('F j, Y', strtotime($r['reviewed_at'])) ?>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="d-flex gap-2 flex-column">
                  <a href="<?= APP_URL ?>/views/public/pet-detail.php?id=<?= $r['pet_id'] ?>"
                     class="btn btn-sm btn-outline-custom"><i class="bi bi-eye me-1"></i>View Pet</a>
                  <?php if ($r['status'] === 'Pending'): ?>
                  <span class="text-muted text-center" style="font-size:.72rem">Under Review</span>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Pagination -->
      <?php if ($paging['total_pages'] > 1): ?>
      <div class="pagination-wrapper mt-4">
        <?php if ($paging['has_prev']): ?><a href="?page=<?= $page-1 ?>" class="page-btn"><i class="bi bi-chevron-left"></i></a><?php endif; ?>
        <?php for ($i=1;$i<=$paging['total_pages'];$i++): ?>
          <a href="?page=<?= $i ?>" class="page-btn <?= $i===$page?'active':'' ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($paging['has_next']): ?><a href="?page=<?= $page+1 ?>" class="page-btn"><i class="bi bi-chevron-right"></i></a><?php endif; ?>
      </div>
      <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>const APP_URL='<?= APP_URL ?>';</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
