<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Burger Plenger – Burgernya Indonesia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/burger.css', 'resources/js/burger.js'])
</head>
<body>

  <!-- ═══════════════════════════════════ NAVBAR ═══════════════════════════════════ -->
  <nav class="navbar" id="navbar">
    <div class="nav-inner">
      <a class="nav-logo" href="#">
        <span class="logo-icon">🍔</span>
        <span>BURGER <strong>PLENGER</strong></span>
      </a>
      <ul class="nav-links">
        <li class="nav-dropdown">
          <button type="button" aria-expanded="false" class="nav-dropdown-trigger">
            Menu
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-dropdown-chevron" aria-hidden="true">
              <path d="m6 9 6 6 6-6"/>
            </svg>
          </button>
          <div class="nav-dropdown-menu">
            <div class="nav-dropdown-section">
              <h4 class="nav-dropdown-title">Menu List</h4>
              <div class="nav-dropdown-content">
                @foreach($productsByCategory as $category => $products)
                  <div class="nav-dropdown-group">
                    <span class="nav-dropdown-category">{{ ucfirst($category) }}</span>
                    <ul class="nav-dropdown-list">
                      @foreach($products as $product)
                        <li><a href="{{ route('category.show', $category) }}">{{ $product->name }}</a></li>
                      @endforeach
                    </ul>
                  </div>
                @endforeach
              </div>
            </div>
            <div class="nav-dropdown-section">
              <h4 class="nav-dropdown-title">Best Seller</h4>
              <div class="nav-dropdown-content">
                @foreach($bestSellersByCategory as $category => $products)
                  <div class="nav-dropdown-group">
                    <span class="nav-dropdown-category">{{ ucfirst($category) }}</span>
                    <ul class="nav-dropdown-list">
                      @foreach($products as $product)
                        <li><a href="{{ route('bestseller.show') }}">{{ $product->name }}</a></li>
                      @endforeach
                    </ul>
                  </div>
                @endforeach
                @if($bestSellersByCategory->isEmpty())
                  <p class="nav-dropdown-empty">Belum ada menu best seller</p>
                @endif
              </div>
            </div>
          </div>
        </li>
        <li><a href="#promo">Promo</a></li>
        <li><a href="#community">Community</a></li>
        <li><a href="#career">Karier</a></li>
        @guest
          <li><a href="{{ route('login') }}" class="btn-login">Login</a></li>
        @else
          <li><span class="user-greeting">Halo, {{ auth()->user()->name }}</span></li>
          <li>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
              @csrf
              <button type="submit" class="btn-logout">Logout</button>
            </form>
          </li>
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
        <a href="#order" class="btn btn-primary nav-cta">Order Now</a>
      </div>
      <button class="hamburger" id="hamburger" aria-label="Toggle menu">
        <span></span><span></span><span></span>
      </button>
    </div>
    <div class="mobile-menu" id="mobileMenu">
      <div class="mobile-dropdown">
        <a href="#menu" class="mobile-dropdown-toggle">Menu</a>
        <div class="mobile-dropdown-menu">
          <div class="mobile-dropdown-section">
            <h4 class="mobile-dropdown-title">Menu List</h4>
            @foreach($productsByCategory as $category => $products)
              <div class="mobile-dropdown-group">
                <span class="mobile-dropdown-category">{{ ucfirst($category) }}</span>
                @foreach($products as $product)
                  <a href="#product-{{ $product->id }}">{{ $product->name }}</a>
                @endforeach
              </div>
            @endforeach
          </div>
          <div class="mobile-dropdown-section">
            <h4 class="mobile-dropdown-title">Best Seller</h4>
            @foreach($bestSellersByCategory as $category => $products)
              <div class="mobile-dropdown-group">
                <span class="mobile-dropdown-category">{{ ucfirst($category) }}</span>
                @foreach($products as $product)
                  <a href="#product-{{ $product->id }}">{{ $product->name }}</a>
                @endforeach
              </div>
            @endforeach
            @if($bestSellersByCategory->isEmpty())
              <p class="mobile-dropdown-empty">Belum ada menu best seller</p>
            @endif
          </div>
        </div>
      </div>
      <a href="#promo">Promo</a>
      <a href="#community">Community</a>
      <a href="#career">Karier</a>
      @guest
        <a href="{{ route('login') }}" class="btn-login">Login</a>
      @else
        <span class="mobile-user-greeting">Halo, {{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn-logout">Logout</button>
        </form>
      @endguest
      <a href="#order" class="btn btn-primary">Order Now</a>
    </div>
  </nav>

  <!-- ═══════════════════════════════════ HERO ═══════════════════════════════════ -->
  <section class="hero" id="home">
    <div class="hero-badge">
      <span class="badge-dot"></span>
      #1 Indonesia BEEF &amp; HALAL CERTIFIED
    </div>
    <div class="hero-content">
      <div class="hero-text">
        <h1 class="hero-title">
          Burgernya<br />
          <span class="text-orange">Indonesia</span>
        </h1>
        <p class="hero-desc">
          Nikmati cita rasa burger premium dengan kualitas daging pilihan.
          Rasakan kelezatan yang sudah dirasakan oleh jutaan pecinta burger
          di seluruh nusantara.
        </p>
        <div class="hero-actions">
          <a href="#order" class="btn btn-primary btn-lg">Order Now</a>
          <a href="/category/burger" class="btn btn-ghost btn-lg">View Menu</a>
        </div>
      </div>
      <div class="hero-visual">
        <div class="burger-glow"></div>
        <img
          src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600&q=80"
          alt="Signature Burger"
          class="hero-burger"
        />
        <div class="hero-badge-float hero-badge-float--1">
          <strong>10Jt+</strong><span>Terjual</span>
        </div>
        <div class="hero-badge-float hero-badge-float--2">
          <strong>750+</strong><span>Outlet</span>
        </div>
      </div>
    </div>
    <div class="hero-scroll-hint">
      <span>Scroll</span>
      <div class="scroll-line"></div>
    </div>
  </section>

  <!-- ═══════════════════════════════════ PROMO SECTION ═══════════════════════════ -->
  <section class="section promo-section" id="promo">
    <div class="container">
      <div class="section-header">
        <div>
          <span class="section-eyebrow">Penawaran Terbatas</span>
          <h2 class="section-title">Promo Menarik</h2>
          <p class="section-sub">Jangan lewatkan penawaran istimewa setiap minggu ini.</p>
        </div>
        <a href="{{ route('promos.index') }}" class="btn btn-outline">Lihat Semua →</a>
      </div>

      <div class="promo-grid">
        @if($promos->isNotEmpty())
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
                <p>{{ $promo->description }}</p>
                <a href="{{ $promo->link ?: '#order' }}" class="btn btn-primary btn-sm">Cek Promo</a>
              </div>
            </div>
          @endforeach
        @else
          <!-- Fallback to static promos if no promos in database -->
          <div class="promo-card featured reveal">
            <div class="promo-img-wrap">
              <img src="https://images.unsplash.com/photo-1553979459-d2229ba7433b?w=500&q=80" alt="Spicy Lava Series" />
              <span class="promo-label">HOT</span>
            </div>
            <div class="promo-body">
              <h3>Spicy Lava Series</h3>
              <p>Ledakan rasa mendebarkan dengan saus lava pedas eksklusif dalam menu edisi khusus ini.</p>
              <a href="#order" class="btn btn-primary btn-sm">Cek Promo</a>
            </div>
          </div>

          <div class="promo-card reveal" style="--delay:.1s">
            <div class="promo-img-wrap">
              <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=500&q=80" alt="Plenger Fest" />
              <span class="promo-label promo-label--blue">NEW</span>
            </div>
            <div class="promo-body">
              <h3>Plenger Fest</h3>
              <p>Rayakan momen spesial dengan paket hemat spesial festival yang tidak boleh dilewatkan.</p>
              <a href="#order" class="btn btn-primary btn-sm">Cek Promo</a>
            </div>
          </div>

          <div class="promo-card reveal" style="--delay:.2s">
            <div class="promo-img-wrap">
              <img src="https://images.unsplash.com/photo-1586816001966-79b736744398?w=500&q=80" alt="Menu Spesial Terbatas" />
            </div>
            <div class="promo-body">
              <h3>Menu Spesial Terbatas</h3>
              <p>Nikmati menu chef kami yang kaya rasa dan hanya tersedia untuk waktu yang sangat terbatas.</p>
              <a href="#order" class="btn btn-primary btn-sm">Cek Promo</a>
            </div>
          </div>
        @endif
      </div>
    </div>
  </section>


  <!-- ═══════════════════════════════════ BRAND STORY ═══════════════════════════════ -->
  <section class="brand-section" id="brand">
    <div class="brand-inner">
      <div class="brand-text reveal">
        <span class="section-eyebrow light">Tentang Kami</span>
        <h2 class="section-title light">
          Tumbuh Bersama<br />Indonesia Sejak 2019
        </h2>
        <p class="brand-desc">
          Bersama kami sejak awal, kini kami terus berkembang menjadi jaringan
          terkuat dengan misi menghidangkan burger berkualitas tinggi dengan
          harga yang terjangkau bagi seluruh lapisan masyarakat.
        </p>
        <div class="brand-stats">
          <div class="stat reveal" style="--delay:.1s">
            <span class="stat-num">750<span class="stat-plus">+</span></span>
            <span class="stat-label">Outlet</span>
          </div>
          <div class="stat reveal" style="--delay:.2s">
            <span class="stat-num">50<span class="stat-plus">+</span></span>
            <span class="stat-label">Kota</span>
          </div>
          <div class="stat reveal" style="--delay:.3s">
            <span class="stat-num">10Jt<span class="stat-plus">+</span></span>
            <span class="stat-label">Burger Terjual</span>
          </div>
          <div class="stat reveal" style="--delay:.4s">
            <span class="stat-num">100<span class="stat-plus">%</span></span>
            <span class="stat-label">Halal MUI</span>
          </div>
        </div>
      </div>
      <div class="brand-gallery reveal" style="--delay:.2s">
        <div class="gallery-grid">
          <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?w=400&q=80" alt="Outlet" class="g-img g-img--tall" />
          <img src="https://images.unsplash.com/photo-1521305916504-4a1121188589?w=400&q=80" alt="Enjoying burger" class="g-img" />
          <img src="https://images.unsplash.com/photo-1764996098072-cdf7ee4745dc?q=80&w=1074&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Kitchen" class="g-img" />
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════ COMMUNITY ════════════════════════════════ -->
  <section class="section community-section" id="community">
    <div class="container">
      <div class="section-header centered">
        <span class="section-eyebrow">Program Sosial</span>
        <h2 class="section-title">Komunitas &amp; Dampak Sosial</h2>
        <p class="section-sub">Plenger bukan sekedar burger, kami peduli terhadap masyarakat dan pendidikan Indonesia.</p>
      </div>

      <div class="community-grid">
        <div class="community-card reveal">
          <div class="community-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
          </div>
          <h3>Plenger Berbagi</h3>
          <p>Program rutin pembagian paket makanan gratis kepada masyarakat yang membutuhkan di seluruh kota.</p>
          <a href="#" class="community-link">Pelajari →</a>
        </div>

        <div class="community-card reveal" style="--delay:.1s">
          <div class="community-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
          </div>
          <h3>Goes to School</h3>
          <p>Edukasi kuliner dan kewirausahaan untuk generasi muda Indonesia agar meraih mimpi lebih jauh.</p>
          <a href="#" class="community-link">Pelajari →</a>
        </div>

        <div class="community-card reveal" style="--delay:.2s">
          <div class="community-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          </div>
          <h3>Plenger Festival</h3>
          <p>Event tahunan spektakuler yang dipadukan dengan kegiatan komunitas dan bazar yang sangat meriah.</p>
          <a href="#" class="community-link">Pelajari →</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════ CATERING CTA ═════════════════════════════ -->
  <section class="catering-section" id="catering">
    <div class="catering-bg">
      <img src="https://images.unsplash.com/photo-1609167830220-7164aa360951?w=1200&q=60" alt="Catering" />
      <div class="catering-overlay"></div>
    </div>
    <div class="catering-content reveal">
      <span class="section-eyebrow light">Untuk Acara Spesialmu</span>
      <h2 class="section-title light">Butuh Catering<br />Acara?</h2>
      <p>
        Pesan dalam jumlah besar untuk pesta, dawning kantor, atau acara lainnya.
        Kami siap menyajikan burger lezat langsung ke lokasi dengan penuh cinta.
      </p>
      <a href="#contact" class="btn btn-primary btn-lg">Inquiry Big Order Now</a>
    </div>
  </section>

  <!-- ═══════════════════════════════════ JOIN TEAM ════════════════════════════════ -->
  <section class="section join-section" id="career">
    <div class="container">
      <div class="join-grid">
        <div class="join-img reveal">
          <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&q=80" alt="Tim Plenger" />
          <div class="join-badge">Work With Us</div>
        </div>
        <div class="join-text reveal" style="--delay:.15s">
          <span class="section-eyebrow">Karier</span>
          <h2 class="section-title">Gabung Menjadi<br />Bagian dari Tim Plenger</h2>
          <p>Kami percaya bahwa keberhasilan yang diraih bersama lebih bermakna dan lebih bertahan lama. Jadilah individu yang berkembang bersama keluarga Plenger.</p>
          <ul class="join-list">
            <li>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              Lingkungan kerja yang positif &amp; inklusif
            </li>
            <li>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              Jenjang karir yang teratur &amp; menjanjikan
            </li>
            <li>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              Keuntungan menarik &amp; bonus performa
            </li>
          </ul>
          <a href="#career" class="btn btn-outline-dark btn-lg">Cari Lowongan</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════ FOOTER ═══════════════════════════════════ -->
  <footer class="footer">
    <div class="footer-top">
      <div class="container footer-grid">
        <div class="footer-brand">
          <a class="nav-logo footer-logo" href="#">
            <span class="logo-icon">🍔</span>
            <span>BURGER <strong>PLENGER</strong></span>
          </a>
          <p>Burgernya Indonesia. Rasa premium, harga merakyat.</p>
          <div class="social-links">
            <a href="#" aria-label="Facebook" class="social-btn">
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
            <a href="#" aria-label="Instagram" class="social-btn">
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            </a>
            <a href="#" aria-label="TikTok" class="social-btn">
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07z"/></svg>
            </a>
          </div>
        </div>

        <div class="footer-col">
          <h5>Explore</h5>
          <ul>
            <li><a href="#">Menu</a></li>
            <li><a href="#">Promo</a></li>
            <li><a href="#">Outlet Terdekat</a></li>
            <li><a href="#">Catering</a></li>
            <li><a href="#">Blog</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h5>Company</h5>
          <ul>
            <li><a href="#">Tentang Kami</a></li>
            <li><a href="#">Karier</a></li>
            <li><a href="#">Press Kit</a></li>
            <li><a href="#">Partnership</a></li>
            <li><a href="#">Franchise</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h5>Contact Us</h5>
          <ul>
            <li><a href="mailto:hello@burgerplenger.id">hello@burgerplenger.id</a></li>
            <li><a href="tel:+62215550100">+62 21 5550-100</a></li>
            <li><a href="#">Jl. Sudirman No. 88, Jakarta</a></li>
            <li><a href="#">08:00 – 22:00 WIB</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container footer-bottom-inner">
        <p>© 2024 Burger Plenger Indonesia. All rights reserved.</p>
        <div class="footer-legal">
          <a href="#">Privacy Policy</a>
          <a href="#">Terms of Service</a>
        </div>
      </div>
    </div>
  </footer>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Mobile menu toggle
      const hamburger = document.getElementById('hamburger');
      const mobileMenu = document.getElementById('mobileMenu');

      if (hamburger && mobileMenu) {
        hamburger.addEventListener('click', function() {
          this.classList.toggle('active');
          mobileMenu.classList.toggle('active');
        });

        // Close mobile menu when clicking on links
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(function(link) {
          link.addEventListener('click', function() {
            hamburger.classList.remove('active');
            mobileMenu.classList.remove('active');
          });
        });
      }

      // Mobile dropdown toggle
      const mobileDropdownToggles = document.querySelectorAll('.mobile-dropdown-toggle');

      mobileDropdownToggles.forEach(function(toggle) {
        toggle.addEventListener('click', function(e) {
          e.preventDefault();
          const dropdown = this.closest('.mobile-dropdown');
          dropdown.classList.toggle('active');

          const arrow = this.querySelector('svg');
          if (arrow) {
            arrow.style.transform = dropdown.classList.contains('active') ? 'rotate(180deg)' : 'rotate(0deg)';
          }
        });
      });

      // Desktop dropdown button
      const desktopDropdownTrigger = document.querySelector('.nav-dropdown-trigger');

      if (desktopDropdownTrigger) {
        desktopDropdownTrigger.addEventListener('click', function(e) {
          if (window.innerWidth <= 768) {
            e.preventDefault();
            const dropdown = this.closest('.nav-dropdown');
            dropdown.classList.toggle('active');
            this.setAttribute('aria-expanded', dropdown.classList.contains('active'));
          }
        });
      }

      // Close dropdowns when clicking outside
      document.addEventListener('click', function(e) {
        if (!e.target.closest('.nav-dropdown') && !e.target.closest('.mobile-dropdown')) {
          document.querySelectorAll('.nav-dropdown.active, .mobile-dropdown.active').forEach(function(dropdown) {
            dropdown.classList.remove('active');
          });
          if (desktopDropdownTrigger) {
            desktopDropdownTrigger.setAttribute('aria-expanded', 'false');
          }
        }
      });

      // Smooth scroll for anchor links
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
          const href = this.getAttribute('href');
          if (href !== '#' && href !== '#menu') {
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
              target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
              });
            }
          }
        });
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
        // For now, just show an alert
        alert('Cart functionality will be implemented soon!');
      }

      // Make toggleCart available globally
      window.toggleCart = toggleCart;
      window.updateCartCount = updateCartCount;
    });
  </script>

</body>
</html>