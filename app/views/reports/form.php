<section class="card narrow">
  <h1><?= $mode === 'edit' ? 'Edit report' : 'Report a listing' ?></h1>
  <p class="muted"><?= e($car['year'] . ' ' . $car['make'] . ' ' . $car['model']) ?> · <?= e(money($car['price'])) ?></p>
  <form method="post" novalidate data-validate
        action="<?= e($mode === 'edit' ? url('reports', 'update', ['id' => $report['report_id']]) : url('reports', 'store')) ?>">
    <?= csrf_field() ?>
    <?php if ($mode === 'edit'): ?><input type="hidden" name="id" value="<?= (int)$report['report_id'] ?>"><?php else: ?><input type="hidden" name="car_id" value="<?= (int)$car['car_id'] ?>"><?php endif; ?>
    <label>What is wrong with this listing?
      <textarea name="reason" rows="5" required minlength="10" maxlength="500"><?= old($report, 'reason') ?></textarea>
      <?= err($errors, 'reason') ?>
    </label>
    <button class="btn btn-accent" type="submit"><?= $mode === 'edit' ? 'Save changes' : 'Send report' ?></button>
    <a class="btn btn-ghost" href="<?= e(url('cars', 'show', ['id' => $car['car_id']])) ?>">Cancel</a>
  </form>
</section>
