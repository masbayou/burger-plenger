<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin - Burger Plenger</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/burger.css'])
  <style>
    /* Admin Dashboard Styles */
    .admin-layout {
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
      background: var(--orange);
      border: none;
      border-radius: 10px;
      color: #fff;
      font-size: .9rem;
      font-weight: 600;
      cursor: pointer;
      transition: all .2s var(--transition);
      text-decoration: none;
    }

    .header-btn:hover {
      background: var(--orange-dk);
      transform: translateY(-2px);
    }

    .header-btn svg {
      width: 18px;
      height: 18px;
    }

    .admin-content {
      padding: 32px;
    }

    /* Stats Cards */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
      margin-bottom: 32px;
    }

    .stat-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 24px;
      transition: all .3s var(--transition);
    }

    .stat-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 24px rgba(0,0,0,.3);
    }

    .stat-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 16px;
    }

    .stat-icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
    }

    .stat-icon.orange {
      background: rgba(255,72,0,.15);
    }

    .stat-icon.green {
      background: rgba(34,197,94,.15);
    }

    .stat-icon.blue {
      background: rgba(59,130,246,.15);
    }

    .stat-icon.purple {
      background: rgba(168,85,247,.15);
    }

    .stat-icon svg {
      width: 24px;
      height: 24px;
    }

    .stat-icon.orange svg {
      color: var(--orange);
    }

    .stat-icon.green svg {
      color: #22c55e;
    }

    .stat-icon.blue svg {
      color: #3b82f6;
    }

    .stat-icon.purple svg {
      color: #a855f7;
    }

    .stat-title {
      font-size: .85rem;
      color: var(--text-muted);
      font-weight: 600;
      margin-bottom: 8px;
    }

    .stat-value {
      font-size: 2rem;
      font-weight: 800;
      color: var(--text);
      margin-bottom: 8px;
    }

    .stat-change {
      font-size: .8rem;
      display: flex;
      align-items: center;
      gap: 4px;
    }

    .stat-change.positive {
      color: #22c55e;
    }

    .stat-change.negative {
      color: #ef4444;
    }

    .stat-change.neutral {
      color: var(--text-muted);
    }

    /* Content Cards */
    .content-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
      gap: 24px;
    }

    .content-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
    }

    .card-header {
      padding: 20px 24px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .card-title {
      font-size: 1rem;
      font-weight: 700;
      color: var(--text);
      margin: 0;
    }

    .card-action {
      color: var(--orange);
      font-size: .85rem;
      font-weight: 600;
      text-decoration: none;
    }

    .card-action:hover {
      text-decoration: underline;
    }

    .card-body {
      padding: 24px;
    }

    /* Order List */
    .order-list {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .order-item {
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 16px;
      background: var(--bg-2);
      border-radius: 12px;
      border: 1px solid var(--border);
      transition: all .2s var(--transition);
    }

    .order-item:hover {
      border-color: var(--orange);
    }

    .order-icon {
      width: 40px;
      height: 40px;
      background: var(--orange);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: 700;
      font-size: .9rem;
      flex-shrink: 0;
    }

    .order-details {
      flex: 1;
    }

    .order-id {
      font-size: .9rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 4px;
    }

    .order-info {
      font-size: .85rem;
      color: var(--text-muted);
    }

    .order-status {
      padding: 6px 12px;
      border-radius: 20px;
      font-size: .75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .05em;
    }

    .order-status.pending {
      background: rgba(251,191,36,.1);
      color: #fbbf24;
    }

    .order-status.completed {
      background: rgba(34,197,94,.1);
      color: #22c55e;
    }

    .order-status.processing {
      background: rgba(59,130,246,.1);
      color: #3b82f6;
    }

    /* Product List */
    .product-list {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .product-item {
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 16px;
      background: var(--bg-2);
      border-radius: 12px;
      border: 1px solid var(--border);
      transition: all .2s var(--transition);
    }

    .product-item:hover {
      border-color: var(--orange);
    }

    .product-item-image {
      width: 60px;
      height: 60px;
      border-radius: 10px;
      overflow: hidden;
      background: var(--bg-2);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .product-item-details {
      flex: 1;
    }

    .product-item-name {
      font-size: .9rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 6px;
    }

    .product-item-meta {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .product-item-price {
      font-size: .85rem;
      font-weight: 600;
      color: var(--orange);
    }

    .product-item-category {
      font-size: .75rem;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 12px;
      text-transform: uppercase;
      letter-spacing: .05em;
    }

    .product-item-category.burger {
      background: rgba(255,72,0,.1);
      color: var(--orange);
    }

    .product-item-category.side {
      background: rgba(251,191,36,.1);
      color: #fbbf24;
    }

    .product-item-category.drink {
      background: rgba(59,130,246,.1);
      color: #3b82f6;
    }

    .product-item-category.dessert {
      background: rgba(168,85,247,.1);
      color: #a855f7;
    }

    .product-item-status {
      padding: 6px 10px;
      border-radius: 20px;
      font-size: .75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .05em;
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }

    .product-item-status.available {
      background: rgba(34,197,94,.15);
      color: #22c55e;
    }

    .product-item-status.unavailable {
      background: rgba(239,68,68,.15);
      color: #ef4444;
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 40px 20px;
    }

    .empty-state svg {
      width: 64px;
      height: 64px;
      color: var(--text-muted);
      margin-bottom: 16px;
      opacity: .5;
    }

    .empty-state h3 {
      font-size: 1rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 8px;
    }

    .empty-state p {
      font-size: .85rem;
      color: var(--text-muted);
    }

    /* Responsive */
    @media (max-width: 1024px) {
      .admin-sidebar {
        width: 220px;
      }

      .admin-main {
        margin-left: 220px;
      }

      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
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
      }

      .header-title h1 {
        font-size: 1.4rem;
      }

      .admin-content {
        padding: 20px;
      }

      .stats-grid {
        grid-template-columns: 1fr;
      }

      .content-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="admin-layout">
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
          <a href="/admin/dashboard" class="nav-item active">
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
          <a href="/admin/products" class="nav-item">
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
              @elseif(auth()->user()->role === 'admin')
                Admin
              @else
                Employee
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
          <h1>Dashboard</h1>
          <p>Selamat datang di panel admin Burger Plenger</p>
        </div>
        <div class="header-actions">
          <a href="/admin/orders/create" class="header-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="12" y1="5" x2="12" y2="19"></line>
              <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Pesanan Baru
          </a>
        </div>
      </header>

      <!-- Content -->
      <div class="admin-content">
        <!-- Stats Grid -->
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-header">
              <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                  <line x1="3" y1="6" x2="21" y2="6"></line>
                  <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
              </div>
            </div>
            <div class="stat-title">Total Pesanan</div>
            <div class="stat-value">{{ $stats['total_orders'] }}</div>
            <div class="stat-change {{ $stats['total_orders'] > 0 ? 'positive' : 'neutral' }}">
              @if($stats['total_orders'] > 0)
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                  <polyline points="17 6 23 6 23 12"></polyline>
                </svg>
                <span>{{ $stats['total_orders'] }} pesanan</span>
              @else
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="10"></circle>
                  <line x1="12" y1="8" x2="12" y2="12"></line>
                  <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span>Belum ada pesanan</span>
              @endif
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-header">
              <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                </svg>
              </div>
            </div>
            <div class="stat-title">Total Produk</div>
            <div class="stat-value">{{ $stats['total_products'] }}</div>
            <div class="stat-change {{ $stats['total_products'] > 0 ? 'positive' : 'neutral' }}">
              @if($stats['total_products'] > 0)
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                  <polyline points="17 6 23 6 23 12"></polyline>
                </svg>
                <span>{{ $stats['total_products'] }} produk aktif</span>
              @else
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="10"></circle>
                  <line x1="12" y1="8" x2="12" y2="12"></line>
                  <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span>Belum ada produk</span>
              @endif
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-header">
              <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                </svg>
              </div>
            </div>
            <div class="stat-title">Total Promo</div>
            <div class="stat-value">{{ $stats['total_promos'] }}</div>
            <div class="stat-change {{ $stats['active_promos'] > 0 ? 'positive' : 'neutral' }}">
              @if($stats['active_promos'] > 0)
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                  <polyline points="17 6 23 6 23 12"></polyline>
                </svg>
                <span>{{ $stats['active_promos'] }} promo aktif</span>
              @else
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="10"></circle>
                  <line x1="12" y1="8" x2="12" y2="12"></line>
                  <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span>Belum ada promo</span>
              @endif
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-header">
              <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="9" cy="7" r="4"></circle>
                  <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                  <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
              </div>
            </div>
            <div class="stat-title">Total Pengguna</div>
            <div class="stat-value">{{ $stats['total_users'] }}</div>
            <div class="stat-change {{ $stats['total_users'] > 1 ? 'positive' : 'neutral' }}">
              @if($stats['total_users'] > 1)
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                  <polyline points="17 6 23 6 23 12"></polyline>
                </svg>
                <span>{{ $stats['total_users'] }} user terdaftar</span>
              @else
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="10"></circle>
                  <line x1="12" y1="8" x2="12" y2="12"></line>
                  <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span>Superadmin saja</span>
              @endif
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-header">
              <div class="stat-icon purple">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="12" y1="1" x2="12" y2="23"></line>
                  <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
              </div>
            </div>
            <div class="stat-title">Total Pendapatan</div>
            <div class="stat-value">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
            <div class="stat-change {{ $stats['total_revenue'] > 0 ? 'positive' : 'neutral' }}">
              @if($stats['total_revenue'] > 0)
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                  <polyline points="17 6 23 6 23 12"></polyline>
                </svg>
                <span>Pendapatan bulan ini</span>
              @else
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="10"></circle>
                  <line x1="12" y1="8" x2="12" y2="12"></line>
                  <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span>Belum ada pendapatan</span>
              @endif
            </div>
          </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
          <!-- Recent Orders -->
          <div class="content-card">
            <div class="card-header">
              <h2 class="card-title">Pesanan Terbaru</h2>
              <a href="/admin/orders" class="card-action">Lihat Semua</a>
            </div>
            <div class="card-body">
              @if(empty($recentOrders))
                <div class="empty-state">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"></path>
                    <rect x="9" y="3" width="6" height="4" rx="1"></rect>
                    <path d="M9 14l2 2 4-4"></path>
                  </svg>
                  <h3>Belum ada pesanan</h3>
                  <p>Pesanan baru akan muncul di sini</p>
                </div>
              @else
                <div class="order-list">
                  @foreach($recentOrders as $order)
                    <div class="order-item">
                      <div class="order-icon">{{ substr($order->id, 0, 1) }}</div>
                      <div class="order-details">
                        <div class="order-id">#{{ $order->id }}</div>
                        <div class="order-info">{{ $order->customer_name }} • {{ $order->total_items }} item</div>
                      </div>
                      <span class="order-status {{ $order->status }}">{{ $order->status }}</span>
                    </div>
                  @endforeach
                </div>
              @endif
            </div>
          </div>

          <!-- Recent Products -->
          <div class="content-card">
            <div class="card-header">
              <h2 class="card-title">Produk Terbaru</h2>
              <a href="/admin/products" class="card-action">Lihat Semua</a>
            </div>
            <div class="card-body">
              @if(empty($recentProducts))
                <div class="empty-state">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                  </svg>
                  <h3>Belum ada produk</h3>
                  <p>Produk baru akan muncul di sini</p>
                </div>
              @else
                <div class="product-list">
                  @foreach($recentProducts as $product)
                    <div class="product-item">
                      <div class="product-item-image">
                        @if($product->image)
                          @if($product->image_adjustments && !empty($product->image_adjustments))
                            <img
                              src="{{ asset('storage/' . $product->image) }}"
                              alt="{{ $product->name }}"
                              style="width: 100%; height: 100%; object-fit: cover; transform: rotate({{$product->image_adjustments['rotation'] ?? 0}}deg) scaleX({{$product->image_adjustments['scaleX'] ?? 1}}) scaleY({{$product->image_adjustments['scaleY'] ?? 1}});"
                            />
                          @else
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;" />
                          @endif
                        @else
                          <span style="font-size: 1.5rem;">🍔</span>
                        @endif
                      </div>
                      <div class="product-item-details">
                        <div class="product-item-name">{{ $product->name }}</div>
                        <div class="product-item-meta">
                          <span class="product-item-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                          <span class="product-item-category {{ $product->category }}">
                            {{ ucfirst($product->category) }}
                          </span>
                        </div>
                      </div>
                      <span class="product-item-status {{ $product->status }}">
                        @if($product->status === 'available')
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                          </svg>
                        @else
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                          </svg>
                        @endif
                      </span>
                    </div>
                  @endforeach
                </div>
              @endif
            </div>
          </div>

          <!-- Recent Promos -->
          <div class="content-card">
            <div class="card-header">
              <h2 class="card-title">Promo Terbaru</h2>
              <a href="/admin/promos" class="card-action">Lihat Semua</a>
            </div>
            <div class="card-body">
              @if(empty($recentPromos))
                <div class="empty-state">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                  </svg>
                  <h3>Belum ada promo</h3>
                  <p>Promo baru akan muncul di sini</p>
                </div>
              @else
                <div style="display: flex; flex-direction: column; gap: 12px;">
                  @foreach($recentPromos as $promo)
                    <div style="display: flex; gap: 12px; padding: 12px; background: var(--bg-2); border-radius: 10px; align-items: center;">
                      <div style="width: 60px; height: 60px; background: var(--bg); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 2rem; flex-shrink: 0; overflow: hidden;">
                        @if($promo->image)
                          <img src="{{ asset('storage/' . $promo->image) }}" alt="{{ $promo->title }}" style="width: 100%; height: 100%; object-fit: cover;" />
                        @else
                          🎁
                        @endif
                      </div>
                      <div style="flex: 1; min-width: 0;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                          <h4 style="margin: 0; font-size: 0.95rem; font-weight: 600; color: var(--text); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $promo->title }}</h4>
                          @if($promo->is_featured)
                            <span style="padding: 2px 8px; background: rgba(255,72,0,.2); color: var(--orange); border-radius: 20px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap;">Featured</span>
                          @endif
                        </div>
                        <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ Str::limit($promo->description, 60) }}</p>
                        <div style="display: flex; gap: 8px; margin-top: 4px;">
                          @if($promo->label)
                            <span style="padding: 2px 8px; background: {{ $promo->label_color ? $promo->label_color : 'rgba(255,72,0,.2)' }}; color: #fff; border-radius: 20px; font-size: 0.7rem; font-weight: 700; white-space: nowrap;">{{ $promo->label }}</span>
                          @endif
                          <span style="padding: 2px 8px; background: {{ $promo->is_active ? 'rgba(16,185,129,.2)' : 'rgba(107,114,128,.2)' }}; color: {{ $promo->is_active ? '#10B981' : '#6B7280' }}; border-radius: 20px; font-size: 0.7rem; font-weight: 600; white-space: nowrap;">{{ $promo->is_active ? 'Aktif' : 'Tidak Aktif' }}</span>
                        </div>
                      </div>
                      <a href="/admin/promos/{{ $promo->id }}/edit" style="padding: 8px; background: var(--bg); border: 1px solid var(--border); border-radius: 8px; color: var(--text-muted); transition: all 0.2s; white-space: nowrap;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16">
                          <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                          <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                      </a>
                    </div>
                  @endforeach
                </div>
              @endif
            </div>
          </div>

          <!-- Quick Actions -->
          <div class="content-card">
            <div class="card-header">
              <h2 class="card-title">Aksi Cepat</h2>
            </div>
            <div class="card-body">
              <div style="display: flex; flex-direction: column; gap: 12px;">
                <a href="/admin/products/create" class="header-btn" style="justify-content: flex-start;">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                  </svg>
                  Tambah Produk Baru
                </a>
                <a href="/admin/promos/create" class="header-btn" style="justify-content: flex-start;">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                  </svg>
                  Tambah Promo Baru
                </a>
                <a href="/admin/orders/create" class="header-btn" style="justify-content: flex-start;">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                  </svg>
                  Buat Pesanan Manual
                </a>
                <a href="/admin/users/create" class="header-btn" style="justify-content: flex-start;">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                  </svg>
                  Tambah Pengguna Baru
                </a>
                <a href="/admin/reports/sales" class="header-btn" style="justify-content: flex-start;">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                  </svg>
                  Lihat Laporan Penjualan
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  @if (session('success'))
    <script>
      alert('{{ session('success') }}');
    </script>
  @endif
</body>
</html>
