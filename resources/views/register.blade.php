<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SVMS Guard - Register Visitor</title>
  <meta name="description" content="Step 1 face scan for visitor registration.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #eef1f8;
      --panel: #ffffff;
      --ink: #1a2540;
      --muted: #66708a;
      --line: #dce3f0;
      --brand: #2f3f94;
      --accent: #0ea5e9;
      --radius: 18px;
      --shadow-soft: 0 12px 30px rgba(23, 38, 79, 0.08);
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
        radial-gradient(900px circle at 90% -10%, rgba(14, 165, 233, 0.09), transparent 45%),
        radial-gradient(640px circle at -10% 15%, rgba(47, 63, 148, 0.14), transparent 38%),
        var(--bg);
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
      color: var(--brand);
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

    .logout-icon {
      width: 16px;
      height: 16px;
      object-fit: contain;
    }

    .content {
      flex: 1;
      padding: 32px 38px;
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      gap: 16px;
      align-items: flex-start;
      margin-bottom: 20px;
    }

    .title {
      font-size: 35px;
      line-height: 1.05;
      font-weight: 800;
      letter-spacing: -0.7px;
      color: #15203a;
    }

    .subtitle {
      margin-top: 7px;
      color: var(--muted);
      font-size: 14px;
    }

    .steps {
      min-width: 250px;
      background: rgba(255, 255, 255, 0.76);
      border: 1px solid rgba(47, 63, 148, 0.12);
      border-radius: 14px;
      box-shadow: var(--shadow-soft);
      padding: 12px 14px;
    }

    .step-track {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 6px;
    }

    .step-dot {
      width: 24px;
      height: 24px;
      border-radius: 999px;
      border: 1px solid var(--line);
      display: grid;
      place-items: center;
      font-size: 12px;
      font-weight: 700;
      color: #8b96b2;
      background: #ffffff;
    }

    .step-dot.current {
      color: #ffffff;
      border-color: var(--brand);
      background: var(--brand);
    }

    .step-line {
      flex: 1;
      height: 2px;
      background: var(--line);
    }

    .steps span {
      color: var(--brand);
      font-size: 12px;
      font-weight: 700;
    }

    .grid {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 300px;
      gap: 18px;
      align-items: start;
      max-width: 1100px;
    }

    .card {
      background: var(--panel);
      border: 1px solid var(--line);
      border-radius: var(--radius);
      box-shadow: var(--shadow-soft);
    }

    .camera-card .head {
      padding: 18px 22px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid #edf1f8;
    }

    .live {
      display: flex;
      align-items: center;
      gap: 9px;
      font-weight: 700;
      font-size: 14px;
      color: #32405f;
    }

    .live-dot {
      width: 10px;
      height: 10px;
      border-radius: 999px;
      background: #f59e0b;
      box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.45);
      animation: livePulse 1.8s infinite;
    }

    .status {
      border: 1px solid #e0e7f2;
      border-radius: 999px;
      padding: 5px 10px;
      font-size: 12px;
      color: #6b7895;
      font-weight: 600;
      background: #f9fbff;
    }

    .frame-area {
      padding: 24px;
      background: linear-gradient(180deg, #f6f9ff 0%, #f1f5ff 100%);
      border-bottom: 1px solid #edf1f8;
      display: grid;
      place-items: center;
      gap: 14px;
    }

    .viewfinder {
      width: min(360px, 88%);
      aspect-ratio: 1;
      border-radius: 24px;
      background: radial-gradient(circle at 50% 26%, #edf2ff, #e0e8fb);
      position: relative;
      overflow: hidden;
      border: 2px solid rgba(47, 63, 148, 0.22);
      box-shadow: inset 0 0 0 2px rgba(255, 255, 255, 0.7);
      animation: framePulse 2.2s infinite ease-in-out;
    }

    .corner {
      position: absolute;
      width: 42px;
      height: 42px;
      border-color: var(--brand);
      border-style: solid;
      border-width: 0;
    }

    .corner.tl { top: 12px; left: 12px; border-top-width: 4px; border-left-width: 4px; border-top-left-radius: 14px; }
    .corner.tr { top: 12px; right: 12px; border-top-width: 4px; border-right-width: 4px; border-top-right-radius: 14px; }
    .corner.bl { bottom: 12px; left: 12px; border-bottom-width: 4px; border-left-width: 4px; border-bottom-left-radius: 14px; }
    .corner.br { bottom: 12px; right: 12px; border-bottom-width: 4px; border-right-width: 4px; border-bottom-right-radius: 14px; }

    .scan-line {
      position: absolute;
      left: 20px;
      right: 20px;
      height: 2px;
      border-radius: 2px;
      background: linear-gradient(90deg, rgba(14, 165, 233, 0), rgba(14, 165, 233, 0.95), rgba(14, 165, 233, 0));
      box-shadow: 0 0 15px rgba(14, 165, 233, 0.65);
      animation: scanner 2.4s infinite ease-in-out;
    }

    .frame-center {
      position: absolute;
      inset: 0;
      display: block;
      text-align: center;
      color: #3a4f79;
      padding: 16px;
    }

    .camera-icon {
      position: absolute;
      left: 50%;
      top: 46%;
      transform: translate(-50%, -50%);
      width: 76px;
      height: 76px;
      border-radius: 18px;
      display: grid;
      place-items: center;
      background: #dbe9ff;
      color: #1d4a9f;
      box-shadow: 0 8px 18px rgba(29, 74, 159, 0.25);
      margin-bottom: 0;
    }

    .frame-center p {
      position: absolute;
      left: 50%;
      bottom: 58px;
      transform: translateX(-50%);
      width: min(260px, calc(100% - 32px));
      line-height: 1.35;
    }

    .hint {
      font-size: 12px;
      color: #6f7c98;
    }

    .actions {
      padding: 18px 22px 22px;
      display: flex;
      justify-content: center;
    }

    .capture-btn {
      border: 0;
      border-radius: 12px;
      padding: 13px 22px;
      background: linear-gradient(135deg, #2f3f94 0%, #2451aa 100%);
      color: #ffffff;
      font: inherit;
      font-size: 15px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      transition: transform 0.16s ease, box-shadow 0.16s ease;
      box-shadow: 0 10px 20px rgba(37, 81, 170, 0.28);
    }

    .capture-btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 14px 22px rgba(37, 81, 170, 0.34);
    }

    .capture-btn:active {
      transform: translateY(1px);
    }

    .capture-btn.success {
      background: linear-gradient(135deg, #0f766e 0%, #0a8d78 100%);
      box-shadow: 0 10px 20px rgba(15, 118, 110, 0.3);
    }

    .side-col {
      display: grid;
      gap: 16px;
    }

    .info-card,
    .progress-card {
      padding: 18px;
    }

    .info-card {
      background: linear-gradient(160deg, #eff6ff 0%, #f7fbff 100%);
      border-color: #cfe4ff;
    }

    .card-title {
      font-size: 14px;
      font-weight: 800;
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 12px;
      color: #194486;
    }

    .instruction-list {
      list-style: none;
      display: grid;
      gap: 9px;
      color: #24508f;
      font-size: 13px;
      line-height: 1.5;
    }

    .instruction-list li {
      display: flex;
      gap: 9px;
      align-items: flex-start;
    }

    .instruction-list li::before {
      content: "";
      width: 7px;
      height: 7px;
      border-radius: 99px;
      background: var(--accent);
      margin-top: 7px;
      flex: 0 0 7px;
    }

    .progress-list {
      list-style: none;
      display: grid;
      gap: 11px;
    }

    .progress-item {
      display: flex;
      align-items: center;
      gap: 10px;
      color: #6f7c98;
      font-size: 13px;
      font-weight: 600;
    }

    .progress-item strong {
      color: #243763;
    }

    .index {
      width: 23px;
      height: 23px;
      border-radius: 999px;
      display: grid;
      place-items: center;
      font-size: 12px;
      font-weight: 800;
      color: #7d8aab;
      background: #e8edf8;
    }

    .progress-item.active .index {
      color: #ffffff;
      background: var(--brand);
    }

    .progress-item.active strong {
      color: var(--brand);
    }

    .badge {
      margin-left: auto;
      color: #1f4f95;
      background: #eaf3ff;
      border: 1px solid #d7e8ff;
      border-radius: 999px;
      padding: 3px 8px;
      font-size: 11px;
      font-weight: 700;
    }

    .menu-btn,
    .overlay,
    .mobile-sidebar {
      display: none;
    }

    @keyframes scanner {
      0% { top: 12%; opacity: 0.95; }
      50% { top: 86%; opacity: 0.45; }
      100% { top: 12%; opacity: 0.95; }
    }

    @keyframes framePulse {
      0%, 100% { box-shadow: inset 0 0 0 2px rgba(255, 255, 255, 0.7), 0 0 0 0 rgba(47, 63, 148, 0.2); }
      50% { box-shadow: inset 0 0 0 2px rgba(255, 255, 255, 0.7), 0 0 0 13px rgba(47, 63, 148, 0); }
    }

    @keyframes livePulse {
      0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.44); }
      70% { box-shadow: 0 0 0 9px rgba(245, 158, 11, 0); }
      100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }

    @media (max-width: 1080px) {
      .content {
        padding: 30px 24px;
      }

      .grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 880px) {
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
        z-index: 21;
        cursor: pointer;
      }

      .content {
        padding: 72px 14px 18px;
      }

      .topbar {
        flex-direction: column;
      }

      .title {
        font-size: 29px;
      }

      .steps {
        width: 100%;
      }

      .overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.35);
        z-index: 19;
      }

      .mobile-sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        width: min(78vw, 290px);
        z-index: 20;
        transform: translateX(-100%);
        transition: transform 0.2s ease;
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
        <img class="logout-icon" src="/assets/images/img_log_out.svg" alt="Logout icon">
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
        <button class="nav-item" type="button" onclick="window.location.href='dashboard'">
          <img src="/assets/images/img_grid_white_a700.svg" alt="Dashboard">
          Dashboard
        </button>
        <button class="nav-item active" type="button" onclick="window.location.href='register'">
          <img src="/assets/images/img_material_symbol.svg" alt="Register Visitor">
          Register Visitor
        </button>
        <button class="nav-item" type="button" onclick="window.location.href='exit'">
          <img src="/assets/images/img_clarity_qr_code_line.svg" alt="Exit Scan">
          Exit Scan
        </button>
        <button class="nav-item" type="button" onclick="window.location.href='active'">
          <img src="/assets/images/img_fluent_alert_16_filled.svg" alt="Active Alerts">
          Active Alerts
        </button>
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
          <img class="logout-icon" src="/assets/images/img_log_out.svg" alt="Logout icon">
          <span>Logout</span>
        </button>
      </div>
    </aside>

    <main class="content">
      <header class="topbar">
        <div>
          <h2 class="title">Register Visitor</h2>
          <p class="subtitle">Step 1 of 3: capture a clear frontal face scan before collecting visitor details.</p>
        </div>
        <div class="steps" aria-label="Registration steps">
          <div class="step-track">
            <div class="step-dot current">1</div>
            <div class="step-line"></div>
            <div class="step-dot">2</div>
            <div class="step-line"></div>
            <div class="step-dot">3</div>
          </div>
          <span>Face Scan active</span>
        </div>
      </header>

      <section class="grid">
        <article class="camera-card card">
          <div class="head">
            <div class="live">
              <span class="live-dot" aria-hidden="true"></span>
              Camera Active
            </div>
            <span id="capture-status" class="status">Awaiting capture</span>
          </div>

          <div class="frame-area">
            <div class="viewfinder" aria-label="Face scan viewfinder">
              <span class="corner tl" aria-hidden="true"></span>
              <span class="corner tr" aria-hidden="true"></span>
              <span class="corner bl" aria-hidden="true"></span>
              <span class="corner br" aria-hidden="true"></span>
              <span class="scan-line" aria-hidden="true"></span>
              <div class="frame-center">
                <div class="camera-icon" aria-hidden="true">
                  <svg width="40" height="40" viewBox="0 0 24 24" fill="none">
                    <path d="M8 7L9.4 5.3C9.7 4.9 10.2 4.7 10.7 4.7H13.3C13.8 4.7 14.3 4.9 14.6 5.3L16 7H18C19.1 7 20 7.9 20 9V17C20 18.1 19.1 19 18 19H6C4.9 19 4 18.1 4 17V9C4 7.9 4.9 7 6 7H8Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"></path>
                    <circle cx="12" cy="13" r="3.6" stroke="currentColor" stroke-width="1.8"></circle>
                  </svg>
                </div>
                <p><strong>Position visitor in frame</strong><br>Keep eyes level and avoid shadows.</p>
              </div>
            </div>
            <p class="hint">Ensure good lighting and a clear frontal view before capture.</p>
          </div>

          <div class="actions">
            <button class="capture-btn" onclick="window.location.href='register1'" id="capture-btn" type="button">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 8.7C4 7.8 4.8 7 5.7 7H8.2L9.3 5.5C9.6 5.1 10 4.9 10.5 4.9H13.5C14 4.9 14.4 5.1 14.7 5.5L15.8 7H18.3C19.2 7 20 7.8 20 8.7V17.3C20 18.2 19.2 19 18.3 19H5.7C4.8 19 4 18.2 4 17.3V8.7Z" stroke="currentColor" stroke-width="1.8"></path>
                <circle cx="12" cy="13" r="3.1" stroke="currentColor" stroke-width="1.8"></circle>
              </svg>
              Capture Face
            </button>
          </div>
        </article>

        <aside class="side-col">
          <article class="info-card card">
            <h3 class="card-title">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"></circle>
                <path d="M12 10V16" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                <circle cx="12" cy="7.2" r="1.2" fill="currentColor"></circle>
              </svg>
              Instructions
            </h3>
            <ul class="instruction-list">
              <li>Ask the visitor to remove reflective eyewear if glare appears.</li>
              <li>Center the face and keep chin and forehead inside the guide corners.</li>
              <li>Capture only when expression is neutral and eyes are open.</li>
            </ul>
          </article>

          <article class="progress-card card">
            <h3 class="card-title" style="color:#243763;">Registration Progress</h3>
            <ul class="progress-list">
              <li class="progress-item active">
                <span class="index">1</span>
                <strong>Face Scan</strong>
                <span class="badge">Active</span>
              </li>
              <li class="progress-item">
                <span class="index">2</span>
                Visitor Details
              </li>
              <li class="progress-item">
                <span class="index">3</span>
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
      if (window.innerWidth > 880) {
        closeMenu();
      }
    });

    const captureBtn = document.getElementById('capture-btn');
    const captureStatus = document.getElementById('capture-status');

    captureBtn?.addEventListener('click', () => {
      captureBtn.disabled = true;
      captureBtn.textContent = 'Capturing...';

      setTimeout(() => {
        captureBtn.classList.add('success');
        captureBtn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12L10 17L19 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>Face Captured';
        captureStatus.textContent = 'Capture complete';
        captureStatus.style.color = '#0f766e';
        captureStatus.style.borderColor = '#b9e5dd';
        captureStatus.style.background = '#effcf8';
        captureBtn.disabled = false;
      }, 1200);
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