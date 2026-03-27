<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SVMS Guard Registration Complete | Visitor QR Ticket</title>
  <meta name="description" content="Visitor registration completed successfully. View and print the QR ticket with visitor details.">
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
      padding: 20px 38px 32px;
      display: flex;
      justify-content: center;
    }

    .content-wrap {
      width: 100%;
      max-width: 980px;
      margin-top: 8px;
      margin-left: auto;
      margin-right: auto;
    }

    .status-head {
      display: grid;
      justify-items: center;
      gap: 8px;
      margin-bottom: 28px;
    }

    .ok-icon {
      width: 58px;
      height: 58px;
      border-radius: 20px;
      background: linear-gradient(145deg, #14b65f 0%, #0b8f49 100%);
      display: grid;
      place-items: center;
      box-shadow: 0 10px 22px rgba(11, 143, 73, 0.28);
    }

    .status-head h2 {
      font-size: 34px;
      line-height: 1.05;
      font-weight: 800;
      letter-spacing: -0.6px;
      color: #15203a;
    }

    .status-head p {
      font-size: 14px;
      color: var(--muted);
    }

    .ticket-card {
      background: var(--panel);
      border: 1px solid var(--line);
      border-radius: var(--radius);
      box-shadow: var(--shadow-soft);
      padding: 26px 24px 22px;
    }

    .qr {
      width: 210px;
      height: 210px;
      margin: 0 auto 18px;
      border-radius: 16px;
      background: #1a2540;
      display: grid;
      place-items: center;
    }

    .qr img {
      width: 154px;
      height: 154px;
      object-fit: contain;
    }

    .control-label {
      text-align: center;
      color: var(--muted);
      font-size: 14px;
    }

    .control-value {
      text-align: center;
      margin-top: 4px;
      font-size: 26px;
      line-height: 1.05;
      font-weight: 800;
      letter-spacing: -0.4px;
      color: #18253e;
    }

    .divider {
      height: 3px;
      margin: 18px 0 20px;
      border-radius: 999px;
      background: #d7deea;
    }

    .detail-grid {
      display: grid;
      grid-template-columns: 1.4fr 1fr;
      gap: 18px;
      align-items: start;
    }

    .profile {
      display: flex;
      gap: 14px;
      align-items: center;
    }

    .profile img {
      width: 144px;
      height: 144px;
      border-radius: 18px;
      object-fit: cover;
      border: 1px solid #d4dceb;
    }

    .meta-label {
      font-size: 13px;
      color: #64748b;
    }

    .meta-value {
      margin-top: 2px;
      font-size: 24px;
      line-height: 1.1;
      font-weight: 700;
      color: #111827;
      margin-bottom: 10px;
    }

    .small-meta {
      border-left: 1px solid #dde4f0;
      padding-left: 16px;
    }

    .registered-by {
      margin-top: 18px;
      text-align: center;
      color: #64748b;
      font-size: 14px;
      font-weight: 600;
    }

    .actions {
      margin-top: 22px;
      display: flex;
      justify-content: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .btn {
      border-radius: 12px;
      border: 1px solid #cfd8e8;
      background: #fff;
      color: #27344f;
      font: inherit;
      font-size: 14px;
      font-weight: 700;
      padding: 12px 18px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      cursor: pointer;
      min-width: 170px;
      transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 8px 18px rgba(31, 56, 114, 0.12);
    }

    .btn.primary {
      border-color: var(--brand);
      background: linear-gradient(135deg, #2f3f94 0%, #2451aa 100%);
      color: #fff;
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

      .status-head h2 {
        font-size: 28px;
      }

      .detail-grid {
        grid-template-columns: 1fr;
      }

      .small-meta {
        border-left: 0;
        border-top: 1px solid #dde4f0;
        padding-left: 0;
        padding-top: 14px;
      }

      .profile {
        align-items: flex-start;
      }

      .profile img {
        width: 122px;
        height: 122px;
      }
    }

    @media (max-width: 620px) {
      .profile {
        flex-direction: column;
      }

      .profile img {
        width: 110px;
        height: 110px;
      }

      .meta-value {
        font-size: 20px;
      }

      .control-value {
        font-size: 22px;
      }

      .btn {
        width: 100%;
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

  <div class="mobile-sidebar sidebar" id="mobile-sidebar">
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
      <button class="nav-item" type="button"><img src="/assets/images/img_grid_white_a700.svg" alt="Dashboard"><span>Dashboard</span></button>
      <button class="nav-item active" type="button" aria-current="page"><img src="/assets/images/img_material_symbol.svg" alt="Register Visitor"><span>Register Visitor</span></button>
      <button class="nav-item" type="button"><img src="/assets/images/img_clarity_qr_code_line.svg" alt="Exit Scan"><span>Exit Scan</span></button>
      <button class="nav-item" type="button"><img src="/assets/images/img_fluent_alert_16_filled.svg" alt="Active Alerts"><span>Active Alerts</span></button>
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
      <button id="logout-mobile" class="logout" type="button">
        <img src="/assets/images/img_log_out.svg" alt="Logout icon">
        <span>Logout</span>
      </button>
    </div>
  </div>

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
        <button class="nav-item" onclick="window.location.href='dashboard'" type="button"><img src="/assets/images/img_grid_white_a700.svg" alt="Dashboard"><span>Dashboard</span></button>
        <button class="nav-item active" onclick="window.location.href='register4'" type="button" aria-current="page"><img src="/assets/images/img_material_symbol.svg" alt="Register Visitor"><span>Register Visitor</span></button>
        <button class="nav-item" onclick="window.location.href='exit'" type="button"><img src="/assets/images/img_clarity_qr_code_line.svg" alt="Exit Scan"><span>Exit Scan</span></button>
        <button class="nav-item" onclick="window.location.href='active'" type="button"><img src="/assets/images/img_fluent_alert_16_filled.svg" alt="Active Alerts"><span>Active Alerts</span></button>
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
        <button id="logout-desktop" class="logout" type="button">
          <img src="/assets/images/img_log_out.svg" alt="Logout icon">
          <span>Logout</span>
        </button>
      </div>
    </aside>

    <main class="content">
      <section class="content-wrap">
        <header class="status-head">
          <div class="ok-icon" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M5 12.5L9.3 16.8L19 7.2" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </div>
          <h2>Registration Complete!</h2>
          <p>QR Ticket Generated Successfully</p>
        </header>

        <article class="ticket-card" aria-label="Visitor QR ticket">
          <div class="qr">
            <img src="/assets/images/img_clarity_qr_code_line.svg" alt="Visitor QR code">
          </div>

          <p class="control-label">Control Number</p>
          <h3 class="control-value">SVMS-260131-1329</h3>

          <div class="divider"></div>

          <div class="detail-grid">
            <div class="profile">
              <img src="/assets/images/img_free_avatar_ico.png" alt="Visitor photo">
              <div>
                <p class="meta-label">Full Name</p>
                <p class="meta-value">John Rodriguez</p>
                <p class="meta-label">ID Number</p>
                <p class="meta-value" style="margin-bottom:0;">ID990182</p>
              </div>
            </div>

            <div class="small-meta">
              <p class="meta-label">Purpose</p>
              <p class="meta-value">Mag-babayad</p>
              <p class="meta-label">Destination</p>
              <p class="meta-value" style="margin-bottom:0;">Treasury Office</p>
            </div>
          </div>

          <p class="registered-by">Registered by Officer Martinez</p>
        </article>

        <div class="actions">
          <button id="download-btn" class="btn" type="button">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M12 4V14" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
              <path d="M8.5 10.5L12 14L15.5 10.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M5 18H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
            </svg>
            Download
          </button>
          <button id="print-btn" class="btn primary" type="button">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M7 9V4H17V9" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <rect x="4" y="9" width="16" height="8" rx="2" stroke="#ffffff" stroke-width="2"></rect>
              <path d="M8 15H16V20H8V15Z" stroke="#ffffff" stroke-width="2" stroke-linejoin="round"></path>
            </svg>
            Print
          </button>
        </div>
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

    document.getElementById('print-btn')?.addEventListener('click', () => {
      window.print();
    });

    document.getElementById('download-btn')?.addEventListener('click', () => {
      alert('Download functionality would be implemented here');
    });

    function confirmLogout() {
      if (confirm('Are you sure you want to logout?')) {
        console.log('Logging out...');
      }
    }

    document.getElementById('logout-desktop')?.addEventListener('click', confirmLogout);
    document.getElementById('logout-mobile')?.addEventListener('click', confirmLogout);
  </script>
</body>
</html>
