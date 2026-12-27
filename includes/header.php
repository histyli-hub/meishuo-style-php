<?php
if (!isset($SITE)) {
    require_once __DIR__ . '/../config/site.php';
}
$pageTitle = $pageTitle ?? ($SITE['brand'] . ' | Crushing and screening complexes');
$activeNav = $activeNav ?? 'home';
?>
<!DOCTYPE html>
<html lang="<?= e($SITE['lang']) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($SITE['description']) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Rubik:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<!-- Slim Dark Utility Topbar -->
<div class="topbar">
  <div class="container topbar-inner">
    <div class="topbar-info">
      <a href="tel:<?= e($SITE['contact']['phone_hr']) ?>"><?= e($SITE['contact']['phone']) ?></a>
      <span class="topbar-sep" aria-hidden="true">|</span>
      <a href="mailto:<?= e($SITE['contact']['email']) ?>"><?= e($SITE['contact']['email']) ?></a>
    </div>
    <div class="topbar-right">
      <div class="lang-switch">
        <button class="lang-btn" type="button" id="langBtn" aria-expanded="false" aria-haspopup="listbox">
          <span id="currentLang">EN</span>
          <svg width="10" height="10" viewBox="0 0 12 12" aria-hidden="true">
            <path d="M2.5 4.5L6 8L9.5 4.5" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round"/>
          </svg>
        </button>
        <ul class="lang-menu" id="langMenu" role="listbox">
          <?php foreach ($SITE['languages'] as $lang): ?>
            <li><button type="button" data-lang="<?= e($lang['label']) ?>"><?= e($lang['label']) ?> &middot; <?= e($lang['name']) ?></button></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Crisp White Main Navigation Header -->
<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <a class="brand" href="index.php" aria-label="<?= e($SITE['brand']) ?> Home">
      <img class="brand-logo" src="assets/images/logo-meishuo.png" alt="<?= e($SITE['brand']) ?>">
    </a>

    <nav class="main-nav" id="mainNav" aria-label="Primary navigation">
      <ul class="nav-list">
        <?php foreach ($SITE['nav'] as $item): ?>
          <?php $hasChildren = !empty($item['children']); ?>
          <li class="nav-item<?= $hasChildren ? ' has-dropdown' : '' ?><?= $activeNav === $item['key'] ? ' is-active' : '' ?>">
            <a class="nav-link" href="<?= e($item['href']) ?>">
              <?= e($item['label']) ?>
              <?php if ($hasChildren): ?>
                <svg class="chevron" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true">
                  <path d="M2.5 4.5L6 8L9.5 4.5" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round"/>
                </svg>
              <?php endif; ?>
            </a>
            <?php if ($hasChildren): ?>
              <ul class="dropdown-menu">
                <?php foreach ($item['children'] as $child): ?>
                  <li><a href="<?= e($child['href']) ?>"><?= e($child['label']) ?></a></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="header-actions">
      <button class="btn btn-primary btn-header" type="button" data-open-modal="quote">Get a quote</button>
      <button class="mobile-toggle" id="mobileToggle" type="button" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
<main>
