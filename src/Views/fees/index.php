<?php use App\Support\View; use App\Support\Csrf; ?>
<p class="eyebrow">Term balances</p>
<h1>Fees</h1>
<?php if (!empty($success)): ?><p class="message success"><?= View::escape($success) ?></p><?php endif; ?>
<div class="toolbar">
  <form method="get" action="<?= View::escape(View::basePath() . '/index.php') ?>" class="toolbar-form">
    <input type="hidden" name="route" value="/fees">
    <input type="search" name="q" placeholder="Search fees..." value="<?= View::escape($_GET['q'] ?? '') ?>">
    <select name="status" aria-label="Filter by status">
      <option value="">All statuses</option>
      <?php foreach (['Pending', 'Partially Paid', 'Paid'] as $status): ?>
        <option value="<?= View::escape($status) ?>" <?= ($_GET['status'] ?? '') === $status ? 'selected' : '' ?>><?= View::escape($status) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="button">Filter</button>
  </form>
  <p class="count">Showing <strong><?= count($fees) ?></strong> record(s)</p>
  <a class="button-ghost" href="<?= View::escape(View::url('/fees/report')) ?>">Payment report</a>
  <a class="button" href="<?= View::escape(View::url('/fees/new')) ?>">+ New fee</a>
</div>
<section class="report-table-panel">
  <div class="report-table-heading">
    <h2>All fee records</h2>
    <span><?= count($fees) ?> record(s)</span>
  </div>
  <?php if ($fees): ?>
    <div class="report-table-scroll">
      <table class="report-table">
        <thead>
          <tr>
            <th scope="col">Pupil</th>
            <th scope="col">Class</th>
            <th scope="col">Term</th>
            <th scope="col">Amount due</th>
            <th scope="col">Amount paid</th>
            <th scope="col">Balance</th>
            <th scope="col">Status</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($fees as $fee): ?>
            <?php $statusClass = match ($fee['status']) {
                'Paid' => 'paid',
                'Partially Paid' => 'partial',
                default => 'pending',
            }; ?>
            <tr>
              <td><?= View::escape($fee['pupil_name']) ?></td>
              <td><?= View::escape($fee['class_name']) ?></td>
              <td><?= View::escape($fee['term']) ?></td>
              <td><?= number_format((float) $fee['amount_due'], 0) ?></td>
              <td><?= number_format((float) $fee['amount_paid'], 0) ?></td>
              <td><?= number_format((float) $fee['amount_due'] - (float) $fee['amount_paid'], 0) ?></td>
              <td><span class="fee-status status-<?= $statusClass ?>"><?= View::escape($fee['status']) ?></span></td>
              <td>
                <div class="table-row-actions">
                  <a class="table-action" href="<?= View::escape(View::url('/fees/edit?id=' . (int) $fee['fee_id'])) ?>">Edit</a>
                  <?php if ((float) $fee['amount_paid'] > 0): ?>
                    <a class="table-action" href="<?= View::escape(View::url('/fees/receipt?id=' . (int) $fee['fee_id'])) ?>">View receipt</a>
                  <?php endif; ?>
                  <form class="table-delete-form" method="post" action="<?= View::escape(View::url('/fees/delete')) ?>" onsubmit="return confirm('Delete this fee?')">
                    <input type="hidden" name="_csrf" value="<?= View::escape(Csrf::token()) ?>">
                    <input type="hidden" name="fee_id" value="<?= (int) $fee['fee_id'] ?>">
                    <button class="button-danger">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="report-empty">No fee records found.</p>
  <?php endif; ?>
</section>
