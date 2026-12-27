<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/data/catalog.php';

$pageTitle = 'About & Contacts | ' . $SITE['brand'];
$activeNav = 'about';

require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1 class="page-title">About <?= e($SITE['brand']) ?></h1>
    <p class="page-subtitle"><?= e($SITE['legal_name']) ?> designs and builds industrial crushing, screening, and washing plants.</p>
  </div>
</section>

<section class="section section-light" id="presence">
  <div class="container split-grid">
    <div>
      <h2 class="section-title">Manufacturing built for demanding quarries</h2>
      <p class="body-text">Located in Wuzhi County, Jiaozuo City, Henan Province, our manufacturing base covers steel fabrication, CNC machining, hydraulic integration, and full factory load testing before shipment.</p>
      <p class="body-text">We supply aggregate producers, mining contractors, and recycling operators with turnkey mobile and modular lines supported by regional spare parts hubs.</p>
    </div>
    <div class="info-panel" id="certificates">
      <h3 class="panel-heading">Documentation and compliance</h3>
      <ul class="clean-list">
        <li>Factory acceptance inspection reports</li>
        <li>Operator, safety, and maintenance manuals</li>
        <li>Electrical and hydraulic schematic packages</li>
        <li>Spare parts catalogues with serial tracking</li>
      </ul>
    </div>
  </div>
</section>

<section class="section section-surface" id="service">
  <div class="container">
    <h2 class="section-title">Lifecycle service and support</h2>
    <div class="strengths-grid strengths-light">
      <?php foreach ($STRENGTHS as $pillar): ?>
        <div class="strength-item">
          <span class="strength-bar" aria-hidden="true"></span>
          <h3 class="strength-title"><?= e($pillar['title']) ?></h3>
          <p class="strength-text"><?= e($pillar['text']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-light" id="contacts">
  <div class="container split-grid">
    <div>
      <h2 class="section-title">Contact us</h2>
      <p class="body-text">Reach our export engineering desk directly for quotations, dealer inquiries, or technical specifications.</p>
      <dl class="contact-dl">
        <dt>Head office</dt>
        <dd><?= e($SITE['contact']['address']) ?></dd>
        <dt>Phone (China)</dt>
        <dd><a href="tel:<?= e($SITE['contact']['phone_hr']) ?>"><?= e($SITE['contact']['phone']) ?></a></dd>
        <dt>Email</dt>
        <dd><a href="mailto:<?= e($SITE['contact']['email']) ?>"><?= e($SITE['contact']['email']) ?></a></dd>
      </dl>
    </div>
    <div class="info-panel">
      <h3 class="panel-heading">Send a direct inquiry</h3>
      <form class="inquiry-form inline-inquiry" novalidate>
        <input type="hidden" name="type" value="quote">
        <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off">
        <div class="form-group">
          <label for="pageName">Full name</label>
          <input id="pageName" name="name" type="text" placeholder="Your name" required>
        </div>
        <div class="form-group">
          <label for="pagePhone">Phone / WhatsApp</label>
          <input id="pagePhone" name="phone" type="tel" placeholder="+86 / +7 / international" required>
        </div>
        <div class="form-group">
          <label for="pageMessage">Requirements</label>
          <textarea id="pageMessage" name="message" rows="3" placeholder="Tell us about your project"></textarea>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Submit inquiry</button>
        <p class="form-feedback" role="status" aria-live="polite"></p>
      </form>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
