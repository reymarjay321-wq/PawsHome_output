<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/Pet.php';
require_once __DIR__ . '/../../models/Favorite.php';
require_once __DIR__ . '/../../models/AdoptionRequest.php';

$petM = new Pet();
$favM = new Favorite();
$reqM = new AdoptionRequest();

$id = (int)($_GET['id'] ?? 0);
$pet = $petM->getById($id);

if (!$pet) {
    header('Location: ' . APP_URL . '/views/public/pets.php');
    exit;
}

$petM->incrementViews($id);

$isUser  = Auth::isUser();
$userId  = $isUser ? Auth::user()['id'] : null;
$isFav   = $isUser && $favM->isFavorite($userId, $id);
$hasReq  = false;
if ($isUser) {
    require_once __DIR__ . '/../../database/Database.php';
    $db = Database::getInstance();
    $hasReq = $db->count(
        "SELECT COUNT(*) FROM adoption_requests WHERE user_id = ? AND pet_id = ? AND status IN ('Pending','Approved')",
        [$userId, $id]
    ) > 0;
}

// Related pets
$related = $petM->getAll(['category' => $pet['category'], 'status' => 'Available'], 1, 4);
$related = array_filter($related, fn($p) => $p['id'] != $id);
$related = array_slice($related, 0, 3);
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pet['name']) ?> — PawsHome</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/../partials/navbar.php'; ?>

<div class="container py-5">
  <!-- Breadcrumb -->
  <nav class="mb-4">
    <ol class="breadcrumb" style="font-size:.85rem">
      <li class="breadcrumb-item"><a href="<?= APP_URL ?>/views/public/index.php">Home</a></li>
      <li class="breadcrumb-item"><a href="pets.php">Pets</a></li>
      <li class="breadcrumb-item active"><?= htmlspecialchars($pet['name']) ?></li>
    </ol>
  </nav>

  <div class="row g-5">
    <!-- Left: Image -->
    <div class="col-lg-5">
      <div class="position-relative">
        <img src="<?= APP_URL ?>/uploads/pets/<?= htmlspecialchars($pet['image']) ?>"
             onerror="this.onerror=null;this.src='<?= APP_URL ?>/assets/images/default-pet.jpg'"
             class="pet-detail-img" alt="<?= htmlspecialchars($pet['name']) ?>">
        <?php if ($pet['is_featured']): ?>
        <div class="featured-badge" style="font-size:.82rem;top:16px;left:16px">⭐ Featured</div>
        <?php endif; ?>
        <!-- Favourite Button -->
        <button id="favBtn"
                class="favorite-btn <?= $isFav ? 'active' : '' ?>"
                style="position:absolute;top:16px;right:16px;width:44px;height:44px;font-size:1.1rem"
                onclick="handleFav(<?= $id ?>)" title="Add to favourites">
          <i class="bi bi-heart<?= $isFav ? '-fill' : '' ?>"></i>
        </button>
        <div style="position:absolute;bottom:16px;right:16px;background:rgba(0,0,0,.6);color:#fff;border-radius:8px;padding:6px 12px;font-size:.78rem;font-weight:700">
          <i class="bi bi-eye me-1"></i><?= number_format($pet['views']) ?> views
        </div>
      </div>
    </div>

    <!-- Right: Info -->
    <div class="col-lg-7">
      <div class="d-flex align-items-center gap-3 mb-2 flex-wrap">
        <span class="badge-custom badge-<?= strtolower($pet['adoption_status']) ?>">
          <?= $pet['adoption_status'] ?>
        </span>
        <span class="badge-custom badge-<?= str_replace(' ', '-', strtolower($pet['vaccination_status'])) ?>">
          <?= $pet['vaccination_status'] ?>
        </span>
        <span class="badge bg-light text-dark"><?= $pet['category'] ?></span>
      </div>

      <h1 style="font-family:var(--font-display);font-size:2.4rem;font-weight:800;margin-bottom:4px">
        <?= htmlspecialchars($pet['name']) ?>
      </h1>
      <p style="color:var(--text-muted);font-size:1.05rem;margin-bottom:24px">
        <?= htmlspecialchars($pet['breed']) ?>
      </p>

      <!-- Quick Info Grid -->
      <div class="row g-3 mb-4">
        <?php
        $info = [
          ['icon'=>'calendar3','label'=>'Age','value'=> $pet['age'] . ' Year' . ($pet['age'] != 1 ? 's' : '')],
          ['icon'=>'gender-' . ($pet['gender']==='Male'?'male':'female'),'label'=>'Gender','value'=>$pet['gender']],
          ['icon'=>'tag','label'=>'Category','value'=>$pet['category']],
          ['icon'=>'shield-check','label'=>'Vaccination','value'=>$pet['vaccination_status']],
        ];
        foreach ($info as $item):
        ?>
        <div class="col-6 col-sm-3">
          <div class="p-3 rounded text-center" style="background:var(--body-bg);border:1px solid var(--border)">
            <i class="bi bi-<?= $item['icon'] ?>" style="font-size:1.3rem;color:var(--primary);margin-bottom:6px;display:block"></i>
            <div style="font-size:.72rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px"><?= $item['label'] ?></div>
            <div style="font-weight:800;font-size:.88rem;color:var(--text);margin-top:2px"><?= $item['value'] ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Description -->
      <?php if ($pet['description']): ?>
      <div class="mb-4">
        <h5 style="font-weight:800;margin-bottom:8px">About <?= htmlspecialchars($pet['name']) ?></h5>
        <p style="color:var(--text-muted);line-height:1.8"><?= nl2br(htmlspecialchars($pet['description'])) ?></p>
      </div>
      <?php endif; ?>

      <!-- Actions -->
      <?php if ($pet['adoption_status'] === 'Available'): ?>
        <?php if ($isUser): ?>
          <?php if ($hasReq): ?>
          <div class="alert alert-info d-flex align-items-center gap-2">
            <i class="bi bi-clock-fill"></i>
            <div>You've already submitted an adoption request for <?= htmlspecialchars($pet['name']) ?>. We'll be in touch soon!</div>
          </div>
          <?php else: ?>
          <button class="btn btn-primary-custom btn-lg w-100 mb-3" onclick="openModal('adoptModal')">
            <i class="bi bi-heart-fill me-2"></i>Apply to Adopt <?= htmlspecialchars($pet['name']) ?>
          </button>
          <?php endif; ?>
        <?php else: ?>
        <div class="p-4 rounded mb-3" style="background:var(--body-bg);border:2px dashed var(--border);text-align:center">
          <p style="color:var(--text-muted);margin-bottom:12px">Please sign in to submit an adoption request.</p>
          <a href="login.php?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>" class="btn btn-primary-custom me-2">
            <i class="bi bi-person me-1"></i>Sign In
          </a>
          <a href="register.php" class="btn btn-outline-custom">Create Account</a>
        </div>
        <?php endif; ?>
      <?php elseif ($pet['adoption_status'] === 'Pending'): ?>
      <div class="alert alert-warning">
        <i class="bi bi-clock me-2"></i><?= htmlspecialchars($pet['name']) ?> has a pending adoption request and is not available right now.
      </div>
      <?php else: ?>
      <div class="alert alert-secondary">
        <i class="bi bi-house-heart me-2"></i><?= htmlspecialchars($pet['name']) ?> has already found a forever home. 🎉
      </div>
      <?php endif; ?>

      <div class="d-flex gap-2">
        <button class="btn btn-outline-custom flex-fill" id="favBtn2"
                onclick="handleFav(<?= $id ?>)">
          <i class="bi bi-heart<?= $isFav ? '-fill' : '' ?>" id="favIcon2"></i>
          <?= $isFav ? 'Unfavourite' : 'Save to Favourites' ?>
        </button>
        <a href="<?= APP_URL ?>/views/public/contact.php" class="btn btn-outline-custom flex-fill">
          <i class="bi bi-chat-dots me-1"></i>Ask a Question
        </a>
      </div>
    </div>
  </div>

  <!-- Related Pets -->
  <?php if (!empty($related)): ?>
  <div class="mt-5 pt-4" style="border-top:1px solid var(--border)">
    <h4 style="font-weight:800;margin-bottom:24px">More <?= $pet['category'] ?>s to Consider</h4>
    <div class="row g-4">
      <?php foreach ($related as $r): ?>
      <div class="col-sm-6 col-lg-4">
        <div class="pet-card">
          <div class="pet-card-img-wrapper">
            <img src="<?= APP_URL ?>/uploads/pets/<?= htmlspecialchars($r['image']) ?>"
                 onerror="this.onerror=null;this.src='<?= APP_URL ?>/assets/images/default-pet.jpg'"
                 class="pet-card-img" alt="<?= htmlspecialchars($r['name']) ?>" loading="lazy">
            <div class="pet-card-overlay">
              <a href="pet-detail.php?id=<?= $r['id'] ?>" class="btn btn-primary-custom btn-sm">View Details</a>
            </div>
          </div>
          <div class="pet-card-body">
            <div class="pet-card-name"><?= htmlspecialchars($r['name']) ?></div>
            <div class="pet-card-breed"><?= htmlspecialchars($r['breed']) ?></div>
            <div class="pet-meta">
              <div class="pet-meta-item"><i class="bi bi-calendar3"></i><?= $r['age'] ?> yrs</div>
              <div class="pet-meta-item"><i class="bi bi-tag"></i><?= $r['category'] ?></div>
            </div>
            <a href="pet-detail.php?id=<?= $r['id'] ?>" class="btn btn-primary-custom btn-sm w-100">Adopt Me</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- Adoption Modal -->
<div class="modal-overlay" id="adoptModal">
  <div class="modal-box" style="max-width:560px">
    <div class="modal-header">
      <span class="modal-title">🐾 Adopt <?= htmlspecialchars($pet['name']) ?></span>
      <button class="modal-close" onclick="closeModal('adoptModal')"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="modal-body">
      <p class="text-muted mb-4">Tell us a little about yourself and why you'd be a great match for <?= htmlspecialchars($pet['name']) ?>.</p>
      <div class="mb-3">
        <label class="form-label">Living Situation</label>
        <select id="livingSituation" class="form-select">
          <option value="">Select...</option>
          <option>House with yard</option>
          <option>Apartment</option>
          <option>Condo</option>
          <option>Shared housing</option>
          <option>Other</option>
        </select>
      </div>
      <div class="row g-3 mb-3">
        <div class="col-6">
          <label class="form-label">Do you have other pets?</label>
          <select id="otherPets" class="form-select">
            <option value="0">No</option>
            <option value="1">Yes</option>
          </select>
        </div>
        <div class="col-6">
          <label class="form-label">Do you have children?</label>
          <select id="hasChildren" class="form-select">
            <option value="0">No</option>
            <option value="1">Yes</option>
          </select>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Message to Shelter (optional)</label>
        <textarea id="adoptMessage" class="form-control" rows="4"
                  placeholder="Why do you want to adopt <?= htmlspecialchars($pet['name']) ?>? Share your story…"></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline-custom" onclick="closeModal('adoptModal')">Cancel</button>
      <button class="btn btn-primary-custom" id="submitAdoptBtn" onclick="submitAdoption(<?= $pet['id'] ?>)">
        <i class="bi bi-send me-1"></i>Submit Request
      </button>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const APP_URL = '<?= APP_URL ?>';
let favState = <?= $isFav ? 'true' : 'false' ?>;

function handleFav(petId) {
  <?php if (!$isUser): ?>
  window.location.href = APP_URL + '/views/public/login.php';
  return;
  <?php endif; ?>
  ajax(APP_URL + '/controllers/AdoptionController.php', { action: 'toggle_favorite', pet_id: petId })
    .then(res => {
      if (res.success) {
        favState = !favState;
        document.getElementById('favBtn').classList.toggle('active', favState);
        document.getElementById('favBtn').querySelector('i').className = 'bi bi-heart' + (favState ? '-fill' : '');
        const btn2 = document.getElementById('favBtn2');
        if (btn2) {
          btn2.querySelector('i').className = 'bi bi-heart' + (favState ? '-fill' : '');
          btn2.querySelector('i').nextSibling.textContent = favState ? ' Unfavourite' : ' Save to Favourites';
        }
        toast(res.message, 'success');
      }
    });
}

function submitAdoption(petId) {
  const btn = document.getElementById('submitAdoptBtn');
  const data = {
    action: 'submit',
    pet_id: petId,
    living_situation: document.getElementById('livingSituation').value,
    has_other_pets:   document.getElementById('otherPets').value,
    has_children:     document.getElementById('hasChildren').value,
    message:          document.getElementById('adoptMessage').value,
  };
  setLoading(btn, true);
  ajax(APP_URL + '/controllers/AdoptionController.php', data)
    .then(res => {
      setLoading(btn, false);
      closeModal('adoptModal');
      if (res.success) {
        if (window.Swal) {
          Swal.fire({ title:'Request Submitted! 🎉', text: res.message, icon:'success',
            confirmButtonColor: '#f97316' });
        } else {
          toast(res.message, 'success');
        }
        setTimeout(() => location.reload(), 2000);
      } else {
        toast(res.message, 'error');
      }
    });
}
</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
