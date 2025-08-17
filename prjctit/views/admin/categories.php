<?php require_once __DIR__ . '/../../core/auth.php'; require_once __DIR__ . '/../../core/catalog.php'; require_admin(); ?>
<section style="margin-top:24px;" data-reveal>
  <h1>Manage Categories</h1>
  <div class="grid-2" style="align-items:start;">
    <form class="card" style="padding:14px;" method="post" action="index.php?p=admin_category_create">
      <input type="hidden" name="csrf" value="<?= csrf_token(); ?>" />
      <h3>Create Category</h3>
      <input name="name" placeholder="Name" required style="margin-top:8px; width:100%;">
      <input name="slug" placeholder="Slug" required style="margin-top:8px; width:100%;">
      <button class="cta" style="margin-top:10px;">Create</button>
    </form>
    <div class="card" style="padding:14px;">
      <h3>Categories</h3>
      <div style="margin-top:10px; display:grid; gap:10px;">
        <?php foreach (get_categories() as $c): ?>
          <div class="card" style="display:grid; grid-template-columns: 1fr auto; gap:10px; padding:10px;">
            <div>
              <div class="product-title"><?= sanitize_output($c['name']) ?></div>
              <div class="hero-subtitle">/<?= sanitize_output($c['slug']) ?></div>
            </div>
            <form method="post" action="index.php?p=admin_category_delete">
              <input type="hidden" name="csrf" value="<?= csrf_token(); ?>" />
              <input type="hidden" name="id" value="<?= (int)$c['id'] ?>" />
              <button class="add-to-cart" style="background:#2b2d36; color: var(--text);">Delete</button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>


