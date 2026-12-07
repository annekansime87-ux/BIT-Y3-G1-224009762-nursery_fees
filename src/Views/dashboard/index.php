<?php use App\Support\View; ?>
<section class="dashboard-page">
  <div class="welcome-banner">
    <span class="welcome-mark" aria-hidden="true">✓</span>
    <span>Welcome back, <?= View::escape($username) ?>!</span>
  </div>

  <div class="dashboard-heading">
    <div>
      <h1>Welcome back, <?= View::escape($username) ?></h1>
      <p>Role: <span class="role-badge"><?= View::escape(ucfirst($role)) ?></span><span class="heading-divider">|</span> Nursery school management overview</p>
    </div>
    <a class="button dashboard-primary-action" href="<?= View::escape(View::url('/fees/new')) ?>">Record a fee <span aria-hidden="true">→</span></a>
  </div>

  <section class="dashboard-stats" aria-label="Nursery overview">
    <article class="dashboard-stat stat-blue">
      <span class="stat-label">Total pupils</span>
      <strong><?= (int) $pupils ?></strong>
    </article>
    <article class="dashboard-stat stat-cyan">
      <span class="stat-label">Parents &amp; guardians</span>
      <strong><?= (int) $parents ?></strong>
    </article>
    <article class="dashboard-stat stat-green">
      <span class="stat-label">Fee records</span>
      <strong><?= (int) $fees ?></strong>
    </article>
    <article class="dashboard-stat stat-orange">
      <span class="stat-label">Outstanding balance</span>
      <strong><?= number_format((float) $totals['due'] - (float) $totals['paid'], 0) ?></strong>
    </article>
  </section>

  <section class="recent-fees-panel">
    <div class="recent-fees-heading">
      <h2>Recent fee records</h2>
      <a class="button-ghost" href="<?= View::escape(View::url('/fees')) ?>">View all fees</a>
    </div>
    <?php if ($recentFees): ?>
      <div class="fee-table-scroll">
        <table class="fee-table">
          <thead>
            <tr>
              <th scope="col">Pupil name</th>
              <th scope="col">Class</th>
              <th scope="col">Term</th>
              <th scope="col">Amount due</th>
              <th scope="col">Amount paid</th>
              <th scope="col">Status</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentFees as $fee): ?>
              <?php $statusClass = match ($fee['status']) {
                  'Paid' => 'paid',
                  'Partially Paid' => 'partial',
                  default => 'pending',
              }; ?>
              <tr>
                <td class="pupil-cell"><?= View::escape($fee['pupil_name']) ?></td>
                <td><?= View::escape($fee['class_name']) ?></td>
                <td><?= View::escape($fee['term']) ?></td>
                <td><?= number_format((float) $fee['amount_due'], 0) ?></td>
                <td><?= number_format((float) $fee['amount_paid'], 0) ?></td>
                <td><span class="fee-status status-<?= $statusClass ?>"><?= View::escape($fee['status']) ?></span></td>
                <td class="fee-actions">
                  <a class="table-action" href="<?= View::escape(View::url('/fees/edit?id=' . (int) $fee['fee_id'])) ?>">View</a>
                  <?php if ((float) $fee['amount_paid'] > 0): ?>
                    <a class="table-action" href="<?= View::escape(View::url('/fees/receipt?id=' . (int) $fee['fee_id'])) ?>">Receipt</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="empty-fees">
        <p>No fee records have been added yet.</p>
        <a class="button" href="<?= View::escape(View::url('/fees/new')) ?>">Add the first fee record</a>
      </div>
    <?php endif; ?>
  </section>
</section>
