<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/data/catalog.php';
require_once __DIR__ . '/includes/icons.php';

$selectedCat = $_GET['cat'] ?? 'all';
if (!array_key_exists($selectedCat, $CATEGORIES)) {
    $selectedCat = 'all';
}

$pageTitle = 'Catalogue | ' . $SITE['brand'];
$activeNav = 'catalog';

require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1 class="page-title">Equipment catalogue</h1>
    <p class="page-subtitle">Browse mobile crawler units, wheeled crushing stations, modular plants, washing lines, and support systems.</p>
  </div>
</section>

<section class="section section-light">
  <div class="container">
    <div class="filter-tabs" role="tablist" aria-label="Equipment categories">
      <?php foreach ($CATEGORIES as $slug => $label): ?>
        <button
          type="button"
          role="tab"
          class="filter-tab<?= $selectedCat === $slug ? ' is-active' : '' ?>"
          aria-selected="<?= $selectedCat === $slug ? 'true' : 'false' ?>"
          data-filter="<?= e($slug) ?>"
        ><?= e($label) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="product-grid" id="productGrid">
      <?php foreach ($PRODUCTS as $item): ?>
        <?php $hidden = ($selectedCat !== 'all' && $item['cat'] !== $selectedCat); ?>
        <article class="product-card" data-category="<?= e($item['cat']) ?>"<?= $hidden ? ' hidden' : '' ?>>
          <div class="product-media">
            <img src="<?= e($item['image']) ?>" alt="<?= e($item['series'] . ' ' . $item['title']) ?>" loading="lazy">
          </div>
          <div class="product-body">
            <p class="product-meta"><?= e($item['series']) ?> &middot; <?= e($item['capacity']) ?></p>
            <h2 class="product-title"><?= e($item['title']) ?></h2>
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

<section class="cta-band">
  <div class="container cta-band-inner">
    <div>
      <h2 class="cta-title">Need a custom plant configuration?</h2>
      <p class="cta-copy">Our engineers prepare flow-sheet diagrams and capacity calculations based on your rock hardness and gradation goals.</p>
    </div>
    <button class="btn btn-dark btn-lg" type="button" data-open-modal="quote">Consult an engineer</button>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
