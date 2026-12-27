<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/data/catalog.php';
require_once __DIR__ . '/includes/icons.php';

$pageTitle = $SITE['brand'] . ' | Crushing and screening complexes';
$activeNav = 'home';

require __DIR__ . '/includes/header.php';
?>

<!-- Full-bleed Industrial Hero -->
<section class="hero" aria-label="Hero">
  <div class="hero-backdrop" aria-hidden="true"></div>
  <div class="container hero-inner">
    <h1 class="hero-title">Innovative crushing and screening technologies</h1>
    <p class="hero-copy">Professional mobile, wheeled, and modular plants engineered for high-output mining, aggregates, and recycling operations.</p>
    <div class="hero-cta">
      <a class="btn btn-primary btn-lg" href="catalog.php">Explore product range</a>
    </div>
  </div>
</section>

<!-- Product Range with Category Tabs -->
<section class="section section-light" id="catalogue">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">Product range</h2>
      <p class="section-subtitle">Full-line crushing, screening, washing, and material-handling equipment designed for continuous quarry duty.</p>
    </div>

    <div class="filter-tabs" role="tablist" aria-label="Equipment categories">
      <?php foreach ($CATEGORIES as $slug => $label): ?>
        <button
          type="button"
          role="tab"
          class="filter-tab<?= $slug === 'all' ? ' is-active' : '' ?>"
          aria-selected="<?= $slug === 'all' ? 'true' : 'false' ?>"
          data-filter="<?= e($slug) ?>"
        ><?= e($label) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="product-grid" id="productGrid">
      <?php foreach ($PRODUCTS as $item): ?>
        <article class="product-card" data-category="<?= e($item['cat']) ?>">
          <div class="product-media">
            <img src="<?= e($item['image']) ?>" alt="<?= e($item['series'] . ' ' . $item['title']) ?>" loading="lazy">
          </div>
          <div class="product-body">
            <p class="product-meta"><?= e($item['series']) ?> &middot; <?= e($item['capacity']) ?></p>
            <h3 class="product-title"><?= e($item['title']) ?></h3>
            <p class="product-summary"><?= e($item['summary']) ?></p>
            <button
              type="button"
              class="product-action"
              data-open-modal="quote"
              data-prefill="<?= e($item['series'] . ' - ' . $item['title']) ?>"
            >Request specs &amp; quote &rarr;</button>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Trusted by Customers / Key Strengths -->
<section class="section section-dark" id="strengths">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">Trusted by customers</h2>
      <p class="section-subtitle">Engineered, load-tested, and supported across production facilities and regional service hubs.</p>
    </div>

    <div class="strengths-grid">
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

<!-- News & Announcements -->
<section class="section section-surface" id="news">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">News and updates</h2>
      <p class="section-subtitle">Recent plant commissionings, technical guides, and exhibition highlights.</p>
    </div>

    <div class="news-grid">
      <?php foreach ($NEWS as $post): ?>
        <article class="news-card">
          <p class="news-date"><?= e($post['date']) ?></p>
          <h3 class="news-title"><?= e($post['title']) ?></h3>
          <p class="news-excerpt"><?= e($post['excerpt']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Final Conversion Band -->
<section class="cta-band">
  <div class="container cta-band-inner">
    <div>
      <h2 class="cta-title">Planning a crushing or screening line?</h2>
      <p class="cta-copy">Send your feed material, target capacity, and site requirements to receive a tailored equipment layout.</p>
    </div>
    <button class="btn btn-dark btn-lg" type="button" data-open-modal="quote">Get a quote</button>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
