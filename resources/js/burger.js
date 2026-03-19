/* ═══════════════════════════════════════════════════════════════════════════════
   BURGER PLENGER — Vanilla JS
   ═══════════════════════════════════════════════════════════════════════════════ */

// ─── NAVBAR: scroll effect + mobile toggle ────────────────────────────────────
const navbar    = document.getElementById('navbar');
const hamburger = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobileMenu');

window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 30);
});

hamburger.addEventListener('click', () => {
  mobileMenu.classList.toggle('open');
});

// Close mobile menu when a link is clicked
mobileMenu.querySelectorAll('a').forEach(link => {
  link.addEventListener('click', () => mobileMenu.classList.remove('open'));
});

// ─── REVEAL ON SCROLL ────────────────────────────────────────────────────────
const revealObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('in-view');
        revealObserver.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.12 }
);

document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

// ─── CART BUTTON MICRO-INTERACTION ───────────────────────────────────────────
document.querySelectorAll('.menu-cart-btn').forEach(btn => {
  btn.addEventListener('click', function () {
    this.style.background = '#22c55e';
    this.innerHTML = `
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <polyline points="20 6 9 17 4 12"/>
      </svg>`;
    setTimeout(() => {
      this.style.background = '';
      this.innerHTML = `
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
          <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        </svg>`;
    }, 1800);
  });
});

// ─── SMOOTH SCROLL for anchor links ──────────────────────────────────────────
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});

// ─── STAT COUNTER ANIMATION ───────────────────────────────────────────────────
function animateCounter(el) {
  const text = el.querySelector('.stat-num');
  if (!text) return;
  const raw   = text.textContent.replace(/[^0-9]/g, '');
  const target = parseInt(raw, 10);
  if (!target) return;

  const suffix = text.textContent.replace(/[0-9]/g, '');
  let current  = 0;
  const step   = Math.ceil(target / 60);
  const interval = setInterval(() => {
    current += step;
    if (current >= target) {
      current = target;
      clearInterval(interval);
    }
    text.textContent = current + suffix;
  }, 20);
}

const statObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        statObserver.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.5 }
);

document.querySelectorAll('.stat').forEach(el => statObserver.observe(el));