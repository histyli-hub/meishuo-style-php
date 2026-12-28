</main>

<footer class="site-footer">
  <div class="site-container footer-grid">
    <div class="footer-col footer-brand-col">
      <a class="footer-logo" href="index.php">
        <img src="assets/images/logo-meishuo.png" alt="<?= e($SITE['brand']) ?>">
      </a>
      <p class="footer-label">Phone / Fax:</p>
      <a class="footer-val" href="tel:<?= e($SITE['contact']['phone_hr']) ?>"><?= e($SITE['contact']['phone']) ?></a>
      <?php if (!empty($SITE['contact']['mobile'])): ?>
        <p class="footer-label">Mobile:</p>
        <a class="footer-val" href="tel:<?= e($SITE['contact']['mobile_hr'] ?? $SITE['contact']['mobile']) ?>"><?= e($SITE['contact']['mobile']) ?></a>
      <?php endif; ?>
      <?php if (!empty($SITE['contact']['whatsapp'])): ?>
        <p class="footer-label">WhatsApp:</p>
        <a class="footer-val" href="https://wa.me/<?= e($SITE['contact']['whatsapp_hr'] ?? '8613838302606') ?>" target="_blank" rel="noopener"><?= e($SITE['contact']['whatsapp']) ?></a>
      <?php endif; ?>
      <p class="footer-label">Email:</p>
      <a class="footer-val" href="mailto:<?= e($SITE['contact']['email']) ?>"><?= e($SITE['contact']['email']) ?></a>
      <p class="footer-label">Address:</p>
      <address class="footer-address"><?= e($SITE['contact']['address']) ?></address>
      <button type="button" class="mhd__cta footer-cta" data-open-modal="quote">CONTACT US</button>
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

    <div class="footer-col">
      <h3 class="footer-heading">Catalogue</h3>
      <ul class="footer-links">
        <li><a href="catalog.php?cat=crawler">Crawler-mounted mobile equipment</a></li>
        <li><a href="catalog.php?cat=wheeled">Wheel-mounted mobile equipment</a></li>
        <li><a href="catalog.php?cat=modular">Modular crushing and screening equipment</a></li>
        <li><a href="catalog.php?cat=washing">Washing equipment</a></li>
        <li><a href="catalog.php?cat=dust">Dust extraction equipment</a></li>
        <li><a href="catalog.php?cat=special">Special equipment</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="site-container footer-bottom-inner">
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
    <h2 class="modal-title" id="modalTitle">Order <?= e($SITE['brand']) ?> equipment</h2>
    <p class="modal-subtitle" id="modalSubtitle">Share your material, target capacity, and contact details for a tailored proposal.</p>

    <form id="inquiryForm" class="inquiry-form" novalidate>
      <input type="hidden" name="type" id="inquiryType" value="quote">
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

      <button class="mhd__cta btn-block" type="submit" id="inquirySubmit">Send request</button>
      <p class="form-feedback" id="formFeedback" role="status" aria-live="polite"></p>
    </form>
  </div>
</div>

<!-- Cookie Consent Bar -->
<div class="cookie-bar" id="cookieBar" role="region" aria-label="Cookie consent" hidden>
  <div class="site-container cookie-inner">
    <p>We use essential cookies to keep this site reliable and remember your language preference.</p>
    <button class="mhd__cta btn-sm" type="button" id="cookieAccept">Accept</button>
  </div>
</div>

<script src="assets/js/i18n.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
