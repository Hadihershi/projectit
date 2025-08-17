<?php require_once __DIR__ . '/../../core/auth.php'; require_admin(); ?>
<section style="margin-top:24px;" data-reveal>
  <h1>Admin Dashboard</h1>
  <div class="grid-3" style="margin-top:12px;">
    <a class="card" href="index.php?p=admin_products" style="padding:16px;">
      <strong>Products</strong>
      <p class="hero-subtitle">Insert, edit, and delete products</p>
    </a>
    <a class="card" href="index.php?p=admin_categories" style="padding:16px;">
      <strong>Categories</strong>
      <p class="hero-subtitle">Create or delete categories</p>
    </a>
    <a class="card" href="index.php?p=admin_orders" style="padding:16px;">
      <strong>Orders</strong>
      <p class="hero-subtitle">View and manage orders</p>
    </a>
  </div>
</section>


