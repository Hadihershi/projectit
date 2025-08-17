<?php require_once __DIR__ . '/../../core/auth.php'; require_once __DIR__ . '/../../core/catalog.php'; require_admin(); ?>
<section style="margin-top:24px;" data-reveal>
  <h1>Manage Products</h1>
  <div class="grid-2" style="align-items:start;">
    <form class="card" style="padding:14px;" method="post" action="index.php?p=admin_product_create">
      <input type="hidden" name="csrf" value="<?= csrf_token(); ?>" />
      <h3>Create Product</h3>
      <select name="category_id" style="margin-top:8px;">
        <option value="">No Category</option>
        <?php foreach (get_categories() as $c): ?>
          <option value="<?= (int)$c['id'] ?>"><?= sanitize_output($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <input name="title" placeholder="Title" required style="margin-top:8px; width:100%;">
      <textarea name="description" placeholder="Description" style="margin-top:8px; width:100%;"></textarea>
      <div class="grid-3" style="margin-top:8px;">
        <input name="price" type="number" step="0.01" placeholder="Price" required>
        <input name="stock" type="number" placeholder="Stock" required>
        <input name="rating" type="number" step="0.1" min="1" max="5" placeholder="Rating">
      </div>
      <input name="image_url" placeholder="Image URL" style="margin-top:8px; width:100%;">
      <button class="cta" style="margin-top:10px;">Create</button>
    </form>
    <div class="card" style="padding:14px;">
      <h3>Products</h3>
      <div style="margin-top:10px; display:grid; gap:10px;">
        <?php foreach (get_products(null, 200) as $p): ?>
          <div class="card" style="display:grid; grid-template-columns: 80px 1fr auto; gap:10px; padding:10px;">
            <img src="<?= sanitize_output($p['image_url'] ?? '') ?>" alt="" style="border-radius:10px; height:60px; object-fit:cover;">
            <div>
              <div class="product-title"><?= sanitize_output($p['title']) ?></div>
              <div class="hero-subtitle">$<?= number_format((float)$p['price'], 2) ?> • ⭐ <?= number_format((float)($p['rating'] ?? 5), 1) ?></div>
            </div>
            <form method="post" action="index.php?p=admin_product_delete">
              <input type="hidden" name="csrf" value="<?= csrf_token(); ?>" />
              <input type="hidden" name="id" value="<?= (int)$p['id'] ?>" />
              <button class="add-to-cart" style="background:#2b2d36; color: var(--text);">Delete</button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>


