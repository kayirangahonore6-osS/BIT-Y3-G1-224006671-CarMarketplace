<?php $u = current_user(); $flashes = take_flash(); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(($title ?? 'Car Marketplace') . ' · KigaliCars') ?></title>
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
  <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</head>
<body data-base="<?= e(BASE) ?>">
<a class="skip" href="#main">Skip to content</a>
<header class="top">
  <div class="wrap bar">
    <a class="brand" href="<?= e(url()) ?>">
      <span class="brand-vehicle" aria-hidden="true">
        <img src="<?= e(asset('images/bmw-4-series.jpg')) ?>" alt="BMW 4 Series">
      </span>
      KigaliCars
    </a>
    <button class="burger" id="burger" aria-expanded="false" aria-controls="nav">Menu</button>
    <nav id="nav" aria-label="Main">
      <a class="nav-home" href="<?= e(url()) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m3 10 9-7 9 7"/><path d="M5 9v12h14V9M9 21v-7h6v7"/></svg>
        <span>Home</span>
      </a>
      <a href="<?= e(url('cars', 'index')) ?>#search-form">Browse Cars</a>
      <?php if ($u): ?>
        <?php if (is_role('seller', 'admin')): ?>
          <a href="<?= e(url('cars', 'mine')) ?>">My listings</a>
          <a href="<?= e(url('enquiries', 'inbox')) ?>">Enquiries</a>
        <?php endif; ?>
        <a href="<?= e(url('reports', 'mine')) ?>">My reports</a>
        <?php if (is_role('admin')): ?><a href="<?= e(url('admin')) ?>">Admin</a><?php endif; ?>
        <a class="nav-account" href="<?= e(url('auth', 'profile')) ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/></svg>
          <span class="nav-account-name"><?= e($u['username']) ?></span>
          <span class="nav-account-role"><?= e($u['role']) ?></span>
        </a>
        <?= post_form('auth', 'logout', [], 'Log out', 'btn btn-ghost') ?>
      <?php else: ?>
        <a href="<?= e(url('auth', 'login')) ?>">Log in</a>
        <a class="btn btn-accent" href="<?= e(url('auth', 'register')) ?>">Create account</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main id="main" class="wrap">
  <?php foreach ($flashes as [$type, $msg]): ?>
    <div class="flash flash-<?= e($type) ?>" role="status"><?= e($msg) ?></div>
  <?php endforeach; ?>
  <?= $content ?>
</main>
<footer class="foot">
  <div class="wrap foot-content">
    <div class="foot-brand">KigaliCars · Online Car Marketplace</div>
    <div class="foot-contact" aria-label="Contact information">
      <a href="https://wa.me/250790859935" target="_blank" rel="noopener noreferrer">WhatsApp: <strong>0790859935</strong></a>
      <span aria-hidden="true">·</span>
      <a href="mailto:irakozekayiranga3@gmail.com">Email: <strong>irakozekayiranga3@gmail.com</strong></a>
    </div>
  </div>
</footer>
</body>
</html>
