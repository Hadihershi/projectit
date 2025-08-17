<?php $id = (int)($_GET['id'] ?? 1); $dbProduct = function_exists('get_product_by_id') ? get_product_by_id($id) : null; ?>
<section class="grid-2" style="margin-top:24px; gap:28px;">
  <div class="card" style="padding:16px;" data-reveal>
    <div class="zoom" data-zoom style="border-radius:12px; overflow:hidden;">
      <img src="<?= sanitize_output($dbProduct['image_url'] ?? "https://picsum.photos/seed/pd{$id}/1200/900") ?>" alt="Product image" style="border-radius:12px;">
    </div>
    <div style="display:flex; gap:10px; margin-top:10px;">
      <?php for ($i=1;$i<=4;$i++): ?>
        <img src="https://picsum.photos/seed/pd<?= $id + $i ?>/300/220" alt="Thumb <?= $i ?>" style="border-radius:10px; opacity:.9;">
      <?php endfor; ?>
    </div>
  </div>
  <div data-reveal>
    <h1 class="hero-title" style="font-size:36px;"><?= sanitize_output($dbProduct['title'] ?? "Aurora Prime {$id}") ?></h1>
    <div class="rating">⭐ <?= number_format((float)($dbProduct['rating'] ?? 5), 1) ?> • 124 reviews</div>
    <div class="product-price" style="font-size:24px; margin:6px 0 12px;">$<?= number_format((float)($dbProduct['price'] ?? (129 + $id)), 2) ?></div>
    <p class="hero-subtitle"><?= sanitize_output($dbProduct['description'] ?? 'Precision engineered with aerospace-grade materials. Includes immersive 3D showcase and micro-animations for delightful interactions.') ?></p>
    <div style="display:flex; gap:10px; margin-top:14px;">
      <button class="add-to-cart" style="max-width:220px;" onclick='Cart.add({ id: <?= $id ?>, title: "<?= sanitize_output($dbProduct['title'] ?? "Aurora Prime {$id}") ?>", price: <?= (float)($dbProduct['price'] ?? (129 + $id)) ?>, image: "<?= sanitize_output($dbProduct['image_url'] ?? "https://picsum.photos/seed/pd{$id}/1200/900") ?>" })'>Add to Cart</button>
      <a class="cta" href="index.php?p=checkout">Buy Now</a>
    </div>
    <div class="card" style="margin-top:18px; padding:14px;">
      <strong>Specifications</strong>
      <ul style="margin:8px 0 0 18px; color: var(--muted);">
        <li>Material: Carbon composite</li>
        <li>Battery: 48h endurance</li>
        <li>Connectivity: Wi‑Fi 6E, BT 5.3</li>
        <li>Warranty: 2 years</li>
      </ul>
    </div>
    <div class="card" style="margin-top:18px; padding:14px;">
      <strong>Related Products</strong>
      <div class="grid-3" style="margin-top:10px;">
        <?php for ($i=1;$i<=3;$i++): ?>
          <a href="index.php?p=product&id=<?= $id + $i ?>" class="card product-card">
            <img src="https://picsum.photos/seed/pr<?= $id + $i ?>/600/450" alt="Related">
            <div class="product-info">
              <div class="product-title">Aurora Lite <?= $id + $i ?></div>
              <div class="product-price">$<?= 89 + $i ?></div>
            </div>
          </a>
        <?php endfor; ?>
      </div>
    </div>
  </div>
</section>


