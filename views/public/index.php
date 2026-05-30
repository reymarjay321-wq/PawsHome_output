<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/Pet.php';
require_once __DIR__ . '/../../database/Database.php';

$petM     = new Pet();
$featured = $petM->getFeatured(6);
$stats    = $petM->getStats();
$db       = Database::getInstance();
$userCount = $db->count("SELECT COUNT(*) FROM users");

$categories = [
  ['emoji' => '🐕', 'name' => 'Dog'],
  ['emoji' => '🐈', 'name' => 'Cat'],
  ['emoji' => '🦜', 'name' => 'Bird'],
  ['emoji' => '🐰', 'name' => 'Rabbit'],
  ['emoji' => '🐟', 'name' => 'Fish'],
  ['emoji' => '🐹', 'name' => 'Hamster'],
  ['emoji' => '🐾', 'name' => 'Other'],
];

$steps = [
  ['icon' => '🔍', 'title' => 'Browse Pets',      'desc' => 'Explore our gallery of adorable pets looking for a new home. Filter by species, age, and more.'],
  ['icon' => '❤️', 'title' => 'Choose Your Match', 'desc' => 'Found the one? Save them to your favorites and learn all about their personality and needs.'],
  ['icon' => '📝', 'title' => 'Submit Request',    'desc' => 'Fill out a simple adoption form telling us about your home and lifestyle.'],
  ['icon' => '🏠', 'title' => 'Welcome Home!',     'desc' => 'Once approved, your new family member comes home. The adventure begins!'],
];
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars(APP_NAME) ?> — Find Your Perfect Pet</title>
  <meta name="description" content="Adopt a pet and change a life. Browse hundreds of dogs, cats, birds and more looking for a loving home.">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/../partials/navbar.php'; ?>

<!-- ── Hero Section ── -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 hero-content">
        <div class="badge-custom badge-available hero-badge">
          🐾 <?= $stats['available'] ?> Pets Looking for a Home
        </div>
        <h1 class="hero-title">
          Give a Pet<br>
          <span class="hero-title-highlight">a Second Chance</span><br>
          at Love ❤️
        </h1>
        <p class="hero-subtitle">
          Find your perfect companion from our shelter. Every pet deserves a loving family, and every family deserves the joy of a pet.
        </p>
        <div class="hero-cta">
          <a href="<?= APP_URL ?>/views/public/pets.php" class="btn btn-primary-custom btn-lg">
            <i class="bi bi-search-heart me-2"></i>Find a Pet
          </a>
          <a href="<?= APP_URL ?>/views/public/about.php" class="btn btn-outline-custom btn-lg">
            <i class="bi bi-info-circle me-2"></i>Learn More
          </a>
        </div>

        <!-- Mini Stats -->
        <div class="hero-stats">
          <div class="hero-stat">
            <div class="hero-stat-value hero-stat-primary"><?= $stats['total'] ?>+</div>
            <div class="hero-stat-label">Total Pets</div>
          </div>
          <div class="hero-stat">
            <div class="hero-stat-value hero-stat-success"><?= $stats['adopted'] ?>+</div>
            <div class="hero-stat-label">Adopted</div>
          </div>
          <div class="hero-stat">
            <div class="hero-stat-value hero-stat-secondary"><?= $userCount ?>+</div>
            <div class="hero-stat-label">Happy Families</div>
          </div>
        </div>
      </div>

      <div class="col-lg-6 text-center">
        <div class="hero-img-wrapper">
          <?php if (file_exists(__DIR__ . '/../../assets/images/hero-pets.jpg')): ?>
          <img src="<?= APP_URL ?>/assets/images/hero-pets.jpg"
               alt="Happy pets" class="hero-img">
          <?php else: ?>
          <div class="hero-img-placeholder">
            <div class="hero-placeholder-inner">
              <div class="hero-placeholder-emoji">🐶🐱</div>
              <div class="hero-placeholder-emoji hero-placeholder-emoji-2">🐰🦜</div>
              <div class="hero-placeholder-label">Find Your Perfect Pet</div>
              <div class="hero-placeholder-sub"><?= $stats['available'] ?> adorable pets waiting</div>
            </div>
          </div>
          <?php endif; ?>

          <!-- Floating Cards -->
          <div class="hero-float-card hero-float-bottom">
            <div class="hero-float-label">AVAILABLE NOW</div>
            <div class="hero-float-value"><?= $stats['available'] ?> Pets</div>
          </div>
          <div class="hero-float-card hero-float-top hero-float-accent">
            <div class="hero-float-label-light">😊 Happy</div>
            <div class="hero-float-value-light"><?= $stats['adopted'] ?>+ Adopted</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── Category Filter Row ── -->
<section class="category-bar">
  <div class="container">
    <div class="category-list">
      <?php foreach ($categories as $cat): ?>
      <a href="<?= APP_URL ?>/views/public/pets.php?category=<?= urlencode($cat['name']) ?>"
         class="btn btn-outline-custom category-btn">
        <span class="category-emoji"><?= $cat['emoji'] ?></span>
        <?= $cat['name'] ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── Featured Pets ── -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">🌟 Featured Pets</h2>
      <p class="section-subtitle">Meet some of our wonderful animals looking for a forever home</p>
    </div>

    <?php if (empty($featured)): ?>
    <div class="empty-state">
      <i class="bi bi-heart"></i>
      <h5>No featured pets yet</h5>
      <p>Check back soon — we add new pets regularly!</p>
      <a href="<?= APP_URL ?>/views/public/pets.php" class="btn btn-primary-custom mt-2">Browse All Pets</a>
    </div>
    <?php else: ?>
    <div class="row g-4">
      <?php foreach ($featured as $i => $pet): ?>
      <div class="col-sm-6 col-lg-4 fade-up stagger-<?= min($i + 1, 4) ?>">
        <div class="pet-card">
          <?php if ($pet['is_featured']): ?>
          <div class="featured-badge">⭐ Featured</div>
          <?php endif; ?>

          <?php if (Auth::isUser()): ?>
          <button class="favorite-btn" onclick="toggleFavorite(<?= $pet['id'] ?>, this)" title="Add to favorites">
            <i class="bi bi-heart-fill"></i>
          </button>
          <?php endif; ?>

          <div class="pet-card-img-wrapper">
            <img src="<?= APP_URL ?>/uploads/pets/<?= htmlspecialchars($pet['image']) ?>"
                 onerror="this.onerror=null;this.src='<?= APP_URL ?>/assets/images/default-pet.jpg'"
                 class="pet-card-img" alt="<?= htmlspecialchars($pet['name']) ?>">
            <div class="pet-card-overlay">
              <a href="<?= APP_URL ?>/views/public/pet-detail.php?id=<?= $pet['id'] ?>"
                 class="btn btn-primary-custom btn-sm">
                <i class="bi bi-eye me-1"></i>View Details
              </a>
            </div>
          </div>

          <div class="pet-card-body">
            <div class="pet-card-header">
              <div class="pet-card-name"><?= htmlspecialchars($pet['name']) ?></div>
              <span class="badge-custom badge-<?= strtolower($pet['adoption_status']) ?> badge-xs">
                <?= $pet['adoption_status'] ?>
              </span>
            </div>
            <div class="pet-card-breed"><?= htmlspecialchars($pet['breed']) ?></div>
            <div class="pet-meta">
              <div class="pet-meta-item">
                <i class="bi bi-calendar3"></i>
                <?= $pet['age'] ?> yr<?= $pet['age'] != 1 ? 's' : '' ?>
              </div>
              <div class="pet-meta-item">
                <i class="bi bi-gender-<?= $pet['gender'] === 'Male' ? 'male' : 'female' ?>"></i>
                <?= $pet['gender'] ?>
              </div>
              <div class="pet-meta-item">
                <i class="bi bi-tag"></i>
                <?= $pet['category'] ?>
              </div>
            </div>
            <div class="pet-actions">
              <a href="<?= APP_URL ?>/views/public/pet-detail.php?id=<?= $pet['id'] ?>"
                 class="btn btn-primary-custom btn-sm flex-fill">
                <i class="bi bi-heart me-1"></i>Adopt Me
              </a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-5">
      <a href="<?= APP_URL ?>/views/public/pets.php" class="btn btn-outline-custom btn-lg">
        <i class="bi bi-grid-3x3-gap me-2"></i>View All <?= $stats['available'] ?> Available Pets
      </a>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- ── How It Works ── -->
<section class="steps-section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">How Adoption Works</h2>
      <p class="section-subtitle">Simple steps to find your perfect companion</p>
    </div>
    <div class="row g-4">
      <?php foreach ($steps as $i => $step): ?>
      <div class="col-sm-6 col-lg-3">
        <div class="feature-card step-card step-card-<?= $i + 1 ?>">
          <div class="feature-icon step-icon">
            <?= $step['icon'] ?>
          </div>
          <div class="step-number">STEP <?= $i + 1 ?></div>
          <h5 class="step-title"><?= $step['title'] ?></h5>
          <p class="step-desc"><?= $step['desc'] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── CTA Section ── -->
<section class="cta-section">
  <div class="container text-center">
    <h2 class="cta-title">Ready to Find Your Furry Friend?</h2>
    <p class="cta-subtitle">
      Thousands of pets are waiting for their forever family. Start your adoption journey today!
    </p>
    <div class="cta-actions">
      <a href="<?= APP_URL ?>/views/public/pets.php" class="btn btn-lg cta-btn-primary">
        <i class="bi bi-search-heart me-2"></i>Browse All Pets
      </a>
      <?php if (!Auth::isUser()): ?>
      <a href="<?= APP_URL ?>/views/public/register.php" class="btn btn-lg cta-btn-outline">
        <i class="bi bi-person-plus me-2"></i>Create Account
      </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>const APP_URL = '<?= APP_URL ?>';</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
