<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
$user = Auth::isUser() ? Auth::user() : null;
?>
<?php include __DIR__ . '/../partials/theme.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= $_THEME ?>" >
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us — PawsHome</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/../partials/navbar.php'; ?>

<!-- Header -->
<div class="page-header text-center">
  <div class="container">
    <h1 class="section-title">Get in Touch 💬</h1>
    <p class="section-subtitle page-header-subtitle">Have questions about adopting? We'd love to hear from you.</p>
  </div>
</div>

<div class="py-5">
  <div class="container">
    <div class="row g-5">

      <!-- Contact Info -->
      <div class="col-lg-4">
        <h4 style="font-weight:800;margin-bottom:24px">Contact Information</h4>
        <?php
        $contacts = [
          ['icon'=>'geo-alt-fill',   'title'=>'Our Address', 'value'=> CONTACT_ADDRESS, 'color'=>'#fff4ed'],
          ['icon'=>'telephone-fill', 'title'=>'Phone',       'value'=> CONTACT_PHONE,   'color'=>'#eff6ff'],
          ['icon'=>'envelope-fill',  'title'=>'Email',       'value'=> CONTACT_EMAIL,   'color'=>'#f0fdf4'],
          ['icon'=>'clock-fill',     'title'=>'Hours',       'value'=>'Mon–Sat, 8:00 AM – 5:00 PM', 'color'=>'#faf5ff'],
        ];
        foreach ($contacts as $c):
        ?>
        <div class="contact-info-item" style="background:<?= $c['color'] ?>">
          <div class="contact-info-icon">
            <i class="bi bi-<?= $c['icon'] ?>"></i>
          </div>
          <div>
            <div class="contact-info-title"><?= $c['title'] ?></div>
            <div class="contact-info-value"><?= htmlspecialchars($c['value']) ?></div>
          </div>
        </div>
        <?php endforeach; ?>

        <!-- Social Links -->
        <div class="d-flex gap-3 mt-2">
          <?php if (!empty(SOCIAL_FACEBOOK)): ?>
          <a href="<?= htmlspecialchars(SOCIAL_FACEBOOK) ?>" target="_blank" rel="noopener"
             class="btn btn-outline-custom btn-icon"><i class="bi bi-facebook"></i></a>
          <?php endif; ?>
          <?php if (!empty(SOCIAL_INSTAGRAM)): ?>
          <a href="<?= htmlspecialchars(SOCIAL_INSTAGRAM) ?>" target="_blank" rel="noopener"
             class="btn btn-outline-custom btn-icon"><i class="bi bi-instagram"></i></a>
          <?php endif; ?>
          <?php if (!empty(SOCIAL_TWITTER)): ?>
          <a href="<?= htmlspecialchars(SOCIAL_TWITTER) ?>" target="_blank" rel="noopener"
             class="btn btn-outline-custom btn-icon"><i class="bi bi-twitter-x"></i></a>
          <?php endif; ?>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header"><i class="bi bi-chat-left-text me-2" style="color:var(--primary)"></i>Send Us a Message</div>
          <div class="card-body">
            <div id="formAlert" style="display:none" class="alert mb-3"></div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Your Name *</label>
                <input type="text" id="cName" class="form-control" placeholder="John Doe"
                       value="<?= $user ? htmlspecialchars($user['name']) : '' ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address *</label>
                <input type="email" id="cEmail" class="form-control" placeholder="you@email.com"
                       value="<?= $user ? htmlspecialchars($user['email']) : '' ?>">
              </div>
              <div class="col-12">
                <label class="form-label">Subject</label>
                <select id="cSubject" class="form-select">
                  <option value="">Select a subject</option>
                  <option>Adoption Inquiry</option>
                  <option>Pet Information</option>
                  <option>Volunteer Interest</option>
                  <option>Donation</option>
                  <option>Lost & Found Pet</option>
                  <option>General Question</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Message *</label>
                <textarea id="cMessage" class="form-control" rows="5"
                          placeholder="Tell us how we can help you…"></textarea>
              </div>
              <div class="col-12">
                <button class="btn btn-primary-custom btn-lg" id="sendBtn" onclick="sendMessage()">
                  <i class="bi bi-send me-2"></i>Send Message
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const APP_URL = '<?= APP_URL ?>';

function sendMessage() {
  const name    = document.getElementById('cName').value.trim();
  const email   = document.getElementById('cEmail').value.trim();
  const subject = document.getElementById('cSubject').value;
  const message = document.getElementById('cMessage').value.trim();
  const btn     = document.getElementById('sendBtn');
  const alertEl = document.getElementById('formAlert');

  if (!name || !email || !message) {
    alertEl.className = 'alert alert-danger';
    alertEl.textContent = 'Please fill in your name, email, and message.';
    alertEl.style.display = 'block';
    return;
  }

  setLoading(btn, true);
  const fd = new FormData();
  fd.append('action','contact'); fd.append('name',name);
  fd.append('email',email);      fd.append('subject',subject);
  fd.append('message',message);

  fetch(APP_URL + '/controllers/ContactController.php', { method:'POST', body:fd })
    .then(r => r.json())
    .then(res => {
      setLoading(btn, false);
      alertEl.className = `alert alert-${res.success ? 'success' : 'danger'}`;
      alertEl.textContent = res.message;
      alertEl.style.display = 'block';
      if (res.success) {
        document.getElementById('cSubject').value = '';
        document.getElementById('cMessage').value = '';
      }
    })
    .catch(() => {
      setLoading(btn, false);
      alertEl.className = 'alert alert-danger';
      alertEl.textContent = 'Network error. Please try again.';
      alertEl.style.display = 'block';
    });
}
</script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
