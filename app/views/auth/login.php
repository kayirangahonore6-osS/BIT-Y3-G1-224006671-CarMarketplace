<section class="card narrow">
  <h1>Log in</h1>
  <?php if ($error): ?><div class="flash flash-error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="<?= e(url('auth', 'login')) ?>" autocomplete="off" novalidate data-validate>
    <?= csrf_field() ?>
    <label>Username or email
      <input name="login" required autocomplete="off">
    </label>
    <label>Password
      <span class="password-field">
        <input type="password" name="password" required autocomplete="new-password">
        <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" title="Show password">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
        </button>
      </span>
    </label>
    <button class="btn btn-accent" type="submit">Log in</button>
  </form>
  <p class="muted">New here? <a href="<?= e(url('auth', 'register')) ?>">Create an account</a>.</p>
</section>
