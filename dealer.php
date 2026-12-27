<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/data/catalog.php';

$pageTitle = 'Become a Dealer | ' . $SITE['brand'];
$activeNav = 'contacts';
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="site-container">
    <h1 class="page-title">Become a <?= e($SITE['brand']) ?> dealer</h1>
    <p class="page-subtitle">Join our regional sales and service network across CIS, Middle East, South Asia, and global mining markets.</p>
  </div>
</section>

<section class="section section-light">
  <div class="site-container dealer-layout">
    <!-- Left Sidebar matching original site screenshot -->
    <aside class="dealer-sidebar" aria-label="Dealer navigation">
      <div class="dealer-side-card">
        <h3>Partnership</h3>
        <a class="dealer-side-link is-active" href="#apply">Application</a>
      </div>
      <div class="dealer-side-card" id="dealers">
        <h3>Our dealers</h3>
        <a class="dealer-side-link" href="#offices">All regions</a>
        <a class="dealer-side-link" href="#offices">CIS</a>
        <a class="dealer-side-link" href="#offices">Middle East</a>
        <a class="dealer-side-link" href="#offices">South Asia</a>
      </div>
      <div class="dealer-side-card" id="offices">
        <h3>Representative offices</h3>
        <a class="dealer-side-link" href="about.php#contacts">View on map</a>
        <a class="dealer-side-link" href="#apply">Become a dealer</a>
      </div>
    </aside>

    <!-- 4-Step Progress Wizard matching original screenshot -->
    <div class="dealer-main" id="apply">
      <div class="wizard-progress">
        <div class="wizard-progress__top">
          <strong id="wizardProgressText">Completed 0 / 4</strong>
          <span id="wizardStepHint">Company basic information</span>
        </div>
        <div class="wizard-bar"><span id="wizardBarFill" style="width:0%;"></span></div>
      </div>

      <form id="dealerWizardForm" class="dealer-wizard" novalidate>
        <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off">

        <!-- Step 1: Company -->
        <div class="wizard-card">
          <div class="wizard-card__head">
            <span class="wizard-num">1</span>
            <div>
              <h2>Company</h2>
              <p>Basic information about your company</p>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Company *</label><input name="company" type="text" required data-step="1"></div>
            <div class="form-group"><label>Country *</label><input name="country" type="text" placeholder="RU / KZ / AE ..." required data-step="1"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>City *</label><input name="city" type="text" required data-step="1"></div>
            <div class="form-group"><label>Company website</label><input name="company_site" type="url" placeholder="https://"></div>
          </div>
        </div>

        <!-- Step 2: Contact person -->
        <div class="wizard-card">
          <div class="wizard-card__head">
            <span class="wizard-num">2</span>
            <div>
              <h2>Contact person</h2>
              <p>Primary representative for partnership inquiries</p>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Full name *</label><input name="contact_name" type="text" required data-step="2"></div>
            <div class="form-group"><label>Position</label><input name="position" type="text" placeholder="Director / Sales Manager"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Phone / WhatsApp *</label><input name="phone" type="tel" required data-step="2"></div>
            <div class="form-group"><label>Business email *</label><input name="email" type="email" required data-step="2"></div>
          </div>
        </div>

        <!-- Step 3: Region & capability -->
        <div class="wizard-card">
          <div class="wizard-card__head">
            <span class="wizard-num">3</span>
            <div>
              <h2>Region &amp; capability</h2>
              <p>Territory coverage and technical service readiness</p>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Target region *</label>
              <select name="region" required data-step="3">
                <option value="">Select region</option>
                <option value="CIS">CIS</option>
                <option value="Middle East">Middle East</option>
                <option value="South Asia">South Asia</option>
                <option value="Africa">Africa</option>
                <option value="Europe">Europe</option>
                <option value="Americas">Americas</option>
              </select>
            </div>
            <div class="form-group"><label>Years in machinery industry</label><input name="experience" type="text" placeholder="e.g. 5+ years"></div>
          </div>
          <div class="form-group"><label>After-sales &amp; spare parts capacity</label><input name="service_cap" type="text" placeholder="Service engineers, warehouse area, fleet"></div>
        </div>

        <!-- Step 4: Cooperation plan -->
        <div class="wizard-card">
          <div class="wizard-card__head">
            <span class="wizard-num">4</span>
            <div>
              <h2>Cooperation details</h2>
              <p>Share target equipment lines and annual plan</p>
            </div>
          </div>
          <div class="form-group"><label>Additional notes *</label><textarea name="notes" rows="3" placeholder="Interested product series, expected annual sales volume, existing clients" required data-step="4"></textarea></div>
          <button type="submit" class="mhd__cta">Submit dealer application</button>
          <p class="form-feedback" id="dealerFeedback" role="status"></p>
        </div>
      </form>

      <!-- Regional offices strip -->
      <div class="offices-grid">
        <div class="info-panel"><h3>China HQ</h3><p><?= e($SITE['contact']['address']) ?></p></div>
        <div class="info-panel"><h3>CIS Hub</h3><p>Regional sales, commissioning, and wear-parts dispatch across Kazakhstan &amp; Russia.</p></div>
        <div class="info-panel"><h3>Middle East &amp; South Asia</h3><p>Official representatives serving UAE, India, and neighboring aggregate markets.</p></div>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('dealerWizardForm');
  const bar = document.getElementById('wizardBarFill');
  const text = document.getElementById('wizardProgressText');
  const hint = document.getElementById('wizardStepHint');
  const hints = ['Company basic information', 'Contact representative', 'Region & service capability', 'Cooperation plan', 'Ready to submit'];

  function updateProgress() {
    let done = 0;
    for (let s = 1; s <= 4; s++) {
      const fields = [...form.querySelectorAll(`[data-step="${s}"]`)];
      if (fields.length && fields.every(f => f.value.trim() !== '')) done++;
    }
    text.textContent = `Completed ${done} / 4`;
    bar.style.width = `${(done / 4) * 100}%`;
    hint.textContent = hints[done];
  }
  form.addEventListener('input', updateProgress);
  form.addEventListener('change', updateProgress);

  form.addEventListener('submit', async e => {
    e.preventDefault();
    const fb = document.getElementById('dealerFeedback');
    const res = await fetch('api/dealer.php', { method: 'POST', body: new FormData(form) });
    const data = await res.json();
    fb.textContent = data.ok ? data.message : (data.error || 'Submission failed');
    fb.className = 'form-feedback ' + (data.ok ? 'is-ok' : 'is-err');
    if (data.ok) { form.reset(); updateProgress(); }
  });
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
