<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/data/catalog.php';

$pageTitle = $SITE['brand'] . ' | Crushing and screening complexes';
$activeNav = 'home';

// Group products by category to mirror midas-minerals.com vertical category sections
$grouped = [];
foreach ($CATEGORIES as $slug => $label) {
    if ($slug === 'all') continue;
    $grouped[$slug] = [
        'label' => $label,
        'items' => [],
    ];
}
foreach ($PRODUCTS as $item) {
    $cat = $item['cat'] ?? 'special';
    if (isset($grouped[$cat])) {
        $grouped[$cat]['items'][] = $item;
    }
}

require __DIR__ . '/includes/header.php';
?>

<!-- 1. Hero Banner (Light Industrial Framing + Full-width Quarry Showcase) -->
<section class="hero" aria-label="Hero">
  <div class="hero-backdrop" style="background-image: linear-gradient(90deg, rgba(20,23,26,0.88) 0%, rgba(20,23,26,0.62) 48%, rgba(20,23,26,0.22) 100%), url('<?= e($SITE['hero_image']) ?>');" aria-hidden="true"></div>
  <div class="container hero-inner">
    <h1 class="hero-title"><?= e($SITE['hero_title']) ?></h1>
    <p class="hero-copy"><?= e($SITE['hero_copy']) ?></p>
    <div class="hero-cta">
      <a class="btn btn-primary btn-lg" href="#catalogue"><?= e($SITE['hero_cta']) ?></a>
      <button class="btn btn-outline-light btn-lg" type="button" data-open-modal="quote">Get a quote</button>
    </div>
  </div>
</section>

<!-- 2. Welcome / Company Intro Strip (matches midas-minerals.com section a5cfbda) -->
<section class="intro-strip">
  <div class="container intro-grid">
    <div class="intro-left">
      <h2 class="intro-title">Welcome to the world of <?= e($SITE['brand']) ?></h2>
      <p class="intro-sub">Manufacturer of professional crushing and screening equipment</p>
    </div>
    <div class="intro-right">
      <div class="intro-stat">
        <strong>11+</strong>
        <span>Equipment series</span>
      </div>
      <div class="intro-stat">
        <strong>600 t/h</strong>
        <span>Max plant capacity</span>
      </div>
      <div class="intro-stat">
        <strong>4 countries</strong>
        <span>Regional support hubs</span>
      </div>
    </div>
  </div>
</section>

<!-- 3. Product Range — Grouped Category Sections (matches midas-minerals.com e47e188..1b7d62c) -->
<section class="catalogue-wrap" id="catalogue">
  <div class="container">
    <div class="catalogue-header">
      <h2 class="section-title">Product range</h2>
      <p class="section-subtitle">Full-line crushing, screening, washing, and material-handling equipment organized by plant type.</p>
    </div>

    <?php foreach ($grouped as $slug => $group): ?>
      <?php if (empty($group['items'])) continue; ?>
      <div class="category-block" id="cat-<?= e($slug) ?>">
        <div class="category-block-head">
          <h3 class="category-heading"><?= e($group['label']) ?></h3>
          <a class="category-all-link" href="catalog.php?cat=<?= e($slug) ?>">View all &rarr;</a>
        </div>
        <div class="product-grid <?= count($group['items']) === 1 ? 'grid-single' : (count($group['items']) === 2 ? 'grid-2' : 'grid-3') ?>">
          <?php foreach ($group['items'] as $item): ?>
            <article class="product-card">
              <div class="product-media">
                <img src="<?= e($item['image']) ?>" alt="<?= e($item['series'] . ' ' . $item['title']) ?>" loading="lazy">
              </div>
              <div class="product-body">
                <p class="product-meta"><?= e($item['series']) ?> &middot; <?= e($item['capacity']) ?></p>
                <h4 class="product-title"><?= e($item['title']) ?></h4>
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
    <?php endforeach; ?>
  </div>
</section>

<!-- 4. Trusted by Customers (Light #FFFFFF Canvas matching section d839efc) -->
<section class="section section-white" id="strengths">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">Trusted by customers</h2>
      <p class="section-subtitle">Engineered, load-tested, and supported across production facilities and regional service hubs.</p>
    </div>

    <div class="strengths-grid">
      <?php foreach ($STRENGTHS as $pillar): ?>
        <div class="strength-card">
          <span class="strength-bar" aria-hidden="true"></span>
          <h3 class="strength-title"><?= e($pillar['title']) ?></h3>
          <p class="strength-text"><?= e($pillar['text']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. News & Announcements (Light #FAFAFA Canvas) -->
<section class="section section-light-alt" id="news">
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

<!-- 6. Yellow Industrial Conversion Strip -->
<section class="cta-band">
  <div class="container cta-band-inner">
    <div>
      <h2 class="cta-title"><?= e($SITE['cta_title']) ?></h2>
      <p class="cta-copy"><?= e($SITE['cta_copy']) ?></p>
    </div>
    <button class="btn btn-dark btn-lg" type="button" data-open-modal="quote">Get a quote</button>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
