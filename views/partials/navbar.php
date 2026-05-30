<?php
// ============================================================
// Partial: Public Navbar
// ============================================================
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
$currentPage = basename($_SERVER['PHP_SELF']);
$isUser  = Auth::isUser();
$user    = $isUser ? Auth::user() : null;
?>
<nav class="navbar navbar-expand-lg public-navbar sticky-top">
  <div class="container">
    <a class="navbar-brand navbar-logo" href="<?= APP_URL ?>/views/public/index.php">
      <span class="navbar-logo-icon">🐾</span>
      <span>Paws<span class="navbar-brand-highlight">Home</span></span>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="publicNav">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>"
             href="<?= APP_URL ?>/views/public/index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'pets.php' ? 'active' : '' ?>"
             href="<?= APP_URL ?>/views/public/pets.php">Find a Pet</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'about.php' ? 'active' : '' ?>"
             href="<?= APP_URL ?>/views/public/about.php">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'contact.php' ? 'active' : '' ?>"
             href="<?= APP_URL ?>/views/public/contact.php">Contact</a>
        </li>
      </ul>

      <div class="navbar-actions">
        <button class="dark-toggle" id="darkToggle" title="Toggle dark mode">
          <i class="bi bi-moon-fill"></i>
        </button>

        <?php if ($isUser): ?>
          <div class="dropdown">
            <button class="btn btn-outline-custom btn-sm dropdown-toggle" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($user['name']) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow navbar-dropdown">
              <li><a class="dropdown-item" href="<?= APP_URL ?>/views/user/dashboard.php">
                <i class="bi bi-grid me-2"></i>Dashboard</a></li>
              <li><a class="dropdown-item" href="<?= APP_URL ?>/views/user/favorites.php">
                <i class="bi bi-heart me-2"></i>Favorites</a></li>
              <li><a class="dropdown-item" href="<?= APP_URL ?>/views/user/requests.php">
                <i class="bi bi-file-text me-2"></i>My Requests</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?= APP_URL ?>/views/user/logout.php">
                <i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
          </div>
        <?php else: ?>
          <a href="<?= APP_URL ?>/views/public/login.php" class="btn btn-outline-custom btn-sm">Login</a>
          <a href="<?= APP_URL ?>/views/public/register.php" class="btn btn-primary-custom btn-sm">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
