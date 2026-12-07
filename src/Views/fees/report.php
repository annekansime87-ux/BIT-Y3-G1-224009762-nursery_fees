<?php use App\Support\View; ?>
<section class="payment-report">
  <div class="report-heading">
    <div>
      <p class="eyebrow">Payments overview</p>
      <h1>Payment report</h1>
      <p class="report-generated">Generated <?= View::escape($generatedAt) ?> · <?= count($fees) ?> fee record(s)</p>
    </div>
    <div class="report-actions">
      <a class="button-ghost" href="<?= View::escape(View::url('/fees')) ?>">Back to fees</a>
      <a class="button-ghost" href="<?= View::escape(View::url('/fees/report/preview')) ?>">View full report</a>
      <a class="button" href="<?= View::escape(View::url('/fees/report/download')) ?>">Download full report PDF</a>
    </div>
  </div>

  <section class="report-totals" aria-label="Payment totals">
    <article><span>Total amount due</span><strong><?= number_format((float) $totals['due'], 0) ?></strong></article>
    <article><span>Total amount paid</span><strong><?= number_format((float) $totals['paid'], 0) ?></strong></article>
    <article><span>Outstanding balance</span><strong><?= number_format((float) $totals['due'] - (float) $totals['paid'], 0) ?></strong></article>
  </section>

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
              <th scope="col">Receipt</th>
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
                  <?php if ((float) $fee['amount_paid'] > 0): ?>
                    <a class="table-action" href="<?= View::escape(View::url('/fees/receipt?id=' . (int) $fee['fee_id'])) ?>">View</a>
                  <?php else: ?>
                    <span class="report-no-receipt">Not paid</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="report-empty">There are no fee records to report yet.</p>
    <?php endif; ?>
  </section>
</section>
