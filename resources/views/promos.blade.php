<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Semua Promo - Burger Plenger</title>
  @vite(['resources/css/burger.css', 'resources/js/app.js'])
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body {
      background: var(--bg);
    }
  </style>
</head>
<body>
  <!-- ═══════════════════════════════════ NAVBAR ═════════════════════════════════ -->
  <nav class="navbar">
    <div class="nav-inner">
      <a href="/burger" class="nav-logo">
        <span class="logo-icon">🍔</span>
        <span>BURGER <strong>PLENGER</strong></span>
      </a>

      <ul class="nav-links">
        <li><a href="/burger#menu">Menu</a></li>
        <li>
          <div class="nav-dropdown">
            <button class="nav-dropdown-trigger">
              Kategori
              <svg class="nav-dropdown-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div class="nav-dropdown-menu">
              @if(isset($categories) && $categories->isNotEmpty())
                @foreach($categories as $categoryName => $products)
                  <div class="nav-dropdown-section">
                    <div class="nav-dropdown-title">{{ $categoryName }}</div>
                    <div class="nav-dropdown-content">
                      @if($products->isNotEmpty())
                        <div class="nav-dropdown-group">
                          <span class="nav-dropdown-category">Produk</span>
                          <ul class="nav-dropdown-list">
                            @foreach($products->take(8) as $product)
                              <li><a href="/product/{{ $product->id }}">{{ $product->name }}</a></li>
                            @endforeach
                          </ul>
                        </div>
                      @endif
                    </div>
                  </div>
                @endforeach
              @else
                <div class="nav-dropdown-empty">Belum ada kategori tersedia</div>
              @endif
            </div>
          </div>
        </li>
        <li><a href="/promos" class="nav-link-active" style="color: var(--orange);">Promo</a></li>
        <li><a href="/burger#community">Community</a></li>
      </ul>

      <div class="nav-cta">
        <button class="btn-cart" onclick="toggleCart()" aria-label="Toggle cart">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
          </svg>
          <span class="cart-count" id="cartCount">0</span>
        </button>

        @auth
          <span class="user-greeting">Halo, {{ auth()->user()->name }}</span>
          <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
          </form>
        @else
          <a href="{{ route('login') }}" class="btn-login">Login</a>
          <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
        @endauth
      </div>

      <button class="hamburger" onclick="toggleMobileMenu()">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>

    <div class="mobile-menu" id="mobileMenu">
      @auth
        <div class="mobile-user-greeting">Halo, {{ auth()->user()->name }}</div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn-logout">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="btn-login">Login</a>
        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
      @endauth
    </div>
  </nav>

  <!-- ═══════════════════════════════════ PAGE HEADER ═════════════════════════════════ -->
  <section style="background: var(--bg-2); padding: 120px 24px 60px; text-align: center;">
    <div class="container">
      <span class="section-eyebrow">Penawaran Terbatas</span>
      <h1 class="section-title" style="margin-bottom: 16px;">Semua Promo</h1>
      <p class="section-sub" style="margin: 0 auto;">Temukan semua penawaran istimewa yang sedang berlangsung</p>
    </div>
  </section>

  <!-- ═══════════════════════════════════ PROMO CARDS ═════════════════════════════════ -->
  <section class="section">
    <div class="container">
      @if($promos->isNotEmpty())
        <div class="promo-grid" style="grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));">
          @foreach($promos as $index => $promo)
            <div class="promo-card {{ $promo->is_featured ? 'featured' : '' }} reveal" style="--delay:{{ $index * 0.1 }}s">
              <div class="promo-img-wrap">
                @if($promo->image)
                  <img src="{{ asset('storage/' . $promo->image) }}" alt="{{ $promo->title }}" />
                @else
                  <img src="https://images.unsplash.com/photo-1553979459-d2229ba7433b?w=500&q=80" alt="{{ $promo->title }}" />
                @endif

                @if($promo->label)
                  <span class="promo-label {{ $promo->label_color ? '' : 'promo-label--blue' }}" style="{{ $promo->label_color ? 'background-color: ' . $promo->label_color . ';' : '' }}">
                    {{ $promo->label }}
                  </span>
                @endif
              </div>
              <div class="promo-body">
                <h3>{{ $promo->title }}</h3>
                @if($promo->start_date || $promo->end_date)
                  <div class="promo-dates">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                      <line x1="16" y1="2" x2="16" y2="6"></line>
                      <line x1="8" y1="2" x2="8" y2="6"></line>
                      <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <span>
                      @if($promo->start_date && $promo->end_date)
                        {{ \Carbon\Carbon::parse($promo->start_date)->locale('id')->translatedFormat('d M') }} -
                        {{ \Carbon\Carbon::parse($promo->end_date)->locale('id')->translatedFormat('d M Y') }}
                      @elseif($promo->start_date)
                        Mulai {{ \Carbon\Carbon::parse($promo->start_date)->locale('id')->translatedFormat('d M Y') }}
                      @elseif($promo->end_date)
                        Berakhir {{ \Carbon\Carbon::parse($promo->end_date)->locale('id')->translatedFormat('d M Y') }}
                      @endif
                    </span>
                  </div>
                @endif
                <p>{{ $promo->description }}</p>
                <a href="{{ $promo->link ?: '/burger#order' }}" class="btn btn-primary btn-sm">Cek Promo</a>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div style="text-align: center; padding: 80px 24px;">
          <div style="font-size: 4rem; margin-bottom: 24px;">🎁</div>
          <h2 style="font-family: var(--font-display); font-size: 2rem; margin-bottom: 16px;">Belum Ada Promo</h2>
          <p style="color: var(--text-muted);">Nikmati menu regular kami sambil menunggu promo spesial!</p>
          <a href="/burger#menu" class="btn btn-primary" style="margin-top: 24px;">Lihat Menu</a>
        </div>
      @endif
    </div>
  </section>

  <!-- ═══════════════════════════════════ FOOTER ═════════════════════════════════ -->
  <footer class="footer">
    <div class="footer-top">
      <div class="container">
        <div class="footer-grid">
          <div class="footer-brand">
            <div class="footer-logo">
              <span style="font-size: 1.4rem;">🍔</span>
              <strong style="color: var(--orange);">BURGER PLENGER</strong>
            </div>
            <p>Burger premium dengan cita rasa otentik dan bahan-bahan segar berkualitas tinggi.</p>
            <div class="social-links">
              <a href="#" class="social-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
              </a>
              <a href="#" class="social-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
              </a>
              <a href="#" class="social-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
              </a>
            </div>
          </div>

          <div class="footer-col">
            <h5>Navigasi</h5>
            <ul>
              <li><a href="/burger#menu">Menu</a></li>
              <li><a href="/promos">Promo</a></li>
              <li><a href="/burger#community">Community</a></li>
              <li><a href="/burger#brand">Tentang Kami</a></li>
            </ul>
          </div>

          <div class="footer-col">
            <h5>Bantuan</h5>
            <ul>
              <li><a href="#">FAQ</a></li>
              <li><a href="#">Kontak</a></li>
              <li><a href="#">Pengiriman</a></li>
              <li><a href="#">Karir</a></li>
            </ul>
          </div>

          <div class="footer-col">
            <h5>Legal</h5>
            <ul>
              <li><a href="#">Privacy Policy</a></li>
              <li><a href="#">Terms of Service</a></li>
              <li><a href="#">Cookie Policy</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="container">
        <div class="footer-bottom-inner">
          <p>&copy; 2025 Burger Plenger. All rights reserved.</p>
          <div class="footer-legal">
            <a href="#">Privacy</a>
            <a href="#">Terms</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script>
    // Navbar scroll effect
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Mobile menu toggle
    function toggleMobileMenu() {
      const mobileMenu = document.getElementById('mobileMenu');
      mobileMenu.classList.toggle('open');
    }

    // Reveal animation on scroll
    const revealElements = document.querySelectorAll('.reveal');
    const revealOnScroll = () => {
      revealElements.forEach(el => {
        const rect = el.getBoundingClientRect();
        const isVisible = rect.top < window.innerHeight - 100;
        if (isVisible) {
          el.classList.add('in-view');
        }
      });
    };
    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll();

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
  </script>
</body>
</html>
