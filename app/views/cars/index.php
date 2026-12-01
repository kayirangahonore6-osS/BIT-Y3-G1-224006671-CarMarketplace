<section class="hero" aria-labelledby="browse-title">
  <div class="hero-copy">
    <h1 id="browse-title">Your next journey starts here.</h1>
    <p>Discover your next car from sellers across Rwanda, all in one place.</p>
  </div>
</section>
<p class="browse-tip">Compare vehicle listings by make, model, price, mileage and year, then use the contact options for more details.</p>

<form id="search-form" class="filters" method="get" action="<?= e(url()) ?>" role="search">
  <input type="hidden" name="page" value="cars">
  <label>Search<input type="search" name="q" value="<?= old($f, 'q') ?>" placeholder="Brand or model"></label>
  <label>Make
    <select name="make">
      <option value="">All makes</option>
      <?php foreach ($makes as $m): ?><option <?= $f['make'] === $m ? 'selected' : '' ?>><?= e($m) ?></option><?php endforeach; ?>
    </select>
  </label>
  <label>Min price (RWF)<input type="number" name="min_price" min="0" step="100000" value="<?= old($f, 'min_price') ?>"></label>
  <label>Max price (RWF)<input type="number" name="max_price" min="0" step="100000" value="<?= old($f, 'max_price') ?>"></label>
  <label>Manufacturing year<input type="number" name="year_from" min="1980" max="<?= (int)date('Y') + 1 ?>" value="<?= old($f, 'year_from') ?>"></label>
  <button class="btn" type="submit">Search</button>
</form>

<p id="result-count" class="muted" aria-live="polite"><?= (int)$total ?> car<?= $total === 1 ? '' : 's' ?> found</p>

<div id="results" class="grid">
  <?php foreach ($cars as $c): ?>
    <article class="car">
      <a href="<?= e(url('cars', 'show', ['id' => $c['car_id']])) ?>"><?= car_image($c) ?></a>
      <div class="car-body">
        <h2><a href="<?= e(url('cars', 'show', ['id' => $c['car_id']])) ?>"><?= e($c['year'] . ' ' . $c['make'] . ' ' . $c['model']) ?></a></h2>
        <p class="price-plate"><?= e(money($c['price'])) ?></p>
        <p class="muted"><?= e(number_format((int)$c['mileage'])) ?> km · by <?= e($c['seller']) ?></p>
        <a class="btn btn-sm btn-show" href="<?= e(url('cars', 'show', ['id' => $c['car_id']])) ?>">
          <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
          Show
        </a>
      </div>
    </article>
  <?php endforeach; ?>
</div>
<?php if (!$cars): ?><p class="empty" id="empty">No cars match those filters. Clear a filter or widen the price range.</p><?php endif; ?>

<nav id="pager" class="pager" aria-label="Pages">
  <?php for ($i = 1; $i <= $pages; $i++): ?>
    <a class="<?= $i === $page ? 'current' : '' ?>" href="<?= e(url('cars', 'index', array_filter($f, fn($v) => $v !== '') + ['p' => $i])) ?>" <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
  <?php endfor; ?>
</nav>
