<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
Auth::requireUser();
require_once __DIR__ . '/../../models/User.php';
$sessionUser = Auth::user();
$userM = new User();
$user  = $userM->getById($sessionUser['id']);
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>My Profile — PawsHome</title>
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
      <div style="color:var(--text-muted);font-size:.75rem"><?= htmlspecialchars($user['email']) ?></div>
    </div>
    <nav style="padding:12px 0">
      <a href="dashboard.php" class="u-nav-link"><i class="bi bi-grid-1x2"></i>Dashboard</a>
      <a href="<?= APP_URL ?>/views/public/pets.php" class="u-nav-link"><i class="bi bi-search-heart"></i>Browse Pets</a>
      <a href="favorites.php" class="u-nav-link"><i class="bi bi-heart"></i>My Favourites</a>
      <a href="requests.php" class="u-nav-link"><i class="bi bi-file-earmark-text"></i>My Requests</a>
      <a href="profile.php" class="u-nav-link active"><i class="bi bi-person-fill"></i>Profile</a>
      <div style="border-top:1px solid var(--border);margin:8px 0"></div>
      <a href="logout.php" class="u-nav-link" style="color:var(--danger)"><i class="bi bi-box-arrow-right"></i>Logout</a>
    </nav>
  </aside>

  <div class="user-main">
    <div style="background:var(--card-bg);border-bottom:1px solid var(--border);padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:99">
      <h2 style="font-size:1.1rem;font-weight:800;margin:0">👤 My Profile</h2>
      <button class="dark-toggle" id="darkToggle"><i class="bi bi-moon-fill"></i></button>
    </div>

    <div style="padding:28px">
      <div class="row g-4">

        <!-- Profile Card -->
        <div class="col-lg-4">
          <div class="card text-center p-4">
            <div class="profile-avatar mx-auto mb-3" style="width:80px;height:80px;font-size:2rem">
              <?= strtoupper(substr($user['name'],0,1)) ?>
            </div>
            <h5 style="font-weight:800"><?= htmlspecialchars($user['name']) ?></h5>
            <div class="text-muted" style="font-size:.85rem"><?= htmlspecialchars($user['email']) ?></div>
            <div class="text-muted" style="font-size:.8rem;margin-top:8px">
              Member since <?php
                $ts = !empty($user['created_at']) ? strtotime($user['created_at']) : false;
                echo $ts ? date('F Y', $ts) : 'N/A';
              ?>
            </div>
          </div>
        </div>

        <!-- Edit Form -->
        <div class="col-lg-8">
          <!-- Basic Info -->
          <div class="card mb-4">
            <div class="card-header"><i class="bi bi-person me-2" style="color:var(--primary)"></i>Basic Information</div>
            <div class="card-body">
              <div id="profileAlert" style="display:none" class="alert mb-3"></div>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Full Name</label>
                  <input type="text" id="profName" class="form-control" value="<?= htmlspecialchars($user['name']) ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Phone Number</label>
                  <input type="tel" id="profPhone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                </div>
                <div class="col-12">
                  <label class="form-label">Address</label>
                  <textarea id="profAddress" class="form-control" rows="3"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                  <button class="btn btn-primary-custom" id="saveProfileBtn" onclick="saveProfile()">
                    <i class="bi bi-save me-1"></i>Save Changes
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Change Password -->
          <div class="card">
            <div class="card-header"><i class="bi bi-lock me-2" style="color:var(--primary)"></i>Change Password</div>
            <div class="card-body">
              <div id="pwAlert" style="display:none" class="alert mb-3"></div>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">New Password</label>
                  <input type="password" id="newPw" class="form-control" placeholder="Min 6 characters">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Confirm New Password</label>
                  <input type="password" id="confirmPw" class="form-control" placeholder="Repeat password">
                </div>
                <div class="col-12">
                  <button class="btn btn-outline-custom" id="savePwBtn" onclick="savePassword()">
                    <i class="bi bi-key me-1"></i>Update Password
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const APP_URL = '<?= APP_URL ?>';
const userId  = <?= $user['id'] ?>;

function saveProfile() {
  const btn = document.getElementById('saveProfileBtn');
  const al  = document.getElementById('profileAlert');
  setLoading(btn, true);
  const fd = new FormData();
  fd.append('action','update');
  fd.append('id', userId);
  fd.append('name',    document.getElementById('profName').value);
  fd.append('phone',   document.getElementById('profPhone').value);
  fd.append('address', document.getElementById('profAddress').value);
  fetch(APP_URL + '/controllers/UserController.php', { method:'POST', body:fd })
    .then(r => r.json()).then(res => {
      setLoading(btn, false);
      al.className = `alert alert-${res.success ? 'success' : 'danger'}`;
      al.textContent = res.message;
      al.style.display = 'block';
    });
}

function savePassword() {
  const btn = document.getElementById('savePwBtn');
  const al  = document.getElementById('pwAlert');
  const pw  = document.getElementById('newPw').value;
  const cf  = document.getElementById('confirmPw').value;
  if (!pw || pw.length < 6) { showPwAlert('Password must be at least 6 characters.','danger'); return; }
  if (pw !== cf) { showPwAlert('Passwords do not match.','danger'); return; }
  setLoading(btn, true);
  const fd = new FormData();
  fd.append('action','update');
  fd.append('id', userId);
  fd.append('password', pw);
  fetch(APP_URL + '/controllers/UserController.php', { method:'POST', body:fd })
    .then(r => r.json()).then(res => {
      setLoading(btn, false);
      showPwAlert(res.message, res.success ? 'success' : 'danger');
      if (res.success) { document.getElementById('newPw').value=''; document.getElementById('confirmPw').value=''; }
    });
}

function showPwAlert(msg, type) {
  const al = document.getElementById('pwAlert');
  al.className = `alert alert-${type}`;
  al.textContent = msg;
  al.style.display = 'block';
}
</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
