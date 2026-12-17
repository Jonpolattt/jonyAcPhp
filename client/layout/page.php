<?php
require __DIR__ . '/../../server/app/page.php';
require __DIR__ . '/header.php';
?>
  <?php if ($page === 'index'): ?>
    <?php require __DIR__ . '/landing.php'; ?>
  <?php elseif ($public): ?>
    <div class="app light is-fullscreen" id="app">
      <main class="public-surface auth-surface" id="page"></main>
    </div>
  <?php elseif ($page === 'dars'): ?>
    <div class="app light is-fullscreen" id="app">
      <div class="lesson-page" id="page"></div>
    </div>
  <?php else: ?>
    <div class="app light" id="app">
      <?php require __DIR__ . '/sidebar.php'; ?>
      <div class="workspace"><main id="page"></main></div>
    </div>
  <?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
