<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Pengguna - Burger Plenger</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/burger.css'])
  <style>
    /* Edit User Page Styles */
    .edit-user-container {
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
      max-width: 800px;
      margin: 0 auto;
      width: 100%;
    }

    /* User Info Card */
    .user-info-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 24px;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .user-info-avatar {
      width: 64px;
      height: 64px;
      background: var(--orange);
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: 700;
      font-size: 1.8rem;
      flex-shrink: 0;
    }

    .user-info-details {
      flex: 1;
    }

    .user-info-name {
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 4px;
    }

    .user-info-email {
      font-size: .9rem;
      color: var(--text-muted);
      margin-bottom: 8px;
    }

    .user-info-role {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: .75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .05em;
    }

    .user-info-role.superadmin {
      background: rgba(168,85,247,.15);
      color: #a855f7;
    }

    .user-info-role.admin {
      background: rgba(59,130,246,.15);
      color: #3b82f6;
    }

    .user-info-role.employee {
      background: rgba(34,197,94,.15);
      color: #22c55e;
    }

    /* Form Card */
    .form-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 32px;
    }

    .form-header {
      margin-bottom: 32px;
    }

    .form-header h2 {
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 8px;
    }

    .form-header p {
      font-size: .9rem;
      color: var(--text-muted);
    }

    .form-group {
      margin-bottom: 24px;
    }

    .form-label {
      display: block;
      font-size: .9rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 8px;
    }

    .form-input {
      width: 100%;
      padding: 14px 16px;
      background: var(--bg-2);
      border: 1.5px solid var(--border);
      border-radius: 12px;
      color: var(--text);
      font-size: 1rem;
      font-family: var(--font-body);
      transition: all .2s var(--transition);
    }

    .form-input:focus {
      outline: none;
      border-color: var(--orange);
      box-shadow: 0 0 0 3px rgba(255,72,0,.1);
    }

    .form-input::placeholder {
      color: var(--text-muted);
    }

    .form-select {
      width: 100%;
      padding: 14px 16px;
      background: var(--bg-2);
      border: 1.5px solid var(--border);
      border-radius: 12px;
      color: var(--text);
      font-size: 1rem;
      font-family: var(--font-body);
      transition: all .2s var(--transition);
      cursor: pointer;
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23888' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 16px center;
    }

    .form-select:focus {
      outline: none;
      border-color: var(--orange);
      box-shadow: 0 0 0 3px rgba(255,72,0,.1);
    }

    .form-help {
      font-size: .8rem;
      color: var(--text-muted);
      margin-top: 6px;
    }

    .form-actions {
      display: flex;
      gap: 16px;
      margin-top: 32px;
      padding-top: 32px;
      border-top: 1px solid var(--border);
    }

    .form-submit {
      padding: 10px 20px;
      background: var(--orange);
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 0.875rem;
      font-weight: 600;
      font-family: var(--font-body);
      cursor: pointer;
      transition: all .2s var(--transition);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .form-submit:hover {
      background: var(--orange-dk);
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(255,72,0,.3);
    }

    .form-cancel {
      padding: 16px 24px;
      background: var(--bg-card);
      color: var(--text);
      border: 1px solid var(--border);
      border-radius: 12px;
      font-size: 1rem;
      font-weight: 700;
      font-family: var(--font-body);
      cursor: pointer;
      transition: all .2s var(--transition);
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .form-cancel:hover {
      background: var(--bg-2);
      border-color: var(--text-muted);
    }

    /* Error Messages */
    .error-message {
      background: rgba(239,68,68,.1);
      border: 1.5px solid rgba(239,68,68,.3);
      border-radius: 12px;
      padding: 16px;
      margin-bottom: 24px;
      color: #ef4444;
      font-size: .9rem;
    }

    .error-message ul {
      margin: 8px 0 0 0;
      padding-left: 20px;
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

      .user-info-card {
        flex-direction: column;
        text-align: center;
      }

      .form-card {
        padding: 24px;
      }

      .form-actions {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <div class="edit-user-container">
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
          <h1>Edit Pengguna</h1>
          <p>Perbarui informasi dan role pengguna</p>
        </div>
        <div class="header-actions">
          <a href="/admin/users" class="header-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="19" y1="12" x2="5" y2="12"></line>
              <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali
          </a>
        </div>
      </header>

      <!-- Content -->
      <div class="admin-content">
        <!-- User Info Card -->
        <div class="user-info-card">
          <div class="user-info-avatar">
            {{ strtoupper(substr($user->name, 0, 1)) }}
          </div>
          <div class="user-info-details">
            <div class="user-info-name">{{ $user->name }}</div>
            <div class="user-info-email">{{ $user->email }}</div>
            <span class="user-info-role {{ $user->role }}">
              @if($user->role === 'superadmin')
                Superadmin
              @else
                Admin
              @endif
            </span>
          </div>
        </div>

        <div class="form-card">
          <div class="form-header">
            <h2>Edit Informasi Pengguna</h2>
            <p>Perbarui data pengguna di bawah ini</p>
          </div>

          <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            @if ($errors->any())
              <div class="error-message">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <!-- Name -->
            <div class="form-group">
              <label class="form-label" for="name">Nama Lengkap</label>
              <input
                type="text"
                id="name"
                name="name"
                class="form-input"
                placeholder="Contoh: John Doe"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
              />
            </div>

            <!-- Email -->
            <div class="form-group">
              <label class="form-label" for="email">Alamat Email</label>
              <input
                type="email"
                id="email"
                name="email"
                class="form-input"
                placeholder="contoh@email.com"
                value="{{ old('email', $user->email) }}"
                required
              />
            </div>

            <!-- Password (Optional) -->
            <div class="form-group">
              <label class="form-label" for="password">Password Baru</label>
              <input
                type="password"
                id="password"
                name="password"
                class="form-input"
                placeholder="Kosongkan jika tidak ingin mengubah"
              />
              <div class="form-help">Kosongkan jika tidak ingin mengubah password (minimal 8 karakter)</div>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
              <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
              <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-input"
                placeholder="Ulangi password baru"
              />
            </div>

            <!-- Role -->
            <div class="form-group">
              <label class="form-label" for="role">Role Pengguna</label>
              <select id="role" name="role" class="form-select" required>
                <option value="superadmin" {{ $user->role === 'superadmin' ? 'selected' : '' }}>
                  Superadmin - Akses penuh ke semua fitur
                </option>
                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>
                  Admin - Akses manajemen pesanan dan produk
                </option>
              </select>
              <div class="form-help">Pilih role sesuai dengan tanggung jawab pengguna</div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
              <a href="/admin/users" class="form-cancel">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                  <line x1="19" y1="12" x2="5" y2="12"></line>
                  <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Batal
              </a>
              <button type="submit" class="form-submit">
                Simpan
              </button>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>
</body>
</html>
