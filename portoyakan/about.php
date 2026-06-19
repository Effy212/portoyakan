<?php
require_once __DIR__ . '/config.php';
$page = 'about';
$profile = load_data('profile');
$experiences = load_data('experiences');
$pageTitle = t('about.title') . ' — ' . t('site.name');
$pageDescription = loc($profile['summary']);
require __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= e(t('about.title')) ?></span>
      <h1><?= e($profile['name']) ?></h1>
      <span class="accent-line"></span>
    </div>

    <div class="about-grid">
      <!-- Left: bio + education + soft skills -->
      <div class="about-block reveal">
        <h2><?= e(t('about.bio_title')) ?></h2>
        <p class="text-muted" style="margin-bottom:32px"><?= e(loc($profile['summary'])) ?></p>

        <h3><?= e(t('about.education_title')) ?></h3>
        <div class="edu-item" style="margin-bottom:32px">
          <div class="school"><?= e($profile['education']['school']) ?></div>
          <div class="degree"><?= e(loc($profile['education']['degree'])) ?></div>
          <div class="meta"><?= e(t('about.education_period')) ?> • <?= e(t('about.education_gpa', ['gpa' => $profile['gpa']])) ?></div>
        </div>

        <h3><?= e(t('about.soft_title')) ?></h3>
        <div class="chip-list">
          <?php foreach ($profile['soft_skills'] as $s): ?>
            <span class="chip"><?= e(loc($s)) ?></span>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Right: organization experience timeline -->
      <div class="about-block reveal" style="--delay:0.1s">
        <h3><?= e(t('about.experience_title')) ?></h3>
        <span class="accent-line" style="margin-bottom:24px"></span>
        <div class="timeline">
          <?php foreach ($experiences as $exp): ?>
            <div class="exp-item">
              <div class="role"><?= e(loc($exp['role'])) ?></div>
              <div class="org"><?= e($exp['org']) ?></div>
              <div class="period"><?= e($exp['period']) ?></div>
              <ul>
                <?php foreach (loc_arr($exp['bullets']) as $b): ?>
                  <li><?= e($b) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
