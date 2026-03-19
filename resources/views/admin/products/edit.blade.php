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
  <title>Edit Produk - Burger Plenger</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/burger.css'])
  <style>
    /* Create Product Page Styles */
    .create-product-container {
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

    .form-textarea {
      width: 100%;
      padding: 14px 16px;
      background: var(--bg-2);
      border: 1.5px solid var(--border);
      border-radius: 12px;
      color: var(--text);
      font-size: 1rem;
      font-family: var(--font-body);
      transition: all .2s var(--transition);
      min-height: 120px;
      resize: vertical;
    }

    .form-textarea:focus {
      outline: none;
      border-color: var(--orange);
      box-shadow: 0 0 0 3px rgba(255,72,0,.1);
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

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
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

    .form-checkbox-label {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      font-size: 0.95rem;
      color: var(--text);
    }

    .form-checkbox-label input[type="checkbox"] {
      width: 18px;
      height: 18px;
      accent-color: var(--orange);
      cursor: pointer;
    }

    .form-help {
      display: block;
      margin-top: 6px;
      font-size: 0.8rem;
      color: var(--text-muted);
    }

    /* Image Upload */
    .image-upload {
      position: relative;
    }

    .image-upload-area {
      border: 2px dashed var(--border);
      border-radius: 16px;
      padding: 40px 20px;
      text-align: center;
      background: var(--bg-2);
      cursor: pointer;
      transition: all .3s var(--transition);
      position: relative;
      overflow: hidden;
    }

    .image-upload-area:hover {
      border-color: var(--orange);
      background: rgba(255,72,0,.05);
    }

    .image-upload-area.drag-over {
      border-color: var(--orange);
      background: rgba(255,72,0,.1);
      transform: scale(1.02);
    }

    .image-upload-icon {
      font-size: 3rem;
      margin-bottom: 16px;
      opacity: 0.5;
    }

    .image-upload-text {
      font-size: 1rem;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 8px;
    }

    .image-upload-hint {
      font-size: .85rem;
      color: var(--text-muted);
      margin-bottom: 16px;
    }

    .image-upload-btn {
      padding: 10px 20px;
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 8px;
      color: var(--text);
      font-size: .9rem;
      font-weight: 600;
      cursor: pointer;
      transition: all .2s var(--transition);
      display: inline-block;
    }

    .image-upload-btn:hover {
      background: var(--bg-2);
      border-color: var(--orange);
      color: var(--orange);
    }

    .image-preview {
      display: none;
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      aspect-ratio: 16 / 9;
      background: var(--bg-2);
    }

    .image-preview.active {
      display: block;
    }

    .image-preview img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      transition: transform 0.3s ease;
    }

    .image-preview-remove {
      position: absolute;
      top: 16px;
      right: 16px;
      width: 40px;
      height: 40px;
      background: rgba(239,68,68,.9);
      border: none;
      border-radius: 50%;
      color: #fff;
      font-size: 1.2rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all .2s var(--transition);
    }

    .image-preview-remove:hover {
      background: #ef4444;
      transform: scale(1.1);
    }

    .image-adjust-controls {
      position: absolute;
      bottom: 16px;
      left: 16px;
      right: 16px;
      background: rgba(0,0,0,.85);
      backdrop-filter: blur(10px);
      border-radius: 12px;
      padding: 12px;
      display: none;
      gap: 6px;
      flex-wrap: wrap;
      z-index: 10;
    }

    .image-preview.active .image-adjust-controls {
      display: flex;
    }

    .adjust-btn {
      flex: 1;
      min-width: 45px;
      padding: 8px 10px;
      background: rgba(255,255,255,.1);
      border: 1px solid rgba(255,255,255,.2);
      border-radius: 8px;
      color: #fff;
      font-size: .75rem;
      font-weight: 600;
      cursor: pointer;
      transition: all .2s var(--transition);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 4px;
    }

    .adjust-btn:hover {
      background: rgba(255,255,255,.2);
      border-color: rgba(255,255,255,.3);
    }

    .adjust-btn svg {
      width: 16px;
      height: 16px;
    }

    .adjust-btn.active {
      background: var(--orange);
      border-color: var(--orange);
    }

    /* Crop Mode */
    .image-preview.crop-mode {
      cursor: crosshair;
    }

    .image-preview.crop-mode img {
      opacity: 0.5;
    }

    .crop-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      border: 2px dashed var(--orange);
      background: rgba(255,72,0,.1);
      display: none;
      pointer-events: none;
    }

    .image-preview.crop-mode .crop-overlay {
      display: block;
    }

    .crop-handles {
      position: absolute;
      width: 100%;
      height: 100%;
      display: none;
    }

    .image-preview.crop-mode .crop-handles {
      display: block;
    }

    .crop-handle {
      position: absolute;
      width: 12px;
      height: 12px;
      background: var(--orange);
      border: 2px solid #fff;
      border-radius: 50%;
    }

    .crop-handle.nw { top: -6px; left: -6px; cursor: nw-resize; }
    .crop-handle.ne { top: -6px; right: -6px; cursor: ne-resize; }
    .crop-handle.sw { bottom: -6px; left: -6px; cursor: sw-resize; }
    .crop-handle.se { bottom: -6px; right: -6px; cursor: se-resize; }

    .image-input {
      display: none;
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

      .form-card {
        padding: 24px;
      }

      .form-row {
        grid-template-columns: 1fr;
      }

      .form-actions {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <div class="create-product-container">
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
          <h1>Tambah Produk Baru</h1>
          <p>Tambah menu burger atau produk baru</p>
        </div>
        <div class="header-actions">
          <a href="/admin/products" class="header-btn">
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
        <div class="form-card">
          <div class="form-header">
            <h2>Edit Produk</h2>
            <p>Ubah informasi produk di bawah ini</p>
          </div>

          <form action="/admin/products/{{ $product->id }}" method="POST" enctype="multipart/form-data">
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

            <!-- Product Name -->
            <div class="form-group">
              <label class="form-label" for="name">Nama Produk</label>
              <input
                type="text"
                id="name"
                name="name"
                class="form-input"
                placeholder="Contoh: Burger Plenger Spesial"
                value="{{ old('name', $product->name) }}"
                required
                autofocus
              />
            </div>

            <!-- Description -->
            <div class="form-group">
              <label class="form-label" for="description">Deskripsi</label>
              <textarea
                id="description"
                name="description"
                class="form-textarea"
                placeholder="Jelaskan detail produk, bahan, dan rasa..."
              >{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Product Image -->
            <div class="form-group image-upload">
              <label class="form-label">Foto Produk</label>
              <input type="hidden" id="imageAdjustments" name="image_adjustments" value=''>
              <div class="image-upload-area" id="imageUploadArea">
                <input
                  type="file"
                  id="image"
                  name="image"
                  class="image-input"
                  accept="image/*"
                />
                <div class="image-upload-icon">📷</div>
                <div class="image-upload-text">Upload foto produk</div>
                <div class="image-upload-hint">Drag & drop atau klik untuk memilih file</div>
                <div class="image-upload-hint">PNG, JPG, hingga 5MB</div>
                <button type="button" class="image-upload-btn" onclick="document.getElementById('image').click()">
                  Pilih File
                </button>
              </div>
              <div class="image-preview {{ $product->image ? 'active' : '' }}" id="imagePreview">
                <img src="{{ $product->image ? asset('storage/' . $product->image) : '' }}" alt="Preview" id="previewImg" />
                <div class="crop-overlay" id="cropOverlay"></div>
                <div class="crop-handles" id="cropHandles">
                  <div class="crop-handle nw" data-handle="nw"></div>
                  <div class="crop-handle ne" data-handle="ne"></div>
                  <div class="crop-handle sw" data-handle="sw"></div>
                  <div class="crop-handle se" data-handle="se"></div>
                </div>
                <button type="button" class="image-preview-remove" onclick="removeImage()">×</button>
                <div class="image-adjust-controls">
                  <button type="button" class="adjust-btn" onclick="rotateImage(-90)" title="Putar Kiri">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                      <path d="M3 3v5h5"></path>
                    </svg>
                    -90°
                  </button>
                  <button type="button" class="adjust-btn" onclick="rotateImage(90)" title="Putar Kanan">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M21 12a9 9 0 1 1-9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
                      <path d="M21 3v5h-5"></path>
                    </svg>
                    +90°
                  </button>
                  <button type="button" class="adjust-btn" onclick="flipImage('horizontal')" title="Flip Horizontal">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M8 3H5a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h3"></path>
                      <path d="M16 3h3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-3"></path>
                      <path d="M12 20v2"></path>
                      <path d="M12 14v2"></path>
                      <path d="M12 8v2"></path>
                      <path d="M12 2v2"></path>
                    </svg>
                    ↔
                  </button>
                  <button type="button" class="adjust-btn" onclick="flipImage('vertical')" title="Flip Vertical">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M21 8v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5"></path>
                      <path d="M21 16v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3"></path>
                      <path d="M4 12H2"></path>
                      <path d="M10 12H8"></path>
                      <path d="M16 12h-2"></path>
                      <path d="M22 12h-2"></path>
                    </svg>
                    ↕
                  </button>
                  <button type="button" class="adjust-btn" onclick="adjustZoom(0.1)" title="Zoom In">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <circle cx="11" cy="11" r="8"></circle>
                      <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                      <line x1="11" y1="8" x2="11" y2="14"></line>
                      <line x1="8" y1="11" x2="14" y2="11"></line>
                    </svg>
                    +
                  </button>
                  <button type="button" class="adjust-btn" onclick="adjustZoom(-0.1)" title="Zoom Out">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <circle cx="11" cy="11" r="8"></circle>
                      <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                      <line x1="8" y1="11" x2="14" y2="11"></line>
                    </svg>
                    -
                  </button>
                  <button type="button" class="adjust-btn" onclick="resetAdjustments()" title="Reset">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
                      <path d="M21 3v5h-5"></path>
                      <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
                      <path d="M8 16H3v5"></path>
                    </svg>
                    Reset
                  </button>
                </div>
              </div>
            </div>

            <!-- Price and Category -->
            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="price">Harga (Rp)</label>
                <input
                  type="number"
                  id="price"
                  name="price"
                  class="form-input"
                  placeholder="25000"
                  value="{{ old('price', $product->price) }}"
                  required
                  min="0"
                />
              </div>

              <div class="form-group">
                <label class="form-label" for="category">Kategori</label>
                <select id="category" name="category" class="form-select" required>
                  <option value="">Pilih Kategori</option>
                  <option value="burger" {{ old('category', $product->category) === 'burger' ? 'selected' : '' }}>
                    Burger
                  </option>
                  <option value="side" {{ old('category', $product->category) === 'side' ? 'selected' : '' }}>
                    Side Dish
                  </option>
                  <option value="drink" {{ old('category', $product->category) === 'drink' ? 'selected' : '' }}>
                    Minuman
                  </option>
                  <option value="dessert" {{ old('category', $product->category) === 'dessert' ? 'selected' : '' }}>
                    Dessert
                  </option>
                </select>
              </div>
            </div>

            <!-- Status -->
            <div class="form-group">
              <label class="form-label" for="status">Status</label>
              <select id="status" name="status" class="form-select" required>
                <option value="available" {{ old('status', $product->status) === 'available' ? 'selected' : '' }}>
                  Tersedia
                </option>
                <option value="unavailable" {{ old('status', $product->status) === 'unavailable' ? 'selected' : '' }}>
                  Tidak Tersedia
                </option>
              </select>
            </div>

            <!-- Best Seller -->
            <div class="form-group">
              <label class="form-checkbox-label">
                <input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller', $product->is_bestseller) ? 'checked' : '' }}>
                <span>Best Seller</span>
              </label>
              <small class="form-help">Tandai produk sebagai menu best seller</small>
            </div>

            <!-- Actions -->
            <div class="form-actions">
              <a href="/admin/products" class="form-cancel">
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

  <script>
    const imageInput = document.getElementById('image');
    const imageUploadArea = document.getElementById('imageUploadArea');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    const imageAdjustmentsInput = document.getElementById('imageAdjustments');

    // Image adjustment state
    let imageAdjustments = {{ $product->image_adjustments ? json_encode($product->image_adjustments) : json_encode(['rotation' => 0, 'scaleX' => 1, 'scaleY' => 1, 'zoom' => 1]) }};

    let originalImageData = null;

    // Handle file selection
    imageInput.addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        previewImage(file);
      }
    });

    // Handle drag and drop
    imageUploadArea.addEventListener('dragover', function(e) {
      e.preventDefault();
      e.stopPropagation();
      imageUploadArea.classList.add('drag-over');
    });

    imageUploadArea.addEventListener('dragleave', function(e) {
      e.preventDefault();
      e.stopPropagation();
      imageUploadArea.classList.remove('drag-over');
    });

    imageUploadArea.addEventListener('drop', function(e) {
      e.preventDefault();
      e.stopPropagation();
      imageUploadArea.classList.remove('drag-over');

      const files = e.dataTransfer.files;
      if (files.length > 0) {
        const file = files[0];
        if (file.type.startsWith('image/')) {
          imageInput.files = files;
          previewImage(file);
        }
      }
    });

    // Preview image function
    function previewImage(file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        originalImageData = e.target.result;
        previewImg.src = originalImageData;
        imageUploadArea.style.display = 'none';
        imagePreview.classList.add('active');
        resetAdjustments();
      };
      reader.readAsDataURL(file);
    }

    // Remove image function
    function removeImage() {
      imageInput.value = '';
      previewImg.src = '';
      originalImageData = null;
      imagePreview.classList.remove('active');
      imageUploadArea.style.display = 'block';
      resetAdjustments();
      imageAdjustmentsInput.value = '';
    }

    // Rotate image function
    function rotateImage(degrees) {
      imageAdjustments.rotation += degrees;
      applyAdjustments();
    }

    // Flip image function
    function flipImage(direction) {
      if (direction === 'horizontal') {
        imageAdjustments.scaleX *= -1;
      } else {
        imageAdjustments.scaleY *= -1;
      }
      applyAdjustments();
    }

    // Zoom image function
    function adjustZoom(delta) {
      imageAdjustments.zoom = Math.max(0.5, Math.min(3, imageAdjustments.zoom + delta));
      applyAdjustments();
    }

    // Reset all adjustments
    function resetAdjustments() {
      imageAdjustments = {
        rotation: 0,
        scaleX: 1,
        scaleY: 1,
        zoom: 1
      };
      applyAdjustments();
    }

    // Apply all transformations
    function applyAdjustments() {
      const transform = `
        rotate(${imageAdjustments.rotation}deg)
        scaleX(${imageAdjustments.scaleX})
        scaleY(${imageAdjustments.scaleY})
        scale(${imageAdjustments.zoom})
      `;
      previewImg.style.transform = transform;

      // Update hidden input with adjustments data
      imageAdjustmentsInput.value = JSON.stringify(imageAdjustments);
    }

    // Click on upload area to open file dialog
    imageUploadArea.addEventListener('click', function(e) {
      if (e.target.className !== 'image-upload-btn') {
        imageInput.click();
      }
    });

    // Process image before form submission
    document.querySelector('form').addEventListener('submit', async function(e) {
      if (!previewImg.src || !originalImageData) return;

      // Check if there are any adjustments (excluding zoom)
      const hasAdjustments = imageAdjustments.rotation !== 0 ||
                           imageAdjustments.scaleX !== 1 ||
                           imageAdjustments.scaleY !== 1;

      if (!hasAdjustments) return;

      e.preventDefault();

      // Show loading state
      const submitBtn = document.querySelector('.form-submit');
      const originalText = submitBtn.textContent;
      submitBtn.textContent = 'Memproses gambar...';
      submitBtn.disabled = true;

      try {
        // Create canvas to apply transformations (without zoom)
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        const img = new Image();

        img.onload = function() {
          // Calculate canvas dimensions based on rotation
          const radians = imageAdjustments.rotation * Math.PI / 180;
          const sin = Math.abs(Math.sin(radians));
          const cos = Math.abs(Math.cos(radians));

          const newWidth = img.width * cos + img.height * sin;
          const newHeight = img.width * sin + img.height * cos;

          canvas.width = newWidth;
          canvas.height = newHeight;

          // Clear and fill with white background
          ctx.fillStyle = '#FFFFFF';
          ctx.fillRect(0, 0, canvas.width, canvas.height);

          // Apply transformations (only rotation and scale, NO zoom)
          ctx.save();
          ctx.translate(canvas.width / 2, canvas.height / 2);
          ctx.rotate(radians);
          ctx.scale(imageAdjustments.scaleX, imageAdjustments.scaleY);
          ctx.drawImage(img, -img.width / 2, -img.height / 2);
          ctx.restore();

          // Convert canvas to blob and create new file
          canvas.toBlob(function(blob) {
            const newFile = new File([blob], imageInput.files[0].name, {
              type: 'image/jpeg',
              lastModified: Date.now()
            });

            // Create new DataTransfer object to set the modified file
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(newFile);
            imageInput.files = dataTransfer.files;

            // Clear image adjustments since we've applied them to the image
            imageAdjustmentsInput.value = '';

            // Submit form
            e.target.submit();
          }, 'image/jpeg', 0.95);
        };

        img.src = originalImageData;
      } catch (error) {
        console.error('Error processing image:', error);
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
        alert('Terjadi kesalahan saat memproses gambar. Silakan coba lagi.');
      }
    });
  </script>
</body>
</html>
