<?php require_once __DIR__ . '/../core/security.php'; ?>
<section style="margin-top:24px;" data-reveal>
  <h1 style="margin:0 0 10px;">Checkout</h1>
  <div class="grid-2">
    <form class="card" style="padding:14px;" method="post" action="index.php?p=checkout_submit" id="checkoutForm">
      <input type="hidden" name="csrf" value="<?= csrf_token(); ?>" />
      <input type="hidden" name="items" id="itemsField" />
      <h3>Contact</h3>
      <div class="grid-2" style="margin-top:8px;">
        <input name="first_name" placeholder="First name" required>
        <input name="last_name" placeholder="Last name" required>
      </div>
      <input name="email" type="email" placeholder="Email" required style="margin-top:10px; width:100%;">
      <h3 style="margin-top:16px;">Shipping</h3>
      <input name="address" placeholder="Address" required style="margin-top:8px; width:100%;">
      <div class="grid-2" style="margin-top:8px;">
        <input name="city" placeholder="City" required>
        <input name="zip" placeholder="ZIP" required>
      </div>
      <h3 style="margin-top:16px;">Payment</h3>
      <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:8px;">
        <label><input type="radio" name="payment" value="visa" required> Visa Card</label>
        <label><input type="radio" name="payment" value="wish"> Wish Money</label>
        <label><input type="radio" name="payment" value="omt"> OMT</label>
      </div>
      <button class="cta" style="margin-top:14px;">Pay Securely</button>
    </form>
    <div class="card" style="padding:14px; position:sticky; top:90px;">
      <h3>Order Summary</h3>
      <div id="summary"></div>
    </div>
  </div>
</section>
<script>
  (function(){
    const items = Cart.read();
    const el = document.getElementById('summary');
    if(items.length === 0){ el.innerHTML = '<p class="hero-subtitle">Your cart is empty.</p>'; return; }
    let total = 0;
    el.innerHTML = items.map(i => { total += i.price * i.qty; return `<div style=\"display:flex; justify-content:space-between;\"><span>${i.title} × ${i.qty}</span><strong>$${(i.price*i.qty).toFixed(2)}</strong></div>`}).join('') + `<hr style=\"margin:10px 0; opacity:.2;\"><div style=\"display:flex; justify-content:space-between;\"><span>Total</span><strong>$${total.toFixed(2)}</strong></div>`;
    const form = document.getElementById('checkoutForm');
    form.addEventListener('submit', function(){
      document.getElementById('itemsField').value = JSON.stringify(Cart.read());
    });
  })();
</script>


