<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
if (Auth::isUser()) { header('Location: ' . APP_URL . '/views/user/dashboard.php'); exit; }
$redirect = sanitize($_GET['redirect'] ?? '');
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In — PawsHome</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/../partials/navbar.php'; ?>

<button id="darkToggle" class="dark-toggle" style="position:fixed;top:16px;right:16px;z-index:999" title="Toggle dark mode"><i class="bi bi-moon-fill"></i></button>

<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-icon">🐾</div>
      <h1 class="auth-title">Welcome Back!</h1>
      <p class="auth-subtitle">Sign in to manage your adoptions and favourites</p>
    </div>

    <div id="alertBox" style="display:none" class="alert mb-3"></div>

    <div class="mb-3">
      <label class="form-label">Email Address</label>
      <input type="email" id="userEmail" class="form-control" placeholder="you@example.com">
    </div>
    <div class="mb-4">
      <label class="form-label">Password</label>
      <div class="position-relative">
        <input type="password" id="userPassword" class="form-control" placeholder="••••••••">
        <button type="button" onclick="togglePass()" class="btn position-absolute"
                style="right:8px;top:50%;transform:translateY(-50%);padding:4px 8px;background:none;border:none;color:var(--text-muted)">
          <i class="bi bi-eye" id="passIcon"></i>
        </button>
      </div>
    </div>

    <button class="btn btn-primary-custom w-100 btn-lg mb-3" id="loginBtn" onclick="userLogin()">
      <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
    </button>

    <p class="text-center" style="font-size:.88rem;color:var(--text-muted)">
      Don't have an account?
      <a href="register.php" style="font-weight:700">Create one free</a>
    </p>
    <p class="text-center mt-2">
      <a href="<?= APP_URL ?>/views/public/index.php" style="font-size:.82rem;color:var(--text-muted)">
        <i class="bi bi-arrow-left me-1"></i>Back to Home
      </a>
    </p>


  </div>
</div>

<script>
const APP_URL = '<?= APP_URL ?>';
const redirectUrl = '<?= htmlspecialchars($redirect) ?>';

function userLogin() {
  const email    = document.getElementById('userEmail').value.trim();
  const password = document.getElementById('userPassword').value;
  const btn      = document.getElementById('loginBtn');
  if (!email || !password) { showAlert('Please enter your email and password.','danger'); return; }
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Signing in…';
  btn.disabled  = true;
  const fd = new FormData();
  fd.append('action','user_login'); fd.append('email',email);
  fd.append('password',password);  fd.append('redirect', redirectUrl);
  fetch(APP_URL + '/controllers/AuthController.php', { method:'POST', body:fd })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        showAlert('Login successful! Redirecting…','success');
        setTimeout(() => window.location.href = res.redirect, 700);
      } else {
        showAlert(res.message,'danger');
        btn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Sign In';
        btn.disabled  = false;
      }
    });
}

function showAlert(msg, type) {
  const el = document.getElementById('alertBox');
  el.className = `alert alert-${type}`;
  el.textContent = msg;
  el.style.display = 'block';
}

function togglePass() {
  const i = document.getElementById('userPassword');
  const ic = document.getElementById('passIcon');
  i.type = i.type === 'password' ? 'text' : 'password';
  ic.className = i.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}

document.addEventListener('keydown', e => { if (e.key === 'Enter') userLogin(); });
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
