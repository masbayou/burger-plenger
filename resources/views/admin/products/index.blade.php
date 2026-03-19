<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Produk - Burger Plenger</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/burger.css'])
  <style>
    /* Products Page Styles */
    .products-container {
      min-height: 100vh;
      display: flex;
      background: var(--bg);
    }

    /* Sidebar */
    .admin-sidebar {
      width: 260px;
      background: var(--bg-card);
      border-right: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      position: fixed;
      height: 100vh;
      left: 0;
      top: 0;
      z-index: 100;
    }

    .sidebar-header {
      padding: 24px 20px;
      border-bottom: 1px solid var(--border);
    }

    .sidebar-logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-family: var(--font-display);
      font-size: 1.3rem;
      letter-spacing: .1em;
      color: var(--text);
    }

    .sidebar-logo .logo-icon {
      font-size: 1.5rem;
    }

    .sidebar-logo strong {
      color: var(--orange);
    }

    .sidebar-nav {
      flex: 1;
      padding: 24px 16px;
      overflow-y: auto;
    }

    .nav-section {
      margin-bottom: 24px;
    }

    .nav-section-title {
      font-size: .75rem;
      font-weight: 700;
      color: var(--text-muted);
      letter-spacing: .1em;
      text-transform: uppercase;
      margin-bottom: 12px;
      padding-left: 12px;
    }

    .nav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 16px;
      color: var(--text-muted);
      text-decoration: none;
      border-radius: 10px;
      margin-bottom: 4px;
      font-size: .95rem;
      font-weight: 600;
      transition: all .2s var(--transition);
    }

    .nav-item:hover {
      background: rgba(255,72,0,.1);
      color: var(--orange);
    }

    .nav-item.active {
      background: var(--orange);
      color: #fff;
    }

    .nav-item svg {
      width: 20px;
      height: 20px;
      flex-shrink: 0;
    }

    .sidebar-footer {
      padding: 20px;
      border-top: 1px solid var(--border);
    }

    .user-info {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 16px;
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      background: var(--orange);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: 700;
      font-size: 1rem;
    }

    .user-details {
      flex: 1;
    }

    .user-name {
      font-size: .9rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 2px;
    }

    .user-role {
      font-size: .8rem;
      color: var(--text-muted);
    }

    .logout-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      width: 100%;
      padding: 12px;
      background: rgba(239,68,68,.1);
      border: 1px solid rgba(239,68,68,.3);
      border-radius: 10px;
      color: #ef4444;
      text-decoration: none;
      font-size: .9rem;
      font-weight: 600;
      transition: all .2s var(--transition);
    }

    .logout-btn:hover {
      background: rgba(239,68,68,.2);
      border-color: #ef4444;
    }

    .logout-btn svg {
      width: 18px;
      height: 18px;
    }

    /* Main Content */
    .admin-main {
      flex: 1;
      margin-left: 260px;
      display: flex;
      flex-direction: column;
    }

    .admin-header {
      background: var(--bg-card);
      border-bottom: 1px solid var(--border);
      padding: 20px 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 50;
    }

    .header-title h1 {
      font-family: var(--font-display);
      font-size: 1.8rem;
      letter-spacing: .05em;
      color: var(--text);
      margin: 0;
    }

    .header-title p {
      font-size: .9rem;
      color: var(--text-muted);
      margin: 4px 0 0 0;
    }

    .header-actions {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .header-btn {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 10px 20px;
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 10px;
      color: var(--text);
      font-size: .9rem;
      font-weight: 600;
      cursor: pointer;
      transition: all .2s var(--transition);
      text-decoration: none;
    }

    .header-btn:hover {
      background: var(--bg-2);
      border-color: var(--text-muted);
    }

    .header-btn.primary {
      background: var(--orange);
      border-color: var(--orange);
      color: #fff;
    }

    .header-btn.primary:hover {
      background: var(--orange-dk);
      border-color: var(--orange-dk);
      transform: translateY(-2px);
    }

    .header-btn svg {
      width: 18px;
      height: 18px;
    }

    .admin-content {
      padding: 32px;
    }

    /* Products Grid */
    .products-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 24px;
    }

    .products-header h2 {
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--text);
      margin: 0;
    }

    .products-count {
      font-size: .9rem;
      color: var(--text-muted);
      margin-top: 4px;
    }

    .products-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 24px;
    }

    .product-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
      transition: all .3s var(--transition);
    }

    .product-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 24px rgba(0,0,0,.1);
      border-color: var(--orange);
    }

    .product-image {
      width: 100%;
      height: 200px;
      background: var(--bg-2);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
      position: relative;
      overflow: visible;
    }

    .product-badge {
      position: absolute;
      top: 12px;
      right: 12px;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: .75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .05em;
      font-family: var(--font-body);
      line-height: 1;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      backdrop-filter: blur(10px);
      border: 1px solid;
      box-shadow: 0 2px 8px rgba(0,0,0,.2);
      z-index: 10;
    }

    .product-badge.available {
      background: rgba(34,197,94,.2);
      color: #22c55e;
      border-color: rgba(34,197,94,.3);
    }

    .product-badge.unavailable {
      background: rgba(239,68,68,.2);
      color: #ef4444;
      border-color: rgba(239,68,68,.3);
    }

    .product-badge.bestseller {
      background: rgba(255,72,0,.9);
      color: #fff;
      border-color: rgba(255,72,0,.3);
      top: 12px;
      left: 12px;
      right: auto;
      z-index: 10;
      box-shadow: 0 4px 12px rgba(255,72,0,.4);
    }

    .product-details {
      padding: 20px;
    }

    .product-name {
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 8px;
    }

    .product-description {
      font-size: .9rem;
      color: var(--text-muted);
      margin-bottom: 16px;
      line-height: 1.5;
    }

    .product-meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-top: 16px;
      border-top: 1px solid var(--border);
    }

    .product-price {
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--orange);
    }

    .product-actions {
      display: flex;
      gap: 8px;
    }

    .product-action-btn {
      padding: 8px 12px;
      background: var(--bg-2);
      border: 1px solid var(--border);
      border-radius: 8px;
      color: var(--text);
      font-size: .85rem;
      font-weight: 600;
      cursor: pointer;
      transition: all .2s var(--transition);
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .product-action-btn:hover {
      background: var(--bg-card);
      border-color: var(--orange);
      color: var(--orange);
    }

    .product-action-btn svg {
      width: 16px;
      height: 16px;
    }

    /* Dropdown Menu */
    .dropdown {
      position: relative;
      display: inline-block;
    }

    .dropdown-btn {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 10px 20px;
      background: var(--orange);
      border: 1px solid var(--orange);
      border-radius: 10px;
      color: #fff;
      font-size: .9rem;
      font-weight: 600;
      cursor: pointer;
      transition: all .2s var(--transition);
      text-decoration: none;
      position: relative;
    }

    .dropdown-btn:hover {
      background: var(--orange-dk);
      border-color: var(--orange-dk);
      transform: translateY(-2px);
    }

    .dropdown-btn svg {
      width: 18px;
      height: 18px;
    }

    .dropdown-btn .dropdown-arrow {
      width: 16px;
      height: 16px;
      transition: transform .2s var(--transition);
    }

    .dropdown-btn.active .dropdown-arrow {
      transform: rotate(180deg);
    }

    .dropdown-menu {
      position: absolute;
      top: calc(100% + 8px);
      right: 0;
      min-width: 240px;
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0,0,0,.15);
      opacity: 0;
      visibility: hidden;
      transform: translateY(-10px);
      transition: all .2s var(--transition);
      z-index: 100;
    }

    .dropdown-menu.active {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .dropdown-menu::before {
      content: '';
      position: absolute;
      top: -6px;
      right: 20px;
      width: 12px;
      height: 12px;
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-bottom: none;
      border-right: none;
      transform: rotate(45deg);
    }

    .dropdown-header {
      padding: 16px 20px 12px;
      border-bottom: 1px solid var(--border);
      font-size: .75rem;
      font-weight: 700;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: .05em;
    }

    .dropdown-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 20px;
      color: var(--text);
      text-decoration: none;
      font-size: .9rem;
      font-weight: 600;
      transition: all .2s var(--transition);
      border-bottom: 1px solid var(--border);
    }

    .dropdown-item:last-child {
      border-bottom: none;
    }

    .dropdown-item:hover {
      background: var(--bg-2);
      color: var(--orange);
    }

    .dropdown-item svg {
      width: 20px;
      height: 20px;
      flex-shrink: 0;
    }

    .dropdown-item-content {
      flex: 1;
    }

    .dropdown-item-title {
      font-weight: 600;
      margin-bottom: 2px;
    }

    .dropdown-item-description {
      font-size: .8rem;
      color: var(--text-muted);
      font-weight: 400;
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 80px 20px;
    }

    .empty-state-icon {
      font-size: 4rem;
      margin-bottom: 16px;
    }

    .empty-state h3 {
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 8px;
    }

    .empty-state p {
      font-size: 1rem;
      color: var(--text-muted);
      margin-bottom: 24px;
    }

    /* Responsive */
    @media (max-width: 1024px) {
      .admin-sidebar {
        width: 220px;
      }

      .admin-main {
        margin-left: 220px;
      }

      .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      }
    }

    @media (max-width: 768px) {
      .admin-sidebar {
        transform: translateX(-100%);
        transition: transform .3s ease;
      }

      .admin-sidebar.active {
        transform: translateX(0);
      }

      .admin-main {
        margin-left: 0;
      }

      .admin-header {
        padding: 16px 20px;
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
      }

      .header-title h1 {
        font-size: 1.4rem;
      }

      .admin-content {
        padding: 20px;
      }

      .products-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="products-container">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
      <div class="sidebar-header">
        <div class="sidebar-logo">
          <span class="logo-icon">🍔</span>
          <span>BURGER <strong>PLENGER</strong></span>
        </div>
      </div>

      <nav class="sidebar-nav">
        <div class="nav-section">
          <div class="nav-section-title">Menu Utama</div>
          <a href="/admin/dashboard" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="3" width="7" height="7"></rect>
              <rect x="14" y="3" width="7" height="7"></rect>
              <rect x="14" y="14" width="7" height="7"></rect>
              <rect x="3" y="14" width="7" height="7"></rect>
            </svg>
            Dashboard
          </a>
          <a href="/admin/orders" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"></path>
              <rect x="9" y="3" width="6" height="4" rx="1"></rect>
              <path d="M9 14l2 2 4-4"></path>
            </svg>
            Pesanan
          </a>
          <a href="/admin/products" class="nav-item active">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
              <line x1="3" y1="6" x2="21" y2="6"></line>
              <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
            Produk
          </a>
          <a href="/admin/promos" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
            </svg>
            Promo
          </a>
          <a href="/admin/users" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="9" cy="7" r="4"></circle>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            Pengguna
          </a>
        </div>

        <div class="nav-section">
          <div class="nav-section-title">Laporan</div>
          <a href="/admin/reports/sales" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="12" y1="20" x2="12" y2="10"></line>
              <line x1="18" y1="20" x2="18" y2="4"></line>
              <line x1="6" y1="20" x2="6" y2="16"></line>
            </svg>
            Laporan Penjualan
          </a>
          <a href="/admin/reports/stock" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
            </svg>
            Laporan Stok
          </a>
        </div>

        <div class="nav-section">
          <div class="nav-section-title">Pengaturan</div>
          <a href="/admin/settings" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="3"></circle>
              <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
            </svg>
            Pengaturan
          </a>
        </div>
      </nav>

      <div class="sidebar-footer">
        <div class="user-info">
          <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
          <div class="user-details">
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">
              @if(auth()->user()->role === 'superadmin')
                Superadmin
              @else
                Admin
              @endif
            </div>
          </div>
        </div>
        <form action="/logout" method="POST" style="margin: 0;">
          @csrf
          <button type="submit" class="logout-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
              <polyline points="16 17 21 12 16 7"></polyline>
              <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
            Keluar
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
      <!-- Header -->
      <header class="admin-header">
        <div class="header-title">
          <h1>Produk</h1>
          <p>Kelola menu burger dan produk</p>
        </div>
        <div class="header-actions">
          <div class="dropdown">
            <button class="dropdown-btn" onclick="toggleDropdown(event)">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
              </svg>
              Tambah Produk
              <svg class="dropdown-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 12 15 18 9"></polyline>
              </svg>
            </button>
            <div class="dropdown-menu" id="dropdownMenu">
              <div class="dropdown-header">Pilih Tipe Produk</div>
              <a href="/admin/products/create?type=burger" class="dropdown-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="10"></circle>
                  <path d="M12 6v6l4 2"></path>
                </svg>
                <div class="dropdown-item-content">
                  <div class="dropdown-item-title">Burger</div>
                  <div class="dropdown-item-description">Menu burger utama</div>
                </div>
              </a>
              <a href="/admin/products/create?type=side" class="dropdown-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                  <line x1="3" y1="9" x2="21" y2="9"></line>
                  <line x1="9" y1="21" x2="9" y2="9"></line>
                </svg>
                <div class="dropdown-item-content">
                  <div class="dropdown-item-title">Side Dish</div>
                  <div class="dropdown-item-description">Kentang, onion rings, dll</div>
                </div>
              </a>
              <a href="/admin/products/create?type=drink" class="dropdown-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M17 10h-3V7a3 3 0 0 0-6 0v3H5"></path>
                  <path d="M12 14v8"></path>
                  <path d="M8 17h8"></path>
                </svg>
                <div class="dropdown-item-content">
                  <div class="dropdown-item-title">Minuman</div>
                  <div class="dropdown-item-description">Soft drink, juice, dll</div>
                </div>
              </a>
              <a href="/admin/products/create?type=dessert" class="dropdown-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="10"></circle>
                  <path d="M12 6v6l4 2"></path>
                  <path d="M8 14h8"></path>
                </svg>
                <div class="dropdown-item-content">
                  <div class="dropdown-item-title">Dessert</div>
                  <div class="dropdown-item-description">Ice cream, cake, dll</div>
                </div>
              </a>
            </div>
          </div>
        </div>
      </header>

      <!-- Content -->
      <div class="admin-content">
        <div class="products-header">
          <div>
            <h2>Semua Produk</h2>
            <div class="products-count">Menampilkan semua produk burger plenger</div>
          </div>
        </div>

        @if(session('success'))
          <div style="background: rgba(34,197,94,.1); border: 1.5px solid rgba(34,197,94,.3); border-radius: 12px; padding: 16px 20px; margin-bottom: 24px; color: #22c55e; font-size: .9rem; font-weight: 600; display: flex; align-items: center; gap: 12px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20" style="flex-shrink: 0;">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
              <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            {{ session('success') }}
          </div>
        @endif

        <!-- Products Grid -->
        <div class="products-grid">
          @if($products->count() > 0)
            @foreach($products as $product)
              <div class="product-card">
                <div class="product-image">
                  @if($product->is_bestseller)
                    <span class="product-badge bestseller">
                      <svg viewBox="0 0 24 24" fill="currentColor" stroke="none" width="14" height="14">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                      </svg>
                      Best Seller
                    </span>
                  @endif
                  @if($product->image)
                    @if($product->image_adjustments && !empty($product->image_adjustments))
                      <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        style="width: 100%; height: 100%; object-fit: cover; transform: rotate({{$product->image_adjustments['rotation'] ?? 0}}deg) scaleX({{$product->image_adjustments['scaleX'] ?? 1}}) scaleY({{$product->image_adjustments['scaleY'] ?? 1}}); position: relative; z-index: 1;"
                      />
                    @else
                      <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover; position: relative; z-index: 1;" />
                    @endif
                  @else
                    <span style="font-size: 3rem; position: relative; z-index: 1;">🍔</span>
                  @endif
                  <span class="product-badge {{ $product->status === 'available' ? 'available' : 'unavailable' }}">
                    @if($product->status === 'available')
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                      </svg>
                    @else
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                      </svg>
                    @endif
                    {{ $product->status === 'available' ? 'Tersedia' : 'Habis' }}
                  </span>
                </div>
                <div class="product-details">
                  <div class="product-name">{{ $product->name }}</div>
                  <div class="product-description">{{ Str::limit($product->description ?? 'Tidak ada deskripsi', 80) }}</div>
                  <div class="product-meta">
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <div class="product-actions">
                      <a href="/admin/products/{{ $product->id }}/edit" class="product-action-btn" style="background: rgba(59,130,246,.1); border-color: rgba(59,130,246,.3); color: #3b82f6; padding: 8px 12px; box-sizing: border-box; margin: 0; line-height: 1;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                          <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                        Edit
                      </a>
                      <form action="/admin/products/{{ $product->id }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="product-action-btn" style="background: rgba(239,68,68,.1); border-color: rgba(239,68,68,.3); color: #ef4444; padding: 8px 12px; box-sizing: border-box; margin: 0; line-height: 1;">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                          </svg>
                          Hapus
                        </button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          @else
            <!-- Empty State -->
            <div class="empty-state" style="grid-column: 1 / -1;">
              <div class="empty-state-icon">🍔</div>
              <h3>Belum Ada Produk</h3>
              <p>Mulai tambahkan menu burger ke dalam sistem</p>
              <a href="/admin/products/create" class="header-btn primary" style="display: inline-flex;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="12" y1="5" x2="12" y2="19"></line>
                  <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Tambah Produk Pertama
              </a>
            </div>
          @endif
        </div>
      </div>
    </main>
  </div>

  <script>
    // Dropdown functionality
    function toggleDropdown(event) {
      event.stopPropagation();
      const dropdownBtn = event.currentTarget;
      const dropdownMenu = document.getElementById('dropdownMenu');

      dropdownBtn.classList.toggle('active');
      dropdownMenu.classList.toggle('active');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
      const dropdown = document.querySelector('.dropdown');
      const dropdownBtn = document.querySelector('.dropdown-btn');
      const dropdownMenu = document.getElementById('dropdownMenu');

      if (!dropdown.contains(event.target)) {
        dropdownBtn.classList.remove('active');
        dropdownMenu.classList.remove('active');
      }
    });

    // Close dropdown when clicking on a menu item
    document.querySelectorAll('.dropdown-item').forEach(function(item) {
      item.addEventListener('click', function() {
        const dropdownBtn = document.querySelector('.dropdown-btn');
        const dropdownMenu = document.getElementById('dropdownMenu');

        dropdownBtn.classList.remove('active');
        dropdownMenu.classList.remove('active');
      });
    });
  </script>
</body>
</html>
