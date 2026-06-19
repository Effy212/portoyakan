<?php
require_once __DIR__ . '/config.php';
$page = 'contact';
$profile = load_data('profile');
$pageTitle = t('contact.title') . ' — ' . t('site.name');
$pageDescription = t('contact.subtitle');
require __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= e(t('contact.title')) ?></span>
      <h1><?= e(t('contact.title')) ?></h1>
      <span class="accent-line"></span>
      <p class="text-muted" style="margin-top:8px"><?= e(t('contact.subtitle')) ?></p>
    </div>

    <div class="contact-grid">
      <!-- Contact info -->
      <aside class="contact-info reveal">
        <h2 class="mono" style="font-size:1rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.1em"><?= e(t('contact.info_title')) ?></h2>

        <div class="contact-item">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
          <div>
            <div class="label">Email</div>
            <div class="value"><a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a></div>
          </div>
        </div>

        <div class="contact-item">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <div>
            <div class="label">Phone</div>
            <div class="value"><a href="https://wa.me/<?= e($profile['phone_raw']) ?>" target="_blank" rel="noopener"><?= e($profile['phone']) ?></a></div>
          </div>
        </div>

        <div class="contact-item">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          <div>
            <div class="label">Location</div>
            <div class="value"><?= e($profile['location']) ?></div>
          </div>
        </div>
      </aside>

      <!-- Form -->
      <div class="reveal" style="--delay:0.1s">
        <form class="form" id="contactForm" novalidate>
          <div class="field">
            <label for="name"><?= e(t('contact.form_name')) ?> <span class="req">*</span></label>
            <input class="input" type="text" id="name" name="name" required maxlength="100" autocomplete="name">
            <span class="error" id="err-name" aria-live="polite"></span>
          </div>
          <div class="field">
            <label for="email"><?= e(t('contact.form_email')) ?> <span class="req">*</span></label>
            <input class="input" type="email" id="email" name="email" required maxlength="120" autocomplete="email">
            <span class="error" id="err-email" aria-live="polite"></span>
          </div>
          <div class="field">
            <label for="subject"><?= e(t('contact.form_subject')) ?> <span class="req">*</span></label>
            <input class="input" type="text" id="subject" name="subject" required maxlength="150">
            <span class="error" id="err-subject" aria-live="polite"></span>
          </div>
          <div class="field">
            <label for="message"><?= e(t('contact.form_message')) ?> <span class="req">*</span></label>
            <textarea class="textarea" id="message" name="message" required maxlength="2000"></textarea>
            <span class="error" id="err-message" aria-live="polite"></span>
          </div>
          <button class="btn btn-primary" type="submit" id="submitBtn"
                  data-label="<?= e(t('contact.form_submit')) ?>"
                  data-sending="<?= e(t('contact.form_sending')) ?>"><?= e(t('contact.form_submit')) ?></button>
          <p class="form-status" id="formStatus" role="status" aria-live="polite"
             data-success="<?= e(t('contact.success')) ?>"
             data-error="<?= e(t('contact.error')) ?>"></p>
        </form>
      </div>
    </div>
  </div>
</section>

<script src="assets/js/contact.js" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
