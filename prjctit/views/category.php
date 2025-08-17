<?php
$category = $_GET['c'] ?? 'Neo Home';
?>
<section style="margin-top:24px;" data-reveal>
  <h1 style="margin:0 0 8px;">Category: <?= sanitize_output($category) ?></h1>
  <p class="hero-subtitle">Discover curation from our <?= sanitize_output($category) ?> collection.</p>
</section>

<section style="margin-top:20px;">
  <div class="product-grid">
    <?php for ($i=1; $i<=12; $i++): ?>
      <a href="index.php?p=product&id=<?= $i ?>" class="card product-card" aria-label="View product">
        <img src="https://picsum.photos/seed/c<?= $i ?>/600/450" alt="Product <?= $i ?>">
        <div class="product-info">
          <div class="product-title"><?= sanitize_output($category) ?> Item <?= $i ?></div>
          <div class="rating">★★★★☆</div>
          <div class="product-price">$<?= 59 + $i ?></div>
        </div>
      </a>
    <?php endfor; ?>
  </div>
</section>


