<?php
require_once __DIR__ . '/config.php';
$page = 'projects';
$projects = load_data('projects');
$profile = load_data('profile');
$pageTitle = t('projects.title') . ' — ' . t('site.name');
$pageDescription = t('projects.subtitle');
require __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= e(t('projects.title')) ?></span>
      <h1><?= e(t('projects.title')) ?></h1>
      <span class="accent-line"></span>
      <p class="text-muted" style="margin-top:8px"><?= e(t('projects.subtitle')) ?></p>
    </div>

    <?php if (empty($projects)): ?>
      <p class="text-muted reveal"><?= e(t('projects.empty')) ?></p>
    <?php else: ?>
      <div class="grid grid-2">
        <?php foreach ($projects as $i => $p): ?>
          <article class="card project-card reveal" style="--delay:<?= $i * 0.08 ?>s">
            <div class="card-top">
              <img src="<?= e($p['icon']) ?>" alt="" aria-hidden="true">
              <div>
                <h3><?= e($p['title']) ?></h3>
                <p class="meta"><?= e(loc($p['subtitle'])) ?> • <?= e($p['date']) ?></p>
              </div>
            </div>
            <p class="text-muted" style="margin-top:14px"><?= e(loc($p['description'])) ?></p>
            <ul>
              <?php foreach (loc_arr($p['bullets']) as $b): ?>
                <li><?= e($b) ?></li>
              <?php endforeach; ?>
            </ul>
            <div class="chip-list">
              <?php foreach ($p['tech'] as $tech): ?>
                <span class="chip"><?= e($tech) ?></span>
              <?php endforeach; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
