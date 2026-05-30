<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
if (Auth::isAdmin()) { header('Location: ' . APP_URL . '/views/admin/dashboard.php'); exit; }
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — PawsHome</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

<button id="darkToggle" class="dark-toggle" style="position:fixed;top:16px;right:16px;z-index:999" title="Toggle dark mode"><i class="bi bi-moon-fill"></i></button>

<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-icon">🔐</div>
      <h1 class="auth-title">Admin Portal</h1>
      <p class="auth-subtitle">Sign in to manage PawsHome</p>
    </div>

    <div id="alertBox" style="display:none" class="alert mb-3"></div>

    <div class="mb-3">
      <label class="form-label" for="adminEmail">Email Address</label>
      <input type="email" id="adminEmail" class="form-control" placeholder="admin@example.com"
             autocomplete="username">
    </div>

    <div class="mb-4">
      <label class="form-label" for="adminPassword">Password</label>
      <div class="position-relative">
        <input type="password" id="adminPassword" class="form-control" placeholder="••••••••"
               autocomplete="current-password">
        <button type="button" onclick="togglePass()" class="btn btn-sm position-absolute"
                style="right:8px;top:50%;transform:translateY(-50%);padding:4px 8px;background:none;border:none;color:var(--text-muted)"
                aria-label="Toggle password visibility">
          <i class="bi bi-eye" id="passIcon"></i>
        </button>
      </div>
    </div>

    <button class="btn btn-primary-custom w-100 btn-lg mb-3" id="loginBtn" onclick="adminLogin()">
      <i class="bi bi-shield-lock-fill me-2"></i>Sign In
    </button>

    <div class="text-center">
      <a href="<?= APP_URL ?>/views/public/index.php" class="text-muted" style="font-size:.85rem">
        <i class="bi bi-arrow-left me-1"></i>Back to Website
      </a>
    </div>
  </div>
</div>

<script>
const APP_URL = '<?= APP_URL ?>';

function adminLogin() {
  const email    = document.getElementById('adminEmail').value.trim();
  const password = document.getElementById('adminPassword').value;
  const btn      = document.getElementById('loginBtn');

  if (!email || !password) { showAlert('Please enter your email and password.', 'danger'); return; }

  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Signing in...';
  btn.disabled  = true;

  const fd = new FormData();
  fd.append('action', 'admin_login');
  fd.append('email', email);
  fd.append('password', password);

  fetch(APP_URL + '/controllers/AuthController.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        showAlert('Login successful! Redirecting...', 'success');
        setTimeout(() => window.location.href = res.redirect, 800);
      } else {
        showAlert(res.message || 'Invalid credentials. Please try again.', 'danger');
        btn.innerHTML = '<i class="bi bi-shield-lock-fill me-2"></i>Sign In';
        btn.disabled  = false;
      }
    })
    .catch(() => {
      showAlert('Network error. Please try again.', 'danger');
      btn.innerHTML = '<i class="bi bi-shield-lock-fill me-2"></i>Sign In';
      btn.disabled  = false;
    });
}

function showAlert(msg, type) {
  const el = document.getElementById('alertBox');
  el.className = `alert alert-${type}`;
  el.textContent = msg;
  el.style.display = 'block';
}

function togglePass() {
  const input = document.getElementById('adminPassword');
  const icon  = document.getElementById('passIcon');
  if (input.type === 'password') { input.type = 'text'; icon.className = 'bi bi-eye-slash'; }
  else { input.type = 'password'; icon.className = 'bi bi-eye'; }
}

document.addEventListener('keydown', e => { if (e.key === 'Enter') adminLogin(); });


</script>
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
