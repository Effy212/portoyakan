<?php
$profile = load_data('profile');
$year = date('Y');
?>
</main>

<footer class="footer">
  <div class="container">
    <p>&copy; <?= e($year) ?> <?= e(t('site.name')) ?>.</p>
    <nav class="footer-links" aria-label="Footer">
      <a href="index.php"><?= e(t('nav.home')) ?></a>
      <a href="about.php"><?= e(t('nav.about')) ?></a>
      <a href="projects.php"><?= e(t('nav.projects')) ?></a>
      <a href="contact.php"><?= e(t('nav.contact')) ?></a>
    </nav>
    <div class="footer-social">
      <a href="mailto:<?= e($profile['email']) ?>" aria-label="Email">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
      </a>
      <a href="https://wa.me/<?= e($profile['phone_raw']) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-9 8.5 8.5 8.5 0 0 1-3.9-.9L3 21l1.9-5.1A8.38 8.38 0 0 1 3.5 11a8.5 8.5 0 0 1 8.5-9 8.38 8.38 0 0 1 9 9z"/></svg>
      </a>
      <a href="https://github.com" target="_blank" rel="noopener" aria-label="GitHub">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .5A11.5 11.5 0 0 0 .5 12 11.5 11.5 0 0 0 8.36 22.9c.6.11.82-.26.82-.58v-2c-3.34.73-4.04-1.6-4.04-1.6-.55-1.4-1.34-1.77-1.34-1.77-1.1-.75.08-.74.08-.74 1.2.09 1.84 1.24 1.84 1.24 1.07 1.84 2.8 1.3 3.49 1 .1-.78.42-1.3.76-1.6-2.67-.3-5.47-1.34-5.47-5.96 0-1.32.47-2.4 1.24-3.24-.13-.3-.54-1.52.12-3.18 0 0 1.01-.32 3.3 1.23a11.5 11.5 0 0 1 6 0c2.29-1.55 3.3-1.23 3.3-1.23.66 1.66.25 2.88.12 3.18.77.84 1.24 1.92 1.24 3.24 0 4.63-2.8 5.65-5.48 5.95.43.37.81 1.1.81 2.22v3.29c0 .32.22.7.83.58A11.5 11.5 0 0 0 23.5 12 11.5 11.5 0 0 0 12 .5z"/></svg>
      </a>
    </div>
  </div>
</footer>

<script src="assets/js/i18n.js" defer></script>
<script src="assets/js/main.js" defer></script>
