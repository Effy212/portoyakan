<?php
$profile = load_data('profile');
$navItems = [
    'home' => ['href' => 'index.php', 'label' => t('nav.home')],
    'about' => ['href' => 'about.php', 'label' => t('nav.about')],
    'projects' => ['href' => 'projects.php', 'label' => t('nav.projects')],
    'contact' => ['href' => 'contact.php', 'label' => t('nav.contact')],
];
?>
<header class="navbar" id="navbar">
  <div class="container">
    <a href="index.php" class="nav-logo" aria-label="<?= e(t('site.name')) ?>"><?= e($profile['initials']) ?><span class="dot">.</span></a>

    <button class="nav-toggle" id="navToggle" aria-label="<?= e(t('nav.menu')) ?>" aria-expanded="false" aria-controls="navMenu">
      <span></span><span></span><span></span>
    </button>

    <nav class="nav-menu" id="navMenu" aria-label="Primary">
      <?php foreach ($navItems as $key => $item): ?>
        <a href="<?= e($item['href']) ?>" class="<?= $key === $page ? 'active' : '' ?>"><?= e($item['label']) ?></a>
      <?php endforeach; ?>
      <a class="lang-toggle" href="<?= e(lang_switch_url(other_lang())) ?>" hreflang="<?= e(other_lang()) ?>"><?= e(t('lang.toggle')) ?></a>
    </nav>
  </div>
</header>
