<?php
require_once __DIR__ . '/config.php';
$page = '404';
http_response_code(404);
$pageTitle = '404 — ' . t('site.name');
$pageDescription = t('error.404_text');
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <div class="error-wrap reveal">
      <div class="code"><?= e(t('error.404_title')) ?></div>
      <p><?= e(t('error.404_text')) ?></p>
      <a href="index.php" class="btn btn-primary"><?= e(t('error.404_back')) ?></a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
