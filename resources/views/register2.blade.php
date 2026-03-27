<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SVMS Guard - Register Visitor</title>
  <meta name="description" content="Smart Visitor Monitoring System guard interface for registering visitors with ID card scanning.">
  <link href="../css/main.css" rel="stylesheet">

  <style>
    :root {
      --panel-blue: #323f96;
      --panel-blue-dark: #2b377f;
      --page-bg: #ededed;
      --card-bg: #ffffff;
      --ink: #161616;
      --muted: #575757;
      --line: #d5d5d5;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: "Inter", "Segoe UI", Arial, sans-serif;
      color: var(--ink);
      background: var(--page-bg);
    }

    .layout {
      min-height: 100vh;
      display: flex;
    }

    .menu-toggle {
      position: fixed;
      top: 12px;
      left: 12px;
      z-index: 60;
      border: 0;
      width: 42px;
      height: 42px;
      border-radius: 10px;
      background: var(--panel-blue);
      color: #fff;
      cursor: pointer;
      display: none;
      align-items: center;
      justify-content: center;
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
      padding: 4px 8px 12px;
     
    }

    .brand img {
      width: 30px;
      height: 30px;
      object-fit: contain;
      border-radius: 6px;
      background: #fff;
      padding: 2px;
    }


   .brand h1 {
      font-size: 25px;
      font-weight: 800;
      line-height: 1;
      letter-spacing: -0.5px;
    }

    .brand p {
      font-size: 11px;
      color: #bfcbf6;
      margin: 3px 0 0;
      line-height: 1.2;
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
      border-top: 1px solid rgba(255, 255, 255, 0.26);
      padding-top: 10px;
    }

    .officer {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 12px;
      font-weight: 600;
      margin-bottom: 10px;
      padding: 0 8px;
    }

    .officer img {
      width: 14px;
      height: 14px;
    }

    .logout {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      border: 0;
      border-radius: 9px;
      background: #fff;
      color: #ff2f2f;
      font-size: 11px;
      font-weight: 700;
      padding: 5px 10px;
      cursor: pointer;
      margin-left: 16px;
    }

    .logout img {
      width: 12px;
      height: 12px;
    }

    .content {
      flex: 1;
      padding: 18px 20px;
      display: flex;
      flex-direction: column;
    }

    .header-row {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 10px;
    }

    .header-row h2 {
      margin: 0;
      font-size: 36px;
      line-height: 1;
      font-weight: 700;
      letter-spacing: -0.4px;
    }

    .step-meta {
      text-align: right;
      margin-top: 4px;
      font-size: 11px;
      line-height: 1.25;
    }

    .step-meta strong {
      display: block;
      font-size: 14px;
      font-weight: 500;
      margin-bottom: 2px;
    }

    .stage {
      max-width: 680px;
      width: 100%;
      margin: 0;
      min-height: calc(100vh - 150px);
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .content-columns {
      width: 100%;
      display: flex;
      align-items: flex-start;
      justify-content: center;
      gap: 24px;
    }

    .right-panel {
      width: 300px;
      display: flex;
      flex-direction: column;
      gap: 18px;
      margin-top: 64px;
    }

    .panel-card {
      background: #f5f7fc;
      border: 1px solid #c8dbfa;
      border-radius: 20px;
      padding: 14px 16px;
    }

    .steps-card {
      border-color: #d8dee8;
      background: #ffffff;
      border-radius: 16px;
      padding: 14px 14px 12px;
    }

    .steps-row {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 10px;
    }

    .step-dot {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      border: 2px solid #d4dceb;
      color: #8ea2c3;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      font-weight: 700;
      line-height: 1;
      background: #f8faff;
    }

    .step-dot.active {
      border-color: #16a34a;
      background: #16a34a;
      color: #fff;
    }

    .step-line {
      flex: 1;
      height: 4px;
      border-radius: 999px;
      background: #d2d9e8;
    }

    .step-line.active {
      background: #16a34a;
    }

    .steps-title {
      margin: 0;
      font-size: 18px;
      line-height: 1.1;
      color: #08773d;
      font-weight: 700;
      letter-spacing: -0.2px;
    }

    .instructions-title,
    .progress-title {
      margin: 0 0 10px;
      font-size: 20px;
      line-height: 1.1;
      color: #15488e;
      font-weight: 700;
      letter-spacing: -0.2px;
    }

    .instructions-list {
      margin: 0;
      padding-left: 24px;
      color: #2f62b0;
      font-size: 14px;
      line-height: 1.35;
    }

    .instructions-list li + li {
      margin-top: 6px;
    }

    .progress-card {
      background: #ffffff;
      border-color: #dde4f0;
    }

    .progress-title {
      color: #0f3f7d;
      margin-bottom: 12px;
    }

    .progress-item {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 14px;
      color: #7f8ca7;
      font-weight: 600;
      line-height: 1.15;
    }

    .progress-item + .progress-item {
      margin-top: 10px;
    }

    .progress-item.active {
      color: #1b3f7f;
      font-weight: 700;
    }

    .progress-dot {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: 2px solid #d4dceb;
      color: #7f8ca7;
      background: #f1f4fb;
      font-size: 13px;
      font-weight: 700;
      flex-shrink: 0;
    }

    .progress-dot.active {
      border-color: #22c55e;
      background: #22c55e;
      color: #fff;
    }

    .outer-card {
      background: var(--card-bg);
      border-radius: 25px;
      border: 1px solid #c9c9c9;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
      padding: 70px;
      margin-bottom: 40px;
    }

    .inner-card {
      background: #d6dde7;
      border-radius: 8px;
      padding: 20px 16px;
      min-height: 300px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
    }

    .success-chip {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background: #c7f2cf;
      color: #15944e;
      border-radius: 999px;
      padding: 3px 10px;
      font-size: 9px;
      line-height: 1;
    }

    .success-chip img {
      width: 10px;
      height: 10px;
    }

    .visitor-box {
      width: min(100%, 520px);
      min-height: 172px;
      border-radius: 24px;
      background: #ececec;
      padding: 20px 22px;
      display: flex;
      flex-direction: row;
      align-items: center;
      justify-content: flex-start;
      text-align: left;
      gap: 16px;
    }

    .visitor-box img {
      width: 116px;
      height: 116px;
      border-radius: 50%;
      object-fit: cover;
      flex-shrink: 0;
    }

    .label {
      margin: 0;
      font-size: 28px;
      color: #5f5f5f;
      line-height: 1;
      font-weight: 400;
    }

    .value {
      margin: 2px 0 14px;
      font-size: 38px;
      font-weight: 500;
      line-height: 1;
      color: #222;
    }

    .visitor-box .value:last-child {
      margin-bottom: 0;
    }

    .actions {
      margin-top: 20px;
      display: flex;
      justify-content: center;
      gap: 14px;
      width: 100%;
    }

    .btn {
      border-radius: 12px;
      min-width: 170px;
      height: 48px;
      font-size: 18px;
      border: 1px solid #cfcfcf;
      background: #fff;
      color: #1b1b1b;
      cursor: pointer;
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .btn.primary {
      background: var(--panel-blue);
      border-color: var(--panel-blue);
      color: #fff;
    }

    .btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .supported {
      width: min(100%, 420px);
      margin-top: 0;
      margin-left: auto;
      margin-right: auto;
      border: 1px solid #c6daf6;
      background: #eaf2ff;
      border-radius: 8px;
      padding: 9px 10px;
      color: #4373c8;
      font-size: 10px;
      line-height: 1.5;
    }

    .supported h3 {
      margin: 0 0 4px;
      font-size: 10px;
      font-weight: 500;
      color: #5f8fd8;
    }

    .supported ul {
      margin: 0;
      padding-left: 14px;
    }

    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.45);
      z-index: 30;
      display: none;
    }

    @media (max-width: 1023px) {
      .menu-toggle {
        display: inline-flex;
      }

      .sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        transform: translateX(-105%);
      }

      .sidebar.is-open {
        transform: translateX(0);
      }

      .overlay.is-open {
        display: block;
      }

      .content {
        padding: 70px 14px 14px;
      }

      .stage {
        min-height: auto;
      }

      .content-columns {
        flex-direction: column;
        gap: 16px;
      }

      .right-panel {
        width: 100%;
        margin-top: 0;
      }

      .steps-title {
        font-size: 22px;
      }

      .instructions-title,
      .progress-title {
        font-size: 24px;
      }

      .instructions-list {
        font-size: 20px;
      }

      .progress-item {
        font-size: 20px;
      }

      .header-row {
        flex-direction: column;
        gap: 8px;
      }

      .header-row h2 {
        font-size: 30px;
      }

      .step-meta {
        text-align: left;
      }

      .visitor-box {
        width: 100%;
        min-height: auto;
        border-radius: 18px;
        padding: 18px;
        flex-direction: column;
        justify-content: center;
        text-align: center;
      }

      .inner-card {
        min-height: auto;
        padding: 9px 5px;
      }

      .visitor-box img {
        width: 106px;
        height: 106px;
      }

      .label {
        font-size: 16px;
      }

      .value {
        font-size: 24px;
      }

      .actions {
        flex-direction: column;
        gap: 12px;
      }

      .btn {
        width: 100%;
        min-width: 0;
        height: 52px;
        font-size: 20px;
      }
    }
  </style>
</head>
<body>
  <button id="menu-toggle" class="menu-toggle" aria-label="Toggle navigation">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
      <path d="M4 7H20M4 12H20M4 17H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
    </svg>
  </button>

  <div id="menu-overlay" class="overlay"></div>

  <div class="layout">
    <aside id="sidebar" class="sidebar" aria-label="Main navigation">
      <div class="brand">
        <img src="/assets/images/img_image_1.png" alt="NU Logo">
        <div>
          <h1>SVMS Guard</h1>
          <p>Smart Visitor Monitoring</p>
        </div>
      </div>

      <nav class="nav">
        <button type="button" class="nav-item" role="menuitem">
          <img src="/assets/images/img_grid_white_a700.svg" alt="Dashboard">
          <span>Dashboard</span>
        </button>
        <button type="button" class="nav-item active" role="menuitem" aria-current="page">
          <img src="/assets/images/img_material_symbol.svg" alt="Register Visitor">
          <span>Register Visitor</span>
        </button>
        <button type="button" class="nav-item" role="menuitem">
          <img src="/assets/images/img_clarity_qr_code_line.svg" alt="Exit Scan">
          <span>Exit Scan</span>
        </button>
        <button type="button" class="nav-item" role="menuitem">
          <img src="/assets/images/img_fluent_alert_16_filled.svg" alt="Active Alerts">
          <span>Active Alerts</span>
        </button>
      </nav>

      <div class="sidebar-footer">
        <div class="officer">
          <img src="/assets/images/img_clarity_avatar_solid.svg" alt="Officer">
          <span>Officer Martinez</span>
        </div>

        <button id="logout-btn" class="logout" type="button">
          <img src="/assets/images/img_log_out.svg" alt="Logout">
          <span>Logout</span>
        </button>
      </div>
    </aside>

    <main class="content">
      <div class="header-row">
        <h2>Register Visitor</h2>
        <div class="step-meta">
          <strong>ID Card Scan</strong>
          <span>Step 2 of 3</span>
        </div>
      </div>

      <div class="content-columns">
        <section class="stage" aria-label="Visitor registration preview">
          <div class="outer-card">
            <div class="inner-card">
              <div class="success-chip">
                <img src="../assets/images/img_eicheck.svg" alt="Success">
                <span>Details captured successfully</span>
              </div>

              <div class="visitor-box">
                <img src="../assets/images/img_free_avatar_ico.png" alt="Visitor photo">
                <div>
                  <p class="label">Full Name</p>
                  <p class="value">John Rodriguez</p>
                  <p class="label">ID Number</p>
                  <p class="value">ID990182</p>
                </div>
              </div>
            </div>

            <div class="actions">
              <button id="retake-btn" onclick="window.location.href='register1'" class="btn" type="button">Retake</button>
              <button id="continue-btn" onclick="window.location.href='register3'" class="btn primary" type="button">Continue</button>
            </div>
          </div>

          <div class="supported">
            <h3>Supported ID Types:</h3>
            <ul>
              <li>National ID / Driver's License</li>
              <li>Company ID / Employee Badge</li>
              <li>Passport (Photo page)</li>
            </ul>
          </div>
        </section>

        <aside class="right-panel" aria-label="Face scan info">
          <section class="panel-card steps-card" aria-label="Face scan steps">
            <div class="steps-row">
              <span class="step-dot active">✓</span>
              <span class="step-line active"></span>
              <span class="step-dot active">2</span>
              <span class="step-line"></span>
              <span class="step-dot">3</span>
            </div>
            <h3 class="steps-title">Face Scan complete</h3>
          </section>

          <section class="panel-card" aria-label="Instructions">
            <h3 class="instructions-title">Instructions</h3>
            <ul class="instructions-list">
              <li>Confirm the captured face quality before proceeding.</li>
              <li>Use Retake if the visitor appears blurred or partially occluded.</li>
              <li>Continue only when identity preview is acceptable.</li>
            </ul>
          </section>

          <section class="panel-card progress-card" aria-label="Registration progress">
            <h3 class="progress-title">Registration Progress</h3>
            <div class="progress-item active">
              <span class="progress-dot active">✓</span>
              <span>Face Scan</span>
            </div>
            <div class="progress-item active">
              <span class="progress-dot active">✓</span>
              <span>Visitor Details</span>
            </div>
            <div class="progress-item">
              <span class="progress-dot">3</span>
              <span>Confirmation</span>
            </div>
          </section>
        </aside>
      </div>
    </main>
  </div>

  <script>
    const menuToggle = document.getElementById("menu-toggle");
    const sidebar = document.getElementById("sidebar");
    const menuOverlay = document.getElementById("menu-overlay");

    function closeMobileMenu() {
      sidebar.classList.remove("is-open");
      menuOverlay.classList.remove("is-open");
      document.body.style.overflow = "";
    }

    function toggleMobileMenu() {
      sidebar.classList.toggle("is-open");
      menuOverlay.classList.toggle("is-open");
      const isOpen = sidebar.classList.contains("is-open");
      document.body.style.overflow = isOpen ? "hidden" : "";
    }

    menuToggle.addEventListener("click", toggleMobileMenu);
    menuOverlay.addEventListener("click", closeMobileMenu);

    window.addEventListener("resize", () => {
      if (window.innerWidth > 1023) {
        closeMobileMenu();
      }
    });

    document.getElementById("retake-btn").addEventListener("click", () => {
      console.log("Retake clicked");
    });

    document.getElementById("continue-btn").addEventListener("click", () => {
      console.log("Continue clicked");
    });

    document.getElementById("logout-btn").addEventListener("click", () => {
      if (confirm("Are you sure you want to logout?")) {
        console.log("Logout confirmed");
      }
    });
  </script>
</body>
</html>