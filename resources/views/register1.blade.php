<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SVMS Guard - Face Captured</title>
  <meta name="description" content="Face capture success screen for visitor registration.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #eef2fb;
      --panel: #ffffff;
      --line: #dde5f2;
      --brand: #2f3f94;
      --brand-strong: #263272;
      --ink: #1a2540;
      --muted: #697593;
      --ok: #16a34a;
      --ok-soft: #dcfce7;
      --radius: 18px;
      --shadow: 0 14px 28px rgba(28, 42, 92, 0.09);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      min-height: 100vh;
      font-family: "Manrope", sans-serif;
      color: var(--ink);
      background:
        radial-gradient(900px circle at 100% -10%, rgba(15, 129, 255, 0.08), transparent 45%),
        radial-gradient(700px circle at -8% 20%, rgba(47, 63, 148, 0.14), transparent 36%),
        var(--bg);
    }

    .layout {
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
      gap: 10px;
      padding: 0 8px;
    }

    .brand-mark {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      background: #f7f9ff;
      display: grid;
      place-items: center;
      color: var(--brand);
    }

    .brand-mark img {
      width: 30px;
      height: 30px;
      object-fit: contain;
    }

    .brand h1 {
      font-size: 24px;
      line-height: 1;
      font-weight: 800;
      letter-spacing: -0.4px;
    }

    .brand p {
      font-size: 11px;
      color: #bfcbf6;
      margin-top: 4px;
    }

    .nav {
      display: grid;
      gap: 6px;
    }

    .nav-item {
      border: 1px solid transparent;
      border-radius: 12px;
      background: transparent;
      color: #cad3fb;
      font: inherit;
      font-size: 15px;
      font-weight: 600;
      text-align: left;
      padding: 12px 14px;
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
    }

    .nav-item:hover {
      color: #ffffff;
      border-color: rgba(255, 255, 255, 0.22);
      background: rgba(255, 255, 255, 0.14);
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
      padding: 6px;
      color: #ffffff;
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 8px;
    }

    .avatar-dot {
      width: 30px;
      height: 30px;
      border-radius: 999px;
      display: grid;
      place-items: center;
      background: rgba(255, 255, 255, 0.18);
    }

    .logout {
      width: 100%;
      border-radius: 12px;
      border: 1px solid rgba(255, 255, 255, 0.22);
      background: rgba(255, 255, 255, 0.1);
      color: #ff4d66;
      font: inherit;
      font-size: 14px;
      font-weight: 700;
      padding: 10px 12px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      cursor: pointer;
    }

    .logout:hover {
      color: #ff354f;
      background: rgba(255, 255, 255, 0.17);
    }

    .logout img {
      width: 16px;
      height: 16px;
    }

    .content {
      flex: 1;
      padding: 30px 34px;
    }

    .header {
      display: flex;
      justify-content: space-between;
      gap: 14px;
      align-items: flex-start;
      margin-bottom: 18px;
    }

    .title {
      font-size: 34px;
      font-weight: 800;
      line-height: 1.05;
      letter-spacing: -0.6px;
      color: #162442;
    }

    .subtitle {
      font-size: 14px;
      color: var(--muted);
      margin-top: 6px;
    }

    .steps {
      width: 272px;
      border: 1px solid #d8e0f0;
      border-radius: 14px;
      background: rgba(255, 255, 255, 0.76);
      padding: 12px;
      box-shadow: var(--shadow);
    }

    .steps-track {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 7px;
    }

    .step-dot {
      width: 24px;
      height: 24px;
      border-radius: 999px;
      border: 1px solid #cfd8ea;
      background: #fff;
      color: #8a97b4;
      display: grid;
      place-items: center;
      font-size: 12px;
      font-weight: 700;
    }

    .step-dot.done {
      border-color: var(--ok);
      background: var(--ok);
      color: #fff;
    }

    .step-line {
      flex: 1;
      height: 2px;
      background: #dce3ef;
    }

    .step-line.done {
      background: #22c55e;
    }

    .steps p {
      font-size: 12px;
      font-weight: 700;
      color: #18864d;
    }

    .grid {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 310px;
      gap: 18px;
      max-width: 1140px;
      align-items: start;
    }

    .card {
      background: var(--panel);
      border: 1px solid var(--line);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
    }

    .capture-head {
      padding: 18px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      border-bottom: 1px solid #ebeff8;
    }

    .capture-label {
      display: flex;
      align-items: center;
      gap: 9px;
      color: #2c3b59;
      font-weight: 700;
      font-size: 15px;
    }

    .capture-dot {
      width: 10px;
      height: 10px;
      border-radius: 999px;
      background: var(--ok);
      box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.45);
      animation: pulse 1.8s infinite;
    }

    .success-badge {
      border-radius: 999px;
      border: 1px solid #bde9ca;
      padding: 5px 10px;
      background: var(--ok-soft);
      color: #15803d;
      font-size: 12px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      white-space: nowrap;
    }

    .success-badge img {
      width: 13px;
      height: 13px;
    }

    .preview {
      padding: 28px 22px;
      border-bottom: 1px solid #ebeff8;
      background: linear-gradient(180deg, #f7f9ff 0%, #f0f4ff 100%);
      display: grid;
      place-items: center;
      gap: 14px;
    }

    .face-wrap {
      position: relative;
      width: min(280px, 84%);
      aspect-ratio: 1;
      border-radius: 24px;
      overflow: hidden;
      border: 4px solid rgba(47, 63, 148, 0.23);
      box-shadow: 0 16px 26px rgba(25, 44, 97, 0.18);
      background: #dbe6f7;
    }

    .face-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .check-float {
      position: absolute;
      right: 10px;
      bottom: 10px;
      width: 34px;
      height: 34px;
      border-radius: 999px;
      border: 2px solid #fff;
      background: #22c55e;
      color: #fff;
      display: grid;
      place-items: center;
      box-shadow: 0 10px 14px rgba(34, 197, 94, 0.35);
    }

    .preview p {
      font-size: 13px;
      color: #5f6d8c;
      text-align: center;
    }

    .actions {
      padding: 18px 20px 20px;
      display: grid;
      gap: 10px;
      grid-template-columns: 1fr 1fr;
    }

    .btn {
      border: 0;
      border-radius: 12px;
      padding: 12px;
      font: inherit;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .btn:active {
      transform: translateY(1px);
    }

    .btn-alt {
      background: #ffffff;
      color: #32405f;
      border: 1px solid #cfd8e8;
    }

    .btn-alt:hover {
      background: #f5f8ff;
      border-color: #abb9d2;
    }

    .btn-main {
      color: #fff;
      background: linear-gradient(135deg, #2f3f94 0%, #1f58a8 100%);
      box-shadow: 0 10px 20px rgba(31, 88, 168, 0.3);
    }

    .btn-main:hover {
      box-shadow: 0 14px 22px rgba(31, 88, 168, 0.34);
      transform: translateY(-1px);
    }

    .side {
      display: grid;
      gap: 16px;
    }

    .side-card {
      padding: 18px;
    }

    .info {
      background: linear-gradient(165deg, #eef6ff 0%, #f7fbff 100%);
      border-color: #cee2ff;
    }

    .card-title {
      font-size: 14px;
      font-weight: 800;
      margin-bottom: 10px;
      color: #1d4f91;
      display: flex;
      align-items: center;
      gap: 7px;
    }

    .info ul,
    .progress {
      list-style: none;
      display: grid;
      gap: 10px;
      font-size: 13px;
      line-height: 1.45;
    }

    .info li {
      display: flex;
      gap: 8px;
      color: #24508f;
    }

    .info li::before {
      content: "";
      width: 7px;
      height: 7px;
      border-radius: 999px;
      background: #2f89ff;
      margin-top: 7px;
      flex: 0 0 7px;
    }

    .progress li {
      display: flex;
      align-items: center;
      gap: 10px;
      color: #7985a3;
      font-weight: 600;
    }

    .progress strong {
      color: #263c67;
    }

    .step-index {
      width: 23px;
      height: 23px;
      border-radius: 999px;
      display: grid;
      place-items: center;
      font-size: 12px;
      font-weight: 800;
      color: #7a87a8;
      background: #e7edf9;
    }

    .step-index.done {
      background: #22c55e;
      color: #fff;
    }

    .menu-toggle,
    .overlay,
    .mobile-sidebar {
      display: none;
    }

    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.4); }
      70% { box-shadow: 0 0 0 10px rgba(22, 163, 74, 0); }
      100% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0); }
    }

    @media (max-width: 1080px) {
      .grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 900px) {
      .sidebar {
        display: none;
      }

      .menu-toggle {
        display: grid;
        place-items: center;
        position: fixed;
        left: 14px;
        top: 14px;
        width: 42px;
        height: 42px;
        border: 0;
        border-radius: 12px;
        background: var(--brand);
        color: #fff;
        box-shadow: 0 10px 20px rgba(47, 63, 148, 0.33);
        z-index: 40;
        cursor: pointer;
      }

      .content {
        padding: 72px 14px 16px;
      }

      .header {
        flex-direction: column;
      }

      .title {
        font-size: 30px;
      }

      .steps {
        width: 100%;
      }

      .actions {
        grid-template-columns: 1fr;
      }

      .overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.42);
        z-index: 34;
      }

      .mobile-sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        width: min(80vw, 290px);
        transform: translateX(-100%);
        transition: transform 0.2s ease;
        z-index: 35;
      }

      body.menu-open .overlay,
      body.menu-open .mobile-sidebar {
        display: block;
      }

      body.menu-open .mobile-sidebar {
        transform: translateX(0);
      }

      body.menu-open {
        overflow: hidden;
      }
    }
  </style>
</head>
<body>
  <button class="menu-toggle" id="menu-toggle" aria-label="Open menu">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
      <path d="M4 6H20M4 12H20M4 18H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
    </svg>
  </button>
  <div class="overlay" id="menu-overlay"></div>

  <aside class="mobile-sidebar sidebar" id="mobile-sidebar">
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
        <div class="avatar-dot" aria-hidden="true">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
            <path d="M5 20C5 16.7 7.7 14 11 14H13C16.3 14 19 16.7 19 20" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
            <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2"></circle>
          </svg>
        </div>
        Officer Martinez
      </div>
      <button id="logout-mobile" class="logout" type="button">
        <img src="{{ asset('images/img_log_out.svg') }}" alt="Logout icon">
        <span>Logout</span>
      </button>
    </div>
  </aside>

  <div class="layout">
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
        <button class="nav-item" type="button"><img src="/assets/images/img_grid_white_a700.svg" alt="Dashboard"><span>Dashboard</span></button>
        <button class="nav-item active" type="button" aria-current="page"><img src="/assets/images/img_material_symbol.svg" alt="Register Visitor"><span>Register Visitor</span></button>
        <button class="nav-item" type="button"><img src="/assets/images/img_clarity_qr_code_line.svg" alt="Exit Scan"><span>Exit Scan</span></button>
        <button class="nav-item" type="button"><img src="/assets/images/img_fluent_alert_16_filled.svg" alt="Active Alerts"><span>Active Alerts</span></button>
      </nav>

      <div class="sidebar-footer">
        <div class="officer">
          <div class="avatar-dot" aria-hidden="true">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
              <path d="M5 20C5 16.7 7.7 14 11 14H13C16.3 14 19 16.7 19 20" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
              <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2"></circle>
            </svg>
          </div>
          Officer Martinez
        </div>
        <button id="logout-desktop" class="logout" type="button">
          <img src="{{ asset('images/img_log_out.svg') }}" alt="Logout icon">
          <span>Logout</span>
        </button>
      </div>
    </aside>

    <main class="content">
      <header class="header">
        <div>
          <h2 class="title">Register Visitor</h2>
          <p class="subtitle">Face capture completed. Continue to visitor details for check-in metadata.</p>
        </div>
        <div class="steps" aria-label="Registration steps">
          <div class="steps-track">
            <div class="step-dot done">1</div>
            <div class="step-line done"></div>
            <div class="step-dot">2</div>
            <div class="step-line"></div>
            <div class="step-dot">3</div>
          </div>
          <p>Face Scan complete</p>
        </div>
      </header>

      <section class="grid">
        <article class="card">
          <div class="capture-head">
            <div class="capture-label">
              <span class="capture-dot" aria-hidden="true"></span>
              Face Capture
            </div>
            <span class="success-badge">
              <img src="{{ asset('images/img_eicheck.svg') }}" alt="Success icon">
              Face captured successfully
            </span>
          </div>

          <div class="preview">
            <div class="face-wrap">
              <img src="{{ asset('images/img_free_avatar_ico.png') }}" alt="Captured face">
              <span class="check-float" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                  <path d="M5 13L9 17L19 7" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
            </div>
            <p>Visitor face has been captured and verified with acceptable confidence.</p>
          </div>

          <div class="actions">
            <button id="retake-btn" onclick="window.location.href='register'" class="btn btn-alt" type="button">Retake</button>
            <button id="continue-btn" onclick="window.location.href='register2'" class="btn btn-main" type="button">Continue -></button>
          </div>
        </article>

        <aside class="side">
          <article class="side-card card info">
            <h3 class="card-title">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"></circle>
                <path d="M12 10V16" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                <circle cx="12" cy="7.2" r="1.2" fill="currentColor"></circle>
              </svg>
              Instructions
            </h3>
            <ul>
              <li>Confirm the captured face quality before proceeding.</li>
              <li>Use Retake if the visitor appears blurred or partially occluded.</li>
              <li>Continue only when identity preview is acceptable.</li>
            </ul>
          </article>

          <article class="side-card card">
            <h3 class="card-title" style="color:#263c67;">Registration Progress</h3>
            <ul class="progress">
              <li>
                <span class="step-index done">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 13L9 17L19 7" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </span>
                <strong>Face Scan</strong>
              </li>
              <li>
                <span class="step-index">2</span>
                Visitor Details
              </li>
              <li>
                <span class="step-index">3</span>
                Confirmation
              </li>
            </ul>
          </article>
        </aside>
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
      if (window.innerWidth > 900) {
        closeMenu();
      }
    });

    function confirmLogout() {
      if (confirm('Are you sure you want to logout?')) {
        console.log('Logging out...');
      }
    }

    document.getElementById('logout-desktop')?.addEventListener('click', confirmLogout);
    document.getElementById('logout-mobile')?.addEventListener('click', confirmLogout);

    document.getElementById('retake-btn')?.addEventListener('click', () => {
      console.log('Retaking face scan...');
    });

    document.getElementById('continue-btn')?.addEventListener('click', () => {
      console.log('Continuing to next step...');
    });
  </script>
</body>
</html>