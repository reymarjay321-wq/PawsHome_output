<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/Pet.php';
require_once __DIR__ . '/../../database/Database.php';
$petStats = (new Pet())->getStats();
$db = Database::getInstance();
$userCount = $db->count("SELECT COUNT(*) FROM users");
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us — PawsHome</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/../partials/navbar.php'; ?>

<!-- Hero -->
<div style="background:linear-gradient(135deg,#fff7ed,#fef3c7,#ede9fe);padding:72px 0">
  <div class="container text-center">
    <div style="font-size:4rem;margin-bottom:16px">🐾</div>
    <h1 class="section-title">About PawsHome</h1>
    <p class="section-subtitle" style="max-width:580px;margin:0 auto">
      We are a passionate team dedicated to giving every shelter animal a loving forever home. 
      Our mission is simple: connect hearts, change lives.
    </p>
  </div>
</div>

<!-- Mission -->
<section class="py-5">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <img src="https://images.unsplash.com/photo-1601758125946-6ec2ef64daf8?w=600&h=450&fit=crop"
             alt="Happy pets" class="hero-img w-100" onerror="this.style.display='none'">
      </div>
      <div class="col-lg-6">
        <h2 class="section-title" style="font-size:2rem">Our Mission &amp; Values</h2>
        <p class="text-muted mb-4" style="line-height:1.8">
          PawsHome was founded with one simple belief: every animal deserves love and a safe home. 
          We work tirelessly to rescue, rehabilitate, and rehome animals of all kinds — 
          from energetic puppies to gentle senior cats.
        </p>
        <div class="d-flex flex-column gap-3">
          <?php
          $values = [
            ['icon'=>'heart-fill','color'=>'#fef2f2','ic_color'=>'#ef4444','title'=>'Compassion First','desc'=>'Every decision we make puts the wellbeing of animals and adopters at the centre.'],
            ['icon'=>'shield-check-fill','color'=>'#f0fdf4','ic_color'=>'#22c55e','title'=>'Safe Adoption Process','desc'=>'Thorough screening ensures every pet goes to a safe, loving environment.'],
            ['icon'=>'people-fill','color'=>'#eff6ff','ic_color'=>'#0ea5e9','title'=>'Community Driven','desc'=>'Our volunteer network and community support make it all possible.'],
          ];
          foreach ($values as $v):
          ?>
          <div class="d-flex gap-3 align-items-start p-3 rounded" style="background:<?= $v['color'] ?>">
            <div style="width:44px;height:44px;border-radius:10px;background:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0">
              <i class="bi bi-<?= $v['icon'] ?>" style="color:<?= $v['ic_color'] ?>;font-size:1.2rem"></i>
            </div>
            <div>
              <div style="font-weight:800;margin-bottom:2px"><?= $v['title'] ?></div>
              <div style="font-size:.85rem;color:var(--text-muted)"><?= $v['desc'] ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Stats -->
<section class="py-5" style="background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff">
  <div class="container">
    <div class="row g-4 text-center">
      <?php
      $nums = [
        ['value'=>$petStats['total'].'+'  ,'label'=>'Animals in Our Care','icon'=>'heart'],
        ['value'=>$petStats['adopted'].'+'  ,'label'=>'Successful Adoptions','icon'=>'house-heart'],
        ['value'=>$userCount.'+'         ,'label'=>'Happy Adopter Families','icon'=>'people'],
        ['value'=>'7+'                   ,'label'=>'Pet Categories','icon'=>'grid'],
      ];
      foreach ($nums as $n):
      ?>
      <div class="col-6 col-lg-3">
        <i class="bi bi-<?= $n['icon'] ?>" style="font-size:2rem;opacity:.8;margin-bottom:8px;display:block"></i>
        <div style="font-size:2.4rem;font-weight:800;font-family:var(--font-display)"><?= $n['value'] ?></div>
        <div style="opacity:.85;font-size:.9rem"><?= $n['label'] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Team -->
<section class="py-5">
  <div class="container text-center">
    <h2 class="section-title">Meet Our Team</h2>
    <p class="section-subtitle">The passionate people behind PawsHome</p>
    <div class="row g-4 justify-content-center">
      <?php
      $team = [
        ['name'=>'Maria Santos','role'=>'Founder &amp; Director','emoji'=>'👩‍💼'],
        ['name'=>'Juan Reyes','role'=>'Head Veterinarian','emoji'=>'👨‍⚕️'],
        ['name'=>'Ana Lim','role'=>'Adoption Coordinator','emoji'=>'👩‍🔬'],
        ['name'=>'Carlos Garcia','role'=>'Volunteer Manager','emoji'=>'👨‍🤝‍👨'],
      ];
      foreach ($team as $member):
      ?>
      <div class="col-6 col-lg-3">
        <div class="card p-4 text-center">
          <div style="font-size:3.5rem;margin-bottom:12px"><?= $member['emoji'] ?></div>
          <div style="font-weight:800;margin-bottom:4px"><?= $member['name'] ?></div>
          <div style="color:var(--primary);font-size:.82rem;font-weight:700"><?= $member['role'] ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-5" style="background:var(--body-bg)">
  <div class="container text-center">
    <h2 class="section-title" style="font-size:1.8rem">Ready to Make a Difference?</h2>
    <p class="text-muted mb-4">Adopt a pet today and change two lives — yours and theirs.</p>
    <a href="<?= APP_URL ?>/views/public/pets.php" class="btn btn-primary-custom btn-lg me-3">
      <i class="bi bi-search-heart me-2"></i>Find a Pet
    </a>
    <a href="<?= APP_URL ?>/views/public/contact.php" class="btn btn-outline-custom btn-lg">
      <i class="bi bi-chat-dots me-2"></i>Contact Us
    </a>
  </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>const APP_URL='<?= APP_URL ?>';</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
