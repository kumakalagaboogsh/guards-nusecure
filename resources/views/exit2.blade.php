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
      background: #e9e9e9;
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
      padding: 20px 16px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .content-wrap {
      width: 100%;
      max-width: 1240px;
      margin-top: 0;
      margin-left: auto;
      margin-right: auto;
    }

    .status-head {
      display: grid;
      justify-items: center;
      gap: 10px;
      margin-bottom: 20px;
    }

    .ok-icon {
      width: 72px;
      height: 72px;
      border-radius: 999px;
      background: #c4f0d2;
      display: grid;
      place-items: center;
      box-shadow: none;
    }

    .status-head h2 {
      font-size: 34px;
      line-height: 1.05;
      font-weight: 800;
      letter-spacing: -0.6px;
      color: #111827;
    }

    .status-head p {
      font-size: 14px;
      color: #66708a;
      font-weight: 600;
    }

    .ticket-card {
      background: #f5f5f5;
      border: 2px solid #d4d4d4;
      border-radius: 0;
      box-shadow: 0 2px 3px rgba(29, 29, 29, 0.12);
      min-height: 540px;
      padding: 52px 44px 72px;
    }

    .divider {
      height: 5px;
      margin: 30px 0 24px;
      border-radius: 0;
      background: #bdbdbd;
    }

    .detail-grid {
      display: grid;
      grid-template-columns: 210px 1fr 1fr;
      gap: 22px;
      align-items: center;
    }

    .profile {
      display: flex;
      gap: 10px;
      flex-direction: column;
      align-items: center;
    }

    .profile img {
      width: 126px;
      height: 126px;
      border-radius: 18px;
      object-fit: cover;
      border: 1px solid #d8d8d8;
      background: #ffffff;
      box-shadow: 0 3px 7px rgba(0, 0, 0, 0.13);
    }

    .profile-name {
      font-size: 24px;
      line-height: 1.1;
      font-weight: 700;
      color: #101010;
      letter-spacing: -0.4px;
      text-align: center;
    }

    .profile-id {
      margin-top: -1px;
      font-size: 14px;
      color: #707070;
    }

    .meta-label {
      font-size: 13px;
      color: #2d2d2d;
    }

    .meta-value {
      margin-top: 0;
      font-size: 24px;
      line-height: 1.1;
      font-weight: 700;
      color: #0e0e0e;
      margin-bottom: 10px;
    }

    .meta-value.small {
      font-size: 24px;
      letter-spacing: -0.2px;
    }

    .info-col {
      min-width: 0;
    }

    .registered-by {
      margin-top: 18px;
      text-align: center;
      color: #6b6b6b;
      font-size: 14px;
      font-weight: 600;
    }

    .actions {
      margin-top: 14px;
      display: flex;
      justify-content: center;
      gap: 10px;
    }

    .btn {
      border-radius: 18px;
      border: 0;
      background: #3b49a1;
      color: #ffffff;
      font: inherit;
      font-size: 16px;
      font-weight: 700;
      padding: 12px 34px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      min-width: 230px;
      transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 8px 18px rgba(44, 62, 148, 0.22);
    }

    .btn.primary {
      background: #3b49a1;
      color: #ffffff;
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

      .content-wrap {
        margin-top: 0;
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
        font-size: 30px;
      }

      .detail-grid {
        grid-template-columns: 1fr;
        justify-items: center;
        gap: 12px;
      }

      .info-col {
        width: 100%;
      }

      .meta-label {
        font-size: 13px;
      }

      .meta-value {
        font-size: 24px;
      }

      .meta-value.small {
        font-size: 24px;
      }

      .registered-by {
        font-size: 14px;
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

      .profile-name {
        font-size: 22px;
      }

      .profile-id {
        font-size: 13px;
      }

      .btn {
        width: 100%;
        font-size: 16px;
        min-width: 0;
        padding: 12px 20px;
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
        <article class="ticket-card" aria-label="Visitor QR ticket">
          <header class="status-head">
            <div class="ok-icon" aria-hidden="true">
              <svg width="36" height="36" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="12" cy="12" r="11" stroke="#0a8e46" stroke-width="1.8"></circle>
                <path d="M6 12.3L10.1 16.1L18 8.4" stroke="#0a8e46" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </div>
            <h2>Exit Processed!</h2>
            <p>Visitor has left the campus</p>
          </header>

          <div class="divider"></div>

          <div class="detail-grid">
            <div class="profile">
              <img src="/assets/images/img_free_avatar_ico.png" alt="Visitor photo">
              <p class="profile-name">John Rodriguez</p>
              <p class="profile-id">ID990182</p>
            </div>

            <div class="info-col">
              <p class="meta-label">Control Number</p>
              <p class="meta-value small">SVMS-250125-0002</p>
              <p class="meta-label">Time In</p>
              <p class="meta-value small" style="margin-bottom:0;">Feb 2, 2026 12:00 PM</p>
            </div>

            <div class="info-col">
              <p class="meta-label">Office Visited</p>
              <p class="meta-value">Treasury Office</p>
              <p class="meta-label">Duration</p>
              <p class="meta-value" style="margin-bottom:0;">58m</p>
            </div>
          </div>

          <p class="registered-by">Registered by Officer Martinez</p>
        </article>

        <div class="actions">
          <button id="done-btn" class="btn primary" type="button">Done</button>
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

    document.getElementById('done-btn')?.addEventListener('click', () => {
      window.location.href = 'exit';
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
