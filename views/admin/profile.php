<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
Auth::requireAdmin();
require_once __DIR__ . '/../../models/Admin.php';

$adminSession = Auth::admin();
$adminM  = new Admin();
$admin   = $adminM->getById($adminSession['id']);
$pageTitle = 'Admin Profile';
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Profile — PawsHome</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<div class="admin-wrapper">
  <?php include __DIR__ . '/../partials/sidebar.php'; ?>

  <div class="main-content" id="mainContent">
    <?php include __DIR__ . '/../partials/topnav.php'; ?>

    <div class="content-area">
      <div class="row g-4 justify-content-center">

        <!-- Avatar card -->
        <div class="col-lg-3">
          <div class="card text-center p-4">
            <div class="admin-avatar mx-auto mb-3"
                 style="width:80px;height:80px;font-size:2rem;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800">
              <?= strtoupper(substr($admin['name'], 0, 1)) ?>
            </div>
            <h5 style="font-weight:800"><?= htmlspecialchars($admin['name']) ?></h5>
            <div class="text-muted" style="font-size:.82rem"><?= htmlspecialchars($admin['email']) ?></div>
            <div class="mt-2">
              <span class="badge-custom badge-available">Administrator</span>
            </div>
            <div class="text-muted mt-3" style="font-size:.75rem">
              Member since <?php
                $ts = !empty($admin['created_at']) ? strtotime($admin['created_at']) : false;
                echo $ts ? date('F Y', $ts) : 'N/A';
              ?>
            </div>
          </div>
        </div>

        <!-- Edit form -->
        <div class="col-lg-7">
          <!-- Basic Info -->
          <div class="card mb-4">
            <div class="card-header">
              <i class="bi bi-person me-2" style="color:var(--primary)"></i>Account Information
            </div>
            <div class="card-body">
              <div id="infoAlert" style="display:none" class="alert mb-3"></div>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Full Name</label>
                  <input type="text" id="aName" class="form-control"
                         value="<?= htmlspecialchars($admin['name']) ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Email Address</label>
                  <input type="email" id="aEmail" class="form-control"
                         value="<?= htmlspecialchars($admin['email']) ?>">
                </div>
                <div class="col-12">
                  <button class="btn btn-primary-custom" id="saveInfoBtn" onclick="saveInfo()">
                    <i class="bi bi-save me-1"></i>Save Changes
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Change Password -->
          <div class="card mb-4">
            <div class="card-header">
              <i class="bi bi-shield-lock me-2" style="color:var(--primary)"></i>Change Password
            </div>
            <div class="card-body">
              <div id="pwAlert" style="display:none" class="alert mb-3"></div>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">New Password</label>
                  <input type="password" id="aPw" class="form-control" placeholder="Min 6 characters">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Confirm Password</label>
                  <input type="password" id="aPwConf" class="form-control" placeholder="Repeat password">
                </div>
                <div class="col-12">
                  <button class="btn btn-outline-custom" id="savePwBtn" onclick="savePw()">
                    <i class="bi bi-key me-1"></i>Update Password
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- System Info -->
          <div class="card">
            <div class="card-header">
              <i class="bi bi-info-circle me-2" style="color:var(--primary)"></i>System Information
            </div>
            <div class="card-body">
              <div class="row g-3" style="font-size:.88rem">
                <?php
                $sysInfo = [
                  ['label'=>'App Name',    'value'=> APP_NAME],
                  ['label'=>'App Version', 'value'=> APP_VERSION],
                  ['label'=>'PHP Version', 'value'=> PHP_VERSION],
                  ['label'=>'Server',      'value'=> $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'],
                  ['label'=>'Upload Limit','value'=> ini_get('upload_max_filesize')],
                  ['label'=>'Memory Limit','value'=> ini_get('memory_limit')],
                ];
                foreach ($sysInfo as $s):
                ?>
                <div class="col-sm-6">
                  <div class="p-3 rounded" style="background:var(--body-bg);border:1px solid var(--border)">
                    <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:4px">
                      <?= $s['label'] ?>
                    </div>
                    <div style="font-weight:700;color:var(--text)"><?= htmlspecialchars($s['value']) ?></div>
                  </div>
                </div>
                <?php endforeach; ?>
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
const adminId = <?= $admin['id'] ?>;

function saveInfo() {
  const btn = document.getElementById('saveInfoBtn');
  const al  = document.getElementById('infoAlert');
  const name  = document.getElementById('aName').value.trim();
  const email = document.getElementById('aEmail').value.trim();
  if (!name || !email) { showAl(al,'Please fill in all fields.','danger'); return; }
  setLoading(btn, true);
  const fd = new FormData();
  fd.append('action','update_admin'); fd.append('id',adminId);
  fd.append('name',name); fd.append('email',email);
  fetch(APP_URL + '/controllers/AdminController.php', { method:'POST', body:fd })
    .then(r=>r.json()).then(res => {
      setLoading(btn, false);
      showAl(al, res.message, res.success ? 'success' : 'danger');
    });
}

function savePw() {
  const btn = document.getElementById('savePwBtn');
  const al  = document.getElementById('pwAlert');
  const pw  = document.getElementById('aPw').value;
  const cf  = document.getElementById('aPwConf').value;
  if (!pw || pw.length < 6) { showAl(al,'Password must be at least 6 characters.','danger'); return; }
  if (pw !== cf) { showAl(al,'Passwords do not match.','danger'); return; }
  setLoading(btn, true);
  const fd = new FormData();
  fd.append('action','update_admin'); fd.append('id',adminId); fd.append('password',pw);
  fetch(APP_URL + '/controllers/AdminController.php', { method:'POST', body:fd })
    .then(r=>r.json()).then(res => {
      setLoading(btn, false);
      showAl(al, res.message, res.success ? 'success' : 'danger');
      if (res.success) { document.getElementById('aPw').value=''; document.getElementById('aPwConf').value=''; }
    });
}

function showAl(el, msg, type) {
  el.className = `alert alert-${type}`;
  el.textContent = msg;
  el.style.display = 'block';
}
</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
