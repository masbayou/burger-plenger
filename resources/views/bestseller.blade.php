<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Best Seller - Burger Plenger</title>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    :root {
      --orange: #FF4800;
      --orange-dk: #cc3800;
      --bg: #0D0D0D;
      --bg-2: #141414;
      --bg-card: #1C1C1C;
      --text: #F5F5F0;
      --text-muted: #9A9A9A;
      --border: rgba(255,255,255,.07);
      --radius-sm: 12px;
      --radius: 18px;
      --radius-lg: 28px;
      --shadow: 0 8px 40px rgba(0,0,0,.45);
      --font-display: "Bebas Neue", sans-serif;
      --font-body: "Plus Jakarta Sans", sans-serif;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: var(--font-body);
      background: var(--bg);
      color: var(--text);
      line-height: 1.6;
    }

    /* Navbar Styles */
    .navbar {
      background: rgba(0, 0, 0, 0.8);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--border);
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 100;
    }

    .nav-inner {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 24px;
      height: 64px;
      display: flex;
      align-items: center;
      gap: 24px;
    }

    .nav-logo {
      display: flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
      font-family: var(--font-display);
      font-size: 1.2rem;
      letter-spacing: 0.1em;
      color: var(--text);
    }

    .nav-logo strong {
      color: var(--orange);
    }

    .nav-links {
      display: flex;
      gap: 6px;
      flex: 1;
      justify-content: center;
      align-items: center;
    }

    .nav-links > li {
      display: flex;
      align-items: center;
    }

    .nav-links a {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      height: 36px;
      padding: 0 16px;
      border-radius: 8px;
      font-size: .88rem;
      font-weight: 600;
      color: var(--text-muted);
      transition: color .2s, background .2s;
      text-decoration: none;
      white-space: nowrap;
    }

    .nav-links a:hover {
      color: var(--text);
      background: rgba(255,255,255,.06);
    }

    .nav-dropdown {
      position: relative;
    }

    .nav-dropdown-trigger {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      height: 36px;
      padding: 0 16px;
      gap: 6px;
      border: none;
      background: transparent;
      border-radius: 8px;
      font-size: .88rem;
      font-weight: 600;
      color: var(--text-muted);
      cursor: pointer;
      transition: color .2s, background .2s;
      font-family: var(--font-body);
      white-space: nowrap;
    }

    .nav-dropdown-trigger:hover {
      color: var(--text);
      background: rgba(255,255,255,.06);
    }

    .nav-dropdown-chevron {
      transition: transform 0.3s ease;
      flex-shrink: 0;
      width: 16px;
      height: 16px;
    }

    .nav-dropdown:hover .nav-dropdown-chevron {
      transform: rotate(180deg);
    }

    .nav-dropdown-menu {
      position: absolute;
      top: calc(100% + 8px);
      left: 0;
      min-width: 500px;
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      box-shadow: var(--shadow);
      opacity: 0;
      visibility: hidden;
      transform: translateY(10px);
      transition: all 0.2s ease;
      z-index: 1000;
      padding: 20px;
      max-height: 500px;
      overflow-y: auto;
    }

    .nav-dropdown:hover .nav-dropdown-menu {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .nav-dropdown-section {
      margin-bottom: 16px;
      padding-bottom: 16px;
      border-bottom: 1px solid var(--border);
    }

    .nav-dropdown-section:last-child {
      margin-bottom: 0;
      padding-bottom: 0;
      border-bottom: none;
    }

    .nav-dropdown-title {
      font-family: var(--font-display);
      font-size: 1.2rem;
      letter-spacing: 0.05em;
      color: var(--orange);
      margin-bottom: 12px;
    }

    .nav-dropdown-content {
      display: grid;
      gap: 12px;
    }

    .nav-dropdown-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .nav-dropdown-category {
      font-size: 0.75rem;
      font-weight: 700;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 0.1em;
    }

    .nav-dropdown-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .nav-dropdown-list li a {
      display: block;
      padding: 6px 8px;
      color: var(--text);
      text-decoration: none;
      font-size: 0.9rem;
      border-radius: 6px;
      transition: all 0.2s ease;
    }

    .nav-dropdown-list li a:hover {
      background: rgba(255, 72, 0, 0.1);
      color: var(--orange);
    }

    .nav-dropdown-empty {
      color: var(--text-muted);
      font-size: 0.85rem;
      font-style: italic;
      padding: 8px;
    }

    .btn-login {
      background: transparent;
      color: var(--orange);
      border: 1.5px solid var(--orange);
      padding: 8px 20px;
      border-radius: 50px;
      font-weight: 700;
      font-size: .88rem;
      text-decoration: none;
      transition: all .25s var(--transition);
    }

    .btn-login:hover {
      background: var(--orange);
      color: #fff;
      transform: translateY(-1px);
      box-shadow: 0 4px 16px rgba(255,72,0,.25);
    }

    .nav-cta {
      padding: 10px 24px;
      background: var(--orange);
      color: #fff;
      border: none;
      border-radius: 50px;
      font-size: .95rem;
      font-weight: 700;
      font-family: var(--font-body);
      text-decoration: none;
      transition: all .3s var(--transition);
    }

    .nav-cta:hover {
      background: var(--orange-dk);
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(255,72,0,.3);
    }

    @media (max-width: 768px) {
      .nav-links, .nav-cta {
        display: none;
      }
    }

    /* Best Seller Page Styles */
    .bestseller-hero {
      padding: 100px 24px 60px;
      text-align: center;
      background:
        radial-gradient(circle at 50% 30%, rgba(255, 72, 0, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 179, 71, 0.1) 0%, transparent 40%),
        radial-gradient(circle at 20% 40%, rgba(255, 107, 53, 0.1) 0%, transparent 40%),
        linear-gradient(180deg, var(--bg-card) 0%, var(--bg) 100%);
      position: relative;
      overflow: hidden;
    }

    .bestseller-hero::before,
    .bestseller-hero::after {
      content: '⭐';
      position: absolute;
      font-size: 2rem;
      opacity: 0.3;
      animation: float 6s ease-in-out infinite;
    }

    .bestseller-hero::before {
      top: 20%;
      left: 10%;
      animation-delay: 0s;
    }

    .bestseller-hero::after {
      top: 30%;
      right: 15%;
      animation-delay: 2s;
    }

    @keyframes float {
      0%, 100% {
        transform: translateY(0) rotate(0deg);
        opacity: 0.3;
      }
      50% {
        transform: translateY(-20px) rotate(180deg);
        opacity: 0.6;
      }
    }

    .hero-star-container {
      margin-bottom: 20px;
    }

    .hero-star {
      font-size: 4rem;
      display: inline-block;
      animation: starPulse 2s ease-in-out infinite, starRotate 8s linear infinite;
      filter: drop-shadow(0 0 30px rgba(255, 215, 0, 1)) drop-shadow(0 0 60px rgba(255, 72, 0, 0.8));
    }

    @keyframes starPulse {
      0%, 100% {
        transform: scale(1);
        filter: drop-shadow(0 0 20px rgba(255, 215, 0, 0.8));
      }
      50% {
        transform: scale(1.2);
        filter: drop-shadow(0 0 40px rgba(255, 215, 0, 1));
      }
    }

    @keyframes starRotate {
      0% {
        transform: rotate(0deg);
      }
      25% {
        transform: rotate(10deg);
      }
      75% {
        transform: rotate(-10deg);
      }
      100% {
        transform: rotate(0deg);
      }
    }

    .floating-star {
      position: absolute;
      opacity: 0.4;
      animation: floatingStar 4s ease-in-out infinite;
      pointer-events: none;
      z-index: 1;
    }

    @keyframes floatingStar {
      0%, 100% {
        transform: translateY(0) rotate(0deg) scale(1);
        opacity: 0.4;
      }
      50% {
        transform: translateY(-30px) rotate(180deg) scale(1.2);
        opacity: 0.7;
      }
    }

    .hero-title {
      font-family: var(--font-display);
      font-size: 3rem;
      letter-spacing: 0.05em;
      margin-bottom: 12px;
      background: linear-gradient(135deg, #FF4800 0%, #FF6B35 25%, #FFB347 50%, #FF6B35 75%, #FF4800 100%);
      background-size: 200% auto;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: shine 3s ease-in-out infinite;
      filter: drop-shadow(0 0 30px rgba(255, 72, 0, 0.5));
      position: relative;
    }

    .hero-title::before {
      content: 'Best Seller';
      position: absolute;
      top: 0;
      left: 0;
      background: linear-gradient(135deg, #FFB347 0%, #FF6B35 25%, #FF4800 50%, #FF6B35 75%, #FFB347 100%);
      background-size: 200% auto;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: shine 3s ease-in-out infinite reverse;
      z-index: -1;
      filter: blur(8px);
      opacity: 0.7;
    }

    @keyframes shine {
      0%, 100% {
        background-position: 0% center;
      }
      50% {
        background-position: 200% center;
      }
    }

    @media (min-width: 640px) {
      .hero-title {
        font-size: 4.5rem;
      }
    }

    .hero-subtitle {
      color: var(--text-muted);
      font-size: 1rem;
      max-width: 600px;
      margin: 0 auto;
    }

    /* Section Styles */
    .container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 16px;
    }

    @media (min-width: 640px) {
      .container {
        padding: 0 24px;
      }
    }

    @media (min-width: 1024px) {
      .container {
        padding: 0 32px;
      }
    }

    .section-header {
      text-align: center;
      margin-bottom: 48px;
    }

    .section-header.centered {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .section-eyebrow {
      font-size: 0.75rem;
      font-weight: 700;
      color: var(--orange);
      text-transform: uppercase;
      letter-spacing: 0.15em;
      margin-bottom: 12px;
    }

    .section-title {
      font-family: var(--font-display);
      font-size: 2rem;
      letter-spacing: 0.05em;
      color: var(--text);
      margin-bottom: 12px;
    }

    @media (min-width: 640px) {
      .section-title {
        font-size: 2.5rem;
      }
    }

    .section-sub {
      color: var(--text-muted);
      font-size: 1rem;
      max-width: 600px;
    }

    /* Menu Grid */
    .menu-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 24px;
      padding-bottom: 80px;
    }

    @media (min-width: 640px) {
      .menu-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 32px;
      }
    }

    @media (min-width: 1024px) {
      .menu-grid {
        grid-template-columns: repeat(4, 1fr);
      }
    }

    .menu-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      overflow: hidden;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .menu-card:hover {
      transform: translateY(-8px);
      box-shadow: var(--shadow);
      border-color: var(--orange);
    }

    .menu-img-wrap {
      position: relative;
      aspect-ratio: 1/1;
      overflow: hidden;
      background: var(--bg-2);
    }

    .menu-img-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .menu-card:hover .menu-img-wrap img {
      transform: scale(1.05);
    }

    .menu-cart-btn {
      position: absolute;
      bottom: 12px;
      right: 12px;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: var(--orange);
      border: none;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(255, 72, 0, 0.3);
    }

    .menu-cart-btn:hover {
      background: var(--orange-dk);
      transform: scale(1.1);
    }

    .menu-body {
      padding: 20px;
    }

    .menu-body h4 {
      font-family: var(--font-display);
      font-size: 1.2rem;
      letter-spacing: 0.05em;
      color: var(--text);
      margin-bottom: 8px;
    }

    .menu-body p {
      color: var(--text-muted);
      font-size: 0.85rem;
      line-height: 1.5;
      margin-bottom: 16px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .menu-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .price {
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--orange);
    }

    .price::before {
      content: 'Rp';
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--text-muted);
      margin-right: 2px;
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 80px 24px;
    }

    .empty-state-icon {
      font-size: 4rem;
      margin-bottom: 16px;
    }

    .empty-state-title {
      font-family: var(--font-display);
      font-size: 2rem;
      letter-spacing: 0.05em;
      color: var(--text);
      margin-bottom: 8px;
    }

    .empty-state-text {
      color: var(--text-muted);
      font-size: 1rem;
    }

    /* Badge */
    .bestseller-badge {
      position: absolute;
      top: 12px;
      left: 12px;
      padding: 6px 12px;
      background: var(--orange);
      color: #fff;
      border-radius: 50px;
      font-size: 0.7rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      box-shadow: 0 4px 12px rgba(255, 72, 0, 0.3);
      z-index: 2;
      display: flex;
      align-items: center;
      gap: 4px;
    }
  </style>
</head>
<body>
  <!-- ═══════════════════════════════════ NAVBAR ═════════════════════════════════ -->
  <nav class="navbar" id="navbar">
    <div class="nav-inner">
      <a class="nav-logo" href="/">
        <span style="font-size: 1.4rem;">🍔</span>
        <span>BURGER <strong>PLENGER</strong></span>
      </a>
      <ul class="nav-links">
        <li class="nav-dropdown">
          <button type="button" aria-expanded="false" class="nav-dropdown-trigger">
            Menu
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-dropdown-chevron" aria-hidden="true">
              <path d="m6 9 6 6 6 6-6"/>
            </svg>
          </button>
          <div class="nav-dropdown-menu">
            <div class="nav-dropdown-section">
              <h4 class="nav-dropdown-title">Menu List</h4>
              <div class="nav-dropdown-content">
                @foreach($productsByCategory ?? [] as $category => $products)
                  <div class="nav-dropdown-group">
                    <span class="nav-dropdown-category">{{ ucfirst($category) }}</span>
                    <ul class="nav-dropdown-list">
                      @foreach($products as $prod)
                        <li><a href="{{ route('category.show', $category) }}">{{ $prod->name }}</a></li>
                      @endforeach
                    </ul>
                  </div>
                @endforeach
              </div>
            </div>
            <div class="nav-dropdown-section">
              <h4 class="nav-dropdown-title">Best Seller</h4>
              <div class="nav-dropdown-content">
                @foreach($bestSellersByCategory ?? [] as $category => $products)
                  <div class="nav-dropdown-group">
                    <span class="nav-dropdown-category">{{ ucfirst($category) }}</span>
                    <ul class="nav-dropdown-list">
                      @foreach($products as $prod)
                        <li><a href="{{ route('bestseller.show') }}">{{ $prod->name }}</a></li>
                      @endforeach
                    </ul>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </li>
        <li><a href="/#promo">Promo</a></li>
        <li><a href="/#community">Community</a></li>
        <li><a href="/#career">Karier</a></li>
        @guest
          <li><a href="{{ route('login') }}" class="btn-login">Login</a></li>
        @else
          <li><a href="/admin/dashboard" class="btn-login">Dashboard</a></li>
        @endguest
      </ul>
      <div class="nav-actions">
        <button class="btn-cart" onclick="toggleCart()" aria-label="Toggle cart">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
          </svg>
          <span class="cart-count" id="cartCount">0</span>
        </button>
        <a href="/#order" class="nav-cta">Order Now</a>
      </div>
    </div>
  </nav>

  <!-- ═══════════════════════════════════ BEST SELLER HERO ═══════════════════════════ -->
  <section class="bestseller-hero">
    <div class="floating-star" style="top: 15%; left: 8%; font-size: 1.5rem; animation-delay: 0s;">✨</div>
    <div class="floating-star" style="top: 25%; right: 10%; font-size: 2rem; animation-delay: 1s;">⭐</div>
    <div class="floating-star" style="top: 40%; left: 5%; font-size: 1.2rem; animation-delay: 2s;">✨</div>
    <div class="floating-star" style="top: 20%; left: 85%; font-size: 1.8rem; animation-delay: 1.5s;">⭐</div>
    <div class="floating-star" style="top: 50%; right: 8%; font-size: 1.4rem; animation-delay: 2.5s;">✨</div>
    <div class="hero-star-container">
      <span class="hero-star">⭐</span>
    </div>
    <h1 class="hero-title">Best Seller</h1>
    <p class="hero-subtitle">Menu favorit pelanggan setia Burger Plenger</p>
  </section>

  <!-- ═══════════════════════════════════ BEST SELLER PRODUCTS ════════════════════════ -->
  <div class="container">
    @if($bestSellers->isNotEmpty())
      <div class="menu-grid">
        @foreach($bestSellers as $index => $product)
          <div class="menu-card" style="--delay: {{ $index * 0.1 }}s">
            <div class="menu-img-wrap">
              <div class="bestseller-badge">
                <svg viewBox="0 0 24 24" fill="currentColor" stroke="none" width="14" height="14">
                  <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                <span>Best Seller</span>
              </div>
              @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                  @if($product->image_adjustments)
                    style="transform: rotate({{ $product->image_adjustments['rotation'] ?? 0 }}deg) scaleX({{ $product->image_adjustments['scaleX'] ?? 1 }}) scaleY({{ $product->image_adjustments['scaleY'] ?? 1 }});"
                  @endif
                >
              @else
                <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400&q=80" alt="{{ $product->name }}">
              @endif
              <button class="menu-cart-btn" aria-label="Add to cart" onclick="window.location.href='/#order'">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="9" cy="21" r="1"></circle>
                  <circle cx="20" cy="21" r="1"></circle>
                  <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
              </button>
            </div>
            <div class="menu-body">
              <h4>{{ $product->name }}</h4>
              <p>{{ $product->description ?? 'Nikmati cita rasa burger premium dengan kualitas terbaik.' }}</p>
              <div class="menu-footer">
                <span class="price">{{ number_format($product->price, 0, ',', '.') }}</span>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="empty-state">
        <div class="empty-state-icon">⭐</div>
        <h2 class="empty-state-title">Maaf, belum ada best seller</h2>
        <p class="empty-state-text">Belum ada produk best seller saat ini.</p>
      </div>
    @endif
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Dropdown functionality for navbar
      const dropdownTrigger = document.querySelector('.nav-dropdown-trigger');
      const dropdownMenu = document.querySelector('.nav-dropdown-menu');

      if (dropdownTrigger && dropdownMenu) {
        dropdownTrigger.addEventListener('click', function(e) {
          e.stopPropagation();
          dropdownMenu.classList.toggle('active');
          dropdownTrigger.setAttribute('aria-expanded', dropdownMenu.classList.contains('active'));
        });

        dropdownTrigger.addEventListener('mouseenter', function() {
          dropdownMenu.classList.add('active');
          dropdownTrigger.setAttribute('aria-expanded', 'true');
        });

        dropdownTrigger.closest('.nav-dropdown').addEventListener('mouseleave', function() {
          dropdownMenu.classList.remove('active');
          dropdownTrigger.setAttribute('aria-expanded', 'false');
        });
      }

      // Close dropdown when clicking outside
      document.addEventListener('click', function(e) {
        if (!e.target.closest('.nav-dropdown')) {
          if (dropdownMenu) {
            dropdownMenu.classList.remove('active');
            dropdownTrigger.setAttribute('aria-expanded', 'false');
          }
        }
      });

      // Cart functionality
      let cart = JSON.parse(localStorage.getItem('cart')) || [];
      updateCartCount();

      function updateCartCount() {
        const cartCount = document.getElementById('cartCount');
        if (cartCount) {
          const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
          cartCount.textContent = totalItems;
        }
      }

      function toggleCart() {
        alert('Cart functionality will be implemented soon!');
      }

      window.toggleCart = toggleCart;
      window.updateCartCount = updateCartCount;
    });
  </script>

</body>
</html>
