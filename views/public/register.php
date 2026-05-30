<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
if (Auth::isUser()) { header('Location: ' . APP_URL . '/views/user/dashboard.php'); exit; }
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account — PawsHome</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/../partials/navbar.php'; ?>

<button id="darkToggle" class="dark-toggle" style="position:fixed;top:16px;right:16px;z-index:999" title="Toggle dark mode"><i class="bi bi-moon-fill"></i></button>

<div class="auth-wrapper">
  <div class="auth-card" style="max-width:500px">
    <div class="auth-logo">
      <div class="auth-logo-icon">🐾</div>
      <h1 class="auth-title">Join PawsHome</h1>
      <p class="auth-subtitle">Create a free account to adopt pets and save favourites</p>
    </div>

    <div id="alertBox" style="display:none" class="alert mb-3"></div>

    <div class="row g-3">
      <div class="col-12">
        <label class="form-label">Full Name *</label>
        <input type="text" id="regName" class="form-control" placeholder="John Doe">
      </div>
      <div class="col-12">
        <label class="form-label">Email Address *</label>
        <input type="email" id="regEmail" class="form-control" placeholder="you@example.com">
      </div>
      <div class="col-md-6">
        <label class="form-label">Password *</label>
        <input type="password" id="regPassword" class="form-control" placeholder="Min 6 characters">
      </div>
      <div class="col-md-6">
        <label class="form-label">Confirm Password *</label>
        <input type="password" id="regConfirm" class="form-control" placeholder="Repeat password">
      </div>
      <div class="col-12">
        <label class="form-label">Phone Number</label>
        <input type="tel" id="regPhone" class="form-control" placeholder="09XX XXX XXXX">
      </div>
    </div>

    <!-- Password Strength -->
    <div class="mt-2 mb-3" id="strengthWrapper" style="display:none">
      <div style="display:flex;gap:4px;margin-bottom:4px">
        <div id="s1" style="height:4px;flex:1;border-radius:2px;background:var(--border);transition:.3s"></div>
        <div id="s2" style="height:4px;flex:1;border-radius:2px;background:var(--border);transition:.3s"></div>
        <div id="s3" style="height:4px;flex:1;border-radius:2px;background:var(--border);transition:.3s"></div>
        <div id="s4" style="height:4px;flex:1;border-radius:2px;background:var(--border);transition:.3s"></div>
      </div>
      <span id="strengthLabel" style="font-size:.74rem;color:var(--text-muted)"></span>
    </div>

    <button class="btn btn-primary-custom w-100 btn-lg mt-2 mb-3" id="regBtn" onclick="userRegister()">
      <i class="bi bi-person-plus me-2"></i>Create Account
    </button>

    <p class="text-center" style="font-size:.88rem;color:var(--text-muted)">
      Already have an account? <a href="login.php" style="font-weight:700">Sign in</a>
    </p>
    <p class="text-center mt-1">
      <a href="<?= APP_URL ?>/views/public/index.php" style="font-size:.82rem;color:var(--text-muted)">
        <i class="bi bi-arrow-left me-1"></i>Back to Home
      </a>
    </p>
  </div>
</div>

<script>
const APP_URL = '<?= APP_URL ?>';

// Password strength
document.getElementById('regPassword').addEventListener('input', function() {
  const pw = this.value;
  document.getElementById('strengthWrapper').style.display = pw ? 'block' : 'none';
  let score = 0;
  if (pw.length >= 6) score++;
  if (/[A-Z]/.test(pw)) score++;
  if (/[0-9]/.test(pw)) score++;
  if (/[^a-zA-Z0-9]/.test(pw)) score++;
  const colors = ['#ef4444','#f59e0b','#0ea5e9','#22c55e'];
  const labels = ['Weak','Fair','Good','Strong'];
  [1,2,3,4].forEach(i => {
    document.getElementById('s'+i).style.background = i <= score ? colors[score-1] : 'var(--border)';
  });
  document.getElementById('strengthLabel').textContent = score ? labels[score-1] : '';
  document.getElementById('strengthLabel').style.color = score ? colors[score-1] : '';
});

function userRegister() {
  const btn  = document.getElementById('regBtn');
  const name = document.getElementById('regName').value.trim();
  const email= document.getElementById('regEmail').value.trim();
  const pw   = document.getElementById('regPassword').value;
  const conf = document.getElementById('regConfirm').value;
  const phone= document.getElementById('regPhone').value.trim();

  if (!name || !email || !pw) { showAlert('Please fill in all required fields.','danger'); return; }
  if (pw !== conf) { showAlert('Passwords do not match.','danger'); return; }
  if (pw.length < 6) { showAlert('Password must be at least 6 characters.','danger'); return; }

  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Creating account…';
  btn.disabled  = true;

  const fd = new FormData();
  fd.append('action','register'); fd.append('name',name);
  fd.append('email',email);       fd.append('password',pw);
  fd.append('confirm_password',conf); fd.append('phone',phone);

  fetch(APP_URL + '/controllers/AuthController.php', { method:'POST', body:fd })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        showAlert('Account created! Redirecting…','success');
        setTimeout(() => window.location.href = res.redirect, 800);
      } else {
        showAlert(res.message,'danger');
        btn.innerHTML = '<i class="bi bi-person-plus me-2"></i>Create Account';
        btn.disabled  = false;
      }
    });
}

function showAlert(msg,type) {
  const el = document.getElementById('alertBox');
  el.className = `alert alert-${type}`;
  el.textContent = msg;
  el.style.display = 'block';
}

document.addEventListener('keydown', e => { if (e.key==='Enter') userRegister(); });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<script>
(function() {
  function getCookie(n) { var m = document.cookie.match("(?:^|;\\s*)"+n+"=([^;]+)"); return m ? m[1] : null; }
  function setTheme(t) {
    document.documentElement.setAttribute("data-theme", t);
    document.cookie = "paws_theme="+t+";path=/;max-age=31536000;SameSite=Lax";
    localStorage.setItem("theme", t);
    var btn = document.getElementById("darkToggle");
    if (btn) btn.innerHTML = t==="dark" ? '<i class="bi bi-sun-fill"></i>' : '<i class="bi bi-moon-fill"></i>';
  }
  var t = getCookie("paws_theme") || localStorage.getItem("theme") || "light";
  setTheme(t);
  document.addEventListener("DOMContentLoaded", function() {
    var btn = document.getElementById("darkToggle");
    if (btn) btn.addEventListener("click", function() {
      setTheme(document.documentElement.getAttribute("data-theme")==="dark" ? "light" : "dark");
    });
  });
})();

</script>
</body>
</html>
