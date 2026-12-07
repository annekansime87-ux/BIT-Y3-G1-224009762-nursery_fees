<?php use App\Support\Csrf; use App\Support\Flash; use App\Support\View; ?>
<section class="auth-shell">
  <p class="eyebrow">Create account</p>
  <h1>Register</h1>
  <?php if (!empty($errors)): ?>
    <ul class="error-list"><?php foreach ($errors as $error): ?><li><?= View::escape($error) ?></li><?php endforeach; ?></ul>
  <?php endif; ?>
  <form method="post" action="<?= View::escape(View::url('/register')) ?>" class="form-panel">
    <input type="hidden" name="_csrf" value="<?= View::escape(Csrf::token()) ?>">
    <label>Username
      <input name="username" required minlength="3" value="<?= View::escape(Flash::old('username')) ?>">
    </label>
    <label>Email
      <input type="email" name="email" required value="<?= View::escape(Flash::old('email')) ?>">
    </label>
    <label>Password
      <input type="password" name="password" required minlength="8" autocomplete="new-password">
    </label>
    <button class="button">Create account</button>
  </form>
  <p class="auth-link">Already registered? <a href="<?= View::escape(View::url('/login')) ?>">Login</a></p>
</section>
