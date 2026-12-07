<?php use App\Support\View; ?>
<section class="receipt-page">
  <div class="receipt-actions">
    <a class="button-ghost" href="<?= View::escape(View::url('/fees')) ?>">← Back to fees</a>
    <a class="button" href="<?= View::escape(View::url('/fees/receipt/download?id=' . (int) $fee['fee_id'])) ?>">Download PDF</a>
  </div>

  <article class="receipt-document">
    <header class="receipt-header">
      <div>
        <p class="receipt-brand">Little Steps Nursery</p>
        <h1>Payment receipt</h1>
        <p class="receipt-subtitle">Official record of a nursery fee payment</p>
      </div>
      <div class="receipt-reference">
        <span>Receipt number</span>
        <strong>LS-<?= (int) $fee['fee_id'] ?></strong>
      </div>
    </header>

    <div class="receipt-issued">
      <span>Issued on</span>
      <strong><?= View::escape($issuedAt) ?></strong>
    </div>

    <div class="receipt-parties">
      <section>
        <p class="receipt-label">Pupil</p>
        <h2><?= View::escape($fee['pupil_name']) ?></h2>
        <p><?= View::escape($fee['class_name']) ?></p>
      </section>
      <section>
        <p class="receipt-label">Parent / guardian</p>
        <h2><?= View::escape($fee['parent_name']) ?></h2>
        <p><?= View::escape($fee['parent_phone']) ?></p>
        <p><?= View::escape($fee['parent_email']) ?></p>
      </section>
    </div>

    <section class="receipt-payment">
      <h2>Payment details</h2>
      <dl>
        <div><dt>Fee term</dt><dd><?= View::escape($fee['term']) ?></dd></div>
        <div><dt>Amount due</dt><dd><?= number_format((float) $fee['amount_due'], 0) ?></dd></div>
        <div><dt>Payment status</dt><dd><span class="fee-status status-<?= $fee['status'] === 'Paid' ? 'paid' : ($fee['status'] === 'Partially Paid' ? 'partial' : 'pending') ?>"><?= View::escape($fee['status']) ?></span></dd></div>
      </dl>
    </section>

    <div class="receipt-total">
      <div>
        <span>Amount received</span>
        <strong><?= number_format((float) $fee['amount_paid'], 0) ?></strong>
      </div>
      <div class="receipt-balance">
        <span>Remaining balance</span>
        <strong><?= number_format((float) $balance, 0) ?></strong>
      </div>
    </div>

    <p class="receipt-note">This receipt confirms the amount currently recorded as paid for this pupil and term. Please keep it for your records.</p>
    <footer class="receipt-footer">Little Steps Nursery Management · Receipt LS-<?= (int) $fee['fee_id'] ?></footer>
  </article>
</section>
