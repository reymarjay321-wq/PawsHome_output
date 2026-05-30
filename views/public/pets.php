<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/Pet.php';
require_once __DIR__ . '/../../models/Favorite.php';

$petM = new Pet();
$favM = new Favorite();

$page   = max(1, (int)($_GET['page'] ?? 1));
$search = sanitize($_GET['search'] ?? '');
$cat    = sanitize($_GET['category'] ?? '');
$status = 'Available'; // public only sees available
$gender = sanitize($_GET['gender'] ?? '');

$filters = ['search' => $search, 'category' => $cat, 'status' => $status, 'gender' => $gender];
$pets    = $petM->getAll($filters, $page);
$total   = $petM->getCount($filters);
$paging  = paginate($total, $page);

$isUser = Auth::isUser();
$userId = $isUser ? Auth::user()['id'] : null;

// Get user's favourites for heart state
$userFavs = [];
if ($isUser) {
    $favList = $favM->getUserFavorites($userId);
    $userFavs = array_column($favList, 'id');
}
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Find a Pet — PawsHome</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/../partials/navbar.php'; ?>

<!-- Page Header -->
<div class="page-header">
  <div class="container">
    <h1 class="section-title page-header-title">🐾 Find Your Perfect Pet</h1>
    <p class="section-subtitle page-header-subtitle"><?= $total ?> pets available for adoption</p>

    <!-- Search Bar -->
    <form method="GET" class="mt-4">
      <div class="row g-2 align-items-end">
        <div class="col-md-4">
          <div class="search-box" style="max-width:100%">
            <i class="bi bi-search"></i>
            <input type="text" name="search" class="form-control" placeholder="Search by name or breed…"
                   value="<?= htmlspecialchars($search) ?>">
          </div>
        </div>
        <div class="col-auto">
          <select name="category" class="form-select">
            <option value="">All Categories</option>
            <?php foreach (['Dog','Cat','Bird','Rabbit','Fish','Hamster','Other'] as $c): ?>
            <option <?= $cat === $c ? 'selected' : '' ?>><?= $c ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-auto">
          <select name="gender" class="form-select">
            <option value="">Any Gender</option>
            <option <?= $gender === 'Male' ? 'selected' : '' ?>>Male</option>
            <option <?= $gender === 'Female' ? 'selected' : '' ?>>Female</option>
          </select>
        </div>
        <div class="col-auto">
          <button type="submit" class="btn btn-primary-custom">
            <i class="bi bi-funnel me-1"></i>Filter
          </button>
        </div>
        <?php if ($search || $cat || $gender): ?>
        <div class="col-auto">
          <a href="pets.php" class="btn btn-outline-custom">
            <i class="bi bi-x me-1"></i>Clear
          </a>
        </div>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<!-- Pets Grid -->
<div class="py-5">
  <div class="container">
    <?php if (empty($pets)): ?>
    <div class="empty-state">
      <i class="bi bi-search"></i>
      <h5>No pets found</h5>
      <p>Try adjusting your search or filter options.</p>
      <a href="pets.php" class="btn btn-primary-custom mt-2">Show All Pets</a>
    </div>
    <?php else: ?>
    <div class="row g-4">
      <?php foreach ($pets as $i => $pet):
        $isFav = in_array($pet['id'], $userFavs);
      ?>
      <div class="col-sm-6 col-lg-4 col-xl-3 fade-up">
        <div class="pet-card">
          <?php if ($pet['is_featured']): ?>
          <div class="featured-badge">⭐ Featured</div>
          <?php endif; ?>

          <button class="favorite-btn <?= $isFav ? 'active' : '' ?>"
                  onclick="toggleFavorite(<?= $pet['id'] ?>, this)" title="Favourite">
            <i class="bi bi-heart<?= $isFav ? '-fill' : '' ?>"></i>
          </button>

          <div class="pet-card-img-wrapper">
            <img src="<?= APP_URL ?>/uploads/pets/<?= htmlspecialchars($pet['image']) ?>"
                 onerror="this.onerror=null;this.src='<?= APP_URL ?>/assets/images/default-pet.jpg'"
                 class="pet-card-img" alt="<?= htmlspecialchars($pet['name']) ?>" loading="lazy">
            <div class="pet-card-overlay">
              <a href="pet-detail.php?id=<?= $pet['id'] ?>" class="btn btn-primary-custom btn-sm">
                <i class="bi bi-eye me-1"></i>View Details
              </a>
            </div>
          </div>

          <div class="pet-card-body">
            <div class="d-flex justify-content-between align-items-start mb-1">
              <div class="pet-card-name"><?= htmlspecialchars($pet['name']) ?></div>
              <span class="badge-custom badge-<?= strtolower($pet['adoption_status']) ?>" style="font-size:.68rem">
                <?= $pet['adoption_status'] ?>
              </span>
            </div>
            <div class="pet-card-breed"><?= htmlspecialchars($pet['breed']) ?></div>
            <div class="pet-meta">
              <div class="pet-meta-item"><i class="bi bi-calendar3"></i><?= $pet['age'] ?> yr<?= $pet['age'] != 1 ? 's' : '' ?></div>
              <div class="pet-meta-item"><i class="bi bi-gender-<?= $pet['gender'] === 'Male' ? 'male' : 'female' ?>"></i><?= $pet['gender'] ?></div>
              <div class="pet-meta-item"><i class="bi bi-tag"></i><?= $pet['category'] ?></div>
            </div>
            <a href="pet-detail.php?id=<?= $pet['id'] ?>" class="btn btn-primary-custom btn-sm w-100">
              <i class="bi bi-heart me-1"></i>Adopt Me
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($paging['total_pages'] > 1): ?>
    <div class="pagination-wrapper mt-5">
      <?php if ($paging['has_prev']): ?>
        <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($cat) ?>&gender=<?= urlencode($gender) ?>" class="page-btn">
          <i class="bi bi-chevron-left"></i></a>
      <?php endif; ?>
      <?php for ($i = 1; $i <= $paging['total_pages']; $i++): ?>
        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($cat) ?>&gender=<?= urlencode($gender) ?>"
           class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
      <?php endfor; ?>
      <?php if ($paging['has_next']): ?>
        <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($cat) ?>&gender=<?= urlencode($gender) ?>" class="page-btn">
          <i class="bi bi-chevron-right"></i></a>
      <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>const APP_URL = '<?= APP_URL ?>';</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
