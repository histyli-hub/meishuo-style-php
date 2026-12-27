<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/data/catalog.php';

$pageTitle = $SITE['brand'] . ' crushing and screening complexes';
$activeNav = 'home';

// Group real 31 product cards by category in exact original order
$grouped = [];
foreach ($CATEGORIES as $slug => $label) {
    if ($slug === 'all') continue;
    $grouped[$slug] = ['label' => $label, 'items' => []];
}
foreach ($PRODUCTS as $item) {
    $cat = $item['cat'] ?? 'special';
    if (isset($grouped[$cat])) {
        $grouped[$cat]['items'][] = $item;
    }
}

require __DIR__ . '/includes/header.php';
?>

<!-- Section 0: Exact Full-Width Hero (image-259.webp + right-aligned Rubik headline) -->
<section class="hero-stage" style="background-image:url('<?= e($SITE['hero_image']) ?>');" aria-label="Hero">
  <div class="hero-stage__overlay" aria-hidden="true"></div>
  <div class="hero-stage__inner">
    <div class="hero-stage__spacer" aria-hidden="true"></div>
    <div class="hero-stage__text">
      <h1 class="hero-stage__title"><?= e($SITE['hero_title']) ?></h1>
      <p class="hero-stage__sub"><?= e($SITE['hero_copy']) ?></p>
    </div>
  </div>
</section>

<!-- Section 1: Welcome to the world of MEISHUO -->
<section class="welcome-sec"<?= $RECT_BG ? ' style="background-image:url(\'' . e($RECT_BG) . '\');"' : '' ?>>
  <div class="site-container welcome-sec__inner">
    <h2 class="welcome-sec__title"><?= e($SITE['intro_heading']) ?></h2>
    <h3 class="welcome-sec__sub"><?= e($SITE['intro_sub']) ?></h3>
    <p class="welcome-sec__text"><?= e($SITE['intro_text']) ?></p>
  </div>
</section>

<!-- Sections 2–7: Exact Product Range (All 31 Real Cards across 6 Categories) -->
<section class="range-sec" id="catalogue">
  <div class="site-container">
    <h2 class="range-sec__title">Product range</h2>

    <?php foreach ($grouped as $slug => $group): ?>
      <?php
        $items = $group['items'];
        $cnt = count($items);
        if ($cnt === 0) continue;
      ?>
      <div class="cat-group" id="cat-<?= e($slug) ?>">
        <h3 class="cat-group__title"><?= e($group['label']) ?></h3>

        <?php if ($slug === 'crawler' && $cnt === 10): ?>
          <!-- Exact 4 + 2 + 4 row rhythm matching midas-minerals.com -->
          <div class="prod-row prod-row--4">
            <?php foreach (array_slice($items, 0, 4) as $item): ?>
              <article class="mcard" data-open-modal="quote" data-prefill="<?= e($item['title']) ?>">
                <div class="mcard__img"><img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>" loading="lazy"></div>
                <h4 class="mcard__title"><?= e($item['title']) ?></h4>
              </article>
            <?php endforeach; ?>
          </div>
          <div class="prod-row prod-row--2">
            <?php foreach (array_slice($items, 4, 2) as $item): ?>
              <article class="mcard mcard--wide" data-open-modal="quote" data-prefill="<?= e($item['title']) ?>">
                <div class="mcard__img"><img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>" loading="lazy"></div>
                <h4 class="mcard__title"><?= e($item['title']) ?></h4>
              </article>
            <?php endforeach; ?>
          </div>
          <div class="prod-row prod-row--4">
            <?php foreach (array_slice($items, 6, 4) as $item): ?>
              <article class="mcard" data-open-modal="quote" data-prefill="<?= e($item['title']) ?>">
                <div class="mcard__img"><img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>" loading="lazy"></div>
                <h4 class="mcard__title"><?= e($item['title']) ?></h4>
              </article>
            <?php endforeach; ?>
          </div>

        <?php elseif ($slug === 'modular' && $cnt === 7): ?>
          <!-- 4 + 3 row rhythm -->
          <div class="prod-row prod-row--4">
            <?php foreach (array_slice($items, 0, 4) as $item): ?>
              <article class="mcard" data-open-modal="quote" data-prefill="<?= e($item['title']) ?>">
                <div class="mcard__img"><img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>" loading="lazy"></div>
                <h4 class="mcard__title"><?= e($item['title']) ?></h4>
              </article>
            <?php endforeach; ?>
          </div>
          <div class="prod-row prod-row--3">
            <?php foreach (array_slice($items, 4, 3) as $item): ?>
              <article class="mcard" data-open-modal="quote" data-prefill="<?= e($item['title']) ?>">
                <div class="mcard__img"><img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>" loading="lazy"></div>
                <h4 class="mcard__title"><?= e($item['title']) ?></h4>
              </article>
            <?php endforeach; ?>
          </div>

        <?php elseif ($cnt === 1): ?>
          <div class="prod-row prod-row--single">
            <?php $item = $items[0]; ?>
            <article class="mcard mcard--single" data-open-modal="quote" data-prefill="<?= e($item['title']) ?>">
              <div class="mcard__img"><img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>" loading="lazy"></div>
              <h4 class="mcard__title"><?= e($item['title']) ?></h4>
            </article>
          </div>

        <?php else: ?>
          <div class="prod-row prod-row--3">
            <?php foreach ($items as $item): ?>
              <article class="mcard" data-open-modal="quote" data-prefill="<?= e($item['title']) ?>">
                <div class="mcard__img"><img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>" loading="lazy"></div>
                <h4 class="mcard__title"><?= e($item['title']) ?></h4>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- News Section (6 Real News Cards with Real Photos) -->
<section class="news-sec" id="news">
  <div class="site-container">
    <h2 class="range-sec__title">News</h2>
    <div class="mnews-grid">
      <?php foreach ($NEWS as $post): ?>
        <article class="mnews-card">
          <?php if (!empty($post['image'])): ?>
            <div class="mnews-card__img">
              <img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" loading="lazy">
            </div>
          <?php endif; ?>
          <div class="mnews-card__body">
            <span class="mnews-card__date"><?= e($post['date']) ?></span>
            <h3 class="mnews-card__title"><?= e($post['title']) ?></h3>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Section 8: Exact .mtrust ("Trusted by customers" + 4 Gold Stats + 6 Pillars + 3 Photos + 32 Clients Marquee + 20 Partners Marquee) -->
<section class="mtrust" id="strengths">
  <div class="mtrust__head">
    <h2>Trusted by customers</h2>
    <p><?= e($SITE['brand']) ?> is a crushing and screening equipment manufacturer with in-house engineering and service support.</p>
  </div>

  <div class="mtrust__stats">
    <?php foreach ($STATS as $st): ?>
      <div class="mtrust__stat">
        <strong><?= e($st['num']) ?></strong>
        <span><?= e($st['label']) ?></span>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="mtrust__grid">
    <?php foreach ($STRENGTHS as $pillar): ?>
      <article class="mtrust__card">
        <h3><?= e($pillar['title']) ?></h3>
        <p><?= e($pillar['text']) ?></p>
      </article>
    <?php endforeach; ?>
  </div>

  <?php if (!empty($TRUSTED_PHOTOS)): ?>
    <div class="mtrust__photos">
      <?php foreach ($TRUSTED_PHOTOS as $tp): ?>
        <img src="<?= e($tp) ?>" alt="Trusted by customers" loading="lazy">
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($CLIENTS)): ?>
    <div class="mtrust__brands">
      <h3 class="mtrust__brands-title">Our clients</h3>
      <div class="mtrust__marquee">
        <div class="mtrust__track">
          <?php foreach (array_merge($CLIENTS, $CLIENTS) as $logo): ?>
            <img src="<?= e($logo) ?>" alt="<?= e($SITE['brand']) ?> client" loading="lazy">
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <?php if (!empty($PARTNERS)): ?>
    <div class="mtrust__brands">
      <h3 class="mtrust__brands-title">Partners &amp; suppliers</h3>
      <div class="mtrust__marquee">
        <div class="mtrust__track mtrust__track--partners">
          <?php foreach (array_merge($PARTNERS, $PARTNERS) as $logo): ?>
            <img src="<?= e($logo) ?>" alt="<?= e($SITE['brand']) ?> partner" loading="lazy">
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <div class="mtrust__actions">
    <button type="button" class="mtrust__btn" data-open-modal="quote">Get a quote</button>
    <a class="mtrust__btn mtrust__btn--ghost" href="catalog.php">Open full catalogue</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
