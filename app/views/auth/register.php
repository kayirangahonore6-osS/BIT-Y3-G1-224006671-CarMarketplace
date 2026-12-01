<section class="card narrow">
  <h1>Create your account</h1>
  <form method="post" action="<?= e(url('auth', 'register')) ?>" novalidate data-validate>
    <?= csrf_field() ?>
    <label>Username
      <input name="username" value="<?= old($in, 'username') ?>" required minlength="3" maxlength="30" pattern="[A-Za-z0-9_]{3,30}" autocomplete="username">
      <?= err($errors, 'username') ?>
    </label>
    <label>Email
      <input type="email" name="email" value="<?= old($in, 'email') ?>" required maxlength="120" autocomplete="email">
      <?= err($errors, 'email') ?>
    </label>
    <label>I want to
      <select name="role" required>
        <option value="buyer" <?= ($in['role'] ?? '') === 'buyer' ? 'selected' : '' ?>>Buy cars and report bad listings</option>
        <option value="seller" <?= ($in['role'] ?? '') === 'seller' ? 'selected' : '' ?>>Sell cars and answer enquiries</option>
      </select>
      <?= err($errors, 'role') ?>
    </label>
    <label>Password
      <span class="password-field">
        <input type="password" name="password" required minlength="8" autocomplete="new-password">
        <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" title="Show password">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
        </button>
      </span>
      <small class="muted">At least 8 characters, with a letter and a number.</small>
      <?= err($errors, 'password') ?>
    </label>
    <label>Confirm password
      <span class="password-field">
        <input type="password" name="password2" required minlength="8" autocomplete="new-password">
        <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" title="Show password">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
        </button>
      </span>
      <?= err($errors, 'password2') ?>
    </label>
    <button class="btn btn-accent" type="submit">Create account</button>
  </form>
  <p class="muted">Already registered? <a href="<?= e(url('auth', 'login')) ?>">Log in</a>.</p>
</section>
