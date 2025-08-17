<section style="margin-top:24px;" data-reveal>
  <h1 style="margin:0 0 8px;">Your Cart</h1>
  <div class="grid-2" style="align-items:start;">
    <div class="card" style="padding:14px;">
      <div id="cart-items"></div>
    </div>
    <div class="card" style="padding:14px; position:sticky; top:90px;">
      <h3>Summary</h3>
      <div id="cart-summary" style="margin-top:10px;"></div>
      <a class="cta" href="index.php?p=checkout" style="margin-top:12px; display:inline-flex;">Proceed to Checkout</a>
    </div>
  </div>
</section>

<script>
  function renderCart(){
    const items = Cart.read();
    const container = document.getElementById('cart-items');
    const summary = document.getElementById('cart-summary');
    if(items.length === 0){
      container.innerHTML = '<p class="hero-subtitle">Your cart is empty.</p>';
      summary.innerHTML = '';
      return;
    }
    let total = 0;
    container.innerHTML = items.map(i => {
      const line = i.price * i.qty; total += line;
      return `
        <div class="card" style="display:grid; grid-template-columns: 100px 1fr auto; gap:12px; padding:10px; margin-bottom:10px;">
          <img src="${i.image}" alt="${i.title}" style="border-radius:10px; height:80px; object-fit:cover;">
          <div>
            <div class="product-title">${i.title}</div>
            <div class="hero-subtitle">$${i.price} × <input type="number" min="1" value="${i.qty}" style="width:64px;" onchange="Cart.update(${i.id}, parseInt(this.value,10))"></div>
          </div>
          <div style="display:flex; flex-direction:column; gap:6px; align-items:end;">
            <strong>$${line.toFixed(2)}</strong>
            <button class="add-to-cart" style="background: #2b2d36; color: var(--text);" onclick="Cart.remove(${i.id})">Remove</button>
          </div>
        </div>
      `;
    }).join('');
    summary.innerHTML = `
      <div style="display:flex; justify-content:space-between;">
        <span>Subtotal</span>
        <strong>$${total.toFixed(2)}</strong>
      </div>
      <div style="display:flex; justify-content:space-between; opacity:.8;">
        <span>Shipping</span>
        <span>Calculated at checkout</span>
      </div>
    `;
  }
  renderCart();
  document.addEventListener('cart:updated', renderCart);
</script>


