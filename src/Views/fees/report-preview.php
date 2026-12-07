<?php use App\Support\View; ?>
<section class="payment-report">
  <div class="report-heading">
    <div>
      <p class="eyebrow">Payments overview</p>
      <h1>Full payment report</h1>
      <p class="report-generated">Generated <?= View::escape($generatedAt) ?> · <?= (int) $feeCount ?> fee record(s)</p>
    </div>
    <div class="report-actions">
      <a class="button-ghost" href="<?= View::escape(View::url('/fees/report')) ?>">Back to payment report</a>
      <a class="button" href="<?= View::escape(View::url('/fees/report/download')) ?>">Download full report PDF</a>
    </div>
  </div>

  <section class="report-pdf-panel" aria-label="Full payment report preview">
    <div class="report-table-heading">
      <h2>All fee records</h2>
      <span>PDF preview</span>
    </div>
    <iframe
      class="report-pdf-viewer"
      src="<?= View::escape(View::url('/fees/report/view')) ?>"
      title="Full payment report PDF preview"
    ></iframe>
  </section>
</section>
