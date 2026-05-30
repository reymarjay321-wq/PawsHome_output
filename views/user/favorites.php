<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
Auth::requireUser();
require_once __DIR__ . '/../../models/Favorite.php';
$user = Auth::user();
$favM = new Favorite();
$favs = $favM->getUserFavorites($user['id']);
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>My Favourites — PawsHome</title>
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
      <a href="favorites.php" class="u-nav-link active"><i class="bi bi-heart-fill"></i>My Favourites</a>
      <a href="requests.php" class="u-nav-link"><i class="bi bi-file-earmark-text"></i>My Requests</a>
      <a href="profile.php" class="u-nav-link"><i class="bi bi-person"></i>Profile</a>
      <div style="border-top:1px solid var(--border);margin:8px 0"></div>
      <a href="logout.php" class="u-nav-link" style="color:var(--danger)"><i class="bi bi-box-arrow-right"></i>Logout</a>
    </nav>
  </aside>

  <div class="user-main">
    <div style="background:var(--card-bg);border-bottom:1px solid var(--border);padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:99">
      <h2 style="font-size:1.1rem;font-weight:800;margin:0">❤️ My Favourites</h2>
      <button class="dark-toggle" id="darkToggle"><i class="bi bi-moon-fill"></i></button>
    </div>

    <div style="padding:28px">
      <?php if (empty($favs)): ?>
      <div class="empty-state">
        <i class="bi bi-heart"></i>
        <h5>No favourites yet</h5>
        <p>Browse our available pets and click the heart icon to save them here.</p>
        <a href="<?= APP_URL ?>/views/public/pets.php" class="btn btn-primary-custom mt-2">Find a Pet</a>
      </div>
      <?php else: ?>
      <div class="row g-4">
        <?php foreach ($favs as $pet): ?>
        <div class="col-sm-6 col-lg-4 col-xl-3" id="favCard_<?= $pet['id'] ?>">
          <div class="pet-card">
            <button class="favorite-btn active" onclick="removeFav(<?= $pet['id'] ?>)" title="Remove">
              <i class="bi bi-heart-fill"></i>
            </button>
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
              <div class="d-flex gap-2">
                <a href="<?= APP_URL ?>/views/public/pet-detail.php?id=<?= $pet['id'] ?>"
                   class="btn btn-primary-custom btn-sm flex-fill">Adopt Me</a>
              </div>
              <div class="text-muted mt-2" style="font-size:.72rem;text-align:center">
                Saved <?= date('M j, Y',strtotime($pet['favorited_at'])) ?>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const APP_URL = '<?= APP_URL ?>';
function removeFav(petId) {
  ajax(APP_URL + '/controllers/AdoptionController.php', { action:'toggle_favorite', pet_id:petId })
    .then(res => {
      if (res.success && res.action === 'removed') {
        const card = document.getElementById('favCard_' + petId);
        card.style.transition = 'opacity .4s, transform .4s';
        card.style.opacity = '0';
        card.style.transform = 'scale(.9)';
        setTimeout(() => card.remove(), 400);
        toast('Removed from favourites.', 'info');
      }
    });
}
</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
