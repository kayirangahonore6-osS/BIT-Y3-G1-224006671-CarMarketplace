<section class="card">
  <h1><?= $mode === 'edit' ? 'Edit listing' : 'List a car' ?></h1>
  <form method="post" enctype="multipart/form-data" novalidate data-validate
        action="<?= e($mode === 'edit' ? url('cars', 'update', ['id' => $car['car_id']]) : url('cars', 'store')) ?>">
    <?= csrf_field() ?>
    <?php if ($mode === 'edit'): ?><input type="hidden" name="id" value="<?= (int)$car['car_id'] ?>"><?php endif; ?>
    <div class="two">
      <label>Make<input name="make" value="<?= old($car, 'make') ?>" required maxlength="50"><?= err($errors, 'make') ?></label>
      <label>Model<input name="model" value="<?= old($car, 'model') ?>" required maxlength="50"><?= err($errors, 'model') ?></label>
      <label>Year<input type="number" name="year" value="<?= old($car, 'year') ?>" required min="1980" max="<?= (int)date('Y') + 1 ?>"><?= err($errors, 'year') ?></label>
      <label>Mileage (km)<input type="number" name="mileage" value="<?= old($car, 'mileage', '0') ?>" required min="0" max="2000000"><?= err($errors, 'mileage') ?></label>
      <label>Price (RWF)<input type="number" name="price" value="<?= old($car, 'price') ?>" required min="1" step="1"><?= err($errors, 'price') ?></label>
      <label>Status
        <select name="status">
          <?php foreach (['available', 'sold', 'hidden'] as $s): ?><option <?= ($car['status'] ?? '') === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
        </select><?= err($errors, 'status') ?>
      </label>
    </div>
    <label>Description<textarea name="description" rows="5" maxlength="2000"><?= old($car, 'description') ?></textarea><?= err($errors, 'description') ?></label>
    <label>Photo <span class="muted">(JPG, PNG or WebP, up to 2 MB)</span>
      <input type="file" name="image" accept="image/jpeg,image/png,image/webp"><?= err($errors, 'image') ?>
    </label>
    <button class="btn btn-accent" type="submit"><?= $mode === 'edit' ? 'Save changes' : 'Publish listing' ?></button>
    <a class="btn btn-ghost" href="<?= e(url('cars', 'mine')) ?>">Cancel</a>
  </form>
</section>
