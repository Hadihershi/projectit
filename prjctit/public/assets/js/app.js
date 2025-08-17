// Aurora Luxe - Core JS

// GSAP basic entrance animations (fallback to CSS if not available)
(function initAnimations(){
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced) return;
  const items = document.querySelectorAll('[data-reveal]');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('reveal-in');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  items.forEach(i => observer.observe(i));
})();

// Parallax tilt for product cards
(function initTilt(){
  const cards = document.querySelectorAll('.product-card, .category-card');
  cards.forEach(card => {
    let rect = null;
    card.addEventListener('mousemove', (e) => {
      rect = rect || card.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width;
      const y = (e.clientY - rect.top) / rect.height;
      const rx = (y - 0.5) * -8;
      const ry = (x - 0.5) * 8;
      card.style.transform = `perspective(700px) rotateX(${rx}deg) rotateY(${ry}deg) translateY(-4px)`;
    });
    card.addEventListener('mouseleave', () => {
      card.style.transform = 'translateY(0)';
    });
  });
})();

// Zoom on hover for product main image
(function initZoom(){
  const container = document.querySelector('[data-zoom]');
  if(!container) return;
  const img = container.querySelector('img');
  let rect = null;
  container.addEventListener('mousemove', (e)=>{
    rect = rect || container.getBoundingClientRect();
    const x = (e.clientX - rect.left) / rect.width * 100;
    const y = (e.clientY - rect.top) / rect.height * 100;
    img.style.transformOrigin = `${x}% ${y}%`;
    img.style.transform = 'scale(1.35)';
  });
  container.addEventListener('mouseleave', ()=>{
    img.style.transform = 'scale(1)';
  });
})();

// Simple cart client helper (localStorage mirror)
const Cart = {
  key: 'aurora_cart',
  read() { try { return JSON.parse(localStorage.getItem(this.key) || '[]'); } catch { return []; } },
  write(items) { localStorage.setItem(this.key, JSON.stringify(items)); },
  add(product) {
    const items = this.read();
    const existing = items.find(i => i.id === product.id);
    if (existing) { existing.qty += product.qty || 1; }
    else { items.push({ id: product.id, title: product.title, price: product.price, image: product.image, qty: product.qty || 1 }); }
    this.write(items);
    document.dispatchEvent(new CustomEvent('cart:updated', { detail: items }));
  },
  remove(id) {
    const items = this.read().filter(i => i.id !== id);
    this.write(items);
    document.dispatchEvent(new CustomEvent('cart:updated', { detail: items }));
  },
  update(id, qty) {
    const items = this.read();
    const it = items.find(i => i.id === id);
    if (it) { it.qty = Math.max(1, qty); this.write(items); document.dispatchEvent(new CustomEvent('cart:updated', { detail: items })); }
  },
  clear() { this.write([]); document.dispatchEvent(new CustomEvent('cart:updated', { detail: [] })); }
};

window.Cart = Cart;


