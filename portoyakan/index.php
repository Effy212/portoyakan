<?php
require_once __DIR__ . '/config.php';
$page = 'home';
$profile = load_data('profile');
$projects = load_data('projects');
$pageTitle = t('site.name') . ' — ' . t('site.role');
$pageDescription = loc($profile['tagline']);
require __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="section hero">
  <div class="container hero-grid">
    <div class="hero-text reveal">
      <span class="eyebrow"><?= e(t('home.hero_eyebrow')) ?></span>
      <h1 class="hero-name"><?= e($profile['name']) ?><span class="accent-line"></span></h1>
      <p class="hero-tagline text-muted"><?= e(loc($profile['tagline'])) ?></p>
      <div class="hero-cta">
        <a href="projects.php" class="btn btn-primary"><?= e(t('home.hero_cta_work')) ?></a>
        <a href="contact.php" class="btn btn-secondary"><?= e(t('home.hero_cta_contact')) ?></a>
      </div>
    </div>
    <div class="hero-avatar reveal" style="--delay:0.1s">
      <img src="<?= e($profile['avatar']) ?>" alt="<?= e(t('site.name')) ?>" width="320" height="320">
    </div>
  </div>
</section>

<!-- About short -->
<section class="section section-alt">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">01 / <?= e(t('home.about_short_title')) ?></span>
      <h2><?= e(t('home.about_short_title')) ?></h2>
    </div>
    <p class="about-short reveal text-muted"><?= e(loc($profile['summary'])) ?></p>
    <p class="reveal" style="margin-top:20px"><a href="about.php" class="btn btn-secondary"><?= e(t('home.about_short_more')) ?> →</a></p>
  </div>
</section>

<!-- Skills -->
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">02 / <?= e(t('home.skills_title')) ?></span>
      <h2><?= e(t('home.skills_title')) ?></h2>
      <p class="text-muted"><?= e(t('home.skills_subtitle')) ?></p>
    </div>
    <div class="chip-list reveal">
      <?php foreach ($profile['skills'] as $skill): ?>
        <span class="chip"><?= e($skill) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Featured projects -->
<section class="section section-alt">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">03 / <?= e(t('home.featured_title')) ?></span>
      <h2><?= e(t('home.featured_title')) ?></h2>
    </div>
    <div class="grid grid-2">
      <?php foreach (array_slice($projects, 0, 2) as $i => $p): ?>
        <article class="card reveal" style="--delay:<?= $i * 0.08 ?>s">
          <img src="<?= e($p['icon']) ?>" alt="" class="card-icon" aria-hidden="true">
          <h3><?= e($p['title']) ?></h3>
          <p class="meta"><?= e(loc($p['subtitle'])) ?> • <?= e($p['date']) ?></p>
          <p class="text-muted"><?= e(loc($p['description'])) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="reveal" style="margin-top:28px"><a href="projects.php" class="btn btn-secondary"><?= e(t('home.featured_more')) ?> →</a></p>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="container">
    <div class="cta-box reveal">
      <h2><?= e(t('home.cta_title')) ?></h2>
      <p class="text-muted" style="margin-top:8px"><?= e(t('home.cta_text')) ?></p>
      <p style="margin-top:24px"><a href="contact.php" class="btn btn-primary"><?= e(t('home.cta_button')) ?></a></p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
