</main>

<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-col footer-brand-col">
      <a class="brand brand-footer" href="index.php">
        <svg class="brand-mark" width="30" height="30" viewBox="0 0 32 32" fill="none" aria-hidden="true">
          <polygon points="16,2 30,10 30,22 16,30 2,22 2,10" stroke="#FABE00" stroke-width="2.2" fill="#2C2C2C"/>
          <path d="M8 21V11L13.5 17L16 13.5L18.5 17L24 11V21" stroke="#FABE00" stroke-width="2.4" stroke-linecap="square" stroke-linejoin="miter"/>
        </svg>
        <span class="brand-text"><?= e($SITE['brand']) ?></span>
      </a>
      <p class="footer-desc"><?= e($SITE['legal_name']) ?></p>
      <address class="footer-address"><?= e($SITE['contact']['address']) ?></address>
      <div class="footer-contacts">
        <a href="tel:<?= e($SITE['contact']['phone_hr']) ?>"><?= e($SITE['contact']['phone']) ?></a>
        <a href="mailto:<?= e($SITE['contact']['email']) ?>"><?= e($SITE['contact']['email']) ?></a>
      </div>
    </div>

    <div class="footer-col">
      <h3 class="footer-heading">Equipment</h3>
      <ul class="footer-links">
        <li><a href="catalog.php?cat=crawler">Crawler-mounted mobile</a></li>
        <li><a href="catalog.php?cat=wheeled">Wheel-mounted mobile</a></li>
        <li><a href="catalog.php?cat=modular">Modular plants</a></li>
        <li><a href="catalog.php?cat=washing">Washing equipment</a></li>
        <li><a href="catalog.php?cat=dust">Dust extraction</a></li>
        <li><a href="catalog.php?cat=special">Special equipment</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h3 class="footer-heading">Company</h3>
      <ul class="footer-links">
        <?php foreach ($SITE['footer_company'] as $item): ?>
          <li>
            <?php if (!empty($item['modal'])): ?>
              <button type="button" class="footer-link-btn" data-open-modal="<?= e($item['modal']) ?>"><?= e($item['label']) ?></button>
            <?php else: ?>
              <a href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="footer-col">
      <h3 class="footer-heading">Service &amp; support</h3>
      <ul class="footer-links">
        <?php foreach ($SITE['footer_service'] as $item): ?>
          <li>
            <?php if (!empty($item['modal'])): ?>
              <button type="button" class="footer-link-btn" data-open-modal="<?= e($item['modal']) ?>"><?= e($item['label']) ?></button>
            <?php else: ?>
              <a href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="container footer-bottom-inner">
      <p class="copyright">&copy; <?= e($SITE['year']) ?> <?= e($SITE['brand']) ?>. All rights reserved.</p>
      <ul class="policy-list">
        <?php foreach ($SITE['policies'] as $policy): ?>
          <li><a href="about.php#contacts"><?= e($policy) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</footer>

<!-- Reusable Quote / Callback / Dealer Modal -->
<div class="modal-backdrop" id="inquiryModal" aria-hidden="true">
  <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <button class="modal-close" type="button" id="modalClose" aria-label="Close dialog">&times;</button>
    <h2 class="modal-title" id="modalTitle">Order MIDAS equipment</h2>
    <p class="modal-subtitle" id="modalSubtitle">Share your material, target capacity, and contact details for a tailored proposal.</p>

    <form id="inquiryForm" class="inquiry-form" novalidate>
      <input type="hidden" name="type" id="inquiryType" value="quote">
      <!-- Simple anti-spam honeypot -->
      <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off">

      <div class="form-group">
        <label for="inqName">Full name</label>
        <input id="inqName" name="name" type="text" placeholder="Your name" required>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label for="inqPhone">Phone / WhatsApp</label>
          <input id="inqPhone" name="phone" type="tel" placeholder="+86 / +7 / international" required>
        </div>
        <div class="form-group">
          <label for="inqEmail">Business email</label>
          <input id="inqEmail" name="email" type="email" placeholder="name@company.com">
        </div>
      </div>
      <div class="form-group">
        <label for="inqMessage">Project details</label>
        <textarea id="inqMessage" name="message" rows="3" placeholder="Equipment series, rock type, required t/h capacity, destination country"></textarea>
      </div>

      <button class="btn btn-primary btn-block" type="submit" id="inquirySubmit">Send request</button>
      <p class="form-feedback" id="formFeedback" role="status" aria-live="polite"></p>
    </form>
  </div>
</div>

<!-- Minimal Cookie / Data Consent Bar (replaces fz-152-rf style notice) -->
<div class="cookie-bar" id="cookieBar" role="region" aria-label="Cookie consent" hidden>
  <div class="container cookie-inner">
    <p>We use essential cookies to keep this site reliable and remember your language preference.</p>
    <button class="btn btn-primary btn-sm" type="button" id="cookieAccept">Accept</button>
  </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>
