<?php use App\Support\View; use App\Support\Flash; use App\Support\Csrf; ?>
<p class="eyebrow"><?= $pupil ? 'Update' : 'Register' ?></p>
<h1><?= View::escape($title) ?></h1>
<?php if (!empty($errors)): ?>
  <ul class="error-list"><?php foreach ($errors as $error): ?><li><?= View::escape($error) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<form method="post" action="<?= View::escape(View::url('/pupils/save')) ?>" class="form-panel">
  <input type="hidden" name="_csrf" value="<?= View::escape(Csrf::token()) ?>">
  <?php if ($pupil): ?><input type="hidden" name="pupil_id" value="<?= (int) $pupil['pupil_id'] ?>"><?php endif; ?>
  <label>Full name
    <input name="full_name" required minlength="3" value="<?= View::escape(Flash::old('full_name', $pupil['full_name'] ?? '')) ?>">
  </label>
  <label>Date of birth
    <input type="date" name="dob" required value="<?= View::escape(Flash::old('dob', $pupil['dob'] ?? '')) ?>">
  </label>
  <label>Class
    <input name="class_name" required value="<?= View::escape(Flash::old('class_name', $pupil['class_name'] ?? '')) ?>">
  </label>
  <label>Parent
    <?php $selected = (int) Flash::old('parent_id', (string) ($pupil['parent_id'] ?? 0)); ?>
    <select name="parent_id" required>
      <option value="0">Select parent</option>
      <?php foreach ($parents as $parent): ?>
        <option value="<?= (int) $parent['parent_id'] ?>" <?= $selected === (int) $parent['parent_id'] ? 'selected' : '' ?>>
          <?= View::escape($parent['full_name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label>
  <div class="form-actions">
    <a class="button-ghost" href="<?= View::escape(View::url('/pupils')) ?>">Cancel</a>
    <button class="button">Save pupil</button>
  </div>
</form>
