<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/data/catalog.php';

session_start();
$memberEmail = $_SESSION['meishuo_member_email'] ?? '';
$member = null;
$usersFile = STORAGE_DIR . '/users.json';
if ($memberEmail && is_file($usersFile)) {
    $all = json_decode((string)file_get_contents($usersFile), true) ?: [];
    $member = $all[$memberEmail] ?? null;
}

$pageTitle = 'Personal Center | ' . $SITE['brand'];
$activeNav = 'account';
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="site-container">
    <h1 class="page-title">Personal Center</h1>
    <p class="page-subtitle">Sign in, register a client account, manage your company profile, and track equipment inquiries.</p>
  </div>
</section>

<section class="section section-light">
  <div class="site-container">
    <?php if ($member): ?>
      <div class="account-grid">
        <aside class="dealer-sidebar">
          <div class="dealer-side-card">
            <h3>My Account</h3>
            <a class="dealer-side-link is-active" href="#profile">Profile info</a>
            <a class="dealer-side-link" href="dealer.php">Become a dealer</a>
            <a class="dealer-side-link" href="catalog.php">Browse equipment</a>
            <button type="button" class="dealer-side-link" id="memberLogoutBtn">Sign out</button>
          </div>
        </aside>

        <div class="account-card" id="profile">
          <h2>Profile information</h2>
          <p class="muted-note">Signed in as <strong><?= e($member['email']) ?></strong></p>
          <form id="profileForm" class="inquiry-form">
            <input type="hidden" name="action" value="update_profile">
            <div class="form-row">
              <div class="form-group"><label>Full name</label><input name="name" value="<?= e($member['name'] ?? '') ?>" required></div>
              <div class="form-group"><label>Phone / WhatsApp</label><input name="phone" value="<?= e($member['phone'] ?? '') ?>"></div>
            </div>
            <div class="form-row">
              <div class="form-group"><label>Company</label><input name="company" value="<?= e($member['company'] ?? '') ?>"></div>
              <div class="form-group"><label>Country / Region</label><input name="country" value="<?= e($member['country'] ?? '') ?>"></div>
            </div>
            <button type="submit" class="mhd__cta">Save changes</button>
            <p class="form-feedback" id="profileFeedback" role="status"></p>
          </form>
        </div>
      </div>
    <?php else: ?>
      <div class="auth-tabs" role="tablist">
        <button type="button" class="filter-tab is-active" data-auth-tab="login">Sign in</button>
        <button type="button" class="filter-tab" data-auth-tab="register">Create account</button>
      </div>

      <div class="auth-panel is-active" id="auth-login">
        <form class="account-card inquiry-form" id="memberLoginForm">
          <h2>Sign in to <?= e($SITE['brand']) ?></h2>
          <input type="hidden" name="action" value="login">
          <div class="form-group"><label>Email *</label><input name="email" type="email" placeholder="name@company.com" required></div>
          <div class="form-group"><label>Password *</label><input name="password" type="password" placeholder="Enter your password" required></div>
          <button type="submit" class="mhd__cta btn-block">Sign in</button>
          <p class="form-feedback" role="status"></p>
        </form>
      </div>

      <div class="auth-panel" id="auth-register">
        <form class="account-card inquiry-form" id="memberRegisterForm">
          <h2>Register client account</h2>
          <input type="hidden" name="action" value="register">
          <div class="form-row">
            <div class="form-group"><label>Full name *</label><input name="name" type="text" placeholder="Your name" required></div>
            <div class="form-group"><label>Phone / WhatsApp *</label><input name="phone" type="tel" placeholder="+86 / +7 / international" required></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Company</label><input name="company" type="text" placeholder="Company name"></div>
            <div class="form-group"><label>Country *</label><input name="country" type="text" placeholder="RU / KZ / AE / CN ..." required></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label>Email *</label><input name="email" type="email" placeholder="name@company.com" required></div>
            <div class="form-group"><label>Password (6+ chars) *</label><input name="password" type="password" minlength="6" placeholder="Create password" required></div>
          </div>
          <button type="submit" class="mhd__cta btn-block">Register account</button>
          <p class="form-feedback" role="status"></p>
        </form>
      </div>
    <?php endif; ?>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-auth-tab]').forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.authTab;
      document.querySelectorAll('[data-auth-tab]').forEach(b => b.classList.toggle('is-active', b === btn));
      document.querySelectorAll('.auth-panel').forEach(p => p.classList.toggle('is-active', p.id === `auth-${target}`));
    });
  });

  ['memberLoginForm', 'memberRegisterForm', 'profileForm'].forEach(id => {
    const form = document.getElementById(id);
    if (!form) return;
    form.addEventListener('submit', async e => {
      e.preventDefault();
      const fb = form.querySelector('.form-feedback');
      const res = await fetch('api/auth.php', { method: 'POST', body: new FormData(form) });
      const data = await res.json();
      if (fb) {
        fb.textContent = data.ok ? data.message : (data.error || 'Error');
        fb.className = 'form-feedback ' + (data.ok ? 'is-ok' : 'is-err');
      }
      if (data.ok && id !== 'profileForm') setTimeout(() => location.reload(), 600);
    });
  });

  document.getElementById('memberLogoutBtn')?.addEventListener('click', async () => {
    const fd = new FormData();
    fd.append('action', 'logout');
    await fetch('api/auth.php', { method: 'POST', body: fd });
    location.reload();
  });
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
