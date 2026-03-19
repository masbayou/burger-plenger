<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Laporan Penjualan - Burger Plenger</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  @vite(['resources/css/burger.css'])
  <style>
    body {
      margin: 0;
      padding: 40px 20px;
      font-family: var(--font-body);
      background: var(--bg);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .coming-soon {
      text-align: center;
      max-width: 600px;
    }

    .coming-soon-icon {
      font-size: 5rem;
      margin-bottom: 24px;
    }

    .coming-soon h1 {
      font-family: var(--font-display);
      font-size: 2.5rem;
      letter-spacing: .1em;
      color: var(--text);
      margin-bottom: 16px;
    }

    .coming-soon p {
      font-size: 1.1rem;
      color: var(--text-muted);
      margin-bottom: 32px;
      line-height: 1.6;
    }

    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 24px;
      background: var(--orange);
      color: #fff;
      text-decoration: none;
      border-radius: 10px;
      font-weight: 600;
      transition: all .2s var(--transition);
    }

    .back-btn:hover {
      background: var(--orange-dk);
      transform: translateY(-2px);
    }

    .back-btn svg {
      width: 20px;
      height: 20px;
    }
  </style>
</head>
<body>
  <div class="coming-soon">
    <div class="coming-soon-icon">📊</div>
    <h1>LAPORAN PENJUALAN</h1>
    <p>Fitur laporan penjualan sedang dalam pengembangan. Soon kamu bisa melihat analitik penjualan, grafik pendapatan, dan laporan lengkap di sini.</p>
    <a href="/admin/dashboard" class="back-btn">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
      </svg>
      Kembali ke Dashboard
    </a>
  </div>
</body>
</html>
