<?php
// ============================================================
// Partial: Admin Sidebar
// ============================================================
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
$admin = Auth::admin();
$currentPage = basename($_SERVER['PHP_SELF']);

// Count pending requests for badge
require_once __DIR__ . '/../../database/Database.php';
$db = Database::getInstance();
$pendingCount = $db->count("SELECT COUNT(*) FROM adoption_requests WHERE status = 'Pending'");
$unreadMessages = $db->count("SELECT COUNT(*) FROM contacts WHERE is_read = 0");
?>
<div class="sidebar" id="sidebar">
  <!-- Logo -->
  <div class="sidebar-logo">
    <div class="sidebar-logo-icon">🐾</div>
    <div class="sidebar-logo-text">Paws<span>Home</span></div>
  </div>

  <!-- Navigation -->
  <nav class="sidebar-nav">
    <div class="sidebar-section-title">Main</div>

    <a href="<?= APP_URL ?>/views/admin/dashboard.php"
       class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
      <i class="bi bi-grid-1x2-fill"></i>
      <span class="sidebar-label">Dashboard</span>
    </a>

    <div class="sidebar-section-title">Manage</div>

    <a href="<?= APP_URL ?>/views/admin/pets.php"
       class="nav-link <?= $currentPage === 'pets.php' ? 'active' : '' ?>">
      <i class="bi bi-heart-fill"></i>
      <span class="sidebar-label">Pets</span>
    </a>

    <a href="<?= APP_URL ?>/views/admin/users.php"
       class="nav-link <?= $currentPage === 'users.php' ? 'active' : '' ?>">
      <i class="bi bi-people-fill"></i>
      <span class="sidebar-label">Users</span>
    </a>

    <a href="<?= APP_URL ?>/views/admin/adoptions.php"
       class="nav-link <?= $currentPage === 'adoptions.php' ? 'active' : '' ?>">
      <i class="bi bi-file-earmark-text-fill"></i>
      <span class="sidebar-label">Adoption Requests</span>
      <?php if ($pendingCount > 0): ?>
        <span class="sidebar-badge"><?= $pendingCount ?></span>
      <?php endif; ?>
    </a>

    <a href="<?= APP_URL ?>/views/admin/messages.php"
       class="nav-link <?= $currentPage === 'messages.php' ? 'active' : '' ?>">
      <i class="bi bi-envelope-fill"></i>
      <span class="sidebar-label">Messages</span>
      <?php if ($unreadMessages > 0): ?>
        <span class="sidebar-badge"><?= $unreadMessages ?></span>
      <?php endif; ?>
    </a>

    <div class="sidebar-section-title">Other</div>

    <a href="<?= APP_URL ?>/views/admin/reports.php"
       class="nav-link <?= $currentPage === 'reports.php' ? 'active' : '' ?>">
      <i class="bi bi-bar-chart-fill"></i>
      <span class="sidebar-label">Reports</span>
    </a>

    <a href="<?= APP_URL ?>/views/admin/profile.php"
       class="nav-link <?= $currentPage === 'profile.php' ? 'active' : '' ?>">
      <i class="bi bi-person-gear"></i>
      <span class="sidebar-label">My Profile</span>
    </a>

    <a href="<?= APP_URL ?>/views/public/index.php" class="nav-link" target="_blank">
      <i class="bi bi-globe"></i>
      <span class="sidebar-label">View Site</span>
    </a>
  </nav>

  <!-- Admin Profile -->
  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="admin-avatar"><?= strtoupper(substr($admin['name'], 0, 1)) ?></div>
      <div class="sidebar-label">
        <div class="sidebar-user-name"><?= htmlspecialchars($admin['name']) ?></div>
        <div class="sidebar-user-role">Administrator</div>
      </div>
    </div>
    <a href="<?= APP_URL ?>/views/admin/logout.php" class="nav-link sidebar-logout">
      <i class="bi bi-box-arrow-right"></i>
      <span class="sidebar-label">Logout</span>
    </a>
  </div>
</div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
