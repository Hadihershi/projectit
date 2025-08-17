<?php require_once __DIR__ . '/../../core/security.php'; ?>
<section style="margin-top:24px;" data-reveal>
  <h1>Create Account</h1>
  <form class="card" style="padding:14px; max-width:480px;" method="post" action="index.php?p=register_submit">
    <input type="hidden" name="csrf" value="<?= csrf_token(); ?>" />
    <input type="text" name="name" placeholder="Full name" required style="width:100%; margin-top:8px;">
    <input type="email" name="email" placeholder="Email" required style="width:100%; margin-top:8px;">
    <input type="password" name="password" placeholder="Password" required minlength="8" style="width:100%; margin-top:8px;">
    <button class="cta" style="margin-top:12px;">Create Account</button>
  </form>
</section>


