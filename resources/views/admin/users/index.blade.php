          <a href="/admin/promos" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
            </svg>
            Promo
          </a>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Management - Burger Plenger</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/burger.css'])
  <style>
    /* Users Page Styles */
    .users-layout {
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

    /* Users Table */
    .users-table-wrapper {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
    }

    .users-table {
      width: 100%;
      border-collapse: collapse;
    }

    .users-table thead {
      background: var(--bg-2);
      border-bottom: 1px solid var(--border);
    }

    .users-table th {
      padding: 16px 20px;
      text-align: left;
      font-size: .85rem;
      font-weight: 700;
      color: var(--text-muted);
      letter-spacing: .05em;
      text-transform: uppercase;
    }

    .users-table tbody tr {
      border-bottom: 1px solid var(--border);
      transition: all .2s var(--transition);
    }

    .users-table tbody tr:hover {
      background: var(--bg-2);
    }

    .users-table tbody tr:last-child {
      border-bottom: none;
    }

    .users-table td {
      padding: 20px;
      vertical-align: middle;
    }

    /* User Info Cell */
    .user-cell {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .user-cell-avatar {
      width: 48px;
      height: 48px;
      background: var(--orange);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: 700;
      font-size: 1.2rem;
      flex-shrink: 0;
    }

    .user-cell-info {
      flex: 1;
    }

    .user-cell-name {
      font-size: 1rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 4px;
    }

    .user-cell-email {
      font-size: .85rem;
      color: var(--text-muted);
    }

    /* Role Badges */
    .role-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      border-radius: 20px;
      font-size: .8rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .05em;
    }

    .role-badge.superadmin {
      background: rgba(168,85,247,.15);
      color: #a855f7;
    }

    .role-badge.admin {
      background: rgba(59,130,246,.15);
      color: #3b82f6;
    }

    .role-badge.employee {
      background: rgba(34,197,94,.15);
      color: #22c55e;
    }

    /* Action Buttons */
    .action-buttons {
      display: flex;
      gap: 8px;
    }

    .action-btn {
      padding: 8px 12px;
      border: 1px solid var(--border);
      border-radius: 8px;
      background: var(--bg-2);
      color: var(--text-muted);
      font-size: .85rem;
      font-weight: 600;
      cursor: pointer;
      transition: all .2s var(--transition);
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .action-btn:hover {
      background: var(--bg-card);
      border-color: var(--text-muted);
      color: var(--text);
    }

    .action-btn.edit:hover {
      border-color: #3b82f6;
      color: #3b82f6;
    }

    .action-btn.delete:hover {
      border-color: #ef4444;
      color: #ef4444;
    }

    .action-btn svg {
      width: 16px;
      height: 16px;
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 80px 20px;
    }

    .empty-state svg {
      width: 80px;
      height: 80px;
      color: var(--text-muted);
      margin-bottom: 24px;
      opacity: .5;
    }

    .empty-state h3 {
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 12px;
    }

    .empty-state p {
      font-size: .95rem;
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

      .users-table {
        font-size: .9rem;
      }

      .users-table th,
      .users-table td {
        padding: 12px;
      }

      .user-cell {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
      }

      .action-buttons {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <div class="users-layout">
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
          <a href="/admin/users" class="nav-item active">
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
          <h1>Manajemen Pengguna</h1>
          <p>Kelola akses dan peran pengguna sistem</p>
        </div>
        <div class="header-actions">
          <a href="/admin/users/create" class="header-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="12" y1="5" x2="12" y2="19"></line>
              <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Pengguna
          </a>
        </div>
      </header>

      <!-- Content -->
      <div class="admin-content">
        @if(session('success'))
          <div style="background: rgba(34,197,94,.1); border: 1.5px solid rgba(34,197,94,.3); border-radius: 12px; padding: 16px; margin-bottom: 24px; color: #22c55e; font-size: .9rem;">
            {{ session('success') }}
          </div>
        @endif

        @if(session('error'))
          <div style="background: rgba(239,68,68,.1); border: 1.5px solid rgba(239,68,68,.3); border-radius: 12px; padding: 16px; margin-bottom: 24px; color: #ef4444; font-size: .9rem;">
            {{ session('error') }}
          </div>
        @endif

        @if($users->count() > 0)
          <div class="users-table-wrapper">
            <table class="users-table">
              <thead>
                <tr>
                  <th>Pengguna</th>
                  <th>Role</th>
                  <th>Terdaftar</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($users as $user)
                  <tr>
                    <td>
                      <div class="user-cell">
                        <div class="user-cell-avatar">
                          {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="user-cell-info">
                          <div class="user-cell-name">{{ $user->name }}</div>
                          <div class="user-cell-email">{{ $user->email }}</div>
                        </div>
                      </div>
                    </td>
                    <td>
                      <span class="role-badge {{ $user->role }}">
                        @if($user->role === 'superadmin')
                          Superadmin
                        @elseif($user->role === 'admin')
                          Admin
                        @else
                          Employee
                        @endif
                      </span>
                    </td>
                    <td>
                      <div style="font-size: .9rem; color: var(--text-muted);">
                        {{ $user->created_at->format('d M Y') }}
                      </div>
                    </td>
                    <td>
                      <div class="action-buttons">
                        <a href="{{ route('admin.users.edit', $user) }}" class="action-btn edit">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                          </svg>
                          Edit
                        </a>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="action-btn delete">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                              <polyline points="3 6 5 6 21 6"></polyline>
                              <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                            Hapus
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="9" cy="7" r="4"></circle>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            <h3>Belum ada pengguna</h3>
            <p>Belum ada pengguna yang terdaftar di sistem</p>
            <a href="/admin/users/create" class="header-btn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
              </svg>
              Tambah Pengguna Pertama
            </a>
          </div>
        @endif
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
