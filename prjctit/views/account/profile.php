<?php require_once __DIR__ . '/../../core/auth.php'; ?>
<?php $user = current_user(); ?>
<section style="margin-top:24px;" data-reveal>
  <h1>Profile</h1>
  <?php if (!$user): ?>
    <p class="hero-subtitle">Please <a href="index.php?p=login" style="text-decoration:underline;">log in</a> to view your profile.</p>
  <?php else: ?>
    <div class="card" style="padding:14px; max-width:700px;">
      <div class="grid-2">
        <div>
          <div class="product-title">Name</div>
          <div class="hero-subtitle"><?= sanitize_output($user['name']) ?></div>
        </div>
        <div>
          <div class="product-title">Email</div>
          <div class="hero-subtitle"><?= sanitize_output($user['email']) ?></div>
        </div>
      </div>
      <a class="cta" href="index.php?p=orders" style="margin-top:14px; display:inline-flex;">View Orders</a>
    </div>
  <?php endif; ?>
</section>


