<?php require_once __DIR__ . '/../../core/security.php'; require_once __DIR__ . '/../../core/auth.php'; ?>
<section style="margin-top:24px;" data-reveal>
  <h1>Login</h1>
  <form class="card" style="padding:14px; max-width:480px;" method="post" action="index.php?p=login_submit">
    <input type="hidden" name="csrf" value="<?= csrf_token(); ?>" />
    <input type="email" name="email" placeholder="Email" required style="width:100%; margin-top:8px;">
    <input type="password" name="password" placeholder="Password" required style="width:100%; margin-top:8px;">
    <button class="cta" style="margin-top:12px;">Sign In</button>
    <p class="hero-subtitle" style="margin-top:8px;">No account? <a href="index.php?p=register" style="text-decoration:underline;">Register</a></p>
  </form>
</section>


