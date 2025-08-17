<?php require_once __DIR__ . '/../../core/auth.php'; require_admin(); ?>
<section style="margin-top:24px;" data-reveal>
  <h1>Orders</h1>
  <div class="card" style="padding:14px;">
    <div style="display:grid; grid-template-columns: 90px 1fr 120px 140px 160px; gap:10px; font-weight:600; opacity:.8;">
      <div>ID</div><div>User</div><div>Total</div><div>Payment</div><div>Date</div>
    </div>
    <div style="margin-top:8px; display:grid; gap:8px;">
      <?php foreach (($orders ?? []) as $o): ?>
        <div class="card" style="padding:10px; display:grid; grid-template-columns: 90px 1fr 120px 140px 160px; gap:10px;">
          <div>#<?= (int)$o['id'] ?></div>
          <div><?= (int)($o['user_id'] ?? 0) ?></div>
          <div>$<?= number_format((float)$o['total_amount'], 2) ?></div>
          <div><?= sanitize_output($o['payment_method']) ?> • <?= sanitize_output($o['status']) ?></div>
          <div><?= sanitize_output($o['created_at']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


