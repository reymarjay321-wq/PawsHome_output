<?php // Partial: Site Footer
require_once __DIR__ . '/../../config/config.php';
?>
<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="footer-brand mb-3">
          <span class="footer-logo-icon">🐾</span>
          <span>Paws<span class="footer-brand-highlight">Home</span></span>
        </div>
        <p class="footer-desc">
          Connecting loving families with pets who need a forever home.
          Every pet deserves love, and every home deserves a pet.
        </p>
        <div class="footer-socials">
          <?php if (!empty(SOCIAL_FACEBOOK)): ?>
          <a href="<?= htmlspecialchars(SOCIAL_FACEBOOK) ?>" class="footer-social-link" aria-label="Facebook" target="_blank" rel="noopener">
            <i class="bi bi-facebook"></i>
          </a>
          <?php endif; ?>
          <?php if (!empty(SOCIAL_INSTAGRAM)): ?>
          <a href="<?= htmlspecialchars(SOCIAL_INSTAGRAM) ?>" class="footer-social-link" aria-label="Instagram" target="_blank" rel="noopener">
            <i class="bi bi-instagram"></i>
          </a>
          <?php endif; ?>
          <?php if (!empty(SOCIAL_TWITTER)): ?>
          <a href="<?= htmlspecialchars(SOCIAL_TWITTER) ?>" class="footer-social-link" aria-label="Twitter/X" target="_blank" rel="noopener">
            <i class="bi bi-twitter-x"></i>
          </a>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-2 col-6">
        <h6 class="footer-heading">Quick Links</h6>
        <a href="<?= APP_URL ?>/views/public/index.php" class="footer-link">Home</a>
        <a href="<?= APP_URL ?>/views/public/pets.php" class="footer-link">Find a Pet</a>
        <a href="<?= APP_URL ?>/views/public/about.php" class="footer-link">About Us</a>
        <a href="<?= APP_URL ?>/views/public/contact.php" class="footer-link">Contact</a>
      </div>

      <div class="col-lg-2 col-6">
        <h6 class="footer-heading">Pet Types</h6>
        <a href="<?= APP_URL ?>/views/public/pets.php?category=Dog" class="footer-link">Dogs</a>
        <a href="<?= APP_URL ?>/views/public/pets.php?category=Cat" class="footer-link">Cats</a>
        <a href="<?= APP_URL ?>/views/public/pets.php?category=Bird" class="footer-link">Birds</a>
        <a href="<?= APP_URL ?>/views/public/pets.php?category=Rabbit" class="footer-link">Rabbits</a>
      </div>

      <div class="col-lg-4">
        <h6 class="footer-heading">Contact Info</h6>
        <div class="footer-contact-item">
          <i class="bi bi-geo-alt-fill footer-contact-icon"></i>
          <?= htmlspecialchars(CONTACT_ADDRESS) ?>
        </div>
        <div class="footer-contact-item">
          <i class="bi bi-telephone-fill footer-contact-icon"></i>
          <?= htmlspecialchars(CONTACT_PHONE) ?>
        </div>
        <div class="footer-contact-item">
          <i class="bi bi-envelope-fill footer-contact-icon"></i>
          <?= htmlspecialchars(CONTACT_EMAIL) ?>
        </div>
      </div>
    </div>

    <hr class="footer-divider">

    <div class="footer-bottom">
      <span>© <?= date('Y') ?> <?= htmlspecialchars(APP_NAME) ?>. Made with ❤️ for animals.</span>
      <a href="<?= APP_URL ?>/views/admin/login.php" class="footer-link footer-link-inline">Admin Panel</a>
    </div>
  </div>
</footer>
