<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Promo - Burger Plenger</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/burger.css'])
  <style>
    .edit-container {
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
      max-width: 1200px;
    }

    .page-header {
      margin-bottom: 32px;
    }

    .page-title {
      font-family: var(--font-display);
      font-size: 2.5rem;
      letter-spacing: .05em;
      color: var(--text);
      margin-bottom: 8px;
    }

    .breadcrumb {
      color: var(--text-muted);
      font-size: .9rem;
    }

    .breadcrumb a {
      color: var(--text-muted);
      text-decoration: none;
    }

    .breadcrumb a:hover {
      color: var(--orange);
    }

    .form-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 32px;
      margin-bottom: 24px;
    }

    .form-section {
      margin-bottom: 32px;
    }

    .form-section:last-child {
      margin-bottom: 0;
    }

    .form-section-title {
      font-family: var(--font-display);
      font-size: 1.3rem;
      letter-spacing: .05em;
      color: var(--text);
      margin-bottom: 20px;
      padding-bottom: 12px;
      border-bottom: 2px solid var(--border);
    }

    .form-group {
      margin-bottom: 24px;
    }

    .form-label {
      display: block;
      font-size: .9rem;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 8px;
    }

    .form-label .required {
      color: var(--orange);
      margin-left: 4px;
    }

    .form-control {
      width: 100%;
      padding: 12px 16px;
      background: var(--bg-2);
      border: 1px solid var(--border);
      border-radius: 10px;
      color: var(--text);
      font-size: .95rem;
      transition: all .2s var(--transition);
    }

    .form-control:focus {
      outline: none;
      border-color: var(--orange);
      box-shadow: 0 0 0 3px rgba(255,72,0,.1);
    }

    textarea.form-control {
      min-height: 120px;
      resize: vertical;
    }

    .form-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 24px;
    }

    .form-check {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .form-check-input {
      width: 20px;
      height: 20px;
      accent-color: var(--orange);
      cursor: pointer;
    }

    .form-check-label {
      font-size: .95rem;
      color: var(--text);
      cursor: pointer;
      user-select: none;
    }

    .image-preview {
      width: 100%;
      max-width: 400px;
      height: 250px;
      background: var(--bg-2);
      border: 2px dashed var(--border);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 4rem;
      margin-top: 12px;
      overflow: hidden;
      position: relative;
    }

    .image-preview img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .current-image {
      width: 100%;
      max-width: 400px;
      margin-bottom: 12px;
      padding: 12px;
      background: var(--bg-2);
      border: 1px solid var(--border);
      border-radius: 10px;
    }

    .current-image img {
      width: 100%;
      border-radius: 8px;
    }

    .form-actions {
      display: flex;
      gap: 12px;
      justify-content: flex-end;
      margin-top: 32px;
      padding-top: 24px;
      border-top: 1px solid var(--border);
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

    .btn-outline {
      background: transparent;
      border: 1px solid var(--border);
      color: var(--text);
    }

    .btn-outline:hover {
      background: rgba(255,255,255,.05);
      border-color: var(--text-muted);
    }

    .help-text {
      font-size: .85rem;
      color: var(--text-muted);
      margin-top: 6px;
    }

    .alert {
      padding: 10px 12px;
      border-radius: 10px;
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: .8rem;
    }

    .alert-danger {
      background: rgba(239,68,68,.1);
      border: 1px solid rgba(239,68,68,.2);
      color: #EF4444;
    }

    .alert-danger svg {
      width: 16px;
      height: 16px;
      flex-shrink: 0;
    }

    .alert-danger div {
      flex: 1;
    }

    .alert-danger strong {
      display: block;
      margin-bottom: 2px;
      font-weight: 700;
      font-size: .85rem;
    }

    .alert-danger ul {
      margin: 2px 0 0 0;
      padding-left: 14px;
      list-style: disc;
    }

    .alert-danger li {
      font-size: .75rem;
      line-height: 1.4;
      margin-bottom: 2px;
    }

    .alert-danger li:last-child {
      margin-bottom: 0;
    }
  </style>
</head>
<body>
  <div class="edit-container">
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
        <h1 class="page-title">Edit Promo</h1>
        <div class="breadcrumb">
          <a href="/admin/promos">Promo</a> / {{ $promo->title }}
        </div>
      </div>

      @if($errors->any())
        <div class="alert alert-danger">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <div>
            <strong>Terjadi Kesalahan!</strong>
            <ul>
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif

      <form action="/admin/promos/{{ $promo->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-card">
          <div class="form-section">
            <h3 class="form-section-title">Informasi Dasar</h3>

            <div class="form-group">
              <label class="form-label" for="title">
                Judul Promo <span class="required">*</span>
              </label>
              <input
                type="text"
                id="title"
                name="title"
                class="form-control"
                value="{{ old('title', $promo->title) }}"
                placeholder="Contoh: Spicy Lava Series"
                required
              >
            </div>

            <div class="form-group">
              <label class="form-label" for="description">
                Deskripsi <span class="required">*</span>
              </label>
              <textarea
                id="description"
                name="description"
                class="form-control"
                placeholder="Jelaskan detail promo ini..."
                required
              >{{ old('description', $promo->description) }}</textarea>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="label">Label</label>
                <input
                  type="text"
                  id="label"
                  name="label"
                  class="form-control"
                  value="{{ old('label', $promo->label) }}"
                  placeholder="Contoh: HOT, NEW"
                >
                <div class="help-text">Label yang muncul di gambar (maksimal 50 karakter)</div>
              </div>

              <div class="form-group">
                <label class="form-label" for="label_color">Warna Label</label>
                <input
                  type="color"
                  id="label_color"
                  name="label_color"
                  class="form-control"
                  value="{{ old('label_color', $promo->label_color) }}"
                  style="height: 48px;"
                >
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="link">Link</label>
              <input
                type="text"
                id="link"
                name="link"
                class="form-control"
                value="{{ old('link', $promo->link) }}"
                placeholder="Contoh: /order, /category/burger"
              >
              <div class="help-text">Halaman tujuan ketika tombol diklik</div>
            </div>
          </div>

          <div class="form-section">
            <h3 class="form-section-title">Gambar</h3>

            @if($promo->image)
              <div class="current-image">
                <img src="{{ asset('storage/' . $promo->image) }}" alt="{{ $promo->title }}">
              </div>
            @endif

            <div class="form-group">
              <label class="form-label" for="image">Ganti Gambar</label>
              <input
                type="file"
                id="image"
                name="image"
                class="form-control"
                accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
              >
              <div class="image-preview" id="imagePreview">
                <span>🎁</span>
              </div>
              <div class="help-text">Format: JPEG, PNG, GIF, WebP (Maksimal 2MB). Kosongkan jika tidak ingin mengubah.</div>
            </div>
          </div>

          <div class="form-section">
            <h3 class="form-section-title">Pengaturan</h3>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="start_date">Tanggal Mulai</label>
                <input
                  type="date"
                  id="start_date"
                  name="start_date"
                  class="form-control"
                  value="{{ old('start_date', $promo->start_date ? $promo->start_date->format('Y-m-d') : '') }}"
                >
              </div>

              <div class="form-group">
                <label class="form-label" for="end_date">Tanggal Selesai</label>
                <input
                  type="date"
                  id="end_date"
                  name="end_date"
                  class="form-control"
                  value="{{ old('end_date', $promo->end_date ? $promo->end_date->format('Y-m-d') : '') }}"
                >
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="sort_order">Urutan Tampilan</label>
              <input
                type="number"
                id="sort_order"
                name="sort_order"
                class="form-control"
                value="{{ old('sort_order', $promo->sort_order) }}"
                min="0"
              >
              <div class="help-text">Semakin kecil angka, semakin awal tampil</div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <div class="form-check">
                  <input
                    type="checkbox"
                    id="is_featured"
                    name="is_featured"
                    value="1"
                    class="form-check-input"
                    {{ old('is_featured', $promo->is_featured) ? 'checked' : '' }}
                  >
                  <label class="form-check-label" for="is_featured">
                    Jadikan Promo Featured
                  </label>
                </div>
                <div class="help-text">Promo featured akan ditonjolkan di halaman depan</div>
              </div>

              <div class="form-group">
                <div class="form-check">
                  <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    class="form-check-input"
                    {{ old('is_active', $promo->is_active) ? 'checked' : '' }}
                  >
                  <label class="form-check-label" for="is_active">
                    Aktif
                  </label>
                </div>
                <div class="help-text">Hanya promo aktif yang akan ditampilkan</div>
              </div>
            </div>
          </div>
        </div>

        <div class="form-actions">
          <a href="/admin/promos" class="btn btn-outline">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
            Batal
          </a>
          <button type="submit" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            Update Promo
          </button>
        </div>
      </form>
    </main>
  </div>

  <script>
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          imagePreview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
        };
        reader.readAsDataURL(file);
      }
    });
  </script>
</body>
</html>
