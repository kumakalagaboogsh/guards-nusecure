<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Active Alerts | SVMS Guard</title>
  <meta name="description" content="Monitor active visitor alerts and completed visitors ready for exit.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #eef1f8;
      --panel: #ffffff;
      --line: #dce3f0;
      --brand: #2f3f94;
      --ink: #1a2540;
      --muted: #66708a;
      --danger: #dc2626;
      --danger-soft: #fee2e2;
      --ok: #16a34a;
      --ok-soft: #dcfce7;
      --shadow-soft: 0 12px 30px rgba(23, 38, 79, 0.08);
      --radius: 18px;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      min-height: 100vh;
      font-family: "Manrope", sans-serif;
      color: var(--ink);
      background:
        radial-gradient(900px circle at 90% -10%, rgba(14, 165, 233, 0.08), transparent 45%),
        radial-gradient(640px circle at -10% 15%, rgba(47, 63, 148, 0.12), transparent 38%),
        var(--bg);
    }

    .menu-btn,
    .overlay {
      display: none;
    }

    .mobile-sidebar {
      display: none !important;
    }

    .app {
      display: flex;
      min-height: 100vh;
    }

    .sidebar {
      width: 252px;
      background: linear-gradient(180deg, #31459f 0%, #2a367d 100%);
      color: #eef1ff;
      padding: 24px 14px 18px;
      display: flex;
      flex-direction: column;
      gap: 20px;
      box-shadow: 6px 0 30px rgba(23, 37, 84, 0.24);
      z-index: 5;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 0 10px;
    }

    .brand-mark {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: #f8fbff;
      display: grid;
      place-items: center;
      box-shadow: 0 10px 14px rgba(14, 30, 86, 0.15);
    }

    .brand-mark img {
      width: 30px;
      height: 30px;
      object-fit: contain;
    }

    .brand h1 {
      font-size: 25px;
      font-weight: 800;
      line-height: 1;
      letter-spacing: -0.5px;
    }

    .brand p {
      margin-top: 4px;
      font-size: 11px;
      color: #bdc8f5;
    }

    .nav {
      display: grid;
      gap: 6px;
    }

    .nav-item {
      border: 1px solid transparent;
      border-radius: 12px;
      color: #cad3fb;
      background: transparent;
      padding: 12px 14px;
      display: flex;
      align-items: center;
      gap: 10px;
      font: inherit;
      font-size: 15px;
      font-weight: 600;
      text-align: left;
      cursor: pointer;
      transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
    }

    .nav-item:hover {
      border-color: rgba(255, 255, 255, 0.22);
      background: rgba(255, 255, 255, 0.14);
      color: #ffffff;
      transform: translateX(2px);
    }

    .nav-item.active {
      color: #ffffff;
      border-color: rgba(255, 255, 255, 0.34);
      background: rgba(255, 255, 255, 0.18);
    }

    .sidebar-footer {
      margin-top: auto;
      border-top: 1px solid rgba(255, 255, 255, 0.15);
      padding-top: 14px;
    }

    .officer {
      display: flex;
      align-items: center;
      gap: 10px;
      color: #ffffff;
      padding: 6px 8px;
      margin-bottom: 10px;
      font-weight: 600;
    }

    .avatar {
      width: 30px;
      height: 30px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.2);
      display: grid;
      place-items: center;
    }

    .logout {
      width: 100%;
      border: 1px solid rgba(255, 255, 255, 0.22);
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.1);
      color: #ff566c;
      font: inherit;
      font-size: 14px;
      font-weight: 700;
      padding: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      cursor: pointer;
    }

    .logout:hover {
      background: rgba(255, 255, 255, 0.18);
      color: #ff3f57;
    }

    .logout img {
      width: 16px;
      height: 16px;
      object-fit: contain;
    }

    .content {
      flex: 1;
      padding: 14px 32px 24px;
      display: flex;
      justify-content: center;
    }

    .wrap {
      width: 100%;
      max-width: 1080px;
    }

    .page-title {
      font-size: 40px;
      line-height: 1.05;
      font-weight: 800;
      letter-spacing: -0.7px;
      color: #15203a;
      margin-bottom: 14px;
    }

    .summary-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px;
      margin-bottom: 20px;
    }

    .summary-card {
      background: var(--panel);
      border: 1px solid var(--line);
      border-radius: 14px;
      box-shadow: var(--shadow-soft);
      padding: 14px 16px;
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 14px;
    }

    .summary-card h3 {
      font-size: 17px;
      font-weight: 700;
      margin-bottom: 6px;
      color: #18253e;
    }

    .summary-card .count {
      font-size: 30px;
      line-height: 1;
      font-weight: 800;
      color: #0f172a;
    }

    .summary-card p {
      font-size: 13px;
      color: var(--muted);
      margin-top: 4px;
    }

    .pill {
      width: 42px;
      height: 42px;
      border-radius: 10px;
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }

    .pill.danger {
      background: var(--danger-soft);
      color: var(--danger);
    }

    .pill.ok {
      background: var(--ok-soft);
      color: var(--ok);
    }

    .panel {
      background: var(--panel);
      border: 1px solid var(--line);
      border-radius: var(--radius);
      box-shadow: var(--shadow-soft);
      padding: 18px;
    }

    .panel-head {
      display: flex;
      align-items: center;
      gap: 10px;
      color: #0f9b52;
      margin-bottom: 6px;
      font-weight: 800;
    }

    .panel-sub {
      color: var(--muted);
      font-size: 13px;
      margin-bottom: 14px;
    }

    .visitor {
      background: #dcfce7;
      border: 1px solid #86efac;
      border-radius: 12px;
      padding: 12px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .visitor-left {
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: 0;
    }

    .visitor img {
      width: 46px;
      height: 46px;
      border-radius: 999px;
      object-fit: cover;
      border: 1px solid #93c5fd;
      background: #fff;
      flex-shrink: 0;
    }

    .visitor-name {
      font-size: 16px;
      font-weight: 700;
      color: #16341f;
      line-height: 1.1;
    }

    .visitor-meta {
      font-size: 12px;
      color: #2e4a38;
      margin-top: 2px;
    }

    .visitor-time {
      font-size: 11px;
      color: #335645;
      margin-top: 2px;
    }

    .exit-btn {
      border: 1px solid #16a34a;
      background: #86efac;
      color: #14532d;
      border-radius: 8px;
      font: inherit;
      font-size: 12px;
      font-weight: 700;
      padding: 7px 10px;
      white-space: nowrap;
      cursor: pointer;
    }

    .exit-btn:hover {
      background: #6ee7b7;
    }

    @media (max-width: 980px) {
      .sidebar {
        display: none;
      }

      .menu-btn {
        display: grid;
        place-items: center;
        width: 42px;
        height: 42px;
        position: fixed;
        top: 14px;
        left: 14px;
        border: 0;
        border-radius: 12px;
        background: var(--brand);
        color: #ffffff;
        box-shadow: 0 12px 22px rgba(47, 63, 148, 0.33);
        z-index: 31;
        cursor: pointer;
      }

      .content {
        padding: 72px 14px 18px;
      }

      .summary-grid {
        grid-template-columns: 1fr;
      }

      .overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.35);
        z-index: 29;
      }

      .mobile-sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        width: min(78vw, 290px);
        z-index: 30;
        transform: translateX(-100%);
        transition: transform 0.2s ease;
      }

      body.menu-open .overlay {
        display: block;
      }

      body.menu-open .mobile-sidebar {
        display: flex !important;
        transform: translateX(0);
      }

      body.menu-open {
        overflow: hidden;
      }

      .visitor {
        align-items: flex-start;
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <button class="menu-btn" id="menu-toggle" aria-label="Open menu">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
      <path d="M4 6H20M4 12H20M4 18H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
    </svg>
  </button>

  <div class="overlay" id="menu-overlay"></div>



  <div class="app">
    <aside class="sidebar" aria-label="Sidebar">
      <div class="brand">
        <div class="brand-mark" aria-hidden="true">
          <img src="/assets/images/img_image_1.png" alt="NU Logo">
        </div>
        <div>
          <h1>SVMS Guard</h1>
          <p>Smart Visitor Monitoring</p>
        </div>
      </div>

      <nav class="nav" aria-label="Main navigation">
        <button class="nav-item" type="button" onclick="window.location.href='dashboard'"><img src="/assets/images/img_grid_white_a700.svg" alt="Dashboard"><span>Dashboard</span></button>
        <button class="nav-item" type="button" onclick="window.location.href='register'"><img src="/assets/images/img_material_symbol.svg" alt="Register Visitor"><span>Register Visitor</span></button>
        <button class="nav-item" type="button" onclick="window.location.href='exit'"><img src="/assets/images/img_clarity_qr_code_line.svg" alt="Exit Scan"><span>Exit Scan</span></button>
        <button class="nav-item active" type="button" aria-current="page"><img src="/assets/images/img_fluent_alert_16_filled.svg" alt="Active Alerts"><span>Active Alerts</span></button>
      </nav>

      <div class="sidebar-footer">
        <div class="officer">
          <div class="avatar" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
              <path d="M5 20C5 16.7 7.7 14 11 14H13C16.3 14 19 16.7 19 20" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
              <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2"></circle>
            </svg>
          </div>
          Officer Martinez
        </div>
        <button id="logout-desktop" class="logout" type="button" onclick="logout()">
          <img src="/assets/images/img_log_out.svg" alt="Logout icon">
          <span>Logout</span>
        </button>
      </div>
    </aside>

    <main class="content">
      <section class="wrap">
        <h1 class="page-title">Active Alerts</h1>

        <div class="summary-grid">
          <article class="summary-card">
            <div>
              <h3>Wrong Office</h3>
              <p class="count">0</p>
              <p>Active alerts</p>
            </div>
            <span class="pill danger" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                <path d="M12 8V12" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                <circle cx="12" cy="16" r="1" fill="currentColor"></circle>
                <path d="M10.3 3.8L2.8 17C2.1 18.2 3 19.7 4.4 19.7H19.6C21 19.7 21.9 18.2 21.2 17L13.7 3.8C13 2.5 11 2.5 10.3 3.8Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"></path>
              </svg>
            </span>
          </article>

          <article class="summary-card">
            <div>
              <h3>Completed</h3>
              <p class="count">1</p>
              <p>Ready to exit</p>
            </div>
            <span class="pill ok" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                <path d="M5 12.5L9.3 16.8L19 7.2" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
          </article>
        </div>

        <article class="panel">
          <div class="panel-head">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M5 12.5L9.3 16.8L19 7.2" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            Completed Visitors
          </div>
          <p class="panel-sub">Visitors who have completed their business and are ready to exit.</p>

          <div class="visitor">
            <div class="visitor-left">
              <img src="/assets/images/img_free_avatar_ico.png" alt="Robert Kim avatar">
              <div>
                <p class="visitor-name">Robert Kim</p>
                <p class="visitor-meta">Finance Department � ID123456</p>
                <p class="visitor-time">Completed at: 5:00 pm</p>
              </div>
            </div>
            <button class="exit-btn" type="button" onclick="processExit('Robert Kim')">Ready to Exit</button>
          </div>
        </article>
      </section>
    </main>
  </div>

  <script>
    const body = document.body;
    const menuToggle = document.getElementById('menu-toggle');
    const menuOverlay = document.getElementById('menu-overlay');

    function closeMenu() {
      body.classList.remove('menu-open');
    }

    menuToggle?.addEventListener('click', () => {
      body.classList.toggle('menu-open');
    });

    menuOverlay?.addEventListener('click', closeMenu);

    window.addEventListener('resize', () => {
      if (window.innerWidth > 980) {
        closeMenu();
      }
    });

    function navigateToPage(page) {
      console.log('Navigate to:', page);
    }

    function processExit(visitorName) {
      alert('Processing exit for ' + visitorName);
    }

    function logout() {
      if (confirm('Are you sure you want to logout?')) {
        window.location.href = '/login';
      }
    }

    document.getElementById('logout-mobile')?.addEventListener('click', logout);
  </script>
</body>
</html>
