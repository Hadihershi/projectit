<?php require_once __DIR__ . '/../../core/auth.php'; require_once __DIR__ . '/../../core/catalog.php'; ?>
<?php $user = current_user(); ?>
<section style="margin-top:24px;" data-reveal>
  <h1>Orders</h1>
  <?php if (!$user): ?>
    <p class="hero-subtitle">Please <a href="index.php?p=login" style="text-decoration:underline;">log in</a> to view your orders.</p>
  <?php else: ?>
    <?php $orders = get_orders_for_user((int)$user['id']); ?>
    <div class="card" style="padding:14px;">
      <div class="product-title">Recent Orders</div>
      <div style="margin-top:10px; display:grid; gap:10px;">
        <?php if (!$orders): ?>
          <p class="hero-subtitle">No orders yet.</p>
        <?php else: foreach ($orders as $o): ?>
          <div class="card" style="padding:10px; display:grid; grid-template-columns: 1fr 120px 140px 160px; gap:10px;">
            <div>Order #<?= (int)$o['id'] ?></div>
            <div>$<?= number_format((float)$o['total_amount'], 2) ?></div>
            <div><?= sanitize_output($o['payment_method']) ?> • <?= sanitize_output($o['status']) ?></div>
            <div><?= sanitize_output($o['created_at']) ?></div>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </div>
  <?php endif; ?>
</section>


