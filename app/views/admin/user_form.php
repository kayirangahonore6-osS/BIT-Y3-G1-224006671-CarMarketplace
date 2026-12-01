<section class="card narrow">
  <h1>Edit user</h1>
  <form method="post" action="<?= e(url('admin', 'user_update')) ?>" novalidate data-validate>
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$user['user_id'] ?>">
    <label>Username<input name="username" value="<?= old($user, 'username') ?>" required pattern="[A-Za-z0-9_]{3,30}"><?= err($errors, 'username') ?></label>
    <label>Email<input type="email" name="email" value="<?= old($user, 'email') ?>" required><?= err($errors, 'email') ?></label>
    <label>Role
      <select name="role"><?php foreach (['buyer', 'seller', 'admin'] as $r): ?><option <?= $user['role'] === $r ? 'selected' : '' ?>><?= e($r) ?></option><?php endforeach; ?></select>
      <?= err($errors, 'role') ?>
    </label>
    <button class="btn btn-accent" type="submit">Save changes</button>
    <a class="btn btn-ghost" href="<?= e(url('admin', 'users')) ?>">Cancel</a>
  </form>
</section>
