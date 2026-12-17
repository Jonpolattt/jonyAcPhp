<!DOCTYPE html>
<html lang="uz">
<head>
  <base href="/">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> — Jony ac.</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <?php if ($public): ?><link rel="stylesheet" href="assets/css/public.css"><?php endif; ?>
  <?php if ($page === 'index'): ?><link rel="stylesheet" href="assets/css/landing.css"><?php endif; ?>
</head>
<body <?= $public ? 'data-public' : 'data-nav="'.e($nav).'"' ?> data-page="<?= e($page) ?>">
