<?php use App\Support\View; use App\Support\Flash; use App\Support\Csrf; ?>
<p class="eyebrow"><?= $parent ? 'Update' : 'Register' ?></p>
<h1><?= View::escape($title) ?></h1>
<?php if (!empty($errors)): ?>
  <ul class="error-list"><?php foreach ($errors as $error): ?><li><?= View::escape($error) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<form method="post" action="<?= View::escape(View::url('/parents/save')) ?>" class="form-panel">
  <input type="hidden" name="_csrf" value="<?= View::escape(Csrf::token()) ?>">
  <?php if ($parent): ?><input type="hidden" name="parent_id" value="<?= (int) $parent['parent_id'] ?>"><?php endif; ?>
  <label>Full name
    <input name="full_name" required minlength="3" value="<?= View::escape(Flash::old('full_name', $parent['full_name'] ?? '')) ?>">
  </label>
  <label>Phone
    <input name="phone" required value="<?= View::escape(Flash::old('phone', $parent['phone'] ?? '')) ?>">
  </label>
  <label>Email
    <input type="email" name="email" required value="<?= View::escape(Flash::old('email', $parent['email'] ?? '')) ?>">
  </label>
  <div class="form-actions">
    <a class="button-ghost" href="<?= View::escape(View::url('/parents')) ?>">Cancel</a>
    <button class="button">Save parent</button>
  </div>
</form>
