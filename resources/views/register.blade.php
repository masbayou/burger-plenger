<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Daftar - Burger Plenger</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/burger.css'])
  <style>
    /* Register page specific styles */
    .register-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 24px;
      background: var(--bg);
      position: relative;
      overflow: hidden;
    }

    /* Background decoration */
    .register-bg {
      position: absolute;
      inset: 0;
      opacity: 0.03;
      background-image:
        radial-gradient(circle at 20% 50%, var(--orange) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, var(--orange) 0%, transparent 50%);
      pointer-events: none;
    }

    .register-card {
      position: relative;
      max-width: 420px;
      width: 100%;
      background: var(--bg-card);
      border-radius: var(--radius-lg);
      border: 1px solid var(--border);
      padding: 48px 40px;
      box-shadow: 0 20px 60px rgba(0,0,0,.5);
      animation: slideUp 0.5s ease-out;
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .register-header {
      text-align: center;
      margin-bottom: 40px;
    }

    .register-logo {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-family: var(--font-display);
      font-size: 1.4rem;
      letter-spacing: .1em;
      margin-bottom: 24px;
      color: var(--text);
    }

    .register-logo .logo-icon {
      font-size: 1.6rem;
    }

    .register-logo strong {
      color: var(--orange);
    }

    .register-title {
      font-family: var(--font-display);
      font-size: 2rem;
      letter-spacing: .05em;
      color: var(--text);
      margin-bottom: 8px;
    }

    .register-subtitle {
      font-size: .95rem;
      color: var(--text-muted);
      line-height: 1.6;
    }

    .register-form {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .form-label {
      font-size: .85rem;
      font-weight: 600;
      color: var(--text);
      letter-spacing: .02em;
    }

    .form-input-wrapper {
      position: relative;
    }

    .form-input {
      width: 100%;
      padding: 14px 16px;
      background: var(--bg-2);
      border: 1.5px solid var(--border);
      border-radius: 12px;
      color: var(--text);
      font-size: .95rem;
      font-family: var(--font-body);
      transition: all .2s var(--transition);
    }

    .form-input:focus {
      outline: none;
      border-color: var(--orange);
      box-shadow: 0 0 0 3px rgba(255,72,0,.1);
    }

    .form-input.error {
      border-color: #ef4444;
      background: rgba(239,68,68,.05);
    }

    .form-input.error:focus {
      border-color: #ef4444;
      box-shadow: 0 0 0 3px rgba(239,68,68,.1);
    }

    .alert-error {
      background: rgba(239,68,68,.1);
      border: 1.5px solid rgba(239,68,68,.3);
      border-radius: 10px;
      padding: 10px 12px;
      margin-bottom: 16px;
      color: #fca5a5;
      font-size: .8rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .alert-error svg {
      width: 16px;
      height: 16px;
      flex-shrink: 0;
      color: #ef4444;
    }

    .alert-error-content {
      flex: 1;
    }

    .alert-error-content strong {
      display: block;
      margin-bottom: 2px;
      font-weight: 700;
      font-size: .85rem;
    }

    .alert-error-content ul {
      margin: 2px 0 0 0;
      padding-left: 14px;
      list-style: disc;
    }

    .alert-error-content li {
      font-size: .75rem;
      line-height: 1.4;
      margin-bottom: 2px;
    }

    .alert-error-content li:last-child {
      margin-bottom: 0;
    }

    .form-input::placeholder {
      color: var(--text-muted);
    }

    .form-input-icon {
      position: absolute;
      right: 16px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
      pointer-events: none;
    }

    .form-options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
    }

    .form-checkbox {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: .85rem;
      color: var(--text-muted);
      cursor: pointer;
    }

    .form-checkbox input {
      width: 16px;
      height: 16px;
      accent-color: var(--orange);
      cursor: pointer;
    }

    .form-link {
      font-size: .85rem;
      color: var(--orange);
      font-weight: 600;
      transition: color .2s;
    }

    .form-link:hover {
      color: var(--orange-dk);
      text-decoration: underline;
    }

    .form-submit {
      width: 100%;
      padding: 16px;
      background: var(--orange);
      color: #fff;
      border: none;
      border-radius: 12px;
      font-size: 1rem;
      font-weight: 700;
      font-family: var(--font-body);
      letter-spacing: .04em;
      cursor: pointer;
      transition: all .3s var(--transition);
      margin-top: 8px;
    }

    .form-submit:hover {
      background: var(--orange-dk);
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(255,72,0,.3);
    }

    .form-submit:active {
      transform: translateY(0);
    }

    .form-footer {
      text-align: center;
      margin-top: 32px;
      padding-top: 24px;
      border-top: 1px solid var(--border);
    }

    .form-footer p {
      font-size: .9rem;
      color: var(--text-muted);
    }

    .form-footer a {
      color: var(--orange);
      font-weight: 700;
      text-decoration: none;
      transition: color .2s;
    }

    .form-footer a:hover {
      color: var(--orange-dk);
      text-decoration: underline;
    }

    .back-home {
      position: relative;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 20px;
      background: rgba(255,255,255,.05);
      border: 1px solid var(--border);
      border-radius: 50px;
      color: var(--text-muted);
      font-size: .85rem;
      font-weight: 600;
      transition: all .2s var(--transition);
      margin-bottom: 20px;
      text-decoration: none;
    }

    .back-home:hover {
      background: rgba(255,255,255,.1);
      color: var(--text);
      border-color: rgba(255,255,255,.15);
    }

    .back-home svg {
      width: 16px;
      height: 16px;
    }

    .password-requirements {
      font-size: .8rem;
      color: var(--text-muted);
      margin-top: 6px;
      line-height: 1.5;
    }

    /* Responsive */
    @media (max-width: 480px) {
      .register-card {
        padding: 36px 24px;
      }

      .register-title {
        font-size: 1.6rem;
      }

      .form-submit {
        padding: 14px;
      }
    }
  </style>
</head>
<body>
  <div class="register-container">
    <!-- Background decoration -->
    <div class="register-bg"></div>

    <!-- Register card -->
    <div class="register-card">
      <!-- Back to home -->
      <div style="text-align: center;">
        <a href="/" class="back-home">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M19 12H5M12 19l-7-7 7-7"/>
          </svg>
          Kembali ke Beranda
        </a>
      </div>

      <!-- Header -->
      <div class="register-header">
        <div class="register-logo">
          <span class="logo-icon">🍔</span>
          <span>BURGER <strong>PLENGER</strong></span>
        </div>
        <h1 class="register-title">Buat Akun</h1>
        <p class="register-subtitle">Daftar untuk mulai pesanan burger favoritmu</p>
      </div>

      <!-- Register form -->
      <form class="register-form" action="/register" method="POST">
        @csrf

        <!-- Error Messages -->
        @if ($errors->any())
          <div class="alert-error">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"/>
              <line x1="12" y1="8" x2="12" y2="12"/>
              <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <div class="alert-error-content">
              <strong>Pendaftaran Gagal</strong>
              <ul>
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          </div>
        @endif

        <!-- Name -->
        <div class="form-group">
          <label class="form-label" for="name">Nama Lengkap</label>
          <div class="form-input-wrapper">
            <input
              type="text"
              id="name"
              name="name"
              class="form-input"
              placeholder="Contoh: John Doe"
              value="{{ old('name') }}"
              required
              autofocus
            />
            <svg class="form-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
              <circle cx="12" cy="7" r="4"/>
            </svg>
          </div>
        </div>

        <!-- Email -->
        <div class="form-group">
          <label class="form-label" for="email">Alamat Email</label>
          <div class="form-input-wrapper">
            <input
              type="email"
              id="email"
              name="email"
              class="form-input"
              placeholder="contoh@email.com"
              value="{{ old('email') }}"
              required
            />
            <svg class="form-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
          </div>
        </div>

        <!-- Password -->
        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <div class="form-input-wrapper">
            <input
              type="password"
              id="password"
              name="password"
              class="form-input"
              placeholder="Minimal 8 karakter"
              required
            />
            <svg class="form-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
          </div>
          <div class="password-requirements">Minimal 8 karakter dengan kombinasi huruf dan angka</div>
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
          <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
          <div class="form-input-wrapper">
            <input
              type="password"
              id="password_confirmation"
              name="password_confirmation"
              class="form-input"
              placeholder="Ulangi password"
              required
            />
            <svg class="form-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
          </div>
        </div>

        <!-- Submit button -->
        <button type="submit" class="form-submit">Daftar Sekarang</button>

        <!-- Footer -->
        <div class="form-footer">
          <p>
            Sudah punya akun?
            <a href="/login">Masuk</a>
          </p>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Auto-fill error messages from Laravel
    @error('name')
      document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        if (nameInput) {
          nameInput.classList.add('error');
          nameInput.focus();
        }
      });
    @enderror

    @error('email')
      document.addEventListener('DOMContentLoaded', function() {
        const emailInput = document.getElementById('email');
        if (emailInput) {
          emailInput.classList.add('error');
          emailInput.focus();
        }
      });
    @enderror

    @error('password')
      document.addEventListener('DOMContentLoaded', function() {
        const passwordInput = document.getElementById('password');
        if (passwordInput) {
          passwordInput.classList.add('error');
          passwordInput.focus();
        }
      });
    @enderror
  </script>

  <!-- Session Messages -->
  @if (session('success'))
    <script>
      alert('{{ session('success') }}');
    </script>
  @endif
</body>
</html>
