<?php use App\Support\View; use App\Support\Flash; use App\Support\Csrf; ?>
<p class="eyebrow"><?= $fee ? 'Update' : 'Create' ?></p>
<h1><?= View::escape($title) ?></h1>
<?php if (!empty($errors)): ?>
  <ul class="error-list"><?php foreach ($errors as $error): ?><li><?= View::escape($error) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<form method="post" action="<?= View::escape(View::url('/fees/save')) ?>" class="form-panel">
  <input type="hidden" name="_csrf" value="<?= View::escape(Csrf::token()) ?>">
  <?php if ($fee): ?><input type="hidden" name="fee_id" value="<?= (int) $fee['fee_id'] ?>"><?php endif; ?>
  <label>Pupil
    <?php $selectedPupil = (int) Flash::old('pupil_id', (string) ($fee['pupil_id'] ?? 0)); ?>
    <select name="pupil_id" required>
      <option value="0">Select pupil</option>
      <?php foreach ($pupils as $pupil): ?>
        <option value="<?= (int) $pupil['pupil_id'] ?>" <?= $selectedPupil === (int) $pupil['pupil_id'] ? 'selected' : '' ?>>
          <?= View::escape($pupil['full_name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Term
    <input name="term" required placeholder="e.g. Term 1" value="<?= View::escape(Flash::old('term', $fee['term'] ?? '')) ?>">
  </label>
  <label>Amount due
    <input type="number" name="amount_due" min="0" step="0.01" required value="<?= View::escape(Flash::old('amount_due', (string) ($fee['amount_due'] ?? '0'))) ?>">
  </label>
  <label>Amount paid
    <input type="number" name="amount_paid" min="0" step="0.01" required value="<?= View::escape(Flash::old('amount_paid', (string) ($fee['amount_paid'] ?? '0'))) ?>">
  </label>
  <label>Status
    <?php $selectedStatus = Flash::old('status', $fee['status'] ?? 'Pending'); ?>
    <select name="status" required>
      <?php foreach (['Pending', 'Partially Paid', 'Paid'] as $status): ?>
        <option <?= $selectedStatus === $status ? 'selected' : '' ?>><?= $status ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <div class="form-actions">
    <a class="button-ghost" href="<?= View::escape(View::url('/fees')) ?>">Cancel</a>
    <button class="button">Save fee</button>
  </div>
</form>
