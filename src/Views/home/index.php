<?php use App\Support\View; ?>
<div class="landing-page">
  <section class="landing-hero-band">
    <div class="landing-inner landing-hero">
      <div class="landing-copy">
        <p class="eyebrow">Little Steps nursery management</p>
        <h1>Nursery fees.<br>Made simple.</h1>
        <p class="landing-description">
          A simple, reliable way to organize pupil and parent details, record fee payments, and keep track of balances.
        </p>
        <div class="hero-actions">
          <?php if (isset($_SESSION['user'])): ?>
            <a class="button" href="<?= View::escape(View::url('/dashboard')) ?>">Open dashboard</a>
          <?php else: ?>
            <a class="button" href="<?= View::escape(View::url('/login')) ?>">Get started</a>
          <?php endif; ?>
          <a class="button-ghost" href="<?= View::escape(View::url('/about')) ?>">Learn more</a>
        </div>
      </div>
      <div class="landing-art-frame">
        <svg class="landing-art" viewBox="0 0 660 420" role="img" aria-labelledby="landing-art-title">
          <title id="landing-art-title">Nursery fee records displayed on a laptop</title>
          <defs>
            <linearGradient id="desk" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0" stop-color="#f8fbff"/>
              <stop offset="1" stop-color="#d5e8f8"/>
            </linearGradient>
            <linearGradient id="screen" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0" stop-color="#ffffff"/>
              <stop offset="1" stop-color="#f2f8fd"/>
            </linearGradient>
          </defs>
          <rect width="660" height="420" fill="url(#desk)"/>
          <circle cx="548" cy="72" r="95" fill="#c6e2f8" opacity=".7"/>
          <path d="M0 315c105-37 204-39 310-7s212 34 350-17v129H0z" fill="#c6dced"/>
          <rect x="352" y="46" width="210" height="260" rx="22" fill="#d2e7f7" opacity=".8"/>
          <path d="M390 106c7-37 31-63 56-63s49 26 56 63z" fill="#8ecba9"/>
          <path d="M414 99c-31-13-41-40-29-65 30 2 47 23 43 53m38 12c28-14 40-40 29-65-29 3-45 24-41 53" fill="#6db68a"/>
          <path d="M423 105h47l-7 58h-34z" fill="#5b9ac9"/>
          <rect x="140" y="74" width="378" height="237" rx="17" fill="#17324d"/>
          <rect x="151" y="85" width="356" height="215" rx="9" fill="url(#screen)"/>
          <rect x="151" y="85" width="356" height="28" rx="9" fill="#fff"/>
          <circle cx="167" cy="99" r="4" fill="#5b9ee0"/>
          <circle cx="181" cy="99" r="4" fill="#b9d9f2"/>
          <circle cx="195" cy="99" r="4" fill="#b9d9f2"/>
          <rect x="165" y="126" width="74" height="160" rx="5" fill="#eff6fc"/>
          <rect x="177" y="140" width="45" height="7" rx="3.5" fill="#5b9ee0"/>
          <rect x="177" y="158" width="38" height="5" rx="2.5" fill="#c1d8eb"/>
          <rect x="177" y="174" width="43" height="5" rx="2.5" fill="#c1d8eb"/>
          <rect x="177" y="190" width="34" height="5" rx="2.5" fill="#c1d8eb"/>
          <rect x="177" y="206" width="41" height="5" rx="2.5" fill="#c1d8eb"/>
          <text x="255" y="145" fill="#17324d" font-size="12" font-family="Arial, sans-serif" font-weight="700">Fee overview</text>
          <rect x="255" y="158" width="72" height="49" rx="7" fill="#fff" stroke="#dce8f2"/>
          <rect x="336" y="158" width="72" height="49" rx="7" fill="#fff" stroke="#dce8f2"/>
          <rect x="417" y="158" width="76" height="49" rx="7" fill="#fff" stroke="#dce8f2"/>
          <text x="264" y="176" fill="#8297aa" font-size="6" font-family="Arial, sans-serif">PUPILS</text>
          <text x="264" y="195" fill="#155da5" font-size="15" font-family="Arial, sans-serif" font-weight="700">24</text>
          <text x="345" y="176" fill="#8297aa" font-size="6" font-family="Arial, sans-serif">PAID</text>
          <text x="345" y="195" fill="#155da5" font-size="15" font-family="Arial, sans-serif" font-weight="700">18</text>
          <text x="426" y="176" fill="#8297aa" font-size="6" font-family="Arial, sans-serif">DUE</text>
          <text x="426" y="195" fill="#155da5" font-size="15" font-family="Arial, sans-serif" font-weight="700">06</text>
          <rect x="255" y="219" width="238" height="8" rx="4" fill="#eaf2f9"/>
          <rect x="255" y="219" width="168" height="8" rx="4" fill="#378bd1"/>
          <rect x="255" y="239" width="238" height="1" fill="#e5edf4"/>
          <rect x="255" y="250" width="45" height="5" rx="2.5" fill="#90a5b8"/>
          <rect x="330" y="250" width="54" height="5" rx="2.5" fill="#c1d8eb"/>
          <rect x="417" y="248" width="46" height="12" rx="6" fill="#e0f5ea"/>
          <rect x="255" y="270" width="45" height="5" rx="2.5" fill="#90a5b8"/>
          <rect x="330" y="270" width="54" height="5" rx="2.5" fill="#c1d8eb"/>
          <rect x="417" y="268" width="46" height="12" rx="6" fill="#eaf4fc"/>
          <path d="M107 311h444l39 25c7 5 4 15-6 15H69c-9 0-12-10-5-15z" fill="#9ab4c9"/>
          <path d="M107 311h444l22 16H86z" fill="#e9f2f9"/>
          <rect x="260" y="318" width="140" height="4" rx="2" fill="#c4d6e5"/>
          <rect x="38" y="270" width="72" height="48" rx="4" fill="#fff" transform="rotate(-8 38 270)"/>
          <path d="m49 283 43-6m-40 15 38-5m-35 14 29-4" stroke="#bed2e3" stroke-width="2" stroke-linecap="round"/>
          <rect x="565" y="262" width="54" height="10" rx="5" fill="#f1c878" transform="rotate(73 565 262)"/>
          <path d="M596 313l-3 12 9-9" fill="#df9f53"/>
          <rect x="78" y="343" width="97" height="39" rx="4" fill="#b5d1e5"/>
          <rect x="86" y="351" width="81" height="2" fill="#fff" opacity=".85"/>
          <rect x="86" y="359" width="67" height="2" fill="#fff" opacity=".85"/>
          <rect x="86" y="367" width="74" height="2" fill="#fff" opacity=".85"/>
        </svg>
      </div>
    </div>
  </section>

  <div class="landing-inner">
    <section class="home-features" id="features" aria-label="System features">
      <article class="feature-card">
        <span class="feature-icon" aria-hidden="true">01</span>
        <div><h2>Pupil records</h2><p>Keep pupil details and class information organized.</p></div>
      </article>
      <article class="feature-card">
        <span class="feature-icon" aria-hidden="true">02</span>
        <div><h2>Parent details</h2><p>Connect each pupil with their parent or guardian.</p></div>
      </article>
      <article class="feature-card">
        <span class="feature-icon" aria-hidden="true">03</span>
        <div><h2>Fee tracking</h2><p>Record payments and keep balances easy to review.</p></div>
      </article>
      <article class="feature-card">
        <span class="feature-icon" aria-hidden="true">04</span>
        <div><h2>Payment overview</h2><p>See totals and fee status from one dashboard.</p></div>
      </article>
    </section>

    <section class="home-callout">
      <div class="callout-intro">
        <h2>Stay on top of nursery fees.</h2>
        <p>Bring pupil details, parent contacts, and payment records together in one clear view.</p>
      </div>
      <div class="callout-metric"><strong><?= number_format($pupilCount) ?></strong><span>Pupil records</span></div>
      <div class="callout-metric"><strong><?= number_format($parentCount) ?></strong><span>Parent details</span></div>
      <div class="callout-metric"><strong><?= number_format($feeCount) ?></strong><span>Fee payments</span></div>
    </section>
  </div>
</div>
