<?php use App\Support\Csrf; use App\Support\View; ?>
<section class="auth-shell">
  <p class="eyebrow">Nursery administration</p>
  <h1>Welcome back</h1>
  <?php if (!empty($error)): ?>
    <p class="message error"><?= View::escape($error) ?></p>
  <?php endif; ?>
  <form method="post" action="<?= View::escape(View::url('/login')) ?>" class="form-panel">
    <input type="hidden" name="_csrf" value="<?= View::escape(Csrf::token()) ?>">
    <label>Email
      <input type="email" name="email" required autocomplete="email">
    </label>
    <label>Password
      <input type="password" name="password" required minlength="8" autocomplete="current-password">
    </label>
    <button class="button">Login</button>
  </form>
  <p class="auth-link">No account? <a href="<?= View::escape(View::url('/register')) ?>">Register</a></p>
</section>
