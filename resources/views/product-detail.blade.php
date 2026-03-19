<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $product->name }} - Burger Plenger</title>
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

    /* Product Detail Section */
    .product-breadcrumb {
      background: var(--bg-card);
      border-bottom: 1px solid var(--border);
      padding: 24px 0;
    }

    .breadcrumb-list {
      display: flex;
      align-items: center;
      gap: 8px;
      list-style: none;
      padding: 0;
      margin: 0;
      flex-wrap: wrap;
    }

    .breadcrumb-item {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .breadcrumb-item a {
      color: var(--text-muted);
      text-decoration: none;
      font-size: 0.875rem;
      font-weight: 500;
    }

    .breadcrumb-item a:hover {
      color: var(--text);
    }

    .breadcrumb-divider svg {
      width: 16px;
      height: 20px;
      color: var(--border);
    }

    .breadcrumb-current {
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--text-muted);
    }

    /* Product Gallery */
    .product-gallery {
      padding: 24px 0;
      background: var(--bg-card);
    }

    .gallery-grid {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 16px;
      display: grid;
      gap: 16px;
      grid-template-columns: 1fr;
    }

    @media (min-width: 1024px) {
      .gallery-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 32px;
        padding: 0 32px;
      }
    }

    .gallery-image-main {
      aspect-ratio: 4/5;
      border-radius: var(--radius-lg);
      overflow: hidden;
      background: var(--bg-2);
    }

    .gallery-image-main img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .gallery-image-secondary {
      aspect-ratio: 1;
      border-radius: var(--radius-lg);
      overflow: hidden;
      background: var(--bg-2);
    }

    .gallery-image-secondary img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .gallery-badge {
      position: absolute;
      top: 16px;
      left: 16px;
      padding: 8px 16px;
      background: var(--orange);
      color: #fff;
      border-radius: 50px;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      box-shadow: 0 4px 12px rgba(255, 72, 0, 0.3);
    }

    /* Product Info Section */
    .product-info-section {
      padding: 48px 0;
      background: var(--bg);
    }

    .product-info-container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 16px;
      display: grid;
      gap: 48px;
    }

    @media (min-width: 1024px) {
      .product-info-container {
        grid-template-columns: 2fr 1fr;
        gap: 64px;
        padding: 0 32px;
      }
    }

    .product-title {
      font-family: var(--font-display);
      font-size: 2rem;
      letter-spacing: 0.05em;
      color: var(--text);
      line-height: 1.2;
    }

    @media (min-width: 640px) {
      .product-title {
        font-size: 2.5rem;
      }
    }

    .product-price-large {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--orange);
    }

    .product-price-large::before {
      content: 'Rp';
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--text-muted);
    }

    /* Reviews */
    .reviews-section {
      margin-top: 24px;
    }

    .rating-stars {
      display: flex;
      gap: 4px;
    }

    .rating-star {
      width: 20px;
      height: 20px;
      color: var(--orange);
    }

    .rating-star.empty {
      color: var(--border);
    }

    .reviews-count {
      margin-left: 12px;
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--orange);
    }

    /* Product Form */
    .product-form {
      margin-top: 40px;
    }

    .form-section {
      margin-bottom: 24px;
    }

    .form-section-title {
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 12px;
    }

    .color-options {
      display: flex;
      gap: 12px;
      margin-top: 16px;
    }

    .color-option {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      cursor: pointer;
      border: 2px solid transparent;
      transition: all 0.2s ease;
      position: relative;
    }

    .color-option:hover {
      transform: scale(1.1);
    }

    .color-option.active {
      border-color: var(--text);
      box-shadow: 0 0 0 2px var(--bg);
    }

    .size-options {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      margin-top: 16px;
    }

    @media (min-width: 640px) {
      .size-options {
        grid-template-columns: repeat(7, 1fr);
      }
    }

    .size-option {
      position: relative;
      border: 2px solid var(--border);
      border-radius: var(--radius-sm);
      padding: 12px;
      text-align: center;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .size-option:hover {
      border-color: var(--orange);
    }

    .size-option.active {
      background: var(--orange);
      border-color: var(--orange);
    }

    .size-option input {
      position: absolute;
      inset: 0;
      opacity: 0;
      cursor: pointer;
    }

    .size-option-label {
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--text);
      text-transform: uppercase;
    }

    .size-option.active .size-option-label {
      color: #fff;
    }

    .size-option:has(input:checked) {
      border-color: var(--orange);
      background: var(--orange);
    }

    .size-option:has(input:checked) .size-option-label {
      color: #fff;
    }

    .add-to-cart-btn {
      width: 100%;
      padding: 16px 24px;
      background: var(--orange);
      color: #fff;
      border: none;
      border-radius: var(--radius-sm);
      font-size: 1rem;
      font-weight: 700;
      font-family: var(--font-body);
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 40px;
    }

    .add-to-cart-btn:hover {
      background: var(--orange-dk);
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(255,72,0,0.3);
    }

    /* Product Details */
    .product-details-section {
      border-top: 1px solid var(--border);
      padding-top: 32px;
    }

    .detail-section {
      margin-bottom: 32px;
    }

    .detail-section-title {
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 16px;
    }

    .detail-description {
      color: var(--text-muted);
      font-size: 1rem;
      line-height: 1.7;
    }

    .highlights-list {
      list-style: none;
      padding: 0;
      margin: 16px 0 0 20px;
    }

    .highlights-list li {
      padding: 8px 0;
      color: var(--text-muted);
      font-size: 0.875rem;
    }

    .highlights-list li span {
      color: var(--text);
    }

    /* Related Products */
    .related-section {
      padding: 80px 0;
      background: var(--bg-2);
    }

    .related-header {
      text-align: center;
      margin-bottom: 48px;
    }

    .related-title {
      font-family: var(--font-display);
      font-size: 2rem;
      letter-spacing: 0.05em;
      color: var(--text);
      margin-bottom: 8px;
    }

    .related-subtitle {
      color: var(--text-muted);
      font-size: 1rem;
    }

    .related-grid {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 16px;
      display: grid;
      gap: 24px;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    }

    @media (min-width: 640px) {
      .related-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      }
    }

    @media (min-width: 1024px) {
      .related-grid {
        padding: 0 32px;
      }
    }

    .related-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      overflow: hidden;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .related-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow);
    }

    .related-card-image {
      aspect-ratio: 1;
      overflow: hidden;
      background: var(--bg-2);
    }

    .related-card-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .related-card-info {
      padding: 20px;
    }

    .related-card-name {
      font-family: var(--font-display);
      font-size: 1.1rem;
      letter-spacing: 0.05em;
      color: var(--text);
      margin-bottom: 8px;
    }

    .related-card-price {
      font-size: 1rem;
      font-weight: 700;
      color: var(--orange);
      margin-bottom: 16px;
    }

    .related-card-price::before {
      content: 'Rp';
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--text-muted);
    }

    .related-card-btn {
      width: 100%;
      padding: 10px 16px;
      background: rgba(255, 72, 0, 0.1);
      color: var(--orange);
      border: 1px solid var(--orange);
      border-radius: 8px;
      font-size: 0.875rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .related-card-btn:hover {
      background: var(--orange);
      color: #fff;
    }

    /* Section Eyebrow */
    .section-eyebrow {
      font-size: 0.75rem;
      font-weight: 700;
      color: var(--orange);
      text-transform: uppercase;
      letter-spacing: 0.1em;
    }

    @media (max-width: 640px) {
      .section-eyebrow {
        font-size: 0.65rem;
      }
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
                        <li><a href="{{ route('category.show', $category) }}">{{ $prod->name }}</a></li>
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

  <!-- ═══════════════════════════════════ PRODUCT DETAIL ══════════════════════════ -->
  <div class="bg-white">
    <div class="pt-6">
      <!-- Breadcrumb -->
      <nav aria-label="Breadcrumb">
        <ol class="breadcrumb-list max-w-2xl mx-auto px-4 sm:px-6 lg:max-w-7xl lg:px-8 flex items-center">
          <li class="breadcrumb-item">
            <div class="flex items-center">
              <a href="/" class="text-sm font-medium text-gray-900">Beranda</a>
              <svg viewBox="0 0 16 20" width="16" height="20" fill="currentColor" aria-hidden="true" class="breadcrumb-divider">
                <path d="M5.697 4.34L8.98 16.532h1.327L7.025 4.341H5.697z" />
              </svg>
            </div>
          </li>
          <li class="breadcrumb-item">
            <div class="flex items-center">
              <a href="/" class="text-sm font-medium text-gray-900">Menu</a>
              <svg viewBox="0 0 16 20" width="16" height="20" fill="currentColor" aria-hidden="true" class="breadcrumb-divider">
                <path d="M5.697 4.34L8.98 16.532h1.327L7.025 4.341H5.697z" />
              </svg>
            </div>
          </li>
          <li class="breadcrumb-current">
            <span class="text-sm font-medium text-gray-500">{{ $product->name }}</span>
          </li>
        </ol>
      </nav>
    </div>

    <!-- Product Gallery -->
    <div class="product-gallery">
      <div class="gallery-grid">
        <div class="gallery-image-main">
          @if($product->is_bestseller)
            <div class="gallery-badge">⭐ Best Seller</div>
          @endif
          @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
              @if($product->image_adjustments)
                style="transform: rotate({{ $product->image_adjustments['rotation'] ?? 0 }}deg) scaleX({{ $product->image_adjustments['scaleX'] ?? 1 }}) scaleY({{ $product->image_adjustments['scaleY'] ?? 1 }});"
              @endif
            >
          @else
            <div class="flex items-center justify-center h-full">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" class="w-32 h-32 text-gray-600">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                <circle cx="8.5" cy="8.5" r="1.5"/>
                <polyline points="21 15 16 10 5 21"/>
              </svg>
            </div>
          @endif
        </div>
      </div>
    </div>

    <!-- Product Info -->
    <div class="product-info-section">
      <div class="product-info-container">
        <div>
          <h1 class="product-title">{{ $product->name }}</h1>
        </div>

        <div>
          <div class="product-price-large">{{ $product->price }}</div>

          <!-- Reviews -->
          <div class="reviews-section">
            <div class="rating-stars">
              <svg class="rating-star" viewBox="0 0 20 20" fill="currentColor"><path d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" fill-rule="evenodd"/></svg>
              <svg class="rating-star" viewBox="0 0 20 20" fill="currentColor"><path d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" fill-rule="evenodd"/></svg>
              <svg class="rating-star" viewBox="0 0 20 20" fill="currentColor"><path d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" fill-rule="evenodd"/></svg>
              <svg class="rating-star" viewBox="0 0 20 20" fill="currentColor"><path d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" fill-rule="evenodd"/></svg>
              <svg class="rating-star" viewBox="0 0 20 20" fill="currentColor"><path d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" fill-rule="evenodd"/></svg>
            </div>
            <a href="#" class="reviews-count">Lihat 0 ulasan</a>
          </div>

          <!-- Product Form -->
          <form class="product-form">
            <div class="form-section">
              <h3 class="form-section-title">Kategori</h3>
              <div class="color-options">
                <div class="color-option active" style="background: var(--orange);"></div>
                <div class="color-option" style="background: #666;"></div>
                <div class="color-option" style="background: #333;"></div>
              </div>
            </div>

            <div class="form-section">
              <h3 class="form-section-title">Jumlah</h3>
              <div class="size-options">
                <label class="size-option active">
                  <input type="radio" name="quantity" value="1" checked>
                  <span class="size-option-label">1</span>
                </label>
                <label class="size-option">
                  <input type="radio" name="quantity" value="2">
                  <span class="size-option-label">2</span>
                </label>
                <label class="size-option">
                  <input type="radio" name="quantity" value="3">
                  <span class="size-option-label">3</span>
                </label>
                <label class="size-option">
                  <input type="radio" name="quantity" value="4">
                  <span class="size-option-label">4</span>
                </label>
                <label class="size-option">
                  <input type="radio" name="quantity" value="5">
                  <span class="size-option-label">5</span>
                </label>
                <label class="size-option">
                  <input type="radio" name="quantity" value="6">
                  <span class="size-option-label">6</span>
                </label>
                <label class="size-option">
                  <input type="radio" name="quantity" value="7">
                  <span class="size-option-label">7</span>
                </label>
                <label class="size-option">
                  <input type="radio" name="quantity" value="8">
                  <span class="size-option-label">8</span>
                </label>
              </div>
            </div>

            <button type="submit" class="add-to-cart-btn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
                <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 2.293m0 0a2 2 0 1 0 2.828 0"/>
              </svg>
              Tambah ke Keranjang
            </button>
          </form>
        </div>

        <!-- Product Details -->
        <div class="product-details-section">
          <div class="detail-section">
            <h3 class="detail-section-title">Deskripsi</h3>
            <p class="detail-description">
              {!! $product->description ?? 'Nikmati cita rasa burger premium dengan kualitas daging pilihan. Rasakan kelezatan yang sudah dirasakan oleh jutaan pecinta burger di seluruh nusantara.' !!}
            </p>
          </div>

          <div class="detail-section">
            <h3 class="detail-section-title">Highlight</h3>
            <ul class="highlights-list">
              <li><span>Daging 100% sapi pilihan</span></li>
              <li><span>Bahan segar dan berkualitas</span></li>
              <li><span>Dibuat dengan teknik memasak yang profesional</span></li>
              <li><span>Tanpa pengawet buatan</span></li>
              <li><span>Halal MUI certified</span></li>
            </ul>
          </div>

          <div class="detail-section">
            <h3 class="detail-section-title">Detail</h3>
            <p class="detail-description">
              {{ $product->name }} adalah menu favorit di Burger Plenger. Dibuat dengan resep rahasia dan bahan-bahan pilihan, memberikan pengalaman rasa yang tak terlupakan.
              Nikmati kelezatan sejati burger Indonesia dengan kualitas premium.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  @if($relatedProducts->isNotEmpty())
  <!-- ═══════════════════════════════════ RELATED PRODUCTS ════════════════════════ -->
  <section class="related-section">
    <div class="related-header">
      <span class="section-eyebrow">Menu Lainnya</span>
      <h2 class="related-title">Produk {{ ucfirst($product->category) }} Lainnya</h2>
      <p class="related-subtitle">Cek juga menu favorit lainnya</p>
    </div>

    <div class="related-grid">
      @foreach($relatedProducts as $related)
        <div class="related-card" onclick="window.location.href='{{ route('product.detail', $related->id) }}'">
          <div class="related-card-image">
            @if($related->image)
              <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}">
            @else
              <div class="flex items-center justify-center h-full">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" class="w-16 h-16 text-gray-600">
                  <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                  <circle cx="8.5" cy="8.5" r="1.5"/>
                  <polyline points="21 15 16 10 5 21"/>
                </svg>
              </div>
            @endif
          </div>
          <div class="related-card-info">
            <h3 class="related-card-name">{{ $related->name }}</h3>
            <div class="related-card-price">{{ $related->price }}</div>
            <div class="related-card-btn">Lihat Detail</div>
          </div>
        </div>
      @endforeach
    </div>
  </section>
  @endif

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

      // Color option selection
      const colorOptions = document.querySelectorAll('.color-option');
      colorOptions.forEach(function(option) {
        option.addEventListener('click', function() {
          colorOptions.forEach(function(opt) opt.classList.remove('active'));
          this.classList.add('active');
        });
      });

      // Size option selection
      const sizeOptions = document.querySelectorAll('.size-option');
      sizeOptions.forEach(function(option) {
        const input = option.querySelector('input');
        if (input) {
          input.addEventListener('change', function() {
            sizeOptions.forEach(function(opt) opt.classList.remove('active'));
            option.classList.add('active');
          });
        }
      });

      // Form submission
      const productForm = document.querySelector('.product-form');
      if (productForm) {
        productForm.addEventListener('submit', function(e) {
          e.preventDefault();
          alert('Produk berhasil ditambahkan ke keranjang!');
        });
      }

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
