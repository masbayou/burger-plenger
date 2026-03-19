<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Burger Plenger</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/burger.css'])
  <style>
    /* Login page specific styles */
    .login-container {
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
    .login-bg {
      position: absolute;
      inset: 0;
      opacity: 0.03;
      background-image:
        radial-gradient(circle at 20% 50%, var(--orange) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, var(--orange) 0%, transparent 50%);
      pointer-events: none;
    }

    .login-card {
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

    .login-header {
      text-align: center;
      margin-bottom: 40px;
    }

    .login-logo {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-family: var(--font-display);
      font-size: 1.4rem;
      letter-spacing: .1em;
      margin-bottom: 24px;
      color: var(--text);
    }

    .login-logo .logo-icon {
      font-size: 1.6rem;
    }

    .login-logo strong {
      color: var(--orange);
    }

    .login-title {
      font-family: var(--font-display);
      font-size: 2rem;
      letter-spacing: .05em;
      color: var(--text);
      margin-bottom: 8px;
    }

    .login-subtitle {
      font-size: .95rem;
      color: var(--text-muted);
      line-height: 1.6;
    }

    .login-form {
      display: flex;
      flex-direction: column;
      gap: 24px;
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

    /* Responsive */
    @media (max-width: 480px) {
      .login-card {
        padding: 36px 24px;
      }

      .login-title {
        font-size: 1.6rem;
      }

      .form-submit {
        padding: 14px;
      }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <!-- Background decoration -->
    <div class="login-bg"></div>

    <!-- Login card -->
    <div class="login-card">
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
      <div class="login-header">
        <div class="login-logo">
          <span class="logo-icon">🍔</span>
          <span>BURGER <strong>PLENGER</strong></span>
        </div>
        <h1 class="login-title">Selamat Datang</h1>
        <p class="login-subtitle">Masuk untuk melanjutkan pesanan burger favoritmu</p>
      </div>

      <!-- Login form -->
      <form class="login-form" action="/login" method="POST">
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
              <strong>Login Gagal</strong>
              <ul>
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          </div>
        @endif

        <!-- Email -->
        <div class="form-group">
          <label class="form-label" for="email">Email Address</label>
          <div class="form-input-wrapper">
            <input
              type="email"
              id="email"
              name="email"
              class="form-input"
              placeholder="contoh@email.com"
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
              placeholder="••••••••"
              required
            />
            <svg class="form-input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
          </div>
        </div>

        <!-- Options -->
        <div class="form-options">
          <label class="form-checkbox">
            <input type="checkbox" name="remember" />
            Ingat saya
          </label>
          <a href="#" class="form-link">Lupa password?</a>
        </div>

        <!-- Submit button -->
        <button type="submit" class="form-submit">Masuk</button>

        <!-- Footer -->
        <div class="form-footer">
          <p>
            Belum punya akun?
            <a href="/register">Daftar sekarang</a>
          </p>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Auto-fill error messages from Laravel
    @error('email')
      document.addEventListener('DOMContentLoaded', function() {
        const emailInput = document.getElementById('email');
        if (emailInput) {
          emailInput.classList.add('error');
          emailInput.focus();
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