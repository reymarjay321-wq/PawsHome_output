<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/auth.php';
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 — Page Not Found — PawsHome</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/views/partials/navbar.php'; ?>
<div style="min-height:70vh;display:flex;align-items:center;justify-content:center;padding:40px 20px">
  <div class="text-center">
    <div style="font-size:7rem;line-height:1;margin-bottom:20px">🐾</div>
    <h1 style="font-family:var(--font-display);font-size:5rem;font-weight:800;color:var(--primary);margin-bottom:0">404</h1>
    <h2 style="font-weight:800;margin-bottom:12px">Oops! Page not found</h2>
    <p class="text-muted mb-4" style="max-width:400px;margin:0 auto">
      The page you're looking for seems to have wandered off like a curious kitten. Let's help you find your way back.
    </p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="<?= APP_URL ?>/views/public/index.php" class="btn btn-primary-custom btn-lg">
        <i class="bi bi-house me-2"></i>Go Home
      </a>
      <a href="<?= APP_URL ?>/views/public/pets.php" class="btn btn-outline-custom btn-lg">
        <i class="bi bi-search-heart me-2"></i>Browse Pets
      </a>
    </div>
  </div>
</div>
<?php include __DIR__ . '/views/partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>const APP_URL='<?= APP_URL ?>';</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
