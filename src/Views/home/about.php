<?php use App\Support\View; ?>
<section class="about-hero">
  <p class="eyebrow">About Little Steps</p>
  <h1>Simple tools for the work behind every school day.</h1>
  <p class="hero-description">
    Little Steps is a nursery administration system designed to make pupil, parent, and fee information easier to manage.
  </p>
</section>

<section class="about-content">
  <article class="about-panel">
    <p class="eyebrow">Our purpose</p>
    <h2>Clear records help the whole nursery stay on the same page.</h2>
    <p>
      The system brings the core administrative records together: pupils, their parents or guardians, and fee payments.
      Staff can update those records and quickly review payment progress.
    </p>
  </article>
  <div class="about-points">
    <article class="about-point"><span>01</span><div><h3>Organized</h3><p>Keep related pupil, parent, and payment details connected.</p></div></article>
    <article class="about-point"><span>02</span><div><h3>Practical</h3><p>Use straightforward forms to add, update, and review records.</p></div></article>
    <article class="about-point"><span>03</span><div><h3>At a glance</h3><p>See fee totals and payment status from the dashboard.</p></div></article>
  </div>
</section>

<section class="about-cta">
  <div><p class="eyebrow">Ready to get started?</p><h2>Sign in to manage your nursery records.</h2></div>
  <?php if (isset($_SESSION['user'])): ?>
    <a class="button" href="<?= View::escape(View::url('/dashboard')) ?>">Dashboard <span aria-hidden="true">→</span></a>
  <?php else: ?>
    <a class="button" href="<?= View::escape(View::url('/login')) ?>">Login <span aria-hidden="true">→</span></a>
  <?php endif; ?>
</section>
