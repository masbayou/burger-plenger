<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Promo - Burger Plenger</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/burger.css'])
  <style>
    .promos-container {
      min-height: 100vh;
      display: flex;
      background: var(--bg);
    }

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
      text-decoration: none;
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
      width: 18px;
      height: 18px;
      flex-shrink: 0;
    }

    .main-content {
      flex: 1;
      margin-left: 260px;
      padding: 32px;
    }

    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 32px;
    }

    .page-title {
      font-family: var(--font-display);
      font-size: 2.5rem;
      letter-spacing: .05em;
      color: var(--text);
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 24px;
      border-radius: 10px;
      font-size: .9rem;
      font-weight: 600;
      text-decoration: none;
      transition: all .2s var(--transition);
      cursor: pointer;
      border: none;
    }

    .btn-primary {
      background: var(--orange);
      color: #fff;
    }

    .btn-primary:hover {
      background: var(--orange-dk);
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(255,72,0,.3);
    }

    .promos-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
      gap: 24px;
    }

    .promo-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
      transition: all .3s var(--transition);
    }

    .promo-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 24px rgba(0,0,0,.1);
      border-color: var(--orange);
    }

    .promo-image {
      width: 100%;
      height: 200px;
      background: var(--bg-2);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
      position: relative;
      overflow: hidden;
    }

    .promo-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .promo-badge {
      position: absolute;
      top: 12px;
      right: 12px;
      padding: 6px 14px;
      background: rgba(0,0,0,.7);
      color: #fff;
      border-radius: 20px;
      font-size: .75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .05em;
      backdrop-filter: blur(10px);
    }

    .promo-badge.featured {
      background: var(--orange);
    }

    .promo-content {
      padding: 20px;
    }

    .promo-label {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: .7rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .05em;
      margin-bottom: 12px;
    }

    .promo-label.hot {
      background: rgba(255,72,0,.2);
      color: var(--orange);
    }

    .promo-label.new {
      background: rgba(59,130,246,.2);
      color: #3B82F6;
    }

    .promo-title {
      font-family: var(--font-display);
      font-size: 1.5rem;
      letter-spacing: .05em;
      color: var(--text);
      margin-bottom: 8px;
    }

    .promo-description {
      color: var(--text-muted);
      font-size: .9rem;
      line-height: 1.6;
      margin-bottom: 16px;
    }

    .promo-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-bottom: 16px;
      padding-top: 16px;
      border-top: 1px solid var(--border);
    }

    .meta-item {
      font-size: .8rem;
      color: var(--text-muted);
    }

    .meta-item strong {
      color: var(--text);
    }

    .promo-actions {
      display: flex;
      gap: 8px;
    }

    .btn-sm {
      padding: 8px 16px;
      font-size: .85rem;
    }

    .btn-outline {
      background: transparent;
      border: 1px solid var(--border);
      color: var(--text);
    }

    .btn-outline:hover {
      background: rgba(255,255,255,.05);
      border-color: var(--text-muted);
    }

    .btn-danger {
      background: rgba(239,68,68,.1);
      color: #EF4444;
      border: 1px solid rgba(239,68,68,.2);
    }

    .btn-danger:hover {
      background: rgba(239,68,68,.2);
      border-color: #EF4444;
    }

    .status-dot {
      display: inline-block;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      margin-right: 6px;
    }

    .status-dot.active {
      background: #10B981;
      box-shadow: 0 0 10px rgba(16,185,129,.5);
    }

    .status-dot.inactive {
      background: #6B7280;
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
      letter-spacing: .05em;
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
  <div class="promos-container">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
      <div class="sidebar-header">
        <a href="/admin/dashboard" class="sidebar-logo">
          <span class="logo-icon">🍔</span>
          <span>BURGER <strong>PLENGER</strong></span>
        </a>
      </div>

      <nav class="sidebar-nav">
        <div class="nav-section">
          <div class="nav-section-title">Main</div>
          <a href="/admin/dashboard" class="nav-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            Dashboard
          </a>
        </div>

        <div class="nav-section">
          <div class="nav-section-title">Menu</div>
          <a href="/admin/products" class="nav-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
            Produk
          </a>
          <a href="/admin/promos" class="nav-item active">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
            </svg>
            Promo
          </a>
        </div>

        <div class="nav-section">
          <div class="nav-section-title">Order</div>
          <a href="/admin/orders" class="nav-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            Pesanan
          </a>
        </div>

        <div class="nav-section">
          <div class="nav-section-title">Users</div>
          <a href="/admin/users" class="nav-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            Pengguna
          </a>
        </div>

        <div class="nav-section">
          <div class="nav-section-title">Laporan</div>
          <a href="/admin/reports/sales" class="nav-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            Penjualan
          </a>
        </div>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <div class="page-header">
        <h1 class="page-title">Promo</h1>
        <a href="/admin/promos/create" class="btn btn-primary">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
          </svg>
          Tambah Promo
        </a>
      </div>

      @if($promos->isNotEmpty())
        <div class="promos-grid">
          @foreach($promos as $promo)
            <div class="promo-card">
              <div class="promo-image">
                @if($promo->image)
                  <img src="{{ asset('storage/' . $promo->image) }}" alt="{{ $promo->title }}">
                @else
                  🎁
                @endif

                @if($promo->is_featured)
                  <span class="promo-badge featured">Featured</span>
                @endif
              </div>

              <div class="promo-content">
                @if($promo->label)
                  <span class="promo-label {{ $promo->label == 'HOT' ? 'hot' : ($promo->label == 'NEW' ? 'new' : '') }}">
                    {{ $promo->label }}
                  </span>
                @endif

                <h3 class="promo-title">{{ $promo->title }}</h3>
                <p class="promo-description">{{ Str::limit($promo->description, 100) }}</p>

                <div class="promo-meta">
                  <div class="meta-item">
                    <span class="status-dot {{ $promo->is_active ? 'active' : 'inactive' }}"></span>
                    <strong>{{ $promo->is_active ? 'Aktif' : 'Tidak Aktif' }}</strong>
                  </div>

                  @if($promo->start_date && $promo->end_date)
                    <div class="meta-item">
                      <strong>{{ $promo->start_date->format('d M') }}</strong> -
                      <strong>{{ $promo->end_date->format('d M Y') }}</strong>
                    </div>
                  @endif

                  @if($promo->sort_order > 0)
                    <div class="meta-item">
                      Urutan: <strong>{{ $promo->sort_order }}</strong>
                    </div>
                  @endif
                </div>

                <div class="promo-actions">
                  <a href="/admin/promos/{{ $promo->id }}/edit" class="btn btn-outline btn-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit
                  </a>

                  <form action="/admin/promos/{{ $promo->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus promo ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                      Hapus
                    </button>
                  </form>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="empty-state">
          <div class="empty-state-icon">🎁</div>
          <h3 class="empty-state-title">Belum Ada Promo</h3>
          <p class="empty-state-text">Mulai tambahkan promo menarik untuk pelanggan Anda!</p>
          <br>
          <a href="/admin/promos/create" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Promo Pertama
          </a>
        </div>
      @endif
    </main>
  </div>
</body>
</html>
