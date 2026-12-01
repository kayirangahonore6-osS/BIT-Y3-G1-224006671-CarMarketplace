<section class="card narrow">
  <h1>My profile</h1>
  <p class="muted">Role: <?= status_badge($user['role']) ?> · Member since <?= e(substr($user['created_at'], 0, 10)) ?></p>
  <form method="post" action="<?= e(url('auth', 'profile')) ?>" novalidate data-validate>
    <?= csrf_field() ?>
    <label>Username
      <input name="username" value="<?= old($user, 'username') ?>" required pattern="[A-Za-z0-9_]{3,30}">
      <?= err($errors, 'username') ?>
    </label>
    <label>Email
      <input type="email" name="email" value="<?= old($user, 'email') ?>" required>
      <?= err($errors, 'email') ?>
    </label>
    <label>New password <span class="muted">(leave empty to keep the current one)</span>
      <span class="password-field">
        <input type="password" name="password" minlength="8" autocomplete="new-password">
        <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" title="Show password">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
        </button>
      </span>
      <?= err($errors, 'password') ?>
    </label>
    <button class="btn btn-accent" type="submit">Save changes</button>
  </form>
  <?php if ($user['role'] !== 'admin'): ?>
    <hr>
    <h2>Delete account</h2>
    <p class="muted">This removes your account, listings and reports permanently.</p>
    <?= post_form('auth', 'delete_account', [], 'Delete my account', 'btn btn-danger', 'Delete your account and all your listings? This cannot be undone.') ?>
  <?php endif; ?>
</section>
