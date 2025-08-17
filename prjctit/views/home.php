<section class="hero" data-reveal>
  <div class="hero-grid">
    <div>
      <h1 class="hero-title">Elevate your everyday with premium products</h1>
      <p class="hero-subtitle">Curated collections across Tech Artifacts, Neo Home, Fitness Pro, Luxe Fashion, and Soundscapes. Designed for those who value craft and performance.</p>
      <a class="cta" href="index.php?p=category">Shop Collections →</a>
    </div>
    <div class="card" style="padding:20px; min-height:300px; display:grid; place-items:center;">
      <img src="https://images.unsplash.com/photo-1585386959984-a41552231664?q=80&w=1200&auto=format&fit=crop" alt="Hero" style="border-radius:12px; box-shadow: var(--shadow);">
    </div>
  </div>
</section>

<section style="margin-top:40px;" data-reveal>
  <h2 style="margin:0 0 14px;">Featured Categories</h2>
  <div class="category-grid">
    <?php $cats = [
      ['Neo Home', 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?q=80&w=1200&auto=format&fit=crop'],
      ['Tech Artifacts', 'https://images.unsplash.com/photo-1518779578993-ec3579fee39f?q=80&w=1200&auto=format&fit=crop'],
      ['Luxe Fashion', 'https://images.unsplash.com/photo-1520975930018-c6ad221c8b28?q=80&w=1200&auto=format&fit=crop'],
      ['Soundscapes', 'https://images.unsplash.com/photo-1483412033650-1015ddeb83d1?q=80&w=1200&auto=format&fit=crop']
    ]; foreach ($cats as $c): ?>
      <a class="card category-card" href="index.php?p=category" aria-label="Explore <?= sanitize_output($c[0]) ?>">
        <img src="<?= $c[1] ?>" alt="<?= sanitize_output($c[0]) ?>">
        <div style="position:absolute; left:12px; bottom:12px; background: rgba(0,0,0,.45); padding:8px 10px; border-radius:10px; backdrop-filter: blur(6px);">
          <strong><?= sanitize_output($c[0]) ?></strong>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<?php $featured = function_exists('get_products') ? get_products(null, 8) : []; ?>
<section style="margin-top:40px;" data-reveal>
  <h2 style="margin:0 0 14px;">Trending Products</h2>
  <div class="product-grid">
    <?php if ($featured): foreach ($featured as $p): ?>
      <a href="index.php?p=product&id=<?= (int)$p['id'] ?>" class="card product-card">
        <img src="<?= sanitize_output($p['image_url'] ?? 'https://picsum.photos/seed/fallback/600/450') ?>" alt="<?= sanitize_output($p['title']) ?>">
        <div class="product-info">
          <div class="product-title"><?= sanitize_output($p['title']) ?></div>
          <div class="rating">⭐ <?= number_format((float)($p['rating'] ?? 5), 1) ?></div>
          <div class="product-price">$<?= number_format((float)$p['price'], 2) ?></div>
          <button class="add-to-cart" onclick='Cart.add({ id: <?= (int)$p['id'] ?>, title: "<?= sanitize_output($p['title']) ?>", price: <?= (float)$p['price'] ?>, image: "<?= sanitize_output($p['image_url'] ?? '') ?>" })'>Add to Cart</button>
        </div>
      </a>
    <?php endforeach; else: for ($i=1; $i<=8; $i++): ?>
      <div class="card product-card">
        <img src="https://picsum.photos/seed/p<?= $i ?>/600/450" alt="Product <?= $i ?>">
        <div class="product-info">
          <div class="product-title">Aurora Item <?= $i ?></div>
          <div class="rating">★★★★★</div>
          <div class="product-price">$<?= 49 + $i ?></div>
          <button class="add-to-cart" onclick='Cart.add({ id: <?= $i ?>, title: "Aurora Item <?= $i ?>", price: <?= 49 + $i ?>, image: "https://picsum.photos/seed/p<?= $i ?>/600/450" })'>Add to Cart</button>
        </div>
      </div>
    <?php endfor; endif; ?>
  </div>
</section>


