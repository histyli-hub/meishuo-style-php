<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/data/catalog.php';

$id = trim((string)($_GET['id'] ?? 'crawler-01'));
$product = null;
foreach ($PRODUCTS as $p) {
    if (($p['id'] ?? '') === $id) {
        $product = $p;
        break;
    }
}
if (!$product) {
    $product = $PRODUCTS[0] ?? ['id' => 'crawler-01', 'cat' => 'crawler', 'title' => 'Tracked jaw crushers, MJ series', 'image' => 'assets/images/site/hero/hero-quarry.webp'];
}

$detailsAll = $CMS['product_details'] ?? [];
$detail = $detailsAll[$product['id']] ?? null;

$catLabel = $CATEGORIES[$product['cat']] ?? 'Equipment';
$pageTitle = $product['title'] . ' | ' . $SITE['brand'];
$activeNav = 'catalog';

$bannerImg = $detail['banner'] ?? $product['image'];
$introText = $detail['intro_en'] ?? ('Engineered by ' . $SITE['brand'] . ' for continuous heavy-duty quarry, mining, and construction recycling operations. Contact our engineering team for full configuration drawings, foundation notes, and capacity calculations matched to your material.');

$related = array_values(array_filter(
    $PRODUCTS,
    fn($x) => ($x['cat'] ?? '') === ($product['cat'] ?? '') && ($x['id'] ?? '') !== $product['id']
));

require __DIR__ . '/includes/header.php';
?>

<!-- Panoramic Series Hero Banner (exact mj-2 layout) -->
<section class="series-banner" style="background-image:url('<?= e($bannerImg) ?>');">
  <div class="series-banner__overlay" aria-hidden="true"></div>
  <div class="site-container series-banner__inner">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="index.php">Home</a>
      <span>/</span>
      <a href="catalog.php?cat=<?= e($product['cat']) ?>"><?= e($catLabel) ?></a>
      <span>/</span>
      <span><?= e($product['title']) ?></span>
    </nav>
    <h1 class="series-banner__title"><?= e($product['title']) ?></h1>
  </div>
</section>

<!-- Series Introduction Paragraph -->
<section class="series-intro">
  <div class="site-container">
    <p class="series-intro__text"><?= e($introText) ?></p>
  </div>
</section>

<?php if ($detail && !empty($detail['models'])): ?>
  <!-- 3-Column Model Specifications Grid (exact mj-2 9-model showcase) -->
  <section class="models-sec">
    <div class="site-container">
      <div class="models-grid">
        <?php foreach ($detail['models'] as $m): ?>
          <?php $sp = $m['specs'] ?? []; ?>
          <article class="model-card">
            <div class="model-card__img">
              <img src="<?= e($m['image']) ?>" alt="<?= e($m['name']) ?>" loading="lazy">
            </div>
            <div class="model-card__body">
              <h3 class="model-card__title"><?= e($m['name']) ?></h3>
              <dl class="model-specs">
                <div><dt>Capacity, t/h</dt><dd><?= e($sp['capacity'] ?? '-') ?></dd></div>
                <div><dt>Operating weight, t</dt><dd><?= e($sp['weight'] ?? '-') ?></dd></div>
                <div><dt>Max feed size, mm</dt><dd><?= e($sp['feed'] ?? '-') ?></dd></div>
                <div><dt>Crusher motor power, kW</dt><dd><?= e($sp['motor'] ?? '-') ?></dd></div>
                <div><dt>Diesel power, kW</dt><dd><?= e($sp['diesel'] ?? '-') ?></dd></div>
                <div><dt>Installed power, kW</dt><dd><?= e($sp['installed'] ?? '-') ?></dd></div>
              </dl>
              <div class="model-card__actions">
                <button type="button" class="model-link-btn" data-open-modal="quote" data-prefill="<?= e($m['name'] . ' specification request') ?>">Read more...</button>
                <button type="button" class="mhd__cta btn-sm" data-open-modal="quote" data-prefill="Order <?= e($m['name']) ?>">Order</button>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php else: ?>
  <!-- Standard Series Showcase for other equipment lines -->
  <section class="models-sec">
    <div class="site-container split-grid">
      <div class="series-feature-img">
        <img src="<?= e($product['image']) ?>" alt="<?= e($product['title']) ?>">
      </div>
      <div class="info-panel">
        <h2 style="margin-top:0;">Technical highlights</h2>
        <ul class="clean-list">
          <li>Heavy-duty structural frame built for quarry &amp; mining shifts</li>
          <li>High-efficiency hydraulic &amp; electrical drive protection</li>
          <li>Quick transport mobilization and simplified maintenance access</li>
          <li>Full commissioning, spare parts, and operator training support</li>
        </ul>
        <div style="margin-top:22px;display:flex;gap:10px;flex-wrap:wrap;">
          <button type="button" class="mhd__cta" data-open-modal="quote" data-prefill="<?= e($product['title']) ?>">Request full datasheet &amp; quote</button>
          <a class="mtrust__btn mtrust__btn--ghost" href="catalog.php?cat=<?= e($product['cat']) ?>">Back to category</a>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php if ($detail && !empty($detail['diagram'])): ?>
  <!-- Working Principle Diagram (exact mj-2 section) -->
  <section class="diagram-sec">
    <div class="site-container">
      <h2 class="range-sec__title">Working principle diagram</h2>
      <div class="diagram-frame">
        <img src="<?= e($detail['diagram']) ?>" alt="<?= e($product['title']) ?> working diagram" loading="lazy">
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- Related Equipment in Same Category -->
<?php if (!empty($related)): ?>
  <section class="section section-white">
    <div class="site-container">
      <h2 class="range-sec__title">Related equipment</h2>
      <div class="prod-row prod-row--4">
        <?php foreach (array_slice($related, 0, 4) as $rel): ?>
          <a class="mcard" href="product.php?id=<?= e($rel['id']) ?>">
            <div class="mcard__img"><img src="<?= e($rel['image']) ?>" alt="<?= e($rel['title']) ?>" loading="lazy"></div>
            <h4 class="mcard__title"><?= e($rel['title']) ?></h4>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- Gold Conversion Band -->
<section class="cta-band">
  <div class="site-container cta-band-inner">
    <div>
      <h2 class="cta-title">Need exact pricing or configuration for <?= e($product['title']) ?>?</h2>
      <p class="cta-copy">Send your rock type, target t/h capacity, and site requirements to receive a tailored proposal.</p>
    </div>
    <button class="btn btn-dark" type="button" data-open-modal="quote" data-prefill="<?= e($product['title']) ?>">Get a quote</button>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
