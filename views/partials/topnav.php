<?php
// ============================================================
// Partial: Admin Top Navbar
// Variable $pageTitle should be set before including
// ============================================================
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/AdoptionRequest.php';
require_once __DIR__ . '/../../models/Pet.php';

$pageTitle = $pageTitle ?? 'Dashboard';

// --- Real notifications ---
$adoptionModel = new AdoptionRequest();
$petModel      = new Pet();

// Pending adoption requests
$pendingCount    = $adoptionModel->getCount(['status' => 'Pending']);
$pendingRequests = $adoptionModel->getAll(['status' => 'Pending'], 1);
$pendingRequests = array_slice($pendingRequests, 0, 5);

// Pets added in the last 7 days
$recentPets = $petModel->getRecent(5);
$newPetsCount = 0;
foreach ($recentPets as $p) {
    if (!empty($p['created_at']) && strtotime($p['created_at']) >= strtotime('-7 days')) {
        $newPetsCount++;
    }
}

$totalNotifs = $pendingCount + $newPetsCount;
?>
<nav class="top-navbar">
  <button class="navbar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
    <i class="bi bi-list" style="font-size:1.4rem"></i>
  </button>

  <h1 class="page-title"><?= htmlspecialchars($pageTitle) ?></h1>

  <div class="navbar-right">
    <!-- Dark Mode -->
    <button class="dark-toggle" id="darkToggle" title="Toggle dark mode" aria-label="Toggle dark mode">
      <i class="bi bi-moon-fill"></i>
    </button>

    <!-- Notifications -->
    <div class="dropdown notif-dropdown">
      <button class="icon-btn notif-btn" data-bs-toggle="dropdown" title="Notifications" aria-label="Notifications">
        <i class="bi bi-bell-fill"></i>
        <?php if ($totalNotifs > 0): ?>
        <span class="notif-badge"><?= $totalNotifs > 9 ? '9+' : $totalNotifs ?></span>
        <?php endif; ?>
      </button>

      <div class="dropdown-menu dropdown-menu-end shadow notif-panel">
        <div class="notif-header">
          <span class="notif-header-title">🔔 Notifications</span>
          <?php if ($totalNotifs > 0): ?>
          <span class="notif-count-chip"><?= $totalNotifs ?> new</span>
          <?php endif; ?>
        </div>

        <div class="notif-body">
          <?php if ($pendingCount > 0): ?>
          <!-- Pending Adoption Requests -->
          <div class="notif-section-label">Adoption Requests</div>
          <?php foreach ($pendingRequests as $req): ?>
          <a href="<?= APP_URL ?>/views/admin/adoptions.php" class="notif-item notif-item-warning">
            <div class="notif-icon notif-icon-warning">
              <i class="bi bi-file-earmark-person"></i>
            </div>
            <div class="notif-text">
              <div class="notif-title">
                <strong><?= htmlspecialchars($req['user_name'] ?? 'A user') ?></strong>
                wants to adopt <strong><?= htmlspecialchars($req['pet_name'] ?? 'a pet') ?></strong>
              </div>
              <div class="notif-time">
                <?php
                  $ts = !empty($req['created_at']) ? strtotime($req['created_at']) : false;
                  echo $ts ? human_time_diff($ts) : '';
                ?>
              </div>
            </div>
          </a>
          <?php endforeach; ?>
          <?php if ($pendingCount > 5): ?>
          <a href="<?= APP_URL ?>/views/admin/adoptions.php?status=Pending" class="notif-view-all">
            View all <?= $pendingCount ?> pending requests →
          </a>
          <?php endif; ?>
          <?php endif; ?>

          <?php
          $newPets = array_filter($recentPets, fn($p) =>
            !empty($p['created_at']) && strtotime($p['created_at']) >= strtotime('-7 days')
          );
          if (!empty($newPets)):
          ?>
          <!-- New Pets -->
          <div class="notif-section-label">New Pets Added</div>
          <?php foreach ($newPets as $pet): ?>
          <a href="<?= APP_URL ?>/views/admin/pets.php" class="notif-item notif-item-success">
            <div class="notif-icon notif-icon-success">
              <i class="bi bi-heart-fill"></i>
            </div>
            <div class="notif-text">
              <div class="notif-title">
                <strong><?= htmlspecialchars($pet['name']) ?></strong>
                (<?= htmlspecialchars($pet['category']) ?>) was added
              </div>
              <div class="notif-time">
                <?php
                  $ts = !empty($pet['created_at']) ? strtotime($pet['created_at']) : false;
                  echo $ts ? human_time_diff($ts) : '';
                ?>
              </div>
            </div>
          </a>
          <?php endforeach; ?>
          <?php endif; ?>

          <?php if ($totalNotifs === 0): ?>
          <div class="notif-empty">
            <i class="bi bi-bell-slash"></i>
            <div>All caught up!</div>
            <div class="notif-empty-sub">No new notifications</div>
          </div>
          <?php endif; ?>
        </div>

        <div class="notif-footer">
          <a href="<?= APP_URL ?>/views/admin/adoptions.php" class="notif-footer-link">
            View All Requests
          </a>
        </div>
      </div>
    </div>

    <!-- Admin Dropdown -->
    <?php $admin = Auth::admin(); ?>
    <div class="dropdown">
      <div class="admin-avatar" data-bs-toggle="dropdown" style="cursor:pointer" title="<?= htmlspecialchars($admin['name']) ?>">
        <?= strtoupper(substr($admin['name'], 0, 1)) ?>
      </div>
      <ul class="dropdown-menu dropdown-menu-end shadow navbar-dropdown" style="min-width:180px">
        <li class="px-3 py-2 border-bottom">
          <div class="fw-800" style="font-size:.85rem"><?= htmlspecialchars($admin['name']) ?></div>
          <div class="text-muted" style="font-size:.75rem"><?= htmlspecialchars($admin['email']) ?></div>
        </li>
        <li><a class="dropdown-item py-2" href="<?= APP_URL ?>/views/admin/profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
        <li><a class="dropdown-item py-2" href="<?= APP_URL ?>/views/admin/profile.php"><i class="bi bi-gear me-2"></i>Settings</a></li>
        <li><hr class="dropdown-divider my-1"></li>
        <li>
          <a class="dropdown-item py-2 text-danger" href="<?= APP_URL ?>/views/admin/logout.php">
            <i class="bi bi-box-arrow-right me-2"></i>Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<?php
// Helper: human-readable time difference
function human_time_diff(int $ts): string {
    $diff = time() - $ts;
    if ($diff < 60)          return 'Just now';
    if ($diff < 3600)        return floor($diff / 60) . 'm ago';
    if ($diff < 86400)       return floor($diff / 3600) . 'h ago';
    if ($diff < 604800)      return floor($diff / 86400) . 'd ago';
    return date('M j', $ts);
}
?>
