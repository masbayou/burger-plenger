<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ ucfirst($category) }} - Burger Plenger</title>
  <script src="https://cdn.tailwindcss.com"></script>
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

    /* Mobile dropdown */
    @media (max-width: 768px) {
      .nav-links, .nav-cta {
        display: none;
      }
    }

    /* Category Page Styles */
    .category-hero {
      padding: 120px 24px 60px;
      text-align: center;
      background:
        radial-gradient(circle at 50% 30%, rgba(255, 72, 0, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 179, 71, 0.1) 0%, transparent 40%),
        radial-gradient(circle at 20% 40%, rgba(255, 107, 53, 0.1) 0%, transparent 40%),
        linear-gradient(180deg, var(--bg-card) 0%, var(--bg) 100%);
      position: relative;
      overflow: hidden;
    }

    .category-hero::before,
    .category-hero::after {
      content: '';
      position: absolute;
      font-size: 2rem;
      opacity: 0.3;
      animation: float 6s ease-in-out infinite;
    }

    .category-hero::before {
      top: 20%;
      left: 10%;
      animation-delay: 0s;
    }

    .category-hero::after {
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

    .category-title {
      font-family: var(--font-display);
      font-size: 3.5rem;
      letter-spacing: 0.05em;
      margin-bottom: 16px;
      background: linear-gradient(135deg, #FF4800 0%, #FF6B35 25%, #FFB347 50%, #FF6B35 75%, #FF4800 100%);
      background-size: 200% auto;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: shine 3s ease-in-out infinite;
      filter: drop-shadow(0 0 30px rgba(255, 72, 0, 0.5));
      position: relative;
    }

    .category-title::before {
      content: attr(data-text);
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

    .category-icon {
      font-size: 4rem;
      display: inline-block;
      margin-bottom: 20px;
      position: relative;
    }

    .burger-gif-container {
      width: 250px;
      height: 250px;
      position: relative;
      display: inline-block;
      animation: iconBounce 2.5s ease-in-out infinite;
    }

    .burger-gif {
      width: 100%;
      height: 100%;
      object-fit: contain;
      filter: drop-shadow(0 15px 50px rgba(255, 72, 0, 0.7));
      border-radius: 20px;
      animation: gifPulse 3s ease-in-out infinite;
    }

    .burger-emoji-large {
      font-size: 150px;
      line-height: 1;
      display: inline-block;
      animation: burgerEmojiFloat 3s ease-in-out infinite, burgerEmojiRotate 8s ease-in-out infinite;
      filter: drop-shadow(0 20px 60px rgba(255, 72, 0, 0.8));
      position: relative;
    }

    .burger-emoji-large::before {
      content: '🍔';
      position: absolute;
      top: 0;
      left: 0;
      font-size: inherit;
      animation: burgerEmojiGhost 2s ease-in-out infinite;
      opacity: 0;
      z-index: -1;
    }

    @keyframes burgerEmojiFloat {
      0%, 100% {
        transform: translateY(0) scale(1);
      }
      50% {
        transform: translateY(-30px) scale(1.1);
      }
    }

    @keyframes burgerEmojiRotate {
      0% {
        transform: rotateY(-10deg);
      }
      50% {
        transform: rotateY(10deg);
      }
      100% {
        transform: rotateY(-10deg);
      }
    }

    @keyframes burgerEmojiGhost {
      0%, 100% {
        transform: translateY(0) scale(1);
        opacity: 0;
      }
      50% {
        transform: translateY(-20px) scale(1.15);
        opacity: 0.3;
      }
    }

    .burger-3d {
      filter: drop-shadow(0 20px 60px rgba(255, 72, 0, 0.7));
    }

    .burger-glow-effect {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 180px;
      height: 180px;
      background: radial-gradient(circle, rgba(255, 72, 0, 0.5) 0%, transparent 70%);
      border-radius: 50%;
      animation: glowPulse 2s ease-in-out infinite;
      z-index: -1;
    }

    .burger-sparkles {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
    }

    .sparkle {
      position: absolute;
      font-size: 1.2rem;
      animation: sparkleFloat 2s ease-in-out infinite;
    }

    .sparkle:nth-child(1) {
      top: 15%;
      left: 10%;
      animation-delay: 0s;
    }

    .sparkle:nth-child(2) {
      top: 25%;
      right: 15%;
      animation-delay: 0.4s;
      font-size: 1rem;
    }

    .sparkle:nth-child(3) {
      bottom: 20%;
      left: 20%;
      animation-delay: 0.8s;
    }

    .sparkle:nth-child(4) {
      bottom: 30%;
      right: 10%;
      animation-delay: 1.2s;
      font-size: 0.9rem;
    }

    .sparkle:nth-child(5) {
      top: 50%;
      left: 5%;
      animation-delay: 1.6s;
    }

    .sparkle:nth-child(6) {
      top: 40%;
      right: 5%;
      animation-delay: 2s;
      font-size: 1.1rem;
    }

    @keyframes iconBounce {
      0%, 100% {
        transform: translateY(0) scale(1);
      }
      50% {
        transform: translateY(-15px) scale(1.08);
      }
    }

    @keyframes gifPulse {
      0%, 100% {
        transform: scale(1);
        filter: drop-shadow(0 10px 40px rgba(255, 72, 0, 0.6)) brightness(1);
      }
      50% {
        transform: scale(1.05);
        filter: drop-shadow(0 15px 50px rgba(255, 72, 0, 0.8)) brightness(1.1);
      }
    }

    .burger-3d {
      filter: drop-shadow(0 20px 60px rgba(255, 72, 0, 0.7));
    }

    @keyframes glowPulse {
      0%, 100% {
        opacity: 0.6;
        transform: translate(-50%, -50%) scale(1);
      }
      50% {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1.2);
      }
    }

    @keyframes sparkleFloat {
      0%, 100% {
        transform: translateY(0) scale(1) rotate(0deg);
        opacity: 1;
      }
      50% {
        transform: translateY(-25px) scale(0.6) rotate(180deg);
        opacity: 0.5;
      }
    }

    @keyframes iconRotate {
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

    @media (min-width: 640px) {
      .category-title {
        font-size: 5rem;
      }
    }

    .category-subtitle {
      color: var(--text-muted);
      font-size: 1.1rem;
      max-width: 600px;
      margin: 0 auto;
    }

    .floating-icon {
      position: absolute;
      opacity: 0.4;
      animation: floatingIcon 4s ease-in-out infinite;
      pointer-events: none;
      z-index: 1;
    }

    @keyframes floatingIcon {
      0%, 100% {
        transform: translateY(0) rotate(0deg) scale(1);
        opacity: 0.4;
      }
      50% {
        transform: translateY(-30px) rotate(180deg) scale(1.2);
        opacity: 0.7;
      }
    }

    .category-content {
      padding: 60px 0;
      max-width: 1280px;
      margin: 0 auto;
    }

    .products-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 16px;
      padding: 0 16px;
    }

    @media (min-width: 640px) {
      .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        padding: 0 24px;
      }
    }

    @media (min-width: 768px) {
      .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      }
    }

    @media (min-width: 1024px) {
      .products-grid {
        grid-template-columns: repeat(4, 1fr);
        padding: 0 32px;
      }
    }

    @media (min-width: 1280px) {
      .products-grid {
        grid-template-columns: repeat(5, 1fr);
      }
    }

    .product-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      overflow: hidden;
      transition: all 0.3s ease;
      cursor: pointer;
      position: relative;
    }

    .product-card:hover {
      transform: translateY(-8px);
      box-shadow: var(--shadow);
      border-color: var(--orange);
    }

    .product-card-image {
      aspect-ratio: 1/1;
      background: var(--bg-2);
      position: relative;
      overflow: hidden;
    }

    .product-card-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      position: relative;
      z-index: 1;
    }

    .product-card-image .product-badge {
      position: absolute;
      z-index: 10;
    }

    .product-badge {
      position: absolute;
      top: 10px;
      padding: 6px 11px;
      background: var(--orange);
      color: #fff;
      border-radius: 50px;
      font-size: 0.7rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      box-shadow: 0 4px 12px rgba(255, 72, 0, 0.5);
      z-index: 10;
      white-space: nowrap;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .product-badge-bestseller {
      top: 10px;
      left: 10px;
      background: var(--orange);
      display: flex;
      align-items: center;
      gap: 4px;
    }

    .product-badge-status {
      top: 10px;
      right: 10px;
      left: auto;
      display: flex;
      align-items: center;
      gap: 4px;
    }

    .product-badge-available {
      background: rgba(34, 197, 94, 1);
      box-shadow: 0 4px 12px rgba(34, 197, 94, 0.5);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .product-badge-unavailable {
      background: rgba(239, 68, 68, 1);
      box-shadow: 0 4px 12px rgba(239, 68, 68, 0.5);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .product-card-info {
      padding: 16px;
    }

    .product-card-name {
      font-family: var(--font-display);
      font-size: 1.1rem;
      letter-spacing: 0.05em;
      color: var(--text);
      margin-bottom: 6px;
    }

    .product-card-description {
      color: var(--text-muted);
      font-size: 0.8rem;
      margin-bottom: 10px;
      display: -webkit-box;
      -webkit-line-clamp: 1;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .product-card-price {
      font-size: 1rem;
      font-weight: 700;
      color: var(--orange);
      margin-bottom: 12px;
    }

    .product-card-price::before {
      content: 'Rp';
      font-size: 0.9rem;
      font-weight: 600;
      color: var(--text-muted);
      margin-right: 2px;
    }

    .product-card-btn {
      display: block;
      width: 100%;
      padding: 8px 16px;
      background: rgba(255, 72, 0, 0.1);
      color: var(--orange);
      border: 1px solid var(--orange);
      border-radius: 6px;
      font-size: 0.85rem;
      font-weight: 600;
      text-align: center;
      text-decoration: none;
      transition: all 0.2s ease;
    }

    .product-card:hover .product-card-btn {
      background: var(--orange);
      color: #fff;
    }

    .product-card-btn:hover {
      background: var(--orange-dk);
      border-color: var(--orange-dk);
    }

    .product-card-btn-disabled {
      background: rgba(128, 128, 128, 0.1);
      color: var(--text-muted);
      border-color: var(--border);
      cursor: not-allowed;
      opacity: 0.6;
    }

    .product-card-btn-disabled:hover {
      background: rgba(128, 128, 128, 0.1);
      border-color: var(--border);
    }

    /* Styles for unavailable products */
    .product-card-unavailable {
      opacity: 0.8;
    }

    .product-card-unavailable .product-card-image {
      filter: grayscale(40%);
    }

    .product-card-unavailable:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow);
    }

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
                @foreach($productsByCategory ?? [] as $cat => $products)
                  <div class="nav-dropdown-group">
                    <span class="nav-dropdown-category">{{ ucfirst($cat) }}</span>
                    <ul class="nav-dropdown-list">
                      @foreach($products as $prod)
                        <li><a href="{{ route('category.show', $cat) }}">{{ $prod->name }}</a></li>
                      @endforeach
                    </ul>
                  </div>
                @endforeach
              </div>
            </div>
            <div class="nav-dropdown-section">
              <h4 class="nav-dropdown-title">Best Seller</h4>
              <div class="nav-dropdown-content">
                @foreach($bestSellersByCategory ?? [] as $cat => $products)
                  <div class="nav-dropdown-group">
                    <span class="nav-dropdown-category">{{ ucfirst($cat) }}</span>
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

  <!-- ═══════════════════════════════════ CATEGORY HERO ═══════════════════════════ -->
  <section class="category-hero">
    <div class="floating-icon" style="top: 15%; left: 8%; font-size: 1.5rem; animation-delay: 0s;">🍔</div>
    <div class="floating-icon" style="top: 25%; right: 10%; font-size: 2rem; animation-delay: 1s;">✨</div>
    <div class="floating-icon" style="top: 40%; left: 5%; font-size: 1.2rem; animation-delay: 2s;">🔥</div>
    <div class="floating-icon" style="top: 20%; left: 85%; font-size: 1.8rem; animation-delay: 1.5s;">⭐</div>
    <div class="floating-icon" style="top: 50%; right: 8%; font-size: 1.4rem; animation-delay: 2.5s;">💫</div>

    @if($category == 'burger')
      <div class="category-icon">
        <div class="burger-gif-container">
          <div class="burger-glow-effect"></div>
          <div class="burger-sparkles">
            <div class="sparkle">✨</div>
            <div class="sparkle">⭐</div>
            <div class="sparkle">✨</div>
            <div class="sparkle">💫</div>
            <div class="sparkle">⭐</div>
            <div class="sparkle">✨</div>
          </div>
          <div class="burger-emoji-large">🍔</div>
        </div>
      </div>
    @elseif($category == 'drink')
      <div class="category-icon">🥤</div>
    @elseif($category == 'side')
      <div class="category-icon">🍟</div>
    @elseif($category == 'dessert')
      <div class="category-icon">🍦</div>
    @else
      <div class="category-icon">🍽️</div>
    @endif

    <h1 class="category-title" data-text="{{ ucfirst($category) }}">{{ ucfirst($category) }}</h1>
    <p class="category-subtitle">
      @if($category == 'burger')
        Nikmati berbagai pilihan burger premium dengan kualitas terbaik
      @elseif($category == 'drink')
        Segarkan harimu dengan berbagai minuman favorit
      @elseif($category == 'side')
        Temani makanmu dengan side menu yang lezat
      @elseif($category == 'dessert')
        Nikmati dessert lezat untuk manjakan lidahmu
      @else
        Temukan menu favoritmu di sini
      @endif
    </p>
  </section>

  <!-- ═══════════════════════════════════ PRODUCTS GRID ═══════════════════════════ -->
  <section class="category-content">
    @if($products->isNotEmpty())
      <div class="products-grid">
        @foreach($products as $product)
          <div class="product-card {{ $product->status !== 'available' ? 'product-card-unavailable' : '' }}">
            <div class="product-card-image">
              @if($product->is_bestseller)
                <div class="product-badge product-badge-bestseller">
                  <svg viewBox="0 0 24 24" fill="currentColor" stroke="none" width="12" height="12" style="flex-shrink: 0;">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                  </svg>
                  <span>Best Seller</span>
                </div>
              @endif
              <div class="product-badge product-badge-status {{ $product->status === 'available' ? 'product-badge-available' : 'product-badge-unavailable' }}">
                @if($product->status === 'available')
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="12" height="12" style="flex-shrink: 0;">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                  </svg>
                  <span>Tersedia</span>
                @else
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="12" height="12" style="flex-shrink: 0;">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                  </svg>
                  <span>Habis</span>
                @endif
              </div>
              @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                  @if($product->image_adjustments)
                    style="transform: rotate({{ $product->image_adjustments['rotation'] ?? 0 }}deg) scaleX({{ $product->image_adjustments['scaleX'] ?? 1 }}) scaleY({{ $product->image_adjustments['scaleY'] ?? 1 }});"
                  @endif
                >
              @else
                <div class="flex items-center justify-center h-full">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" class="w-24 h-24 text-gray-600">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                    <circle cx="8.5" cy="8.5" r="1.5"/>
                    <polyline points="21 15 16 10 5 21"/>
                  </svg>
                </div>
              @endif
            </div>
            <div class="product-card-info">
              <h3 class="product-card-name">{{ $product->name }}</h3>
              <p class="product-card-description">{{ $product->description ?? 'Nikmati cita rasa burger premium dengan kualitas daging pilihan.' }}</p>
              <div class="product-card-price">{{ number_format($product->price, 0, ',', '.') }}</div>
              @if($product->status === 'available')
                <a href="/#order" class="product-card-btn">Order</a>
              @else
                <div class="product-card-btn product-card-btn-disabled">Habis</div>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="empty-state">
        <div class="empty-state-icon">🍔</div>
        <h2 class="empty-state-title">Maaf, belum ada menu</h2>
        <p class="empty-state-text">Belum ada produk di kategori {{ ucfirst($category) }} saat ini.</p>
      </div>
    @endif
  </section>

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
