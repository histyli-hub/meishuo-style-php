<?php
if (!isset($SITE)) {
    require_once __DIR__ . '/../config/site.php';
}
$pageTitle = $pageTitle ?? ($SITE['brand'] . ' crushing and screening complexes');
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
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<!-- Exact 2-tier Header (.mhd) matching midas-minerals.com -->
<header class="mhd" id="siteHeader">
  <!-- Tier 1: Solid Black Bar (#0b0b0b) -->
  <div class="mhd__inner">
    <div class="mhd__brand">
      <a class="mhd__logo" href="index.php" aria-label="<?= e($SITE['brand']) ?> Home">
        <img src="assets/images/logo-meishuo.png" alt="<?= e($SITE['brand']) ?>">
      </a>
      <p class="mhd__tagline"><?= e($SITE['tagline']) ?></p>
    </div>

    <div class="mhd__actions">
      <form class="mhd__search" action="catalog.php" method="get" role="search" id="headerSearch">
        <input type="search" name="q" placeholder="Search equipment..." aria-label="Search equipment">
        <button type="submit" aria-label="Search">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5" stroke-linecap="round"/>
          </svg>
        </button>
      </form>

      <div class="mhd__lang mhd__lang-mobile">
        <button class="lang-btn" type="button" data-lang-toggle aria-expanded="false" aria-haspopup="listbox">
          <span class="lang-code">EN</span>
        </button>
      </div>

      <button class="mhd__cta" type="button" data-open-modal="quote">Get a quote</button>

      <button class="mhd__burger" id="mobileToggle" type="button" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>

  <!-- Tier 2: Solid Gold Gradient Navigation Bar -->
  <nav class="mhd__nav" id="mainNav" aria-label="Primary navigation">
    <div class="mhd__nav-inner">
      <ul class="mhd__menu">
        <?php foreach ($SITE['nav'] as $item): ?>
          <?php $hasChildren = !empty($item['children']); ?>
          <li class="mhd__item<?= $hasChildren ? ' has-sub' : '' ?><?= $activeNav === $item['key'] ? ' is-active' : '' ?>">
            <div class="mhd__row">
              <a class="mhd__link" href="<?= e($item['href']) ?>">
                <?= e($item['label']) ?>
                <?php if ($hasChildren): ?>
                  <svg class="mhd__caret-icon" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true">
                    <path d="M2.5 4.5L6 8L9.5 4.5" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round"/>
                  </svg>
                <?php endif; ?>
              </a>
            </div>
            <?php if ($hasChildren): ?>
              <div class="mhd__sub">
                <?php foreach ($item['children'] as $child): ?>
                  <a class="mhd__sublink" href="<?= e($child['href']) ?>"><?= e($child['label']) ?></a>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="mhd__nav-lang">
        <div class="lang-switch">
          <button class="lang-btn" type="button" id="langBtn" aria-expanded="false" aria-haspopup="listbox">
            <span id="currentLang">EN</span>
            <svg width="10" height="10" viewBox="0 0 12 12" aria-hidden="true">
              <path d="M2.5 4.5L6 8L9.5 4.5" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round"/>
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
  </nav>
</header>
<div class="mhd-spacer" aria-hidden="true"></div>
<main>
